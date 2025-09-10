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
$project_status = filter_input(INPUT_POST, 'project_status', FILTER_SANITIZE_STRING);
$paymentdate = filter_input(INPUT_POST, 'paymentdate', FILTER_SANITIZE_STRING);
$paymentdate = date_saveto_db($paymentdate);
$payment_method = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);
$payment_remark = filter_input(INPUT_POST, 'payment_remark', FILTER_SANITIZE_STRING);
$payment_amount = filter_input(INPUT_POST, 'payment_amount', FILTER_SANITIZE_STRING);
if($payment_amount == ""){
	$payment_amount = 0.00;
}


$flag = '1';
$now = date("Y-m-d H:i:s");





    $query = "INSERT INTO ".DB_PREFIX."project_payment (project_id, payment_date,payment_method,payment_amount,payment_remark,flag,add_date,add_users) VALUES (?, ?,?,?,?,?,?,?)"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $projectid, PDO::PARAM_STR);
	$stmt->bindParam(2, $paymentdate, PDO::PARAM_STR);
	$stmt->bindParam(3, $payment_method, PDO::PARAM_STR);
	$stmt->bindParam(4, $payment_amount, PDO::PARAM_STR);
	$stmt->bindParam(5, $payment_remark, PDO::PARAM_STR);
	$stmt->bindParam(6, $flag, PDO::PARAM_STR);
	$stmt->bindParam(7, $now, PDO::PARAM_STR);
	$stmt->bindParam(8, $logged_user_id, PDO::PARAM_STR);
	
	$stmt->execute();

	    // บันทึก Log
		$pact = "บันทึกข้อมูลจ่ายเงิน";
		project_log($projectid,$pact,$logged_user_id);
		$project_oid_enc = base64_encode($projectid);


// แจ้งเตือนไลน์ กรณีมีการจ่ายเงิน

			
	$project_data = getProject($projectid);
	$project_name = $project_data['project_name']; // ชื่อโครงการ
	$bureauid = $project_data['bureau_id']; // id หน่วยงาน
	$budget_approve = number_format($project_data['budget_approve'],2); // งบประมาณ
	$bg_title = $project_data['bg_title']; // ประเภทงบประมาณ
	$project_byear = $project_data['project_byear']+543; // ปีงบ
	$purchase_approvedate = date_db_2form($project_data['purchase_approvedate']); // วันที่อนุมัติ 2 > 3

	$contract_number = $project_data['contract_number']; // เลขที่สัญญา
	$contract_startdate = date_db_2form($project_data['contract_startdate']); //วันที่เริ่มสัญญา
	$contract_enddate = date_db_2form($project_data['contract_enddate']); //วันที่จบสัญญา
	$comp_name = $project_data['comp_name']; // ผู้ชนะ
	$supplies_approvedate = date_db_2form($project_data['supplies_approvedate']); //วันที่อนุมัติตรวจรับ
	//$qr_link = WEB_URL."/?p=project-cer&projectid=".$project_oid_enc;
	$qr_link = WEB_URL."/redirect.php?url_redirct=".$project_oid_enc;

	$payment_date = date_db_2form($paymentdate); // วันที่จ่าย
	$payment_amount = number_format($payment_amount,2); // จำนวนเงิน
	$step = 5;
	$line_token_key = getBureauLineKey($bureauid,$step); // Line key หน่วยงาน

	// line notify
	if($line_token_key != ''){
			$txt_newjob = "จ่ายเงิน(5) เลขที่สัญญา ".$contract_number."\n โครงการ: ".$project_name ."\n งบประมาณ ".$budget_approve." บาท\n ประเภทประมาณ ".$bg_title."\n ปีงบ ".$project_byear."\n วันที่เริ่มสัญญา ".$contract_startdate." \n วันที่จบสัญญา ".$contract_enddate."\n ผู้ชนะ ".$comp_name."\n วันอนุมัติตรวจรับ ".$supplies_approvedate."\n วันที่จ่าย ".$payment_date."\n จำนวนเงิน ".$payment_amount."\n รายละเอียด ".$qr_link." \n ตรวจสอบที่ ".ADMIN_URL;
			line_text($txt_newjob,$line_token_key);
	
	}






	// $query = "UPDATE  ".DB_PREFIX."project SET project_status = ? WHERE project_id = ? "; 
	// $stmt = $conn->prepare($query);
	// $stmt->bindParam(1, $project_status, PDO::PARAM_STR);
	// $stmt->bindParam(2, $projectid, PDO::PARAM_STR);
	// $stmt->execute();



$act_enc = base64_encode('edit');
$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);
		  
?>


