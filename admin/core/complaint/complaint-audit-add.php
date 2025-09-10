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
$complaintid = filter_input(INPUT_POST, 'complaintid', FILTER_SANITIZE_STRING);
$audit_status = filter_input(INPUT_POST, 'audit_status', FILTER_SANITIZE_STRING);
$auditdate = filter_input(INPUT_POST, 'auditdate', FILTER_SANITIZE_STRING);
$auditdate = date_saveto_db($auditdate);
$audit_desc = filter_input(INPUT_POST, 'audit_desc');

$now = date("Y-m-d H:i:s");
$flag = '1';

if($act == 'edit'){


		$query = "INSERT INTO ".DB_PREFIX."complaint_audit (complaint_id, audit_date, audit_status, audit_desc,flag,add_date,add_users) VALUES (?, ?, ?, ?, ?,?,?)"; 
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $complaintid, PDO::PARAM_INT);
        $stmt->bindParam(2, $auditdate, PDO::PARAM_STR);
        $stmt->bindParam(3, $audit_status, PDO::PARAM_STR);
        $stmt->bindParam(4, $audit_desc, PDO::PARAM_STR);
        $stmt->bindParam(5, $flag, PDO::PARAM_INT);
        $stmt->bindParam(6, $now, PDO::PARAM_STR);
	    $stmt->bindParam(7, $logged_user_id, PDO::PARAM_STR);
        $stmt->execute();

	$query = "UPDATE ".DB_PREFIX."complaint SET complaint_status = ?,edit_date = ?,edit_users = ? WHERE complaint_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
    $stmt->bindParam(1, $audit_status, PDO::PARAM_STR);
	$stmt->bindParam(2, $now, PDO::PARAM_STR);
	$stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(4, $complaintid, PDO::PARAM_INT);
	$stmt->execute();
	$complaintid_oid_enc = base64_encode($complaintid);






			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'complaintid'=>$complaintid_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


