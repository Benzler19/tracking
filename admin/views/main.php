<?php

$worktype = filter_input(INPUT_GET, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_GET, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_GET, 'expenses_type', FILTER_SANITIZE_STRING);
$bureau = filter_input(INPUT_GET, 'bureau', FILTER_SANITIZE_STRING);
$budget_type = filter_input(INPUT_GET, 'budget_type', FILTER_SANITIZE_STRING);

if ($bureau != '') {

    $stmt_data = $conn->prepare ("SELECT * FROM ".DB_PREFIX."cbureau WHERE flag = 1  AND org_id = '$logged_org_id' AND b_id = '$bureau' ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    $bureau_name = $row['b_title'];

    $bureau_search = " AND p.bureau_id = '$bureau'   ";
}else{
    $bureau_name = "ทุกหน่วยงาน";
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

if ($budget_type != '') {
    $budget_type_data = " AND p.budget_type = '$budget_type'  ";
}




?>
		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
                DASHBOARD สรุปช้อมูลโครงการ 3 ปีงบประมาณ
				</h3>
				<div class="card-toolbar">
					<!-- <div class="example-tools justify-content-center">
						<span class="example-toggle" data-toggle="tooltip" title="View code"></span>
						<span class="example-copy" data-toggle="tooltip" title="Copy code"></span>
					</div> -->

                    <div class="example-tools justify-content-center">
						<a href="#ModalByear" data-toggle="modal"  class="btn btn-success btn-sm font-weight-bold mr-2" title="เปลี่ยนปีงบ"><i class="fas fa-retweet" title="เปลี่ยนปีงบ" data-toggle="tooltip"></i>เปลี่ยนปีงบแสดงข้อมูล</a>

                        <!-- <a href="views/healthcare/healthcare-main-excel.php?projectdate=<?php echo $service_date; ?>&servicetype=<?php echo $service_type; ?>&search=<?php echo $search;?>&act=export" target="_blank" class="btn btn-info btn-sm font-weight-bold mr-2" title="ส่งออกข้อมูล Excel"><i class="fas fa-download " title="ส่งออกข้อมูล Excel" data-toggle="tooltip"></i> ส่งออกข้อมูล</a> -->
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


            <div class="col-lg-2">
                <label>หน่วยงาน</label>
                <select class="form-control " name="bureau" id="bureau" >
                                <option value="" <?php if($bureau == ''){echo "selected";}?> >ทั้งหมด</option>
                         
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

             <div class="col-lg-2">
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
                <div class="input-group">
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
                    <div class="input-group-append">
								<button class="btn btn-primary" type="submit" ><i class="fas fa-search"></i></button>
							</div>
						</div>
				
			</div>




            

            </div>

    </form> 



    <?php

for($i=$i_start; $i <= $i_stop; $i++) {
    
${'years_' . $i} = $years-($i-1);
//$years_1; // ปีปัจจุบัน
$budgetyear_check = ${'years_' . $i};
    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.project_approve = '2',1,0)) AS project_approve
    ,SUM(if(p.project_purchase = '1',1,0)) AS project_purchase
    ,SUM(budget_approve) AS budget_approve
    ,SUM(budget_balance) AS budget_balance
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear_check'  $worktype_data   $expenses_group_data  $expenses_type_data  $bureau_data  $budget_type_data ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @${'numb_project_all_' . $i} = number_format($row['project_all'],0,".",",");
    @${'numb_project_approve_' . $i} = number_format($row['project_approve'],0,".",",");
    @${'num_project_purchase_' . $i} = number_format($row['project_purchase'],0,".",",");
    @${'num_project_purchase_wait_' . $i} = number_format($row['project_approve']-$row['project_purchase'],0,".",",");
    //@${'sum_project_approve_percent_' . $i} = number_format((($row['project_purchase']/$row['project_approve'])*100),2,".",",");
    if($purchase_unapprove == '0' OR $project_all == '0'){

        @${'sum_project_approve_percent_' . $i} = 0.00;
    }else{
        @${'sum_project_approve_percent_' . $i} = number_format((($row['project_purchase']/$row['project_approve'])*100));
    }
    @${'sum_budget_approve_' . $i} = number_format($row['budget_approve'],2,".",",");

    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.purchase_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.purchase_approve IS NULL,1,0)) AS purchase_unapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear_check' AND p.project_purchase = '1'  $worktype_data   $expenses_group_data  $expenses_type_data  $bureau_data  $budget_type_data   ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @${'sum_purchase_approve_' . $i} = number_format($row['project_all'],0,".",",");
    @${'sum_purchase_approve_success_' . $i}  = number_format($row['purchase_approve'],0,".",",");
    @${'sum_purchase_approve_wait_' . $i}= number_format($row['project_all']-$row['purchase_approve'],0,".",",");
    //@${'sum_purchase_approve_percent_' . $i} = number_format((($row['purchase_approve']/$row['project_all'])*100),2,".",",");
    //@${'sum_purchase_approve_percent_' . $i} = number_format((($row['purchase_approve']/$row['project_all'])*100));
    $purchase_approve = $row['purchase_approve'];
    $project_all = $row['project_all'];

    $purchase_approve = $row['purchase_approve'];

    if($purchase_approve == '0' OR $project_all == '0'){
        @${'sum_purchase_approve_percent_' . $i} = 0;
    }else{
        @${'sum_purchase_approve_percent_' . $i} = number_format((($purchase_approve/$project_all)*100));
    }



    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.supplies_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.supplies_approve = '0',1,0)) AS purchase_unapprove
    ,SUM(if(p.supplies_approve = '2',1,0)) AS purchase_waitapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear_check' AND p.project_purchase = '1'  AND p.purchase_approve = '1'  $worktype_data   $expenses_group_data  $expenses_type_data  $bureau_data  $budget_type_data  ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @${'sum_purchase_' . $i} = number_format($row['project_all'],0,".",",");
    @${'sum_purchase_success_' . $i} = number_format($row['purchase_approve'],0,".",",");
    @${'sum_purchase_wait_' . $i} = number_format($row['purchase_unapprove'],0,".",",");
    @${'sum_purchase_waitapprove_' . $i} = number_format($row['purchase_waitapprove'],0,".",",");
    
    //@${'sum_purchase_wait_percent_' . $i} = number_format(((@$row['purchase_approve']/@$row['project_all'])*100),2,".",",");
    //@${'sum_purchase_wait_percent_' . $i} = number_format(((@$row['purchase_approve']/@$row['project_all'])*100));

    $purchase_unapprove = $row['purchase_unapprove'];
    $purchase_waitapprove = $row['purchase_waitapprove'];
    $project_all = $row['project_all'];
    if($purchase_unapprove == '0' OR $project_all == '0'){
        @${'sum_purchase_wait_percent_' . $i} = 0;
    }else{
        @${'sum_purchase_wait_percent_' . $i} = number_format((($purchase_unapprove/$project_all)*100));
    }

    if($purchase_waitapprove == '0' OR $project_all == '0'){
        @${'sum_purchase_waitapprove_percent_' . $i} = 0;
    }else{
        @${'sum_purchase_waitapprove_percent_' . $i} = number_format((($purchase_waitapprove/$project_all)*100));
    }



    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.contract_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.contract_approve IS NULL,1,0)) AS purchase_unapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear_check' AND p.project_purchase = '1'  AND p.purchase_approve = '1'  AND p.supplies_approve = '1'  $worktype_data   $expenses_group_data  $expenses_type_data  $bureau_data  $budget_type_data  ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @${'sum_receive_' . $i} = number_format($row['project_all'],0,".",",");
    @${'sum_receive_success_' . $i} = number_format($row['purchase_approve'],0,".",",");
    @${'sum_receive_wait_' . $i} = number_format($row['project_all']-$row['purchase_approve'],0,".",",");
    //@${'sum_receive_percent_' . $i} = number_format((($row['purchase_approve']/$row['project_all'])*100),2,".",",");
    //@${'sum_receive_percent_' . $i} = number_format((($row['purchase_approve']/$row['project_all'])*100));

    $purchase_approve = $row['purchase_approve'];
    $project_all = $row['project_all'];
    if($purchase_approve == '0' OR $project_all == '0'){
        @${'sum_receive_percent_' . $i} = 0;
    }else{
        @${'sum_receive_percent_' . $i} = number_format((($purchase_approve/$project_all)*100));
    }
    


    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.contract_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.contract_approve IS NULL,1,0)) AS purchase_unapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear_check' AND p.project_purchase = '1'  AND p.purchase_approve = '1'  AND p.supplies_approve = '1' AND p.contract_approve = '1'  $worktype_data   $expenses_group_data  $expenses_type_data  $bureau_data  $budget_type_data  ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @${'sum_finance_' . $i} = number_format($row['project_all'],0,".",",");
    @${'sum_finance_success_' . $i} = number_format($row['purchase_approve'],0,".",",");
    @${'sum_finance_wait_' . $i} = number_format($row['purchase_unapprove'],0,".",",");
    //@${'sum_finance_percent_' . $i} = number_format((($row['purchase_approve']/$row['project_all'])*100),2,".",",");
    $purchase_approve = $row['purchase_approve'];
    $project_all = $row['project_all'];
    if($purchase_approve == '0' OR $project_all == '0'){
        @${'sum_finance_percent_' . $i} = 0;
    }else{
        @${'sum_finance_percent_' . $i} = number_format((($purchase_approve/$project_all)*100));
    }
    
   
    //@${'sum_finance_percent_' . $i} =  var_dump(@${'sum_finance_percent_' . $i}, is_nan(@${'sum_finance_percent_' . $i})); ;
        
    
}
	?>



                     

<!-- ########## -->


        
<div class="row">

<div class="col-xl-4">

<div class="card card-custom gutter-b" style="height: 350px">
        <div class="card-body">
            <h5 class="card-title"> (1) โครงการทั้งหมด</h5>
                <?php
                for($i=$i_start; $i <= $i_stop; $i++) {
                    ${'years_' . $i} = $years-($i-1);
                    if($i == '1'){
                        $colors = "success";
                    }else if($i == '2'){
                        $colors = "info";
                    }else {
                        $colors = "warning";
                    }
                ?>
                <div class="text-end">
                    <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> ปีงบ <?php echo ${'years_' . $i}+543;?> จำนวน <?php echo ${'numb_project_approve_' . $i};?> โครงการ</h5>
                    <span class="text-muted"><a href="dashboard.php?act=search&module=project&page=main&bureau=<?php echo $bureau;?>&worktype=<?php echo $worktype;?>&expenses_group=<?php echo $expenses_group;?>&expenses_type=<?php echo $expenses_type;?>&budget_type=<?php echo $budget_type;?>&byear=<?php echo ${'years_' . $i};?>"> W-รออนุมัติจัดซื้อจัดจ้าง <?php echo ${'num_project_purchase_wait_' . $i};?> โครงการ</a></span>
                </div>
                <span class="text-<?php echo $colors;?>"><?php echo ${'sum_project_approve_percent_' . $i};?> %</span>
                <div class="progress" >
                    <div class="progress-bar bg-<?php echo $colors;?>" role="progressbar"
                        style="width: <?php echo ${'sum_project_approve_percent_' . $i};?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <br>
                <?php } ?>
        </div>
    </div>

</div>

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 350px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(2) อนุมัติจัดซื้อจัดจ้าง</h5>
                                                    <?php
                                                    for($i=$i_start; $i <= $i_stop; $i++) {
                                                        ${'years_' . $i} = $years-($i-1);
                                                        if($i == '1'){
                                                            $colors = "success";
                                                        }else if($i == '2'){
                                                            $colors = "info";
                                                        }else {
                                                            $colors = "warning";
                                                        }
                                                        
                                                    ?>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> ปีงบ <?php echo ${'years_' . $i}+543;?> จำนวน <?php echo ${'sum_purchase_approve_' . $i};?> โครงการ</h5>
                                                            <span class="text-muted"><a href="dashboard.php?act=search&module=purchase&page=main&bureau=<?php echo $bureau;?>&worktype=<?php echo $worktype;?>&expenses_group=<?php echo $expenses_group;?>&expenses_type=<?php echo $expenses_type;?>&budget_type=<?php echo $budget_type;?>&byear=<?php echo ${'years_' . $i};?>">W-รออนุมัติ <?php echo ${'sum_purchase_approve_wait_' . $i};?> โครงการ</a></span>
                                                        </div>
                                                        <span class="text-<?php echo $colors;?>"><?php echo ${'sum_purchase_approve_percent_' . $i};?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-<?php echo $colors;?>" role="progressbar"
                                                                style="width: <?php echo ${'sum_purchase_approve_percent' . $i};?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                        <br>
                                                        <?php } ?>
                
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 470px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(3) จัดซื้อจัดจ้าง</h5>
                                                    <?php
                                                    for($i=$i_start; $i <= $i_stop; $i++) {
                                                        ${'years_' . $i} = $years-($i-1);
                                                        if($i == '1'){
                                                            $colors = "success";
                                                        }else if($i == '2'){
                                                            $colors = "info";
                                                        }else {
                                                            $colors = "warning";
                                                        }
                                                        
                                                    ?>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> ปีงบ <?php echo ${'years_' . $i}+543;?> จำนวน <?php echo ${'sum_purchase_' . $i};?> โครงการ</h5>
                                                            <span class="text-muted"><a href="dashboard.php?act=search&module=supplies&page=main&bureau=<?php echo $bureau;?>&worktype=<?php echo $worktype;?>&expenses_group=<?php echo $expenses_group;?>&expenses_type=<?php echo $expenses_type;?>&budget_type=<?php echo $budget_type;?>&byear=<?php echo ${'years_' . $i};?>">W-รอดำเนินการ <?php echo ${'sum_purchase_wait_' . $i};?>  โครงการ</a></span>
                                                          
                                                        </div>
                                                        <span class="text-<?php echo $colors;?>"><?php echo ${'sum_purchase_wait_percent_' . $i};?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-<?php echo $colors;?>" role="progressbar"
                                                                style="width: <?php echo ${'sum_purchase_wait_percent_' . $i};?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>

                                                        <div class="text-end">
                                                           
                                                          
                                                            <span class="text-muted"><a href="dashboard.php?act=search&module=supplies&page=main&bureau=<?php echo $bureau;?>&worktype=<?php echo $worktype;?>&expenses_group=<?php echo $expenses_group;?>&expenses_type=<?php echo $expenses_type;?>&budget_type=<?php echo $budget_type;?>&byear=<?php echo ${'years_' . $i};?>&suppliesapprove=2">C-ก่อหนี้ผูกพัน รอส่งมอบ <?php echo ${'sum_purchase_waitapprove_' . $i};?>  โครงการ</a></span>
                                                        </div>
                                                        <span class="text-<?php echo $colors;?>"><?php echo ${'sum_purchase_waitapprove_percent_' . $i};?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-<?php echo $colors;?>" role="progressbar"
                                                                style="width: <?php echo ${'sum_purchase_waitapprove_percent_' . $i};?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>

                                                        <br>
                                                        <?php } ?>
                                                </div>
                                            </div>

                                        </div>

</div>
<div class="row">

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 350px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(4) ดำเนินการตรวจรับ</h5>
                                                    <?php
                                                    for($i=$i_start; $i <= $i_stop; $i++) {
                                                        ${'years_' . $i} = $years-($i-1);
                                                        if($i == '1'){
                                                            $colors = "success";
                                                        }else if($i == '2'){
                                                            $colors = "info";
                                                        }else {
                                                            $colors = "warning";
                                                        }
                                                        
                                                    ?>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i>  ปีงบ <?php echo ${'years_' . $i}+543;?> จำนวน <?php echo ${'sum_receive_' . $i};?> โครงการ</h5>
                                                            <span class="text-muted"><a href="dashboard.php?act=search&module=contract&page=main&bureau=<?php echo $bureau;?>&worktype=<?php echo $worktype;?>&expenses_group=<?php echo $expenses_group;?>&expenses_type=<?php echo $expenses_type;?>&budget_type=<?php echo $budget_type;?>&byear=<?php echo ${'years_' . $i};?>">W-รออนุมัติ <?php echo @${'sum_receive_wait_' . $i};?> โครงการ</a></span>
                                                        </div>
                                                        <span class="text-<?php echo $colors;?>"><?php echo @${'sum_receive_percent_' . $i};?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-<?php echo $colors;?>" role="progressbar"
                                                                style="width: <?php echo @${'sum_receive_percent_' . $i};?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                        <br>
                                                        <?php } ?>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 350px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(5) การเงิน</h5>
                                                    <?php
                                                    for($i=$i_start; $i <= $i_stop; $i++) {
                                                        ${'years_' . $i} = $years-($i-1);
                                                        if($i == '1'){
                                                            $colors = "success";
                                                        }else if($i == '2'){
                                                            $colors = "info";
                                                        }else {
                                                            $colors = "warning";
                                                        }
                                                       
                                                    ?>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> ปีงบ <?php echo ${'years_' . $i}+543;?> จำนวน <?php echo ${'sum_finance_' . $i};?> โครงการ</h5>
                                                            <span class="text-muted">&nbsp;</span>
                                                        </div>
                                                        <span class="text-<?php echo $colors;?>"><?php echo ${'sum_finance_percent_' . $i};?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-<?php echo $colors;?>" role="progressbar"
                                                                style="width: <?php echo ${'sum_finance_percent_' . $i};?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                        <br>
                                                        <?php } ?>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="col-xl-4">

                                            <div class="card card-custom gutter-b" style="height: 350px">
                                                    <div class="card-body">
                                                        <h5 class="card-title"><i class="fas fa-file-invoice-dollar fa-3x text-success"></i> งบอนุมัติ</h5>
                                                        <?php
                                                        for($i=$i_start; $i <= $i_stop; $i++) {
                                                            ${'years_' . $i} = $years-($i-1);
                                                            if($i == '1'){
                                                                $colors = "success";
                                                            }else if($i == '2'){
                                                                $colors = "info";
                                                            }else {
                                                                $colors = "warning";
                                                            }
                                                            
                                                        ?>
                                                            <div class="text-end">
                                                                <h5 class="font-light mb-0"><i class="fas fa-check-circle text-<?php echo $colors;?>"></i> ปีงบ <?php echo ${'years_' . $i}+543;?> จำนวน <?php echo ${'sum_budget_approve_' . $i};?> บาท</h5>
                                                                <span class="text-muted">&nbsp;</span>
                                                            </div>
                           
                                                            <br>
                                                            <?php } ?>
                                                    </div>
                                                </div>

                                            </div>


				</div>




<!-- ########## ปัจจุบัน-->
<!--begin::Card-->
<div class="card card-custom gutter-b example example-compact ">
			<div class="card-header bg-primary">
				<h3 class="card-title">
                สรุปโครงการ ปีงบ <?php echo $budgetyear_th;?>
				</h3>
				<div class="card-toolbar">

                    <div class="example-tools justify-content-center">
						<a href="#ModalByear" data-toggle="modal"  class="btn btn-success btn-sm font-weight-bold mr-2" title="เปลี่ยนปีงบ"><i class="fas fa-retweet" title="เปลี่ยนปีงบ" data-toggle="tooltip"></i>เปลี่ยนปีงบแสดงข้อมูล</a>
					</div>
				</div>
			</div>


	<div class="card-body">


<?php

    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.project_approve = '2',1,0)) AS project_approve
    ,SUM(if(p.project_purchase = '1',1,0)) AS project_purchase
    ,SUM(budget_approve) AS budget_approve
    ,SUM(budget_balance) AS budget_balance
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear'  ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    $numb_project_all = number_format($row['project_all'],0,".",",");
    @$numb_project_approve = number_format($row['project_approve'],0,".",",");
    
    @$num_project_purchase = number_format($row['project_purchase'],0,".",",");
    @$num_project_purchase_wait = number_format($row['project_approve']-$row['project_purchase'],0,".",",");
    //@$sum_project_approve_percent = number_format((($row['project_purchase']/$row['project_approve'])*100),2,".",",");
    @$sum_project_approve_percent = number_format((($row['project_purchase']/$row['project_approve'])*100));
    @$sum_budget_approve = number_format($row['budget_approve'],2,".",",");
    @$sum_budget_balance = number_format($row['budget_balance'],2,".",",");


    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.purchase_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.purchase_approve IS NULL,1,0)) AS purchase_unapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear' AND p.project_purchase = '1' ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @$sum_purchase_approve = number_format($row['project_all'],0,".",",");
    @$sum_purchase_approve_success = number_format($row['purchase_approve'],0,".",",");
    @$sum_purchase_approve_wait = number_format($row['project_all']-$row['purchase_approve'],0,".",",");
    //@$sum_purchase_approve_percent = number_format((($row['purchase_approve']/$row['project_all'])*100),2,".",",");
    @$sum_purchase_approve_percent = number_format((($row['purchase_approve']/$row['project_all'])*100));

    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.supplies_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.supplies_approve IS NULL,1,0)) AS purchase_unapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear' AND p.project_purchase = '1'  AND p.purchase_approve = '1'  ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @$sum_purchase = number_format($row['project_all'],0,".",",");
    @$sum_purchase_success = number_format($row['purchase_approve'],0,".",",");
    @$sum_purchase_wait = number_format($row['project_all']-$row['purchase_approve'],0,".",",");
    //@$sum_purchase_percent = number_format((($row['purchase_approve']/$row['project_all'])*100),2,".",",");
    @$sum_purchase_percent = number_format((($row['purchase_approve']/$row['project_all'])*100));


    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.contract_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.contract_approve IS NULL,1,0)) AS purchase_unapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear' AND p.project_purchase = '1'  AND p.purchase_approve = '1'  AND p.supplies_approve = '1'  ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @$sum_receive = number_format($row['project_all'],0,".",",");
    @$sum_receive_success = number_format($row['purchase_approve'],0,".",",");
    @$sum_receive_wait = number_format($row['project_all']-$row['purchase_approve'],0,".",",");
    //@$sum_receive_percent = number_format((($row['purchase_approve']/$row['project_all'])*100),2,".",",");
    @$sum_receive_percent = number_format((($row['purchase_approve']/$row['project_all'])*100));


    $stmt_data = $conn->prepare ("SELECT COUNT(1) AS project_all
    ,SUM(if(p.contract_approve = '1',1,0)) AS purchase_approve
    ,SUM(if(p.contract_approve IS NULL,1,0)) AS purchase_unapprove
    FROM project p 
    WHERE p.flag = '1' AND p.project_byear = '$budgetyear' AND p.project_purchase = '1'  AND p.purchase_approve = '1'  AND p.supplies_approve = '1' AND p.contract_approve = '1'  ");
    $stmt_data->execute();	
    $row = $stmt_data->fetch(PDO::FETCH_ASSOC);
    @$sum_finance = number_format($row['project_all'],0,".",",");
    @$sum_finance_success = number_format($row['purchase_approve'],0,".",",");
    @$sum_finance_wait = number_format($row['purchase_unapprove'],0,".",",");
    //@$sum_finance_percent = number_format((($row['purchase_approve']/$row['project_all'])*100),2,".",",");
    @$sum_finance_percent = number_format((($row['purchase_approve']/$row['project_all'])*100));
	?>


                            <div class="row">

                            <div class="col-xl-4">

<div class="card card-custom gutter-b" style="height: 150px">
        <div class="card-body">
            <h5 class="card-title"> (1) โครงการทั้งหมด</h5>
                <div class="text-end">
                    <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> <?php echo $numb_project_approve;?> โครงการ</h5>
                    <span class="text-muted"> W-รออนุมัติจัดซื้อจัดจ้าง <?php echo $num_project_purchase_wait;?> โครงการ</span>
                </div>
                <span class="text-success"><?php echo $sum_project_approve_percent;?> %</span>
                <div class="progress">
                    <div class="progress-bar bg-success" role="progressbar"
                        style="width: <?php echo $sum_project_approve_percent;?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
        </div>
    </div>

</div>

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 150px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(2) อนุมัติจัดซื้อจัดจ้าง</h5>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> <?php echo $sum_purchase_approve;?> โครงการ</h5>
                                                            <span class="text-muted">W-รออนุมัติ <?php echo $sum_purchase_approve_wait;?> โครงการ</span>
                                                        </div>
                                                        <span class="text-success"><?php echo $sum_purchase_approve_percent;?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: <?php echo $sum_purchase_approve_percent;?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 150px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(3) จัดซื้อจัดจ้าง</h5>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> <?php echo $sum_purchase;?> โครงการ</h5>
                                                            <span class="text-muted">W-รออนุมัติ <?php echo $sum_purchase_wait;?> โครงการ</span>
                                                        </div>
                                                        <span class="text-success"><?php echo $sum_purchase_percent;?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: <?php echo $sum_purchase_percent;?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 150px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(4) ดำเนินการตรวจรับ</h5>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> <?php echo $sum_receive;?> โครงการ</h5>
                                                            <span class="text-muted">W-รออนุมัติ <?php echo $sum_receive_wait;?> โครงการ</span>
                                                        </div>
                                                        <span class="text-success"><?php echo $sum_receive_percent;?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: <?php echo $sum_receive_percent;?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-xl-4">

                                        <div class="card card-custom gutter-b" style="height: 150px">
                                                <div class="card-body">
                                                    <h5 class="card-title">(5) การเงิน</h5>
                                                        <div class="text-end">
                                                            <h5 class="font-light mb-0"><i class="ti-arrow-up text-success"></i> <?php echo $sum_finance;?> โครงการ</h5>
                                                            <span class="text-muted">&nbsp;</span>
                                                        </div>
                                                        <span class="text-success"><?php echo $sum_finance_percent;?> %</span>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: <?php echo $sum_finance_percent;?>%; height: 13px;" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                </div>
                                            </div>

                                        </div>




                                        <div class="col-xl-4">
                                    <div class="card card-custom gutter-b" style="height: 150px">
                                        <div class="card-body">
                                            <span class="svg-icon svg-icon-3x svg-icon-success"><i class="fas fa-file-invoice-dollar fa-3x text-success"></i></span>
                                            <div class="text-dark font-weight-bolder font-size-h3 mt-3"><?php echo $sum_budget_approve;?></div>
                                            <a href="#" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">งบอนุมัติ</a>
                                        </div>
                                    </div>
                            </div>

    
                            </div>
                            </div>

                 

				</div>


<!-- ########## -->





<br>
<div class="row">

				<div class="col-lg-12 col-xxl-12">
                <?php

$numb_data = $conn->query("SELECT count(1) FROM (SELECT wt.*,COUNT(p.project_id) AS project_count
,sum(p.budget_approve) AS budget_approve
,sum(p.budget_balance) AS budget_balance
FROM cwork_type wt 
LEFT JOIN project p  ON wt.w_id = p.worktype_id
WHERE p.flag = '1' AND p.project_byear = '$budgetyear' AND wt.flag = '1'
GROUP BY wt.w_id)t ")->fetchColumn();

?>

<h5 class="card-title">สรุปจำนวนโครงการ (แยกตามงาน) ปีงบ <?php echo $budgetyear_th;?></h5>
<hr>


<form class="form" enctype="multipart/form-data" method="GET">
    <input type="hidden" class="form-control"  name="act"  value="search"/>
    <input type="hidden" class="form-control"  name="module"  value="<?php echo $module;?>"/>
    <input type="hidden" class="form-control"  name="page"  value="main"/>

    <div class="form-group row">


            <div class="col-lg-3">
                <label>หน่วยงาน</label>
                <div class="input-group">
                <select class="form-control " name="bureau" id="bureau" >
                                <option value="" <?php if($bureau == ''){echo "selected";}?> >ทั้งหมด</option>
                         
                                <?php
                                $roleid = array('1', '2', '9','11'); // admin
                                if (in_array($logged_user_role_id, $roleid)){
                                        $bureauid = "";
                                }else{
                                        $bureauid = " AND b_id = '$logged_dept_id' ";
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
                    </select>
                    <div class="input-group-append">
								<button class="btn btn-primary" type="submit" ><i class="fas fa-search"></i></button>
							</div>
						</div>
             </div>

   


             <!-- <div class="col-lg-3">
				<label>ชื่อโครงการ</label>
				<div class="input-group">
							<input type="text" class="form-control" placeholder="ชื่อโครงการ"  name="search" id="search"  value="<?php echo $search;?>"/>
							<div class="input-group-append">
								<button class="btn btn-primary" type="submit" ><i class="fas fa-search"></i></button>
							</div>
						</div>
			</div> -->

            </div>

    </form> 






<?php


$stmt_data = $conn->prepare ("SELECT wt.*
,COUNT(p.project_id) AS project_count
,sum(p.budget_approve) AS budget_approve
,sum(p.budget_balance) AS budget_balance
,sum(t.p_payment) AS budget_used
FROM cwork_type wt 
LEFT JOIN project p  ON wt.w_id = p.worktype_id
LEFT JOIN (
SELECT pm.project_id,SUM(pm.payment_amount) AS p_payment
FROM project_payment pm  
LEFT JOIN project p ON pm.project_id = p.project_id
WHERE pm.flag = '1'  AND p.flag = '1' AND p.project_byear = '$budgetyear'
GROUP BY pm.project_id
)t ON p.project_id = t.project_id
WHERE p.flag = '1' AND p.project_byear = '$budgetyear' AND wt.flag = '1' $bureau_search
GROUP BY wt.w_id
$max");
$stmt_data->execute();		


?>



<div class="table-responsive">
<table class="table table-hover table-strip" id="tbData" style="margin-top: 0px !important">
<thead>
<tr>
                <th class="text-center">ลำดับ</th>
                <th>หน่วยงาน</th>
                <th>งาน</th>
                <th class="text-center">จำนวนโครงการ</th>
                <th class="text-right">งบประมาณอนุมัติ</th>
                 <th class="text-right">งบประมาณใช้ไป</th>
                 <th class="text-right">งบประมาณคงเหลือ</th>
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
        $w_id = $row['w_id'];
        $projectid = $row['project_id'];
        $projectid_enc = base64_encode($projectid);
        $w_title = $row['w_title'];
        $project_count = $row['project_count'];
        $budget_approve = $row['budget_approve'];
        $s_budget_approve +=$budget_approve;
        
        $budget_used = $row['budget_used'];
        $s_budget_used +=$budget_used;


        $budget_balance = $row['budget_approve']-$row['budget_used'];
        $s_budget_balance +=$budget_balance;
        $s_project_count +=$project_count;

       

        ?>
        <tr>
                    <td class="text-center"><?php echo $no;?></td>
                    <td class="text-left"><?php echo $bureau_name;?></td>
                    <td class="text-left"><?php echo $w_title;?></td>
                    <td class="text-center"><?php echo $project_count;?></td>
                    <td class="text-right"><?php echo number_format($budget_approve,2);?></td>
                    <td class="text-right"><?php echo number_format($budget_used,2);?></td>
                    <td class="text-right"><?php echo number_format($budget_balance,2);?></td>
                    <td class="text-center"><a href="../index.php?act=search&module=&page=main&worktype=<?php echo $w_id;?>&expenses_group=&expenses_type=&search=" target="_blank"><i class="fas fa-clipboard-list text-danger"></i></a></td>
            
        </tr>

    <?php 
    } // end while
    ?>
    </tbody>
    <tfoot>
    <tr>
                  
                    <td class="text-right" colspan="3">รวมทั้งหมด</td>
                    <td class="text-center" ><?php echo $s_project_count;?></td>
                    <td class="text-right"><?php echo number_format($s_budget_approve,2);?></td>
                    <td class="text-right"><?php echo number_format($s_budget_used,2);?></td>
                   <td class="text-right"><?php echo number_format($s_budget_balance,2);?></td>
                    <td class="text-center"><a href="index.php?act=search&module=&page=main&worktype=&expenses_group=&expenses_type=&search="><i class="fas fa-clipboard-list text-danger"></i></a></td>
            
        </tr>

    </tfoot>
    </table>
</div>

		
	

</div>


</div>
<!--end::Card-->

