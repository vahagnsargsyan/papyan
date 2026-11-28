# Deployment and MySQL setup

## 1. Import the database

`app/schema.sql` is a schema-only import file. It creates a database named `papyan` using `utf8mb4`, then creates the `submissions` table. It contains no submitted records, passwords, or database users.

Import it with a MySQL administrator account (which needs permission to create the database):

```sh
mysql -u root -p < app/schema.sql
```

You can also select and import `app/schema.sql` using phpMyAdmin. If the server operator has already created `papyan`, the script uses that database. Keep this SQL file private to administrators; it is not intended to be downloaded from the website.

The table stores the settlement, all three priorities, full name, submission time, and consent timestamp/version. reCAPTCHA and CSRF tokens are deliberately not stored.

## 2. Create a restricted application database account

Use a unique, long password and run these statements as a MySQL administrator, replacing the example account/host as appropriate:

```sql
CREATE USER 'papyan_app'@'localhost' IDENTIFIED BY 'REPLACE_WITH_A_LONG_RANDOM_PASSWORD';
CREATE USER 'papyan_app'@'127.0.0.1' IDENTIFIED BY 'REPLACE_WITH_THE_SAME_LONG_RANDOM_PASSWORD';
GRANT INSERT ON papyan.submissions TO 'papyan_app'@'localhost';
GRANT INSERT ON papyan.submissions TO 'papyan_app'@'127.0.0.1';
FLUSH PRIVILEGES;
```

The app defaults to `127.0.0.1` and uses TCP. Creating both local account host variants covers MySQL configurations that resolve the loopback IP to `localhost` and those that retain `127.0.0.1`. If PHP runs on a different host, create/grant the account for the application server's source host instead and configure the MySQL network/firewall accordingly. The application only inserts submissions; it does not need schema-management permissions.

## 3. Configure PHP and reCAPTCHA

Set these server-side environment variables for the PHP/Apache process. Do not put production credentials in this repository, a web-accessible file, or a public issue/log. The checked-in `app/config.php` reads these values and leaves form submissions disabled until all required settings are present.

| Variable | Required value |
| --- | --- |
| `PAPYAN_DB_HOST` | MySQL hostname (defaults to `127.0.0.1`) |
| `PAPYAN_DB_PORT` | MySQL port (defaults to `3306`) |
| `PAPYAN_DB_NAME` | `papyan` |
| `PAPYAN_DB_USER` | Restricted application account created above |
| `PAPYAN_DB_PASSWORD` | That account's password |
| `PAPYAN_RECAPTCHA_SITE_KEY` | reCAPTCHA v2 site key for this site |
| `PAPYAN_RECAPTCHA_SECRET_KEY` | Matching reCAPTCHA v2 secret key |
| `PAPYAN_RECAPTCHA_HOSTNAMES` | Comma-separated exact hostnames configured for the key, e.g. `norhachn.yota.am` |

For XAMPP on Windows, set the values in the Apache configuration or the environment used to launch Apache, then restart Apache. Example Apache `SetEnv` directives (replace every placeholder; do not copy the password text literally):

```apache
SetEnv PAPYAN_DB_HOST "127.0.0.1"
SetEnv PAPYAN_DB_PORT "3306"
SetEnv PAPYAN_DB_NAME "papyan"
SetEnv PAPYAN_DB_USER "papyan_app"
SetEnv PAPYAN_DB_PASSWORD "REPLACE_WITH_A_LONG_RANDOM_PASSWORD"
SetEnv PAPYAN_RECAPTCHA_SITE_KEY "REPLACE_WITH_SITE_KEY"
SetEnv PAPYAN_RECAPTCHA_SECRET_KEY "REPLACE_WITH_SECRET_KEY"
SetEnv PAPYAN_RECAPTCHA_HOSTNAMES "norhachn.yota.am"
```

Place those directives in a server-side Apache configuration file with restricted filesystem permissions, not in the repository. Enable the required PHP extensions `pdo_mysql` and `curl`; PHP cURL must trust the system CA certificates so HTTPS verification to Google's reCAPTCHA endpoint succeeds.

**Rotate the previously committed reCAPTCHA secret before deployment.** It was present in the repository's tracked config, so treat it as exposed. Create/rotate the key pair in the reCAPTCHA provider console, configure its site domains, and set the new site key and secret only in the server environment. The configured hostnames must exactly match the hostname returned by Google's verification response; the server rejects mismatches and invalid/failed checks.

## 4. Verify before opening submissions

- Confirm Apache is serving the updated site over HTTPS and the form is enabled.
- Submit a test response using a valid reCAPTCHA on an allowed staging hostname.
- Confirm one row is added to `papyan.submissions`, including all three priorities and the consent metadata, and that Armenian text is intact.
- Confirm invalid or absent CAPTCHA responses, invalid form values, and database failures do not save a row.
- Remove test records using an administrator account before opening the form to real submissions, following the site's retention/privacy policy.
