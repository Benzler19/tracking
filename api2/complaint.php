<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('DB_HOST', 'aksjdlkajskld'); 
define('DB_PORT', 3306); 
define('DB_USER', 'koratapp_db');
define('DB_PASS', 'Jw5Aer4K'); 
define('DB_NAME', 'koratapp_db');
define('DB_PREFIX', ''); 
define('DB_CHARSET', 'utf8'); 
define('DB_COLLATE', 'utf8_general_ci'); 

//---------------------------

$dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET.";port=".DB_PORT;
$opt = [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => false,
		PDO::ATTR_PERSISTENT => true,
];

try {	
	$conn = new PDO($dsn, DB_USER, DB_PASS, $opt);
}catch (PDOException $e) {
    print "Error! " . $e->getMessage() . "<br/>";
    die();
}

header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


$_data_1 = $_POST['fname'];
$_data_2 = $_POST['telephone'];
$_data_3 = $_POST['cid'];
$_data_4 = $_POST["title"];
$_data_5 = $_POST['detail'];
$_data_6 = $_POST['latitude'];
if($_data_6 == ""){
    $_data_6 = 0.000000;
}
$_data_7 = $_POST['longitude'];
if($_data_7 == ""){
    $_data_7 = 0.000000;
}

$_data_8 = $_POST['img'];

$_orgid = 1;
$_flag = 1;
$_status = 1;
$_datenow = date("Y-m-d H:i:s");


$query = "INSERT INTO complaint (org_id,complaint_title,complaint_username,complaint_cid,complaint_telephone,complaint_detail,latitude,longitude,flag,add_date,complaint_status) VALUES (?,?,?,?,?,?,?,?,?,?,?)"; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $_orgid, PDO::PARAM_STR);
$stmt->bindParam(2, $_data_4, PDO::PARAM_STR);
$stmt->bindParam(3, $_data_1, PDO::PARAM_STR);
$stmt->bindParam(4, $_data_3, PDO::PARAM_STR);
$stmt->bindParam(5, $_data_2, PDO::PARAM_STR);
$stmt->bindParam(6, $_data_5, PDO::PARAM_STR);
$stmt->bindParam(7, $_data_6, PDO::PARAM_STR);
$stmt->bindParam(8, $_data_7, PDO::PARAM_STR);
$stmt->bindParam(9, $_flag, PDO::PARAM_STR);
$stmt->bindParam(10, $_datenow, PDO::PARAM_STR);
$stmt->bindParam(11, $_status, PDO::PARAM_STR);
$stmt->execute();
$lastid = $conn->lastInsertId(); // last inserted ID

$query = "INSERT INTO complaint_images (complaint_id,file_data,flag,add_date) VALUES (?,?,?,?)"; 
$stmt = $conn->prepare($query);
$stmt->bindParam(1, $lastid, PDO::PARAM_STR);
$stmt->bindParam(2, $_data_8);
$stmt->bindParam(3, $_flag, PDO::PARAM_STR);
$stmt->bindParam(4, $_datenow, PDO::PARAM_STR);
$stmt->execute();


$rsp["error"] = false;
$rsp['message'] = "success";

echo json_encode($rsp);