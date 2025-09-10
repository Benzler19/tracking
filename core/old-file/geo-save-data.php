<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";

$homeno = filter_input(INPUT_POST, 'homeno', FILTER_SANITIZE_STRING);
$mooid= filter_input(INPUT_POST, 'mooid', FILTER_SANITIZE_STRING);
$mooid = str_pad($mooid, 2, "0", STR_PAD_LEFT);
$tambonid= filter_input(INPUT_POST, 'tambonid', FILTER_SANITIZE_STRING);
$lat= filter_input(INPUT_POST, 'lat', FILTER_SANITIZE_STRING);
$lng = filter_input(INPUT_POST, 'lng', FILTER_SANITIZE_STRING);
$zoom = filter_input(INPUT_POST, 'zoom', FILTER_SANITIZE_STRING);
$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);

// เช็คลงทะเบียน
$query = "SELECT line_id FROM ".DB_PREFIX."users WHERE line_id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $lineid);
$stmt->execute();
$exist_user = $stmt->rowCount();
// มีแล้ว
if($exist_user==1){
  $sql = "INSERT INTO ".DB_PREFIX."data (id, line_id, home, moo, tambon, lat, lng, zoom, addwhen,flag)"
  ." VALUES "
  ." (NULL, ?, ?, ?, ?, ?, ?, ?, NOW(),'1')";

  $stmt= $conn->prepare($sql);
  $s = $stmt->execute([$lineid, $homeno, $mooid, $tambonid, $lat, $lng, $zoom]);

  $sql_lastid = "SELECT MAX(id) AS lastid FROM  ".DB_PREFIX."data ";
  $stmt_lastid = $conn->prepare($sql_lastid);
  $stmt_lastid->execute();

  $row = $stmt_lastid->fetch(PDO::FETCH_ASSOC);
  $lastid = $row['lastid']; // last id insert


  $tambon = substr($tambonid,4,2); // ตำบล 2 หลัก
  $ampur = substr($tambonid,2,2); // อำเภอ 2 หลัก
  $changwat = substr($tambonid,0,2); // จังหวัด 2 หลัก
  
  // เช็คมีข้อมูลที่อยู่ไหม
  $query_chk = "SELECT oid FROM person_dengue WHERE house = ? AND village = ? AND  tambon = ? AND ampur = ? AND changwat = ?  LIMIT 1";
  $stmt_chk = $conn->prepare($query_chk);
  $stmt_chk->execute([$homeno, $mooid, $tambon, $ampur, $changwat]);
  $row = $stmt_chk->fetch(PDO::FETCH_ASSOC);
  $exist_data = $row['oid'];



  if($exist_data != ''){

    $sql = "UPDATE  person_dengue  SET latitude = ? ,longitude = ? WHERE house = ? AND village = ? AND  tambon = ? AND ampur = ? AND changwat = ?  ";
    $stmt= $conn->prepare($sql);
    $res_update = $stmt->execute([$lat, $lng, $homeno, $mooid, $tambon, $ampur, $changwat]);

    

    $sql_update = "UPDATE  ".DB_PREFIX."data  SET flag = '2'  WHERE id = ? AND  home = ? AND moo = ? AND tambon = ?  LIMIT 1 ";
    $stmt_update= $conn->prepare($sql_update);
    $success_update = $stmt_update->execute([$lastid,$homeno,$mooid,$tambonid]);


  }else{


    $sql_update = "UPDATE  ".DB_PREFIX."data  SET flag = '0'  WHERE id = ? AND  home = ? AND moo = ? AND tambon = ?   LIMIT 1 ";
    $stmt_update= $conn->prepare($sql_update);
    $success_update = $stmt_update->execute([$lastid,$homeno,$mooid,$tambonid]);
    

  }



  $msg = "";
  if (!$s) {
    $msg->message = "error";
    $msg->error = $conn->errorInfo();
  }else{
    $msg->message = "added";
    $msg->error = $exist_data;
  }
}else{
  $msg->message = "nouser";
  $msg->error = "ยังไม่ลงทะเบียน";
}



echo json_encode($msg);


