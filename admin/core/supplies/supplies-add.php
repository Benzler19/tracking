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

// $receivedate = filter_input(INPUT_POST, 'receivedate', FILTER_SANITIZE_STRING);
// $receivedate = date_saveto_db($receivedate);
$purchase_winprice = filter_input(INPUT_POST, 'purchase_winprice', FILTER_SANITIZE_STRING);
if($purchase_winprice == ""){
    $purchase_winprice = '0.00';
}
//$purchase_winname = filter_input(INPUT_POST, 'purchase_winname');
$purchase_type = filter_input(INPUT_POST, 'purchase_type');
//$file_type = filter_input(INPUT_POST, 'files_type');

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

$warranty_expire = filter_input(INPUT_POST, 'warranty_expire', FILTER_SANITIZE_STRING);
if($warranty_expire == ''){
    $warranty_expire = NULL;
}else if($warranty_expire == '00/00/0000'){
    $warranty_expire = NULL;
}else{
    $warranty_expire = date_saveto_db($warranty_expire);
}

$warranty = filter_input(INPUT_POST, 'warranty', FILTER_SANITIZE_STRING);
$egp_code = filter_input(INPUT_POST, 'egp_code', FILTER_SANITIZE_STRING);
$contract_number = filter_input(INPUT_POST, 'contract_number', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET purchase_type = ?, purchase_winprice = ?,edit_date = ?,edit_users = ?,contract_startdate = ?, contract_enddate = ?, contract_checkdate = ?, contract_receivedate = ?, contract_boarddate = ?,contract_numdate = ?,warranty =? ,warranty_expire = ?,egp_code = ?,contract_number = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
    $stmt->bindParam(1, $purchase_type, PDO::PARAM_STR);
	$stmt->bindParam(2, $purchase_winprice, PDO::PARAM_STR);
	$stmt->bindParam(3, $now, PDO::PARAM_STR);
	$stmt->bindParam(4, $logged_user_id, PDO::PARAM_STR);
    $stmt->bindParam(5, $contractstartdate, PDO::PARAM_STR);
    $stmt->bindParam(6, $contractenddate, PDO::PARAM_STR);
    $stmt->bindParam(7, $contractcheckdate, PDO::PARAM_STR);
    $stmt->bindParam(8, $contractreceivedate, PDO::PARAM_STR);
    $stmt->bindParam(9, $contractboarddate, PDO::PARAM_STR);
    $stmt->bindParam(10, $contractnumdate, PDO::PARAM_STR);
    $stmt->bindParam(11, $warranty, PDO::PARAM_STR);
    $stmt->bindParam(12, $warranty_expire, PDO::PARAM_STR);
    $stmt->bindParam(13, $egp_code, PDO::PARAM_STR);
    $stmt->bindParam(14, $contract_number, PDO::PARAM_STR);
	$stmt->bindParam(15, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);

    // บันทึก Log
	$pact = "บันทึกข้อมูลจัดหาพัสดุ";
	project_log($projectid,$pact,$logged_user_id);


    // ราคากลาง;
    for($f=0;$f<count($_FILES["files_pricecenter"]);$f++){
        $file_type = 'pricecenter';
        $f_name = $_FILES['files_pricecenter']['name'][$f];
        $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
        $f_size = $_FILES['files_pricecenter']['size'][$f];
    
        $file_code = random_code();
        $file_name_new = $file_code."-".$_FILES['files_pricecenter']['name'][$f];
    
        $file_name_new = RewriteFile($file_name_new); 
    
        move_uploaded_file($_FILES["files_pricecenter"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);
    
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

// tor;
for($f=0;$f<count($_FILES["files_tor"]);$f++){
        $file_type = 'tor';
        $f_name = $_FILES['files_tor']['name'][$f];
        $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
        $f_size = $_FILES['files_tor']['size'][$f];

        $file_code = random_code();
        $file_name_new = $file_code."-".$_FILES['files_tor']['name'][$f];

        $file_name_new = RewriteFile($file_name_new); 

        move_uploaded_file($_FILES["files_tor"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);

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


// ประกาศรายชื่อผู้เสนอราคา;
for($f=0;$f<count($_FILES["files_supplies"]);$f++){
    $file_type = 'supplies';
    $f_name = $_FILES['files_supplies']['name'][$f];
    $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
    $f_size = $_FILES['files_supplies']['size'][$f];

    $file_code = random_code();
    $file_name_new = $file_code."-".$_FILES['files_supplies']['name'][$f];

    $file_name_new = RewriteFile($file_name_new); 

    move_uploaded_file($_FILES["files_supplies"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);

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


// ประกาศรายชื่อผู้ชนะ;
for($f=0;$f<count($_FILES["files_win"]);$f++){
    $file_type = 'win';
    $f_name = $_FILES['files_win']['name'][$f];
    $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
    $f_size = $_FILES['files_win']['size'][$f];

    $file_code = random_code();
    $file_name_new = $file_code."-".$_FILES['files_win']['name'][$f];

    $file_name_new = RewriteFile($file_name_new); 

    move_uploaded_file($_FILES["files_win"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);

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


// สัญญาลงนามแล้ว;
for($f=0;$f<count($_FILES["files_contract"]);$f++){
    $file_type = 'contract';
    $f_name = $_FILES['files_contract']['name'][$f];
    $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
    $f_size = $_FILES['files_contract']['size'][$f];

    $file_code = random_code();
    $file_name_new = $file_code."-".$_FILES['files_contract']['name'][$f];

    $file_name_new = RewriteFile($file_name_new); 

    move_uploaded_file($_FILES["files_contract"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);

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


// หนังสือส่งมอบงาน;
for($f=0;$f<count($_FILES["files_sendto"]);$f++){
    $file_type = 'sendto';
    $f_name = $_FILES['files_sendto']['name'][$f];
    $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
    $f_size = $_FILES['files_sendto']['size'][$f];

    $file_code = random_code();
    $file_name_new = $file_code."-".$_FILES['files_sendto']['name'][$f];

    $file_name_new = RewriteFile($file_name_new); 

    move_uploaded_file($_FILES["files_sendto"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);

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


