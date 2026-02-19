-- =====================================================
-- Upgrade Script: Unify Email Settings (ZeptoMail)
-- Standardize email settings (ZeptoMail)
-- 
-- Run this SQL on your hosting database via phpMyAdmin
-- Run this query in phpMyAdmin on the hosting server
-- =====================================================
-- ZeptoMail Configuration
-- Host: smtp.zeptomail.com
-- Port: 587
-- Username: emailapikey
-- Encryption: tls
-- Update SMTP Settings (Primary)
UPDATE system_settings
SET setting_value = 'smtp.zeptomail.com'
WHERE setting_key = 'smtp_server';
UPDATE system_settings
SET setting_value = '587'
WHERE setting_key = 'smtp_port';
UPDATE system_settings
SET setting_value = 'emailapikey'
WHERE setting_key = 'smtp_username';
UPDATE system_settings
SET setting_value = 'YOUR_ZEPTOMAIL_API_KEY_HERE'
WHERE setting_key = 'smtp_password';
UPDATE system_settings
SET setting_value = 'tls'
WHERE setting_key = 'smtp_encryption';
-- Update Mail Fallback Settings
UPDATE system_settings
SET setting_value = 'smtp.zeptomail.com'
WHERE setting_key = 'mail_host';
UPDATE system_settings
SET setting_value = '587'
WHERE setting_key = 'mail_port';
UPDATE system_settings
SET setting_value = 'emailapikey'
WHERE setting_key = 'mail_username';
UPDATE system_settings
SET setting_value = 'YOUR_ZEPTOMAIL_API_KEY_HERE'
WHERE setting_key = 'mail_password';
UPDATE system_settings
SET setting_value = 'tls'
WHERE setting_key = 'mail_encryption';
-- Update From Address
UPDATE system_settings
SET setting_value = 'noreply@aamd.sa'
WHERE setting_key = 'from_email';
-- Verify Changes
SELECT setting_key,
    setting_value
FROM system_settings
WHERE setting_key LIKE '%mail%'
    OR setting_key LIKE '%smtp%';