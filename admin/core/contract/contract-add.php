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

$contractstartdate = filter_input(INPUT_POST, 'contractstartdate', FILTER_SANITIZE_STRING);
$contractstartdate = date_saveto_db($contractstartdate);
$contractenddate = filter_input(INPUT_POST, 'contractenddate', FILTER_SANITIZE_STRING);
$contractenddate = date_saveto_db($contractenddate);
$contractcheckdate = filter_input(INPUT_POST, 'contractcheckdate', FILTER_SANITIZE_STRING);
$contractcheckdate = date_saveto_db($contractcheckdate);
$contractreceivedate = filter_input(INPUT_POST, 'contractreceivedate', FILTER_SANITIZE_STRING);
$contractreceivedate = date_saveto_db($contractreceivedate);
$contractboarddate = filter_input(INPUT_POST, 'contractboarddate', FILTER_SANITIZE_STRING);
$contractboarddate = date_saveto_db($contractboarddate);
$contractnumdate = filter_input(INPUT_POST, 'contractnumdate', FILTER_SANITIZE_STRING);

$contractrealdate = filter_input(INPUT_POST, 'contractrealdate', FILTER_SANITIZE_STRING);
$contractrealdate = date_saveto_db($contractrealdate);


$fine_rate = filter_input(INPUT_POST, 'fine_rate', FILTER_SANITIZE_STRING);
if($fine_rate == ''){
    $fine_rate = 0;
}
$fine_day = filter_input(INPUT_POST, 'fine_day', FILTER_SANITIZE_STRING);
if($fine_day == ''){
    $fine_day = 0;
}
$fine_pay = filter_input(INPUT_POST, 'fine_pay', FILTER_SANITIZE_STRING);
if($fine_pay == ''){
    $fine_pay = 0;
}

if($fine_pay == 'NaN'){
    $fine_pay = 0;
}
$fine_status = filter_input(INPUT_POST, 'fine_status', FILTER_SANITIZE_STRING);
$fine_desc = filter_input(INPUT_POST, 'fine_desc', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	// $query = "UPDATE ".DB_PREFIX."project SET contract_startdate = ?, contract_enddate = ?, contract_checkdate = ?, contract_receivedate = ?, contract_boarddate = ?,edit_date = ?,edit_users = ? , contract_numdate = ? WHERE project_id = ? LIMIT 1"; 
	// $stmt = $conn->prepare($query);
    // $stmt->bindParam(1, $contractstartdate, PDO::PARAM_STR);
	// $stmt->bindParam(2, $contractenddate, PDO::PARAM_STR);
	// $stmt->bindParam(3, $contractcheckdate, PDO::PARAM_STR);
    // $stmt->bindParam(4, $contractreceivedate, PDO::PARAM_STR);
    // $stmt->bindParam(5, $contractboarddate, PDO::PARAM_STR);
	// $stmt->bindParam(6, $now, PDO::PARAM_STR);
	// $stmt->bindParam(7, $logged_user_id, PDO::PARAM_STR);
    // $stmt->bindParam(8, $contractnumdate, PDO::PARAM_STR);
	// $stmt->bindParam(9, $projectid, PDO::PARAM_INT);
	// $stmt->execute();


    $query = "UPDATE ".DB_PREFIX."project SET contract_boarddate = ?,edit_date = ?,edit_users = ? , fine_rate = ? , fine_day = ? , fine_pay = ? , fine_status = ? , fine_desc = ? , contract_realdate = ?  WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
    $stmt->bindParam(1, $contractboarddate, PDO::PARAM_STR);
	$stmt->bindParam(2, $now, PDO::PARAM_STR);
	$stmt->bindParam(3, $logged_user_id, PDO::PARAM_STR);
    $stmt->bindParam(4, $fine_rate, PDO::PARAM_STR);
    $stmt->bindParam(5, $fine_day, PDO::PARAM_STR);
    $stmt->bindParam(6, $fine_pay, PDO::PARAM_STR);
    $stmt->bindParam(7, $fine_status, PDO::PARAM_STR);
    $stmt->bindParam(8, $fine_desc, PDO::PARAM_STR);
    $stmt->bindParam(9, $contractrealdate, PDO::PARAM_STR);
	$stmt->bindParam(10, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);

     // บันทึก Log
	$pact = "บันทึกข้อมูลสัญญา/ตรวจรับ";
	project_log($projectid,$pact,$logged_user_id);


    // เอกสารตรวจรับงาน
    for($f=0;$f<count($_FILES["files_receive"]);$f++){
        $file_type = 'receive'; // เอกสารตรวจรับงาน
        $f_name = $_FILES['files_receive']['name'][$f];
        $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
        $f_size = $_FILES['files_receive']['size'][$f];
    
        $file_code = random_code();
        $file_name_new = $file_code."-".$_FILES['files_receive']['name'][$f];
    
        $file_name_new = RewriteFile($file_name_new); 
        
        move_uploaded_file($_FILES["files_receive"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);
    
        if($f_name != ""){
                $query = "INSERT INTO ".DB_PREFIX."project_files (file_id, project_id, file_oldname, file_name,file_ext,file_size,flag,file_type,add_date,add_users) VALUES (NULL, ?, ?, ?, ?, ?, '1',?,?,?)"; 
                $stmt = $conn->prepare($query);
                $stmt->bindParam(1, $projectid, PDO::PARAM_INT);
                $stmt->bindParam(2, $f_name, PDO::PARAM_STR);
                $stmt->bindParam(3, $file_name_new, PDO::PARAM_STR);
                $stmt->bindParam(4, $f_ext, PDO::PARAM_STR);
                $stmt->bindParam(5, $f_size, PDO::PARAM_INT);
                $stmt->bindParam(6, $file_type, PDO::PARAM_STR);
                $stmt->bindParam(7, $now, PDO::PARAM_STR);
                $stmt->bindParam(8, $logged_user_id, PDO::PARAM_STR);
                $stmt->execute();
        }
    }




			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


