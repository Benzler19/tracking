<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";


$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);



$query = "SELECT password FROM ".DB_PREFIX."users WHERE line_id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $lineid);
$stmt->execute();
$exist_user = $stmt->rowCount();

// ซ้ำ
if($exist_user==1){
}else{
  
}


$msg = "";
if (!$s) {
  $msg->message = "error";
  $msg->error = $conn->errorInfo();
  echo json_encode($msg);
}else{
  $msg->message = "added";
  $msg->error = "";
}

echo json_encode($msg);


