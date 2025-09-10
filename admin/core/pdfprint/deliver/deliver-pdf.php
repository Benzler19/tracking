<?php

session_start();
require_once '../../../core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';
require_once '../../../../vendor/autoload.php';

ob_start();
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

$sql_count = "SELECT count(1) FROM (SELECT * FROM ".DB_PREFIX."project p
WHERE p.flag = '1' $budget_lastyear AND p.project_purchase = '1' AND p.purchase_approve = '1' AND p.supplies_approve = '1'  $search_data $worktype_data $expenses_group_data $expenses_type_data $bureau_data   $contractapprove_data $budget_type_data $projectcode_search $contractnumber_search $enddate_data )t WHERE $bureauid_search ";
$numb_data = $conn->query($sql_count)->fetchColumn();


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

<!--mpdf
<htmlpageheader name="firstpage" style="display:none">
   <div width="100%" style="text-align: center;"><img src="../../../assets/images/logo-pao.png" alt="image" width="100" /></div>
</htmlpageheader>

<htmlpageheader name="otherpages" style="display:none">
    <div style="text-align:center">{PAGENO}</div>
</htmlpageheader>
<sethtmlpageheader name="firstpage" value="on" show-this-page="1" />
<sethtmlpageheader name="otherpages" value="on" />


mpdf-->
<?php
	function DateThai($strDate)
	{
		$strYear = date("Y",strtotime($strDate))+543;
		$strMonth= date("n",strtotime($strDate));
		$strDay= date("j",strtotime($strDate));
		$strHour= date("H",strtotime($strDate));
		$strMinute= date("i",strtotime($strDate));
		$strSeconds= date("s",strtotime($strDate));
		$strMonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
		$strMonthThai=$strMonthCut[$strMonth];
		return "$strDay $strMonthThai $strYear ";
	}


?>

<div hight="10%">&nbsp;</div>
<table width="100%">
<tr width="100%">
<td width="100%" style="color:#0000BB; text-align: center;">

</td>
</tr>
<tr width="100%">
<td width="100%" style="font-size: 18pt; color:black; text-align: center;"> <?php echo "รายงานจำนวนโครงการที่ครบกำหนดส่งมอบงาน";?>
</td>
</tr>
<tr width="100%">
<td width="100%" style="font-size: 18pt; color:black; text-align: center;"> <?php echo " ตั้งแต่วันที่ ".DateThai($startdate_ymd)."  ถึงวันที่  ".DateThai($enddate_ymd)." จำนวน ".$numb_data."  โครงการ";?>
</td>
</tr>
<tr width="100%">
<td width="100%" style="font-size: 18pt;color:black; text-align: center;"><?php echo" ข้อมูล ณ วันที่ ".DateThai($datenow) ;?>
</td>
</tr>
</table>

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
                        <!-- <th>รหัสโครงการ</th> -->
                        <th>ปีงบ</th>
                        <th>ชื่อโครงการ</th>
                        <th>เลขที่สัญญา</th>
                        <!-- <th>สถานะจ่ายเงิน</th> -->
                        <th>ก่อนวันครบกำหนด 3 วัน</th>
                        <th>กำหนดส่งมอบงาน</th>
                        <th style="color:red;" >เกินกำหนดส่งมอบงาน (วัน)</th>
                        <!-- <th>หมายเหตุของ จนท.พัสดุ</th>
                        <th>หมายเหตุของ ผู้คุมงาน</th>
                        <th>หมายเหตุของ คกก.ตรวจรับงาน</th> -->
                       
        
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
                            <td class="text-center" style="text-align: center;"><?php echo $no;?></td>
                            <td style="text-align: center;"><?php echo $b_title;?></td>
                            <!-- <td><?php echo $project_code;?></td> -->
                            <td style="text-align: center;"><?php echo $project_byear;?></td>
                            <td><?php echo $project_name;?></td>
                            <td style="text-align: center;"><?php echo $contract_number;?></td>
                            <!-- <td class="text-center"><?php echo $approve_sts;?></td> -->
                            <td class="text-center" style="text-align: center;"><?php echo $textdeliver ;?></td>
                            <td class="text-center" style="text-align: center;"><?php echo $contract_enddate;?></td>
                            <td class="text-center" style="color:red;text-align: center;" ><?php echo $diff;?></td>
                            <!-- <td class="text-center"><?php echo $comment_parcel; ?></td>
                            <td class="text-center"><?php echo $comment_head;?></td>
                            <td class="text-center"><?php echo $comment_inspector;?></td> -->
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
                    <!-- <div class="row justify-content-center bg-gray-100 py-8 px-8 py-md-10 px-md-0">
                        <div class="col-md-12 text-right">
                            เวลาพิมพ์ : <?php echo date("d/m/Y H:i");?>
                        </div>
                    </div> -->
                    <!-- end: Invoice footer-->

                </div>



                <!-- end: Invoice-->
            </div>
        </div>
        <!-- end::Card-->

    </div>

    <table width="100%" hight="10%" style="font-size: 14pt; border-collapse: collapse;" cellpadding="3">
        <tr> <td> </td></tr>
        <tr> <td> </td></tr>
        <tr> <td> </td></tr>
        <tr >
            <td width="50%" style="border: 0 mm solid #888888; ">
                <span style="font-size: 14pt; color: black;">ลงชื่อ : ............................................<?php echo $fullname; ?></span>
                <!-- <br>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</br> -->

            </td>
            <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (............................................) </td></tr>
            <tr> <td> </td></tr>
            <tr> <td>วัน/เดือน/ปี : .................................... </td></tr>
            <td width="20%" style="border: 0 mm solid #888888;">

            </td>

            <!-- <td width="30%" style="border: 0 mm solid #888888;">
                <span style="font-size: 14pt; color:black;">ผู้รับแจ้ง : <?php echo getUsername($user_add); ?></span>
                <br>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</br>
                <br>วันที่อนุมัติแจ้งซ่อม : <?php echo $approve_date; ?> </br>
            </td> -->

        </tr>
    </table>


</body>

</html>
<?php

$html = ob_get_contents();


$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'angsana',
    'default_font_size' => 14,
    'tempDir' => __DIR__.'/tmp',
    'margin_left' => 20,
    'margin_right' => 15,
    'margin_top' => 30, //48
    'margin_bottom' => 25,
    'margin_header' => 10,
    'margin_footer' => 10,
     ]);
     
     $mpdf->SetProtection(['print']);
     $mpdf->SetTitle('Project Tracking');
     $mpdf->SetAuthor('Project Tracking');
     $mpdf->SetWatermarkText('');
     $mpdf->showWatermarkText = true;
     $mpdf->watermark_font = 'DejaVuSansCondensed';
     $mpdf->watermarkTextAlpha = 0.1;

$mpdf->SetDisplayMode('fullpage');
$mpdf->WriteHTML($html);
ob_end_clean();
$mpdf->Output();

?>