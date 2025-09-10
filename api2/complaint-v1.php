<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

header("Content-Type: application/json");
header("Acess-Control-Allow-Origin: *");
header("Acess-Control-Allow-Methods: POST");
header("Acess-Control-Allow-Headers: Acess-Control-Allow-Headers,Content-Type,Acess-Control-Allow-Methods, Authorization");

// include database connection file
define('DB_HOST', '43.229.134.24'); 
define('DB_PORT', 3306); 
define('DB_USER', 'koratapp_db');
define('DB_PASS', 'Jw5Aer4K'); 
define('DB_NAME', 'koratapp_db');
define('DB_PREFIX', ''); 
define('DB_CHARSET', 'utf8'); 
define('DB_COLLATE', 'utf8_general_ci'); 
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
//

$data = json_decode(file_get_contents("php://input"), true); // collect input parameters and convert into readable format
	
$_data_1 = $_POST["fname"];
$_data_2 = $_POST["telephone"];
$_data_3 = $_POST["cid"];
$_data_4 = $_POST["title"];
$_data_5 = $_POST["detail"];
$_data_6 = $_POST["latitude"];
if($_data_6 == ""){
    $_data_6 = 0.000000;
}
$_data_7 = $_POST["longitude"];
if($_data_7 == ""){
    $_data_7 = 0.000000;
}

$fileName  =  $_FILES['img']['name'];
$tempPath  =  $_FILES['img']['tmp_name'];
$fileSize  =  $_FILES['img']['size'];

$_data_88 = $_POST["img2"];
		
if(empty($fileName))
{
	$errorMSG = json_encode(array("message" => "please select image", "status" => false));	
	echo $errorMSG;
}
else
{
	$upload_path = 'upload/'; // set upload folder path 
	
	$fileExt = strtolower(pathinfo($fileName,PATHINFO_EXTENSION)); // get image extension

    $new_filename = uniqid().".".$fileExt;
		
	// valid image extensions
	$valid_extensions = array('jpeg', 'jpg', 'png', 'gif'); 
					
	// allow valid image file formats
	if(in_array($fileExt, $valid_extensions))
	{				
		//check file not exist our upload folder path
		// if(!file_exists($upload_path . $fileName))
		if(!file_exists($upload_path . $new_filename))
		{
            $_data_8 = $new_filename;
			// check file size '20MB'
			if($fileSize < 20000000){
				// move_uploaded_file($tempPath, $upload_path . $fileName); // move file from system temporary path to our upload folder path 
				move_uploaded_file($tempPath, $upload_path . $new_filename); // move file from system temporary path to our upload folder path 
			}
			else{		
				$errorMSG = json_encode(array("message" => "Sorry, your file is too large, please upload 20 MB size", "status" => false));	
				echo $errorMSG;
			}
		}
		else
		{		
			$errorMSG = json_encode(array("message" => "Sorry, file already exists check upload folder", "status" => false));	
			echo $errorMSG;
		}
	}
	else
	{		
		$errorMSG = json_encode(array("message" => "Sorry, only JPG, JPEG, PNG & GIF files are allowed", "status" => false));	
		echo $errorMSG;		
	}
}
		
// if no error caused, continue ....
if(!isset($errorMSG)){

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
    $stmt->bindParam(2, $_data_88);
    $stmt->bindParam(3, $_flag, PDO::PARAM_STR);
    $stmt->bindParam(4, $_datenow, PDO::PARAM_STR);
    $stmt->execute();
	
	echo json_encode(array("message" => "Image Uploaded Successfully", "status" => true));	
}



?>