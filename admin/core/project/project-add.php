<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH . "/checklogin.php";
require_once ABSPATH . "/functions.php";
require_once ABSPATH . "/PasswordHash.php";
require_once ABSPATH . "/resize-class.php";
require_once ABSPATH . "/BarcodeQR.php";
require_once __DIR__ . '../../../../vendor/autoload.php';
use BaconQrCode\Renderer\Image\Png;
use BaconQrCode\Writer;

$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$project_name = filter_input(INPUT_POST, 'project_name', FILTER_SANITIZE_STRING);
$projectdate = filter_input(INPUT_POST, 'projectdate', FILTER_SANITIZE_STRING);
$projectdate = date_saveto_db($projectdate);
$projectstartdate = filter_input(INPUT_POST, 'projectstartdate', FILTER_SANITIZE_STRING);
$projectstartdate = date_saveto_db($projectstartdate);
$projectenddate = filter_input(INPUT_POST, 'projectenddate', FILTER_SANITIZE_STRING);
$projectenddate = date_saveto_db($projectenddate);

$worktype = filter_input(INPUT_POST, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_POST, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_POST, 'expenses_type', FILTER_SANITIZE_STRING);
$road = filter_input(INPUT_POST, 'road', FILTER_SANITIZE_STRING);
$project_place = filter_input(INPUT_POST, 'project_place', FILTER_SANITIZE_STRING);
$budget_approve = filter_input(INPUT_POST, 'budget_approve', FILTER_SANITIZE_STRING);
if ($budget_approve == "") {
	$budget_approve = 0.00;
}
$project_purchase = filter_input(INPUT_POST, 'project_purchase', FILTER_SANITIZE_STRING);
$project_purchase_unapprove = filter_input(INPUT_POST, 'project_purchase_unapprove', FILTER_SANITIZE_STRING);
$bureau = filter_input(INPUT_POST, 'bureau', FILTER_SANITIZE_STRING);
$project_byear = filter_input(INPUT_POST, 'byear', FILTER_SANITIZE_STRING);
$budget_type = filter_input(INPUT_POST, 'budget_type', FILTER_SANITIZE_STRING);
$project_refid = filter_input(INPUT_POST, 'project_refid', FILTER_SANITIZE_STRING);
if ($project_refid == '') {
	$project_refid = 0;
}
$flag = '1';
$now = date("Y-m-d H:i:s");
$org_main = $logged_org_id;
//$project_code = "";
//$project_byear = "2021";



if ($act == 'add') {
	$project_code = 	getProjectCode($org_main, $project_byear, $expenses_group);

	$project_status = '3'; // ผ่านการตรวจสอบ
	$project_approve = '2'; // อนุมัติโครงการ
	$numb = "1";
	$query = "INSERT INTO " . DB_PREFIX . "project (project_id, project_code, project_byear, project_date, worktype_id, expenses_group, expenses_type,project_name,road,project_place,changwat,budget_approve,flag,org_main,add_date,add_users,project_status,project_purchase,bureau_id,budget_type,project_startdate,project_enddate,project_approve,project_refid,project_purchase_unapprove) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ? ,? ,? ,? ,? ,? ,? ,?,?,? ,?,?,?,?,? ,?,?)";
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $project_code, PDO::PARAM_STR);
	$stmt->bindParam(2, $project_byear, PDO::PARAM_STR);
	$stmt->bindParam(3, $projectdate, PDO::PARAM_STR);
	$stmt->bindParam(4, $worktype, PDO::PARAM_INT);
	$stmt->bindParam(5, $expenses_group, PDO::PARAM_INT);
	$stmt->bindParam(6, $expenses_type, PDO::PARAM_INT);
	$stmt->bindParam(7, $project_name, PDO::PARAM_STR);
	$stmt->bindParam(8, $road, PDO::PARAM_STR);
	$stmt->bindParam(9, $project_place, PDO::PARAM_STR);
	$stmt->bindParam(10, $changwat, PDO::PARAM_STR);
	$stmt->bindParam(11, $budget_approve, PDO::PARAM_STR);
	$stmt->bindParam(12, $flag, PDO::PARAM_STR);
	$stmt->bindParam(13, $org_main, PDO::PARAM_STR);
	$stmt->bindParam(14, $now, PDO::PARAM_STR);
	$stmt->bindParam(15, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(16, $project_status, PDO::PARAM_STR);
	$stmt->bindParam(17, $project_purchase, PDO::PARAM_STR);
	$stmt->bindParam(18, $bureau, PDO::PARAM_STR);
	$stmt->bindParam(19, $budget_type, PDO::PARAM_STR);
	$stmt->bindParam(20, $projectstartdate, PDO::PARAM_STR);
	$stmt->bindParam(21, $projectenddate, PDO::PARAM_STR);
	$stmt->bindParam(22, $project_approve, PDO::PARAM_STR);
	$stmt->bindParam(23, $project_refid, PDO::PARAM_STR);
	$stmt->bindParam(24, $project_purchase_unapprove, PDO::PARAM_STR);
	$stmt->execute();

	$project_oid = $conn->lastInsertId(); // last inserted ID
	$project_oid_enc = base64_encode($project_oid);

	// บันทึก Log
	$pact = "เพิ่มโครงการ";
	project_log($project_oid, $pact, $logged_user_id);


	$query = "INSERT INTO " . DB_PREFIX . "project_status (project_id, status_id,status_date,flag,add_date,add_users,status_numb) VALUES (?, ?,?,?,?,?,?)";
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $project_oid, PDO::PARAM_STR);
	$stmt->bindParam(2, $project_status, PDO::PARAM_STR);
	$stmt->bindParam(3, $projectdate, PDO::PARAM_STR);
	$stmt->bindParam(4, $flag, PDO::PARAM_STR);
	$stmt->bindParam(5, $now, PDO::PARAM_STR);
	$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(7, $numb, PDO::PARAM_STR);
	$stmt->execute();

	$query = "INSERT INTO " . DB_PREFIX . "project_approve (approve_numb,project_id, approve_id,approve_date,flag,add_date,add_users) VALUES (?, ?,?,?,?,?,?)";
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $numb, PDO::PARAM_STR);
	$stmt->bindParam(2, $project_oid, PDO::PARAM_STR);
	$stmt->bindParam(3, $project_approve, PDO::PARAM_STR);
	$stmt->bindParam(4, $projectdate, PDO::PARAM_STR);
	$stmt->bindParam(5, $flag, PDO::PARAM_STR);
	$stmt->bindParam(6, $now, PDO::PARAM_STR);
	$stmt->bindParam(7, $logged_user_id, PDO::PARAM_STR);
	$stmt->execute();

	// มีอนุมัติจัดซื้อจัดจ้าง ดึงยอดเงินเป็นราคากลาง
	if ($project_purchase == '1') {

		$query = "UPDATE " . DB_PREFIX . "project SET purchase_pricecenter = ?  WHERE project_id = ? LIMIT 1";
		$stmt = $conn->prepare($query);
		$stmt->bindParam(1, $budget_approve, PDO::PARAM_STR);
		$stmt->bindParam(2, $project_oid, PDO::PARAM_INT);
		$stmt->execute();
	}


	// เพิ่มอำเภอ
	if (!empty($_POST['ampur_code'])) {
		foreach ($_POST['ampur_code'] as $check) {
			$query = "INSERT INTO " . DB_PREFIX . "project_ampur (project_id, ampur,changwat,flag,add_date,add_users) VALUES (?, ?,?,?,?,?)";
			$stmt = $conn->prepare($query);
			$stmt->bindParam(1, $project_oid, PDO::PARAM_STR);
			$stmt->bindParam(2, $check, PDO::PARAM_STR);
			$stmt->bindParam(3, $changwat, PDO::PARAM_STR);
			$stmt->bindParam(4, $flag, PDO::PARAM_STR);
			$stmt->bindParam(5, $now, PDO::PARAM_STR);
			$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
			$stmt->execute();
		}
	}

	// create URL QR code
	//$eq_id_enc = base64_encode($eq_id);
	$size = 300;
	
	$outputDir = '../../uploads/qrcode/';
	$projectid_enc = base64_encode($project_oid);

	$renderer = new Png();
	$renderer->setWidth($size);
	$renderer->setHeight($size);
	$writer = new Writer($renderer);
	// Generate QR code
	$qrCode = $writer->writeString("https://project.koratpao.go.th/?p=project-cer&projectid=$projectid_enc");
	file_put_contents($outputDir . $project_oid . '.png', $qrCode);

	$qrcode_gen = '1';

	$query = "UPDATE " . DB_PREFIX . "project SET qrcode_gen = ?,qrcode_date = ?,qrcode_users = ?  WHERE project_id = ? LIMIT 1";
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $qrcode_gen, PDO::PARAM_STR);
	$stmt->bindParam(2, $now, PDO::PARAM_STR);
	$stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(4, $project_oid, PDO::PARAM_INT);
	$stmt->execute();


	$act_enc = base64_encode('edit');
	$msg = "success";
	echo json_encode(['code' => 200, 'msg' => $i, 'projectid' => $project_oid_enc, 'act' => $act_enc]);
} else if ($act == 'edit') {
	$query = "UPDATE " . DB_PREFIX . "project SET project_date = ?, worktype_id = ?, expenses_group = ?, expenses_type = ?, project_name = ?, road = ?,project_place = ?,budget_approve = ?,edit_date = ?,edit_users = ?,project_purchase = ?,bureau_id = ? ,budget_type = ?,project_startdate = ? , project_enddate = ? , project_refid = ?,project_purchase_unapprove = ?,project_byear = ?  WHERE project_id = ? LIMIT 1";
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $projectdate, PDO::PARAM_STR);
	$stmt->bindParam(2, $worktype, PDO::PARAM_STR);
	$stmt->bindParam(3, $expenses_group, PDO::PARAM_STR);
	$stmt->bindParam(4, $expenses_type, PDO::PARAM_STR);
	$stmt->bindParam(5, $project_name, PDO::PARAM_STR);
	$stmt->bindParam(6, $road, PDO::PARAM_INT);
	$stmt->bindParam(7, $project_place, PDO::PARAM_STR);
	$stmt->bindParam(8, $budget_approve, PDO::PARAM_STR);
	$stmt->bindParam(9, $now, PDO::PARAM_STR);
	$stmt->bindParam(10, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(11, $project_purchase, PDO::PARAM_STR);
	$stmt->bindParam(12, $bureau, PDO::PARAM_STR);
	$stmt->bindParam(13, $budget_type, PDO::PARAM_STR);
	$stmt->bindParam(14, $projectstartdate, PDO::PARAM_STR);
	$stmt->bindParam(15, $projectenddate, PDO::PARAM_STR);
	$stmt->bindParam(16, $project_refid, PDO::PARAM_STR);
	$stmt->bindParam(17, $project_purchase_unapprove, PDO::PARAM_STR);
	$stmt->bindParam(18, $project_byear, PDO::PARAM_STR);
	$stmt->bindParam(19, $projectid, PDO::PARAM_INT);
	$stmt->execute();


	$query = "DELETE FROM  " . DB_PREFIX . "project_ampur WHERE project_id = ? ";
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $projectid, PDO::PARAM_STR);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);

	// บันทึก Log
	$pact = "แก้ไขโครงการ";
	project_log($projectid, $pact, $logged_user_id);

	// เพิ่มอำเภอ
	if (!empty($_POST['ampur_code'])) {
		foreach ($_POST['ampur_code'] as $check) {
			$query = "INSERT INTO " . DB_PREFIX . "project_ampur (project_id, ampur,changwat,flag,add_date,add_users) VALUES (?, ?,?,?,?,?)";
			$stmt = $conn->prepare($query);
			$stmt->bindParam(1, $projectid, PDO::PARAM_STR);
			$stmt->bindParam(2, $check, PDO::PARAM_STR);
			$stmt->bindParam(3, $changwat, PDO::PARAM_STR);
			$stmt->bindParam(4, $flag, PDO::PARAM_STR);
			$stmt->bindParam(5, $now, PDO::PARAM_STR);
			$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
			$stmt->execute();
		}
	}

	$size = 300;
	
	$outputDir = '../../uploads/qrcode/';
	$projectid_enc = base64_encode($projectid);
	$renderer = new Png();
	$renderer->setWidth($size);
	$renderer->setHeight($size);
	$writer = new Writer($renderer);
	// Generate QR code
	$qrCode = $writer->writeString("https://project.koratpao.go.th/?p=project-cer&projectid=$projectid_enc");
	file_put_contents($outputDir . $projectid.'.png', $qrCode);
	$qrcode_gen = '1';

	$query = "UPDATE " . DB_PREFIX . "project SET qrcode_gen = ?,qrcode_date = ?,qrcode_users = ?  WHERE project_id = ? LIMIT 1";
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $qrcode_gen, PDO::PARAM_STR);
	$stmt->bindParam(2, $now, PDO::PARAM_STR);
	$stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(4, $projectid, PDO::PARAM_INT);
	$stmt->execute();







	$act_enc = base64_encode('edit');
	$msg = "success";
	echo json_encode(['code' => 200, 'msg' => $i, 'projectid' => $project_oid_enc, 'act' => $act_enc]);
}
