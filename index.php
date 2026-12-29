<?php
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Elegance Salon | Beauty, Confidence &amp; Elegance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="css/responsive.css" rel="stylesheet">
</head>
<body>

<?php require __DIR__ . '/includes/public_nav.php'; ?>

<!-- ======================= HERO ======================= -->
<header class="hero">
  <div class="hero-glow hero-glow-one"></div><div class="hero-glow hero-glow-two"></div>
  <div class="container">
    <span class="hero-eyebrow reveal reveal-delay-1">Karachi &middot; Est. 2018</span>
    <h1 class="hero-title reveal reveal-delay-2">Beauty, <span>Confidence</span> &amp; Elegance</h1>
    <p class="reveal reveal-delay-3">Step into Elegance Salon, where our expert stylists blend premium
       products, artistry and care to create the look that is truly <em>you</em> —
       from hair styling to facials, manicures and more.</p>
    <a class="btn btn-primary-custom btn-lg reveal reveal-delay-4" href="services.php#book"><i class="bi bi-calendar-plus me-1"></i>Book Appointment</a>
    <a class="btn btn-outline-light btn-lg" href="services.php">Explore Services</a>
  </div>
</header>

<!-- ======================= ABOUT ======================= -->
<section class="reveal-on-scroll about-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <img src="https://images.pexels.com/photos/30660990/pexels-photo-30660990.jpeg?auto=compress&cs=tinysrgb&w=1600" alt="Inside the Elegance Salon studio" class="img-fluid rounded-4 shadow w-100">
      </div>
      <div class="col-lg-6">
        <div class="sec-head text-start mb-4" style="margin:0">
          <span class="eyebrow">About Us</span>
          <h2 class="mt-2">The Elegance <span style="color:var(--blush-dark)">Experience</span></h2>
        </div>
        <p class="text-muted-salon">Elegance Salon is a full-service beauty studio
          offering hair styling, manicures, pedicures and expert facials.
          Every visit is designed around <strong>you</strong> — we listen to your
          preferences, recommend what suits you best, and finish with details
          that make you feel confident.</p>
        <ul class="list-unstyled mt-4 mb-0">
          <li class="mb-2"><i class="bi bi-patch-check-fill me-2" style="color:var(--gold)"></i>Certified &amp; experienced stylists</li>
          <li class="mb-2"><i class="bi bi-patch-check-fill me-2" style="color:var(--gold)"></i>Premium, skin-friendly products</li>
          <li class="mb-2"><i class="bi bi-patch-check-fill me-2" style="color:var(--gold)"></i>Hygienic, comfortable environment</li>
          <li class="mb-2"><i class="bi bi-patch-check-fill me-2" style="color:var(--gold)"></i>Easy online &amp; in-salon appointments</li>
        </ul>
        <a class="btn btn-ghost mt-4" href="contact.php">Get in Touch <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- ======================= FEATURED SERVICES ======================= -->
<section class="reveal-on-scroll" style="background:var(--ivory)">
  <div class="container">
    <div class="sec-head">
      <span class="eyebrow">What We Offer</span>
      <h2>Featured Services</h2>
      <div class="gold-divider"><i class="bi bi-flower1"></i></div>
      <p>Our most loved treatments, performed with premium products and a personal touch.</p>
    </div>

    <div class="row g-4">
      <!-- NOTE (Laravel): this card will repeat with @foreach ($featuredServices) -->
      <div class="col-md-6 col-lg-3 service-item">
        <div class="card-salon">
          <img src="images/hair-styling.jpg" class="card-img-top" alt="Hair styling service" loading="lazy">
          <div class="card-body">
            <h5 class="card-title service-title">Hair Styling</h5>
            <p class="text-muted-salon small mb-2 service-desc">Blow-dry, curling &amp; straightening for a polished fresh look.</p>
            <div class="mt-auto pt-2"><p class="mb-2 service-meta"><span class="price">Rs. 1,500</span><span class="duration"><i class="bi bi-clock me-1"></i>60 min</span></p>
            <a class="btn btn-primary-custom btn-sm w-100" href="services.php#book">Book Appointment</a></div>
          </div>
        </div>
      </div>


      <div class="col-md-6 col-lg-3 service-item">
        <div class="card-salon">
          <img src="images/styling.jpg" class="card-img-top" alt="Manicure service" loading="lazy">
          <div class="card-body">
            <h5 class="card-title service-title">Manicure</h5>
            <p class="text-muted-salon small mb-2 service-desc">Shaping, cuticle care &amp; polish for beautiful hands.</p>
            <div class="mt-auto pt-2"><p class="mb-2 service-meta"><span class="price">Rs. 1,200</span><span class="duration"><i class="bi bi-clock me-1"></i>45 min</span></p>
            <a class="btn btn-primary-custom btn-sm w-100" href="services.php#book">Book Appointment</a></div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 service-item">
        <div class="card-salon">
          <img src="images/pedicure.jpg" class="card-img-top" alt="Pedicure service" loading="lazy">
          <div class="card-body">
            <h5 class="card-title service-title">Pedicure</h5>
            <p class="text-muted-salon small mb-2 service-desc">Complete foot care, scrub &amp; relaxing massage.</p>
            <div class="mt-auto pt-2"><p class="mb-2 service-meta"><span class="price">Rs. 1,500</span><span class="duration"><i class="bi bi-clock me-1"></i>60 min</span></p>
            <a class="btn btn-primary-custom btn-sm w-100" href="services.php#book">Book Appointment</a></div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 service-item">
        <div class="card-salon">
          <img src="images/facial.jpg" class="card-img-top" alt="Facial service" loading="lazy">
          <div class="card-body">
            <h5 class="card-title service-title">Classic Facial</h5>
            <p class="text-muted-salon small mb-2 service-desc">Cleanse, exfoliate &amp; mask for glowing skin.</p>
            <div class="mt-auto pt-2"><p class="mb-2 service-meta"><span class="price">Rs. 2,000</span><span class="duration"><i class="bi bi-clock me-1"></i>60 min</span></p>
            <a class="btn btn-primary-custom btn-sm w-100" href="services.php#book">Book Appointment</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================= WHY CHOOSE US ======================= -->
<section class="reveal-on-scroll">
  <div class="container">
    <div class="sec-head">
      <span class="eyebrow">Why Choose Us</span>
      <h2>The Elegance Difference</h2>
      <div class="gold-divider"><i class="bi bi-flower1"></i></div>
    </div>
    <div class="row g-4">
      <div class="col-sm-6 col-lg-3">
        <div class="icon-card reveal-on-scroll">
          <div class="icon-circle"><i class="bi bi-person-check"></i></div>
          <h5>Professional Stylists</h5>
          <p>Certified experts trained in the latest techniques.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="icon-card reveal-on-scroll">
          <div class="icon-circle"><i class="bi bi-gem"></i></div>
          <h5>Quality Products</h5>
          <p>Only premium, skin-friendly brands touch your hair and skin.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="icon-card reveal-on-scroll">
          <div class="icon-circle"><i class="bi bi-house-heart"></i></div>
          <h5>Comfortable Environment</h5>
          <p>A calm, hygienic and beautifully designed space.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="icon-card reveal-on-scroll">
          <div class="icon-circle"><i class="bi bi-calendar2-check"></i></div>
          <h5>Easy Appointments</h5>
          <p>Book in minutes — the salon manages the rest.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================= FEATURED STYLISTS ======================= -->
<section class="reveal-on-scroll" style="background:var(--ivory)">
  <div class="container">
    <div class="sec-head">
      <span class="eyebrow">Meet Our Team</span>
      <h2>Featured Stylists</h2>
      <div class="gold-divider"><i class="bi bi-flower1"></i></div>
    </div>
    <div class="row g-4">
      <div class="col-6 col-lg-3">
        <div class="stylist-card reveal-on-scroll">
          <img src="images/stylist-1.jpg" alt="Ayesha Khan - Hair Stylist">
          <h5>Ayesha Khan</h5>
          <span class="speciality">Hair Styling &amp; Bridal</span>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stylist-card reveal-on-scroll">
          <img src="images/stylist-2.jpg" alt="Zara Ahmed - Facial Specialist">
          <h5>Zara Ahmed</h5>
          <span class="speciality">Facial &amp; Skin Care</span>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stylist-card reveal-on-scroll">
          <img src="images/stylist-3.jpg" alt="Sana Malik - Nail Artist">
          <h5>Sana Malik</h5>
          <span class="speciality">Nails &amp; Pedicure</span>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stylist-card reveal-on-scroll">
          <img src="images/stylist-4.jpg" alt="Mehak Ali - Makeup Artist">
          <h5>Mehak Ali</h5>
          <span class="speciality">Hair &amp; Makeup</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================= CTA ======================= -->
<section class="reveal-on-scroll pt-0">
  <div class="container">
    <div class="cta-band">
      <h2>Ready for your next look?</h2>
      <p>Reserve your appointment today and let our team take care of the rest.</p>
      <a class="btn btn-gold btn-lg mt-2" href="services.php#book"><i class="bi bi-calendar-plus me-1"></i>Book Appointment</a>
      <a class="btn btn-outline-light btn-lg mt-2 ms-lg-2" href="contact.php">Contact Us</a>
    </div>
  </div>
</section>

<!-- ======================= FOOTER (shared) ======================= -->
<?php require __DIR__ . '/includes/public_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/public.js"></script>
</body>
</html>
