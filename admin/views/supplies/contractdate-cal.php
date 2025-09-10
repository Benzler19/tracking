<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../../core/config.php";
require_once ABSPATH."/checklogin.php";
require_once ABSPATH."/functions.php";


$act = filter_input(INPUT_POST, 'act', FILTER_SANITIZE_STRING);
$dstart = filter_input(INPUT_POST, 'dstart', FILTER_SANITIZE_STRING);
$dstart = date_saveto_db($dstart);
$dend = filter_input(INPUT_POST, 'dend', FILTER_SANITIZE_STRING);
$dend = date_saveto_db($dend);

// $returndate = date('Y-m-d',strtotime($servicedate ."+".$returnday." years")); // 

// $returndate = date_db_2form($returndate);

// $date1=date_create($dstart);
// $date2=date_create($dend);
// $diff=date_diff($date1,$date2);

// $diff->format('%d');

$start_date = strtotime($dstart);
$end_date = strtotime($dend);
$diff = (($end_date - $start_date)/60/60/24)+1;


echo json_encode(['code'=>200, 'msg'=>$exist_person,'returndate'=>$diff]);

?>