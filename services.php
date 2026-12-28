<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? 'All');
$services = [];

$stmt = $conn->prepare("SELECT s.id, s.name, s.category, s.description, s.duration, s.price,
    GROUP_CONCAT(DISTINCT st.name ORDER BY st.name SEPARATOR ', ') AS stylists
    FROM services s
    LEFT JOIN staff_services ss ON ss.service_id = s.id
    LEFT JOIN staff st ON st.id = ss.staff_id AND st.status = 'Active'
    WHERE s.status = 'Active'
    GROUP BY s.id, s.name, s.category, s.description, s.duration, s.price
    ORDER BY s.category, s.name");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $services[] = $row;
    $stmt->close();
}

$categories = [];
foreach ($services as $service) {
    if (!empty($service['category'])) $categories[$service['category']] = true;
}
ksort($categories);

function service_matches(array $service, string $search, string $category): bool {
    $categoryMatch = $category === '' || $category === 'All' || strcasecmp((string)$service['category'], $category) === 0;
    if (!$categoryMatch) return false;
    if ($search === '') return true;
    $haystack = strtolower(implode(' ', [
        $service['name'] ?? '', $service['category'] ?? '', $service['description'] ?? '', $service['stylists'] ?? ''
    ]));
    return strpos($haystack, strtolower($search)) !== false;
}


/* Every service gets its own photo: images/services/<service-name-slug>.jpg
   e.g. "Gel Manicure" -> images/services/gel-manicure.jpg
   To change a photo, replace that file (or drop in a new one with the same name).
   Services added later from the admin panel fall back to a category photo. */
function service_image(string $name, string $category, int $index = 0): string {
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');
    $file = __DIR__ . '/images/services/' . $slug . '.jpg';
    if (is_file($file)) return 'images/services/' . $slug . '.jpg';

    $pools = [
        'hair'        => ['hair-styling', 'hair-cutting', 'straightening'],
        'nails'       => ['manicure', 'nail-art', 'pedicure'],
        'facial/skin' => ['classic-facial', 'deluxe-facial', 'anti-aging-facial'],
        'makeup'      => ['party-makeup', 'bridal-makeup'],
    ];
    $cat = strtolower(trim($category));
    if (isset($pools[$cat])) return 'images/services/' . $pools[$cat][$index % count($pools[$cat])] . '.jpg';
    return 'images/services/salon-interior.jpg';
}

$filteredServices = array_values(array_filter($services, fn($s) => service_matches($s, $search, $category)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Services | Elegance Salon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet"><link href="css/responsive.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/includes/public_nav.php'; ?>

<header class="page-hero page-hero-services">
  <div class="container">
    <div class="crumbs"><a href="index.php">Home</a> &nbsp;/&nbsp; Services</div>
    <h1 class="mt-2">Our Services</h1>
    <p class="mx-auto" style="max-width:620px">Explore our signature hair, nail, skin and makeup treatments. Search by service, category, description or stylist.</p>
  </div>
</header>

<section class="reveal-on-scroll pt-4 pb-2">
  <div class="container">
    <form class="services-search-panel" method="get" action="services.php" id="servicesSearchForm">
      <div class="service-search-field">
        <i class="bi bi-search"></i>
        <input type="search" name="q" id="serviceSearch" value="<?= e($search) ?>" placeholder="Search hair, facial, manicure, Ayesha..." autocomplete="off">
      </div>
      <select name="category" id="serviceCategory" class="form-select service-category-select">
        <option value="All">All Categories</option>
        <?php foreach (array_keys($categories) as $cat): ?>
          <option value="<?= e($cat) ?>" <?= strcasecmp($category, $cat) === 0 ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary-custom" type="submit"><i class="bi bi-search me-1"></i>Search</button>
      <?php if ($search !== '' || $category !== 'All'): ?><a class="btn btn-ghost" href="services.php">Reset</a><?php endif; ?>
    </form>
    <div class="small text-muted-salon mt-3 text-center" id="serviceResultCount">
      Showing <?= count($filteredServices) ?> of <?= count($services) ?> services
      <?php if ($search !== ''): ?> for <strong>“<?= e($search) ?>”</strong><?php endif; ?>
      <?php if ($category !== 'All'): ?> in <strong><?= e($category) ?></strong><?php endif; ?>.
    </div>
  </div>
</section>

<section class="reveal-on-scroll" id="book">
  <div class="container">
    <div class="row g-4" id="serviceGrid">
      <?php foreach ($services as $i => $service):
        $serviceName = (string)$service['name'];
        $image = service_image($serviceName, (string)$service['category'], $i);
      ?>
        <div class="col-md-6 col-lg-3 service-item<?= service_matches($service, $search, $category) ? '' : ' d-none' ?>" data-search="<?= e(strtolower($serviceName.' '.$service['category'].' '.$service['description'].' '.$service['stylists'])) ?>" data-category="<?= e(strtolower($service['category'])) ?>">
          <div class="card-salon h-100">
            <img src="<?= e($image) ?>" class="card-img-top" alt="<?= e($serviceName) ?>" loading="lazy">
            <div class="card-body d-flex flex-column">
              <span class="eyebrow"><?= e($service['category']) ?></span>
              <h5 class="card-title service-title mt-1"><?= e($serviceName) ?></h5>
              <p class="text-muted-salon small mb-2 service-desc"><?= e($service['description'] ?: 'Premium salon service tailored to you.') ?></p>
              <?php if (!empty($service['stylists'])): ?><p class="small mb-1 text-muted-salon service-stylists"><i class="bi bi-person-badge me-1"></i><?= e($service['stylists']) ?></p><?php endif; ?>
              <div class="mt-auto pt-2">
                <p class="mb-2 service-meta"><span class="price">Rs. <?= number_format((float)$service['price']) ?></span><span class="duration"><i class="bi bi-clock me-1"></i><?= (int)$service['duration'] ?> min</span></p>
                <button class="btn btn-primary-custom btn-sm w-100" type="button" onclick='openBooking(<?= json_encode($serviceName) ?>)'><i class="bi bi-calendar-check me-1"></i>Book Appointment</button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

<div class="col-12<?= $filteredServices ? ' d-none' : '' ?>" id="liveEmpty"><div class="search-empty-state py-5"><i class="bi bi-search"></i><h3>No services match your search</h3><p>Try a different service name, stylist or category.</p><a class="btn btn-ghost" href="services.php">Reset Search</a></div></div>
    </div>
  </div>
</section>

<!-- BOOKING MODAL -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="post" action="public_actions.php">
      <input type="hidden" name="action" value="booking">
      <div class="modal-header"><h5 class="modal-title" id="bookingModalLabel">Book Appointment</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body">
        <input type="hidden" id="bookService" name="service">
        <p class="small text-muted-salon mb-3" id="bookServiceHint"></p>
        <div class="mb-3"><label class="form-label required" for="bkName">Full Name</label><input type="text" class="form-control" id="bkName" name="name" required></div>
        <div class="mb-3"><label class="form-label required" for="bkPhone">Phone</label><input type="tel" class="form-control" id="bkPhone" name="phone" placeholder="0345-1234567" required></div>
        <div class="row g-3 mb-3"><div class="col-6"><label class="form-label required" for="bkDate">Date</label><input type="date" class="form-control" id="bkDate" name="date" required></div><div class="col-6"><label class="form-label required" for="bkTime">Time Slot</label><select class="form-select" id="bkTime" name="time_slot" required><option value="">Choose...</option><option>09:00 AM</option><option>10:00 AM</option><option>11:30 AM</option><option>01:00 PM</option><option>03:30 PM</option><option>05:00 PM</option><option>06:30 PM</option></select></div></div>
        <div><label class="form-label" for="bkNotes">Notes (optional)</label><textarea class="form-control" id="bkNotes" name="notes" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary-custom"><i class="bi bi-calendar-check me-1"></i>Confirm Booking</button></div>
    </form>
  </div></div>
</div>

<?php if ($flash = get_flash()): ?>
<div class="public-toast-wrap" aria-live="polite" aria-atomic="true"><div class="public-toast <?= e($flash['type']) ?>" id="publicToast"><span class="toast-icon"><i class="bi <?= $flash['type'] === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' ?>"></i></span><div><strong><?= $flash['type'] === 'success' ? 'Elegance Salon' : 'Please check' ?></strong><div><?= e($flash['message']) ?></div></div><button type="button" class="toast-close" onclick="this.closest('.public-toast').remove()" aria-label="Close">&times;</button></div></div>
<?php endif; ?>

<?php require __DIR__ . '/includes/public_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="js/public.js"></script>
<script>
function openBooking(service){document.getElementById('bookService').value=service;document.getElementById('bookServiceHint').textContent='Booking: '+service;new bootstrap.Modal(document.getElementById('bookingModal')).show();}
const dateInput=document.getElementById('bkDate');if(dateInput){const d=new Date();d.setMinutes(d.getMinutes()-d.getTimezoneOffset());dateInput.min=d.toISOString().slice(0,10);}
</script>

<script>
/* Live search: filters cards as you type / change category (form still works as a no-JS fallback) */
(function(){
  const form=document.getElementById('servicesSearchForm');
  const input=document.getElementById('serviceSearch');
  const select=document.getElementById('serviceCategory');
  const grid=document.getElementById('serviceGrid');
  const count=document.getElementById('serviceResultCount');
  if(!form||!input||!select||!grid) return;
  const items=[...grid.querySelectorAll('.service-item')];
  const total=items.length;
  const empty=document.getElementById('liveEmpty');
  function apply(){
    const q=input.value.trim().toLowerCase();
    const cat=select.value.toLowerCase();
    let shown=0;
    items.forEach(it=>{
      const okCat=(cat==='all'||cat==='')||it.dataset.category===cat;
      const okQ=!q||it.dataset.search.indexOf(q)!==-1;
      const show=okCat&&okQ;
      it.classList.toggle('d-none',!show);
      if(show) shown++;
    });
    empty.classList.toggle('d-none',shown>0);
    if(count){
      let t='Showing '+shown+' of '+total+' services';
      if(q) t+=' for \u201c'+q.replace(/[<>&]/g,'')+'\u201d';
      if(cat!=='all'&&cat!=='') t+=' in '+select.options[select.selectedIndex].text;
      count.textContent=t+'.';
    }
    const url=new URL(window.location);
    q?url.searchParams.set('q',input.value.trim()):url.searchParams.delete('q');
    (cat==='all'||cat==='')?url.searchParams.delete('category'):url.searchParams.set('category',select.value);
    history.replaceState(null,'',url);
  }
  input.addEventListener('input',apply);
  select.addEventListener('change',apply);
  form.addEventListener('submit',e=>{e.preventDefault();apply();});
})();
</script>
</body></html>
