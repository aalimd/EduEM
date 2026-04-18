#!/usr/bin/env bash
set -u

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
BASE_URL="${BASE_URL:-http://localhost/EduBasic}"
PHP_BIN="${PHP_BIN:-php}"
CURL_BIN="${CURL_BIN:-curl}"
RAW_UPLOAD_URL="${RAW_UPLOAD_URL:-}"
SKIP_RELEASE_BUILD="${SKIP_RELEASE_BUILD:-false}"

PASS_COUNT=0
FAIL_COUNT=0

pass() {
  printf '[PASS] %s\n' "$1"
  PASS_COUNT=$((PASS_COUNT + 1))
}

fail() {
  printf '[FAIL] %s\n' "$1"
  FAIL_COUNT=$((FAIL_COUNT + 1))
}

info() {
  printf '[INFO] %s\n' "$1"
}

check_command() {
  if command -v "$1" >/dev/null 2>&1; then
    pass "Dependency available: $1"
  else
    fail "Missing required command: $1"
  fi
}

check_php_lint() {
  local files=(
    "bootstrap.php"
    "includes/asset_helpers.php"
    "includes/header.php"
    "includes/performance_monitor.php"
    "auth/login.php"
    "auth/register.php"
    "auth/reset_password.php"
    "auth/verify_2fa.php"
    "auth/verify_email.php"
    "scripts/build_release.php"
    "scripts/security/migrate_course_uploads_to_private_storage.php"
  )

  local file
  local lint_failed=0
  for file in "${files[@]}"; do
    if ! "$PHP_BIN" -l "$PROJECT_ROOT/$file" >/dev/null 2>&1; then
      fail "PHP lint failed: $file"
      lint_failed=1
    fi
  done

  if [[ $lint_failed -eq 0 ]]; then
    pass "PHP lint passed for critical remediation files"
  fi
}

check_shell_tooling() {
  local files=(
    "scripts/qa/create_rollback_snapshot.sh"
    "scripts/qa/restore_rollback_snapshot.sh"
    "scripts/qa/run_remediation_smoke_checks.sh"
  )

  local file
  local syntax_failed=0
  for file in "${files[@]}"; do
    if ! bash -n "$PROJECT_ROOT/$file" >/dev/null 2>&1; then
      fail "Shell syntax check failed: $file"
      syntax_failed=1
    fi
  done

  if [[ $syntax_failed -eq 0 ]]; then
    pass "Shell syntax passed for remediation QA tools"
  fi
}

check_course_generator_asset_paths() {
  local files=(
    "$PROJECT_ROOT/admin/course_template.php"
    "$PROJECT_ROOT/admin/create_html_course.php"
    "$PROJECT_ROOT/admin/includes/course_functions.php"
  )

  local file
  local failed=0
  for file in "${files[@]}"; do
    if ! grep -Fq '../../assets/vendor/fontawesome/css/all.min.css' "$file"; then
      fail "Missing normalized local Font Awesome path in ${file#$PROJECT_ROOT/}"
      failed=1
    fi

    if ! grep -Fq '../../assets/css/site-fonts.css' "$file"; then
      fail "Missing normalized local font path in ${file#$PROJECT_ROOT/}"
      failed=1
    fi

    if grep -Eq 'href="\\.\\./assets/vendor/fontawesome/css/all\\.min\\.css"' "$file"; then
      fail "Found stale relative Font Awesome path in ${file#$PROJECT_ROOT/}"
      failed=1
    fi

    if grep -Eq 'href="\\.\\./assets/css/site-fonts\\.css"' "$file"; then
      fail "Found stale relative font path in ${file#$PROJECT_ROOT/}"
      failed=1
    fi
  done

  if [[ $failed -eq 0 ]]; then
    pass "Course generators point shared local assets at the published course path"
  fi
}

check_dynamic_tailwind_runtime_local() {
  local runtime_file="$PROJECT_ROOT/assets/vendor/tailwind/tailwind-browser-3.4.17.min.js"
  local files=(
    "$PROJECT_ROOT/admin/course_template.php"
    "$PROJECT_ROOT/admin/create_html_course.php"
    "$PROJECT_ROOT/admin/includes/course_functions.php"
    "$PROJECT_ROOT/student/view_course.php"
  )

  if [[ ! -f "$runtime_file" ]]; then
    fail "Missing self-hosted Tailwind browser runtime asset"
    return
  fi

  local file
  local failed=0
  for file in "${files[@]}"; do
    if ! grep -q 'tailwind-browser-3.4.17.min.js' "$file"; then
      fail "Missing self-hosted Tailwind runtime reference in ${file#$PROJECT_ROOT/}"
      failed=1
    fi

    if grep -q 'cdn.tailwindcss.com' "$file"; then
      fail "Found stale remote Tailwind CDN reference in ${file#$PROJECT_ROOT/}"
      failed=1
    fi
  done

  if [[ $failed -eq 0 ]]; then
    pass "Dynamic course authoring/viewer paths use the self-hosted Tailwind runtime"
  fi
}

check_course_hardening_cli_output() {
  local output
  if ! output="$("$PHP_BIN" "$PROJECT_ROOT/scripts/secure_courses.php" 2>&1)"; then
    fail "Course hardening dry-run failed"
    printf '%s\n' "$output"
    return
  fi

  if [[ "$output" =~ ^FILES=[0-9]+\ CHANGED=[0-9]+\ SKIPPED=[0-9]+\ ERRORS=[0-9]+\ APPLY=0$ ]]; then
    pass "Course hardening dry-run stays quiet in CLI mode"
  else
    fail "Course hardening dry-run emitted unexpected CLI noise"
    printf '%s\n' "$output"
  fi
}

check_bootstrap_defaults() {
  local output
  if ! output="$("$PHP_BIN" -r "require '$PROJECT_ROOT/bootstrap.php'; echo (class_exists('PerformanceMonitor', false) ? '1' : '0') . ',' . (class_exists('QueryOptimizer', false) ? '1' : '0');" 2>/dev/null)"; then
    fail "Bootstrap default instrumentation check failed"
    return
  fi

  if [[ "$output" == "0,0" ]]; then
    pass "Bootstrap leaves PerformanceMonitor and QueryOptimizer unloaded by default"
  else
    fail "Bootstrap unexpectedly autoloaded PerformanceMonitor/QueryOptimizer ($output)"
  fi
}

check_rollback_restore_preview() {
  local snapshot_root="$PROJECT_ROOT/tmp/rollback_snapshots"
  local output

  if [[ ! -d "$snapshot_root" ]] || ! find "$snapshot_root" -mindepth 1 -maxdepth 1 -type d | grep -q .; then
    info "Skipping rollback restore preview (no snapshots found)"
    return
  fi

  if ! output="$(bash "$PROJECT_ROOT/scripts/qa/restore_rollback_snapshot.sh" --latest --dry-run 2>&1)"; then
    fail "Rollback restore preview failed"
    printf '%s\n' "$output"
    return
  fi

  if printf '%s' "$output" | grep -q 'Dry run complete'; then
    pass "Rollback restore tool can preview the latest snapshot safely"
  else
    fail "Rollback restore preview did not report a clean dry-run"
  fi
}

final_http_status() {
  "$CURL_BIN" -sLI "$1" | awk '/^HTTP/{code=$2} END{print code}'
}

check_asset_cache_header() {
  local headers
  if ! headers="$("$CURL_BIN" -sI "$BASE_URL/assets/style.css")"; then
    fail "Unable to fetch static asset headers from $BASE_URL"
    return
  fi

  if printf '%s' "$headers" | grep -qi 'Cache-Control: public, max-age=31536000, immutable'; then
    pass "Static CSS assets advertise long-lived immutable caching"
  else
    fail "Static CSS asset cache header is missing or incorrect"
  fi
}

check_vendor_asset_availability() {
  local fontawesome_status
  local tailwind_runtime_status

  fontawesome_status="$(final_http_status "$BASE_URL/assets/vendor/fontawesome/css/all.min.css")"
  if [[ "$fontawesome_status" == "200" ]]; then
    pass "Self-hosted Font Awesome CSS is reachable"
  else
    fail "Expected self-hosted Font Awesome CSS to return 200, got $fontawesome_status"
  fi

  tailwind_runtime_status="$(final_http_status "$BASE_URL/assets/vendor/tailwind/tailwind-browser-3.4.17.min.js")"
  if [[ "$tailwind_runtime_status" == "200" ]]; then
    pass "Self-hosted Tailwind browser runtime is reachable"
  else
    fail "Expected self-hosted Tailwind browser runtime to return 200, got $tailwind_runtime_status"
  fi
}

check_versioned_assets() {
  local page_name="$1"
  local page_url="$2"
  local html

  if ! html="$("$CURL_BIN" -sL "$page_url")"; then
    fail "Unable to fetch $page_name page"
    return
  fi

  if printf '%s' "$html" | grep -q 'assets/css/dark-mode.css?v=' && \
     printf '%s' "$html" | grep -q 'assets/js/theme-core.js?v='; then
    pass "$page_name page renders versioned local assets"
  else
    fail "$page_name page is missing expected versioned local asset URLs"
  fi
}

check_local_frontend_assets() {
  local page_name="$1"
  local page_url="$2"
  local html

  if ! html="$("$CURL_BIN" -sL "$page_url")"; then
    fail "Unable to fetch $page_name page for local asset verification"
    return
  fi

  if printf '%s' "$html" | grep -q 'assets/css/site-fonts.css' && \
     printf '%s' "$html" | grep -q 'assets/vendor/fontawesome/css/all.min.css' && \
     printf '%s' "$html" | grep -q 'tailwind-public.css'; then
    pass "$page_name page uses local fonts/icons/Tailwind assets"
  else
    fail "$page_name page is missing expected local frontend asset links"
  fi

  if printf '%s' "$html" | grep -Eq 'cdn\.tailwindcss\.com|cdnjs\.cloudflare\.com/ajax/libs/font-awesome|fonts\.googleapis\.com'; then
    fail "$page_name page still references a removed public CDN"
  else
    pass "$page_name page no longer references removed public CDNs"
  fi
}

check_healthcheck_denied() {
  local status
  status="$(final_http_status "$BASE_URL/health_check.php")"

  if [[ "$status" == "403" ]]; then
    pass "Unauthenticated health check request is denied"
  else
    fail "Expected unauthenticated health check to return 403, got $status"
  fi
}

check_optional_raw_upload_url() {
  if [[ -z "$RAW_UPLOAD_URL" ]]; then
    info "Skipping raw upload URL check (set RAW_UPLOAD_URL to enable it)"
    return
  fi

  local status
  status="$("$CURL_BIN" -s -o /dev/null -w '%{http_code}' "$RAW_UPLOAD_URL")"
  if [[ "$status" == "403" || "$status" == "404" ]]; then
    pass "Raw upload URL is blocked ($status)"
  else
    fail "Expected blocked raw upload URL, got HTTP $status"
  fi
}

check_release_artifact() {
  local output
  local zip_path
  local zip_entries

  if [[ "$SKIP_RELEASE_BUILD" == "true" ]]; then
    zip_path="$(ls -t "$PROJECT_ROOT"/release/EduBasic_release_*.zip 2>/dev/null | head -n 1)"
    if [[ -z "$zip_path" ]]; then
      fail "SKIP_RELEASE_BUILD=true but no existing release archive was found"
      return
    fi
  else
    if ! output="$(cd "$PROJECT_ROOT" && "$PHP_BIN" scripts/build_release.php 2>&1)"; then
      fail "Release build script failed"
      printf '%s\n' "$output"
      return
    fi
    zip_path="$(printf '%s\n' "$output" | awk -F= '/^ZIP=/{print $2}')"
  fi

  if [[ -z "$zip_path" || ! -f "$zip_path" ]]; then
    fail "Release archive path could not be resolved"
    return
  fi

  if ! zip_entries="$(unzip -Z -1 "$zip_path")"; then
    fail "Unable to inspect release archive contents"
    return
  fi

  local bad_entries=()
  local entry
  while IFS= read -r entry; do
    case "$entry" in
      .git|.git/*|.github|.github/*|release|release/*|reports|reports/*)
        bad_entries+=("$entry")
        ;;
      node_modules|node_modules/*)
        bad_entries+=("$entry")
        ;;
      uploads/course_*|uploads/course_*/*)
        bad_entries+=("$entry")
        ;;
      logs/)
        ;;
      logs/*)
        [[ "$entry" == "logs/.htaccess" ]] || bad_entries+=("$entry")
        ;;
      backups/)
        ;;
      backups/*)
        [[ "$entry" == "backups/.htaccess" ]] || bad_entries+=("$entry")
        ;;
      tmp/)
        ;;
      tmp/*)
        [[ "$entry" == "tmp/.htaccess" ]] || bad_entries+=("$entry")
        ;;
    esac
  done <<< "$zip_entries"

  if [[ ${#bad_entries[@]} -eq 0 ]]; then
    pass "Release archive excludes repository/runtime/private payloads"
  else
    fail "Release archive contains excluded entries: ${bad_entries[*]}"
    return
  fi

  if printf '%s\n' "$zip_entries" | grep -qx 'assets/vendor/tailwind/tailwind-browser-3.4.17.min.js'; then
    pass "Release archive includes the self-hosted Tailwind runtime"
  else
    fail "Release archive is missing the self-hosted Tailwind runtime"
  fi
}

main() {
  info "Project root: $PROJECT_ROOT"
  info "Base URL: $BASE_URL"

  check_command "$PHP_BIN"
  check_command "$CURL_BIN"
  check_command unzip

  check_php_lint
  check_shell_tooling
  check_course_generator_asset_paths
  check_dynamic_tailwind_runtime_local
  check_course_hardening_cli_output
  check_bootstrap_defaults
  check_rollback_restore_preview
  check_asset_cache_header
  check_vendor_asset_availability
  check_versioned_assets "Login" "$BASE_URL/auth/login.php"
  check_versioned_assets "Reset password" "$BASE_URL/auth/reset_password.php"
  check_local_frontend_assets "Login" "$BASE_URL/auth/login.php"
  check_local_frontend_assets "Landing" "$BASE_URL/"
  check_healthcheck_denied
  check_optional_raw_upload_url
  check_release_artifact

  printf '\nSummary: %d passed, %d failed\n' "$PASS_COUNT" "$FAIL_COUNT"

  if [[ $FAIL_COUNT -gt 0 ]]; then
    exit 1
  fi
}

main "$@"
