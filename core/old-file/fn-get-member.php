<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";


$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);

// เช็คซ้ำ
//$query = "SELECT line_id FROM api_geolocation_users WHERE line_id = ? LIMIT 1";
$query = "SELECT * FROM member WHERE line_id = ?  AND flag = '1' LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $lineid);
$stmt->execute();
$exist_user = $stmt->rowCount();
// ซ้ำ
if($exist_user==1){
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  $cid = $row['cid'];
  $fname = $row['fname'];
  $lname = $row['lname'];
  $telephone = $row['telephone'];
  $sex = $row['sex'];
  $birthyear = $row['birth_year'];
  $memberstatus = $row['member_status'];
  $village = $row['village'];
  $changwat = $row['changwat'];
  $ampur = $row['ampur'];
  $tambon = $row['tambon'];

  $msg->message = "registered";
  $msg->error = "ลงทะเบียนเรียบร้อยแล้ว";
  $msg = "dup";
  echo json_encode(['code'=>200, 'msg'=>$msg, 'cid'=>$cid, 'fname'=>$fname, 'lname'=>$lname, 'telephone'=>$telephone, 'sex'=>$sex, 'birthyear'=>$birthyear, 'memberstatus'=>$memberstatus, 'village'=>$village, 'changwat'=>$changwat, 'ampur'=>$ampur, 'tambon'=>$tambon]);
}else{


  $msg = "unregister";
  echo json_encode(['code'=>404, 'msg'=>$msg]);


}