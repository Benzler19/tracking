<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";


$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$serviceid = filter_input(INPUT_POST, 'serviceid', FILTER_SANITIZE_STRING);
$personid = filter_input(INPUT_POST, 'personid', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");

$service_result = filter_input(INPUT_POST, 'service_result', FILTER_SANITIZE_STRING);
$servicenextdate = filter_input(INPUT_POST, 'servicenextdate', FILTER_SANITIZE_STRING);
$servicenextdate = date_saveto_db($servicenextdate);


$sql = "UPDATE ".DB_PREFIX."healthcare_main SET service_result = ? , service_nextdate = ? WHERE service_id = ? LIMIT 1"; 
$conn->prepare($sql)->execute([$service_result,$servicenextdate, $serviceid]);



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
        move_uploaded_file($_FILES["files"]["tmp_name"][$f], "../../uploads/healthcare/".$file_name_new);

    }

    if($f_name != ""){
    $query = "INSERT INTO ".DB_PREFIX."healthcare_files (file_id, service_id, file_oldname, file_name,file_ext,file_size,file_status) VALUES (NULL, ?, ?, ?, ?, ?, '1')"; 
    $stmt = $conn->prepare($query);
    $stmt->bindParam(1, $serviceid, PDO::PARAM_INT);
    $stmt->bindParam(2, $f_name, PDO::PARAM_STR);
    $stmt->bindParam(3, $file_name_new, PDO::PARAM_STR);
    $stmt->bindParam(4, $f_ext, PDO::PARAM_STR);
    $stmt->bindParam(5, $f_size, PDO::PARAM_INT);
    $stmt->execute();
    }



}


$act_enc = base64_encode('edit');
$service_oid_enc = base64_encode($serviceid);
$person_oid_enc = base64_encode($personid);
$msg = "success";
echo json_encode(['code'=>200, 'msg'=>$exist_person,'personid'=>$person_oid_enc,'serviceid'=>$service_oid_enc,'act'=>$act_enc,'servicetype'=>$service]);



?>


