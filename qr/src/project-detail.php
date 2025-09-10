<?php
$projectid = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid);

if ($projectid != '') {
    $search_data = " AND p.project_id = '$projectid'  ";
}

$numb_data = $conn->query("SELECT count(1) FROM ".DB_PREFIX."project p WHERE p.flag = '1' $search_data  ")->fetchColumn();

     
$stmt_data = $conn->prepare ("SELECT p.project_id,p.project_byear,p.project_name,p.project_place,p.road
,p.budget_approve,p.budget_balance,b.b_title,s.sts_name,p.project_date,a.approve_name
,wt.w_title ,eg.exp_title,et.e_title FROM ".DB_PREFIX."project p
LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
LEFT JOIN cbureau b ON p.bureau_id = b.b_id
LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id 
WHERE p.flag = '1' $search_data 
$max");
$stmt_data->execute();	

$row = $stmt_data->fetch(PDO::FETCH_ASSOC);
        $i++;
        $no++;
        $projectid = $row['project_id'];
        $projectid_enc = base64_encode($projectid);
        $project_name = $row['project_name'];
        $project_date = date_db_2form($row['project_date']);
        $project_byear = ($row['project_byear']+543);
        $w_title = $row['w_title'];
        $exp_title = $row['exp_title'];
        $e_title = $row['e_title'];
        $road = $row['road'];
        $budget_balance = number_format($row['budget_balance'],2,".",",");
        $budget_approve = number_format($row['budget_approve'],2,".",",");
        $b_title = $row['b_title'];
        $project_place = $row['project_place'];

        $sql_ampur = "SELECT GROUP_CONCAT(a.ampurname) AS ampur_name 
        FROM project_ampur pa
        LEFT JOIN campur a  ON CONCAT(pa.changwat,pa.ampur) = a.ampurcodefull
        WHERE pa.project_id = '$projectid' AND pa.flag = '1' ";
        $stmt_data_ampur = $conn->prepare ($sql_ampur);
        $stmt_data_ampur->execute();	
        $row_ampur = $stmt_data_ampur->fetch(PDO::FETCH_ASSOC);
        $ampur_name = $row_ampur['ampur_name'];




?>

<h4 class="card-title">ระบบบริหารงานโครงการ อบจ.นครราชสีมา (Korat-POA Project Tracking)</h4>
<hr>




<div class="card">
<div class="card-block">
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-12">

<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
    <thead>
    <tr>

                        <th colspan="4"><i class="fas fa-list text-success"></i> <?php echo $project_name;?></th>


    </tr>
    </thead>
    <tbody>
            
                <tr>
                            <td class="text-left" width = "20%">วันที่รับโครงการ</td>
                            <td class="text-left"><?php echo $project_date;?></td>
                            <td class="text-left" width = "20%">ปีงบประมาณ</td>
                            <td class="text-left"><?php echo $project_byear;?></td>

                </tr>

                <tr>
                            <td class="text-left" >หน่วยงาน</td>
                            <td class="text-left"><?php echo $b_title;?></td>
                            <td class="text-left" >งาน</td>
                            <td class="text-left"><?php echo $w_title;?></td>

                </tr>
            
                <tr>
                            <td class="text-left">หมวดรายจ่าย</td>
                            <td class="text-left"><?php echo $exp_title;?></td>
                            <td class="text-left">ประเภทรายจ่าย</td>
                            <td class="text-left"><?php echo $e_title;?></td>

                </tr>
      
                <tr>
                            <td class="text-left">ถนน</td>
                            <td class="text-left" colspan="3"><?php echo $road;?></td>

                </tr>
                <tr>
                            <td class="text-left">สถานที่</td>
                            <td class="text-left" colspan="3"><?php echo $project_place;?></td>

                </tr>
                <tr>
                            <td class="text-left">อำเภอ</td>
                            <td class="text-left" colspan="3"><?php echo $ampur_name;?></td>

                </tr>
                <tr>
                            <td class="text-left">งบประมาณ</td>
                            <td class="text-left" colspan="3"><?php echo $budget_approve;?></td>

                </tr>

            </tbody>
            </table>
        </div>
  


                    </div>
</div>
		

</div>
</div>	





<div class="row">
                    <div class="col-sm-6">
                       <div class="card">
                            <div class="card-block">
<?php

$stmt_data = $conn->prepare("SELECT ps.*,s.sts_name
FROM ".DB_PREFIX."project_status ps 
LEFT JOIN ".DB_PREFIX."cproject_status s ON ps.status_id = s.sts_id
WHERE ps.flag = '1' AND ps.project_id = '$projectid' ORDER BY ps.status_numb ASC 
$max");
$stmt_data->execute();
$numb_rows = $stmt_data->rowCount();

?>
<span><i class="fas fa-list-ul text-danger"></i> สถานะโครงการ</span>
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



                            </div>
                        </div>
                    </div>


                    <div class="col-sm-6">
                       <div class="card">
                            <div class="card-block">
                            <?php

$stmt_data_f = $conn->prepare("SELECT ps.*,f.f_title
FROM ".DB_PREFIX."project_files ps 
LEFT JOIN cfiles_type f ON ps.file_type = f.f_code
WHERE ps.flag = '1' AND ps.file_type IN ('tor','supplies','win','pricecenter','contract' )  AND ps.project_id = '$projectid' ");
$stmt_data_f->execute();
$numb_rows_f = $stmt_data_f->rowCount();

?>
<span><i class="fas fa-copy text-danger"></i> ไฟล์แนบโครงการ </span>
<?php


?>
<div class="table-responsive">
    <table class="table table-hover table-strip" id="tbData" style="margin-top: 13px !important">
    <thead>
            <tr>
                <th class="text-center">ลำดับ</th>
                <th>วันที่อัพโหลด</th>
                <th>ประเภทไฟล์</th>
                <th>ชื่อไฟล์</th>
                <th>ดาวน์โหลด</th>
    
            </tr>
        </thead>
        <tbody>

            <?php
            
    if ($numb_rows_f > 0) {
        $i = 0;
        while ($row = $stmt_data_f->fetch(PDO::FETCH_ASSOC)) {
            ++$i;
            $oid = $row['file_id'];
            $oid_enc = base64_encode($oid);
            $add_date = date_db_2form($row['add_date']);
            $file_oldname = $row['file_oldname'];
            $file_name = $row['file_name'];
            $flag = $row['flag'];
            $f_title = $row['f_title'];
            $add_users = $row['add_users'];
            //$add_usersname = getUsers($add_users);
?>

            <tr>
                <td class="text-center" width="20px"><?php echo $i; ?></td>

                <td><?php echo $add_date; ?><br><small><?php echo $add_usersname; ?></small></td>
                <td><?php echo $f_title; ?></td>
                <td><?php echo $file_oldname; ?></td>
                <td class="text-center"><a href = "admin/uploads/purchase/<?php echo $file_name;?>" target="_blank"><i class="fas fa-download text-success"></i></a></td>
                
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


                            </div>
                        </div>
                    </div>



</div>

<!-- 
<div class="card">
<div class="card-block">
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">


                            <?php
                            $stmt_data = $conn->prepare("SELECT ps.*,s.sts_name
                            FROM ".DB_PREFIX."project_status ps 
                            LEFT JOIN ".DB_PREFIX."cproject_status s ON ps.status_id = s.sts_id
                            WHERE ps.flag = '1' AND ps.project_id = '$projectid' ORDER BY ps.status_date ASC 
                            $max");
                            $stmt_data->execute();
                            $numb_rows = $stmt_data->rowCount();

                            ?>

                            <?php 
                            if($numb_rows > 0){ ?>

<ul class="timeline timeline-left">

                            <?php 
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

                                if($i%2 == 0){
                                    //echo "เลขคู่";
                                    $ico_show = "<i class='fas fa-chevron-circle-right'></i>";
                                    $class = "timeline-inverted timeline-item";
                                    }
                                    else{
                                    //echo "เลขคี่";
                                    $ico_show = "<i class='fas fa-chevron-circle-left'></i>";
                                    $class = "timeline-left timeline-item";
                                    }

                            ?>

                                <li class="<?php echo $class;?>">
                                        <div class="timeline-badge danger"><?php echo $ico_show;?> </div>
                                        <div class="timeline-panel">
                                            <div class="timeline-heading">
                                                <h4 class="timeline-title"><?php echo $status_date;?></h4>
                                                <p><small class="text-muted"><i class="fa fa-clock-o"></i> <?php echo $sts_name;?></small> </p>
                                            </div>
                                    
                                        </div>
                                    </li>


                            <?php 
                            
                        }  ?>

</ul>
                    <?php }
                            ?> -->

                                <!-- <ul class="timeline timeline-left">
                                    
                                    
                                    <li class="timeline-inverted timeline-item">
                                        <div class="timeline-badge success"><i class="fas fa-chevron-circle-right"></i> </div>
                                        <div class="timeline-panel">
                                            <div class="timeline-heading">
                                                <h4 class="timeline-title">1 ม.ค. 64</h4>
                                                <p><small class="text-muted"><i class="fa fa-clock-o"></i> บันทึกรับโครงการ</small> </p>
                                            </div>
                                    
                                        </div>
                                    </li>

                                    <li class="timeline-left timeline-item">
                                        <div class="timeline-badge success"><i class="fas fa-chevron-circle-left"></i> </div>
                                        <div class="timeline-panel">
                                            <div class="timeline-heading">
                                                <h4 class="timeline-title">15 ม.ค. 64</h4>
                                                <p><small class="text-muted"><i class="fa fa-clock-o"></i> ตรวจสอบโครงการ</small> </p>
                                            </div>
                                        
                                        </div>
                                    </li>
                 
                                    <li class="timeline-inverted timeline-item">
                                        <div class="timeline-badge success"><i class="fas fa-chevron-circle-right"></i></div>
                                        <div class="timeline-panel">
                                            <div class="timeline-heading">
                                                <h5 class="timeline-title">11 มี.ค. 64</h5>
                                                <p><small class="text-muted"><i class="fa fa-clock-o"></i> ตรวจสอบโครงการ</small> </p>
                                            </div>
                                     
                                        </div>
                                    </li>
  
                                    
                                </ul> -->

                                <!-- </div>
                        </div>
                    </div>
                    </div>
                    </div>
</div>	 -->


