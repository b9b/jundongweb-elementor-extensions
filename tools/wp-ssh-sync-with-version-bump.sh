#!/usr/bin/env bash
set -euo pipefail

project_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
version_part="${VERSION_PART:-patch}"

if [[ "${SKIP_VERSION_BUMP:-0}" != "1" ]]; then
  python3 "$project_root/tools/bump-plugin-version.py" --part "$version_part" --apply
fi

exec sh "$project_root/.codex/skills/wp-ssh-sync/scripts/sync-directories.sh" \
  --project-root "$project_root" \
  "$@"
