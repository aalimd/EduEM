# PHP 8.4 Upgrade Guide — EM Edu Platform (EduBasic)

**Target runtime:** PHP **8.4+**  
**As of:** 2026-07  
**Why 8.4:** Best production baseline mid-2026 (active support through Dec 2026, security fixes through Dec 2028). PHP 8.5 is newer; 8.4 is the safer host-compatible default.

## What changed in the app

| Area | Change |
|------|--------|
| Minimum PHP | **8.4.0** (was 7.4 / 8.0) |
| Bootstrap | Hard fail with a clear page/CLI message if PHP is too old |
| Health / install | Version checks use shared `includes/php_requirements.php` |
| Composer | `php: >=8.4.0`, PSR-4 `EduBasic\`, **phpmailer/phpmailer** |
| Local XAMPP | `.htaccess` routes PHP to Homebrew/Valet **PHP 8.4 FPM** |
| Batch pass | Every app PHP file stamped + safe modernizations (`PHP_SAPI`, `str_contains`, …) |
| `src/` | `Version`, `ErrorHandler`, `JsonResponse`, `Csrf`, `Access`, `Connection`, `Str`, `Clock` |
| CSRF | `includes/csrf.php` delegates to `EduBasic\Security\Csrf` |
| API | `ApiResponse` typed + JSON flags; key endpoints use it |
| Tests | `composer test` (PHPUnit 11) |

Legacy page controllers remain procedural with BC wrappers. Prefer `src/EduBasic\...` for new work.

## Compatibility audit (2026-07)

- **~347** application PHP files
- **Syntax:** all files lint clean on PHP 8.4.19
- **Bootstrap:** loads successfully on PHP 8.4 CLI
- **Removed APIs:** no live `mysql_*`, `each()`, `create_function()`, `FILTER_SANITIZE_STRING` usage (already modernized)
- **Bundled PHPMailer:** OK on 8.4

## Local development (XAMPP)

### Current stack on this machine

| Component | Version / path |
|-----------|----------------|
| XAMPP Apache `libphp` (global) | PHP **8.2.4** |
| Homebrew / Valet FPM | PHP **8.4.19** |
| Socket | `/Users/aalimd/.config/valet/valet84.sock` |

EduBasic uses the same FCGI pattern as other local apps (`Amlak`, `Refd`): this project is forced to 8.4 via a **local-only** block in `.htaccess` (markers `BEGIN/END EDUBASIC_LOCAL_PHP84`). phpMyAdmin and other XAMPP apps keep 8.2.

`scripts/build_release.php` **strips** that block from packaged zips so Hostinger never receives the macOS FPM socket path.

### Requirements

1. PHP 8.4 FPM running (Valet or `brew services start php@8.4`)
2. Socket present: `ls -la ~/.config/valet/valet84.sock`
3. XAMPP Apache with `mod_proxy` + `mod_proxy_fcgi` (already enabled)
4. Root `.htaccess` contains the `EDUBASIC_LOCAL_PHP84` SetHandler block (already in repo for local dev)

### Verify

```bash
# CLI
/usr/local/opt/php@8.4/bin/php -v
cd /Applications/XAMPP/xamppfiles/htdocs/EduBasic
/usr/local/opt/php@8.4/bin/php -r "require 'bootstrap.php'; echo PHP_VERSION, PHP_EOL;"

# HTTP (should report 8.4.x)
curl -sS 'http://localhost/EduBasic/api/health' | head -c 500
# or open: http://localhost/EduBasic/health_check.php
```

### Optional: Directory block in XAMPP (needs sudo)

If you prefer Apache config over `.htaccess`, append to  
`/Applications/XAMPP/xamppfiles/etc/extra/httpd-xampp.conf`:

```apache
<Directory "/Applications/XAMPP/xamppfiles/htdocs/EduBasic">
    AllowOverride All
    Require all granted
    <IfModule mod_proxy_fcgi.c>
        <FilesMatch "\.php$">
            SetHandler "proxy:unix:/Users/aalimd/.config/valet/valet84.sock|fcgi://localhost/"
        </FilesMatch>
    </IfModule>
</Directory>
```

Then restart Apache:

```bash
sudo /Applications/XAMPP/xamppfiles/bin/httpd -k restart
# or use XAMPP Control Panel
```

A helper script lives at `scripts/apply_php84_xampp.sh` (requires sudo password).

### Rollback local 8.4 routing

Remove the “Local PHP 8.4” block from `.htaccess` (top of file). EduBasic will fall back to XAMPP’s global PHP 8.2 — but the app will refuse to start until PHP ≥ 8.4 is available.

## Hostinger (production)

1. hPanel → **Advanced** → **PHP Configuration** (or MultiPHP)
2. Select **PHP 8.4** for the domain/path that serves this app
3. Confirm extensions: `pdo_mysql`, `mbstring`, `openssl`, `json`, `curl`, `gd`, `intl`, `zip`, `fileinfo`
4. Hit `https://your-domain/api/health` or `health_check.php` and confirm `php.version` is 8.4.x

If Hostinger does not yet offer 8.4 on your plan, use the highest available **8.3** only as a temporary measure — you would need to lower `EDUBASIC_MIN_PHP` in `includes/php_requirements.php` (not recommended long term).

## Composer (optional)

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/EduBasic
composer install --no-dev   # production
composer install            # with PHPUnit for local
composer check-platform
```

`vendor/` is gitignored. Bootstrap loads `vendor/autoload.php` when present.

## Modernization roadmap (beyond version bump)

1. **Done:** min PHP 8.4, health gates, Composer skeleton, local FPM routing  
2. **Done:** `src/EduBasic\...` foundation (`Version`, `JsonResponse`, `Str`, `Clock`, `ErrorHandler`)  
3. **Done:** PHPUnit smoke tests (`composer test`) + public `/api/version`  
4. **Done:** session dead-option cleanup; PDO multi-statement guard; typed error handler  
5. **Next:** extract services (auth, courses, payments) from `includes/` into `src/`  
6. **Optional:** adopt PHP 8.5 after Hostinger/XAMPP support is confirmed  

### Dev commands

```bash
composer install
composer test
composer check-platform
composer audit-php84   # pattern scan for removed/deprecated APIs
```

Public version probe: `http://localhost/EduBasic/api/version`

## Troubleshooting

| Symptom | Likely cause | Fix |
|---------|--------------|-----|
| “PHP version too old” on localhost | Still on XAMPP 8.2 | Ensure FPM socket exists; check `.htaccess` block; restart Apache |
| 503 / empty response for `.php` | php-fpm not running | `brew services start php@8.4` or start Valet |
| Works CLI, fails browser | Apache not using FCGI handler | Confirm `.htaccess` or Directory block |
| Hostinger still 8.2/8.3 | Panel PHP not switched | Set PHP 8.4 in hPanel |
