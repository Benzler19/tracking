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
$board_name = filter_input(INPUT_POST, 'board_name', FILTER_SANITIZE_STRING);
$board_cid = filter_input(INPUT_POST, 'board_cid', FILTER_SANITIZE_STRING);
$board_type = filter_input(INPUT_POST, 'board_type', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "INSERT INTO ".DB_PREFIX."board_main (board_name, board_cid,board_type,flag,add_date,add_users) VALUES (?,?,?,?,?,?)"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $board_name, PDO::PARAM_STR);
	$stmt->bindParam(2, $board_cid, PDO::PARAM_STR);
	$stmt->bindParam(3, $board_type, PDO::PARAM_STR);
	$stmt->bindParam(4, $flag, PDO::PARAM_STR);
	$stmt->bindParam(5, $now, PDO::PARAM_STR);
	$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
	$stmt->execute();

	$board_id = $conn->lastInsertId(); // last inserted ID


	$query = "INSERT INTO ".DB_PREFIX."project_board (project_id, board_id,flag,add_date,add_users) VALUES (?,?,?,?,?)"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $projectid, PDO::PARAM_STR);
	$stmt->bindParam(2, $board_id, PDO::PARAM_STR);
	$stmt->bindParam(3, $flag, PDO::PARAM_STR);
	$stmt->bindParam(4, $now, PDO::PARAM_STR);
	$stmt->bindParam(5, $logged_user_id, PDO::PARAM_STR);
	$stmt->execute();






	$act_enc = base64_encode('edit');
	$msg = "success";
	echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
?>


