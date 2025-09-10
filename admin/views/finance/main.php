<?php

$search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$worktype = filter_input(INPUT_GET, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_GET, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_GET, 'expenses_type', FILTER_SANITIZE_STRING);
$byear = filter_input(INPUT_GET, 'byear', FILTER_SANITIZE_STRING);
$bureau = filter_input(INPUT_GET, 'bureau', FILTER_SANITIZE_STRING);
$financeapprove = filter_input(INPUT_GET, 'financeapprove', FILTER_SANITIZE_STRING);
$budget_type = filter_input(INPUT_GET, 'budget_type', FILTER_SANITIZE_STRING);
$contractnumber = filter_input(INPUT_GET, 'contractnumber', FILTER_SANITIZE_STRING);
$projectcode = filter_input(INPUT_GET, 'projectcode', FILTER_SANITIZE_STRING);

$byear_all = [];
for($i=$i_start; $i <= $i_stop; $i++) {
    
    ${'years_' . $i} = $years-($i-1);
    //$years_1; // ปีปัจจุบัน
    //$byear_all .= ",".${'years_' . $i};
    $byear_all[$i] = $years-($i-1);

}
$byear_all_check = implode(', ', $byear_all);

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
    $bureau_data = " AND p.bureau_id = '$bureau'   ";
}



$roleid = array('1', '2', '9','11'); // admin
if (in_array($logged_user_role_id, $roleid)){
        $bureauid_search = " t.project_id IS NOT NULL ";
}else{
        $bureauid_search = " t.project_id IS NOT NULL  AND t.bureau_id = '$logged_dept_id' ";
}


if($byear == ""){
    $budgetyear_last = $budgetyear - 1;
    //$budget_lastyear =  " AND p.project_byear = '$budgetyear'  OR (budget_type IN ('5') AND project_byear = '$budgetyear_last')  ";
    $budget_lastyear =  " AND p.project_byear IN ($byear_all_check)  ";
}else {
    //$budgetyear_last = $budgetyear - 1;
    $budget_lastyear =  " AND p.project_byear = '$byear'   ";
}


if ($financeapprove == '1') {
    // จ่ายครบ
    $financeapprove_data = " AND t.pay_success =  if(t.fine_status = '1', t.purchase_winprice - t.fine_pay , t.purchase_winprice )    ";
}else  if ($financeapprove == '2') {
    // จ่ายบางส่วน
    $financeapprove_data = " AND t.pay_success > 0 AND t.pay_success <  if(t.fine_status = '1', t.purchase_winprice - t.fine_pay , t.purchase_winprice )   ";
}else if ($financeapprove == 'all') {
    // จ่ายบางส่วน
    $financeapprove_data = " ";
}else {
    $financeapprove_data = " AND t.pay_success IS NULL   ";
}

if ($budget_type != '') {
    $budget_type_data = " AND p.budget_type = '$budget_type'  ";
}
if ($projectcode != '') {
    $projectcode_search = " AND p.project_code LIKE '%$projectcode%'   ";
}
if ($contractnumber != '') {
    $contractnumber_search = " AND p.contract_number LIKE '%$contractnumber%'   ";
}

?>
		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
                <i class="fas fa-list"></i>&nbsp;ข้อมูลโครงการชำระเงิน  <?php //echo $budgetyear_th;?>
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<!-- <a href="dashboard.php?module=<?php echo $module;?>&page=project-add" class="btn btn-success btn-sm font-weight-bold mr-2" title="เพิ่มรายการ"><i class="fa fa-plus-circle" title="เพิ่มรายการ" data-toggle="tooltip"></i>เพิ่มโครงการ</a> -->

                        <!-- <a href="views/healthcare/healthcare-main-excel.php?servicedate=<?php echo $service_date; ?>&servicetype=<?php echo $service_type; ?>&search=<?php echo $search;?>&act=export" target="_blank" class="btn btn-info btn-sm font-weight-bold mr-2" title="ส่งออกข้อมูล Excel"><i class="fas fa-download " title="ส่งออกข้อมูล Excel" data-toggle="tooltip"></i> ส่งออกข้อมูล</a> -->
                        <a href="views/finance/finance-main-excel.php?&search=<?php echo $search;?>&worktype=<?php echo $worktype;?>&expenses_group=<?php echo $expenses_group;?>&expenses_type=<?php echo $expenses_type;?>&projectdate=<?php echo $projectdate;?>&bureau=<?php echo $bureau;?>&road=<?php echo $road;?>&place=<?php echo $place;?>&status=<?php echo $status;?>&approve=<?php echo $approve;?>&byear=<?php echo $byear;?>&purchaseapprove=<?php echo $purchaseapprove;?>&budget_type=<?php echo $budget_type;?>&financeapprove=<?php echo $financeapprove;?>&act=export" target="_blank" class="btn btn-info btn-sm font-weight-bold mr-2" title="ส่งออกข้อมูล Excel"><i class="fas fa-download " title="ส่งออกข้อมูล Excel" data-toggle="tooltip"></i></a>
					</div>
				</div>
			</div>



	<div class="card-body">

    <form class="form" enctype="multipart/form-data" method="GET">
    <input type="hidden" class="form-control"  name="act"  value="search"/>
    <input type="hidden" class="form-control"  name="module"  value="<?php echo $module;?>"/>
    <input type="hidden" class="form-control"  name="page"  value="<?php echo $page;?>"/>

    <div class="form-group row">
            <!-- <div class="col-lg-2">
				<label>วันที่รับบริการ</label>
				<input type="text" class="form-control"  name="servicedate" id="servicedate" placeholder="วันที่รับบริการ" value="<?php echo $service_date;?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div> -->

            <div class="col-lg-3">
                <label>หน่วยงาน</label>
                <select class="form-control " name="bureau" id="bureau" >
                                <option value="" <?php if($worktype == ''){echo "selected";}?> >ทั้งหมด</option>
                         
                                <?php

$roleid = array('1', '2', '9','11'); // admin
if (in_array($logged_user_role_id, $roleid)){
        $bureauid = "";
}else{
        $bureauid = " AND b_id = '$logged_dept_id' ";
}
				
					$stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cbureau WHERE flag = 1  AND org_id = '$logged_org_id'  $bureauid ");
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

             <div class="col-lg-2">
				<label>งบประมาณ</label>
                    <select class="form-control " name="budget_type" id="budget_type">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cbudget_type WHERE flag = '1'  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['bg_id'];
                                    $title_selected = stripslashes($row['bg_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($budget_type == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>


             <div class="col-lg-2">
                <label>สถานะจ่ายเงิน</label>
                <select class="form-control " name="financeapprove" id="financeapprove" >
                       <option value="all" <?php if($financeapprove == 'all' ){echo "selected";} ?>>-ทั้งหมด-</option>
                       <option value="0" <?php if($financeapprove == '0' OR $financeapprove == '' ){echo "selected";} ?>>W-รอดำเนินการ</option>
                       <option value="1" <?php if($financeapprove == '1' ){echo "selected";} ?>>A-จ่ายเงินเรียบร้อย</option>
                       <option value="2" <?php if($financeapprove == '2' ){echo "selected";} ?>>P-กำลังจ่ายเงิน</option>
  
                    </select>
             </div>

             <div class="col-lg-1">
                <label>ปีงบ</label>
                <select class="form-control " name="byear" id="byear" >
                                <option value="" <?php if($byear == ""){echo "selected";}?> >ทั้งหมด</option>
                                 <!--  <option value="1" <?php if($byear == "1"){echo "selected";}?> ><?php echo $budgetyear+543;?></option>
                               <option value="2" <?php if($byear == "2"){echo "selected";}?> ><?php echo "งบประมาณค้างจ่ายปี ".(($budgetyear-1)+543);?></option>
                                
                          -->

                           <?php
                          for($i=0; $i <= $i_stop+2; $i++) {
                            ${'years_' . $i} = ($years+2)-($i-1);
                            $budgetyear_check = ${'years_' . $i};
                              ?>
                                    <option value="<?php echo $budgetyear_check;?>" <?php if( $byear ==  $budgetyear_check){echo "selected";}?> ><?php echo $budgetyear_check+543;?></option>
                          <?php }
                          ?>
                              
                    </select>
             </div>
             <div class="col-lg-2">
				<label>รหัสโครงการ</label>
							<input type="text" class="form-control" placeholder="รหัสโครงการ"  name="projectcode" id="projectcode"  value="<?php echo $projectcode;?>"/>
			</div>

            <div class="col-lg-2">
				<label>เลขที่สัญญา</label>
							<input type="text" class="form-control" placeholder="เลขที่สัญญา"  name="contractnumber" id="contractnumber"  value="<?php echo $contractnumber;?>"/>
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

    if($logged_user_role_id == '1'){
        $conditions = " ";
    }else{
        $conditions = " AND s.org_id = '$logged_org_id' ";
    }

    $sql_count = "SELECT count(1) FROM (
        SELECT p.*,pay.pay_success FROM ".DB_PREFIX."project p
    LEFT JOIN (
        SELECT pp.project_id,sum(pp.payment_amount) AS pay_success 
        FROM project_payment pp WHERE pp.flag = '1'
        GROUP BY pp.project_id
    )pay ON p.project_id = pay.project_id
    WHERE p.flag = '1' $budget_lastyear AND p.project_purchase = '1' AND p.purchase_approve = '1' AND p.supplies_approve = '1' AND p.contract_approve = '1' $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data  $budget_type_data $projectcode_search $contractnumber_search
    )t WHERE $bureauid_search $financeapprove_data ";
    $numb_data = $conn->query($sql_count)->fetchColumn();

  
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
        $stmt_data = $conn->prepare ("SELECT * FROM ( SELECT p.project_id,p.project_byear,p.project_name,p.project_code,p.project_place,p.road,p.ampur_name
        ,p.budget_approve,p.budget_balance,s.sts_name,p.project_date,a.approve_name
        ,wt.w_title ,eg.exp_title,et.e_title  ,b.b_title,p.purchase_winprice,p.bureau_id,pay.pay_success,p.fine_rate,p.fine_day,p.fine_pay,p.fine_status,p.fine_desc
        FROM ".DB_PREFIX."project p
        LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
        LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
        LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id 
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id 
        LEFT JOIN (
            SELECT pp.project_id,sum(pp.payment_amount) AS pay_success 
            FROM project_payment pp WHERE pp.flag = '1'
            GROUP BY pp.project_id
        )pay ON p.project_id = pay.project_id
        WHERE p.flag = '1' $budget_lastyear AND p.project_purchase = '1' AND p.purchase_approve = '1' AND p.supplies_approve = '1' AND p.contract_approve = '1' $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $budget_type_data $projectcode_search $contractnumber_search
        ORDER BY p.project_id DESC)t WHERE $bureauid_search $financeapprove_data
        $max");
        $stmt_data->execute();		


    ?>


<span>จำนวน <?php echo $numb_data;?> รายการ</span>
<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip " id="tbData" style="margin-top: 13px !important; min-height: 300px;">
    <thead>
    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>หน่วยงาน</th>
                        <th>งาน</th>
                        <th>หมวดรายจ่าย</th>
                        <th>ประเภทรายจ่าย</th>
                        <th>รหัสโครงการ</th>
                        <th>ปีงบ</th>
                        <th>ชื่อโครงการ</th>
                        <th>ชื่อถนน</th>
                        <th>สถานที่</th>
                        <!-- <th>สถานะอนุมัติ</th> -->
                        <th>ราคาชนะ</th>
                        <th>ค่าปรับ</th>
                        <th>จ่ายแล้ว</th>
                        <th>สถานะจ่ายเงิน</th>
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

                $projectid = $row['project_id'];
                $projectid_enc = base64_encode($projectid);
                $project_name = $row['project_name'];
                $project_code = $row['project_code'];
                $project_byear = ($row['project_byear']+543);
                $w_title = $row['w_title'];
                $exp_title = $row['exp_title'];
                $e_title = $row['e_title'];
                $road = $row['road'];
                $project_place = $row['project_place'];
                $ampur_name = $row['ampur_name'];
                $budget_approve = number_format($row['budget_approve'],2,".",",");
                $budget_balance = number_format($row['budget_balance'],2,".",",");
                $sts_name = $row['sts_name'];
                $approve_name = $row['approve_name'];
                $b_title = $row['b_title'];
                $fine_pay = $row['fine_pay'];
                $purchase_winprice = number_format($row['purchase_winprice'],2,".",",");
                $fine_status = $row['fine_status'];
                if($fine_status == '1'){
                    $fine_pay_show = number_format($fine_pay,2,".",",");
                    $pay_total =  $purchase_winprice - $fine_pay;
                }else{
                    $fine_pay_show = '0.00';
                    $pay_total =  $purchase_winprice;
                }
             
                

                // $sql_ampur = "SELECT sum(pp.payment_amount) AS pay_success FROM project_payment pp WHERE pp.project_id = '$projectid' AND pp.flag = '1'";
                // $stmt_data_ampur = $conn->prepare ($sql_ampur);
                // $stmt_data_ampur->execute();	
                // $row_ampur = $stmt_data_ampur->fetch(PDO::FETCH_ASSOC);
                $pay_success = $row['pay_success'];
                $pay_success = number_format($pay_success,2,".",",");
                
               

                if($pay_success == '0.00'){
                    $pay_status = "<i class='fas fa-hourglass-half text-warning'></i> W";
                }else if($pay_success >= $pay_total  ){
                    $pay_status = "<i class='fas fa-check-square text-success'></i> A";
                }else {
                    $pay_status = "<i class='fas fa-file-invoice-dollar text-info'></i> P"; 
                }
      

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td><?php echo $b_title;?></td>
                            <td><?php echo $w_title;?></td>
                            <td><?php echo $exp_title;?></td>
                            <td><?php echo $e_title;?></td>
                            <td><?php echo $project_code;?></td>
                            <td><?php echo $project_byear;?></td>
                            <td><?php echo $project_name;?></td>
                            <td><?php echo $road;?></td>
                            <td><?php echo $project_place;?></td>
                            <!-- <td><?php echo $approve_name;?></td> -->
                            <td class="text-right"><?php echo $purchase_winprice;?></td>
                            <td class="text-right"><?php echo $fine_pay_show;?></td>
                            <td class="text-right"><?php echo $pay_success;?></td>
                            <td class="text-center"><?php echo $pay_status;?></td>
                            <!-- <td class="text-center"><i class="fas fa-file-download text-info"></i></td> -->
                            

                            
                            
                            <!--<td class="text-center"><span class="label label-lg label-light-<?php echo $status_color;?> label-inline"><?php echo $status_title;?></span></td>-->
                            <td class="text-center text-nowrap">
                                            <a href="dashboard.php?module=<?php echo $module;?>&page=finance-add&projectid=<?php echo $projectid_enc;?>&act=<?php echo base64_encode('edit');?>" class="navi-link" title="บันทึกจ่ายเงิน">
                                                <span class="navi-icon"><i class="fas fa-edit text-primary"></i></span>
                                            </a>

                                           
                            <!--begin::Dropdown-->
                                <!-- <div class="dropdown">
                                    <a href="#" class="btn btn-clean btn-icon" data-toggle="dropdown">
                                        <i class="ki ki-bold-more-hor font-size-md"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                    
                                    <ul class="navi navi-hover py-1">


                                        <li class="navi-item">
                                            <a href="dashboard.php?module=<?php echo $module;?>&page=finance-add&projectid=<?php echo $projectid_enc;?>&act=<?php echo base64_encode('edit');?>" class="navi-link">
                                                <span class="navi-icon"><i class="fas fa-edit"></i></span>
                                                <span class="navi-text">บันทึกจ่ายเงิน</span>
                                            </a>
                                        </li>

                                        
                                        </li>

                                    </ul>
                                 
                                    </div>
                                </div> -->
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
$page_link = "dashboard.php?module=$module&page=main&search=$search&worktype=$worktype&expenses_group=$expenses_group&expenses_type=$expenses_type&financeapprove=$financeapprove&budget_type=$budget_type&byear=$byear&pagenum";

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
$('#servicedate').datepicker({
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



