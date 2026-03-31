# Edu EM Platform - Deployment Guide

## ✅ Setup Complete - Ready for Deployment

Your application has been configured for both local XAMPP development and Hostinger production deployment.

**🔒 SECURITY FIXES APPLIED:** All critical and high-priority security issues have been resolved. See `FIXES_APPLIED.md` for details.

---

## 🏠 Local XAMPP Setup (Already Configured)

### Database Setup
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create database: `edu_platform_local`
3. Import these files in order:
   - `install/fresh_structure.sql`
   - `config/schema_alignment.sql`
   - `install/course_buttons_schema.sql`
4. Or use MySQL CLI with `config/setup_database.sql`

### Testing Local Setup
1. Visit: `http://localhost/Edu/index_simple.php`
2. Check health: `http://localhost/Edu/health_check.php`
3. Admin system check: `http://localhost/Edu/admin/system_check.php`

---

## 🌐 Hostinger Production Deployment

### Step 1: Upload Files
1. Recommended: build a clean release ZIP locally (excludes `.env`, installer lock files, logs, backups)
2. Upload the ZIP to Hostinger `public_html` then extract it
2. Ensure file permissions are set:
   - Directories: 755
   - Files: 644

### Step 2: Database Setup
1. Create database and user in Hostinger (note DB name/user/pass)
2. Open the installer wizard in the browser:
   - `https://yourdomain.com/install/`
3. Enter DB credentials and complete the wizard
   - The installer imports `install/fresh_structure.sql`, `config/schema_alignment.sql`, and `install/course_buttons_schema.sql`
   - It creates `.env` automatically and locks installation with `install/.installed`

### Step 3: Environment Configuration
1. The installer writes `.env` automatically
2. Optional: update `.env` email settings later from the admin panel (or rerun installer on a fresh setup)

### Step 4: SSL Certificate
1. Install SSL certificate through Hostinger cPanel
2. Ensure your domain uses HTTPS

### Step 5: PHP Configuration
1. Verify PHP 8+ is selected in Hostinger cPanel
2. Check memory limit (256MB recommended)
3. Check execution time (45+ seconds recommended)

---

## 🔧 Configuration Files Created

### Local Environment
- ✅ `.env` - Configured for XAMPP development
- ✅ File permissions - logs/ and uploads/ directories set to 755

### Production Environment
- ✅ `config/production_env_template.txt` - Template for Hostinger
- ✅ `config/setup_database.sql` - CLI database initialization script
- ✅ `config/schema_alignment.sql` - Post-base schema alignment updates

---

## 🧪 Testing Checklist

**📋 For comprehensive testing guide, see `TESTING_GUIDE.md`**

### Local Testing
- [ ] Visit `http://localhost/Edu/index_simple.php`
- [ ] Check `health_check.php` shows "healthy" status
- [ ] Try admin login at `admin/system_check.php`
- [ ] Test user registration and login
- [ ] Verify course access and functionality
- [ ] Test CSRF protection (try submitting forms without token)
- [ ] Test rate limiting (5 failed login attempts should block 6th)
- [ ] Verify no demo credentials work

### Production Testing
- [ ] Visit your domain and check main page loads
- [ ] Test user registration process
- [ ] Verify email sending (check logs initially)
- [ ] Test admin panel functionality
- [ ] Check payment system integration
- [ ] Test API endpoints (verify CORS restrictions)
- [ ] Verify security features (rate limiting, CSRF, etc.)
- [ ] Check error logs for any issues

---

## 🚨 Important Notes

1. **Security**: Never commit `.env` files to version control
2. **Database**: Use different databases for local and production
3. **Backups**: Always backup before deployment
4. **Domains**: Update `APP_URL` in production `.env`
5. **SSL**: Always use HTTPS in production
6. **Installer**: After installation, restrict `/install/` access or delete the folder

---

## 🔍 Troubleshooting

### Database Connection Issues
- Check DB credentials in `.env`
- Verify database exists
- Check Hostinger database host (usually `localhost`)

### File Permission Issues
- Directories: 755
- Files: 644
- Logs folder: 755 (writable)

### Email Issues
- Check SMTP settings
- Verify credentials
- Test with log method first (`MAIL_MAILER=log`)

### Performance Issues
- Check PHP memory limit (256MB+)
- Check execution time (45+ seconds)
- Monitor error logs

---

## 📞 Support

If you encounter issues:
1. Check the health check page: `health_check.php`
2. Review error logs in `logs/` directory
3. Verify `.env` configuration
4. Test database connection manually

Your application is now ready for both local development and production deployment! 🚀
