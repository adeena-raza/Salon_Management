<?php
// Generic beginner-friendly CRUD screen used by the admin modules.
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../config/database.php';
require_role($allowed_roles ?? ['admin']);

$configs = [
'clients'=>[
'title'=>'Clients','table'=>'clients','fields'=>[
'name'=>['label'=>'Full Name','type'=>'text','required'=>1],
'email'=>['label'=>'Email','type'=>'email'], 'phone'=>['label'=>'Phone','type'=>'text'],
'address'=>['label'=>'Address','type'=>'textarea'],'date_of_birth'=>['label'=>'Date of Birth','type'=>'date'],
'preferred_stylist_id'=>['label'=>'Preferred Stylist','type'=>'staff'],'preferred_service_id'=>['label'=>'Preferred Service','type'=>'service'],
'notes'=>['label'=>'Notes','type'=>'textarea']]],
'services'=>[
'title'=>'Services','table'=>'services','fields'=>[
'name'=>['label'=>'Service Name','type'=>'text','required'=>1],'category'=>['label'=>'Category','type'=>'text'],
'description'=>['label'=>'Description','type'=>'textarea'],'duration'=>['label'=>'Duration (minutes)','type'=>'number'],
'price'=>['label'=>'Price (Rs.)','type'=>'number','step'=>'0.01'],'status'=>['label'=>'Status','type'=>'enum','options'=>['Active','Inactive']]]],
'staff'=>[
'title'=>'Staff','table'=>'staff','fields'=>[
'name'=>['label'=>'Name','type'=>'text','required'=>1],'email'=>['label'=>'Email','type'=>'email'],'phone'=>['label'=>'Phone','type'=>'text'],
'role'=>['label'=>'Job Role','type'=>'text'],'specialization'=>['label'=>'Specialization','type'=>'text'],
'commission_rate'=>['label'=>'Commission %','type'=>'number','step'=>'0.01'],'hire_date'=>['label'=>'Hire Date','type'=>'date'],
'status'=>['label'=>'Status','type'=>'enum','options'=>['Active','Inactive']],'bio'=>['label'=>'Bio','type'=>'textarea']]],
'suppliers'=>[
'title'=>'Suppliers','table'=>'suppliers','fields'=>[
'name'=>['label'=>'Contact Name','type'=>'text','required'=>1],'company'=>['label'=>'Company','type'=>'text'],
'email'=>['label'=>'Email','type'=>'email'],'phone'=>['label'=>'Phone','type'=>'text'],'address'=>['label'=>'Address','type'=>'textarea'],
'status'=>['label'=>'Status','type'=>'enum','options'=>['Active','Inactive']]]],
'inventory'=>[
'title'=>'Inventory','table'=>'inventory','fields'=>[
'product_name'=>['label'=>'Product Name','type'=>'text','required'=>1],'category'=>['label'=>'Category','type'=>'text'],
'supplier_id'=>['label'=>'Supplier','type'=>'supplier'],'quantity'=>['label'=>'Quantity','type'=>'number'],
'unit'=>['label'=>'Unit','type'=>'text'],'cost_price'=>['label'=>'Cost Price','type'=>'number','step'=>'0.01'],
'reorder_level'=>['label'=>'Reorder Level','type'=>'number'],'status'=>['label'=>'Status','type'=>'enum','options'=>['In Stock','Low Stock','Out of Stock']]]],
'tasks'=>[
'title'=>'Staff Tasks','table'=>'staff_tasks','fields'=>[
'staff_id'=>['label'=>'Staff','type'=>'staff','required'=>1],'title'=>['label'=>'Task','type'=>'text','required'=>1],
'description'=>['label'=>'Description','type'=>'textarea'],'task_date'=>['label'=>'Task Date','type'=>'date'],
'status'=>['label'=>'Status','type'=>'enum','options'=>['Pending','In Progress','Completed']],
'priority'=>['label'=>'Priority','type'=>'enum','options'=>['Low','Normal','High']]]],
'shifts'=>[
'title'=>'Staff Shifts','table'=>'staff_shifts','fields'=>[
'staff_id'=>['label'=>'Staff','type'=>'staff','required'=>1],'shift_date'=>['label'=>'Date','type'=>'date','required'=>1],
'start_time'=>['label'=>'Start Time','type'=>'time','required'=>1],'end_time'=>['label'=>'End Time','type'=>'time','required'=>1],
'status'=>['label'=>'Status','type'=>'enum','options'=>['Scheduled','Completed','Cancelled']]]],
'users'=>[
'title'=>'User Accounts','table'=>'users','fields'=>[
'name'=>['label'=>'Name','type'=>'text','required'=>1],'email'=>['label'=>'Email','type'=>'email','required'=>1],
'password'=>['label'=>'Password','type'=>'password'],'role'=>['label'=>'Role','type'=>'enum','options'=>['admin','receptionist','stylist']],
'phone'=>['label'=>'Phone','type'=>'text'],'status'=>['label'=>'Status','type'=>'enum','options'=>['Active','Inactive']]]],
'feedback'=>[
'title'=>'Feedback','table'=>'feedback','fields'=>[
'client_name'=>['label'=>'Client','type'=>'text'],'email'=>['label'=>'Email','type'=>'email'],'rating'=>['label'=>'Rating','type'=>'number'],
'subject'=>['label'=>'Subject','type'=>'text'],'message'=>['label'=>'Message','type'=>'textarea'],
'status'=>['label'=>'Status','type'=>'enum','options'=>['New','Reviewed']]]],
'notifications'=>[
'title'=>'Notifications','table'=>'notifications','fields'=>[
'title'=>['label'=>'Title','type'=>'text','required'=>1],'message'=>['label'=>'Message','type'=>'textarea','required'=>1],
'type'=>['label'=>'Type','type'=>'text'],'is_read'=>['label'=>'Read?','type'=>'enum','options'=>['0','1']]]],
'purchase-orders'=>[
'title'=>'Purchase Orders','table'=>'purchase_orders','fields'=>[
'supplier_id'=>['label'=>'Supplier','type'=>'supplier','required'=>1],'order_date'=>['label'=>'Order Date','type'=>'date','required'=>1],
'expected_date'=>['label'=>'Expected Date','type'=>'date'],'status'=>['label'=>'Status','type'=>'enum','options'=>['Draft','Ordered','Received','Cancelled']],
'total_amount'=>['label'=>'Total Amount','type'=>'number','step'=>'0.01'],'notes'=>['label'=>'Notes','type'=>'textarea']]],
'content'=>[
'title'=>'Website Content','table'=>'contact_messages','fields'=>[
'name'=>['label'=>'Name','type'=>'text'],'email'=>['label'=>'Email','type'=>'email'],'phone'=>['label'=>'Phone','type'=>'text'],
'subject'=>['label'=>'Subject','type'=>'text'],'message'=>['label'=>'Message','type'=>'textarea'],
'status'=>['label'=>'Status','type'=>'enum','options'=>['New','Read','Resolved']]]]
];
if (!isset($module) || !isset($configs[$module])) { http_response_code(404); exit('Module not found'); }
$cfg=$configs[$module]; $table=$cfg['table']; $fields=$cfg['fields'];
$id=(int)($_GET['id']??0);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!verify_csrf($_POST['csrf_token']??'')) { set_flash('danger','Security check failed. Please try again.'); header("Location: ".$_SERVER['PHP_SELF']); exit; }
    $action=$_POST['action']??'save';
    if ($action==='delete' && $id) {
        $st=$conn->prepare("DELETE FROM `$table` WHERE id=?"); $st->bind_param('i',$id); $st->execute(); $st->close();
        set_flash('success','Record deleted.'); header("Location: ".$_SERVER['PHP_SELF']); exit;
    }
    $data=[]; foreach($fields as $name=>$meta) {
        if ($name==='password' && trim($_POST[$name]??'')==='') continue;
        $value=trim($_POST[$name]??''); $data[$name]=$value;
    }
    if ($module==='inventory') {
        $q=(int)($data['quantity']??0); $r=(int)($data['reorder_level']??0);
        $data['status']=$q<=0?'Out of Stock':($q<=$r?'Low Stock':'In Stock');
    }
    if ($module==='users' && isset($data['password'])) $data['password']=password_hash($data['password'],PASSWORD_DEFAULT);
    if (!$data) { set_flash('danger','Please provide data.'); header("Location: ".$_SERVER['PHP_SELF']); exit; }
    $names=array_keys($data); $vals=array_values($data);
    if ($id) {
        $sets=implode(',',array_map(fn($n)=>"`$n`=?",$names));
        $sqlq="UPDATE `$table` SET $sets WHERE id=?"; $st=$conn->prepare($sqlq);
        $types=str_repeat('s',count($vals)).'i'; $vals[]=$id; $st->bind_param($types,...$vals);
    } else {
        $cols=implode(',',array_map(fn($n)=>"`$n`",$names)); $qs=implode(',',array_fill(0,count($names),'?'));
        $st=$conn->prepare("INSERT INTO `$table` ($cols) VALUES ($qs)");
        $types=str_repeat('s',count($vals)); $st->bind_param($types,...$vals);
    }
    if (!$st->execute()) set_flash('danger','Database error: '.$st->error); else set_flash('success',$id?'Record updated successfully.':'Record added successfully.');
    $st->close(); header("Location: ".$_SERVER['PHP_SELF']); exit;
}
$edit=null;
if ($id) { $st=$conn->prepare("SELECT * FROM `$table` WHERE id=?");$st->bind_param('i',$id);$st->execute();$edit=$st->get_result()->fetch_assoc();$st->close(); }
$search=trim($_GET['q']??''); $where=''; $params=[];
if($search){$like="%$search%";$searchCols=array_keys($fields);$where='WHERE '.implode(' OR ',array_map(fn($n)=>"`$n` LIKE ?",$searchCols));$params=array_fill(0,count($searchCols),$like);}
$query="SELECT * FROM `$table` $where ORDER BY id DESC LIMIT 100";
$st=$conn->prepare($query);
if($params){$types=str_repeat('s',count($params));$st->bind_param($types,...$params);}
$st->execute();$rows=$st->get_result()->fetch_all(MYSQLI_ASSOC);$st->close();
function options_for($conn,$type) {
    $map=['staff'=>['staff','name'],'service'=>['services','name'],'supplier'=>['suppliers','company']];
    if(!isset($map[$type])) return [];
    [$t,$label]=$map[$type]; $r=$conn->query("SELECT id,`$label` label FROM `$t` WHERE status='Active' ORDER BY `$label`");
    return $r?$r->fetch_all(MYSQLI_ASSOC):[];
}
$page_title=$cfg['title']; require __DIR__.'/../includes/layout_start.php';
?>
<div class="panel mb-4"><div class="panel-head"><h5><i class="bi bi-database me-2"></i><?=e($cfg['title'])?></h5>
<?php if($edit):?><a class="btn btn-sm btn-ghost" href="<?=e($_SERVER['PHP_SELF'])?>">Cancel edit</a><?php endif;?></div>
<form method="post" class="p-3"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<?php if($edit):?><input type="hidden" name="action" value="save"><?php endif;?>
<div class="row g-3"><?php foreach($fields as $name=>$meta): $value=$edit[$name]??'';?>
<div class="col-md-6"><label class="form-label"><?=e($meta['label'])?></label>
<?php if($meta['type']==='textarea'):?><textarea name="<?=e($name)?>" class="form-control" rows="2" <?=!empty($meta['required'])?'required':''?>><?=e($value)?></textarea>
<?php elseif(in_array($meta['type'],['enum'])):?><select name="<?=e($name)?>" class="form-select" <?=!empty($meta['required'])?'required':''?>><option value="">Select</option><?php foreach($meta['options'] as $o):?><option value="<?=e($o)?>" <?=((string)$value===(string)$o?'selected':'')?>><?=e($o)?></option><?php endforeach;?></select>
<?php elseif(in_array($meta['type'],['staff','service','supplier'])):?><select name="<?=e($name)?>" class="form-select"><option value="">Select</option><?php foreach(options_for($conn,$meta['type']) as $o):?><option value="<?=$o['id']?>" <?=((string)$value===(string)$o['id']?'selected':'')?>><?=e($o['label'])?></option><?php endforeach;?></select>
<?php else:?><input type="<?=e($meta['type'])?>" name="<?=e($name)?>" class="form-control" value="<?=e($value)?>" <?=isset($meta['step'])?'step="'.e($meta['step']).'"':''?> <?=!empty($meta['required'])?'required':''?>><?php endif;?>
</div><?php endforeach;?></div><button class="btn btn-primary-custom mt-3"><i class="bi bi-save me-1"></i><?= $edit?'Update':'Save'?></button></form></div>
<div class="panel"><div class="panel-head"><h5>Records</h5><form class="d-flex gap-2"><input name="q" class="form-control form-control-sm" placeholder="Search..." value="<?=e($search)?>"><button class="btn btn-sm btn-ghost">Search</button></form></div>
<div class="table-responsive"><table class="table table-salon align-middle"><thead><tr><th>ID</th><?php foreach($fields as $name=>$meta):?><th><?=e($meta['label'])?></th><?php endforeach;?><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $row):?><tr><td><?=$row['id']?></td><?php foreach($fields as $name=>$meta):?><td><?php $v=$row[$name]??''; if($name==='password') $v='••••••••'; if(is_string($v)&&strlen($v)>80)$v=substr($v,0,80).'…'; echo e($v);?></td><?php endforeach;?><td class="text-nowrap"><a class="btn btn-sm btn-ghost" href="?id=<?=$row['id']?>"><i class="bi bi-pencil"></i></a><form method="post" class="d-inline" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$row['id']?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="<?=count($fields)+2?>" class="text-center py-4 text-muted">No records found.</td></tr><?php endif;?></tbody></table></div></div>
<?php require __DIR__.'/../includes/layout_end.php'; ?>
