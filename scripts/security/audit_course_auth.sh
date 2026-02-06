#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/../.." && pwd)"
COURSES_DIR="${PROJECT_ROOT}/courses"

# Public demo courses that are intentionally accessible without authentication.
ALLOWLIST=("AbdominalPainDemo")

is_allowlisted() {
    local name="$1"
    local item
    for item in "${ALLOWLIST[@]}"; do
        if [[ "$item" == "$name" ]]; then
            return 0
        fi
    done
    return 1
}

missing_auth=()
total_courses=0

while IFS= read -r course_file; do
    total_courses=$((total_courses + 1))
    course_name="$(basename "$(dirname "$course_file")")"

    if is_allowlisted "$course_name"; then
        continue
    fi

    if ! grep -q "course_auth.php" "$course_file"; then
        missing_auth+=("$course_file")
    fi
done < <(find "$COURSES_DIR" -mindepth 2 -maxdepth 2 -type f -name "index.php" | sort)

echo "Audited courses: $total_courses"
echo "Allowlisted public demos: ${ALLOWLIST[*]}"

if [[ ${#missing_auth[@]} -gt 0 ]]; then
    echo "FAILED: Non-demo courses missing course_auth.php:"
    printf ' - %s\n' "${missing_auth[@]}"
    exit 1
fi

echo "PASS: All non-demo course entry points include course_auth.php."
