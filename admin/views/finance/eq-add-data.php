<?php
session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$projectid_enc = base64_encode($projectid);



$stmt_data = $conn->prepare("SELECT eq.*
FROM ".DB_PREFIX."eq_code eq 
WHERE eq.flag = '1' AND eq.project_id = '$projectid'  
$max");
$stmt_data->execute();
$numb_rows = $stmt_data->rowCount();


?>


<div class="table-responsive">
    <table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
        <thead>
            <tr>
                <th class="text-center">ลำดับ</th>
                <th>รหัสครุภัณฑ์</th>
                <th class="text-center" width="20px">จัดการ</th>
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
            $eq_code = $row['eq_code'];

            $flag = $row['flag'];
            

?>

            <tr>
                <td class="text-center" width="20px"><?php echo $i; ?></td>

                <td><?php echo $eq_code; ?></td>
                <td class="text-center">
                <a href="#" class="navi-link" title="ยกเลิกรายการ" onclick='confirm_eqcode_delete(<?php echo $oid; ?>)'>
                                                <span class="navi-icon"><i class="fas fa-trash text-danger"></i></span>
                                            </a>
                <?php if($flag == '999'){ ?>
                    <!--begin::Dropdown-->
                    <div class="dropdown">
                        <a href="#" class="btn btn-clean btn-icon" data-toggle="dropdown">
                            <i class="ki ki-bold-more-hor font-size-md"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                         
                            <ul class="navi navi-hover py-1">

                    
                                <li class="navi-item">
                                    <a href="#" class="navi-link" onclick='confirm_eqcode_delete(<?php echo $oid; ?>)'>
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