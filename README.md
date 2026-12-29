# Elegance Salon Management System

A full-stack salon management application built with Core PHP, MySQL, HTML, CSS, and JavaScript. The system provides role-based dashboards and tools for managing salon operations, appointments, clients, staff, services, inventory, payments, and more.

## Technology Stack

- **Backend:** Core PHP 8+
- **Database:** MySQL / TiDB Cloud
- **Database Connectivity:** MySQLi
- **Frontend:** HTML5, CSS3, JavaScript
- **Styling:** Custom CSS
- **Local Development:** XAMPP
- **Version Control:** Git and GitHub
- **Deployment:** Docker and Render

## Features

### Authentication and User Roles
- PHP session-based authentication
- Role-based access control
- Admin dashboard
- Receptionist dashboard
- Stylist dashboard
- Client portal
- Profile management and logout

### Salon Management
- Client management
- Staff management
- Service and category management
- Appointment scheduling
- Staff shifts and task management
- Supplier management
- Inventory tracking
- Purchase order management

### Financial Management
- Invoice generation
- Invoice item management
- Payment tracking
- Staff commission management
- Reports and summaries

### Additional Features
- Notifications
- Customer feedback
- Contact form processing
- Calendar management
- Search functionality
- Responsive layouts
- CSRF protection on authenticated write forms

## Project Structure

```text
Salon_Management/
│
├── admin/                  # Admin dashboard and modules
├── client/                 # Client portal
├── receptionist/           # Receptionist dashboard
├── stylist/                # Stylist dashboard
│
├── config/
│   └── database.php        # Database connection
│
├── database/
│   ├── management.sql      # Main database schema and demo data
│   └── update_client_portal.sql
│
├── includes/               # Shared PHP components
├── css/                    # Stylesheets
├── js/                     # JavaScript files
├── images/                 # Project images
│
├── Dockerfile              # Docker deployment configuration
├── .dockerignore
├── .gitignore
├── index.php               # Application entry point
├── login.php               # Login page
├── public_actions.php      # Public form processing
└── README.md
```

## Requirements

For local development:

- XAMPP
- Apache
- MySQL or MariaDB
- PHP 8.1 or higher
- phpMyAdmin
- Modern web browser

## Installation and Local Setup

### 1. Clone the Repository

```bash
git clone https://github.com/adeena-raza/Salon_Management.git
```

### 2. Move the Project

Place the project folder inside:

```text
C:\xampp\htdocs\
```

### 3. Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Import the SQL file:

```text
database/management.sql
```

The SQL script creates the database named `management`, its tables, and sample records.

### 5. Configure Database Connection

Open:

```text
config/database.php
```

Default local XAMPP settings:

| Setting | Value |
|---|---|
| Host | localhost |
| Username | root |
| Password | Empty by default |
| Database | management |
| Port | 3306 |

The application also supports environment-based configuration for cloud hosting.

### 6. Run the Application

Open:

```text
http://localhost/Salon_Management/
```

Click Login to access the application.

**Important:** Do not open PHP files directly using `file:///` or VS Code Live Server. PHP requires a PHP-enabled web server such as Apache.

## Database Configuration

The application reads database settings from environment variables.

| Variable | Description |
|---|---|
| `DB_HOST` | Database server hostname |
| `DB_USER` | Database username |
| `DB_PASS` | Database password |
| `DB_NAME` | Database name |
| `DB_PORT` | Database server port |
| `DB_SSL` | Enable or disable SSL connection |

For local XAMPP development, the default configuration is used when environment variables are not set.

For TiDB Cloud, configure the connection variables using the database connection details provided by TiDB.

Enable SSL for the cloud connection:

```text
DB_SSL=true
```

Never publish database credentials, passwords, or private environment files in a GitHub repository.

## Cloud Deployment

The project includes a Dockerfile for deployment on Docker-compatible hosting platforms.

The deployment setup requires:

1. A GitHub repository containing the application source code.
2. A hosting platform that supports Docker and PHP.
3. A MySQL-compatible cloud database.
4. Secure environment variable configuration.

### Render Deployment

The Dockerfile is configured for an Apache and PHP environment.

General deployment process:

1. Connect the GitHub repository to Render.
2. Create a Docker-based Web Service.
3. Select the project repository and `main` branch.
4. Configure the required database environment variables.
5. Configure the TiDB connection details and SSL.
6. Deploy the application.
7. Test the website and its database operations.

The application may take some time to start after inactivity on free hosting plans.

## Security Notes

- Use unique, strong passwords for all user accounts.
- Replace or disable default demo accounts before public deployment.
- Never use demo credentials in a publicly accessible production environment.
- Keep database credentials outside the source code.
- Keep private environment files out of version control.
- Do not expose real customer or employee information in sample databases.
- Use encrypted database connections for cloud deployments.

## Troubleshooting

### Database Connection Failed

Check that:

- MySQL is running locally, or the cloud database is available.
- Database credentials are correct.
- The database name is correct.
- The required PHP MySQLi extension is enabled.
- Cloud connections use the correct port and SSL settings.

### PHP File Downloads Instead of Opening

Make sure Apache and PHP are running.

Use:

```text
http://localhost/Salon_Management/
```

Do not use a `file:///` URL or VS Code Live Server.

### Login Problems

Check that:

- The `users` table exists.
- The imported database includes the expected user records.
- The account has the correct role and status.
- The account uses a valid password hash.

### Apache Does Not Start

Check for another application using ports 80 or 443.

### Database Import Problems

Check that the correct SQL file is being imported and that the database exists before running database update scripts.

## Development Notes

- The project uses PHP sessions.
- Authentication and role checks are handled on the server.
- Shared layouts and navigation are maintained in the `includes/` directory.
- The `.html` dashboard files, where present, are frontend prototypes. The authenticated application uses PHP dashboard pages.

## Project Status

The application has been developed and tested locally using XAMPP.

Cloud deployment and remote database connectivity require separate configuration and testing.

---

**Developed as a PHP and MySQL full-stack portfolio project.**
