<?php

$search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$worktype = filter_input(INPUT_GET, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_GET, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_GET, 'expenses_type', FILTER_SANITIZE_STRING);
// $projectdate = filter_input(INPUT_GET, 'projectdate', FILTER_SANITIZE_STRING);
// $projectdate_ymd = date_saveto_db($projectdate);
// $bureau = filter_input(INPUT_GET, 'bureau', FILTER_SANITIZE_STRING);
$byear = filter_input(INPUT_GET, 'byear', FILTER_SANITIZE_STRING);

if ($search != '') {
    $search_data = " AND p.project_name LIKE '%$search%'   ";
}
if ($worktype != '') {
    $worktype_data = " AND p.worktype_id = '$worktype'  ";
}

if ($expenses_group != '') {
    $expenses_group_data = " AND p.expenses_group = '$expenses_group'  ";
}

if ($expenses_type != '') {
    $expenses_type_data = " AND p.expenses_type = '$expenses_type'  ";
}

// if ($projectdate != '') {
//     $projectdate_data = " AND p.project_date = '$projectdate_ymd'   ";
// }

// if (($status != '') AND ($status != '999') ) {
//     $status_data = " AND p.project_status = '$status'   ";
// }else{
//     $status_data = "  ";
// }

// if ($approve != '') {
//     $approve_data = " AND p.project_approve = '$approve'   ";
// }


// if ($bureau != '') {
//     $bureau_data = " AND p.bureau_id = '$bureau'   ";
// }

// if ($road != '') {
//     $road_data = " AND p.road LIKE '%$road%'   ";
// }

// if ($place != '') {
//     $place_data = " AND p.project_place LIKE '%$place%'   ";
// }

// $roleid = array('1', '2', '9'); // admin
// if (in_array($logged_user_role_id, $roleid)){
//         $bureauid_search = "";
// }else{
//         $bureauid_search = " AND p.bureau_id = '$logged_dept_id' ";
// }

// if($byear == ""){
//     $budgetyear_last = $budgetyear - 1;
//     $budget_lastyear =  " AND p.project_byear = '$budgetyear'  OR (budget_type IN ('5') AND project_byear = '$budgetyear_last')  ";
// }else if($byear == "1"){
//     $budgetyear_last = $budgetyear - 1;
//     $budget_lastyear =  " AND p.project_byear = '$budgetyear'   ";
// }else if($byear == "2"){
//     $budgetyear_last = $budgetyear - 1;
//     $budget_lastyear =  " AND  (budget_type IN ('5') AND project_byear = '$budgetyear_last')  ";
// }

?>
		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
                <i class="fas fa-list"></i>&nbsp;ข้อมูลแผนโครงการ 5 ปี ปีงบประมาณ 2561 - 2565 
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<!-- <a href="dashboard.php?module=<?php echo $module;?>&page=project-add" class="btn btn-success btn-sm font-weight-bold mr-2" title="เพิ่มรายการ"><i class="fa fa-plus-circle" title="เพิ่มโครงการ" data-toggle="tooltip"></i>เพิ่มโครงการ(1)</a> -->

                        <!-- <a href="views/healthcare/healthcare-main-excel.php?projectdate=<?php echo $service_date; ?>&servicetype=<?php echo $service_type; ?>&search=<?php echo $search;?>&act=export" target="_blank" class="btn btn-info btn-sm font-weight-bold mr-2" title="ส่งออกข้อมูล Excel"><i class="fas fa-download " title="ส่งออกข้อมูล Excel" data-toggle="tooltip"></i> ส่งออกข้อมูล</a> -->
					</div>
				</div>
			</div>



	<div class="card-body">

    <form class="form" enctype="multipart/form-data" method="GET">
    <input type="hidden" class="form-control"  name="act"  value="search"/>
    <input type="hidden" class="form-control"  name="module"  value="<?php echo $module;?>"/>
    <input type="hidden" class="form-control"  name="page"  value="project-plan"/>

    <div class="form-group row">
            

            <div class="col-lg-3">
                <label>งาน</label>
                <select class="form-control " name="worktype" id="worktype" >
                                <option value="" <?php if($worktype == ''){echo "selected";}?> >ทั้งหมด</option>
                         
                                <?php
				
					$stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cwork_type WHERE flag = 1  ORDER BY w_id ASC");
					$stmt_user_role->execute();		
					while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
						{
						$id_selected = $row['w_id'];
						$title_selected = stripslashes($row['w_title']);
						?>
						<option value="<?php echo $id_selected;?>" <?php if($worktype == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
						<?php
						}
					?>
                    </select>
             </div>

             <div class="col-lg-3">
                <label>หมวดรายจ่าย</label>
                <select class="form-control " name="expenses_group" id="expenses_group" >
                                <option value="" <?php if($expenses_group == ''){echo "selected";}?> >ทั้งหมด</option>
                         
                                <?php
                        $stmt_user_role = $conn->prepare("SELECT w.* FROM ".DB_PREFIX."cexpenses_group w WHERE w.flag = '1' ");
                        $stmt_user_role->execute();
                        while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                            $id_selected = $row['exp_id'];
                            $title_selected = stripslashes($row['exp_title']); ?>
                        <option value="<?php echo $id_selected; ?>" <?php if ($expenses_group == $id_selected) {echo 'selected';} ?>><?php echo $title_selected; ?></option>
                        <?php
                        }
                    ?>
                    </select>
             </div>

             <div class="col-lg-3">
                <label>ประเภทรายจ่าย</label>
                <select class="form-control " name="expenses_type" id="expenses_type" >
                                <option value="" <?php if($expenses_type == ''){echo "selected";}?> >ทั้งหมด</option>
                         
                                <?php
                        $stmt_user_role = $conn->prepare("SELECT w.* FROM ".DB_PREFIX."cexpenses_type w WHERE w.flag = '1' ");
                        $stmt_user_role->execute();
                        while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                            $id_selected = $row['e_id'];
                            $title_selected = stripslashes($row['e_title']); ?>
                        <option value="<?php echo $id_selected; ?>" <?php if ($expenses_type == $id_selected) {echo 'selected';} ?>><?php echo $title_selected; ?></option>
                        <?php
                        }
                    ?>
                    </select>
             </div>



<!-- 
             <div class="col-lg-3">
                <label>ปีงบ</label>
                <select class="form-control " name="byear" id="byear" >
                                <option value="" <?php if($byear == ""){echo "selected";}?> >ทั้งหมด</option>
                                <option value="1" <?php if($byear == "1"){echo "selected";}?> ><?php echo $budgetyear+543;?></option>
                                <option value="2" <?php if($byear == "2"){echo "selected";}?> ><?php echo "งบประมาณค้างจ่ายปี ".(($budgetyear-1)+543);?></option>
                         
                              
                    </select>
             </div> -->



             <div class="col-lg-3">
				<label>ชื่อโครงการ</label>
				<div class="input-group">
							<input type="text" class="form-control" placeholder="ชื่อโครงการ"  name="search" id="search"  value="<?php echo $search;?>"/>
							<div class="input-group-append">
								<button class="btn btn-primary" type="submit" ><i class="fas fa-search"></i></button>
							</div>
						</div>
			</div>

            </div>

    </form> 

    <?php
    $numb_data = $conn->query("SELECT count(1) FROM ".DB_PREFIX."project_plan p
    WHERE p.flag = '1' $search_data  $worktype_data $expenses_group_data $expenses_type_data ")->fetchColumn();

  
        if (!(isset($pagenum))) { $pagenum = 1; }
        if ($numb_data==0) { echo "No Data"; }
        else{
        $page_rows = 20;
        $last = ceil($numb_data/$page_rows);

        if ($pagenum < 1)
        {
        $pagenum = 1;
        }
        elseif ($pagenum > $last)
        {
        $pagenum = $last;
        }

        //สำหรับจัดการหน้า
        $numb_data = $numb_data;
        if($numb_data<=$page_rows)	{
            $Num_Pages =1;
        }else if(($numb_data % $page_rows)==0){
            $Num_Pages =($numb_data/$page_rows) ;
        }else{
            $Num_Pages =($numb_data/$page_rows)+1;
            $Num_Pages = (int)$Num_Pages;
        }
        $Page_Start = ($pagenum - 1) * $page_rows; // สำหรับลำดับ
        $max = ' LIMIT ' .($pagenum - 1) * $page_rows .',' .$page_rows;		
        $stmt_data = $conn->prepare ("SELECT p.*,wt.w_title ,eg.exp_title,et.e_title  FROM ".DB_PREFIX."project_plan p
        LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 

        WHERE p.flag = '1'  $search_data  $worktype_data $expenses_group_data $expenses_type_data 
        $max");
        $stmt_data->execute();		


    ?>


<span>จำนวน <?php echo $numb_data;?> รายการ</span>
<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip " id="tbData" style="margin-top: 13px !important; min-height: 300px;">
    <thead>
    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>รหัสโครงการ</th>
                        <th>ชื่อโครงการ</th>
                        <th>งาน</th>
                        <th>หมวดรายจ่าย</th>
                        <th>ประเภทรายจ่าย</th>
                        <th>ปี 2561</th>
                        <th>ปี 2562</th>
                        <th>ปี 2563</th>
                        <th>ปี 2564</th>
                        <th>ปี 2565</th>
                        <th class="text-center">จัดการ</th>	
    </tr>
    </thead>
    <tbody>
            
            <?php

            $i  = 0;
            $no = 1;
	        $no = $no * $Page_Start;
            while ($row = $stmt_data->fetch(PDO::FETCH_ASSOC))
            {
                $i++;
                $no++;
                $pid = $row['pid'];
                $projectid = $row['project_id'];
                $projectid_enc = base64_encode($projectid);
                $project_code = $row['project_code'];
                $project_name = $row['project_name'];
                $project_date = date_db_2form($row['project_date']);
                $project_byear = ($row['project_byear']+543);
                $w_title = $row['w_title'];
                $exp_title = $row['exp_title'];
                $e_title = $row['e_title'];
                $project_road = $row['road'];
                $project_place = $row['project_place'];
                $ampur_name = $row['ampur_name'];
                $budget_approve = number_format($row['budget_approve'],2,".",",");
                $budget_balance = number_format($row['budget_balance'],2,".",",");
                $sts_name = $row['sts_name'];
                $approve_name = $row['approve_name'];
                $b_title = $row['b_title'];
                $y61 = number_format($row['y61'],2,".",",");
                $y62 = number_format($row['y62'],2,".",",");
                $y63 = number_format($row['y63'],2,".",",");
                $y64 = number_format($row['y64'],2,".",",");
                $y65 = number_format($row['y65'],2,".",",");


                // $sql_ampur = "SELECT GROUP_CONCAT(a.ampurname) AS ampur_name 
                // FROM project_ampur pa
                // LEFT JOIN campur a  ON CONCAT(pa.changwat,pa.ampur) = a.ampurcodefull
                // WHERE pa.project_id = '$projectid' AND pa.flag = '1' ";
                // $stmt_data_ampur = $conn->prepare ($sql_ampur);
                // $stmt_data_ampur->execute();	
                // $row_ampur = $stmt_data_ampur->fetch(PDO::FETCH_ASSOC);
                // $ampur_name = $row_ampur['ampur_name'];

      

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td><?php echo $pid;?></td>
                          
                            <td><?php echo $project_name;?></td>
                           
                            <td><?php echo $w_title;?></td>
                            <td><?php echo $exp_title;?></td>
                            <td><?php echo $e_title;?></td>
                            <td><?php echo $y61;?></td>
                            <td><?php echo $y62;?></td>
                            <td><?php echo $y63;?></td>
                            <td ><?php echo $y64;?></td>
                            <td ><?php echo $y65;?></td>
                           <td class="text-center">
                            <!--begin::Dropdown-->
                                <!-- <div class="dropdown">
                                    <a href="#" class="btn btn-clean btn-icon" data-toggle="dropdown">
                                        <i class="ki ki-bold-more-hor font-size-md"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                       
                                    <ul class="navi navi-hover py-1">

                                         <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="fas fa-clipboard-list"></i></span>
                                                <span class="navi-text">รายละเอียด</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a href="dashboard.php?module=<?php echo $module;?>&page=project-add&projectid=<?php echo $projectid_enc;?>&act=<?php echo base64_encode('edit');?>" class="navi-link">
                                                <span class="navi-icon"><i class="fas fa-edit"></i></span>
                                                <span class="navi-text">แก้ไขโครงการ(1)</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a href="dashboard.php?module=<?php echo $module;?>&page=project-log&projectid=<?php echo $projectid_enc;?>&act=<?php echo base64_encode('edit');?>" class="navi-link">
                                                <span class="navi-icon"><i class="fas fa-list"></i></span>
                                                <span class="navi-text">ประวัติการทำรายการ</span>
                                            </a>
                                        </li>

                                     

                                        
                                        </li>



                                        <li class="navi-separator my-3"></li>

                                        <li class="navi-item">
                                            <a href="#" class="navi-link" onclick='confirm_project_delete(<?php echo $projectid; ?>)'>
                                                <span class="navi-icon"><i class="fas fa-trash"></i></span>
                                                <span class="navi-text">ยกเลิกโครงการ</span>
                                            </a>
                                        </li> 
                                    </ul>
                  
                                    </div>
                                </div>
     -->
                            </td>
                    
                </tr>

            <?php 
            } // end while
            ?>
            </tbody>
            </table>
        </div>
  

<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div class="d-flex flex-wrap py-2 mr-3">


<?php 
$p = 4;	//	กำหนดช่วงตัวเลขทางซ้าย และ ขวา ของหน้าที่ถูกเลือก
$Prev_Page = $pagenum-1;
$Next_Page = $pagenum+1;
$page_link = "dashboard.php?module=$module&page=project-plan&search=$search&worktype=$worktype&expenses_group=$expenses_group&expenses_type=$expenses_type&projectdate=$projectdate&bureau=$bureau&road=$road&place=$place&status=$status&approve=$approve&byear=$byear&pagenum";

if($pagenum==1)		//	กรณีอยู่หน้า 1 หรือยังไม่เลือกหน้า
{
    echo "<a class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";
            for($a=1;$a<=$p;$a++)
            {
                    if($pagenum+$a<$Num_Pages)
                    {
                    echo  "<a class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum+$a)."' >".($pagenum+$a)."</a>";
                    }
            }
    if($Num_Pages==2)
    {
        echo "<a class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Num_Pages'>$Num_Pages</a> ";		// แสดงหน้าสุดท้าย
        echo " <a class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Next_Page' title='หน้าถัดไป'><i class='ki ki-bold-arrow-next icon-xs'></i></a> ";		//	แสดงเครื่องหมาย >>
    }
}
else		// กรณีอยู่หน้าอื่นๆ
{
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Prev_Page' title='หน้าก่อนหน้า'><i class='ki ki-bold-arrow-back icon-xs'></i></a> ";		//	แสดงเครื่องหมาย <<
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=1'>1</a> ";		//	แสดงหมายเลข 1
}

if($pagenum==2 )	//	ถ้าอยู่หน้า 2
{
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";
        for($a=1;$a<=$p;$a++)
        {
            if($pagenum+$a<$Num_Pages)
            {		
                echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum+$a)."' >".($pagenum+$a)."</a>";
            }
        }		
}

if($pagenum>2 && $pagenum<$Num_Pages)	//	ถ้าอยู่หน้ามากกว่า 2 แต่น้อยกว่าหน้าสุดท้าย
{
    for($a=$p;$a>=1;$a--)		//	หา $p หน้าด้านซ้าย
    {
        if($pagenum-$a>1)	//	$p หน้าด้านซ้ายต้องมากกว่า 1
        {
            echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum-$a)." '>".($pagenum-$a)."</a>";
        }
    }
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";		//	หน้าปัจจุบัน
    for($a=1;$a<=$p;$a++)		//	หา $p หน้าด้านขวา
    {
        if($pagenum+$a<$Num_Pages)		//	$p หน้าด้านขวาต้องน้อยกว่าหน้าสุดท้าย
        {
            echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum+$a)."' >".($pagenum+$a)."</a>";
        }
    }
}

if($pagenum==$Num_Pages && $Num_Pages!=1 && $Num_Pages!=2)		//	ถ้าเลือกหน้าสุดท้าย
{
    for($a=$p;$a>=1;$a--)		//	หา $p หน้าด้านซ้าย
    {
        if($pagenum-$a>1)
        {
        echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum-$a)." '>".($pagenum-$a)."</a>";
        }
    }
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";		//	แสดงหน้าปัจจุบัน
}

else if($Num_Pages!=1 && $Num_Pages!=2)	//	กรณีไม่ได้เลือกหน้าสุดท้าย
{
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Num_Pages'>$Num_Pages</a> ";		// แสดงหน้าสุดท้าย
    echo " <a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Next_Page' title='หน้าถัดไป'><i class='ki ki-bold-arrow-next icon-xs'></i></a> ";		//	แสดงเครื่องหมาย >>
}


?>



    </div>

    <div class="d-flex align-items-center py-3">
        <span class="text-muted">หน้า <?php echo $pagenum;?> / <?php echo $last;?> </span>
    </div>
</div>


            
<?php
					} // end if
					?>
		
	</div>
	<div class="card-footer">
		<div class="row">
			
		</div>
	</div>


</div>
		<!--end::Card-->



<script>
$('#projectdate').datepicker({
        autoclose: true
});


function confirm_project_delete(id) {
                    Swal.fire({
                        title: 'แน่ใจนะ?',
                        text: "ต้องการยกเลิกรายการ",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        cancelButtonText: 'ยกเลิก',
                        confirmButtonText: 'ใช่, ต้องการยกเลิกรายการ !'
                    }).then((result) => {
                        if (result.value) { //Yes
                            $.post("core/project/project-del.php", {id: id}, function(result){
                                //  $("test").html(result);
                                // console.log(result.code);
                                location.reload();
                            });
                        }
                    })
            }



</script>



