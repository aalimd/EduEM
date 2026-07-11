# Environment Configuration Guide

## Overview
The application now automatically detects whether it's running locally (XAMPP) or on Hostinger shared hosting, and configures itself accordingly.

## PHP version requirement

**Minimum: PHP 8.4.0** (enforced in `bootstrap.php` via `includes/php_requirements.php`).

- Local XAMPP ships PHP 8.2 globally; EduBasic is routed to **PHP 8.4 FPM** (Valet/Homebrew). See `docs/PHP_8.4_UPGRADE.md`.
- Hostinger: set the domain PHP version to **8.4** in hPanel.

## Automatic Environment Detection

The system automatically detects the environment based on:
- **Local (XAMPP)**: Detects `localhost`, `127.0.0.1`, `xampp`, `htdocs` in hostname or document root
- **Hostinger**: Detects `hostinger`, `hostingerapp.com`, `temp-domains.com` in hostname or document root

## Configuration Files

### 1. `.env` File
Create a `.env` file in the root directory based on `.env.example`:

**For Local Development (XAMPP):**
```env
APP_ENV=local
APP_DEBUG=true
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=edu_platform_local
```

**For Hostinger (Production):**
```env
APP_ENV=production
APP_DEBUG=false
DB_HOST=localhost
DB_USER=u123456789_youruser
DB_PASS=your_secure_password
DB_NAME=u123456789_yourdb
```

### 2. Manual Override (Optional)
If auto-detection doesn't work, you can manually set:
```env
HOSTINGER_MODE=true   # Force Hostinger mode
# or
HOSTINGER_MODE=false  # Force local mode
```

## Key Features

### 1. Environment Detection (`config/env.php`)
- **`EnvLoader::isLocal()`** - Returns true if running locally
- **`EnvLoader::isHostinger()`** - Returns true if running on Hostinger
- **`EnvLoader::isDebug()`** - Auto-enables debug mode locally
- **`EnvLoader::isProduction()`** - Returns true for production environments

### 2. Database Configuration (`config/db.php`)
- **Local**: Uses safe defaults (localhost, root, empty password)
- **Hostinger**: Requires explicit credentials from `.env`
- **Connection Timeout**: 30 seconds for Hostinger, 10 seconds for local
- **Alternative Hosts**: Automatically tries alternative database hosts on Hostinger

### 3. Session Management (`includes/session_manager.php`)
- **Local**: Uses project-specific session directory (`tmp/sessions`)
- **Hostinger**: Tries multiple writable paths, falls back to system temp
- **Security**: HTTPS-only cookies in production, HTTP allowed locally

### 4. Error Handling (`auth/login.php`)
- **Debug Mode**: Shows detailed error messages locally
- **Production Mode**: Shows generic "Login temporarily unavailable" message
- **Logging**: All errors logged to `logs/php_errors.log`

### 5. Subscription System (`includes/subscription_functions.php`)
- **Enabled (`true`)**: Users must explicitly enroll via the subscription page.
- **Disabled (`false`)**: Users are automatically enrolled when they access course content (default).
- **Configuration**: Set `SUBSCRIPTION_SYSTEM_ENABLED` in `.env`.

## Testing Your Configuration

### Run the Test Script
Access `test_environment.php` in your browser:
- **Local**: `http://localhost/Edu/test_environment.php`
- **Hostinger**: `https://yourdomain.com/test_environment.php`

The test script will show:
- ✅ Detected environment (local/hostinger/production)
- ✅ Database configuration and connection status
- ✅ Session configuration and functionality
- ✅ File permissions
- ✅ PHP configuration
- ✅ Required PHP extensions

## Troubleshooting

### Issue: "Login temporarily unavailable"
1. Check `logs/php_errors.log` for detailed error messages
2. Verify `.env` file exists and has correct database credentials
3. Run `test_environment.php` to diagnose issues
4. Check file permissions on `logs/` and `tmp/sessions/` directories

### Issue: Database Connection Failed
1. Verify database credentials in `.env` file
2. Check if database exists and user has proper permissions
3. On Hostinger, verify database host is `localhost`
4. Check `logs/php_errors.log` for connection errors

### Issue: Session Not Working
1. Check if `tmp/sessions/` directory exists and is writable (755 permissions)
2. Verify `logs/` directory exists and is writable
3. Check PHP `session.save_path` configuration
4. Review `logs/php_errors.log` for session errors

### Issue: Wrong Environment Detected
1. Manually set `HOSTINGER_MODE=true` or `HOSTINGER_MODE=false` in `.env`
2. Check `test_environment.php` output for detection details
3. Verify `HTTP_HOST` and `DOCUMENT_ROOT` values

## File Permissions

Ensure these directories exist and are writable:
```bash
# Local (XAMPP)
chmod 755 logs/
chmod 755 tmp/sessions/

# Hostinger (via File Manager)
logs/ - 755 permissions
tmp/sessions/ - 755 permissions
```

## Security Notes

1. **Never commit `.env` file** - It contains sensitive credentials
2. **Use `.env.example`** as a template
3. **Debug mode** is automatically disabled in production
4. **HTTPS cookies** are enforced in production environments
5. **Error messages** are hidden from users in production

## Migration from Old Configuration

If you're upgrading from the old configuration:
1. Copy `.env.example` to `.env`
2. Update database credentials in `.env`
3. Remove any hardcoded `HOSTINGER_MODE` settings (now auto-detected)
4. Test using `test_environment.php`
5. Verify login works in both environments

## Support

For issues:
1. Check `logs/php_errors.log` for error details
2. Run `test_environment.php` for diagnostics
3. Verify `.env` configuration matches your environment
4. Check file permissions on required directories

