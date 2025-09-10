<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";
require_once ABSPATH."/PasswordHash.php";
require_once ABSPATH."/resize-class.php";

$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$project_status = filter_input(INPUT_POST, 'project_status', FILTER_SANITIZE_STRING);
$statusdate = filter_input(INPUT_POST, 'statusdate', FILTER_SANITIZE_STRING);
$statusdate = date_saveto_db($statusdate);

$project_remark = filter_input(INPUT_POST, 'project_remark', FILTER_SANITIZE_STRING);

$status_numb = addStatusNumber($projectid);
//$status_numb = filter_input(INPUT_POST, 'status_numb', FILTER_SANITIZE_STRING);


$flag = '1';
$now = date("Y-m-d H:i:s");





    $query = "INSERT INTO ".DB_PREFIX."project_status (project_id, status_id,status_date,flag,add_date,add_users,status_numb,status_remark) VALUES (?, ?,?,?,?,?,?,?)"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $projectid, PDO::PARAM_STR);
	$stmt->bindParam(2, $project_status, PDO::PARAM_STR);
	$stmt->bindParam(3, $statusdate, PDO::PARAM_STR);
	$stmt->bindParam(4, $flag, PDO::PARAM_STR);
	$stmt->bindParam(5, $now, PDO::PARAM_STR);
	$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(7, $status_numb, PDO::PARAM_STR);
	$stmt->bindParam(8, $project_remark, PDO::PARAM_STR);
	$stmt->execute();


	$query = "UPDATE  ".DB_PREFIX."project SET project_status = ? WHERE project_id = ? "; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $project_status, PDO::PARAM_STR);
	$stmt->bindParam(2, $projectid, PDO::PARAM_STR);
	$stmt->execute();



$act_enc = base64_encode('edit');
$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);
		  
?>


