<?php
// ============================================================
// includes/topbar.php
// Elegance Salon — Shared Topbar for All Dashboard Pages
// ============================================================
$user = session_user();
$page_title = $page_title ?? 'Dashboard';
?>
<header class="topbar">
  <button class="icon-btn sidebar-overlay-btn" id="sidebarToggle" aria-label="Toggle sidebar">
    <i class="bi bi-list"></i>
  </button>
  <h1 class="page-title"><?= e($page_title) ?></h1>
  <div class="ms-auto d-flex align-items-center gap-3">
    <a class="icon-btn position-relative" href="notifications.php" aria-label="Notifications">
      <i class="bi bi-bell"></i>
      <?php if (($unread_count ?? 0) > 0): ?>
        <span class="badge bg-danger badge-dot" style="position:absolute;top:2px;right:2px;width:8px;height:8px;padding:0;border-radius:50%;"></span>
      <?php endif; ?>
    </a>
    <div class="dropdown profile-menu">
      <button class="user-chip profile-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="../images/stylist-1.jpg" alt="User avatar"><span class="chip-text"><span class="u-name"><?= e($user['name']) ?></span><br><span class="u-role"><?= ucfirst(e($user['role'])) ?></span></span><i class="bi bi-chevron-down profile-chevron"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end profile-dropdown">
        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-circle"></i> Profile</a></li>
        <li><a class="dropdown-item logout-item" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</header>

