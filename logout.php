<?php
require_once __DIR__ . '/includes/auth.php';

// Destroy the current session completely.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'] ?? '',
        $params['secure'], $params['httponly']
    );
}
session_destroy();

// Work correctly whether logout.php is called from the project root or
// through /admin/logout.php, /receptionist/logout.php, etc.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$roleDirs = ['admin', 'receptionist', 'stylist', 'client'];
$basePath = $scriptDir;
if (in_array(basename($scriptDir), $roleDirs, true)) {
    $basePath = dirname($scriptDir);
}
$basePath = rtrim($basePath, '/');
header('Location: ' . ($basePath ?: '') . '/login.php?logged_out=1');
exit;
