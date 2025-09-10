<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";
include_once "../core/functions.php";

$cid = filter_input(INPUT_POST, 'cid', FILTER_SANITIZE_STRING);
$checkdate= filter_input(INPUT_POST, 'checkdate', FILTER_SANITIZE_STRING);


$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);
$check1 = filter_input(INPUT_POST, 'check1', FILTER_SANITIZE_STRING);
$check2 = filter_input(INPUT_POST, 'check2', FILTER_SANITIZE_STRING);
$check3 = filter_input(INPUT_POST, 'check3', FILTER_SANITIZE_STRING);
$check4 = filter_input(INPUT_POST, 'check4', FILTER_SANITIZE_STRING);
$check5 = filter_input(INPUT_POST, 'check5', FILTER_SANITIZE_STRING);
$check6 = filter_input(INPUT_POST, 'check6', FILTER_SANITIZE_STRING);
$check7 = filter_input(INPUT_POST, 'check7', FILTER_SANITIZE_STRING);
$check8 = filter_input(INPUT_POST, 'check8', FILTER_SANITIZE_STRING);
$check9 = filter_input(INPUT_POST, 'check9', FILTER_SANITIZE_STRING);
$check10 = filter_input(INPUT_POST, 'check10', FILTER_SANITIZE_STRING);
$check10_year = filter_input(INPUT_POST, 'check10_year', FILTER_SANITIZE_STRING);
$flag = '1';
$now = date("Y-m-d H:i:s");
$checktype = '2'; // โดยเจ้าหน้าที่

// ถ้าผิดปกติ 1 อย่าง
if(($check1 == '1') OR ($check2 == '1') OR ($check3 == '1') OR ($check4 == '1') OR ($check5 == '1') OR ($check6 == '1') OR ($check7 == '1') OR ($check8 == '1') OR ($check9 == '1') OR ($check10 == '1')){

  $risk = "risk";

}
// เช็คซ้ำ
//$query = "SELECT line_id FROM api_geolocation_users WHERE line_id = ? LIMIT 1";
/*$query = "SELECT line_id FROM breast_risk WHERE cid = ? AND checkdate = ? AND flag = '1' LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $cid);
$stmt->bindParam(2, $checkdate);
$stmt->execute();
$exist_user = $stmt->rowCount(); */
// ซ้ำ
/*if($exist_user==1){
  $msg->message = "dup";
  $msg->error = "ลงทะเบียนซ้ำ";
  $msg = "dup";
  echo json_encode(['code'=>405, 'msg'=>$msg]);
}else{*/

$sql = "INSERT INTO cervix_risk (risk_id,cid,line_id,checkdate, risk1,risk2,risk3,risk4,risk5,risk6,risk7,risk8,risk9,flag,add_date,checktype,risk10,risk10_year) VALUES (NULL,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt= $conn->prepare($sql);
$res = $stmt->execute([$cid, $lineid,$checkdate, $check1, $check2, $check3, $check4, $check5, $check6,$check7,$check8,$check9,$flag,$now,$checktype,$check10,$check10_year]);

//$stmt_lastid = $conn->prepare ("SELECT MAX(risk_id) AS lastid FROM breast_risk ");
//$stmt_lastid->execute();
//$row_province = $stmt_lastid->fetch(PDO::FETCH_ASSOC);
//$lastid = $row_province["risk_id"];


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
$birth_year= filter_input(INPUT_POST, 'birth_year', FILTER_SANITIZE_STRING);
$member_status= filter_input(INPUT_POST, 'member_status', FILTER_SANITIZE_STRING);


$query = "SELECT cid FROM member WHERE cid = ? AND flag = '1' LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $cid);
$stmt->execute();
$exist_user = $stmt->rowCount();
// ซ้ำ
if($exist_user==1){
// update
}else{
// insert new member
$sql = "INSERT INTO member (id,line_id, line_name, line_image, line_access_token, line_utou_id, line_room_id, line_group_id
,province,fname,lname,cid,telephone,birth,sex,house,community,road,village,tambon,ampur,changwat,education,educationname,reason,reasonother,member_status,club_type,flag,add_date,birth_year) VALUES (NULL,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'1',NOW(),?)";

$stmt= $conn->prepare($sql);
$res = $stmt->execute([$lineid, $linename, $lineprofile, $linetoken, $lineutouid, $lineroomid, $linegroupid,$province,$fname,$lname,$cid,$telephone,$birthdate_ymd,$sex,$house,$community,$road,$village,$tambon,$ampur,$changwat,$education,$educationname,$reason,$reasonother,$member_status,$club_type,$birth_year]);

}


      if (!$res) {
        $msg = "error";
        echo json_encode(['code'=>404, 'msg'=>$sql]);
      }else{ 
        $msg = "success";
        echo json_encode(['code'=>200, 'msg'=>$risk]);
      }

//}