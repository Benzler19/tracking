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
$purchase_approvedate = filter_input(INPUT_POST, 'purchase_approvedate', FILTER_SANITIZE_STRING);
$purchase_approvedate = date_saveto_db($purchase_approvedate);
$purchase_approve = filter_input(INPUT_POST, 'purchase_approve', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET purchase_approve = ?, purchase_approvedate = ?, purchase_approveusers = ?,edit_date = ?,edit_users = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $purchase_approve, PDO::PARAM_STR);
	$stmt->bindParam(2, $purchase_approvedate, PDO::PARAM_STR);
    $stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(4, $now, PDO::PARAM_STR);
	$stmt->bindParam(5, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(6, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);

	 // บันทึก Log
	 $pact = "บันทึกอนุมัติจัดหาพัสดุ";
	 project_log($projectid,$pact,$logged_user_id);

	// แจ้งเตือนไลน์ กรณีมีการอนุมัติงาน
	if($purchase_approve == '1'){
			
			$project_data = getProject($projectid);
			$project_name = $project_data['project_name']; // ชื่อโครงการ
			$bureauid = $project_data['bureau_id']; // id หน่วยงาน
			$budget_approve = number_format($project_data['budget_approve'],2); // งบประมาณ
			$bg_title = $project_data['bg_title']; // ประเภทงบประมาณ
			$project_byear = $project_data['project_byear']+543; // ปีงบ
			$purchase_approvedate = date_db_2form($project_data['purchase_approvedate']); // วันที่อนุมัติ 2 > 3


			$step = 2;
			$line_token_key = getBureauLineKey($bureauid,$step); // Line key หน่วยงาน

			// line notify
			if($line_token_key != ''){
					$txt_newjob = "อนุมัติจัดหาพัสดุ(2) โครงการ: ".$project_name ."\n งบประมาณ ".$budget_approve." บาท\n ประเภทประมาณ ".$bg_title."\n ปีงบ ".$project_byear."\n วันที่อนุมัติ ".$purchase_approvedate." \n ตรวจสอบที่ ".ADMIN_URL;
					line_text($txt_newjob,$line_token_key);
			
			}

	}





			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$projectid,'act'=>$act_enc,'step_approv'=>$purchase_approve]);



}
			
			
			
			?>


