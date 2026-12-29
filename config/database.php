
<?php
// Elegance Salon - Database Connection

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'management');
define('DB_PORT', (int)(getenv('DB_PORT') ?: 3306));

$useSsl = strtolower(getenv('DB_SSL') ?: 'false') === 'true';

if (!class_exists('mysqli')) {
    error_log('Elegance Salon: mysqli extension is not enabled.');
    die('Database service is temporarily unavailable.');
}

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();

if (!$conn) {
    error_log('Elegance Salon: Failed to initialize MySQLi.');
    die('Database service is temporarily unavailable.');
}

$flags = 0;

if ($useSsl) {
    if (!extension_loaded('openssl')) {
        error_log('Elegance Salon: OpenSSL extension is not enabled.');
        die('Secure database connection is unavailable.');
    }

    $caFile = '/etc/ssl/certs/ca-certificates.crt';

    $conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    $conn->ssl_set(null, null, $caFile, null, null);

    $flags = MYSQLI_CLIENT_SSL;
}

$connected = $conn->real_connect(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT,
    null,
    $flags
);

if (!$connected) {
    error_log('Elegance Salon DB connection failed: ' . $conn->connect_error);
    die('Database connection failed. Please try again later.');
}

$conn->set_charset('utf8mb4');
