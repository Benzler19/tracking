<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header('Content-Type: application/json');

include_once "../config/config.php";
include_once "../config/database.php";

$lineid = filter_input(INPUT_POST, 'lineid', FILTER_SANITIZE_STRING);  // 

$stmt_data = $conn->prepare ("SELECT line_id,provcode,distcode,hospcode 
FROM api_geolocation_users 
WHERE line_id = '$lineid'");
$stmt_data->execute();
$row = $stmt_data->fetch(PDO::FETCH_ASSOC);
$provcode = $row['provcode'];

$distcode = $row['distcode'];
$ampurcodefull = $provcode.$distcode;


$stmt_data = $conn->prepare ("SELECT * FROM ctambon WHERE ampurcode = '$ampurcodefull' ORDER BY tamboncode ");
$stmt_data->execute();
                
?>
<!--<option value="0">ไม่ระบุ</option>-->    
<option value="">- เลือก -</option>
<?php
            $r = 1;
            while ($row = $stmt_data->fetch(PDO::FETCH_ASSOC))
            {
                $tamboncodefull = $row['tamboncodefull'];
                $tambonname = $row['tambonname'];
                 ?>
                <option value="<?php echo $tamboncodefull;?>"><?php echo $tambonname;?></option>     
            <?php 
        $r++;
        } ?>


