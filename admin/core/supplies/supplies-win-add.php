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
$compid = filter_input(INPUT_POST, 'compid');
$now = date("Y-m-d H:i:s");


$sql_check = "SELECT * FROM  ".DB_PREFIX."project p WHERE p.project_id = '$projectid' LIMIT 1";
$stmt_data = $conn->prepare ($sql_check);
$stmt_data->execute();
$row = $stmt_data->fetch(PDO::FETCH_ASSOC);	
$supplies_approve = $row['supplies_approve']; // อนุมัติให้ตรวจรับ

if($supplies_approve == ''){
	$supplies_approve = '0'; // รอดำเนินการ
}else if($supplies_approve == '1'){
	$supplies_approve = $supplies_approve ; // อนุมัติ
}else if($supplies_approve == '2'){
	$supplies_approve = $supplies_approve ; // รออนุมัติ
}else {
	$supplies_approve = '0';
}

if($supplies_approve == '0'){
      
	$supplies_approve = '2'; // มีผู้ชนะแล้ว รออนุมัติ

}

if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET purchase_winname = ?,supplies_approve = ?,edit_date = ?,edit_users = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
    $stmt->bindParam(1, $compid, PDO::PARAM_STR);
	$stmt->bindParam(2, $supplies_approve, PDO::PARAM_STR);
	$stmt->bindParam(3, $now, PDO::PARAM_STR);
	$stmt->bindParam(4, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(5, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);

	 // บันทึก Log
	 $pact = "บันทึกข้อมูลผู้ชนะ";
	 project_log($projectid,$pact,$logged_user_id);






			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


