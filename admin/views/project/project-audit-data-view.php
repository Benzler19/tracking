<?php
session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$projectid_enc = base64_encode($projectid);


$conditions = " AND u.tranid = '$repairid' ";
$stmt_data = $conn->prepare("SELECT ps.*,s.sts_name
FROM ".DB_PREFIX."project_status ps 
LEFT JOIN ".DB_PREFIX."cproject_status s ON ps.status_id = s.sts_id
WHERE ps.flag = '1' AND ps.project_id = '$projectid' ORDER BY ps.status_numb ASC 
$max");
$stmt_data->execute();
$numb_rows = $stmt_data->rowCount();


?>


<div class="table-responsive">
    <table class="table table-hover table-strip" id="tbData" style="margin-top: 13px !important">
        <thead>
            <tr>
                <th class="text-center">ลำดับ</th>
                <th>วันที่</th>
                <th>ดำเนินการ</th>
                <th>เพิ่มเติม</th>
          
            </tr>
        </thead>
        <tbody>

            <?php
    if ($numb_rows > 0) {
        $i = 0;
        while ($row = $stmt_data->fetch(PDO::FETCH_ASSOC)) {
            ++$i;
            $oid = $row['oid'];
            $oid_enc = base64_encode($oid);
            $status_date = date_db_2form($row['status_date']);
            $status_numb = $row['status_numb'];
            $status_id = $row['status_id'];
            $status_remark = $row['status_remark'];
            $sts_name = $row['sts_name'];
            $flag = $row['flag'];
            

?>

            <tr>
                <td class="text-center" width="20px"><?php echo $status_numb; ?></td>

                <td><?php echo $status_date; ?></td>
                <td><?php echo $sts_name; ?></td>
                <td><?php echo $status_remark; ?></td>
                

            </tr>
            <?php //include 'modal-repair-edit-status.php'; ?>

            <?php
        } // end while
    } else {?>
            <tr>
                <td class="text-center" height="50px" colspan="8">ไม่มีข้อมูล</td>
            </tr>
            <?php }
            ?>

        </tbody>
    </table>
</div>