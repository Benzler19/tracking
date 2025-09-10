<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";


$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$org_id = filter_input(INPUT_POST, 'org_id', FILTER_SANITIZE_STRING);
$b_id = filter_input(INPUT_POST, 'b_id', FILTER_SANITIZE_STRING);
$b_title = filter_input(INPUT_POST, 'b_title', FILTER_SANITIZE_STRING);
$line_key = filter_input(INPUT_POST, 'line_key', FILTER_SANITIZE_STRING);
$line_key2 = filter_input(INPUT_POST, 'line_key2', FILTER_SANITIZE_STRING);
$line_key3 = filter_input(INPUT_POST, 'line_key3', FILTER_SANITIZE_STRING);
$line_key4 = filter_input(INPUT_POST, 'line_key4', FILTER_SANITIZE_STRING);
$line_key5 = filter_input(INPUT_POST, 'line_key5', FILTER_SANITIZE_STRING);


$flag = filter_input(INPUT_POST, 'flag', FILTER_SANITIZE_STRING);
$now = date("Y-m-d H:i:s");

if($act == 'add'){



$query = "INSERT INTO ".DB_PREFIX."cbureau (b_id, b_title,org_id,flag,add_date,add_users,line_key,line_key2,line_key3,line_key4,line_key5) VALUES (NULL, ?, ?, ?, ?,?,?,?,?,?,?)"; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $b_title, PDO::PARAM_STR);
$stmt->bindParam(2, $org_id, PDO::PARAM_STR);
$stmt->bindParam(3, $flag, PDO::PARAM_STR);
$stmt->bindParam(4, $now, PDO::PARAM_STR);
$stmt->bindParam(5, $logged_user_id, PDO::PARAM_STR);
$stmt->bindParam(6, $line_key, PDO::PARAM_STR);
$stmt->bindParam(7, $line_key2, PDO::PARAM_STR);
$stmt->bindParam(8, $line_key3, PDO::PARAM_STR);
$stmt->bindParam(9, $line_key4, PDO::PARAM_STR);
$stmt->bindParam(10, $line_key5, PDO::PARAM_STR);
$stmt->execute();
$org_id = $conn->lastInsertId(); // last inserted ID





$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$msg]);
	
}else if($act == 'edit'){



	$query = "UPDATE  ".DB_PREFIX."cbureau SET  b_title = ?, flag = ?,edit_date = ? ,edit_users = ?,line_key = ?,line_key2 =?,line_key3 =?,line_key4 =?,line_key5 =?  WHERE b_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $b_title, PDO::PARAM_STR);
	$stmt->bindParam(2, $flag, PDO::PARAM_STR);
	$stmt->bindParam(3, $now, PDO::PARAM_INT);
	$stmt->bindParam(4, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(5, $line_key, PDO::PARAM_STR);
	$stmt->bindParam(6, $line_key2, PDO::PARAM_STR);
	$stmt->bindParam(7, $line_key3, PDO::PARAM_STR);
	$stmt->bindParam(8, $line_key4, PDO::PARAM_STR);
	$stmt->bindParam(9, $line_key5, PDO::PARAM_STR);
	$stmt->bindParam(10, $b_id, PDO::PARAM_STR);

	$stmt->execute();







	$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$msg]);



}
			
			
			
			?>


