<?php
// ============================================================
// includes/sidebar.php
// Elegance Salon — Shared Sidebar for All Dashboard Pages
// Include with: require_once '../includes/sidebar.php';
// (For admin pages use: require_once '../includes/sidebar.php')
// (For root-level pages use: require_once 'includes/sidebar.php')
// ============================================================

$current_role = $_SESSION['user_role'] ?? 'admin';
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Determine path prefix (admin, receptionist, stylist are one level deep)
$prefix = '../';
if (in_array($current_role, ['admin', 'receptionist', 'stylist'])) {
    $script_path = $_SERVER['SCRIPT_FILENAME'];
    if (strpos($script_path, DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR) !== false ||
        strpos($script_path, DIRECTORY_SEPARATOR . 'receptionist' . DIRECTORY_SEPARATOR) !== false ||
        strpos($script_path, DIRECTORY_SEPARATOR . 'stylist' . DIRECTORY_SEPARATOR) !== false) {
        $prefix = '../';
    } else {
        $prefix = '';
    }
}

// Dashboard link per role
$dash_href = ($current_role === 'admin') ? 'dashboard.php' :
             (($current_role === 'receptionist') ? 'dashboard.php' : 'dashboard.php');

// Admin menu
$admin_menu = [
    ['section' => 'Overview', 'items' => [
        ['icon' => 'bi-speedometer2',       'label' => 'Dashboard',       'href' => 'dashboard.php',       'page' => 'dashboard'],
    ]],
    ['section' => 'Management', 'items' => [
        ['icon' => 'bi-calendar-check',     'label' => 'Appointments',    'href' => 'appointments.php',    'page' => 'appointments'],
        ['icon' => 'bi-people',             'label' => 'Clients',         'href' => 'clients.php',         'page' => 'clients'],
        ['icon' => 'bi-scissors',           'label' => 'Services',        'href' => 'services.php',        'page' => 'services'],
        ['icon' => 'bi-person-badge',       'label' => 'Staff',           'href' => 'staff.php',           'page' => 'staff'],
        ['icon' => 'bi-clock-history',      'label' => 'Staff Shifts',    'href' => 'shifts.php',          'page' => 'shifts'],
        ['icon' => 'bi-list-check',         'label' => 'Staff Tasks',     'href' => 'tasks.php',           'page' => 'tasks'],
        ['icon' => 'bi-box-seam',           'label' => 'Inventory',       'href' => 'inventory.php',       'page' => 'inventory'],
        ['icon' => 'bi-truck',              'label' => 'Suppliers',       'href' => 'suppliers.php',       'page' => 'suppliers'],
        ['icon' => 'bi-receipt',            'label' => 'Purchase Orders', 'href' => 'purchase-orders.php', 'page' => 'purchase-orders'],
        ['icon' => 'bi-cash-coin',          'label' => 'Payments',        'href' => 'payments.php',        'page' => 'payments'],
        ['icon' => 'bi-file-earmark-text',  'label' => 'Invoices',        'href' => 'invoices.php',        'page' => 'invoices'],
        ['icon' => 'bi-calendar-event',     'label' => 'Calendar',        'href' => 'calendar.php',        'page' => 'calendar'],
    ]],
    ['section' => 'Administration', 'items' => [
        ['icon' => 'bi-graph-up',           'label' => 'Reports',         'href' => 'reports.php',         'page' => 'reports'],
        ['icon' => 'bi-bell',               'label' => 'Notifications',   'href' => 'notifications.php',   'page' => 'notifications'],
        ['icon' => 'bi-person-lock',        'label' => 'User Accounts',   'href' => 'users.php',           'page' => 'users'],
        ['icon' => 'bi-chat-square-heart',  'label' => 'Feedback',        'href' => 'feedback.php',        'page' => 'feedback'],
        ['icon' => 'bi-wallet2',            'label' => 'Commission',      'href' => 'commission.php',      'page' => 'commission'],
        ['icon' => 'bi-layout-text-window', 'label' => 'Content',         'href' => 'content.php',         'page' => 'content'],
    ]]
];

// Receptionist menu
$receptionist_menu = [
    ['section' => 'Overview', 'items' => [
        ['icon' => 'bi-speedometer2',      'label' => 'Dashboard',       'href' => 'dashboard.php',                   'page' => 'dashboard'],
    ]],
    ['section' => 'Front Desk', 'items' => [
        ['icon' => 'bi-calendar-check',    'label' => 'Appointments',    'href' => '../admin/appointments.php',        'page' => 'appointments'],
        ['icon' => 'bi-people',            'label' => 'Clients',         'href' => '../admin/clients.php',             'page' => 'clients'],
        ['icon' => 'bi-scissors',          'label' => 'Services',        'href' => '../admin/services.php',            'page' => 'services'],
        ['icon' => 'bi-clock-history',     'label' => 'Staff Schedule',  'href' => '../admin/shifts.php',              'page' => 'shifts'],
        ['icon' => 'bi-cash-coin',         'label' => 'Payments',        'href' => '../admin/payments.php',            'page' => 'payments'],
        ['icon' => 'bi-file-earmark-text', 'label' => 'Invoices',        'href' => '../admin/invoices.php',            'page' => 'invoices'],
        ['icon' => 'bi-calendar-event',    'label' => 'Calendar',        'href' => '../admin/calendar.php',            'page' => 'calendar'],
    ]],
    ['section' => 'Other', 'items' => [
        ['icon' => 'bi-bell',              'label' => 'Notifications',   'href' => '../admin/notifications.php',       'page' => 'notifications'],
    ]]
];

// Stylist menu
$stylist_menu = [
    ['section' => 'Overview', 'items' => [
        ['icon' => 'bi-speedometer2',  'label' => 'Dashboard',       'href' => 'dashboard.php',             'page' => 'dashboard'],
    ]],
    ['section' => 'My Work', 'items' => [
        ['icon' => 'bi-calendar-check','label' => 'My Appointments', 'href' => '../admin/appointments.php', 'page' => 'appointments'],
        ['icon' => 'bi-clock-history', 'label' => 'My Schedule',     'href' => '../admin/shifts.php',       'page' => 'shifts'],
        ['icon' => 'bi-list-check',    'label' => 'My Tasks',        'href' => '../admin/tasks.php',        'page' => 'tasks'],
        ['icon' => 'bi-scissors',      'label' => 'Services',        'href' => '../admin/services.php',     'page' => 'services'],
        ['icon' => 'bi-wallet2',       'label' => 'My Commission',   'href' => '../admin/commission.php',   'page' => 'commission'],
        ['icon' => 'bi-calendar-event','label' => 'Calendar',        'href' => '../admin/calendar.php',     'page' => 'calendar'],
    ]],
    ['section' => 'Other', 'items' => [
        ['icon' => 'bi-bell',          'label' => 'Notifications',   'href' => '../admin/notifications.php','page' => 'notifications'],
    ]]
];


// Client menu
$client_menu = [
    ['section' => 'Overview', 'items' => [
        ['icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'href' => 'dashboard.php', 'page' => 'dashboard'],
    ]],
    ['section' => 'My Salon', 'items' => [
        ['icon' => 'bi-calendar-check', 'label' => 'My Appointments', 'href' => 'dashboard.php#appointments', 'page' => 'appointments'],
        ['icon' => 'bi-person-circle', 'label' => 'My Profile', 'href' => 'profile.php', 'page' => 'profile'],
    ]]
];

$menu = $admin_menu;
if ($current_role === 'receptionist') $menu = $receptionist_menu;
if ($current_role === 'stylist')      $menu = $stylist_menu;
if ($current_role === 'client')       $menu = $client_menu;

// Count unread notifications
$unread_count = 0;
if (isset($conn)) {
    $uid = (int)($_SESSION['user_id'] ?? 0);
    $res = $conn->query("SELECT COUNT(*) as c FROM notifications WHERE (user_id = $uid OR user_id IS NULL) AND is_read = 0");
    if ($res) $unread_count = $res->fetch_assoc()['c'] ?? 0;
}
?>
<?php
$profile_href = ($current_role === 'admin') ? 'profile.php' : (($current_role === 'client') ? 'profile.php' : 'profile.php');
?>
<aside class="sidebar" id="sidebar">
  <a class="brand" href="dashboard.php">
    <span class="brand-mark"><i class="bi bi-scissors"></i></span>
    <span class="brand-name">Elegance Salon<small>Management System</small></span>
  </a>
  <nav class="sidebar-nav" id="sidebarNav">
    <?php foreach ($menu as $section): ?>
    <div class="nav-section">
      <div class="nav-label"><?= e($section['section']) ?></div>
      <?php foreach ($section['items'] as $item): ?>
        <?php $active = ($current_page === $item['page'] || $current_page === str_replace('.php','',$item['href'])) ? 'active' : ''; ?>
        <a class="nav-link <?= $active ?>" href="<?= e($item['href']) ?>">
          <i class="bi <?= e($item['icon']) ?>"></i>
          <?= e($item['label']) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-foot">
    <a class="nav-link" href="<?= e($profile_href) ?>"><i class="bi bi-person-circle"></i>Profile</a>
    <a class="nav-link" href="<?= $prefix ?>logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
  </div>
</aside>

