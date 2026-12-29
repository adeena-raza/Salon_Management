# Elegance Salon Management System

Core PHP + MySQL version of the Elegance Salon management project.

## Requirements
- XAMPP with **Apache** and **MySQL**
- PHP 8.1+ (XAMPP's bundled PHP is fine)
- phpMyAdmin
- A modern browser

## Installation on XAMPP

1. Extract the `Salon_Management` folder into:
   `C:\xampp\htdocs\`
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin:
   `http://localhost/phpmyadmin`
4. Create/import the database from:
   `database\management.sql`
   The SQL file creates and selects the database named **management**.
5. Make sure `config\database.php` contains:
   - Host: `localhost`
   - User: `root`
   - Password: empty (default XAMPP setup)
   - Database: `management`
6. Open the project through Apache:
   `http://localhost/Salon_Management/`
7. Click **Login**.

### Important: do not open the project with `file:///...`

PHP only executes when Apache/PHP is serving the project. If you double-click `index.php`, use VS Code Live Server, or otherwise open the project as a `file://`/static site, the browser may download `login.php` instead of executing it.

Always use:
`http://localhost/Salon_Management/`

If your folder has a different name, replace `Salon_Management` in the URL with that folder name.

## Initial accounts

These accounts are created by `database\management.sql`:

| Role | Email | Initial password |
|---|---|---|
| Admin | admin@elegance.com | password123 |
| Receptionist | receptionist@elegance.com | password123 |
| Stylist | stylist@elegance.com | password123 |

The login page intentionally does **not** display these credentials.

## Main features
- PHP session authentication and logout
- Server-side role-based authorization
- Admin, receptionist, and stylist dashboards
- Clients, services, staff, suppliers, inventory, shifts and tasks
- Appointments, payments and invoices
- Notifications, feedback and contact processing
- Reports and calendar
- Profile/password update
- CSRF protection on authenticated write forms
- Existing CSS, images and frontend identity retained

## Troubleshooting

### PHP file downloads instead of opening
You are almost certainly opening the project outside Apache. Start XAMPP Apache and use:
`http://localhost/Salon_Management/`

Do not use `file:///...` or VS Code Live Server for PHP pages.

### Database connection failed
Start MySQL in XAMPP and import `database\management.sql` in phpMyAdmin.

### Login says invalid email/password
Confirm the `management.users` table exists and that the initial accounts from the SQL file were imported. Re-import the SQL if the database was created from an older version.

### Apache does not start
Check for another application using port 80/443. XAMPP will show the conflicting port in its log.

### MySQL does not start
Check for another MySQL/MariaDB service using port 3306.

## Project structure
- `config/database.php` — MySQL connection
- `includes/auth.php` — sessions, roles and security helpers
- `includes/sidebar.php` — role-based PHP navigation
- `admin/` — authenticated admin management pages
- `receptionist/` — receptionist dashboard
- `stylist/` — stylist dashboard
- `database/management.sql` — database schema and initial data
- `public_actions.php` — public booking/contact/feedback processing

## Note
The old `.html` dashboard files are retained as frontend prototypes. The authenticated application uses the `.php` dashboard pages.


## Client Portal
A client role is now included. Use `sara.ahmed@gmail.com` with password `password123` to test the client dashboard. If your existing database is already imported, run `database/update_client_portal.sql` once in phpMyAdmin.

## Profile menu
Every PHP dashboard now has a profile dropdown in the top-right corner with Profile and Logout. The sidebar logout remains available as a fallback.


## Important run note
The project uses PHP sessions. If you previously logged in, opening the project root can take you directly to your existing dashboard because the session is still active. Use the profile menu -> Logout to return to the login page before testing another role.

Receptionists can now use Clients, Services, and Staff Schedule from the front-desk sidebar.
