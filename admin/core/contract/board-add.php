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


		//วันที่เลือกเรียน
		//$date_select = "";
		//$x = (count($_POST["eqcode"]))-1;
			for($i=0;$i<count($_POST["boardname"]);$i++){

				$boardname = $_POST["boardname"][$i];
				$boardcid = $_POST["boardcid"][$i];
				$boardtype = $_POST["boardtype"][$i];
				if($boardname != ''){
				//$date_select = (substr($date_select,6,4)-543)."-".substr($date_select,3,2)."-".substr($date_select,0,2);
				// $sql = "INSERT INTO  eq_code (project_id,eq_code,flag,add_date,add_users) VALUES (?,?,?,?,?)"; 
				// $conn->prepare($sql)->execute([$projectid,$boardname,$flag,$now,$logged_user_id]);
			


	$query = "INSERT INTO ".DB_PREFIX."board_main (board_name, board_cid,board_type,flag,add_date,add_users) VALUES (?,?,?,?,?,?)"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $boardname, PDO::PARAM_STR);
	$stmt->bindParam(2, $boardcid, PDO::PARAM_STR);
	$stmt->bindParam(3, $boardtype, PDO::PARAM_STR);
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


}

} // close for loop


    // บันทึก Log
	$pact = "บันทึกกรรมการ";
	project_log($projectid,$pact,$logged_user_id);


	$act_enc = base64_encode('edit');
	$msg = "success";
	echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
?>


