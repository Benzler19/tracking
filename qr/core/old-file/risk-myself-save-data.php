<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";
include_once "../core/functions.php";

$cid = filter_input(INPUT_POST, 'cid', FILTER_SANITIZE_STRING);
$checkdate= filter_input(INPUT_POST, 'checkdate', FILTER_SANITIZE_STRING);


$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);
$check1 = filter_input(INPUT_POST, 'check1', FILTER_SANITIZE_STRING);
$check2 = filter_input(INPUT_POST, 'check2', FILTER_SANITIZE_STRING);
$check3 = filter_input(INPUT_POST, 'check3', FILTER_SANITIZE_STRING);
$check4 = filter_input(INPUT_POST, 'check4', FILTER_SANITIZE_STRING);
$check5 = filter_input(INPUT_POST, 'check5', FILTER_SANITIZE_STRING);
$breast1 = filter_input(INPUT_POST, 'breast1', FILTER_SANITIZE_STRING);
$breast2 = filter_input(INPUT_POST, 'breast2', FILTER_SANITIZE_STRING);
$breast3 = filter_input(INPUT_POST, 'breast3', FILTER_SANITIZE_STRING);
$breast4 = filter_input(INPUT_POST, 'breast4', FILTER_SANITIZE_STRING);
$breast5 = filter_input(INPUT_POST, 'breast5', FILTER_SANITIZE_STRING);

$flag = '1';
$now = date("Y-m-d H:i:s");

// ถ้าผิดปกติ 1 อย่าง
if(($check1 == '1') OR ($check2 == '1') OR ($check3 == '1') OR ($check4 == '1') OR ($check5 == '1')){

  $risk = "risk";

}
// เช็คซ้ำ
//$query = "SELECT line_id FROM api_geolocation_users WHERE line_id = ? LIMIT 1";
/*$query = "SELECT line_id FROM breast_risk WHERE cid = ? AND checkdate = ? AND flag = '1' LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $cid);
$stmt->bindParam(2, $checkdate);
$stmt->execute();
$exist_user = $stmt->rowCount(); */
// ซ้ำ
/*if($exist_user==1){
  $msg->message = "dup";
  $msg->error = "ลงทะเบียนซ้ำ";
  $msg = "dup";
  echo json_encode(['code'=>405, 'msg'=>$msg]);
}else{*/

$sql = "INSERT INTO breast_risk (risk_id,cid,line_id,checkdate, risk1,breast1,risk2,breast2,risk3,breast3,risk4,breast4,risk5,breast5,flag,add_date) VALUES (NULL,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt= $conn->prepare($sql);
$res = $stmt->execute([$cid, $lineid,$checkdate, $check1, $breast1, $check2, $breast2, $check3, $breast3, $check4, $breast4, $check5, $breast5,$flag,$now]);

//$stmt_lastid = $conn->prepare ("SELECT MAX(risk_id) AS lastid FROM breast_risk ");
//$stmt_lastid->execute();
//$row_province = $stmt_lastid->fetch(PDO::FETCH_ASSOC);
//$lastid = $row_province["risk_id"];

      if (!$res) {
        $msg = "error";
        echo json_encode(['code'=>404, 'msg'=>$sql]);
      }else{ 
        $msg = "success";
        echo json_encode(['code'=>200, 'msg'=>$risk]);
      }

//}