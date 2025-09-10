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
    <table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
        <thead>
            <tr>
                <th class="text-center">ลำดับ</th>
                <th>วันที่</th>
                <th>ดำเนินการ</th>
                <th>เพิ่มเติม</th>
                <th class="text-center">จัดการ</th>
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
                <td class="text-center">
                <?php if($flag == '1'){ ?>
                    <!--begin::Dropdown-->
                    <div class="dropdown">
                        <a href="#" class="btn btn-clean btn-icon" data-toggle="dropdown">
                            <i class="ki ki-bold-more-hor font-size-md"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                            <!--begin::Navigation-->
                            <ul class="navi navi-hover py-1">

                            <!-- <li class="navi-item">
                                    <a href="dashboard.php?module=finance&page=payment-invoice-print&repairid=<?php echo $repairid_enc;?>&personid=<?php echo $personid_enc;?>&id=<?php echo $oid_enc;?>&act=<?php echo base64_encode('view');?>" class="navi-link" >
                                        <span class="navi-icon"><i class="fas fa-print"></i></span>
                                        <span class="navi-text">พิมพ์ใบชำระเงิน</span>
                                    </a>
                                </li> -->

                                <li class="navi-item">
                                    <a href="#" class="navi-link" onclick="delAudit('<?php echo $oid; ?>','<?php echo $projectid; ?>')">
                                        <span class="navi-icon"><i class="fas fa-trash"></i></span>
                                        <span class="navi-text">ยกเลิกรายการ</span>
                                    </a>
                                </li>
                            </ul>
                            <!--end::Navigation-->
                        </div>
                    </div>
                    <!--end::Dropdown-->
                    <?php } ?>

                </td>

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