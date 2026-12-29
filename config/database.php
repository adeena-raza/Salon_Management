<?php
// ============================================================
// config/database.php
// Elegance Salon — Database Connection
// Uses MySQLi. Include this file on every PHP page.
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default: empty password
define('DB_NAME', 'management');

// Make database failures readable instead of exposing a raw PHP fatal error.
if (!class_exists('mysqli')) {
    error_log('Elegance Salon: mysqli PHP extension is not enabled.');
    die('<div style="font-family:sans-serif;max-width:720px;margin:40px auto;padding:24px;color:#7a1f1f;background:#fff8f8;border:1px solid #e8caca;border-radius:12px;">
        <h2>PHP MySQL Support Is Not Enabled</h2>
        <p>Please enable the <code>mysqli</code> extension in the PHP installation used by XAMPP, then restart Apache.</p>
    </div>');
}

// Avoid mysqli throwing an uncaught exception before we can show a useful message.
mysqli_report(MYSQLI_REPORT_OFF);

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_errno) {
    error_log('Elegance Salon database connection failed: ' . $conn->connect_error);
    die('<div style="font-family:sans-serif;max-width:720px;margin:40px auto;padding:24px;color:#7a1f1f;background:#fff8f8;border:1px solid #e8caca;border-radius:12px;">
        <h2>Database Connection Failed</h2>
        <p>Make sure XAMPP MySQL is running and the <code>management</code> database has been imported in phpMyAdmin.</p>
    </div>');
}

// Set character encoding
$conn->set_charset('utf8mb4');

