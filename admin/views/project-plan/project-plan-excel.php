
<?php

session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$exc_name = '1-rpt-projectplan-all'; // ชื่อ files excel
$strExcelFileName = $exc_name.'.xls'; // ชื่อไฟล์ excel

header("Content-Type: application/x-msexcel; name=\"$strExcelFileName\"");
header("Content-Disposition: inline; filename=\"$strExcelFileName\"");
header('Pragma:no-cache');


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
    $worktype_data = " AND p.worktype_id = '$worktype'  ";
}

if ($expenses_group != '') {
    $expenses_group_data = " AND p.expenses_group = '$expenses_group'  ";
}

if ($expenses_type != '') {
    $expenses_type_data = " AND p.expenses_type = '$expenses_type'  ";
}

if ($projectdate != '') {
    $projectdate_data = " AND p.project_date = '$projectdate_ymd'   ";
}

if (($status != '') AND ($status != '999') ) {
    $status_data = " AND p.project_status = '$status'   ";
}else{
    //$status = '';
    $status_data = "  ";
}

if ($approve != '') {
    $approve_data = " AND p.project_approve = '$approve'   ";
}


if ($bureau != '') {
    $bureau_data = " AND p.bureau_id = '$bureau'   ";
}

if ($road != '') {
    $road_data = " AND p.road LIKE '%$road%'   ";
}

if ($place != '') {
    $place_data = " AND p.project_place LIKE '%$place%'   ";
}

if ($purchaseapprove != '' AND $purchaseapprove == 'all') {
    $purchaseapprove_data = " ";
}else if ($purchaseapprove != '' AND $purchaseapprove != 'all') {
    $purchaseapprove_data = " AND p.project_purchase = '$purchaseapprove'   ";
}else{
    $purchaseapprove_data = " AND p.project_purchase = ''   ";
}

if ($budget_type != '') {
    $budget_type_data = " AND p.budget_type = '$budget_type'  ";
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
    $budget_lastyear =  " AND p.project_byear IN ($byear_all_check)  ";
}else {
    //$budgetyear_last = $budgetyear - 1;
    $budget_lastyear =  " AND p.project_byear = '$byear'   ";
}



$sql = "SELECT * 
FROM (SELECT p.project_id,p.project_byear,p.project_name
        ,p.budget,b.b_title,wt.w_title ,eg.exp_title,et.e_title,p.bureau_id ,p.project_startdate,p.project_enddate ,pt.plan_typename,p.mission,p.project_type
        ,p.project_startmonth,p.project_startweek,p.project_endmonth,p.project_endweek,m.mission_name,pl.project_typename,p.strategy,p.project_activity,p.project_place,p.remark,c.condition_name,st.stag_name
        FROM project_plan_main p
        LEFT JOIN cwork_type wt ON p.work_typeid = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id
        LEFT JOIN cplan_type pt ON p.plan_typeid = pt.plan_typeid
        LEFT JOIN cplan_mission m ON p.mission = m.mission_id
        LEFT JOIN cplan_projecttype pl ON p.project_type = pl.project_typeid
        LEFT JOIN cplan_condition c ON p.project_condition = c.condition_id
        LEFT JOIN cplan_strategy st ON p.stag_id = st.stag_id

        
        
        WHERE p.flag = '1' $budget_lastyear $search_data $worktype_data $expenses_group_data $expenses_type_data $projectdate_data $bureau_data        $projectcode_search  $plan_typeid_data   ORDER BY p.project_id DESC )t WHERE $bureauid_search  $search_data_project
    ";
$stmt_data = $conn->prepare ($sql);
$stmt_data->execute();		

?>


<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns="http://www.w3.org/TR/REC-html40">
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<body>
    <!--<strong>&nbsp;</strong><br>-->
    <div id="SiXhEaD_Excel" align=center x:publishsource="Excel">

        <!-- begin::Card-->
        <div class="card card-custom overflow-hidden">
            <div class="card-body p-0">
                <div id="printableArea">
                    <!-- begin: Invoice-->
                    <!-- begin: Invoice header-->
                    <div class="row justify-content-center py-8 px-8 py-md-27 px-md-0">
                        <div class="col-md-9">


                        </div>
                    </div>
                    <!-- end: Invoice header-->

                    <!-- begin: Invoice body-->
                    <div class="row justify-content-center py-8 px-8 py-md-5 px-md-0">
                        <div class="col-md-9">
                            <?php

?>

<?php
echo "<table x:str border=1 cellpadding=0 cellspacing=1 width=100% style='border-collapse:collapse'>"; 
?>


<thead>
                <tr>
                    <th colspan="30">แผนดำเนินโครงการทั้งหมด</th>

                </tr>
                <tr>
                        <th>ลำดับ</th>
                        <th >primary key</th>
                        <th>ปีงบ</th>
                        <th class="text-nowrap">ชื่อโครงการ</th>
                        <th class="text-nowrap">หน่วยงาน</th>
                        <th class="text-nowrap">งาน</th>
                        <th class="text-nowrap">หมวดรายจ่าย</th>
                        <th class="text-nowrap">ประเภทรายจ่าย</th>
                        <th class="text-nowrap">งบอนุมัติ</th>
                        <th class="text-nowrap">สัปดาห์ที่เริ่ม</th>
                        <th class="text-nowrap">เดือนที่เริ่ม</th>
                        <th class="text-nowrap">สัปดาห์ที่สิ้นสุด</th>
                        <th class="text-nowrap">เดือนที่สิ้นสุด</th>
                        <th class="text-nowrap">แผนงาน</th>
                        <th class="text-nowrap">พันธกิจ</th>
                        <th class="text-nowrap">ประเภทโครงการ</th>

                        <th class="text-nowrap">กลยุทธ์</th>
                        <th class="text-nowrap">ยุทธศาสตร์</th>
                        <th class="text-nowrap">ระบุกรณี</th>
                        <th class="text-nowrap">กิจกรรม</th>
                        <th class="text-nowrap">สถานที่</th>
                        <th class="text-nowrap">หมายเหตุ</th>
                        
                    
                </tr>
                </thead>
                

                <tbody>
            
            <?php

            $i  = 0;
            $no = 1;
	        $no = $no * $Page_Start;
            while ($row = $stmt_data->fetch(PDO::FETCH_ASSOC))
            {
                $no++;
                $i++;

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
                $project_startmonth = month_to_thai_full($row['project_startmonth']);
                $project_startweek = $row['project_startweek'];
                $project_endmonth = month_to_thai_full($row['project_endmonth']);
                $project_endweek = $row['project_endweek'];
                $mission = $row['mission_name'];
                $project_type = $row['project_typename'];
                $plan_typename = $row['plan_typename'];

                $strategy = $row['strategy'];
                $project_place = $row['project_place'];
                $project_activity = $row['project_activity'];
                $remark = $row['remark'];
                $stag_name = $row['stag_name'];
                $condition_name = $row['condition_name'];
              
                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td class="text-center"><?php echo $projectid;?></td>
                            <td><?php echo $project_byear;?></td>
               
                            <td><?php echo $project_name;?></td>
                            <td><?php echo $b_title;?></td>
                            <td><?php echo $w_title;?></td>
                            <td><?php echo $exp_title;?></td>
                            <td><?php echo $e_title;?></td>
                            <td class="text-right"><?php echo $budget;?></td>
                            
                            <td class="text-nowrap"><?php echo $project_startweek;?></td>
                            <td class="text-nowrap"><?php echo $project_startmonth;?></td>
                            
                            <td class="text-nowrap"><?php echo $project_endweek;?></td>
                            <td class="text-nowrap"><?php echo $project_endmonth;?></td>
                            <td class="text-nowrap"><?php echo $plan_typename;?></td>
                            <td class="text-nowrap"><?php echo $mission;?></td>
                            <td class="text-nowrap"><?php echo $project_type;?></td>

                            <td class="text-nowrap"><?php echo $strategy;?></td>
                            <td class="text-nowrap"><?php echo $stag_name;?></td>
                            <td class="text-nowrap"><?php echo $condition_name;?></td>
                            <td class="text-nowrap"><?php echo $project_activity;?></td>
                            <td class="text-nowrap"><?php echo $project_place;?></td>
                            <td class="text-nowrap"><?php echo $remark;?></td>
  
                            
                    
                </tr>

            <?php 
            } // end while
            ?>
            </tbody>






               <?php     echo "</table>"

?>



                        </div>
                    </div>
                    <!-- end: Invoice body-->

                    <!-- begin: Invoice footer-->
                    <div class="row justify-content-center bg-gray-100 py-8 px-8 py-md-10 px-md-0">
                        <div class="col-md-12 text-right">
                            เวลาพิมพ์ : <?php echo date("d/m/Y H:i");?>
                        </div>
                    </div>
                    <!-- end: Invoice footer-->

                </div>



                <!-- end: Invoice-->
            </div>
        </div>
        <!-- end::Card-->


















    </div>


</body>

</html>