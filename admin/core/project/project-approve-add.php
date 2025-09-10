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
$approve_status = filter_input(INPUT_POST, 'approve_status', FILTER_SANITIZE_STRING);
$approvedate = filter_input(INPUT_POST, 'approvedate', FILTER_SANITIZE_STRING);
$approvedate = date_saveto_db($approvedate);

$approve_remark = filter_input(INPUT_POST, 'approve_remark', FILTER_SANITIZE_STRING);

$approve_numb = addApproveNumber($projectid);
//$status_numb = filter_input(INPUT_POST, 'status_numb', FILTER_SANITIZE_STRING);


$flag = '1';
$now = date("Y-m-d H:i:s");





    $query = "INSERT INTO ".DB_PREFIX."project_approve (project_id, approve_id,approve_date,flag,add_date,add_users,approve_numb,approve_remark) VALUES (?, ?,?,?,?,?,?,?)"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $projectid, PDO::PARAM_STR);
	$stmt->bindParam(2, $approve_status, PDO::PARAM_STR);
	$stmt->bindParam(3, $approvedate, PDO::PARAM_STR);
	$stmt->bindParam(4, $flag, PDO::PARAM_STR);
	$stmt->bindParam(5, $now, PDO::PARAM_STR);
	$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(7, $approve_numb, PDO::PARAM_STR);
	$stmt->bindParam(8, $approve_remark, PDO::PARAM_STR);
	$stmt->execute();


	$query = "UPDATE  ".DB_PREFIX."project SET project_approve = ? WHERE project_id = ? "; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $approve_status, PDO::PARAM_STR);
	$stmt->bindParam(2, $projectid, PDO::PARAM_STR);
	$stmt->execute();



$act_enc = base64_encode('edit');
$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);
		  
?>


