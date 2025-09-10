<?php
session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$projectid = filter_input(INPUT_POST, 'projectid', FILTER_SANITIZE_STRING);
$projectid_enc = base64_encode($projectid);


$stmt_data = $conn->prepare("SELECT pb.oid,bm.board_id,bm.board_name,bm.board_cid,bt.b_title
FROM ".DB_PREFIX."project_board pb 
LEFT JOIN ".DB_PREFIX."board_main bm ON pb.board_id = bm.board_id
LEFT JOIN ".DB_PREFIX."cboard_type bt ON bm.board_type = bt.b_id
WHERE pb.flag = '1' AND pb.project_id = '$projectid' ORDER BY bm.board_type ASC   ");
$stmt_data->execute();
$numb_rows = $stmt_data->rowCount();


?>


<div class="table-responsive">
    <table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
        <thead>
            <tr>
                <th class="text-center">ลำดับ</th>
                <th>ประเภท</th>
                <th>ชื่อ</th>
                <th>เลขบัตร</th>
                <!-- <th class="text-center">จัดการ</th> -->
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

            $board_name = $row['board_name'];
            $board_cid = $row['board_cid'];
            $b_title = $row['b_title'];
            $flag = $row['flag'];

            

?>

            <tr>
                <td class="text-center" width="20px"><?php echo $i; ?></td>

                <td><?php echo $b_title; ?></td>
                <td><?php echo $board_name; ?></td>
                <td class="text-center"><?php echo $board_cid; ?></td>
                <!-- <td class="text-center">
                <a href="#" class="navi-link" title="ลบข้อมูล" onclick='delBoard(<?php echo $oid; ?>)'>
                                                <span class="navi-icon"><i class="fas fa-trash text-danger"></i></span>
                                            </a>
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

                </td> -->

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