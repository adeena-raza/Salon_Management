<?php
require_once __DIR__ . '/auth.php';
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$is_logged_in = !empty($_SESSION['user_id']);
$user_role = $_SESSION['user_role'] ?? '';
$dashboard_url = 'login.php';
if ($user_role === 'admin') $dashboard_url = 'admin/dashboard.php';
elseif ($user_role === 'receptionist') $dashboard_url = 'receptionist/dashboard.php';
elseif ($user_role === 'stylist') $dashboard_url = 'stylist/dashboard.php';
elseif ($user_role === 'client') $dashboard_url = 'client/dashboard.php';
?>
<nav class="navbar navbar-expand-xl navbar-salon sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php" aria-label="Elegance Salon home">
      <span class="brand-mark"><i class="bi bi-scissors"></i></span>
      <span>Elegance Salon</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="publicNav">
      <ul class="navbar-nav ms-auto align-items-xl-center gap-xl-1">
        <li class="nav-item"><a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $current_page === 'services.php' ? 'active' : '' ?>" href="services.php">Services</a></li>

        <li class="nav-item dropdown">
          <button class="nav-link dropdown-toggle <?= in_array($current_page, ['makeup.php','mens.php','deals.php','branches.php','appointments.php'], true) ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">Explore</button>
          <ul class="dropdown-menu dropdown-menu-end salon-nav-dropdown">
            <li><a class="dropdown-item" href="makeup.php"><i class="bi bi-brush me-2"></i>Makeup Studio</a></li>
            <li><a class="dropdown-item" href="mens.php"><i class="bi bi-person me-2"></i>Men's Salon</a></li>
            <li><a class="dropdown-item" href="deals.php"><i class="bi bi-tag me-2"></i>Deals & Packages</a></li>
            <li><a class="dropdown-item" href="branches.php"><i class="bi bi-geo-alt me-2"></i>Branches</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="appointments.php"><i class="bi bi-calendar-check me-2"></i>Appointments</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link <?= $current_page === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a></li>

        <li class="nav-item">
          <a class="nav-icon-link <?= $current_page === 'search.php' ? 'active' : '' ?>" href="search.php" aria-label="Search" title="Search">
            <i class="bi bi-search"></i><span class="d-xl-none ms-2">Search</span>
          </a>
        </li>

        <li class="nav-item"><a class="btn btn-primary-custom nav-book-btn" href="services.php#book"><i class="bi bi-calendar-plus me-1"></i>Book Now</a></li>

        <li class="nav-item dropdown">
          <button class="nav-account-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="account-avatar"><i class="bi bi-person"></i></span>
            <span class="d-none d-xl-inline">Account</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end salon-nav-dropdown account-dropdown">
            <?php if ($is_logged_in): ?>
              <li><div class="account-summary"><strong><?= e($_SESSION['user_name'] ?? 'Account') ?></strong><span><?= e(ucfirst($user_role)) ?></span></div></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= e($dashboard_url) ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
              <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
              <li><a class="dropdown-item" href="login.php?mode=signup"><i class="bi bi-person-plus me-2"></i>Create Account</a></li>
            <?php endif; ?>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
