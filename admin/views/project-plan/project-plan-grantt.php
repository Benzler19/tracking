<?php

$search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$worktype = filter_input(INPUT_GET, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_GET, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_GET, 'expenses_type', FILTER_SANITIZE_STRING);
$projectdate = filter_input(INPUT_GET, 'projectdate', FILTER_SANITIZE_STRING);
$projectdate_ymd = date_saveto_db($projectdate);
$bureau = filter_input(INPUT_GET, 'bureau', FILTER_SANITIZE_STRING);
$byear = filter_input(INPUT_GET, 'byear', FILTER_SANITIZE_STRING);
$road = filter_input(INPUT_GET, 'road', FILTER_SANITIZE_STRING);
$place = filter_input(INPUT_GET, 'place', FILTER_SANITIZE_STRING);
$status = filter_input(INPUT_GET, 'status', FILTER_SANITIZE_STRING);
$purchaseapprove = filter_input(INPUT_GET, 'purchaseapprove', FILTER_SANITIZE_STRING);
$approve = filter_input(INPUT_GET, 'approve', FILTER_SANITIZE_STRING);
$budget_type = filter_input(INPUT_GET, 'budget_type', FILTER_SANITIZE_STRING);
$contractnumber = filter_input(INPUT_GET, 'contractnumber', FILTER_SANITIZE_STRING);
$projectcode = filter_input(INPUT_GET, 'projectcode', FILTER_SANITIZE_STRING);
$plan_typeid = filter_input(INPUT_GET, 'plan_typeid', FILTER_SANITIZE_STRING);



$byear_all = [];
for($i=$i_start; $i <= $i_stop; $i++) {
    
    ${'years_' . $i} = $years-($i-1);
    //$years_1; // ปีปัจจุบัน
    //$byear_all .= ",".${'years_' . $i};
    $byear_all[$i] = $years-($i-1);

}
$byear_all_check = implode(', ', $byear_all);

if($status ==''){
    $status = '999';
}


if ($search != '') {
    $search_data = " AND p.project_name LIKE '%$search%'   ";
    $search_data_project = " AND t.project_name LIKE '%$search%'   ";
}
if ($worktype != '') {
    $worktype_data = " AND p.work_typeid = '$worktype'  ";
}

if ($expenses_group != '') {
    $expenses_group_data = " AND p.expenses_group = '$expenses_group'  ";
}

if ($expenses_type != '') {
    $expenses_type_data = " AND p.expenses_type = '$expenses_type'  ";
}


if ($bureau != '') {
    $bureau_data = " AND p.bureau_id = '$bureau'   ";
}


if ($budget_type != '') {
    $budget_type_data = " AND p.budget_type = '$budget_type'  ";
}

if ($projectcode != '') {
    $projectcode_search = " AND p.project_code LIKE '%$projectcode%'   ";
}

if ($plan_typeid != '') {
    $plan_typeid_data = " AND p.plan_typeid = '$plan_typeid'  ";
}





$roleid = array('1', '2', '9' ,'11'); // admin
if (in_array($logged_user_role_id, $roleid)){

    if ($bureau != '') {
        
        $bureauid_search = " t.project_id IS NOT NULL  AND t.bureau_id = '$bureau' ";
    }else{
        $bureauid_search = " t.project_id IS NOT NULL ";
    }

        
}else{
        $bureauid_search = " t.project_id IS NOT NULL  AND t.bureau_id = '$logged_dept_id' ";
        if($bureau == '99'){
            $bureauid_search = " t.project_id IS NOT NULL  AND t.bureau_id = '$bureau' ";
        }
}

if($byear == ""){
    $budgetyear_last = $budgetyear - 1;
    //$budget_lastyear =  " AND p.project_byear = '$budgetyear'  OR (budget_type IN ('5') AND project_byear = '$budgetyear_last')  ";
    //$budget_lastyear =  " AND p.project_byear IN ($byear_all_check)  ";
    $years_now = date("Y");
    //$budget_lastyear =  " AND p.project_byear IN ($years_now)  ";
}else {
    //$budgetyear_last = $budgetyear - 1;
    $budget_lastyear =  " AND p.project_byear = '$byear'   ";
}

//  echo $sql_test =  "SELECT count(1) FROM (SELECT * FROM ".DB_PREFIX."project_plan_main p
//  WHERE p.flag = '1'  $budget_lastyear  $search_data $worktype_data $expenses_group_data $expenses_type_data $projectdate_data $bureau_data $road_data $place_data $status_data $approve_data  $purchaseapprove_data )t WHERE $bureauid_search $search_data_project ";

?>
		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
                <i class="fas fa-list"></i>&nbsp;ข้อมูลแผนดำเนินโครงการทั้งหมด <?php //echo $budgetyear_th;?>
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<a href="dashboard.php?module=<?php echo $module;?>&page=project-plan-add" class="btn btn-success btn-sm font-weight-bold mr-2" title="เพิ่มรายการ"><i class="fa fa-plus-circle" title="เพิ่มโครงการ" data-toggle="tooltip"></i>เพิ่มแผนดำเนินโครงการ</a>

                        <a href="views/project-plan/project-plan-excel.php?&search=<?php echo $search;?>&worktype=<?php echo $worktype;?>&expenses_group=<?php echo $expenses_group;?>&expenses_type=<?php echo $expenses_type;?>&projectdate=<?php echo $projectdate;?>&bureau=<?php echo $bureau;?>&road=<?php echo $road;?>&place=<?php echo $place;?>&status=<?php echo $status;?>&approve=<?php echo $approve;?>&byear=<?php echo $byear;?>&purchaseapprove=<?php echo $purchaseapprove;?>&budget_type=<?php echo $budget_type;?>&plan_typeid=<?php echo $plan_typeid;?>&act=export" target="_blank" class="btn btn-info btn-sm font-weight-bold mr-2" title="ส่งออกข้อมูล Excel"><i class="fas fa-download " title="ส่งออกข้อมูล Excel" data-toggle="tooltip"></i></a>
					</div>
				</div>
			</div>



	<div class="card-body">

    <form class="form" enctype="multipart/form-data" method="GET">
    <input type="hidden" class="form-control"  name="act"  value="search"/>
    <input type="hidden" class="form-control"  name="module"  value="<?php echo $module;?>"/>
    <input type="hidden" class="form-control"  name="page"  value="<?php echo $page;?>"/>

    <div class="form-group row">


            <div class="col-lg-3">
                <label>หน่วยงาน</label>
                <select class="form-control " name="bureau" id="bureau" >
                   
                                <option value="" <?php if($bureau == ''){echo "selected";}?> >ทั้งหมด</option>
                         
                                <?php
                                $roleid = array('1', '2', '9','11'); // admin
                                if (in_array($logged_user_role_id, $roleid)){
                                        $bureauid = "";
                                }else{
                                        $bureauid = " AND b_id = '$logged_dept_id'  ";
                                        if($bureau == '99'){
                                            $bureauid = " AND b_id = '$bureau'  ";
                                        }
                                }
				
					$stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cbureau WHERE flag = 1  AND org_id = '$logged_org_id' $bureauid ");
					$stmt_user_role->execute();		
					while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
						{
						$id_selected = $row['b_id'];
						$title_selected = stripslashes($row['b_title']);
						?>
						<option value="<?php echo $id_selected;?>" <?php if($bureau == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
						<?php
						}
					?>
                    <option value="99" <?php if($bureau == '99'){echo "selected";}?> >ไม่ระบุหน่วยงาน</option>
                    </select>
             </div>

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

             <div class="col-lg-4">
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




             





             <div class="col-lg-2">
                <label>ปีงบ</label>
                <select class="form-control " name="byear" id="byear" >
                                <option value="" <?php if($byear == ""){echo "selected";}?> >ทั้งหมด</option>
                

                          <?php
                            //$years = $years+1;
			      $i_start = $i_start - 1;
                          for($i=$i_start; $i <= $i_stop+2; $i++) {
                            ${'years_' . $i} = ($years+2)-($i-1);
                            $budgetyear_check = ${'years_' . $i};
                              ?>
                                    <option value="<?php echo $budgetyear_check;?>" <?php if( $byear ==  $budgetyear_check){echo "selected";}?> ><?php echo $budgetyear_check+543;?></option>
                          <?php }
                          ?>
                              
                    </select>
             </div>


             <!-- <div class="col-lg-2">
				<label>รหัสโครงการ</label>
							<input type="text" class="form-control" placeholder="รหัสโครงการ"  name="projectcode" id="projectcode"  value="<?php echo $projectcode;?>"/>
			</div> -->

            <div class="col-lg-3">
                <label>แผนงาน</label>
                <select class="form-control " name="plan_typeid" id="plan_typeid">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cplan_type ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['plan_typeid'];
                                    $title_selected = stripslashes($row['plan_typename']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($plan_typeid == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
             </div>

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
    $sql = "SELECT count(1) FROM (SELECT * FROM ".DB_PREFIX."project_plan_main p
    WHERE p.flag = '1'  $budget_lastyear  $search_data $worktype_data $expenses_group_data $expenses_type_data  $bureau_data         $projectcode_search  $plan_typeid_data  )t WHERE $bureauid_search $search_data_project ";
    $numb_data = $conn->query($sql)->fetchColumn();

  
        if (!(isset($pagenum))) { $pagenum = 1; }
        if ($numb_data==0) { echo "No Data"; }
        else{
        $page_rows = 5;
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
          $sql = "SELECT * FROM (SELECT p.project_id,p.project_byear,p.project_name
        ,p.budget,b.b_title,wt.w_title ,eg.exp_title,et.e_title,p.bureau_id ,p.project_startdate,p.project_enddate ,pt.plan_typename,p.mission,p.project_type
        ,p.project_startmonth,p.project_startweek,p.project_endmonth,p.project_endweek,m.mission_name,pl.project_typename
        FROM project_plan_main p
        LEFT JOIN cwork_type wt ON p.work_typeid = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id
        LEFT JOIN cplan_type pt ON p.plan_typeid = pt.plan_typeid
        LEFT JOIN cplan_mission m ON p.mission = m.mission_id
        LEFT JOIN cplan_projecttype pl ON p.project_type = pl.project_typeid
        WHERE p.flag = '1' $budget_lastyear $search_data $worktype_data $expenses_group_data $expenses_type_data $projectdate_data $bureau_data        $projectcode_search  $plan_typeid_data   ORDER BY p.project_id DESC )t WHERE $bureauid_search  $search_data_project
        $max";	
        $stmt_data = $conn->prepare ($sql);
        $stmt_data->execute();		


    ?>


<span>จำนวน <?php echo $numb_data;?> รายการ</span>
<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip " id="tbData" style="margin-top: 13px !important; min-height: 300px;">
    <thead>
    <tr>
                        <th class="text-center" rowspan="2">ลำดับ</th>
                        <th rowspan="2">ปีงบ</th>
                        <th rowspan="2">ชื่อโครงการ</th>
                        <th rowspan="2">สัปดาห์ที่เริ่ม</th>
                        <th rowspan="2">เดือนที่เริ่ม</th>
                        <th rowspan="2">สัปดาห์ที่สิ้นสุด</th>
                        <th rowspan="2">เดือนที่สิ้นสุด</th>
                        <th rowspan="2">data</th>
                        
                        <?php
                        for ($m = 10; $m <= 12; $m++) { 
                            $month_name = month_to_thai(str_pad($m,2,"0",STR_PAD_LEFT));
                            ?>
                         <th class="text-center" colspan="4"><?php echo $month_name;?></th>
                        <?php }
                        for ($m = 1; $m <= 9; $m++) { 
                            $month_name = month_to_thai(str_pad($m,2,"0",STR_PAD_LEFT));
                            ?>
                         <th class="text-center" colspan="4"><?php echo $month_name;?></th>
                        <?php }
                        ?>
                       
       

    </tr>
    <tr>
                        
                        

                        <?php
                        for ($m = 10; $m <= 12; $m++) { ?>
                        <th class="text-center">1</th>
                        <th class="text-center">2</th>
                        <th class="text-center">3</th>
                        <th class="text-center">4</th>
                        <?php }
                        for ($m = 1; $m <= 9; $m++) { ?>
                         <th class="text-center">1</th>
                        <th class="text-center">2</th>
                        <th class="text-center">3</th>
                        <th class="text-center">4</th>
                        <?php }
                        ?>

                        
                        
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
                $project_code = $row['project_code'];
                $project_name = $row['project_name'];
                // $project_date = date_db_2form($row['project_date']);
                $project_byear = ($row['project_byear']+543);
                $w_title = $row['w_title'];
                $exp_title = $row['exp_title'];
                $e_title = $row['e_title'];
                $budget = number_format($row['budget'],2,".",",");
                $b_title = $row['b_title'];
                $project_startdate = date_db_2form($row['project_startdate']);
                $project_enddate = date_db_2form($row['project_enddate']);
                //$project_startmonth = month_to_thai_full($row['project_startmonth']);
                $project_startmonth = ($row['project_startmonth']*1);
                $project_startweek = $row['project_startweek'];
                //$project_endmonth = month_to_thai_full($row['project_endmonth']);
                $project_endmonth = ($row['project_endmonth']*1);
                $project_endweek = $row['project_endweek'];
                $mission = $row['mission_name'];
                $project_type = $row['project_typename'];
                $plan_typename = $row['plan_typename'];
                
                //$m_arr = [];

                if($project_startmonth > 9 ){
                    if($project_endmonth < 12){
                        $project_endmonth = $project_endmonth;
                    }else{
                        $project_endmonth = 12;
                    }
                    for ($mo = $project_startmonth; $mo <= $project_endmonth; $mo++) {
                           $m_arr_a[] = $mo;
                    }
                }


                if($project_startmonth > 0 ){

                    if($project_startmonth > 9){
                        $project_startmonth = 1;
                    }else{
                        $project_startmonth = $project_startmonth;
                    }


                        for ($mo = $project_startmonth; $mo <= $project_endmonth; $mo++) {
                               $m_arr_b[] = $mo;
                        }
                }






      

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <!-- <td><?php echo $project_code;?></td> -->
                            <td><?php echo $project_byear;?></td>
               
                            <td><a href="dashboard.php?module=<?php echo $module;?>&page=project-plan-add&projectid=<?php echo $projectid_enc;?>&act=<?php echo base64_encode('edit');?>" ><?php echo $project_name;?></a></td>
                            <td class="text-nowrap"><?php echo $project_startweek;?></td>
                            <td class="text-nowrap"><?php 
                            $project_startmonth_name = month_to_thai(str_pad($project_startmonth,2,"0",STR_PAD_LEFT));
                            echo $project_startmonth_name;?></td>
                            <td class="text-nowrap"><?php echo $project_endweek;?></td>
                            <td class="text-nowrap"><?php 
                            $project_endmonth_name = month_to_thai(str_pad($project_endmonth,2,"0",STR_PAD_LEFT));
                            echo $project_endmonth_name;?></td>
                            <td class="text-nowrap"><?php //print_r($m_arr_a); print_r($m_arr_b);?></td>
                            
                            
                           

                            <?php
                        for ($m = 10; $m <= 12; $m++) { 
                            if($project_startmonth > 0 ){
                                if (in_array($m, $m_arr_a)){
                                    $checked = "<i class='fas fa-minus text-info'></i>";
                                }else{
                                    $checked = "";
                                }
                            }
                            
                            ?>
                            <td><?php echo $checked;?></td>
                            <td><?php echo $checked;?></td>
                            <td><?php echo $checked;?></td>
                            <td><?php echo $checked;?></td>
                        <?php }
                        for ($m = 1; $m <= 9; $m++) { 

                            if($project_startmonth > 0 ){
                           
                                if (in_array($m, $m_arr_b)){
                                    $checked = "<i class='fas fa-minus text-info'></i>";
                                }else{
                                    $checked = "";
                                }
                            }
                            
                            ?>
                            <td><?php echo $checked;?></td>
                            <td><?php echo $checked;?></td>
                            <td><?php echo $checked;?></td>
                            <td><?php echo $checked;?></td>
                        <?php }
                        ?>



                           
                </tr>

            <?php 

$m_arr_a = null;
$m_arr_b = null;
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
$page_link = "dashboard.php?module=$module&page=$page&search=$search&worktype=$worktype&expenses_group=$expenses_group&expenses_type=$expenses_type&projectdate=$projectdate&bureau=$bureau&road=$road&place=$place&status=$status&approve=$approve&byear=$byear&purchaseapprove=$purchaseapprove&budget_type=$budget_type&plan_typeid=$plan_typeid&pagenum";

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
                            $.post("core/project-plan/project-plan-del.php", {id: id}, function(result){
                                //  $("test").html(result);
                                // console.log(result.code);
                                location.reload();
                            });
                        }
                    })
            }



</script>



