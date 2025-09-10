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
$supplies_approvedate = filter_input(INPUT_POST, 'supplies_approvedate', FILTER_SANITIZE_STRING);
$supplies_approvedate = date_saveto_db($supplies_approvedate);
$supplies_approve = filter_input(INPUT_POST, 'supplies_approve', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET supplies_approve = ?, supplies_approvedate = ?, supplies_approveusers = ?,edit_date = ?,edit_users = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $supplies_approve, PDO::PARAM_STR);
	$stmt->bindParam(2, $supplies_approvedate, PDO::PARAM_STR);
    $stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(4, $now, PDO::PARAM_STR);
	$stmt->bindParam(5, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(6, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);





			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


