<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";


$changwatcode = filter_input(INPUT_POST, 'changwatcode', FILTER_SANITIZE_STRING);  // รหัสจังหวัด 2 หลัก
$ampurcode = filter_input(INPUT_POST, 'ampurcode', FILTER_SANITIZE_STRING); // รหัสอำเภอ 2 หลัก



$stmt_data = $conn->prepare ("SELECT hoscode, REPLACE(hosname,'โรงพยาบาลส่งเสริมสุขภาพตำบล','รพ.สต.') as hosname 
FROM chospital WHERE provcode = '$changwatcode' AND distcode = '$ampurcode'  and hostype in (01,02,18,05,06,07,13,08)  ");
$stmt_data->execute();
                
?>
<!--<option value="0">ไม่ระบุ</option>-->    
<option value="">- เลือก -<?php //echo $changwatcode.$ampurcode;?></option>
<?php
            $r = 1;
            while ($row = $stmt_data->fetch(PDO::FETCH_ASSOC))
            {
                $hospcode_id = $row['hoscode'];
                $hospcode_name = $row['hosname'];
                 ?>
                <option value="<?php echo $hospcode_id;?>"><?php echo $hospcode_name;?></option>     
            <?php 
        $r++;
        } ?>

