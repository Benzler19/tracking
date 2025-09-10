<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";



$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$cid= filter_input(INPUT_POST, 'cid', FILTER_SANITIZE_STRING);
$telephone= filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_STRING);
$hospcode = filter_input(INPUT_POST, 'hospcode', FILTER_SANITIZE_STRING);
$changwat = filter_input(INPUT_POST, 'changwat', FILTER_SANITIZE_STRING);
$ampur = filter_input(INPUT_POST, 'ampur', FILTER_SANITIZE_STRING);

$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);
$linename= filter_input(INPUT_POST, 'linename', FILTER_SANITIZE_STRING);
$lineprofile= filter_input(INPUT_POST, 'lineprofile', FILTER_SANITIZE_STRING);
$linetoken = filter_input(INPUT_POST, 'linetoken', FILTER_SANITIZE_STRING);
$lineutouid = filter_input(INPUT_POST, 'lineutouid', FILTER_SANITIZE_STRING);
$lineroomid= filter_input(INPUT_POST, 'lineroomid', FILTER_SANITIZE_STRING);
$linegroupid= filter_input(INPUT_POST, 'linegroupid', FILTER_SANITIZE_STRING);

// เช็คซ้ำ
$query = "SELECT line_id FROM ".DB_PREFIX."users WHERE line_id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $lineid);
$stmt->execute();
$exist_user = $stmt->rowCount();
// ซ้ำ
if($exist_user==1){
  $msg->message = "dup";
  $msg->error = "ลงทะเบียนซ้ำ";
  $msg = "dup";
  echo json_encode(['code'=>404, 'msg'=>$msg, 'lastid'=>$last_id, 'poid'=>$poid]);
}else{

	//$txt = "มีการสมัครใช้งาน Line Bangklam DG ตรวจสอบข้อมูล : http://www.bangklamsso.com/bangklamis/";
	//$line_notify_key = $cfg_line_api_key; // line api key
	//$line_notify = line_text($txt,$line_notify_key);
  

  $sql = "INSERT INTO ".DB_PREFIX."users (line_id, line_name, line_image, line_access_token, line_utou_id, line_room_id, line_group_id, name, cid, telephone, hospcode, addwhen, is_approve,provcode,distcode) "
  ." VALUES "
  ." (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(),'1',?,?)";

  $stmt= $conn->prepare($sql);
  $res = $stmt->execute([$lineid, $linename, $lineprofile, $linetoken, $lineutouid, $lineroomid, $linegroupid, $name, $cid, $telephone, $hospcode,$changwat,$ampur]);

  

  if (!$res) {
    $msg->message = "error";
    $msg->error = $conn->errorInfo();
    //echo json_encode($msg);
    $msg = "error";
    echo json_encode(['code'=>404, 'msg'=>$msg, 'lastid'=>$last_id, 'poid'=>$poid]);
  }else{
    $msg->message = "added";
    $msg->error = "";

    $msg = "success";
    echo json_encode(['code'=>200, 'msg'=>$msg, 'lastid'=>$last_id, 'poid'=>$poid]);

  }

}



//echo json_encode($msg);


