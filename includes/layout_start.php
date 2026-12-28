<?php
require_once __DIR__.'/auth.php';
require_once __DIR__.'/../config/database.php';
require_login();
$user = session_user();
$page_title = $page_title ?? 'Elegance Salon';
$profile_href = ($user['role'] === 'admin') ? 'profile.php' : (($user['role'] === 'client') ? '../client/profile.php' : (($user['role'] === 'receptionist') ? 'profile.php' : 'profile.php'));
$logout_href = '../logout.php';
$unread_count = 0;
$uid=(int)$user['id'];
if ($stmt=$conn->prepare("SELECT COUNT(*) c FROM notifications WHERE (user_id=? OR user_id IS NULL) AND is_read=0")) {
    $stmt->bind_param('i',$uid); $stmt->execute(); $r=$stmt->get_result()->fetch_assoc(); $unread_count=(int)($r['c']??0); $stmt->close();
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> | Elegance Salon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet"><link href="../css/dashboard.css" rel="stylesheet"><link href="../css/responsive.css" rel="stylesheet">
</head><body class="dash-body">
<?php require __DIR__.'/sidebar.php'; ?>
<div class="dash-main">
<header class="topbar"><button class="icon-btn sidebar-overlay-btn" id="sidebarToggle" aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
<h1 class="page-title"><?= e($page_title) ?></h1><div class="ms-auto d-flex align-items-center gap-3">
<a class="icon-btn position-relative" href="notifications.php"><i class="bi bi-bell"></i><?php if($unread_count):?><span class="badge bg-danger badge-dot"></span><?php endif;?></a>
<div class="dropdown profile-menu">
<button class="user-chip profile-trigger luxury-profile-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false">
<img src="../images/stylist-1.jpg" alt="User avatar"><span class="chip-text"><span class="u-name"><?=e($user['name'])?></span><br><span class="u-role"><?=e(ucfirst($user['role']))?></span></span><i class="bi bi-chevron-down profile-chevron"></i>
</button>
<ul class="dropdown-menu dropdown-menu-end profile-dropdown">
<li><div class="profile-summary"><img src="../images/stylist-1.jpg" alt=""><div><strong><?=e($user['name'])?></strong><small><?=e($user['email'])?></small></div></div></li>
<li><hr class="dropdown-divider"></li>
<li><a class="dropdown-item" href="<?=e($profile_href)?>"><i class="bi bi-person-circle"></i> Profile</a></li>
<li><a class="dropdown-item logout-item" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
</ul></div>
</div></header>
<main class="dash-content">
<?php if($flash=get_flash()):?><div class="alert alert-<?=e($flash['type'])?>"><?=e($flash['message'])?></div><?php endif;?>
