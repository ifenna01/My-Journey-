# Yorùbá Number Translator (rule-based, English to Yorùbá)

A PHP and MySQL web system that translates whole numbers (1 to 200) and naira amounts into Yorùbá
and shows the rules it used. It runs locally on XAMPP.

## Set-up on Windows (XAMPP)

1. Install XAMPP from apachefriends.org. Open the XAMPP Control Panel and start **Apache** and **MySQL**
   (both should turn green).
2. Copy this whole folder to `C:\xampp\htdocs\yoruba-translator`.
3. Open `http://localhost/phpmyadmin`, choose the **Import** tab, pick `sql\schema.sql`, and press **Import**.
   This creates the database `yoruba_translator` with the tables `users`, `translations` and `rules`.
4. Open `http://localhost/yoruba-translator/setup.php` once. It creates three starter accounts. Then delete `setup.php`.
5. Open `http://localhost/yoruba-translator/` and sign in.

| Role | Username | Password |
| --- | --- | --- |
| Administrator | admin | Admin@123 |
| Lecturer | lecturer1 | Lecturer@123 |
| Student | student1 | Student@123 |

Change these passwords on the Manage users page.

## Run the tests

Open Command Prompt in the project folder and run:

    C:\xampp\php\php.exe tests\run_tests.php

## Folder guide

- `config.php` database settings
- `includes/` engine (`translator.php`), word list (`lexicon.php`), database, login and layout files
- `*.php` in the main folder: one file per screen
- `sql/schema.sql` tables and the fifteen rules
- `tests/` test cases and runner
- `docs/verification_sheet.csv` all 200 numbers for a fluent Yorùbá speaker to check
