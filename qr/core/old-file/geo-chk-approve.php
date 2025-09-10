<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";

$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);


// เช็คซ้ำ
$query = "SELECT line_id,is_approve FROM ".DB_PREFIX."users WHERE line_id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $lineid);
$stmt->execute();
$exist_user = $stmt->rowCount();

$row = $stmt->fetch(PDO::FETCH_ASSOC);
$is_approve = $row['is_approve'];

// ยังไม่ approve
if($exist_user == 0){
  $msg->message = "nouser";
  $msg->error = "ยังไม่ลงทะเบียนใช้งานระบบ";
}else if($is_approve == 1){
  $msg->message = "waitapprove";
  $msg->error = "รอการอนุมัติใช้งาน จากผู้ดูแลระบบ";
}elseif($is_approve == 0){
  $msg->message = "notapprove";
  $msg->error = "ไม่ได้รับอนุมัติ กรุณาติดต่อผู้ดูแลระบบ";
}else{
  $msg->message = "approved";
  $msg->error = "อนุมัติให้ใช้งานได้";

}

echo json_encode($msg);


