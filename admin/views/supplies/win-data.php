<?php
session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$projectid_enc = base64_encode($projectid);

$stmt_data = $conn->prepare("SELECT * FROM ".DB_PREFIX."project p 
WHERE p.flag = '1' AND  p.project_id = '$projectid' ");
$stmt_data->execute();
//$numb_rows = $stmt_data->rowCount();
$row_data = $stmt_data->fetch(PDO::FETCH_ASSOC);

?>

<div class="form-group row">
            <div class="col-lg-12">
				<label>ผู้ชนะ</label>
				<?php 
                $purchase_winname = $row_data['purchase_winname'];

                $sql_win = "SELECT * FROM company_main WHERE comp_id = '$purchase_winname' ";
                $stmt_win = $conn->prepare ($sql_win);
                $stmt_win->execute();	
                $row_w = $stmt_win->fetch(PDO::FETCH_ASSOC);

                $winname = $row_w['comp_name'];
                
                ?>

            <input type="text" class="form-control"  name="winname" id="winname" placeholder="ผู้ชนะ" value="<?php echo $winname;?>" disabled />
				
			</div>
            </div>