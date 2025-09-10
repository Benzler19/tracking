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
$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_STRING);
$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$flag = '0';
$now = date("Y-m-d H:i:s");


$query = "UPDATE ".DB_PREFIX."project_approve SET flag = ? , edit_date = ? , edit_users = ? WHERE oid = ? LIMIT 1 "; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $flag, PDO::PARAM_STR);
$stmt->bindParam(2, $now, PDO::PARAM_STR);
$stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
$stmt->bindParam(4, $id, PDO::PARAM_STR);
$stmt->execute();


$stmt = $conn->prepare("SELECT approve_id FROM ".DB_PREFIX."project_approve WHERE project_id = '$projectid'  AND flag = '1'  ORDER BY oid DESC LIMIT 1 ");
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$approve_id = $row['approve_id'];

// 
$query = "UPDATE ".DB_PREFIX."project SET project_approve = ? , edit_date = ? , edit_users = ? WHERE project_id = ?  LIMIT 1"; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $approve_id, PDO::PARAM_STR);
$stmt->bindParam(2, $now, PDO::PARAM_STR);
$stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
$stmt->bindParam(4, $projectid, PDO::PARAM_STR);
$stmt->execute();

$act_enc = base64_encode('edit');
$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$msg,'oid'=>$query]);
		  

			
?>


