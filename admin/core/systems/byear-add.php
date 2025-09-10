<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";


$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$org_id = filter_input(INPUT_POST, 'org_id', FILTER_SANITIZE_STRING);
$byear = filter_input(INPUT_POST, 'byear', FILTER_SANITIZE_STRING);
$byear_active = filter_input(INPUT_POST, 'byear_active', FILTER_SANITIZE_STRING);
//$line_key = filter_input(INPUT_POST, 'line_key', FILTER_SANITIZE_STRING);

$byear = $byear-543;
$flag = filter_input(INPUT_POST, 'flag', FILTER_SANITIZE_STRING);
$now = date("Y-m-d H:i:s");

if($act == 'add'){



$query = "INSERT INTO ".DB_PREFIX."project_byear (byear, byear_active) VALUES (?,?)"; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $byear, PDO::PARAM_STR);
$stmt->bindParam(2, $byear_active, PDO::PARAM_STR);
$stmt->execute();
//$org_id = $conn->lastInsertId(); // last inserted ID

$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$msg]);
	
}else if($act == 'edit'){



	$query = "UPDATE  ".DB_PREFIX."project_byear SET  byear = ?, byear_active = ? WHERE byear = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $byear, PDO::PARAM_STR);
	$stmt->bindParam(2, $byear_active, PDO::PARAM_STR);
	$stmt->bindParam(3, $byear, PDO::PARAM_STR);

	$stmt->execute();

	$msg = "success";
	echo json_encode(['code'=>200, 'msg'=>$msg]);


}
			
			
			
			?>


