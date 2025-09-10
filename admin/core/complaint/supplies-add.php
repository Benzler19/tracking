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
$file_type = filter_input(INPUT_POST, 'files_type');

$flag = '1';
$now = date("Y-m-d H:i:s");


if($act == 'edit'){


	$query = "UPDATE ".DB_PREFIX."project SET purchase_type = ?, purchase_winprice = ?,edit_date = ?,edit_users = ? WHERE project_id = ? LIMIT 1"; 
	$stmt = $conn->prepare($query);
    $stmt->bindParam(1, $purchase_type, PDO::PARAM_STR);
	$stmt->bindParam(2, $purchase_winprice, PDO::PARAM_STR);
	$stmt->bindParam(3, $now, PDO::PARAM_STR);
	$stmt->bindParam(4, $logged_user_id, PDO::PARAM_STR);
	$stmt->bindParam(5, $projectid, PDO::PARAM_INT);
	$stmt->execute();

	$project_oid_enc = base64_encode($projectid);


    //$file_type = 'tor'; // ประเภทไฟล์ tor

    for($f=0;$f<count($_FILES["files"]);$f++){
        
        $f_name = $_FILES['files']['name'][$f];
        $f_ext = strtolower(substr(strrchr($f_name, '.'), 1));
        $f_size = $_FILES['files']['size'][$f];
    
        $file_code = random_code();
        $file_name_new = $file_code."-".$_FILES['files']['name'][$f];
    
        $file_name_new = RewriteFile($file_name_new); 
        if (($f_ext == "jpg") && ($f_ext == "jpeg") && ($f_ext == "gif") && ($f_ext == "png")) 
        {
    
            move_uploaded_file($_FILES["files"]["tmp_name"], "../../uploads/temp/".$file_name_new);
    
    
        // create big image
        $resizeObj = new resize("../../uploads/temp/".$file_name_new); 
        $resizeObj -> resizeImage(1080, 900, 'auto'); // (options: exact, portrait, landscape, auto, crop) 
        $resizeObj -> saveImage("../../uploads/healthcare/".$file_name_new);
        
        @unlink ("../../uploads/temp/".$file_name_new);
    
        }else{
            move_uploaded_file($_FILES["files"]["tmp_name"][$f], "../../uploads/purchase/".$file_name_new);
    
        }
    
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


