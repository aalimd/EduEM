# Hostinger Deployment Guide

## Database Configuration for Hostinger

This guide explains how to configure the application to connect to the Hostinger database.

### Database Credentials

**Hostinger Production Database:**
- **Host:** `localhost`
- **Database Name:** `your_hostinger_database`
- **Username:** `your_hostinger_database_user`
- **Password:** `your_production_database_password`
- **Port:** `3306`

### Setup Instructions

#### Step 1: Create `.env` File on Hostinger

1. Upload the application files to your Hostinger server
2. Copy `config/env.example` to `.env` in the root directory
3. Edit the `.env` file with the Hostinger database credentials

#### Step 2: Configure `.env` File for Hostinger

Open the `.env` file and set the following values:

```env
APP_NAME="Edu EM Platform"
APP_ENV=production
APP_DEBUG=false
APP_URL="https://yourdomain.com/Edu"

HOSTINGER_MODE=true
APP_TIMEZONE="Asia/Riyadh"

# Database Configuration - HOSTINGER PRODUCTION
DB_HOST="localhost"
DB_PORT=3306
DB_NAME="your_hostinger_database"
DB_USER="your_hostinger_database_user"
DB_PASS="your_production_database_password"
```

**Important:** Replace `yourdomain.com` with your actual domain name.

#### Step 3: Verify Environment Detection

The application automatically detects the Hostinger environment based on:
- Server hostname containing `hostinger`, `hostingerapp.com`, or `temp-domains.com`
- `HOSTINGER_MODE=true` in `.env` file

#### Step 4: Test Database Connection

1. Access `test_environment.php` via your browser: `https://yourdomain.com/Edu/test_environment.php`
2. Verify that:
   - Environment is detected as "HOSTINGER"
   - Database connection is successful
   - All database credentials are displayed correctly

### Local Development Configuration

**Important:** Local development settings remain unchanged and will continue to work automatically.

When running on `localhost` (XAMPP), the application will:
- Automatically detect local environment
- Use default local database settings:
  - **Host:** `localhost`
  - **Database:** `edu_platform_local`
  - **Username:** `root`
  - **Password:** (empty)

### Environment Detection Logic

The application uses the following logic to determine the environment:

1. **Local Detection:**
   - Checks for `localhost`, `127.0.0.1`, `xampp`, `htdocs` in hostname
   - Checks for XAMPP paths in document root
   - Uses local database defaults

2. **Hostinger Detection:**
   - Checks for `hostinger`, `hostingerapp.com`, `temp-domains.com` in hostname
   - Checks for `HOSTINGER_MODE=true` in `.env`
   - Uses Hostinger database credentials from `.env`

### Security Notes

⚠️ **IMPORTANT SECURITY REMINDERS:**

1. **Never commit `.env` file** to version control (it's already in `.gitignore`)
2. **Keep `.env` file secure** - Set proper file permissions (644 recommended)
3. **Use strong passwords** - The database password is already set
4. **Enable HTTPS** - Always use HTTPS in production
5. **Regular backups** - Backup your database regularly

### Troubleshooting

#### Database Connection Fails

If the database connection fails on Hostinger:

1. **Check `.env` file exists** and contains correct credentials
2. **Verify database credentials** in Hostinger hPanel
3. **Check file permissions** - `.env` should be readable (644)
4. **Check error logs** - Review `logs/error.log` for detailed error messages
5. **Test connection** - Use `test_environment.php` to diagnose issues

#### Environment Not Detected Correctly

If the environment is not detected correctly:

1. **Check `HOSTINGER_MODE`** in `.env` file
2. **Verify server hostname** - Check `test_environment.php` output
3. **Manual override** - Set `HOSTINGER_MODE=true` in `.env`

### Files Modified

The following configuration files have been updated with Hostinger credentials:

- ✅ `config/env.example` - Example configuration with Hostinger credentials (commented)
- ✅ `config/production_env_template.txt` - Production template with Hostinger credentials

### Next Steps

After configuring the database:

1. ✅ Upload `install/fresh_structure.sql`, `config/schema_alignment.sql`, and `install/course_buttons_schema.sql` to Hostinger
2. ✅ Import the database files in that order using phpMyAdmin
3. ✅ Verify database connection using `test_environment.php`
4. ✅ Test the application functionality
5. ✅ Configure email settings (if needed)

### Support

For issues or questions:
- Check `logs/error.log` for detailed error messages
- Review `ENVIRONMENT_SETUP.md` for more environment configuration details
- Use `test_environment.php` to diagnose configuration issues
