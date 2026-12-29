# Testing Report — Elegance Salon Management System

## Checks completed

- PHP syntax checked for every `.php` file in the project.
- Login page checked and demo credential panel removed.
- Login now uses a CSRF token.
- Login database query is guarded so a failed prepared statement produces a user-friendly error instead of a raw warning/fatal page.
- Database name references were aligned to `management`.
- Initial SQL password hashes were corrected so the documented initial password `password123` is valid.
- Project retains Core PHP + MySQL and does not require Laravel.

## Important runtime requirement

PHP pages must be served by Apache. Opening the project as `file:///...`, double-clicking `login.php`, or using a static-only server such as VS Code Live Server will not execute PHP. The correct URL after placing the project in XAMPP is:

`http://localhost/Salon_Management/`

## Manual XAMPP verification

1. Start Apache and MySQL.
2. Import `database/management.sql` into phpMyAdmin.
3. Open `http://localhost/Salon_Management/`.
4. Open Login.
5. Test the initial accounts:
   - admin@elegance.com / password123
   - receptionist@elegance.com / password123
   - stylist@elegance.com / password123
6. Confirm each account reaches only its authorized dashboard.
7. Test logout and opening a protected PHP URL after logout.
8. Test the main CRUD and public forms.
