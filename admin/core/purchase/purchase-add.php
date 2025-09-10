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
$purchase_pricecenter = filter_input(INPUT_POST, 'purchase_pricecenter', FILTER_SANITIZE_STRING);
if($purchase_pricecenter == ""){
    $purchase_pricecenter = '0.00';
}
$purchase_detail = filter_input(INPUT_POST, 'purchase_detail');
//$file_type = filter_input(INPUT_POST, 'files_type');

$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET purchase_pricecenter = ?, purchase_detail = ?,edit_date = ?,edit_users = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
	$stmt->bindParam(1, $purchase_pricecenter, PDO::PARAM_STR);
	$stmt->bindParam(2, $purchase_detail, PDO::PARAM_STR);
	$stmt->bindParam(3, $now, PDO::PARAM_STR);
	$stmt->bindParam(4, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(5, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);

    // บันทึก Log
	$pact = "บันทึกข้อมูลจัดซื้อจัดจ้าง";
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




			$act_enc = base64_encode('edit');
			$msg = "success";
			echo json_encode(['code'=>200, 'msg'=>$i,'projectid'=>$project_oid_enc,'act'=>$act_enc]);



}
			
			
			
			?>


