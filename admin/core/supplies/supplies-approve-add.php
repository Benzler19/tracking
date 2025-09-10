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
$supplies_approvedate = filter_input(INPUT_POST, 'supplies_approvedate', FILTER_SANITIZE_STRING);
$supplies_approvedate = date_saveto_db($supplies_approvedate);
$supplies_approve = filter_input(INPUT_POST, 'supplies_approve', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET supplies_approve = ?, supplies_approvedate = ?, supplies_approveusers = ?,edit_date = ?,edit_users = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $supplies_approve, PDO::PARAM_STR);
	$stmt->bindParam(2, $supplies_approvedate, PDO::PARAM_STR);
    $stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(4, $now, PDO::PARAM_STR);
	$stmt->bindParam(5, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(6, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);

		 // บันทึก Log
		 $pact = "บันทึกอนุมัติตรวจรับงาน";
		 project_log($projectid,$pact,$logged_user_id);



// แจ้งเตือนไลน์ กรณีมีการอนุมัติรับงาน
if($supplies_approve == '1'){
			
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

	$step = 3;
	$line_token_key = getBureauLineKey($bureauid,$step); // Line key หน่วยงาน

	// line notify
	if($line_token_key != ''){
			$txt_newjob = "อนุมัติการตรวจรับงาน(3) เลขที่สัญญา ".$contract_number."\n โครงการ: ".$project_name ."\n งบประมาณ ".$budget_approve." บาท\n ประเภทประมาณ ".$bg_title."\n ปีงบ ".$project_byear."\n วันที่เริ่มสัญญา ".$contract_startdate." \n วันที่จบสัญญา ".$contract_enddate."\n ผู้ชนะ ".$comp_name."\n วันอนุมัติตรวจรับ ".$supplies_approvedate."\n รายละเอียด ".$qr_link." \n ตรวจสอบที่ ".ADMIN_URL;
			line_text($txt_newjob,$line_token_key);
	
	}

}




			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


