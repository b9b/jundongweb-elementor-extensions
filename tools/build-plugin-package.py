#!/usr/bin/env python3
"""Build a WordPress-installable plugin zip from the src directory."""

from __future__ import annotations

import argparse
import hashlib
import json
import re
import shutil
import sys
import zipfile
from dataclasses import dataclass
from pathlib import Path, PurePosixPath


ROOT = Path(__file__).resolve().parents[1]
SOURCE_DIR = ROOT / "src"
IDENTITY_FILE = ROOT / "tools" / "plugin-identity.json"
DIST_DIR = ROOT / "dist"
EXCLUDED_NAMES = {".DS_Store", "__MACOSX"}
EXCLUDED_PARTS = {"__pycache__"}


@dataclass(frozen=True)
class Identity:
    text_domain: str
    main_plugin_file: str


def load_identity() -> Identity:
    with IDENTITY_FILE.open("r", encoding="utf-8") as handle:
        data = json.load(handle)

    return Identity(
        text_domain=str(data["text_domain"]),
        main_plugin_file=str(data["main_plugin_file"]),
    )


def read_plugin_header(content: str, field: str) -> str:
    match = re.search(rf"(?m)^{re.escape(field)}:\s*(.+?)\s*$", content)

    if not match:
        raise ValueError(f"Cannot find plugin header field: {field}")

    return match.group(1)


def should_include(path: Path) -> bool:
    if path.name in EXCLUDED_NAMES:
        return False

    return not any(part in EXCLUDED_PARTS for part in path.parts)


def clean_output_dir(output_dir: Path) -> None:
    resolved_output = output_dir.resolve()
    resolved_root = ROOT.resolve()

    if resolved_output == resolved_root or resolved_root not in resolved_output.parents:
        raise ValueError(f"Refusing to clean output outside project root: {output_dir}")

    if output_dir.exists():
        shutil.rmtree(output_dir)

    output_dir.mkdir(parents=True, exist_ok=True)


def add_file_to_zip(zip_handle: zipfile.ZipFile, source_path: Path, archive_path: PurePosixPath) -> None:
    zip_info = zipfile.ZipInfo(str(archive_path), date_time=(1980, 1, 1, 0, 0, 0))
    zip_info.compress_type = zipfile.ZIP_DEFLATED
    zip_info.external_attr = 0o644 << 16
    zip_handle.writestr(zip_info, source_path.read_bytes())


def build_zip(identity: Identity, version: str, output_dir: Path) -> Path:
    package_slug = identity.text_domain
    zip_path = output_dir / f"{package_slug}-{version}.zip"

    with zipfile.ZipFile(zip_path, "w") as zip_handle:
        for source_path in sorted(SOURCE_DIR.rglob("*")):
            if not source_path.is_file() or not should_include(source_path):
                continue

            relative_path = source_path.relative_to(SOURCE_DIR).as_posix()
            archive_path = PurePosixPath(package_slug) / relative_path
            add_file_to_zip(zip_handle, source_path, archive_path)

    return zip_path


def write_checksums(output_dir: Path, zip_path: Path) -> Path:
    checksum_path = output_dir / "SHA256SUMS"
    digest = hashlib.sha256(zip_path.read_bytes()).hexdigest()
    checksum_path.write_text(f"{digest}  {zip_path.name}\n", encoding="utf-8")

    return checksum_path


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(description="Build a WordPress plugin installation zip from src/.")
    parser.add_argument("--output-dir", default=str(DIST_DIR))
    parser.add_argument("--clean", action="store_true", help="Remove the output directory before building.")
    parser.add_argument("--expect-version", help="Abort unless the plugin version matches this value.")

    return parser.parse_args()


def main() -> int:
    args = parse_args()
    identity = load_identity()
    output_dir = Path(args.output_dir)

    if not output_dir.is_absolute():
        output_dir = ROOT / output_dir

    main_plugin_file = ROOT / identity.main_plugin_file

    if not SOURCE_DIR.is_dir():
        print(f"Source directory not found: {SOURCE_DIR}", file=sys.stderr)
        return 1

    if not main_plugin_file.is_file():
        print(f"Main plugin file not found: {main_plugin_file}", file=sys.stderr)
        return 1

    header = main_plugin_file.read_text(encoding="utf-8")
    version = read_plugin_header(header, "Version")
    text_domain = read_plugin_header(header, "Text Domain")

    if text_domain != identity.text_domain:
        print(
            f"Text domain mismatch: header has {text_domain}, identity has {identity.text_domain}.",
            file=sys.stderr,
        )
        return 1

    if args.expect_version and version != args.expect_version:
        print(f"Plugin version is {version}, expected {args.expect_version}.", file=sys.stderr)
        return 1

    if args.clean:
        clean_output_dir(output_dir)
    else:
        output_dir.mkdir(parents=True, exist_ok=True)

    zip_path = build_zip(identity, version, output_dir)
    checksum_path = write_checksums(output_dir, zip_path)

    print(f"Built plugin package: {zip_path.relative_to(ROOT)}")
    print(f"Wrote checksums: {checksum_path.relative_to(ROOT)}")

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
