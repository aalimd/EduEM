#!/usr/bin/env bash
set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
LABEL="${1:-manual}"
TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
SAFE_LABEL="$(printf '%s' "$LABEL" | tr '[:space:]/' '__' | tr -cd 'A-Za-z0-9._-')"

if [[ -z "$SAFE_LABEL" ]]; then
  SAFE_LABEL="manual"
fi

SNAPSHOT_DIR="$PROJECT_ROOT/tmp/rollback_snapshots/${TIMESTAMP}_${SAFE_LABEL}"
TRACKED_DIR="$SNAPSHOT_DIR/tracked"
UNTRACKED_DIR="$SNAPSHOT_DIR/untracked"

mkdir -p "$TRACKED_DIR" "$UNTRACKED_DIR"

git -C "$PROJECT_ROOT" diff --binary > "$SNAPSHOT_DIR/working_tree.patch"
git -C "$PROJECT_ROOT" diff --cached --binary > "$SNAPSHOT_DIR/staged.patch"
git -C "$PROJECT_ROOT" status --short > "$SNAPSHOT_DIR/git_status.txt"
git -C "$PROJECT_ROOT" diff --name-only > "$SNAPSHOT_DIR/modified_tracked_files.txt"
git -C "$PROJECT_ROOT" ls-files --others --exclude-standard > "$SNAPSHOT_DIR/untracked_files.txt"

{
  printf 'head=%s\n' "$(git -C "$PROJECT_ROOT" rev-parse HEAD)"
  printf 'head_short=%s\n' "$(git -C "$PROJECT_ROOT" rev-parse --short HEAD)"
  printf 'branch=%s\n' "$(git -C "$PROJECT_ROOT" rev-parse --abbrev-ref HEAD)"
  printf 'created_at_utc=%s\n' "$(date -u +%Y-%m-%dT%H:%M:%SZ)"
} > "$SNAPSHOT_DIR/metadata.txt"

copy_file_into_snapshot() {
  local relative_path="$1"
  local destination_root="$2"

  [[ -n "$relative_path" ]] || return 0

  local source_path="$PROJECT_ROOT/$relative_path"
  if [[ ! -f "$source_path" ]]; then
    return 1
  fi

  mkdir -p "$destination_root/$(dirname "$relative_path")"
  cp -p "$source_path" "$destination_root/$relative_path"
}

while IFS= read -r relative_path; do
  [[ -n "$relative_path" ]] || continue
  if ! copy_file_into_snapshot "$relative_path" "$TRACKED_DIR"; then
    printf '%s\n' "$relative_path" >> "$SNAPSHOT_DIR/missing_tracked_files.txt"
  fi
done < "$SNAPSHOT_DIR/modified_tracked_files.txt"

while IFS= read -r relative_path; do
  [[ -n "$relative_path" ]] || continue
  if ! copy_file_into_snapshot "$relative_path" "$UNTRACKED_DIR"; then
    printf '%s\n' "$relative_path" >> "$SNAPSHOT_DIR/missing_untracked_files.txt"
  fi
done < "$SNAPSHOT_DIR/untracked_files.txt"

cat > "$SNAPSHOT_DIR/README.txt" <<EOF
Rollback snapshot created from:
$PROJECT_ROOT

Contents:
- metadata.txt: commit + branch metadata
- git_status.txt: working tree status at snapshot time
- working_tree.patch: tracked-file diff snapshot
- staged.patch: staged diff snapshot
- tracked/: full copies of modified tracked files
- untracked/: full copies of untracked files

Restore guidance:
1. Review git_status.txt and metadata.txt.
2. Preview the restore with: scripts/qa/restore_rollback_snapshot.sh ${TIMESTAMP}_${SAFE_LABEL} --dry-run
3. Restore captured files with: scripts/qa/restore_rollback_snapshot.sh ${TIMESTAMP}_${SAFE_LABEL} --yes
4. Re-apply working_tree.patch manually only if you specifically need the diff form instead of the copied files.
EOF

printf '%s\n' "${SNAPSHOT_DIR#$PROJECT_ROOT/}"
