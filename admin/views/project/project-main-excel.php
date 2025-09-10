<?php

session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$exc_name = '1-rpt-project-all'; // ชื่อ files excel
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



$sql = "SELECT * FROM (
    SELECT p.project_id,p.project_byear,p.project_code,p.project_name,p.project_place,p.road,p.ampur_name 
    ,p.budget_approve,p.budget_balance,s.sts_name,p.project_date,a.approve_name,b.b_title
    ,p.project_purchase,p.purchase_approve,p.supplies_approve,p.contract_approve,wt.w_title 
    ,eg.exp_title,et.e_title,p.bureau_id ,aa.ampurname,pa.purchase_apsign,pm.latitude,pm.longitude

    ,'Y' AS 'level_1'
    ,if(project_purchase = '1','Y',NULL) AS 'level_2'
    ,if(purchase_approve = '1','Y',NULL) AS 'level_3'
    ,if(supplies_approve = '1','Y',NULL) AS 'level_4'
    ,if(contract_approve = '1','Y',NULL) AS 'level_5'
    ,if(contract_approve = '1','5-การเงิน',if(supplies_approve = '1','4-ตรวจรับ',if(purchase_approve = '1','3-จัดซื้อจัดจ้าง',if(project_purchase = '1','2-อนุมัติจัดซื้อจัดจ้าง','1-โครงการอนุมัติ')))) AS check_level
    FROM project p 
    LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id 
    LEFT JOIN cexpenses_group eg ON p.expenses_group = eg.exp_id 
    LEFT JOIN cexpenses_type et ON p.expenses_type = et.e_id 
    LEFT JOIN cproject_status s ON p.project_status = s.sts_id 
    LEFT JOIN cproject_approve a ON p.project_approve = a.approve_id 
    LEFT JOIN cbureau b ON p.bureau_id = b.b_id 
    LEFT JOIN cpurchase_approve pa ON p.project_purchase  = pa.purchase_apid
    LEFT JOIN project_map pm ON p.project_id  = pm.project_id
    LEFT JOIN (
    SELECT p.project_id,GROUP_CONCAT(a.ampurname) AS ampurname
    FROM project_ampur p
    LEFT JOIN campur a ON p.ampur = a.ampurcode AND p.changwat = a.changwatcode
    WHERE p.flag = '1'
    GROUP BY p.project_id
    )aa ON p.project_id = aa.project_id
    WHERE p.flag = '1' $budget_lastyear $search_data $worktype_data $expenses_group_data $expenses_type_data $projectdate_data $bureau_data $road_data $place_data $status_data $approve_data  $purchaseapprove_data $budget_type_data   
    ORDER BY p.project_id DESC 
    )t WHERE $bureauid_search  $search_data_project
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
                    <th colspan="30">ข้อมูลโครงการทั้งหมด อบจ.นครราชสีมา</th>

                </tr>
                <tr>
                    <th>ลำดับ</th>
                    <th>เลขที่อ้างอิง</th>
                    <th>ปีงบประมาณ</th>
                    <th class="text-nowrap">วันที่โครงการ</th>
                    <th>รหัสโครงการ</th>
                    <th class="">ชื่อโครงการ</th>
                    <th class="">สถานที่</th>
                    <th class="text-nowrap">ถนน</th>
                    <th class="text-nowrap">อำเภอ</th>
                    <th class="text-nowrap">งบอนุมัติ</th>

                    <th class="text-nowrap">หน่วยงาน</th>
                    <th class="text-nowrap">งาน</th>
                    <th class="text-nowrap">หมวดรายจ่าย</th>
                    <th class="text-nowrap">ประเภทรายจ่าย</th>
                    <th class="text-nowrap">สถานะโครงการ</th>
                    <th class="text-nowrap">ขั้นตอน</th>
                     <th class="text-nowrap">longitude</th>
                      <th class="text-nowrap">latitude</th>

                    <!-- <th class="text-nowrap">1</th>
                    <th class="text-nowrap">2</th>
                    <th class="text-nowrap">3</th>
                    <th class="text-nowrap">4</th>
                    <th class="text-nowrap">5</th> -->
                    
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

                $project_id = $row['project_id'];
                $project_byear = ($row['project_byear']+543);
                $project_date = date_db_2form($row['project_date']);
                $project_code = $row['project_code'];
                $project_name = $row['project_name'];
                $project_place = $row['project_place'];
                $road = $row['road'];
                $ampurname = $row['ampurname'];
                $budget_approve = number_format($row['budget_approve'],2);
                $b_title = $row['b_title'];
                $w_title = $row['w_title'];
                $exp_title = $row['exp_title'];
                $e_title = $row['e_title'];
                $w_title = $row['w_title'];
                $check_level = $row['check_level'];
                $level_1 = $row['level_1'];
                $level_2 = $row['level_2'];
                $level_3 = $row['level_3'];
                $level_4 = $row['level_4'];
                $level_5 = $row['level_5'];
                $purchase_apsign = $row['purchase_apsign'];
                $longitude = $row['longitude'];
                $latitude = $row['latitude'];



                
                
          

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td class=""><?php echo $project_id;?></td>
                            <td class=""><?php echo $project_byear;?></td>
                            <td><?php echo $project_date;?></td>
                            <td><?php echo $project_code;?></td>
                            <td><?php echo $project_name;?></td>
                            <td><?php echo $project_place;?></td>
                            <td><?php echo $road; ?></td>
                            <td ><?php echo $ampurname; ?></td>
                            <td><?php echo $budget_approve; ?></td>
                            <td><?php echo $b_title;?></td>
                            <td><?php echo $w_title;?></td>
                            <td><?php echo $exp_title;?></td>
                            <td><?php echo $e_title;?></td>
                            <td><?php echo $purchase_apsign;?></td>
                            <td><?php echo $check_level;?></td>
                            <td><?php echo $longitude;?></td>
                            <td><?php echo $latitude;?></td>
                            <!-- <td><?php echo $level_1;?></td>
                            <td><?php echo $level_2;?></td>
                            <td><?php echo $level_3;?></td>
                            <td><?php echo $level_4;?></td>
                            <td><?php echo $level_5;?></td> -->
  
                            
                    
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