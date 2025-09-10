<?php
session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$projectid_enc = base64_encode($projectid);


$conditions = " AND u.tranid = '$repairid' ";
$stmt_data = $conn->prepare("SELECT ps.*,f.f_title
FROM ".DB_PREFIX."project_files ps 
LEFT JOIN cfiles_type f ON ps.file_type = f.f_code
WHERE ps.flag = '1'  AND ps.file_type IN ('pricecenter','tor')  AND ps.project_id = '$projectid' ");
$stmt_data->execute();
$numb_rows = $stmt_data->rowCount();


?>


<div class="table-responsive">
    <table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
        <thead>
            <tr>
                <th class="text-center">ลำดับ</th>
                <th>วันที่อัพโหลด</th>
                <th>ประเภทไฟล์</th>
                <th>ชื่อไฟล์</th>
                <th>ดาวน์โหลด</th>
                <th class="text-center">จัดการ</th>
            </tr>
        </thead>
        <tbody>

            <?php
    if ($numb_rows > 0) {
        $i = 0;
        while ($row = $stmt_data->fetch(PDO::FETCH_ASSOC)) {
            ++$i;
            $oid = $row['file_id'];
            $oid_enc = base64_encode($oid);
            $add_date = date_db_2form($row['add_date']);
            $file_oldname = $row['file_oldname'];
            $file_name = $row['file_name'];
            $flag = $row['flag'];
            $file_type = $row['file_type'];
            $f_title = $row['f_title'];
            $add_usersname = getUsers($add_users);
            

?>

            <tr>
                <td class="text-center" width="20px"><?php echo $i; ?></td>

                <td><?php echo $add_date; ?><br><small><?php echo $add_usersname; ?></small></td>
                <td><?php echo $f_title; ?></td>
                <td><?php echo $file_oldname; ?></td>
                <td class="text-center"><a href = "uploads/purchase/<?php echo $file_name;?>" target="_blank"><i class="fas fa-download text-success"></i></a></td>
                <td class="text-center">
                <a href="#" class="navi-link" title="ลบข้อมูล" onclick='delFiles(<?php echo $oid; ?>)'>
                                                <span class="navi-icon"><i class="fas fa-trash text-danger"></i></span>
                                            </a>
                                            
                <?php if($flag == '999'){ ?>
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
                                    <a href="#" class="navi-link" onclick='delFiles(<?php echo $oid; ?>)'>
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