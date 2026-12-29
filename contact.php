<?php
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Us | Elegance Salon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="css/responsive.css" rel="stylesheet">
</head>
<body>

<?php require __DIR__ . '/includes/public_nav.php'; ?>

<!-- PAGE HERO -->
<header class="page-hero page-hero-contact">
  <div class="container">
    <div class="crumbs"><a href="index.php">Home</a> &nbsp;/&nbsp; Contact Us</div>
    <h1 class="mt-2 reveal reveal-delay-2">Contact Us</h1>
    <p class="mx-auto reveal reveal-delay-3" style="max-width:560px">Questions, bookings or just want to say hello —
      we would love to hear from you.</p>
  </div>
</header>

<!-- CONTACT INFORMATION -->
<section class="reveal-on-scroll">
  <div class="container">
    <div class="sec-head">
      <span class="eyebrow">Get In Touch</span>
      <h2>Contact Details</h2>
      <div class="gold-divider"><i class="bi bi-flower1"></i></div>
    </div>

    <!-- ================================================================
         IMPORTANT: The requirement asks for the contact details of the
         ORGANIZATION THAT DEVELOPED THE APPLICATION.
         Replace the [placeholders] below with the real details.
    ================================================================= -->
    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-3">
        <div class="contact-card">
          <div class="icon-circle"><i class="bi bi-building"></i></div>
          <h6>Developer Organization</h6>
          <p>[Organization Name]<br>
             <small>(HDSE Semester Project)</small></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="contact-card">
          <div class="icon-circle"><i class="bi bi-envelope"></i></div>
          <h6>Email</h6>
          <p><a href="mailto:example@email.com">[example@email.com]</a></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="contact-card">
          <div class="icon-circle"><i class="bi bi-telephone"></i></div>
          <h6>Phone</h6>
          <p><a href="tel:+923001234567">+92 XXX XXXXXXX</a></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="contact-card">
          <div class="icon-circle"><i class="bi bi-geo-alt"></i></div>
          <h6>Address</h6>
          <p>Karachi, Pakistan</p>
        </div>
      </div>
    </div>

    <!-- Salon visiting hours (second row) -->
    <div class="row g-4 mt-2 justify-content-center">
      <div class="col-md-6 col-lg-3">
        <div class="contact-card">
          <div class="icon-circle"><i class="bi bi-clock"></i></div>
          <h6>Salon Hours</h6>
          <p>Mon – Sat: 10:00 AM – 9:00 PM<br>Sunday: 12:00 PM – 6:00 PM</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="contact-card">
          <div class="icon-circle"><i class="bi bi-geo"></i></div>
          <h6>Salon Location</h6>
          <p>Sea View Road, Clifton,<br>Karachi, Pakistan</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- QUICK MESSAGE FORM (optional helper - not the main requirement) -->
<section class="reveal-on-scroll" style="background:var(--ivory)">
  <div class="container" style="max-width:720px">
    <div class="sec-head">
      <span class="eyebrow">Quick Message</span>
      <h2>Send Us a Message</h2>
    </div>
    <div class="panel p-4" style="background:#fff">
      <div id="formSuccess"></div>
      <form method="post" action="public_actions.php">
        <input type="hidden" name="action" value="contact">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label required" for="cName">Your Name</label>
            <input type="text" class="form-control" id="cName" name="name" required>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label required" for="cEmail">Email</label>
            <input type="email" class="form-control" id="cEmail" name="email" required>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="cPhone">Phone</label>
            <input type="tel" class="form-control" id="cPhone" name="phone" placeholder="03xx-xxxxxxx">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="cSubject">Subject</label>
            <select class="form-select" id="cSubject" name="subject">
              <option>General Inquiry</option><option>Appointment</option><option>Services</option><option>Feedback</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label required" for="cMsg">Message <span class="char-counter" id="contactCount">0/500</span></label>
            <textarea class="form-control" id="cMsg" name="message" rows="4" maxlength="500" required placeholder="Tell us how we can help..."></textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary-custom"><i class="bi bi-send me-1"></i>Send Message</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<?php if ($flash = get_flash()): ?>
<div class="public-toast-wrap" aria-live="polite" aria-atomic="true">
  <div class="public-toast <?= e($flash['type']) ?>" id="publicToast">
    <span class="toast-icon"><i class="bi <?= $flash['type'] === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' ?>"></i></span>
    <div><strong><?= $flash['type'] === 'success' ? 'Elegance Salon' : 'Please check' ?></strong><div><?= e($flash['message']) ?></div></div>
    <button type="button" class="toast-close" onclick="this.closest('.public-toast').remove()" aria-label="Close">&times;</button>
  </div>
</div>
<?php endif; ?>

<!-- INTERACTIVE VISIT SECTION -->
<section class="contact-experience reveal-on-scroll">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
        <div class="map-card">
          <div class="map-overlay"><span class="eyebrow">Find Us</span><h3>Visit Elegance Salon</h3><p>Sea View Road, Clifton, Karachi</p><a class="btn btn-gold btn-sm" href="https://www.google.com/maps/search/?api=1&query=Clifton%20Karachi" target="_blank" rel="noopener noreferrer"><i class="bi bi-map me-1"></i>Open in Maps</a></div>
          <iframe title="Elegance Salon location map" src="https://www.openstreetmap.org/export/embed.html?bbox=67.010%2C24.805%2C67.045%2C24.825&layer=mapnik&marker=24.815%2C67.028" loading="lazy"></iframe>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="contact-action-panel">
          <span class="eyebrow">Need a faster answer?</span>
          <h3>Let's make it easy.</h3>
          <p>Call us for appointment availability, service questions or directions.</p>
          <div class="quick-action"><i class="bi bi-telephone"></i><div><small>Call us</small><a href="tel:+923001234567">+92 300 1234567</a></div></div>
          <div class="quick-action"><i class="bi bi-envelope"></i><div><small>Email</small><a href="mailto:info@elegancesalon.pk">info@elegancesalon.pk</a></div></div>
          <div class="quick-action"><i class="bi bi-clock"></i><div><small>Opening hours</small><strong>Mon–Sat · 10 AM–9 PM</strong></div></div>
          <a href="services.php#book" class="btn btn-primary-custom w-100 mt-3"><i class="bi bi-calendar-heart me-1"></i>Book an Appointment</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER (shared) -->
<?php require __DIR__ . '/includes/public_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/public.js"></script>
<script>
const msgBox=document.getElementById('cMsg'), counter=document.getElementById('contactCount');
if(msgBox&&counter){ const update=()=>counter.textContent=`${msgBox.value.length}/500`; msgBox.addEventListener('input',update); update(); }
</script>
<script src="js/validation.js"></script>
</body>
</html>
