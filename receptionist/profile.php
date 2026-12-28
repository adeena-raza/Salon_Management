<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../config/database.php';
require_role(['receptionist']);
$user=session_user();
$page_title='My Profile';
require __DIR__.'/../includes/layout_start.php';
?>
<div class="dashboard-hero mb-4">
  <div><span class="eyebrow">ELEGANCE SALON · ACCOUNT</span><h2>My Profile</h2><p>Review your account details and use the profile menu above whenever you need to sign out.</p></div>
  <div class="hero-icon"><i class="bi bi-person-badge"></i></div>
</div>
<div class="row g-4">
  <div class="col-lg-5"><div class="panel profile-card-panel p-4 text-center">
    <div class="luxury-avatar mx-auto mb-3"><i class="bi bi-person"></i></div>
    <h4 class="mb-1"><?=e($user['name'])?></h4><p class="text-muted mb-0"><?=e(ucfirst($user['role']))?></p>
  </div></div>
  <div class="col-lg-7"><div class="panel p-4">
    <h5 class="mb-4">Account information</h5>
    <div class="profile-info-row"><span>Name</span><strong><?=e($user['name'])?></strong></div>
    <div class="profile-info-row"><span>Email</span><strong><?=e($user['email'])?></strong></div>
    <div class="profile-info-row"><span>Role</span><strong><?=e(ucfirst($user['role']))?></strong></div>
    <a class="btn btn-primary-custom mt-3" href="../logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div></div>
</div>
<?php require __DIR__.'/../includes/layout_end.php'; ?>
