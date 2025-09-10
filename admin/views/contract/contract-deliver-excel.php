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
$contractnumber = filter_input(INPUT_GET, 'contractnumber', FILTER_SANITIZE_STRING);
$projectcode = filter_input(INPUT_GET, 'projectcode', FILTER_SANITIZE_STRING);

$startdate = filter_input(INPUT_GET, 'startdate', FILTER_SANITIZE_STRING);
$startdate_ymd = date_saveto_db($startdate);

$enddate = filter_input(INPUT_GET, 'enddate', FILTER_SANITIZE_STRING);
$enddate_ymd = date_saveto_db($enddate);

$byear_all = [];
$datenow = date("Y-m-d");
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

if (($startdate_ymd != '') and ($enddate_ymd != '')) {
    $enddate_data = " AND p.contract_enddate BETWEEN '$startdate_ymd'  AND  '$enddate_ymd' ";
} elseif (($startdate_ymd != '') and ($enddate_ymd == '')) {
    $enddate_data = " AND p.contract_enddate >= '$startdate_ymd'  ";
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
,wt.w_title ,eg.exp_title,et.e_title ,b.b_title,p.supplies_approve,p.bureau_id ,p.contract_approve,p.contract_startdate,p.contract_enddate,p.contract_numdate,p.contract_enddate - INTERVAL 3 DAY AS deliver,p.contract_receivedate,p.contract_boarddate,DATEDIFF(DATE(NOW()),p.contract_enddate) AS countdate
,p.contract_number,p.comment_parcel,p.comment_head,p.comment_inspector,p.contract_realdate
FROM ".DB_PREFIX."project p
LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id
LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id  
LEFT JOIN cpurchase_type pt ON p.purchase_type  = pt.p_id
LEFT JOIN cbureau b ON p.bureau_id = b.b_id
WHERE p.flag = '1' $budget_lastyear  AND p.project_purchase = '1' AND p.purchase_approve = '1' AND p.supplies_approve = '1'  $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $contractapprove_data $budget_type_data  $projectcode_search $contractnumber_search $enddate_data
ORDER BY p.project_id DESC)t WHERE $bureauid_search  ORDER BY countdate DESC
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
                        <th>รหัสโครงการ</th>
                        <th>ปีงบ</th>
                        <th>ชื่อโครงการ</th>
                        <th>เลขที่สัญญา</th>
                        <th>สถานะจ่ายเงิน</th>
                        <th>ก่อนวันครบกำหนด 3 วัน</th>
                        <th>กำหนดส่งมอบงาน</th>
                        <th style="color:red;" >เกินกำหนดส่งมอบงาน (วัน)</th>
                        <th>หมายเหตุของ จนท.พัสดุ</th>
                        <th>หมายเหตุของ ผู้คุมงาน</th>
                        <th>หมายเหตุของ คกก.ตรวจรับงาน</th>
                       
                    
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
                $project_purchase = $row['project_purchase'];
                if($project_purchase == '0'){
                    $project_purchase_name = "ไม่มีจัดซื้อ/จัดจ้าง";
                }else if($project_purchase == '1'){
                        $project_purchase_name = "มีจัดซื้อ/จัดจ้าง";
                }else{
                    $project_purchase_name = "-";
                }
                $contract_number = $row['contract_number'];
                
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

                $deliver = date_db_2form($row['deliver']);
                if($row['deliver'] == $datenow){
                    $textdeliver = "<i class='fas fa-exclamation-triangle text-warning'></i><p>".$deliver."</p>";
                }else{
                    $textdeliver =  $deliver;
                }
                if($datenow > $row['contract_enddate'] && $row['contract_realdate'] == '' && $contract_approve!='1'){
                  
                    // $origin = date_create($row['contract_enddate']);
                    // $target = date_create($datenow);
                    // $interval = date_diff($origin, $target);
                    // $diff = $interval->format("%a วัน");
                    $diff = $row['countdate'];
                }else{
                    $diff = "";
                }
                
                $comment_parcel = $row['comment_parcel'];
                $comment_head = $row['comment_head'];
                $comment_inspector = $row['comment_inspector'];

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td><?php echo $b_title;?></td>
                            <td><?php echo $project_code;?></td>
                            <td><?php echo $project_byear;?></td>
                            <td><?php echo $project_name;?></td>
                            <td><?php echo $contract_number;?></td>
                            <td class="text-center"><?php echo $approve_sts;?></td>
                            <td class="text-center"><?php echo $textdeliver ;?></td>
                            <td class="text-center"><?php echo $contract_enddate;?></td>
                            <td class="text-center" style="color:red;" ><?php echo $diff;?></td>
                            <td class="text-center"><?php echo $comment_parcel; ?></td>
                            <td class="text-center"><?php echo $comment_head;?></td>
                            <td class="text-center"><?php echo $comment_inspector;?></td>
                            
  
                            
                    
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