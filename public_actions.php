<?php
require_once __DIR__.'/includes/auth.php'; require_once __DIR__.'/config/database.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;}
$action=$_POST['action']??'';
function back($page,$msg,$type='success'){set_flash($type,$msg);header("Location: $page");exit;}
if($action==='feedback'){
 $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$rating=(int)($_POST['rating']??0);$subject=trim($_POST['subject']??'');$message=trim($_POST['message']??'');
 if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||$rating<1||$rating>5||!$subject||!$message) back('feedback.php','Please complete all feedback fields.','danger');
 $s=$conn->prepare("INSERT INTO feedback(client_name,email,rating,subject,message,status) VALUES(?,?,?,?,?,'New')");
 if(!$s) back('feedback.php','We could not submit your feedback right now. Please check that the feedback table exists.','danger');
 $s->bind_param('ssiss',$name,$email,$rating,$subject,$message);
 if(!$s->execute()) { $s->close(); back('feedback.php','We could not submit your feedback. Please try again.','danger'); }
 $s->close(); back('feedback.php','Thank you! Your feedback has been submitted successfully.');
}
if($action==='contact'){
 $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$subject=trim($_POST['subject']??'General Inquiry');$message=trim($_POST['message']??'');
 if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$message) back('contact.php','Please complete the required fields.','danger');
 $s=$conn->prepare("INSERT INTO contact_messages(name,email,phone,subject,message,status) VALUES(?,?,?,?,?,'New')");
 if(!$s) back('contact.php','We could not send your message right now. Please try again.','danger');
 $s->bind_param('sssss',$name,$email,$phone,$subject,$message);
 if(!$s->execute()) { $s->close(); back('contact.php','We could not send your message. Please try again.','danger'); }
 $s->close(); back('contact.php','Message sent! Our Elegance Salon team will get back to you.');
}
if($action==='booking'){
 $name=trim($_POST['name']??'');$phone=trim($_POST['phone']??'');$date=$_POST['date']??'';$time=$_POST['time_slot']??'';$serviceName=trim($_POST['service']??'');$notes=trim($_POST['notes']??'');
 if(!$name||!$phone||!$date||!$time||!$serviceName) back('services.php#book','Please complete the booking fields.','danger');
 $dateObj=DateTime::createFromFormat('Y-m-d',$date); if(!$dateObj||$date<date('Y-m-d')) back('services.php#book','Please choose a valid future date.','danger');
 $t=date('H:i:s',strtotime($time)); if(strtotime($date.' '.$t)<time()) back('services.php#book','Please choose a future time.','danger');
 $s=$conn->prepare("SELECT id,duration FROM services WHERE name=? AND status='Active' LIMIT 1");$s->bind_param('s',$serviceName);$s->execute();$svc=$s->get_result()->fetch_assoc();$s->close();
 if(!$svc) back('services.php#book','That service is currently unavailable.','danger');
 $s=$conn->prepare("SELECT id FROM clients WHERE phone=? LIMIT 1");$s->bind_param('s',$phone);$s->execute();$client=$s->get_result()->fetch_assoc();$s->close();
 if($client)$clientId=(int)$client['id'];else{$email=null;$s=$conn->prepare("INSERT INTO clients(name,phone,notes) VALUES(?,?,?)");$s->bind_param('sss',$name,$phone,$notes);$s->execute();$clientId=$s->insert_id;$s->close();}
 $end=date('H:i:s',strtotime($t)+((int)$svc['duration'])*60);
 $s=$conn->prepare("SELECT st.id FROM staff st JOIN staff_services ss ON ss.staff_id=st.id WHERE ss.service_id=? AND st.status='Active' ORDER BY st.id LIMIT 1");$s->bind_param('i',$svc['id']);$s->execute();$staff=$s->get_result()->fetch_assoc();$s->close();
 if(!$staff){$x=$conn->query("SELECT id FROM staff WHERE status='Active' ORDER BY id LIMIT 1");$staff=$x?$x->fetch_assoc():null;}
 if(!$staff) back('services.php#book','No stylist is currently available for this service.','danger');
 $sid=(int)$staff['id'];$s=$conn->prepare("SELECT COUNT(*) c FROM appointments WHERE staff_id=? AND appointment_date=? AND status<>'cancelled' AND start_time<? AND end_time>?");$s->bind_param('isss',$sid,$date,$end,$t);$s->execute();$busy=(int)$s->get_result()->fetch_assoc()['c'];$s->close();
 if($busy) back('services.php#book','That time is already booked. Please choose another time.','danger');
 $s=$conn->prepare("INSERT INTO appointments(client_id,service_id,staff_id,appointment_date,start_time,end_time,status,notes) VALUES(?,?,?,?,?,?, 'confirmed',?)");
 if(!$s) back('services.php#book','We could not create the appointment. Please try again.','danger');
 $s->bind_param('iiissss',$clientId,$svc['id'],$sid,$date,$t,$end,$notes);
 if(!$s->execute()) { $s->close(); back('services.php#book','We could not create the appointment. Please try again.','danger'); }
 $s->close();
 back('services.php#book','Your booking is confirmed! We have reserved your requested time.');
}
back('index.php','Invalid request.','danger');
