<?php

session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$exc_name = '4-rpt-contract-all'; // ชื่อ files excel
$strExcelFileName = $exc_name.'.xls'; // ชื่อไฟล์ excel

header("Content-Type: application/x-msexcel; name=\"$strExcelFileName\"");
header("Content-Disposition: inline; filename=\"$strExcelFileName\"");
header('Pragma:no-cache');


$search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$worktype = filter_input(INPUT_GET, 'worktype', FILTER_SANITIZE_STRING);
$expenses_group = filter_input(INPUT_GET, 'expenses_group', FILTER_SANITIZE_STRING);
$expenses_type = filter_input(INPUT_GET, 'expenses_type', FILTER_SANITIZE_STRING);
$byear = filter_input(INPUT_GET, 'byear', FILTER_SANITIZE_STRING);
$bureau = filter_input(INPUT_GET, 'bureau', FILTER_SANITIZE_STRING);
$contractapprove = filter_input(INPUT_GET, 'contractapprove', FILTER_SANITIZE_STRING);
$budget_type = filter_input(INPUT_GET, 'budget_type', FILTER_SANITIZE_STRING);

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
    $budget_lastyear =  " AND p.project_byear IN ($byear_all_check)  ";
}else {
    $budget_lastyear =  " AND p.project_byear = '$byear'   ";
}

if ($contractapprove != '' AND $contractapprove == 'all') {
    $contractapprove_data = " ";
}else if ($contractapprove != '' AND $contractapprove != 'all'){
    $contractapprove_data = " AND p.contract_approve = '$contractapprove'   ";
}else{
    $contractapprove_data = " AND p.contract_approve = '0'   ";
}

if ($budget_type != '') {
    $budget_type_data = " AND p.budget_type = '$budget_type'  ";
}




$sql = "SELECT * FROM (SELECT p.project_id,p.project_byear,p.project_name,p.project_code,p.project_place,p.road,p.ampur_name
,p.budget_approve,p.budget_balance,s.sts_name,p.project_date,a.approve_name,p.project_purchase,pt.p_title,p.purchase_winname,p.purchase_winprice
,wt.w_title ,eg.exp_title,et.e_title ,b.b_title,p.supplies_approve,p.bureau_id ,p.contract_approve,p.contract_startdate,p.contract_enddate,p.contract_numdate,p.contract_receivedate,p.contract_boarddate
FROM ".DB_PREFIX."project p
LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id
LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id  
LEFT JOIN cpurchase_type pt ON p.purchase_type  = pt.p_id
LEFT JOIN cbureau b ON p.bureau_id = b.b_id
WHERE p.flag = '1' $budget_lastyear  AND p.project_purchase = '1' AND p.purchase_approve = '1' AND p.supplies_approve = '1'  $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $contractapprove_data $budget_type_data
ORDER BY p.project_id DESC)t WHERE $bureauid_search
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
                <!-- <tr>
                    <th colspan="30">ข้อมูลโครงการทั้งหมด อบจ.นครราชสีมา</th>

                </tr> -->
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
                        <th>วันที่เริ่ม</th>
                        <th>วันจบสัญญา</th>
                        <th>ระยะ(วัน)</th>
                        <th>วันส่งมอบงาน</th>
                        <th>วันตรวจรับ</th>
                        <th>สถานะจ่ายเงิน</th>
                       
                    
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
                $project_purchase = $row['project_purchase'];
                if($project_purchase == '0'){
                    $project_purchase_name = "ไม่มีจัดซื้อ/จัดจ้าง";
                }else if($project_purchase == '1'){
                        $project_purchase_name = "มีจัดซื้อ/จัดจ้าง";
                }else{
                    $project_purchase_name = "-";
                }

                $contract_startdate = date_db_2form($row['contract_startdate']);
                $contract_enddate = date_db_2form($row['contract_enddate']);
                $contract_checkdate = date_db_2form($row['contract_checkdate']);
                $contract_receivedate = date_db_2form($row['contract_receivedate']);
                $contract_boarddate = date_db_2form($row['contract_boarddate']);
                $contract_numdate = $row['contract_numdate'];
                $contract_approve = $row['contract_approve'];
                if($contract_approve == '1'){
                    $approve_sts = "<i class='fas fa-check-square text-success'></i> A";
                }else{
                    $approve_sts = "<i class='fas fa-hourglass-half text-warning'></i> W";
                }
                $b_title = $row['b_title'];
      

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
                            
                            <td class="text-center"><?php echo $contract_startdate;?></td>
                            <td class="text-center"><?php echo $contract_enddate;?></td>
                            <td class="text-center"><?php echo $contract_numdate;?></td>
                            <td class="text-center"><?php echo $contract_receivedate;?></td>
                            <td class="text-center"><?php echo $contract_boarddate;?></td>
                            <td class="text-center"><?php echo $approve_sts;?></td>
                    
  
                            
                    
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