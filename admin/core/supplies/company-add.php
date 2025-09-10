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
$compid = filter_input(INPUT_POST, 'compid', FILTER_SANITIZE_STRING);

$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);

// $receivedate = filter_input(INPUT_POST, 'receivedate', FILTER_SANITIZE_STRING);
// $receivedate = date_saveto_db($receivedate);
$org_id = filter_input(INPUT_POST, 'org_id', FILTER_SANITIZE_STRING);
$comp_type = filter_input(INPUT_POST, 'comp_type', FILTER_SANITIZE_STRING);
$comp_name = filter_input(INPUT_POST, 'comp_name', FILTER_SANITIZE_STRING);
$comp_code = filter_input(INPUT_POST, 'comp_code', FILTER_SANITIZE_STRING);
$comp_username = filter_input(INPUT_POST, 'comp_username', FILTER_SANITIZE_STRING);
$comp_telephone = filter_input(INPUT_POST, 'comp_telephone', FILTER_SANITIZE_STRING);
$comp_addr = filter_input(INPUT_POST, 'comp_addr', FILTER_SANITIZE_STRING);

$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'add'){


	$query = "INSERT INTO ".DB_PREFIX."company_main (comp_id, org_id, comp_type, comp_name,comp_code,comp_username,comp_telephone,comp_addr,flag,add_date,add_users) VALUES (NULL, ?, ?, ?, ?, ?, ?,?,?,?,?)"; 
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $org_id, PDO::PARAM_INT);
        $stmt->bindParam(2, $comp_type, PDO::PARAM_STR);
        $stmt->bindParam(3, $comp_name, PDO::PARAM_STR);
        $stmt->bindParam(4, $comp_code, PDO::PARAM_STR);
        $stmt->bindParam(5, $comp_username, PDO::PARAM_INT);
        $stmt->bindParam(6, $comp_telephone, PDO::PARAM_STR);
        $stmt->bindParam(7, $comp_addr, PDO::PARAM_STR);
        $stmt->bindParam(8, $flag, PDO::PARAM_STR);
        $stmt->bindParam(9, $now, PDO::PARAM_STR);
	    $stmt->bindParam(10, $logged_user_id, PDO::PARAM_STR);
        $stmt->execute();

		$compid = $conn->lastInsertId(); // last inserted ID


		if($projectid != ""){

			$query = "UPDATE ".DB_PREFIX."project SET purchase_winname = ? WHERE project_id = ? LIMIT 1"; 
			$stmt = $conn->prepare($query);
			$stmt->bindParam(1, $compid, PDO::PARAM_STR);
			$stmt->bindParam(2, $projectid, PDO::PARAM_INT);
			$stmt->execute();
		}



			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$msg,'act'=>$act_enc]);



}

if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."company_main SET comp_type = ?, comp_name = ?,comp_code = ?,comp_username = ?,comp_telephone = ?,comp_addr = ?,edit_date = ?,edit_users = ? WHERE comp_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
    $stmt->bindParam(1, $comp_type, PDO::PARAM_STR);
	$stmt->bindParam(2, $comp_name, PDO::PARAM_STR);
	$stmt->bindParam(3, $comp_code, PDO::PARAM_STR);
    $stmt->bindParam(4, $comp_username, PDO::PARAM_STR);
    $stmt->bindParam(5, $comp_telephone, PDO::PARAM_STR);
    $stmt->bindParam(6, $comp_addr, PDO::PARAM_STR);
	$stmt->bindParam(7, $now, PDO::PARAM_STR);
	$stmt->bindParam(8, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(9, $compid, PDO::PARAM_INT);
	$stmt->execute();

	$compid_oid_enc = base64_encode($compid);



			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'compid'=>$compid_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


