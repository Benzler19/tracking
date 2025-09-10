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

$receivedate = filter_input(INPUT_POST, 'receivedate', FILTER_SANITIZE_STRING);
$receivedate = date_saveto_db($receivedate);
$project_receivename = filter_input(INPUT_POST, 'project_receivename', FILTER_SANITIZE_STRING);

$flag = '1';
$now = date("Y-m-d H:i:s");

if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET project_receivedate = ?, project_receivename = ?,edit_date = ?,edit_users = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $receivedate, PDO::PARAM_STR);
	$stmt->bindParam(2, $project_receivename, PDO::PARAM_STR);
	$stmt->bindParam(3, $now, PDO::PARAM_STR);
	$stmt->bindParam(4, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(5, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);



			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


