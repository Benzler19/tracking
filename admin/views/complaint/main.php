<?php

$search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$complaintstatus = filter_input(INPUT_GET, 'complaintstatus', FILTER_SANITIZE_STRING);
$complaintdate_th = filter_input(INPUT_GET, 'complaintdate', FILTER_SANITIZE_STRING);
$complaintdate = date_saveto_db($complaintdate_th);
$complaintusername = filter_input(INPUT_GET, 'complaintusername', FILTER_SANITIZE_STRING);

if ($search != '') {
    $search_data = " AND p.complaint_title LIKE '%$search%'   ";
}
if ($complaintstatus != '') {
    $complaintstatus_data = " AND p.complaint_status = '$complaintstatus'  ";
}

if ($complaintdate != '') {
    $complaintdate_data = " AND LEFT(p.add_date,10) = '$complaintdate'  ";
}

if ($complaintusername != '') {
    $complaintusername_data = " AND p.complaint_username LIKE '%$complaintusername%'  ";
}

?>
		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
                <i class="fas fa-list"></i>&nbsp;ข้อมูลรับเรื่องร้องเรียน <?php // echo $budgetyear_th;?>
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<!-- <a href="dashboard.php?module=<?php echo $module;?>&page=project-add" class="btn btn-success btn-sm font-weight-bold mr-2" title="เพิ่มรายการ"><i class="fa fa-plus-circle" title="เพิ่มรายการ" data-toggle="tooltip"></i>เพิ่มโครงการ</a> -->

                        <!-- <a href="views/healthcare/healthcare-main-excel.php?complaintdate=<?php echo $service_date; ?>&servicetype=<?php echo $service_type; ?>&search=<?php echo $search;?>&act=export" target="_blank" class="btn btn-info btn-sm font-weight-bold mr-2" title="ส่งออกข้อมูล Excel"><i class="fas fa-download " title="ส่งออกข้อมูล Excel" data-toggle="tooltip"></i> ส่งออกข้อมูล</a> -->
					</div>
				</div>
			</div>



	<div class="card-body">

    <form class="form" enctype="multipart/form-data" method="GET">
    <input type="hidden" class="form-control"  name="act"  value="search"/>
    <input type="hidden" class="form-control"  name="module"  value="<?php echo $module;?>"/>
    <input type="hidden" class="form-control"  name="page"  value="main"/>

    <div class="form-group row">
            
            
            

             <div class="col-lg-2">
                <label>สถานะ</label>
                <select class="form-control " name="complaintstatus" id="complaintstatus" >
                                <option value="" <?php if($complaintstatus == ''){echo "selected";}?> >ทั้งหมด</option>
                         
                                <?php
                        $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."ccomplaint_status ");
                        $stmt_user_role->execute();
                        while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                            $id_selected = $row['c_id'];
                            $title_selected = stripslashes($row['c_title']); ?>
                        <option value="<?php echo $id_selected; ?>" <?php if ($complaintstatus == $id_selected) {echo 'selected';} ?>><?php echo $title_selected; ?></option>
                        <?php
                        }
                    ?>
                    </select>
             </div>

             <div class="col-lg-2">
				<label>วันที่ร้องเรียน</label>
				<input type="text" class="form-control"  name="complaintdate" id="complaintdate" placeholder="วันที่ร้องเรียน" value="<?php echo $complaintdate_th;?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div> 

            <div class="col-lg-4">
				<label>ชื่อผู้ร้องเรียน</label>
				<input type="text" class="form-control"  name="complaintusername" id="complaintusername" placeholder="ชื่อผู้ร้องเรียน" value="<?php echo $complaintusername;?>" />
				<span class="form-text text-muted"></span>
				
			</div> 




             <div class="col-lg-3">
				<label>เรื่องร้องเรียน</label>
				<div class="input-group">
							<input type="text" class="form-control" placeholder="เรื่องร้องเรียน"  name="search" id="search"  value="<?php echo $search;?>"/>
							<div class="input-group-append">
								<button class="btn btn-primary" type="submit" ><i class="fas fa-search"></i></button>
							</div>
						</div>
			</div>

            </div>

    </form> 

    <?php

    if($logged_user_role_id == '1'){
        $conditions = " AND p.org_id = '$logged_org_id' ";
    }else{
        $conditions = " AND p.org_id = '$logged_org_id' ";
    }


    $numb_data = $conn->query("SELECT count(1) FROM ".DB_PREFIX."complaint p
    WHERE p.flag = '1' $conditions $search_data $complaintstatus_data $complaintdate_data $complaintusername_data")->fetchColumn();

  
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
        $stmt_data = $conn->prepare ("SELECT p.*,cs.c_title,cs.c_color FROM ".DB_PREFIX."complaint p
        LEFT JOIN ".DB_PREFIX."ccomplaint_status cs ON p.complaint_status = cs.c_id 
        WHERE p.flag = '1' $conditions $search_data $complaintstatus_data $complaintdate_data $complaintusername_data ORDER BY p.complaint_id DESC
        $max");
        $stmt_data->execute();		


    ?>


<span>จำนวน <?php echo $numb_data;?> รายการ</span>
<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip " id="tbData" style="margin-top: 13px !important; min-height: 300px;">
    <thead>
    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>วันที่แจ้ง</th>
                        <th>เรื่องที่แจ้ง</th>
                        <th>ผู้แจ้ง</th>
                        <th>โทรศัพท์</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>สถานะ</th>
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

                $complaintid = $row['complaint_id'];
                $complaintid_enc = base64_encode($complaintid);
                $complaint_title = $row['complaint_title'];
                $complaint_username = $row['complaint_username'];
                $complaint_cid = $row['complaint_cid'];
                $complaint_telephone = $row['complaint_telephone'];
                $latitude = $row['latitude'];
                $longitude = $row['longitude'];
                $add_date = datetime_sub_thai($row['add_date']);
                $c_title = $row['c_title'];
                $c_color = $row['c_color'];

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td><?php echo $add_date;?></td>
                            <td><?php echo $complaint_title;?></td>
                            <td><?php echo $complaint_username;?></td>
                            <td><?php echo $complaint_telephone;?></td>
                            <td><?php echo $latitude;?></td>
                            <td><?php echo $longitude;?></td>
                            <td><?php echo $c_title;?></td>

               
                            
                            <!--<td class="text-center"><span class="label label-lg label-light-<?php echo $status_color;?> label-inline"><?php echo $status_title;?></span></td>-->
                            <td class="text-center">
                            <!--begin::Dropdown-->
                                <div class="dropdown">
                                    <a href="#" class="btn btn-clean btn-icon" data-toggle="dropdown">
                                        <i class="ki ki-bold-more-hor font-size-md"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                        <!--begin::Navigation-->
                                    <ul class="navi navi-hover py-1">

                                    <li class="navi-item">
                                            <a href="dashboard.php?module=<?php echo $module;?>&page=complaint-add&complaintid=<?php echo $complaintid_enc;?>&act=<?php echo base64_encode('edit');?>" class="navi-link">
                                                <span class="navi-icon"><i class="fas fa-edit"></i></span>
                                                <span class="navi-text">จัดการเรื่องร้องเรียน</span>
                                            </a>
                                        </li>

                                      
                                         <!-- <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="fas fa-clipboard-list"></i></span>
                                                <span class="navi-text">รายละเอียดสัญญา</span>
                                            </a>
                                        </li>

      
                                        <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="fas fa-edit"></i></span>
                                                <span class="navi-text">บันทึกสัญญาโครงการ</span>
                                            </a>
                                        </li> -->

                                        
                                        </li>



                                        <!-- <li class="navi-separator my-3"></li>

                                        <li class="navi-item">
                                            <a href="#" class="navi-link" onclick='confirm_healthcare_delete(<?php echo $service_id; ?>)'>
                                                <span class="navi-icon"><i class="fas fa-trash"></i></span>
                                                <span class="navi-text">ยกเลิกโครงการ</span>
                                            </a>
                                        </li>  -->
                                    </ul>
                                    <!--end::Navigation-->
                                    </div>
                                </div>
                <!--end::Dropdown-->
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
$page_link = "dashboard.php?module=$module&page=main&complaintstatus=$complaintstatus&complaintdate$complaintdate_th=&complaintusername=$complaintusername&search=$search&pagenum";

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
$('#complaintdate').datepicker({
        autoclose: true
});


function confirm_healthcare_delete(id) {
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
                            $.post("core/healthcare/healthcare-main-del.php", {id: id}, function(result){
                                //  $("test").html(result);
                                // console.log(result.code);
                                location.reload();
                            });
                        }
                    })
            }



</script>



