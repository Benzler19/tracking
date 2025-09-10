<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";


$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);  // 
//$ampurcode = filter_input(INPUT_POST, 'ampurcode', FILTER_SANITIZE_STRING); // รหัสอำเภอ 2 หลัก



$stmt_data = $conn->prepare ("SELECT line_id,provcode,distcode,hospcode 
FROM api_geolocation_users 
WHERE line_id = '$lineid'");
$stmt_data->execute();
$row = $stmt_data->fetch(PDO::FETCH_ASSOC);
$hospcode = $row['hospcode'];
$provcode = $row['provcode'];
$distcode = $row['distcode'];

$stmt_data_provcode = $conn->prepare ("SELECT changwatcode,changwatname 
FROM cchangwat 
WHERE changwatcode = '$provcode'");
$stmt_data_provcode->execute();
$row_p = $stmt_data_provcode->fetch(PDO::FETCH_ASSOC);
$changwatname = $row_p['changwatname'];


$stmt_data_distcode = $conn->prepare ("SELECT ampurcode,ampurname 
FROM campur 
WHERE changwatcode = '$provcode' AND ampurcode = '$distcode' ");
$stmt_data_distcode->execute();
$row_d = $stmt_data_distcode->fetch(PDO::FETCH_ASSOC);
$ampurname = $row_d['ampurname'];
                
?>
<input type="hidden" class="input" id="hospcode" name="hospcode" value="<?php echo $hospcode;?>">
<div class="field">
              <p class="control is-expanded">
<input type="text" class="input" id="ampurname" name="ampurname" value="<?php echo "อ.".$ampurname;?>" disabled="true">
</p>
            </div>
            <div class="field">
              <p class="control is-expanded">

<input type="text" class="input" id="changwatname" name="changwatname" value="<?php echo "จ.".$changwatname;?>" disabled="true">
</p>
            </div>

