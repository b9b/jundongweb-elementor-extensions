#!/usr/bin/env python3
"""Rename this Elementor addon framework's project identity."""

from __future__ import annotations

import argparse
import json
import re
import sys
from dataclasses import dataclass
from pathlib import Path
from typing import Iterable


ROOT = Path(__file__).resolve().parents[1]
IDENTITY_FILE = ROOT / "tools" / "plugin-identity.json"
TEXT_SUFFIXES = {".css", ".js", ".json", ".md", ".php", ".txt"}


@dataclass(frozen=True)
class Identity:
    plugin_name: str
    description: str
    author: str
    author_uri: str
    text_domain: str
    php_namespace: str
    php_package: str
    function_prefix: str
    constant_prefix: str
    widget_category: str
    asset_handle_prefix: str
    main_plugin_file: str

    @classmethod
    def from_dict(cls, data: dict[str, str]) -> "Identity":
        missing = [field for field in cls.__dataclass_fields__ if not data.get(field)]

        if missing:
            raise ValueError(f"Missing identity fields: {', '.join(missing)}")

        return cls(**{field: str(data[field]) for field in cls.__dataclass_fields__})

    def to_dict(self) -> dict[str, str]:
        return {field: getattr(self, field) for field in self.__dataclass_fields__}


def slugify(value: str) -> str:
    slug = re.sub(r"[^a-z0-9]+", "-", value.lower()).strip("-")
    return re.sub(r"-+", "-", slug)


def split_words(value: str) -> list[str]:
    return re.findall(r"[A-Za-z0-9]+", value)


def studly_word(value: str) -> str:
    special = {
        "jundongweb": "JunDongWeb",
        "elementor": "Elementor",
    }
    lowered = value.lower()

    if lowered in special:
        return special[lowered]

    return value[:1].upper() + value[1:].lower()


def derive_namespace(plugin_name: str) -> str:
    words = split_words(plugin_name)

    if not words:
        raise ValueError("Cannot derive namespace from an empty plugin name.")

    vendor = studly_word(words[0])
    package = "".join(studly_word(word) for word in words[1:]) or "Plugin"

    return f"{vendor}\\{package}"


def derive_package(plugin_name: str) -> str:
    words = split_words(plugin_name)

    if not words:
        raise ValueError("Cannot derive PHP package from an empty plugin name.")

    return "_".join(studly_word(word) for word in words)


def load_identity() -> Identity:
    with IDENTITY_FILE.open("r", encoding="utf-8") as handle:
        return Identity.from_dict(json.load(handle))


def build_new_identity(current: Identity, args: argparse.Namespace) -> Identity:
    identity_wide_change = bool(args.plugin_name or args.text_domain or args.slug)
    plugin_name = args.plugin_name or current.plugin_name
    text_domain = args.text_domain or args.slug or (slugify(plugin_name) if args.plugin_name else current.text_domain)
    php_namespace = args.php_namespace or (derive_namespace(plugin_name) if args.plugin_name else current.php_namespace)
    php_package = args.php_package or (derive_package(plugin_name) if args.plugin_name else current.php_package)
    function_prefix = args.function_prefix or (text_domain.replace("-", "_") if args.plugin_name else current.function_prefix)
    constant_prefix = args.constant_prefix or function_prefix.upper()
    widget_category = args.widget_category or (text_domain if identity_wide_change else current.widget_category)
    asset_handle_prefix = args.asset_handle_prefix or (text_domain if identity_wide_change else current.asset_handle_prefix)
    main_plugin_file = args.main_plugin_file or (f"src/{text_domain}.php" if identity_wide_change else current.main_plugin_file)

    return Identity(
        plugin_name=plugin_name,
        description=args.description or current.description,
        author=args.author or current.author,
        author_uri=args.author_uri or current.author_uri,
        text_domain=text_domain,
        php_namespace=php_namespace,
        php_package=php_package,
        function_prefix=function_prefix,
        constant_prefix=constant_prefix,
        widget_category=widget_category,
        asset_handle_prefix=asset_handle_prefix,
        main_plugin_file=main_plugin_file,
    )


def escaped_namespace(value: str) -> str:
    return value.replace("\\", "\\\\")


def replacement_pairs(current: Identity, target: Identity) -> list[tuple[str, str]]:
    pairs = [
        (current.plugin_name, target.plugin_name),
        (current.description, target.description),
        (f"Author: {current.author}", f"Author: {target.author}"),
        (current.author_uri, target.author_uri),
        (current.text_domain, target.text_domain),
        (current.php_namespace, target.php_namespace),
        (escaped_namespace(current.php_namespace), escaped_namespace(target.php_namespace)),
        (current.php_package, target.php_package),
        (current.function_prefix, target.function_prefix),
        (current.constant_prefix, target.constant_prefix),
        (current.asset_handle_prefix, target.asset_handle_prefix),
        (f"'{current.widget_category}'", f"'{target.widget_category}'"),
        (f'"{current.widget_category}"', f'"{target.widget_category}"'),
    ]
    unique: dict[str, str] = {}

    for old, new in pairs:
        if old and old != new:
            unique[old] = new

    return sorted(unique.items(), key=lambda pair: len(pair[0]), reverse=True)


def iter_target_files() -> Iterable[Path]:
    for path in (ROOT / "src").rglob("*"):
        if path.is_file() and path.suffix in TEXT_SUFFIXES:
            yield path

    for relative in ("AGENTS.md", "README.md"):
        path = ROOT / relative

        if path.is_file():
            yield path


def apply_replacements(path: Path, pairs: list[tuple[str, str]]) -> tuple[str, int]:
    original = path.read_text(encoding="utf-8")
    updated = original
    count = 0

    for old, new in pairs:
        matches = updated.count(old)
        if matches:
            updated = updated.replace(old, new)
            count += matches

    return updated, count


def print_identity(title: str, identity: Identity) -> None:
    print(title)
    for key, value in identity.to_dict().items():
        print(f"  {key}: {value}")


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(
        description="Quickly and precisely rename the plugin identity used by this framework."
    )
    parser.add_argument("--plugin-name")
    parser.add_argument("--description")
    parser.add_argument("--author")
    parser.add_argument("--author-uri")
    parser.add_argument("--slug", help="Alias for --text-domain when --text-domain is omitted.")
    parser.add_argument("--text-domain")
    parser.add_argument("--php-namespace")
    parser.add_argument("--php-package")
    parser.add_argument("--function-prefix")
    parser.add_argument("--constant-prefix")
    parser.add_argument("--widget-category")
    parser.add_argument("--asset-handle-prefix")
    parser.add_argument("--main-plugin-file")
    parser.add_argument("--show-current", action="store_true")
    parser.add_argument("--apply", action="store_true", help="Write changes. Without this flag, only dry-run.")

    return parser.parse_args()


def main() -> int:
    args = parse_args()
    current = load_identity()

    if args.show_current:
        print_identity("Current identity:", current)
        return 0

    target = build_new_identity(current, args)

    if current == target:
        print("No identity changes requested.")
        return 0

    pairs = replacement_pairs(current, target)
    changed_files: list[tuple[Path, str, int]] = []

    for path in iter_target_files():
        updated, count = apply_replacements(path, pairs)

        if count:
            changed_files.append((path, updated, count))

    old_main = ROOT / current.main_plugin_file
    new_main = ROOT / target.main_plugin_file
    should_rename_main = old_main != new_main

    if should_rename_main and not old_main.is_file():
        print(f"Cannot rename main plugin file because it does not exist: {old_main}", file=sys.stderr)
        return 1

    if should_rename_main and new_main.exists():
        print(f"Cannot rename main plugin file because target already exists: {new_main}", file=sys.stderr)
        return 1

    print_identity("Current identity:", current)
    print_identity("Target identity:", target)
    print("\nReplacement summary:")

    for path, _updated, count in changed_files:
        print(f"  {path.relative_to(ROOT)}: {count} replacement(s)")

    if should_rename_main:
        print(f"  rename: {old_main.relative_to(ROOT)} -> {new_main.relative_to(ROOT)}")

    if not changed_files and not should_rename_main:
        print("  No matching files found.")

    if not args.apply:
        print("\nDry-run only. Re-run with --apply to write these changes.")
        return 0

    for path, updated, _count in changed_files:
        path.write_text(updated, encoding="utf-8")

    if should_rename_main:
        new_main.parent.mkdir(parents=True, exist_ok=True)
        old_main.rename(new_main)

    IDENTITY_FILE.write_text(json.dumps(target.to_dict(), indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print("\nApplied identity changes.")

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
