# Legacy PHPMailer (fallback only)

**Preferred:** Composer package `phpmailer/phpmailer` (^6.12 via `composer install`).

This tree is kept only as a fallback for environments that deploy without `vendor/`.
`includes/email_functions.php` loads Composer first, then this directory if needed.

Do not edit files here. Upgrade path: `composer update phpmailer/phpmailer`.