# Hostinger PHP 8.4 deploy checklist

Do **not** run production changes until you choose to. Local baseline is already PHP 8.4.19.

## Before deploy
1. Set Hostinger multi-PHP for the site document root to **PHP 8.4.x**
2. Confirm extensions: `pdo_mysql`, `mbstring`, `openssl`, `json`, `ctype`, `filter`, `hash`, `session`
3. Deploy code with `composer install --no-dev --optimize-autoloader` on the server (or ship `vendor/` if that is your process)
4. Ensure `.env` production secrets (DB, mail, app URL) — never commit `.env`
5. Keep or re-apply Hostinger PHP handler rules; strip local Valet/XAMPP-only `.htaccess` PHP-FPM block if your release builder does not already
6. **Cleanup leftovers** (safe auto-remove of dead files + local `.htaccess` block):
   ```bash
   php scripts/hostinger_cleanup.php           # dry-run first
   php scripts/hostinger_cleanup.php --apply   # delete known junk
   ```
   Never deletes `.env`, `uploads/`, `courses/`, `vendor/`, or core app code.

## After deploy
1. Hit `/api/version` — expect `"php_ok": true`, `"min_required": "8.4.0"`
2. Smoke: home, login, student courses, one free course (logged in), admin dashboard
3. Watch `logs/` or Hostinger error log for `Deprecated` / `TypeError` / `Fatal`
4. Optional: run `php scripts/audit_php84.php` over the deployed tree via SSH

## Notes
- Local XAMPP Apache may still report 8.2 globally; EduBasic is routed to PHP 8.4 FPM via Valet socket / `.htaccess` locally
- Release builder should strip `BEGIN/END EDUBASIC_LOCAL_PHP84` blocks from `.htaccess`
