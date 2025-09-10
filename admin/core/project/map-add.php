<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";
require_once ABSPATH."/PasswordHash.php";
require_once ABSPATH."/resize-class.php";
require_once ABSPATH."/BarcodeQR.php";

$act = filter_input(INPUT_POST, 'act_map', FILTER_SANITIZE_STRING);
$oid = filter_input(INPUT_POST, 'oid', FILTER_SANITIZE_STRING);
$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$latitude = filter_input(INPUT_POST, 'lat', FILTER_SANITIZE_STRING);
$longitude = filter_input(INPUT_POST, 'lng', FILTER_SANITIZE_STRING);
$remark = filter_input(INPUT_POST, 'remark', FILTER_SANITIZE_STRING);
// $projectdate = filter_input(INPUT_POST, 'projectdate', FILTER_SANITIZE_STRING);
// $projectdate = date_saveto_db($projectdate);


$flag = '1';
$now = date("Y-m-d H:i:s");
$org_main = $logged_org_id;
//$project_code = "";
//$project_byear = "2021";



if($act == 'add'){


$query = "INSERT INTO ".DB_PREFIX."project_map (project_id, latitude, longitude, flag, add_date, add_users, remark) VALUES (?, ?, ?, ?, ?, ?, ?)"; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $projectid, PDO::PARAM_STR);
$stmt->bindParam(2, $latitude, PDO::PARAM_STR);
$stmt->bindParam(3, $longitude, PDO::PARAM_STR);
$stmt->bindParam(4, $flag, PDO::PARAM_STR);
$stmt->bindParam(5, $now, PDO::PARAM_STR);
$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
$stmt->bindParam(7, $remark, PDO::PARAM_STR);
$stmt->execute();

$project_oid = $conn->lastInsertId(); // last inserted ID
$project_oid_enc = base64_encode($projectid);

// บันทึก Log
$pact = "เพิ่มพิกัดโครงการ";
project_log($projectid,$pact,$logged_user_id);


$act_enc = base64_encode('edit');
$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);
		  

			
	
	
}else if($act == 'edit'){



	$query = "UPDATE ".DB_PREFIX."project_map SET latitude = ?, longitude = ?, edit_date = ?,edit_users = ?,remark = ? WHERE oid = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $latitude, PDO::PARAM_STR);
	$stmt->bindParam(2, $longitude, PDO::PARAM_STR);
	$stmt->bindParam(3, $now, PDO::PARAM_STR);
	$stmt->bindParam(4, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(5, $remark, PDO::PARAM_STR);
	$stmt->bindParam(6, $oid, PDO::PARAM_STR);
	$stmt->execute();


	$project_oid_enc = base64_encode($projectid);
	// บันทึก Log
	$pact = "แก้ไขพิกัดโครงการ";
	project_log($projectid,$pact,$logged_user_id);





	$act_enc = base64_encode('edit');
	$msg = "success";
	echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


