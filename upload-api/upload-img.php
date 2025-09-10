<?php 
header('Access-Control-Allow-Origin: *');
if(!isset($_FILES['file'])){
    $return['status'] = 'Fail';
    echo json_encode($return);
    die();
}

$path = '../uploads/';
if (!file_exists($path)) {
    mkdir($path, 0777, true);
}


$originalName = $_FILES['file']['name'];
$ext = '.'.pathinfo($originalName, PATHINFO_EXTENSION);
$t=time();
$generatedName = md5($t.$originalName).$ext;
$filePath = $path.$generatedName;
if (move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
    echo json_encode(array(
        'result' => 'success',
        'filename' => $generatedName,
        'status' => true,
    ));
}
die();
?>