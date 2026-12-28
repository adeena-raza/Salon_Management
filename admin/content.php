<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Content Management | Elegance Salon Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
<link href="../css/dashboard.css" rel="stylesheet">
<link href="../css/responsive.css" rel="stylesheet">
</head>
<body class="dash-body" data-role="admin" data-page="content">

<aside class="sidebar" id="sidebar">
  <a class="brand" href="dashboard.php"><span class="brand-mark"><i class="bi bi-scissors"></i></span><span class="brand-name">Elegance Salon<small>Management System</small></span></a>
  <nav class="sidebar-nav" id="sidebarNav"></nav>
  <div class="sidebar-foot">
    <a class="nav-link" href="profile.php"><i class="bi bi-person-circle"></i>Profile</a>
    <a class="nav-link" href="../login.php" onclick="clearDemoRole(event)"><i class="bi bi-box-arrow-right"></i>Logout</a>
  </div>
</aside>

<div class="dash-main">
  <header class="topbar">
    <button class="icon-btn sidebar-overlay-btn" id="sidebarToggle" aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
    <h1 class="page-title">Content Management</h1>
    <div class="ms-auto d-flex align-items-center gap-3">
      <a class="icon-btn" href="notifications.php" aria-label="Notifications"><i class="bi bi-bell"></i><span class="badge bg-danger badge-dot" data-notif-count></span></a>
      <a href="profile.php" class="user-chip"><img src="../images/stylist-1.jpg" alt="User avatar"><span class="chip-text"><span class="u-name" data-js-user-name>Nadia Khan</span><br><span class="u-role" data-js-user-role>Administrator</span></span></a>
    </div>
  </header>

  <main class="dash-content">
    <!-- NOTE (Laravel): this form will later save into a
         website_contents table via a ContentController. This is a
         simple form UI only - NOT a full CMS. Admin only. -->
    <div class="panel" style="max-width:860px">
      <div class="panel-head"><h5><i class="bi bi-layout-text-window me-2" style="color:var(--blush-dark)"></i>Website Content</h5></div>
      <div class="panel-body">
        <div id="formSuccess"></div>
        <form data-validate data-success-message="Content saved. (Demo only - the public pages still show the hard-coded text.)">
          <div class="row g-4">
            <div class="col-12">
              <h6 class="text-muted text-uppercase" style="font-size:.75rem;letter-spacing:1px">Home Page</h6>
              <div class="mb-3">
                <label class="form-label required" for="cnHeroHead">Hero Heading</label>
                <input type="text" class="form-control" id="cnHeroHead" name="hero_heading" value="Beauty, Confidence &amp; Elegance" required>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label class="form-label required" for="cnHeroDesc">Hero Description</label>
                <textarea class="form-control" id="cnHeroDesc" name="hero_description" rows="3" required>Step into Elegance Salon, where our expert stylists blend premium products, artistry and care to create the look that is truly you.</textarea>
                <div class="invalid-feedback"></div>
              </div>
              <div class="mb-3">
                <label class="form-label required" for="cnAbout">About Salon Text</label>
                <textarea class="form-control" id="cnAbout" name="about_text" rows="3" required>Elegance Salon is a full-service beauty studio offering hair styling, manicures, pedicures and expert facials.</textarea>
                <div class="invalid-feedback"></div>
              </div>
            </div>
            <div class="col-12">
              <h6 class="text-muted text-uppercase" style="font-size:.75rem;letter-spacing:1px">Contact Information</h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required" for="cnPhone">Phone</label>
                  <input type="tel" class="form-control" id="cnPhone" name="phone" data-type="phone" value="+92 300 1234567" required>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                  <label class="form-label required" for="cnEmail">Email</label>
                  <input type="email" class="form-control" id="cnEmail" name="email" value="info@elegancesalon.pk" required>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-12">
                  <label class="form-label required" for="cnAddress">Address</label>
                  <input type="text" class="form-control" id="cnAddress" name="address" value="Sea View Road, Clifton, Karachi" required>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="reset" class="btn btn-light">Reset</button>
            <button type="submit" class="btn btn-primary-custom"><i class="bi bi-save me-1"></i>Save Content</button>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/data.js"></script>
<script src="../js/main.js"></script>
<script src="../js/validation.js"></script>
</body>
</html>
