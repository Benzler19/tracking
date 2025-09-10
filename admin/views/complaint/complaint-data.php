<?php
session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$complaintid = filter_input(INPUT_POST, 'complaintid', FILTER_SANITIZE_STRING);
$complaintid_enc = base64_encode($complaintid);


$stmt_data = $conn->prepare("SELECT ca.*,cs.c_title
FROM ".DB_PREFIX."complaint_audit ca 
LEFT JOIN ".DB_PREFIX."ccomplaint_status cs ON ca.audit_status = cs.c_id
WHERE ca.flag = '1' AND ca.complaint_id = '$complaintid' ORDER BY ca.oid ASC   ");
$stmt_data->execute();
$numb_rows = $stmt_data->rowCount();


?>


<div class="table-responsive">
    <table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
        <thead>
            <tr>
                <th class="text-center">ครั้งที่</th>
                <th class="text-center">วันที่</th>
                <th class="text-center">ดำเนินการ</th>
                <th>รายละเอียด</th>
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

            $audit_date = date_db_2form($row['audit_date']);
            $c_title = $row['c_title'];
            $audit_desc = $row['audit_desc'];
            $flag = $row['flag'];

            

?>

            <tr>
                <td class="text-center" width="20px"><?php echo $i; ?></td>

                <td class="text-center"><?php echo $audit_date; ?></td>
                <td><?php echo $c_title; ?></td>
                <td ><?php echo $audit_desc; ?></td>
                <td class="text-center">
                <?php if($flag == '100'){ ?>
              
                    <div class="dropdown">
                        <a href="#" class="btn btn-clean btn-icon" data-toggle="dropdown">
                            <i class="ki ki-bold-more-hor font-size-md"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                     
                            <ul class="navi navi-hover py-1">

                   
                                <li class="navi-item">
                                    <a href="#" class="navi-link" onclick='delFiles(<?php echo $oid; ?>)'>
                                        <span class="navi-icon"><i class="fas fa-trash"></i></span>
                                        <span class="navi-text">ยกเลิกรายการ</span>
                                    </a>
                                </li>
                            </ul>
                     
                        </div>
                    </div>
              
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