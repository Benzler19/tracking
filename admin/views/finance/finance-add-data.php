<?php
session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$projectid_enc = base64_encode($projectid);


$conditions = " AND u.tranid = '$repairid' ";
$stmt_data = $conn->prepare("SELECT ps.*,s.m_title
FROM ".DB_PREFIX."project_payment ps 
LEFT JOIN ".DB_PREFIX."cpayment_type s ON ps.payment_method = s.m_id
WHERE ps.flag = '1' AND ps.project_id = '$projectid'  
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
                <th>ประเภทการจ่าย</th>
                <th>จำนวนเงิน</th>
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
            $oid = $row['payment_id'];
            $oid_enc = base64_encode($oid);
            $payment_date = date_db_2form($row['payment_date']);
            $payment_remark = $row['payment_remark'];
            $payment_amount = $row['payment_amount'];
            $payment_amount = number_format($payment_amount,2,".",",");
            $m_title = $row['m_title'];
            $flag = $row['flag'];
            

?>

            <tr>
                <td class="text-center" width="20px"><?php echo $i; ?></td>

                <td><?php echo $payment_date; ?></td>
                <td><?php echo $m_title; ?></td>
                <td class="text-right"><?php echo $payment_amount; ?></td>
                <td><?php echo $payment_remark; ?></td>
                <td class="text-center">
                <a href="#" class="navi-link" title="ยกเลิกรายการ" onclick='confirm_payment_delete(<?php echo $oid; ?>)'>
                                                <span class="navi-icon"><i class="fas fa-trash text-danger"></i></span>
                                            </a>

                <?php if($flag == '99'){ ?>
                    <!--begin::Dropdown-->
                    <div class="dropdown">
                        <a href="#" class="btn btn-clean btn-icon" data-toggle="dropdown">
                            <i class="ki ki-bold-more-hor font-size-md"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                           
                            <ul class="navi navi-hover py-1">

                              

                                <li class="navi-item">
                                    <a href="#" class="navi-link" onclick='confirm_payment_delete(<?php echo $oid; ?>)'>
                                        <span class="navi-icon"><i class="fas fa-trash"></i></span>
                                        <span class="navi-text">ยกเลิกรายการ</span>
                                    </a>
                                </li>
                            </ul>
                           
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