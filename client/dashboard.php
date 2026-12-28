<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../config/database.php';
require_role(['client']);
$user=session_user();
$page_title='My Dashboard';

$client=null;
$stmt=$conn->prepare("SELECT * FROM clients WHERE email=? LIMIT 1");
$stmt->bind_param('s',$user['email']); $stmt->execute(); $client=$stmt->get_result()->fetch_assoc(); $stmt->close();
$appointments=[];
if($client){
  $stmt=$conn->prepare("SELECT a.*, s.name service, st.name stylist FROM appointments a JOIN services s ON s.id=a.service_id JOIN staff st ON st.id=a.staff_id WHERE a.client_id=? ORDER BY a.appointment_date DESC,a.start_time DESC");
  $stmt->bind_param('i',$client['id']); $stmt->execute(); $appointments=$stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
}
$upcoming=array_values(array_filter($appointments, fn($a)=>$a['appointment_date']>=date('Y-m-d') && $a['status']!=='cancelled'));
require __DIR__.'/../includes/layout_start.php';
?>
<div class="dashboard-hero mb-4">
  <div><span class="eyebrow">ELEGANCE SALON</span><h2>Welcome back, <?=e($user['name'])?>.</h2><p>Your personal beauty schedule, appointments and salon details — all in one place.</p></div>
  <div class="hero-icon"><i class="bi bi-stars"></i></div>
</div>
<div class="row g-3 mb-4">
 <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-ico ico-blush"><i class="bi bi-calendar-check"></i></div><div><div class="stat-label">Upcoming</div><div class="stat-value"><?=count($upcoming)?></div></div></div></div>
 <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-ico ico-gold"><i class="bi bi-calendar2-heart"></i></div><div><div class="stat-label">Total Visits</div><div class="stat-value"><?=count($appointments)?></div></div></div></div>
 <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-ico ico-green"><i class="bi bi-person-heart"></i></div><div><div class="stat-label">Preferred Stylist</div><div class="stat-value" style="font-size:1.05rem"><?=e($client['preferred_stylist_id'] ? 'On file' : 'Not set')?></div></div></div></div>
 <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-ico ico-blue"><i class="bi bi-shield-check"></i></div><div><div class="stat-label">Account</div><div class="stat-value" style="font-size:1.05rem">Active</div></div></div></div>
</div>
<div class="panel" id="appointments"><div class="panel-head"><h5>My Appointments</h5><span class="soft-badge"><i class="bi bi-lock me-1"></i>Private</span></div>
<div class="table-responsive"><table class="table table-salon"><thead><tr><th>Date</th><th>Time</th><th>Service</th><th>Stylist</th><th>Status</th></tr></thead><tbody>
<?php if(!$appointments):?><tr><td colspan="5" class="text-center py-4 text-muted">No appointments found yet.</td></tr><?php else: foreach($appointments as $a):?><tr><td><?=e(date('M d, Y',strtotime($a['appointment_date'])))?></td><td><?=e(date('h:i A',strtotime($a['start_time'])))?></td><td><?=e($a['service'])?></td><td><?=e($a['stylist'])?></td><td><span class="badge-status st-<?=e($a['status'])?>"><?=e(ucfirst($a['status']))?></span></td></tr><?php endforeach; endif;?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/layout_end.php'; ?>