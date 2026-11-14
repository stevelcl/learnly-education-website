# Learnly

Learnly is a PHP and MySQL education-platform prototype for undergraduate students. It combines course resources, student accounts, a discussion forum, progress tracking, and an academic bookstore in one responsive web application.

## Features

- Course catalogue with notes, YouTube video resources, and quiz content.
- Student registration, login, dashboard, saved courses, and progress tracking.
- Discussion forum with replies and administrator/moderator controls.
- Bookstore with search, session or account-based carts, stock checks, and order history.
- Administrator pages for courses, books, users, orders, and forum moderation.

## Technology

- PHP with server-rendered HTML, sessions, and CSRF-protected forms.
- MySQL accessed with PDO prepared statements.
- HTML, CSS, and JavaScript for the responsive interface.
- Compatible with Azure Database for MySQL when TLS is configured.

## Setup

Prerequisites: PHP 8.1 or later with the PDO MySQL extension, and MySQL 8 or Azure Database for MySQL.

1. Create a database named `learnly` and import [database/schema.sql](database/schema.sql).
2. Copy `config.example.php` to `config.php`.
3. Set the database host, user, password, and TLS settings in `config.php`. This local file is ignored by Git.
4. For Azure MySQL, keep `DB_SSL` enabled and set `DB_SSL_CA` to a trusted CA certificate path when required by your PHP/MySQL driver.
5. Configure a valid `MAIL_FROM` address and PHP mail transport to enable password-reset delivery.
6. Run the project from its directory:

   ```bash
   php -S localhost:8000
   ```

Open `http://localhost:8000` in a browser and register a new student account. To test administration, promote a deliberately created local test account directly in your development database; do not commit test accounts or credentials.

## Project structure

```text
assets/       Styles, JavaScript, logo, and placeholder artwork
database/     Schema and non-personal seed content
docs/         Design and implementation notes
includes/     Authentication, CSRF, cart, database, and shared layout helpers
admin-*.php   Administrator management pages
```

## Security and privacy

- `config.php` is intentionally excluded from version control; keep credentials in it or your deployment secret store.
- Database queries use PDO prepared statements and password hashes use PHP’s `password_hash`.
- State-changing forms include CSRF validation and sessions are regenerated after authentication.
- Password-reset codes are high-entropy, stored as hashes, valid for one hour, delivered only by email, and never shown in the browser.
- Remote images load directly in the visitor’s browser over HTTPS; the former server-side image proxy was removed to prevent server-side request forgery.
- The checkout flow is a prototype and does not handle or confirm real payments. It creates a `processing` order only.

## Production considerations

Use HTTPS, a production mail provider, rate limits on authentication and reset requests, database backups, monitoring, and a payment service that keeps payment-card data outside this application. Review administrator access and database roles before deployment.
