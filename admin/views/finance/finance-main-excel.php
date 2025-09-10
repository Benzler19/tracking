<?php

session_start();
require_once '../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$exc_name = '5-rpt-finance-all'; // ชื่อ files excel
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
$financeapprove = filter_input(INPUT_GET, 'financeapprove', FILTER_SANITIZE_STRING);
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
    $budget_lastyear =  " AND p.project_byear = '$budgetyear'   ";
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



$sql = "SELECT * FROM ( SELECT p.project_id,p.project_byear,p.project_name,p.project_code,p.project_place,p.road,p.ampur_name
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
WHERE p.flag = '1' $budget_lastyear AND p.project_purchase = '1' AND p.purchase_approve = '1' AND p.supplies_approve = '1' AND p.contract_approve = '1' $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data $budget_type_data
ORDER BY p.project_id DESC)t WHERE $bureauid_search $financeapprove_data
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
                        <!-- <th>สถานะอนุมัติ</th> -->
                        <th>ราคาชนะ</th>
                        <th>ค่าปรับ</th>
                        <th>จ่ายแล้ว</th>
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