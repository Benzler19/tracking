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


$flag = '1';
$now = date("Y-m-d H:i:s");




	//วันที่เลือกเรียน
		//$date_select = "";
		$x = (count($_POST["eqcode"]))-1;
			for($i=0;$i<count($_POST["eqcode"]);$i++){

				$data_select = $_POST["eqcode"][$i];
				if($data_select != ''){
				//$date_select = (substr($date_select,6,4)-543)."-".substr($date_select,3,2)."-".substr($date_select,0,2);
				$sql = "INSERT INTO  eq_code (project_id,eq_code,flag,add_date,add_users) VALUES (?,?,?,?,?)"; 
				$conn->prepare($sql)->execute([$projectid,$data_select,$flag,$now,$logged_user_id]);
			}

		} // close for loop



$act_enc = base64_encode('edit');
$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);
		  
?>


