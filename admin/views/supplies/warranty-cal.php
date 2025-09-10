<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";


$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$returnday = filter_input(INPUT_POST, 'days', FILTER_SANITIZE_STRING);
$servicedate = filter_input(INPUT_POST, 'dateStr', FILTER_SANITIZE_STRING); // วันที่เริ่มสัญญา
if($servicedate != ""){
    $servicedate = date_saveto_db($servicedate);
}else{
    $servicedate = "";
}

if($returnday != ""){

    if($servicedate != ""){
        $returndate = date('Y-m-d',strtotime($servicedate ."+".$returnday." years")); // 
        $returndate = date_db_2form($returndate);
    }else{
        $returndate = "00/00/0000";
    }

}else{
    $returndate = "00/00/0000";
}


echo json_encode(['code'=>200, 'msg'=>$exist_person,'returndate'=>$returndate]);

?>