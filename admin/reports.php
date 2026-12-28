<?php
require_once __DIR__.'/../includes/auth.php';require_once __DIR__.'/../config/database.php';require_role(['admin']);
$page_title='Reports';
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
function one($conn,$sql,$types='',$vals=[]){$s=$conn->prepare($sql);if($types)$s->bind_param($types,...$vals);$s->execute();$v=$s->get_result()->fetch_row()[0]??0;$s->close();return $v;}
$appointments=one($conn,"SELECT COUNT(*) FROM appointments WHERE appointment_date BETWEEN ? AND ?",'ss',[$from,$to]);
$completed=one($conn,"SELECT COUNT(*) FROM appointments WHERE appointment_date BETWEEN ? AND ? AND status='completed'",'ss',[$from,$to]);
$cancelled=one($conn,"SELECT COUNT(*) FROM appointments WHERE appointment_date BETWEEN ? AND ? AND status='cancelled'",'ss',[$from,$to]);
$sales=one($conn,"SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_date BETWEEN ? AND ? AND status='Paid'",'ss',[$from,$to]);
$popular=$conn->prepare("SELECT s.name,COUNT(*) total FROM appointments a JOIN services s ON s.id=a.service_id WHERE a.appointment_date BETWEEN ? AND ? GROUP BY s.id ORDER BY total DESC LIMIT 10");$popular->bind_param('ss',$from,$to);$popular->execute();$popular=$popular->get_result()->fetch_all(MYSQLI_ASSOC);
$staff=$conn->prepare("SELECT st.name,COUNT(a.id) appointments FROM staff st LEFT JOIN appointments a ON a.staff_id=st.id AND a.appointment_date BETWEEN ? AND ? GROUP BY st.id ORDER BY appointments DESC");$staff->bind_param('ss',$from,$to);$staff->execute();$staff=$staff->get_result()->fetch_all(MYSQLI_ASSOC);
require __DIR__.'/../includes/layout_start.php';?>
<form class="panel p-3 mb-4 d-flex gap-3 align-items-end"><div><label class="form-label">From</label><input type="date" name="from" value="<?=e($from)?>" class="form-control"></div><div><label class="form-label">To</label><input type="date" name="to" value="<?=e($to)?>" class="form-control"></div><button class="btn btn-primary-custom">Filter</button></form>
<div class="row g-3 mb-4"><?php foreach([['Appointments',$appointments],['Completed',$completed],['Cancelled',$cancelled],['Recorded Sales','Rs. '.number_format($sales,0)]] as $x):?><div class="col-sm-6 col-xl-3"><div class="stat-card"><div><div class="stat-label"><?=e($x[0])?></div><div class="stat-value"><?=e($x[1])?></div></div></div></div><?php endforeach;?></div>
<div class="row g-4"><div class="col-lg-6"><div class="panel"><div class="panel-head"><h5>Popular Services</h5></div><table class="table table-salon"><tr><th>Service</th><th>Bookings</th></tr><?php foreach($popular as $x):?><tr><td><?=e($x['name'])?></td><td><?=$x['total']?></td></tr><?php endforeach;?></table></div></div><div class="col-lg-6"><div class="panel"><div class="panel-head"><h5>Staff Appointments</h5></div><table class="table table-salon"><tr><th>Staff</th><th>Appointments</th></tr><?php foreach($staff as $x):?><tr><td><?=e($x['name'])?></td><td><?=$x['appointments']?></td></tr><?php endforeach;?></table></div></div></div>
<?php require __DIR__.'/../includes/layout_end.php';?>
