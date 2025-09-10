<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";

$fname = filter_input(INPUT_POST, 'fname', FILTER_SANITIZE_STRING);
$lname = filter_input(INPUT_POST, 'lname', FILTER_SANITIZE_STRING);
$cid = filter_input(INPUT_POST, 'cid', FILTER_SANITIZE_STRING);
$sex = filter_input(INPUT_POST, 'sex', FILTER_SANITIZE_STRING);
$telephone= filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_STRING);
$birthdate= filter_input(INPUT_POST, 'birthdate', FILTER_SANITIZE_STRING);
$birthdate_ymd = (substr($birthdate,6,4)-543)."-".substr($birthdate,3,2)."-".substr($birthdate,0,2); // วันเกิด
$birthdate_ymd = "0000-00-00";

$house = filter_input(INPUT_POST, 'house', FILTER_SANITIZE_STRING);
$village = filter_input(INPUT_POST, 'village', FILTER_SANITIZE_STRING);
$road = filter_input(INPUT_POST, 'road', FILTER_SANITIZE_STRING);
$community = filter_input(INPUT_POST, 'community', FILTER_SANITIZE_STRING);
$changwat = filter_input(INPUT_POST, 'changwat', FILTER_SANITIZE_STRING);
$ampur = filter_input(INPUT_POST, 'ampur', FILTER_SANITIZE_STRING);
$tambon = filter_input(INPUT_POST, 'tambon', FILTER_SANITIZE_STRING);
$province = filter_input(INPUT_POST, 'province', FILTER_SANITIZE_STRING);
$education = filter_input(INPUT_POST, 'education', FILTER_SANITIZE_STRING);
$educationname = filter_input(INPUT_POST, 'educationname', FILTER_SANITIZE_STRING);
$reason = filter_input(INPUT_POST, 'reason', FILTER_SANITIZE_STRING);
$reasonother = filter_input(INPUT_POST, 'reasonother', FILTER_SANITIZE_STRING);

$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);
$linename= filter_input(INPUT_POST, 'linename', FILTER_SANITIZE_STRING);
$lineprofile= filter_input(INPUT_POST, 'lineprofile', FILTER_SANITIZE_STRING);
$linetoken = filter_input(INPUT_POST, 'linetoken', FILTER_SANITIZE_STRING);
$lineutouid = filter_input(INPUT_POST, 'lineutouid', FILTER_SANITIZE_STRING);
$lineroomid= filter_input(INPUT_POST, 'lineroomid', FILTER_SANITIZE_STRING);
$linegroupid= filter_input(INPUT_POST, 'linegroupid', FILTER_SANITIZE_STRING);

//$club_type= filter_input(INPUT_POST, 'club', FILTER_SANITIZE_STRING);
//$club_type = implode(",",$_POST['club']);
//$clubtype = explode(",",$club_type);


//$member_type = implode(",",$_POST['membertype']);
//$mtype = explode(",",$member_type);
$birth_year= filter_input(INPUT_POST, 'birth_year', FILTER_SANITIZE_STRING);
$member_status= filter_input(INPUT_POST, 'member_status', FILTER_SANITIZE_STRING);



// เช็คซ้ำ
//$query = "SELECT line_id FROM api_geolocation_users WHERE line_id = ? LIMIT 1";
$query = "SELECT line_id FROM member WHERE cid = ? AND flag = '1' LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $cid);
//$stmt->bindParam(2, $province);
$stmt->execute();
$exist_user = $stmt->rowCount();
// ซ้ำ
if($exist_user==1){
  $msg->message = "dup";
  $msg->error = "ลงทะเบียนซ้ำ";
  $msg = "dup";
  echo json_encode(['code'=>405, 'msg'=>$msg]);
}else{

/*$sql = "INSERT INTO test (ttt)  VALUES (?) ";

$stmt= $conn->prepare($sql);
$res = $stmt->execute([$fullname]); */

$sql = "INSERT INTO member (id,line_id, line_name, line_image, line_access_token, line_utou_id, line_room_id, line_group_id
,province,fname,lname,cid,telephone,birth,sex,house,community,road,village,tambon,ampur,changwat,education,educationname,reason,reasonother,member_status,club_type,flag,add_date,birth_year) VALUES (NULL,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'1',NOW(),?)";

$stmt= $conn->prepare($sql);
$res = $stmt->execute([$lineid, $linename, $lineprofile, $linetoken, $lineutouid, $lineroomid, $linegroupid,$province,$fname,$lname,$cid,$telephone,$birthdate_ymd,$sex,$house,$community,$road,$village,$tambon,$ampur,$changwat,$education,$educationname,$reason,$reasonother,$member_status,$club_type,$birth_year]);

$stmt_lastid = $conn->prepare ("SELECT MAX(id) AS lastid FROM member ");
$stmt_lastid->execute();
$row_province = $stmt_lastid->fetch(PDO::FETCH_ASSOC);
$lastid = $row_province["lastid"];



if (!$res) {
 
  $msg = "error";
  echo json_encode(['code'=>404, 'msg'=>$sql]);
}else{
  
  $msg = "success";
  echo json_encode(['code'=>200, 'msg'=>$membertype]);

}

}