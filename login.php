<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) redirect_after_login($_SESSION['user_role']);

$mode = (($_GET['mode'] ?? $_POST['mode'] ?? 'login') === 'signup') ? 'signup' : 'login';
$error = '';
$old = ['name'=>'','email'=>'','phone'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = (($_POST['mode'] ?? 'login') === 'signup') ? 'signup' : 'login';
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Your session expired. Please refresh the page and try again.';
    } elseif ($mode === 'signup') {
        $old['name'] = trim($_POST['name'] ?? '');
        $old['email'] = strtolower(trim($_POST['email'] ?? ''));
        $old['phone'] = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (mb_strlen($old['name']) < 2) $error = 'Please enter your full name.';
        elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $error = 'Please enter a valid email address.';
        elseif ($old['phone'] === '') $error = 'Please enter your phone number.';
        elseif (strlen($password) < 8) $error = 'Password must be at least 8 characters.';
        elseif ($password !== $confirm) $error = 'Passwords do not match.';
        else {
            $stmt = $conn->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
            $stmt->bind_param('s', $old['email']); $stmt->execute();
            $exists = $stmt->get_result()->fetch_assoc(); $stmt->close();
            if ($exists) $error = 'An account with this email already exists. Please log in.';
            else {
                $conn->begin_transaction();
                try {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users(name,email,password,role,phone,status) VALUES(?,?,?,'client',?,'Active')");
                    if (!$stmt) throw new Exception('Could not prepare account creation.');
                    $stmt->bind_param('ssss', $old['name'], $old['email'], $hash, $old['phone']);
                    if (!$stmt->execute()) throw new Exception('Could not create your account.');
                    $userId = $stmt->insert_id; $stmt->close();

                    $stmt = $conn->prepare('INSERT INTO clients(name,email,phone) VALUES(?,?,?)');
                    if (!$stmt) throw new Exception('Could not prepare client profile.');
                    $stmt->bind_param('sss', $old['name'], $old['email'], $old['phone']);
                    if (!$stmt->execute()) throw new Exception('Could not create your client profile.');
                    $stmt->close();
                    $conn->commit();
                    set_flash('success', 'Account created successfully. Please log in to continue.');
                    header('Location: login.php'); exit;
                } catch (Throwable $e) {
                    $conn->rollback();
                    error_log('Elegance signup failed: '.$e->getMessage());
                    $error = 'We could not create your account right now. Please try again.';
                }
            }
        }
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        if (!$email || !$password) $error = 'Please enter your email and password.';
        else {
            $stmt = $conn->prepare("SELECT id,name,email,password,role,status FROM users WHERE email=? LIMIT 1");
            if (!$stmt) $error = 'The login service is temporarily unavailable.';
            else {
                $stmt->bind_param('s',$email); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc(); $stmt->close();
                if ($user && $user['status']==='Active' && password_verify($password,$user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id']=$user['id']; $_SESSION['user_name']=$user['name']; $_SESSION['user_role']=$user['role']; $_SESSION['user_email']=$user['email'];
                    redirect_after_login($user['role']);
                } elseif ($user && $user['status'] !== 'Active') $error='Your account is inactive. Please contact the salon.';
                else $error='Invalid email or password. Please try again.';
            }
        }
    }
}
if (isset($_GET['error']) && $_GET['error']==='access_denied') $error='You do not have permission to access that page.';
$flash = get_flash();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $mode==='signup' ? 'Create Account' : 'Login' ?> | Elegance Salon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"><link href="css/style.css" rel="stylesheet"><link href="css/responsive.css" rel="stylesheet">
</head><body>
<div class="login-wrap"><div class="login-card auth-card">
  <div class="text-center mb-4"><span class="brand-mark mb-3" style="width:58px;height:58px;font-size:1.5rem"><i class="bi bi-scissors"></i></span><h3 class="mt-3 mb-1">Elegance Salon</h3><p class="text-muted-salon small mb-0">Your beauty appointments, all in one place.</p></div>
  <div class="auth-switch mb-4"><a class="<?= $mode==='login'?'active':'' ?>" href="login.php">Login</a><a class="<?= $mode==='signup'?'active':'' ?>" href="login.php?mode=signup">Create Account</a></div>
  <?php if ($error): ?><div class="alert alert-danger alert-dismissible" role="alert"><i class="bi bi-exclamation-triangle me-1"></i><?= e($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
  <?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?> alert-dismissible" role="alert"><?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

  <?php if ($mode==='signup'): ?>
  <form method="POST" action="login.php?mode=signup" novalidate>
    <input type="hidden" name="mode" value="signup"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="mb-3"><label class="form-label required" for="name">Full Name</label><input type="text" class="form-control" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="Your full name" required></div>
    <div class="mb-3"><label class="form-label required" for="email">Email Address</label><input type="email" class="form-control" id="email" name="email" value="<?= e($old['email']) ?>" placeholder="you@example.com" required></div>
    <div class="mb-3"><label class="form-label required" for="phone">Phone</label><input type="tel" class="form-control" id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="0345-1234567" required></div>
    <div class="mb-3"><label class="form-label required" for="password">Password</label><div class="input-group"><input type="password" class="form-control" id="password" name="password" placeholder="At least 8 characters" required><button class="btn btn-outline-secondary" type="button" onclick="togglePw('password','pwIcon')"><i class="bi bi-eye" id="pwIcon"></i></button></div></div>
    <div class="mb-3"><label class="form-label required" for="confirm_password">Confirm Password</label><input type="password" class="form-control" id="confirm_password" name="confirm_password" required></div>
    <button type="submit" class="btn btn-primary-custom w-100"><i class="bi bi-person-plus me-1"></i>Create Client Account</button>
    <p class="small text-muted-salon mt-3 mb-0 text-center">Staff accounts are created by the salon administrator.</p>
  </form>
  <?php else: ?>
  <form method="POST" action="login.php" novalidate>
    <input type="hidden" name="mode" value="login"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="mb-3"><label class="form-label required" for="email">Email Address</label><input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required></div>
    <div class="mb-3"><label class="form-label required" for="password">Password</label><div class="input-group"><input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required><button class="btn btn-outline-secondary" type="button" onclick="togglePw('password','pwIcon')"><i class="bi bi-eye" id="pwIcon"></i></button></div></div>
    <button type="submit" class="btn btn-primary-custom w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Login</button>
  </form>
  <div class="auth-helper mt-3"><span>New to Elegance?</span><a href="login.php?mode=signup">Create your client account</a></div>
  <?php endif; ?>
  <hr class="my-4"><p class="text-center mb-0"><a href="index.php" class="small"><i class="bi bi-arrow-left me-1"></i>Back to website</a></p>
</div></div>
<script>function togglePw(id,iconId){const p=document.getElementById(id),i=document.getElementById(iconId);p.type=p.type==='password'?'text':'password';i.className=p.type==='password'?'bi bi-eye':'bi bi-eye-slash';}</script>
</body></html>
