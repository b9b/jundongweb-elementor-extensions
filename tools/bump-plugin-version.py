#!/usr/bin/env python3
"""Bump the WordPress plugin version in the main plugin file."""

from __future__ import annotations

import argparse
import json
import re
import sys
from dataclasses import dataclass
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]
IDENTITY_FILE = ROOT / "tools" / "plugin-identity.json"
SEMVER_RE = re.compile(r"^(0|[1-9]\d*)\.(0|[1-9]\d*)\.(0|[1-9]\d*)$")


@dataclass(frozen=True)
class Identity:
    constant_prefix: str
    main_plugin_file: str


def load_identity() -> Identity:
    with IDENTITY_FILE.open("r", encoding="utf-8") as handle:
        data = json.load(handle)

    return Identity(
        constant_prefix=str(data["constant_prefix"]),
        main_plugin_file=str(data["main_plugin_file"]),
    )


def read_header_version(content: str) -> str:
    match = re.search(r"(?m)^Version:\s*([^\s]+)\s*$", content)

    if not match:
        raise ValueError("Cannot find a WordPress plugin header Version line.")

    return match.group(1)


def bump_version(version: str, part: str) -> str:
    match = SEMVER_RE.match(version)

    if not match:
        raise ValueError(f"Version must be numeric semantic version x.y.z, got: {version}")

    major, minor, patch = (int(value) for value in match.groups())

    if part == "major":
        return f"{major + 1}.0.0"

    if part == "minor":
        return f"{major}.{minor + 1}.0"

    return f"{major}.{minor}.{patch + 1}"


def validate_version(version: str) -> None:
    if not SEMVER_RE.match(version):
        raise ValueError(f"Version must be numeric semantic version x.y.z, got: {version}")


def update_content(content: str, current: str, target: str, constant_name: str) -> tuple[str, int]:
    updated, header_count = re.subn(
        rf"(?m)^Version:\s*{re.escape(current)}\s*$",
        f"Version: {target}",
        content,
        count=1,
    )
    updated, constant_count = re.subn(
        rf"define\(\s*'{re.escape(constant_name)}'\s*,\s*'{re.escape(current)}'\s*\);",
        f"define( '{constant_name}', '{target}' );",
        updated,
        count=1,
    )

    return updated, header_count + constant_count


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(description="Bump the plugin header and version constant.")
    parser.add_argument("--part", choices=("patch", "minor", "major"), default="patch")
    parser.add_argument("--set-version", help="Set an exact x.y.z version instead of bumping.")
    parser.add_argument("--expect-current", help="Abort unless the current version matches this value.")
    parser.add_argument("--apply", action="store_true", help="Write changes. Without this flag, only dry-run.")

    return parser.parse_args()


def main() -> int:
    args = parse_args()
    identity = load_identity()
    plugin_file = ROOT / identity.main_plugin_file
    constant_name = f"{identity.constant_prefix}_VERSION"

    if not plugin_file.is_file():
        print(f"Main plugin file not found: {plugin_file}", file=sys.stderr)
        return 1

    content = plugin_file.read_text(encoding="utf-8")
    current_version = read_header_version(content)

    if args.expect_current and current_version != args.expect_current:
        print(
            f"Current version is {current_version}, expected {args.expect_current}.",
            file=sys.stderr,
        )
        return 1

    target_version = args.set_version or bump_version(current_version, args.part)
    validate_version(target_version)

    if target_version == current_version:
        print(f"Version already {target_version}; no changes needed.")
        return 0

    updated, replacement_count = update_content(content, current_version, target_version, constant_name)

    if replacement_count != 2:
        print(
            f"Expected to update 2 version locations, updated {replacement_count}. "
            "Check the plugin header and version constant.",
            file=sys.stderr,
        )
        return 1

    print(f"Plugin version: {current_version} -> {target_version}")
    print(f"Updated locations: {plugin_file.relative_to(ROOT)} header and {constant_name}")

    if not args.apply:
        print("Dry-run only. Re-run with --apply to write the version bump.")
        return 0

    plugin_file.write_text(updated, encoding="utf-8")
    print("Applied version bump.")

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
