<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";
require_once ABSPATH."/PasswordHash.php";
require_once ABSPATH."/resize-class.php";
require_once ABSPATH."/BarcodeQR.php";

$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);
//$act = base64_decode($act);
$projectid_enc = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid_enc);

$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){



$qrcode_gen = '1';

    $query = "UPDATE ".DB_PREFIX."project SET qrcode_gen = ?,qrcode_date = ?,qrcode_users = ?  WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
    $stmt->bindParam(1, $qrcode_gen, PDO::PARAM_STR);
	$stmt->bindParam(2, $now, PDO::PARAM_STR);
	$stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(4, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	//$project_oid_enc = base64_encode($projectid);

     // บันทึก Log
	$pact = "บันทึกสร้าง qrcode";
	project_log($projectid,$pact,$logged_user_id);


    


    $qr = new BarcodeQR();

    // create URL QR code
    //$eq_id_enc = base64_encode($eq_id);
    $qr->url("https://project.koratpao.go.th/?p=project-cer&projectid=$projectid_enc");

    // display new QR code image
    $qr->draw(300, "../../uploads/qrcode/$projectid");

 




			// $act_enc = base64_encode('edit');
			// $msg = "success";
			// echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);

 ?>

<script>

  window.history.back();

</script>

 <?php 

}
			
			
			
			?>


