<?php
$allowed_roles=['admin']; require_once __DIR__.'/../includes/auth.php'; require_once __DIR__.'/../config/database.php'; require_role($allowed_roles);
$user=session_user(); $page_title='Dashboard';
function scalar($conn,$sql){$r=$conn->query($sql);$x=$r?$r->fetch_row():[0];return $x[0]??0;}
$total_clients=scalar($conn,"SELECT COUNT(*) FROM clients");
$today_appts=scalar($conn,"SELECT COUNT(*) FROM appointments WHERE appointment_date=CURDATE() AND status<>'cancelled'");
$month_sales=scalar($conn,"SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='Paid' AND payment_date>=DATE_FORMAT(CURDATE(),'%Y-%m-01')");
$low_stock=scalar($conn,"SELECT COUNT(*) FROM inventory WHERE quantity<=reorder_level");
$pending=scalar($conn,"SELECT COUNT(*) FROM payments WHERE status='Pending'");
$ap=$conn->query("SELECT a.*,c.name client,s.name service,st.name stylist FROM appointments a JOIN clients c ON c.id=a.client_id JOIN services s ON s.id=a.service_id JOIN staff st ON st.id=a.staff_id WHERE a.appointment_date=CURDATE() ORDER BY a.start_time LIMIT 12");
require __DIR__.'/../includes/layout_start.php'; ?>
<div class="dashboard-hero mb-4"><div><span class="eyebrow">ELEGANCE SALON · ADMINISTRATION</span><h2>Good day, <?=e($user['name'])?>.</h2><p>Here is your salon at a glance — appointments, sales, inventory and daily operations in one refined workspace.</p></div><div class="hero-icon"><i class="bi bi-stars"></i></div></div>
<div class="row g-3 mb-4">
<?php foreach([['Total Clients',$total_clients,'bi-people','ico-blush'],["Today's Appointments",$today_appts,'bi-calendar-check','ico-gold'],['Monthly Sales','Rs. '.number_format($month_sales,0),'bi-cash-stack','ico-green'],['Low Stock Items',$low_stock,'bi-box-seam','ico-red']] as $c):?>
<div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-ico <?=$c[3]?>"><i class="bi <?=$c[2]?>"></i></div><div><div class="stat-label"><?=e($c[0])?></div><div class="stat-value"><?=e($c[1])?></div></div></div></div><?php endforeach;?>
</div>
<div class="row g-4"><div class="col-xl-8"><div class="panel"><div class="panel-head"><h5>Today's Appointments</h5><a href="appointments.php" class="btn btn-sm btn-ghost">View All</a></div>
<div class="table-responsive"><table class="table table-salon"><thead><tr><th>Time</th><th>Client</th><th>Service</th><th>Stylist</th><th>Status</th></tr></thead><tbody>
<?php while($r=$ap->fetch_assoc()):?><tr><td><?=e(date('h:i A',strtotime($r['start_time'])))?></td><td><?=e($r['client'])?></td><td><?=e($r['service'])?></td><td><?=e($r['stylist'])?></td><td><span class="badge bg-light text-dark"><?=e(ucfirst($r['status']))?></span></td></tr><?php endwhile;?>
</tbody></table></div></div></div>
<div class="col-xl-4"><div class="panel"><div class="panel-head"><h5>System Alerts</h5></div><div class="p-3">
<p><i class="bi bi-box-seam me-2"></i><?=$low_stock?> low-stock item(s)</p><p><i class="bi bi-credit-card me-2"></i><?=$pending?> pending payment(s)</p><p><i class="bi bi-people me-2"></i><?=$total_clients?> registered client(s)</p>
<a href="reports.php" class="btn btn-primary-custom w-100">Open Reports</a></div></div></div></div>
<?php require __DIR__.'/../includes/layout_end.php'; ?>
