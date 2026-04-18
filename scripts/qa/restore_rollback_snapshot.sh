#!/usr/bin/env bash
set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
SNAPSHOT_ROOT="$PROJECT_ROOT/tmp/rollback_snapshots"

SNAPSHOT_SELECTOR=""
USE_LATEST=false
DRY_RUN=false
ASSUME_YES=false
RESTORE_TRACKED=true
RESTORE_UNTRACKED=true

usage() {
  cat <<'EOF'
Usage:
  scripts/qa/restore_rollback_snapshot.sh --list
  scripts/qa/restore_rollback_snapshot.sh <snapshot_name> [--dry-run] [--yes]
  scripts/qa/restore_rollback_snapshot.sh --latest [--dry-run] [--yes]

Options:
  --list           Show available rollback snapshots.
  --latest         Use the newest snapshot directory.
  --dry-run        Show what would be restored without copying files.
  --yes            Confirm overwrite of captured files.
  --tracked-only   Restore only tracked files captured in the snapshot.
  --untracked-only Restore only untracked files captured in the snapshot.
  --help           Show this help message.

Notes:
  - This tool restores files that were captured inside tracked/ and untracked/.
  - It does not remove newer files that were created after the snapshot.
  - Older snapshots that only contain patch files can still be inspected, but they
    cannot be restored automatically by this tool.
EOF
}

list_snapshots() {
  if [[ ! -d "$SNAPSHOT_ROOT" ]]; then
    printf 'No rollback snapshot directory found at %s\n' "$SNAPSHOT_ROOT"
    return 0
  fi

  local found=false
  local dir name created_at has_copies
  while IFS= read -r dir; do
    [[ -n "$dir" ]] || continue
    [[ -d "$dir" ]] || continue
    found=true
    name="$(basename "$dir")"
    created_at="unknown"
    has_copies="no"

    if [[ -f "$dir/metadata.txt" ]]; then
      created_at="$(awk -F= '/^created_at_utc=/{print $2}' "$dir/metadata.txt" | head -n 1)"
      [[ -n "$created_at" ]] || created_at="unknown"
    fi

    if [[ -d "$dir/tracked" || -d "$dir/untracked" ]]; then
      has_copies="yes"
    fi

    printf '%s  created_at=%s  restorable=%s\n' "$name" "$created_at" "$has_copies"
  done < <(find "$SNAPSHOT_ROOT" -mindepth 1 -maxdepth 1 -type d | LC_ALL=C sort -r)

  if [[ "$found" != true ]]; then
    printf 'No rollback snapshots found under %s\n' "$SNAPSHOT_ROOT"
  fi
}

count_files_in_tree() {
  local source_root="$1"
  local count=0
  local file

  [[ -d "$source_root" ]] || {
    printf '0'
    return
  }

  while IFS= read -r file; do
    [[ -n "$file" ]] || continue
    count=$((count + 1))
  done < <(find "$source_root" -type f | LC_ALL=C sort)

  printf '%d' "$count"
}

restore_tree() {
  local label="$1"
  local source_root="$2"
  local restored_count=0
  local source_path relative_path destination_path

  if [[ ! -d "$source_root" ]]; then
    printf 'No %s directory found in snapshot; skipping.\n' "$label"
    return 0
  fi

  while IFS= read -r source_path; do
    [[ -n "$source_path" ]] || continue
    relative_path="${source_path#$source_root/}"
    destination_path="$PROJECT_ROOT/$relative_path"

    if [[ "$DRY_RUN" == true ]]; then
      printf '[DRY-RUN] restore %s -> %s\n' "$relative_path" "$destination_path"
    else
      mkdir -p "$(dirname "$destination_path")"
      cp -p "$source_path" "$destination_path"
      printf '[RESTORED] %s\n' "$relative_path"
    fi

    restored_count=$((restored_count + 1))
  done < <(find "$source_root" -type f | LC_ALL=C sort)

  if [[ $restored_count -eq 0 ]]; then
    printf 'No %s files were captured in this snapshot.\n' "$label"
  else
    printf '%s files processed: %d\n' "$label" "$restored_count"
  fi
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    --list)
      list_snapshots
      exit 0
      ;;
    --latest)
      USE_LATEST=true
      ;;
    --dry-run)
      DRY_RUN=true
      ;;
    --yes)
      ASSUME_YES=true
      ;;
    --tracked-only)
      RESTORE_UNTRACKED=false
      ;;
    --untracked-only)
      RESTORE_TRACKED=false
      ;;
    --help|-h)
      usage
      exit 0
      ;;
    --*)
      printf 'Unknown option: %s\n\n' "$1" >&2
      usage >&2
      exit 1
      ;;
    *)
      if [[ -n "$SNAPSHOT_SELECTOR" ]]; then
        printf 'Only one snapshot selector can be provided.\n\n' >&2
        usage >&2
        exit 1
      fi
      SNAPSHOT_SELECTOR="$1"
      ;;
  esac
  shift
done

if [[ "$RESTORE_TRACKED" != true && "$RESTORE_UNTRACKED" != true ]]; then
  printf 'Nothing selected to restore. Choose tracked and/or untracked content.\n' >&2
  exit 1
fi

if [[ ! -d "$SNAPSHOT_ROOT" ]]; then
  printf 'Rollback snapshot root does not exist: %s\n' "$SNAPSHOT_ROOT" >&2
  exit 1
fi

if [[ "$USE_LATEST" == true ]]; then
  latest_snapshot_dir="$(find "$SNAPSHOT_ROOT" -mindepth 1 -maxdepth 1 -type d | LC_ALL=C sort -r | head -n 1)"
  if [[ -z "$latest_snapshot_dir" ]]; then
    printf 'No rollback snapshots are available under %s\n' "$SNAPSHOT_ROOT" >&2
    exit 1
  fi
  SNAPSHOT_SELECTOR="$(basename "$latest_snapshot_dir")"
fi

if [[ -z "$SNAPSHOT_SELECTOR" ]]; then
  usage >&2
  exit 1
fi

SNAPSHOT_DIR="$SNAPSHOT_ROOT/$SNAPSHOT_SELECTOR"

if [[ ! -d "$SNAPSHOT_DIR" ]]; then
  printf 'Snapshot not found: %s\n' "$SNAPSHOT_SELECTOR" >&2
  exit 1
fi

TRACKED_DIR="$SNAPSHOT_DIR/tracked"
UNTRACKED_DIR="$SNAPSHOT_DIR/untracked"

printf 'Snapshot: %s\n' "$SNAPSHOT_SELECTOR"
if [[ -f "$SNAPSHOT_DIR/metadata.txt" ]]; then
  awk -F= '
    /^created_at_utc=/{printf "Created at: %s\n", $2}
    /^branch=/{printf "Branch: %s\n", $2}
    /^head_short=/{printf "HEAD: %s\n", $2}
  ' "$SNAPSHOT_DIR/metadata.txt"
fi
printf 'Tracked copies: %s\n' "$(count_files_in_tree "$TRACKED_DIR")"
printf 'Untracked copies: %s\n' "$(count_files_in_tree "$UNTRACKED_DIR")"

if [[ ! -d "$TRACKED_DIR" && ! -d "$UNTRACKED_DIR" ]]; then
  printf 'This snapshot does not contain restorable file copies. Use the patch files manually if needed.\n' >&2
  exit 1
fi

if [[ "$DRY_RUN" != true && "$ASSUME_YES" != true ]]; then
  printf 'Refusing to overwrite files without explicit confirmation. Re-run with --yes or preview with --dry-run.\n' >&2
  exit 1
fi

if [[ "$DRY_RUN" == true ]]; then
  printf 'Restore preview only. No files will be overwritten.\n'
fi

if [[ "$RESTORE_TRACKED" == true ]]; then
  restore_tree "Tracked" "$TRACKED_DIR"
fi

if [[ "$RESTORE_UNTRACKED" == true ]]; then
  restore_tree "Untracked" "$UNTRACKED_DIR"
fi

if [[ "$DRY_RUN" == true ]]; then
  printf 'Dry run complete. Re-run with --yes to perform the restore.\n'
else
  printf 'Restore complete. Files created after the snapshot were not removed automatically.\n'
fi
