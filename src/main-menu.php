<?php
$search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$worktype = filter_input(INPUT_GET, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_GET, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_GET, 'expenses_type', FILTER_SANITIZE_STRING);
$bureau = filter_input(INPUT_GET, 'bureau', FILTER_SANITIZE_STRING);
$road = filter_input(INPUT_GET, 'road', FILTER_SANITIZE_STRING);
$place = filter_input(INPUT_GET, 'place', FILTER_SANITIZE_STRING);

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


if ($bureau != '') {
    $bureau_data = " AND p.bureau_id = '$bureau'  ";
}

if ($road != '') {
    $road_data = " AND p.road LIKE '%$road%'  ";
}

if ($place != '') {
    $place_data = " AND p.project_place LIKE '%$place%'  ";
}



$numb_data = $conn->query("SELECT count(1) FROM ".DB_PREFIX."project p WHERE p.flag = '1'  AND p.project_byear = '$b_year' $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $road_data $place_data")->fetchColumn();


$numb_project_approve = $conn->query("SELECT count(1) FROM ".DB_PREFIX."project p WHERE p.flag = '1'  AND p.project_byear = '$b_year' AND p.project_approve = '2' $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $road_data $place_data")->fetchColumn();

    $stmt_data = $conn->prepare ("SELECT SUM(budget_approve) AS budget_approve,SUM(budget_balance) AS budget_balance FROM ".DB_PREFIX."project p
        WHERE p.flag = '1'  AND p.project_byear = '$b_year'  $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $road_data $place_data ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);

    $sum_budget_approve = number_format($row['budget_approve'],2,".",",");

    $sum_budget_balance = number_format($row['budget_balance'],2,".",",");

?>

<h4 class="card-title">ระบบบริหารงานโครงการ อบจ.นครราชสีมา | Korat PAO Project Tracking ปีงบ <?php echo $b_year_th;?></h4>
<hr>
    
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fas fa-list text-success"></i> จำนวนโครงการ</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0 text-danger"> <?php echo $numb_data;?></h2>
                                    <span class="text-muted">โครงการ</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fas fa-file-invoice-dollar text-success"></i> งบประมาณอนุมัติ</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0 text-danger"> <?php echo $sum_budget_approve;?></h2>
                                    <span class="text-muted">บาท</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fas fa-file-invoice-dollar text-success"></i> งบประมาณคงเหลือ</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0 text-danger"> <?php echo $sum_budget_balance;?></h2>
                                    <span class="text-muted">บาท</span>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- Column -->

</div>
<!-- Row -->

<div class="card">
<div class="card-block">
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-12">


    <form class="form" enctype="multipart/form-data" method="GET">
    <input type="hidden" class="form-control"  name="act"  value="search"/>
    <input type="hidden" class="form-control"  name="module"  value="<?php echo $module;?>"/>
    <input type="hidden" class="form-control"  name="page"  value="main"/>

    <div class="form-group row">

    <div class="col-lg-3">
				<label>หน่วยงาน</label>
                    <select class="form-control form-control-sm" name="bureau" id="bureau" >
                    <option value="" <?php if ($bureau == "") {echo 'selected';} ?>>ทั้งหมด</option>
                    <?php
                        $stmt_user_role = $conn->prepare("SELECT w.* FROM ".DB_PREFIX."cbureau w WHERE w.flag = '1' AND org_id = '1' ");
                        $stmt_user_role->execute();
                        while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                            $id_selected = $row['b_id'];
                            $title_selected = stripslashes($row['b_title']); ?>
                        <option value="<?php echo $id_selected; ?>" <?php if ($bureau == $id_selected) {echo 'selected';} ?>><?php echo $title_selected; ?></option>
                        <?php
                        }
                    ?>
                                
                    </select>
			</div>

            <div class="col-lg-3">
				<label>งาน</label>
                    <select class="form-control form-control-sm" name="worktype" id="worktype" >
                    <option value="" <?php if ($worktype == "") {echo 'selected';} ?>>ทั้งหมด</option>
                    <?php
                        $stmt_user_role = $conn->prepare("SELECT w.* FROM ".DB_PREFIX."cwork_type w WHERE w.flag = '1' ");
                        $stmt_user_role->execute();
                        while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                            $id_selected = $row['w_id'];
                            $title_selected = stripslashes($row['w_title']); ?>
                        <option value="<?php echo $id_selected; ?>" <?php if ($worktype == $id_selected) {echo 'selected';} ?>><?php echo $title_selected; ?></option>
                        <?php
                        }
                    ?>
                                
                    </select>
			</div>

            <div class="col-lg-3">
				<label>หมวดรายจ่าย</label>
                    <select class="form-control form-control-sm" name="expenses_group" id="expenses_group" >
                    <option value="" <?php if ($expenses_group == "") {echo 'selected';} ?>>ทั้งหมด</option>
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
                    <select class="form-control form-control-sm" name="expenses_type" id="expenses_type" >
                    <option value="" <?php if ($expenses_type == "") {echo 'selected';} ?>>ทั้งหมด</option>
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

            </div>

            <div class="form-group row">

            <div class="col-lg-3">
				<label>ถนน</label>
				
							<input type="text" class="form-control form-control-sm" placeholder="ถนน"  name="road" id="road"  value="<?php echo $road;?>"/>
							
			</div>

            <div class="col-lg-3">
				<label>สถานที่</label>
				
							<input type="text" class="form-control form-control-sm" placeholder="สถานที่"  name="place" id="place"  value="<?php echo $place;?>"/>
							
			</div>

             <div class="col-lg-6">
				<label>ชื่อโครงการ</label>
				<div class="input-group">
							<input type="text" class="form-control form-control-sm" placeholder="ชื่อโครงการ"  name="search" id="search"  value="<?php echo $search;?>"/>
							<div class="input-group-append">
								<button class="btn btn-primary btn-sm" type="submit" ><i class="fas fa-search"></i></button>
							</div>
						</div>
			</div>

            </div>

    </form> 




    <?php

        
   

  
        if (!(isset($pagenum))) { $pagenum = 1; }
        if ($numb_data==0) { echo "No Data"; }
        else{
        $page_rows = 10;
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
     
        $stmt_data = $conn->prepare ("SELECT p.project_id,p.project_byear,p.project_name,p.project_place,p.road
        ,p.budget_approve,p.budget_balance,b.b_title,s.sts_name,p.project_date,a.approve_name
        ,wt.w_title ,eg.exp_title,et.e_title FROM ".DB_PREFIX."project p
        LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id
        LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
        LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id 
        WHERE p.flag = '1'  AND p.project_byear = '$b_year' $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $road_data $place_data
        $max");
        $stmt_data->execute();		


    ?>



<div class="table-responsive">
	<table class="table table-bordered table-hover table-striped table-sm"  id="tbData">
    <thead>
    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>ชื่อโครงการ</th>
                        <th>วันที่โครงการ</th>
                        <th>หน่วยงาน</th>
                        <th>งาน</th>
                        <!-- <th>หมวดรายจ่าย</th>
                        <th>ประเภทรายจ่าย</th>
                        <th class="text-center">ชื่อถนน</th>
                        <th class="text-center">สถานที่</th> -->
                        <th class="text-center">งบประมาณ</th>
                        <!-- <th class="text-center">สถานะ</th>
                        <th class="text-center">อนุมัติ</th> -->
                        <th class="text-center">ดู</th>	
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
                $projectid = $row['project_id'];
                $projectid_enc = base64_encode($projectid);
                $project_name = $row['project_name'];
                $project_date = date_db_2form($row['project_date']);
                $project_byear = ($row['project_byear']+543);
                $w_title = $row['w_title'];
                $exp_title = $row['exp_title'];
                $e_title = $row['e_title'];
                $project_road = $row['road'];
                $project_place = $row['project_place'];
                $budget_balance = number_format($row['budget_balance'],2,".",",");
                $budget_approve = number_format($row['budget_approve'],2,".",",");
                $bureau_name = $row['b_title'];
                $project_status = $row['sts_name'];
                $approve_status = $row['approve_name'];

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td class="text-left text-nowrap"><a href="index.php?p=project-detail&projectid=<?php echo $projectid_enc;?>"><?php echo $project_name;?></a></td>
                            <td class="text-nowrap"><?php echo $project_date;?></td>
                            <td class="text-nowrap"><?php echo $bureau_name;?></td>
                            <td class="text-nowrap"><?php echo $w_title;?></td>
                            <!-- <td class="text-nowrap"><?php echo $exp_title;?></td>
                            <td class="text-nowrap"><?php echo $e_title;?></td>
                            <td class="text-nowrap"><?php echo $project_road;?></td>
                            <td class="text-nowrap"><?php echo $project_place;?></td> -->
                            <td class="text-right text-nowrap"><?php echo $budget_approve;?></td>
                            <!-- <td class="text-nowrap"><?php echo $project_status;?></td>
                            <td class="text-nowrap"><?php echo $approve_status;?></td> -->
                            <td class="text-center"><a href="index.php?p=project-detail&projectid=<?php echo $projectid_enc;?>"><i class="fas fa-clipboard-list text-info"></i></a></td>
                    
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
$page_link = "index.php?module=$module&page=main&bureau=$bureau&worktype=$worktype&expenses_group=$expenses_group&expenses_type=$expenses_type&road=$road&place=$place&search=$search&pagenum";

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
</div>
		

</div>
</div>	



