# English-to-Yorùbá Numerical and Monetary Translation System

A rule-based web application that translates English numbers and Naira monetary expressions into Yorùbá.

## Project Structure

- `index.php`, `login.php`, `logout.php` — Entry point and session authentication flows
- `translate.php`, `rules.php` — Translation endpoint and rule handling
- `history.php`, `users.php`, `report.php`, `sheet.php` — Translation history, user management, reporting, and sheet views
- `config.php`, `setup.php` — Application configuration and database/environment setup
- `includes/` — Core modules (`translator.php`, `lexicon.php`, `db.php`, `auth.php`, `helpers.php`, `header.php`, `footer.php`)
- `assets/` — Front-end styling (`style.css`) and client scripts (`app.js`)
- `sql/schema.sql` — Database schema
- `tests/` — Test cases (`test_cases.php`) and runner (`run_tests.php`)
- `docs/` — Verification sheet (`verification_sheet.csv`) and screenshot checklist (`screenshot_checklist.md`)

## Local Setup (PHP + MySQL)

1. Place the project folder inside your local web server root (for example, `htdocs` in XAMPP).
2. Import `sql/schema.sql` into your MySQL database.
3. Update database connection settings in `config.php` (and run `setup.php` if needed).
4. Open the application in your browser via your local server URL (such as `http://localhost/yoruba-translator/`).

## Notes on Hosting
- **GitHub Repository:** Stores the source code, SQL schema, tests, and documentation.
- **GitHub Pages:** Hosts static files (HTML/CSS/JS) only and does not execute `.php` server scripts or connect to MySQL. To run `login.php` and database features live online, deploy to a PHP/MySQL hosting provider.
