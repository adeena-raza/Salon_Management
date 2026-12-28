<?php
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Submit Feedback | Elegance Salon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="css/responsive.css" rel="stylesheet">
</head>
<body>

<?php require __DIR__ . '/includes/public_nav.php'; ?>

<!-- PAGE HERO -->
<header class="page-hero page-hero-feedback">
  <div class="container">
    <div class="crumbs"><a href="index.php">Home</a> &nbsp;/&nbsp; Feedback</div>
    <h1 class="mt-2 reveal reveal-delay-2">Submit Feedback</h1>
    <p class="mx-auto" style="max-width:560px">Your opinion helps us improve. We value every
      review from our lovely clients.</p>
  </div>
</header>

<!-- FEEDBACK FORM -->
<section class="reveal-on-scroll">
  <div class="container" style="max-width:720px">
    <div class="panel p-4" style="background:#fff">
      <div class="sec-head mb-4" style="margin:0">
        <span class="eyebrow">Your Review</span>
        <h2 class="mt-2">How was your visit?</h2>
      </div>

      <div id="formSuccess"></div>

      <!-- NOTE (Laravel): this form will POST to a feedback controller and
           save the record in the feedbacks table. Frontend validation only
           improves usability -- it is NOT security. -->
      <form method="post" action="public_actions.php">
        <input type="hidden" name="action" value="feedback">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label required" for="fbName">Name</label>
            <input type="text" class="form-control" id="fbName" name="name" required>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label required" for="fbEmail">Email</label>
            <input type="email" class="form-control" id="fbEmail" name="email" required>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-12">
            <label class="form-label required d-block">Rating</label>
            <div class="star-rating" id="starRating">
              <input type="radio" id="star5" name="rating" value="5"><label for="star5" title="Excellent"><i class="bi bi-star-fill"></i></label>
              <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="Very Good"><i class="bi bi-star-fill"></i></label>
              <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="Good"><i class="bi bi-star-fill"></i></label>
              <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="Fair"><i class="bi bi-star-fill"></i></label>
              <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="Poor"><i class="bi bi-star-fill"></i></label>
            </div>
          </div>
          <div class="col-12">
            <label class="form-label required" for="fbSubject">Subject</label>
            <input type="text" class="form-control" id="fbSubject" name="subject" placeholder="e.g. Hair Styling service" required>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-12">
            <label class="form-label required" for="fbMessage">Feedback Message</label>
            <textarea class="form-control" id="fbMessage" name="message" rows="5" maxlength="700" required placeholder="Tell us about your experience..."></textarea>
            <div class="char-counter" id="feedbackCount">0/700</div>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary-custom"><i class="bi bi-send-check me-1"></i>Submit Feedback</button>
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

<!-- FOOTER (shared) -->
<?php require __DIR__ . '/includes/public_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/public.js"></script>
<script>
const fbMsg=document.getElementById('fbMessage'), fbCount=document.getElementById('feedbackCount');
if(fbMsg&&fbCount){const update=()=>fbCount.textContent=`${fbMsg.value.length}/700`;fbMsg.addEventListener('input',update);update();}
</script>
<script src="js/validation.js"></script>
</body>
</html>
