# Testing Guide - Edu EM Platform Security Fixes

**Date:** $(date)
**Purpose:** Comprehensive testing guide for all security fixes applied

---

## 🧪 PRE-DEPLOYMENT TESTING CHECKLIST

### 1. Database Configuration Tests

#### Test 1.1: Environment Variables
- [ ] Verify `.env` file exists and contains all required variables
- [ ] Verify no hardcoded credentials in `config/db.php`
- [ ] Test database connection with production credentials
- [ ] Verify database connection fails gracefully if credentials missing

**How to Test:**
```bash
# Check if .env file exists
ls -la .env

# Verify no hardcoded credentials
grep -r "your_hostinger_database\|your_production_database_password" config/db.php
# Should return no results
```

#### Test 1.2: Database Schema Import
- [ ] Import `install/fresh_structure.sql` successfully
- [ ] Import `config/schema_alignment.sql` successfully
- [ ] Import `install/course_buttons_schema.sql` successfully
- [ ] Verify all tables created correctly
- [ ] Run `config/add_performance_indexes.sql` to add indexes

**How to Test:**
1. Open phpMyAdmin
2. Select your database
3. Import each SQL file one by one
4. Check for any errors
5. Verify tables exist: `SHOW TABLES;`

---

### 2. Authentication & Security Tests

#### Test 2.1: Login Functionality
- [ ] Test login with valid credentials (should succeed)
- [ ] Test login with invalid credentials (should fail)
- [ ] Test login with non-existent user (should fail)
- [ ] Verify password field is included in query
- [ ] Test login with unverified email (should redirect to verification)
- [ ] Test login with pending approval (should show message)
- [ ] Test login with deactivated account (should show message)
- [ ] Test login without active subscription (should redirect to subscription page)

**How to Test:**
1. Navigate to `auth/login.php` or `auth/login_simple.php`
2. Try logging in with various scenarios
3. Check browser console for errors
4. Verify redirects work correctly
5. For a student without active plan, verify redirect to `student/subscription.php`

#### Test 2.2: CSRF Protection
- [ ] Submit login form without CSRF token (should fail)
- [ ] Submit login form with invalid CSRF token (should fail)
- [ ] Submit login form with valid CSRF token (should succeed)
- [ ] Verify CSRF token regenerates after login

**How to Test:**
1. Open login page
2. View page source and find CSRF token
3. Try submitting form without token (remove hidden input)
4. Try submitting with modified token
5. Verify error messages appear

#### Test 2.3: Rate Limiting
- [ ] Attempt 5 failed logins from same IP (should succeed)
- [ ] Attempt 6th failed login (should be blocked)
- [ ] Wait 5 minutes and try again (should work)
- [ ] Verify rate limit message appears
- [ ] Check error logs for rate limit entries

**How to Test:**
1. Try logging in with wrong password 5 times
2. On 6th attempt, verify rate limit message
3. Check `logs/security.log` for entries
4. Wait 5 minutes and try again

#### Test 2.4: Demo Credentials Removal
- [ ] Try logging in with `student/student123` (should fail)
- [ ] Try logging in with `admin/admin123` (should fail)
- [ ] Try logging in with `instructor/instructor123` (should fail)
- [ ] Verify demo credentials not displayed in UI

**How to Test:**
1. Navigate to login page
2. Verify no demo credentials shown
3. Try using old demo credentials
4. Should all fail

---

### 3. API Security Tests

#### Test 3.1: CORS Configuration
- [ ] Test API call from same domain (should work)
- [ ] Test API call from different domain (should be blocked)
- [ ] Verify CORS headers are set correctly
- [ ] Test preflight OPTIONS requests

**How to Test:**
```javascript
// From browser console on same domain
fetch('/api/enrollment.php?action=get_enrollments')
  .then(r => r.json())
  .then(console.log);
// Should work

// From different domain (use Postman or curl)
curl -H "Origin: https://malicious-site.com" \
     https://yourdomain.com/api/enrollment.php
// Should be blocked or return error
```

#### Test 3.2: API Authentication
- [ ] Test API without authentication (should fail)
- [ ] Test API with valid session (should work)
- [ ] Test API with expired session (should fail)

**How to Test:**
1. Logout from application
2. Try accessing API endpoints
3. Should return 401 Unauthorized
4. Login and try again
5. Should work

---

### 4. Password Security Tests

#### Test 4.1: Password Hashing
- [ ] Register new user (password should be hashed)
- [ ] Verify password stored as hash in database
- [ ] Test login with correct password (should work)
- [ ] Test login with wrong password (should fail)
- [ ] Verify ARGON2ID or BCRYPT hash used

**How to Test:**
1. Register new user
2. Check database: `SELECT password FROM users WHERE email = 'test@example.com';`
3. Verify password starts with `$2y$` (BCRYPT) or `$argon2id$` (ARGON2ID)
4. Try logging in

#### Test 4.2: Password Hash Fallback
- [ ] Test on server without ARGON2ID support
- [ ] Verify BCRYPT fallback works
- [ ] Verify passwords still verify correctly

**How to Test:**
1. Check PHP version: `php -v`
2. Check if ARGON2ID available: `php -r "echo defined('PASSWORD_ARGON2ID') ? 'yes' : 'no';"`
3. Register user and check hash format

---

### 5. Input Validation Tests

#### Test 5.1: String Sanitization
- [ ] Test form submission with special characters
- [ ] Test form submission with HTML tags
- [ ] Test form submission with SQL injection attempts
- [ ] Verify all inputs properly sanitized

**How to Test:**
Try submitting forms with:
- `<script>alert('xss')</script>`
- `'; DROP TABLE users; --`
- `" OR "1"="1`
- Verify none execute

#### Test 5.2: Email Validation
- [ ] Test with valid email (should work)
- [ ] Test with invalid email (should fail)
- [ ] Test with SQL injection in email (should fail)

**How to Test:**
Try registering with:
- `valid@email.com` ✓
- `invalid.email` ✗
- `test@email.com'; DROP TABLE users; --` ✗

---

### 6. Database Schema Tests

#### Test 6.1: Schema Import
- [ ] Import all schema files without errors
- [ ] Verify no `subscription_id` column error
- [ ] Verify user activation columns added correctly
- [ ] Verify all indexes created

**How to Test:**
1. Import schemas in order:
   - `install/fresh_structure.sql`
   - `config/schema_alignment.sql`
   - `install/course_buttons_schema.sql`
   - `add_performance_indexes.sql`
2. Check for errors
3. Verify tables: `SHOW TABLES;`
4. Verify indexes: `SHOW INDEXES FROM users;`

#### Test 6.2: MySQL Compatibility
- [ ] Test on MySQL 5.7+
- [ ] Test on MariaDB 10.2+
- [ ] Verify `ADD COLUMN IF NOT EXISTS` workaround works

**How to Test:**
1. Check MySQL version: `SELECT VERSION();`
2. Run user activation schema
3. Verify columns added without errors

---

### 7. Error Handling Tests

#### Test 7.1: Error Messages
- [ ] Verify no sensitive information in error messages
- [ ] Verify user-friendly error pages shown
- [ ] Verify errors logged to files
- [ ] Test database connection failure handling

**How to Test:**
1. Break database connection (wrong password)
2. Try accessing application
3. Should show friendly error, not database details
4. Check `logs/error.log` for technical details

#### Test 7.2: Security Event Logging
- [ ] Verify failed login attempts logged
- [ ] Verify rate limit events logged
- [ ] Verify CSRF failures logged
- [ ] Check log file accessibility

**How to Test:**
1. Try failed login
2. Check `logs/security.log`
3. Should see entry with IP and username
4. Verify logs readable via file manager

---

### 8. Performance Tests

#### Test 8.1: Database Query Performance
- [ ] Test user lookup queries (should be fast)
- [ ] Test course listing queries (should be fast)
- [ ] Test enrollment queries (should be fast)
- [ ] Verify indexes being used

**How to Test:**
```sql
-- Check if indexes are used
EXPLAIN SELECT * FROM users WHERE email = 'test@example.com';
-- Should show "Using index"

-- Check query performance
SET profiling = 1;
SELECT * FROM users WHERE email = 'test@example.com';
SHOW PROFILES;
```

#### Test 8.2: Rate Limiting Performance
- [ ] Test rate limiting doesn't slow down requests
- [ ] Verify cache files cleaned up
- [ ] Test concurrent requests

**How to Test:**
1. Make multiple rapid requests
2. Verify response times acceptable
3. Check temp directory for cache files
4. Verify old cache files cleaned

---

## 🐛 TROUBLESHOOTING

### Common Issues

#### Issue: Database Connection Fails
**Solution:**
1. Check `.env` file has correct credentials
2. Verify database exists
3. Check database user has proper permissions
4. Verify `DB_HOST` is correct (usually `localhost` on Hostinger)

#### Issue: CSRF Token Errors
**Solution:**
1. Clear browser cookies
2. Verify session directory is writable
3. Check `CSRF_SECRET` in `.env` file
4. Regenerate CSRF token

#### Issue: Rate Limiting Too Aggressive
**Solution:**
1. Adjust limits in `auth/login.php`:
   ```php
   checkRateLimit($rateLimitKey, 5, 300) // 5 attempts, 5 minutes
   ```
2. Change to higher values if needed
3. Clear rate limit cache files

#### Issue: CORS Errors
**Solution:**
1. Verify `APP_URL` in `.env` matches your domain
2. Check CORS headers in browser dev tools
3. Verify `cors_helper.php` is included
4. Test from same domain first

---

## ✅ FINAL VERIFICATION

Before going live, verify:

- [ ] All critical fixes tested and working
- [ ] All high-priority fixes tested and working
- [ ] Database schemas imported successfully
- [ ] No errors in error logs
- [ ] Login works correctly
- [ ] API endpoints secure
- [ ] Rate limiting functional
- [ ] CSRF protection working
- [ ] No demo credentials accessible
- [ ] Performance acceptable

---

## 📝 TEST RESULTS TEMPLATE

```
Date: ___________
Tester: ___________

Database Tests: [ ] Pass [ ] Fail
Authentication Tests: [ ] Pass [ ] Fail
API Security Tests: [ ] Pass [ ] Fail
Password Security Tests: [ ] Pass [ ] Fail
Input Validation Tests: [ ] Pass [ ] Fail
Schema Tests: [ ] Pass [ ] Fail
Error Handling Tests: [ ] Pass [ ] Fail
Performance Tests: [ ] Pass [ ] Fail

Issues Found:
1. 
2. 
3. 

Overall Status: [ ] Ready for Production [ ] Needs Fixes
```

---

**Remember:** Always test in a staging environment before deploying to production!
