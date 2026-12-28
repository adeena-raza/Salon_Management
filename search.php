<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/auth.php';
$q=trim($_GET['q']??'');
$category=trim($_GET['category']??'All');
$results=[];
$pages=[
 ['title'=>'Services','desc'=>'Browse hair, nails, facial and makeup treatments.','href'=>'services.php','tags'=>'services hair nails facial makeup'],
 ['title'=>'Makeup Studio','desc'=>'Bridal and occasion makeup with premium products.','href'=>'makeup.php','tags'=>'makeup bridal party beauty'],
 ['title'=>"Men's Salon",'desc'=>'Grooming and styling options for men.','href'=>'mens.php','tags'=>'men mens grooming haircut beard'],
 ['title'=>'Deals & Packages','desc'=>'Explore seasonal packages and salon offers.','href'=>'deals.php','tags'=>'deals offers packages discounts'],
 ['title'=>'Branches','desc'=>'Find Elegance Salon locations and opening hours.','href'=>'branches.php','tags'=>'branches location karachi'],
 ['title'=>'Appointments','desc'=>'Choose a service and request your appointment online.','href'=>'appointments.php','tags'=>'appointment booking book'],
 ['title'=>'Contact','desc'=>'Call, message or visit Elegance Salon.','href'=>'contact.php','tags'=>'contact phone email'],
 ['title'=>'Feedback','desc'=>'Share your experience with our salon team.','href'=>'feedback.php','tags'=>'feedback review rating'],
];
if($q!=='') foreach($pages as $p){$hay=strtolower($p['title'].' '.$p['desc'].' '.$p['tags']); if(str_contains($hay,strtolower($q))) $results[]=$p;}
$sql="SELECT id,name,category,description,duration,price FROM services WHERE status='Active'";
$params=[];$types='';
if($q!==''){ $sql.=" AND (name LIKE ? OR category LIKE ? OR description LIKE ?)"; $like='%'.$q.'%'; $params=[$like,$like,$like]; $types='sss'; }
if($category!=='All'){ $sql.=" AND category=?"; $params[]=$category; $types.='s'; }
$sql.=" ORDER BY name";
$stmt=$conn->prepare($sql); if($stmt){ if($params) $stmt->bind_param($types,...$params); $stmt->execute(); $res=$stmt->get_result(); while($row=$res->fetch_assoc()) $results[]=['service'=>true]+$row; $stmt->close(); }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Search | Elegance Salon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"><link href="css/style.css" rel="stylesheet"><link href="css/responsive.css" rel="stylesheet"></head><body>
<?php require __DIR__.'/includes/public_nav.php'; ?>
<header class="page-hero"><div class="container"><div class="crumbs"><a href="index.php">Home</a> / Search</div><h1>Search Elegance</h1><p>Find a service, experience, offer or salon information in seconds.</p></div></header>
<section><div class="container"><form class="filter-bar search-page-bar" method="get"><div class="input-group flex-grow-1"><span class="input-group-text bg-transparent border-0"><i class="bi bi-search"></i></span><input class="form-control border-0" name="q" value="<?=e($q)?>" placeholder="Search everything..."></div><select class="form-select" name="category"><option value="All">All Categories</option><option value="Hair" <?=$category==='Hair'?'selected':''?>>Hair</option><option value="Nails" <?=$category==='Nails'?'selected':''?>>Nails</option><option value="Facial/Skin" <?=$category==='Facial/Skin'?'selected':''?>>Facial / Skin</option><option value="Makeup" <?=$category==='Makeup'?'selected':''?>>Makeup</option></select><button class="btn btn-primary-custom px-4" type="submit">Search</button></form>
<?php if($q==='' && $category==='All'): ?><div class="search-empty-state"><i class="bi bi-search"></i><h2>What are you looking for?</h2><p>Search for hair, makeup, facials, nails, deals, branches and more.</p></div><?php elseif(!$results): ?><div class="search-empty-state"><i class="bi bi-stars"></i><h2>No matches found</h2><p>Try a different keyword or choose another category.</p></div><?php else: ?><div class="row g-4 mt-2">
<?php foreach($results as $r): if(!empty($r['service'])): ?><div class="col-md-6 col-lg-4"><article class="search-result-card"><div class="d-flex justify-content-between gap-3"><span class="eyebrow"><?=e($r['category'])?></span><span class="price">Rs. <?=number_format((float)$r['price'])?></span></div><h4><?=e($r['name'])?></h4><p><?=e($r['description']??'Premium salon service.')?></p><div class="small text-muted-salon mb-3"><i class="bi bi-clock me-1"></i><?=e($r['duration'])?> min</div><a class="btn btn-primary-custom btn-sm" href="services.php#book">Book Now</a></article></div><?php else: ?><div class="col-md-6 col-lg-4"><article class="search-result-card"><span class="eyebrow">Explore</span><h4><?=e($r['title'])?></h4><p><?=e($r['desc'])?></p><a class="btn btn-ghost btn-sm" href="<?=e($r['href'])?>">Open <i class="bi bi-arrow-right ms-1"></i></a></article></div><?php endif; endforeach; ?></div><?php endif; ?></div></section>
<?php require __DIR__ . '/includes/public_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="js/public.js"></script></body></html>
