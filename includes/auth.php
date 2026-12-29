<?php
// Elegance Salon - Authentication helpers
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    ]);
    session_start();
}
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . get_login_url());
        exit;
    }
}
function require_role($allowed_roles) {
    require_login();
    if (!in_array($_SESSION['user_role'] ?? '', (array)$allowed_roles, true)) {
        header('Location: ' . get_login_url() . '?error=access_denied');
        exit;
    }
}
function is_admin() { return ($_SESSION['user_role'] ?? '') === 'admin'; }
function is_receptionist() { return ($_SESSION['user_role'] ?? '') === 'receptionist'; }
function is_stylist() { return ($_SESSION['user_role'] ?? '') === 'stylist'; }
function is_client() { return ($_SESSION['user_role'] ?? '') === 'client'; }
function get_login_url() {
    $script = $_SERVER['SCRIPT_FILENAME'] ?? '';
    return (strpos($script, DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR) !== false ||
            strpos($script, DIRECTORY_SEPARATOR . 'receptionist' . DIRECTORY_SEPARATOR) !== false ||
            strpos($script, DIRECTORY_SEPARATOR . 'stylist' . DIRECTORY_SEPARATOR) !== false ||
            strpos($script, DIRECTORY_SEPARATOR . 'client' . DIRECTORY_SEPARATOR) !== false)
        ? '../login.php' : 'login.php';
}
function redirect_after_login($role) {
    $role = (string)$role;
    if ($role === 'admin') header('Location: admin/dashboard.php');
    elseif ($role === 'receptionist') header('Location: receptionist/dashboard.php');
    elseif ($role === 'stylist') header('Location: stylist/dashboard.php');
    elseif ($role === 'client') header('Location: client/dashboard.php');
    else header('Location: login.php');
    exit;
}
function session_user() {
    return ['id'=>(int)($_SESSION['user_id']??0),'name'=>$_SESSION['user_name']??'Guest',
            'role'=>$_SESSION['user_role']??'guest','email'=>$_SESSION['user_email']??''];
}
function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
function set_flash($type,$message) { $_SESSION['flash_type']=$type; $_SESSION['flash_message']=$message; }
function get_flash() {
    if (!isset($_SESSION['flash_message'])) return null;
    $f=['type'=>$_SESSION['flash_type']??'info','message'=>$_SESSION['flash_message']??''];
    unset($_SESSION['flash_type'],$_SESSION['flash_message']); return $f;
}
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf($token) {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'],$token);
}
