# Deploy the Papyan community form

## Database import

In cPanel, confirm `saleproa_norhachn` exists and the `saleproa_norhachn` database user is assigned to it. In phpMyAdmin, select **saleproa_norhachn**, then **Import** → `app/schema.sql`. The file creates only the `submissions` table and contains no personal data or credentials. Back up any existing table first: the import does not change an existing schema. The PHP account needs `INSERT` on `submissions`, not schema-management access.

The table stores settlement, all three priorities, full name, UTC submission and consent timestamps, and consent version. CAPTCHA and CSRF tokens are not stored.

## Configure PHP and CAPTCHA

1. Enable `pdo_mysql` and `curl` in the PHP version serving `papyan.yota.am`. Allow outbound HTTPS to Google and ensure PHP cURL can verify Google's TLS certificate.
2. Register a **reCAPTCHA v2 “I'm not a robot” checkbox** key pair for `papyan.yota.am`. Do not reuse the previously committed CAPTCHA secret. Rotate the database password shared in chat before configuring production.
3. Prefer setting the following variables in the server's PHP environment. In cPanel, if environment settings are unavailable, first verify `/app/` is denied by Apache or equivalent server rules. Then copy `app/config.local.example.php` to `app/config.local.php` on the server and fill in its values there. Do not commit or share this file. Set restrictive permissions readable by the serving PHP account. Environment variables override the file, including explicitly empty values.

| Setting | Production value |
| --- | --- |
| `PAPYAN_DB_HOST` | Hosting provider's MySQL host (example: `localhost`) |
| `PAPYAN_DB_PORT` | Optional; defaults to `3306` |
| `PAPYAN_DB_NAME` | `saleproa_norhachn` |
| `PAPYAN_DB_USER` | `saleproa_norhachn` |
| `PAPYAN_DB_PASSWORD` | Newly rotated password |
| `PAPYAN_RECAPTCHA_SITE_KEY` | New v2 checkbox site key |
| `PAPYAN_RECAPTCHA_SECRET_KEY` | Matching secret, server-only |
| `PAPYAN_RECAPTCHA_HOSTNAMES` | `papyan.yota.am` (default); exact comma-separated hostnames if needed |

Deploy the root and `app/` `.htaccess` files. Verify a harmless test file inside `app/` returns 403 or 404 over HTTPS, then remove it. Keep `.git`, credentials and logs out of the document root where possible; verify `/error_log` is inaccessible and move PHP error logging to a private location. Never enable public PHP error display.

## Verify

- A disabled submit button with no widget means PHP did not see valid-looking settings or a required extension. Check the **web** PHP runtime without printing credentials; CLI PHP can use different settings.
- If the widget renders but reports an invalid domain or key type, check the Google site's v2 checkbox key and domain registration. If it renders but submission rejects a completed challenge, check the matching secret, exact expected hostname and outbound TLS access.
- Submit one synthetic Armenian response in a controlled test; inspect exactly one row with all fields in phpMyAdmin. A missing or failed CAPTCHA or invalid form input must not insert a row. Refresh after success must not create another row. Remove the synthetic row after verification.
