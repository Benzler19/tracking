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
$comment_inspector= filter_input(INPUT_POST, 'commentinspector', FILTER_SANITIZE_STRING);
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET comment_inspector = ?, comment_inspector_date = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $comment_inspector, PDO::PARAM_STR);
	$stmt->bindParam(2, $now, PDO::PARAM_STR);
	$stmt->bindParam(3, $projectid, PDO::PARAM_INT);
	$stmt->execute();

			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200]);

}
			
			
			
			?>


