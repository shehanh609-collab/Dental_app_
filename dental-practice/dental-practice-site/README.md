Dental Practice - Minimal PHP 8 + MySQL skeleton

Quick start

1. Create a MySQL database and user. Update `src/config.php` DB settings or set environment variables.
2. Import schema: `mysql -u root -p dental_practice < docs/schema.sql`
3. Place the project in your webroot (e.g., `C:/xampp/htdocs/dental-practice-site`) or configure your virtual host. `BASE_URL` in `src/config.php` should match.
4. Ensure PHP 8+ is installed and `pdo_mysql` extension enabled.
5. Visit http://localhost/dental-practice-site/?p=home
6. checkout database http://localhost/phpmyadmin/index.php?route=/database/structure&db=dental_practice

Notes

- Passwords must be hashed using PHP's `password_hash()` before inserting into `users` if adding seed users.
- To create a staff user, insert with `role='staff'` and an appropriate `password_hash`.
- The SQL includes a unique index on `(dentist_id, appt_datetime)` to prevent exact-datetime double bookings. Remove if you need overlapping appointments support.

Files of interest

- `index.php` - front controller/router
- `src/config.php` - base configuration
- `src/db.php` - PDO helper
- `src/auth.php` - auth helpers
- `src/csrf.php` - CSRF helpers
- `views/` - page templates
- `src/handlers/` - form handlers

Next steps

- Add seed users (I can add example hashed passwords if you want).
- Add tests or more robust validation.
- Improve UI/styling.
