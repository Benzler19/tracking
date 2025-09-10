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

$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$project_name = filter_input(INPUT_POST, 'project_name', FILTER_SANITIZE_STRING);
// $projectdate = filter_input(INPUT_POST, 'projectdate', FILTER_SANITIZE_STRING);
// $projectdate = date_saveto_db($projectdate);
$projectstartdate = filter_input(INPUT_POST, 'projectstartdate', FILTER_SANITIZE_STRING);
$projectstartdate = date_saveto_db($projectstartdate);
$projectenddate = filter_input(INPUT_POST, 'projectenddate', FILTER_SANITIZE_STRING);
$projectenddate = date_saveto_db($projectenddate);

$worktype = filter_input(INPUT_POST, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_POST, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_POST, 'expenses_type', FILTER_SANITIZE_STRING);
// $road = filter_input(INPUT_POST, 'road', FILTER_SANITIZE_STRING);
// $project_place = filter_input(INPUT_POST, 'project_place', FILTER_SANITIZE_STRING);
$budget = filter_input(INPUT_POST, 'budget', FILTER_SANITIZE_STRING);
if($budget == ""){
	$budget = 0.00;
}

$bureau = filter_input(INPUT_POST, 'bureau', FILTER_SANITIZE_STRING);
$project_byear = filter_input(INPUT_POST, 'byear', FILTER_SANITIZE_STRING);
$project_type = filter_input(INPUT_POST, 'project_type', FILTER_SANITIZE_STRING);
$mission = filter_input(INPUT_POST, 'mission', FILTER_SANITIZE_STRING);
$plan_typeid = filter_input(INPUT_POST, 'plan_typeid', FILTER_SANITIZE_STRING);
$remark = filter_input(INPUT_POST, 'remark', FILTER_SANITIZE_STRING);

$project_startmonth = filter_input(INPUT_POST, 'project_startmonth', FILTER_SANITIZE_STRING);
$project_startweek = filter_input(INPUT_POST, 'project_startweek', FILTER_SANITIZE_STRING);
$project_endmonth = filter_input(INPUT_POST, 'project_endmonth', FILTER_SANITIZE_STRING);
$project_endweek = filter_input(INPUT_POST, 'project_endweek', FILTER_SANITIZE_STRING);
$project_priority = filter_input(INPUT_POST, 'project_priority', FILTER_SANITIZE_STRING);
$project_activity = filter_input(INPUT_POST, 'project_activity', FILTER_SANITIZE_STRING);
$project_place = filter_input(INPUT_POST, 'project_place', FILTER_SANITIZE_STRING);
$stag_id = filter_input(INPUT_POST, 'stag_id', FILTER_SANITIZE_STRING);
$strategy = filter_input(INPUT_POST, 'strategy', FILTER_SANITIZE_STRING);
$project_condition = filter_input(INPUT_POST, 'project_condition', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");
$org_main = $logged_org_id;
//$project_code = "";
//$project_byear = "2021";



if($act == 'add'){

//$project_code = 	getProjectCode($org_main,$project_byear,$expenses_group);

$query = "INSERT INTO ".DB_PREFIX."project_plan_main (project_id, project_code, project_byear, work_typeid, expenses_group, expenses_type,project_name,flag,org_main,add_date,add_users,bureau_id,budget,project_startdate,project_enddate,plan_typeid,mission,project_type,remark,project_startmonth,project_startweek,project_endmonth,project_endweek,project_priority,project_activity,project_place,stag_id,strategy,project_condition) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ? ,? ,? ,? ,? ,? ,? ,?,?,? ,?,?,?,? ,?,?,?,?,?,?,?)"; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $project_code, PDO::PARAM_STR);
$stmt->bindParam(2, $project_byear, PDO::PARAM_STR);
$stmt->bindParam(3, $worktype, PDO::PARAM_INT);
$stmt->bindParam(4, $expenses_group, PDO::PARAM_INT);
$stmt->bindParam(5, $expenses_type, PDO::PARAM_INT);
$stmt->bindParam(6, $project_name, PDO::PARAM_STR);
$stmt->bindParam(7, $flag, PDO::PARAM_STR);
$stmt->bindParam(8, $org_main, PDO::PARAM_STR);
$stmt->bindParam(9, $now, PDO::PARAM_STR);
$stmt->bindParam(10, $logged_user_id, PDO::PARAM_STR);
$stmt->bindParam(11, $bureau, PDO::PARAM_STR);
$stmt->bindParam(12, $budget, PDO::PARAM_STR);
$stmt->bindParam(13, $projectstartdate, PDO::PARAM_STR);
$stmt->bindParam(14, $projectenddate, PDO::PARAM_STR);
$stmt->bindParam(15, $plan_typeid, PDO::PARAM_STR);
$stmt->bindParam(16, $mission, PDO::PARAM_STR);
$stmt->bindParam(17, $project_type, PDO::PARAM_STR);
$stmt->bindParam(18, $remark, PDO::PARAM_STR);
$stmt->bindParam(19, $project_startmonth, PDO::PARAM_STR);
$stmt->bindParam(20, $project_startweek, PDO::PARAM_STR);
$stmt->bindParam(21, $project_endmonth, PDO::PARAM_STR);
$stmt->bindParam(22, $project_endweek, PDO::PARAM_STR);
$stmt->bindParam(23, $project_priority, PDO::PARAM_STR);
$stmt->bindParam(24, $project_activity, PDO::PARAM_STR);
$stmt->bindParam(25, $project_place, PDO::PARAM_STR);
$stmt->bindParam(26, $stag_id, PDO::PARAM_STR);
$stmt->bindParam(27, $strategy, PDO::PARAM_STR);
$stmt->bindParam(28, $project_condition, PDO::PARAM_STR);
$stmt->execute();

$project_oid = $conn->lastInsertId(); // last inserted ID
$project_oid_enc = base64_encode($project_oid);

// บันทึก Log
// $pact = "เพิ่มโครงการ";
// project_log($project_oid,$pact,$logged_user_id);


	$act_enc = base64_encode('edit');
	$msg = "success";
	echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);
		  

			
	
	
}else if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project_plan_main SET work_typeid = ?, expenses_group = ?, expenses_type = ?, project_name = ?,edit_date = ?,edit_users = ?,bureau_id = ? ,project_type = ?,project_startdate = ? , project_enddate = ? , mission = ?,budget = ? , plan_typeid = ?,remark = ?,project_startmonth = ?,project_startweek = ? ,project_endmonth = ?,project_endweek = ? ,project_priority = ?,project_activity = ?,project_place = ?,stag_id = ?,strategy = ? , project_condition = ?  WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $worktype, PDO::PARAM_STR);
	$stmt->bindParam(2, $expenses_group, PDO::PARAM_STR);
	$stmt->bindParam(3, $expenses_type, PDO::PARAM_STR);
	$stmt->bindParam(4, $project_name, PDO::PARAM_STR);
	$stmt->bindParam(5, $now, PDO::PARAM_STR);
	$stmt->bindParam(6, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(7, $bureau, PDO::PARAM_STR);
	$stmt->bindParam(8, $project_type, PDO::PARAM_STR);
	$stmt->bindParam(9, $projectstartdate, PDO::PARAM_STR);
	$stmt->bindParam(10, $projectenddate, PDO::PARAM_STR);
	$stmt->bindParam(11, $mission, PDO::PARAM_STR);
	$stmt->bindParam(12, $budget, PDO::PARAM_STR);
	$stmt->bindParam(13, $plan_typeid, PDO::PARAM_STR);
	$stmt->bindParam(14, $remark, PDO::PARAM_STR);
	$stmt->bindParam(15, $project_startmonth, PDO::PARAM_STR);
	$stmt->bindParam(16, $project_startweek, PDO::PARAM_STR);
	$stmt->bindParam(17, $project_endmonth, PDO::PARAM_STR);
	$stmt->bindParam(18, $project_endweek, PDO::PARAM_STR);
	$stmt->bindParam(19, $project_priority, PDO::PARAM_STR);
	$stmt->bindParam(20, $project_activity, PDO::PARAM_STR);
	$stmt->bindParam(21, $project_place, PDO::PARAM_STR);
	$stmt->bindParam(22, $stag_id, PDO::PARAM_STR);
	$stmt->bindParam(23, $strategy, PDO::PARAM_STR);
	$stmt->bindParam(24, $project_condition, PDO::PARAM_STR);
	$stmt->bindParam(25, $projectid, PDO::PARAM_INT);
	$stmt->execute();



	$project_oid_enc = base64_encode($projectid);

	// บันทึก Log
	// $pact = "แก้ไขโครงการ";
	// project_log($projectid,$pact,$logged_user_id);



	$act_enc = base64_encode('edit');
	$msg = "success";
	echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


