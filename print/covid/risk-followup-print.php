<?php session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// add Lib mPDF to projectr
//require_once "../../config.php";
require_once "../../vendor/autoload.php";
//require_once "../../core/functions.php";

require_once("../../func/func_chk_login.php");
require_once("../../condb/conndb.inc.php");
require_once("../../func/func.inc.php");

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");

//$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_STRING);

$getid = $_GET['oid'];
$getid = base64_decode($getid);
$data_explode = explode("-", $getid);
$hospcode_check =  $data_explode[0]; // hospcode
$getOid = $data_explode[1]; // oid


$sql = "SELECT p.oid,p.cid,CONCAT(t.titlename,p.fname,' ',p.lname) AS fullname
,if(p.sex = '1','ชาย',if(p.sex = '2','หญิง','ไม่ระบุ')) AS sex , p.birth,p.age_y 
,p.typearea,p.telephone,p.latitude,p.longitude
,p.house,p.village,ctb.tambonname,cam.AMPURNAME,cch.CHANGWATNAME AS changwatname
,CONCAT(p.house,'  หมู่ที่ ',p.village,'  ต.',ctb.tambonname,'   อ.',cam.AMPURNAME,'  จ.',cch.CHANGWATNAME) AS addr
,p.datebegin,p.datedx,p.diagnosis,p.opdipd,statusreport
,p.officename,oc.occupaname,REPLACE(REPLACE(h.hosname,'โรงพยาบาลส่งเสริมสุขภาพตำบล','รพ.สต.'),'โรงพยาบาล','รพ.') AS hosname
,p.wbc,p.plt,p.hct,p.lym,p.editdate,p.approvestatus,p.hospital,p.flagsend,p.refer_status,co.c_name,p.country,n.nationname AS countryname,p.provinceback
,pro.changwatname AS provincename,p.hospcode,p.addusers,p.adddate,p.editusers,p.road,p.datecovid,p.datefollowup
FROM person_covid p
LEFT JOIN ctitle t ON p.prename = t.titlecode
LEFT JOIN ctambon ctb ON CONCAT(p.changwat,p.ampur,p.tambon) = ctb.tamboncodefull 
LEFT JOIN campur cam on CONCAT(p.changwat,p.ampur) = cam.ampurcodefull
LEFT JOIN cchangwat cch ON p.changwat = cch.changwatcode
LEFT JOIN coccupa oc ON p.occupation = oc.occupacode
LEFT JOIN chospital h ON p.hospcode = h.hoscode 
LEFT JOIN covid_group co ON p.covid_group = co.c_id
LEFT JOIN cnation n ON p.country = n.nationcode
LEFT JOIN cchangwat pro ON p.provinceback = pro.changwatcode
WHERE p.oid = '$getOid' AND p.hospcode = '$hospcode_check'    LIMIT 1 ";
$res = mysql_query($sql);
$num = mysql_num_rows($res);

$res_data = mysql_fetch_assoc($res);
$oid = $res_data['oid'];

$fullname = $res_data['fullname'];
$cid = $res_data['cid'];
$sex = $res_data['sex'];
$birthdate = $res_data['birth']; 
if($birthdate != '0000-00-00'){
	$birthdate = substr($res_data['birth'],8,2)."/".substr($res_data['birth'],5,2)."/".(substr($res_data['birth'],0,4)+543);
}else{
	$birthdate = "";
}
$age_y = $res_data['age_y'];
$telephone = $res_data['telephone'];
$house = $res_data['house'];
$village = $res_data['village'];
$tambonname = $res_data['tambonname'];
$ampurname = $res_data['AMPURNAME'];
$changwatname = $res_data['changwatname'];

$hospcode = $res_data['hospcode'];

$occupaname = $res_data['occupaname'];
$officename = $res_data['officename'];
$datebegin = $res_data['datebegin'];
if($datebegin != '0000-00-00'){
	$datebegin = substr($res_data['datebegin'],8,2)."/".substr($res_data['datebegin'],5,2)."/".(substr($res_data['datebegin'],0,4)+543);
}else{
	$datebegin = "";
}

$datedx = $res_data['datedx'];
if($datedx != '0000-00-00'){
	$datedx = substr($res_data['datedx'],8,2)."/".substr($res_data['datedx'],5,2)."/".(substr($res_data['datedx'],0,4)+543);
}else{
	$datedx = "";
}
$hospital = $res_data['hospital'];
$note = $res_data['note'];
$flagsend = $res_data['flagsend'];
$covid_group = $res_data['covid_group'];
$nation = $res_data['nation'];
$country = $res_data['country'];
$closeup = $res_data['closeup'];
$treat_location = $res_data['treat_location'];
$datesuccess = $res_data['datesuccess'];
$flag = $res_data['flag'];
if($datesuccess == ''){
	$datesuccess = "";
}else if($datesuccess != '0000-00-00'){
	$datesuccess = substr($res_data['datesuccess'],8,2)."/".substr($res_data['datesuccess'],5,2)."/".(substr($res_data['datesuccess'],0,4)+543);
}else {
	$datesuccess = "";
}

$province_back = $res_data['provinceback'];
$provincename = $res_data['provincename'];
$road = $res_data['road'];
//$nationname = $res_data['nationname'];
$datecovid = $res_data['datecovid'];
$countryname = $res_data['countryname'];

if($province_back !=''){
    $comeback_show = $provincename;
}else if($province_back =='' AND  $country != ''){
    $comeback_show = $countryname;

}else{
    $comeback_show = "-";
}


 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../print-style.css">



 
    <title>  แบบเฝ้าระวังติดตามกลุ่มเสี่ยง COVID-19  (14วัน)</title>

</head>
<body>
    <?php

?>
<!--<p style="font-size: 16px;">
<img src="../../uploads/images/pp.png" style="width: 50px;">
<b><?php //echo $cpn_cfg_name;?><br />
-->
<table width="100%" border = '1'>
<tr><td colspan='3'><center><h3 >   แบบเฝ้าระวังติดตามกลุ่มเสี่ยง COVID-19  (14วัน)</h3></center></td></tr>
</table>
<hr>
<span style="padding-top: 3px;"><b>ส่วนที่ 1 ข้อมูลทั่วไป</b></span> 
<table width="100%" border = '1' cellpadding="1">
    <tr>
    <td > <?php echo "<b>ชื่อ-สกุล:</b> ".$fullname; ?></td>
    <td > <?php echo "<b>อายุ :</b> ".$age_y."<b> ปี</b> "; ?></td>
    <td > <?php echo "<b>อาชีพ :</b> ".$occupaname; ?></td>
    <td > <?php echo "<b>เลขบัตรประชาชน :</b> ".$cid; ?></td>
    </tr>

</table>
<table width="100%" border = '1' cellpadding="1">
    <tr>
    <td width="300px"> <?php echo "<b>สถานที่ทำงาน:</b> ".$officename; ?></td>
    <td > <?php echo "<b>เบอร์โทร(ที่ทำงาน) :</b> "; ?></td>
    <td > <?php echo "<b>มือถือ :</b> ".$telephone; ?></td>
    <td > <?php echo "<b>โรคประจำตัว :</b> "; ?></td>
    <td > <?php echo "<b>H/N :</b> "; ?></td>
    </tr>

</table>
<table width="100%" border = '1' cellpadding="1">
    <tr>
    <td > <?php echo "<b>ที่อยู่:</b> ".$house; ?></td>
    <td > <?php echo "<b>ถนน :</b> ".$road; ?></td>
    <td > <?php echo "<b>หมู่ที่ :</b> ".$village; ?></td>
    <td > <?php echo "<b>ตำบล :</b> ".$tambonname; ?></td>
    <td > <?php echo "<b>อำเภอ :</b> ".$ampurname; ?></td>
    <td > <?php echo "<b>จังหวัด :</b> ".$changwatname; ?></td>
    </tr>

</table>
<table width="100%" border = '1' cellpadding="1">
    <tr>
    <td > <?php echo "<b>ประเทศ/จังหวัด ที่เดินทางมา:</b> ".$comeback_show; ?></td>
    <td > <?php echo "<b>วันที่เดินทาง :</b> ".$datebegin; ?></td>
    </tr>

</table>
<span><b>ส่วนที่ 2 การติดตามลักษณะอาการ/อาการแสดง </b></span>  

<?php
			
			$datestart = $res_data['datefollowup'];
			$date1 = str_replace('-', '/', $datestart);
			$datestop =   date('Y-m-d',strtotime($date1 . "+13 days"));


			
			 
			 ?>
			   <table border=1 style="border:1px solid #000000; border-collapse:collapse; cellpadding:0px; cellspacing:0px;" width="100%">
			   <tr>
			   <th style="text-align:center; height: 35px;">ครั้งที่</th>
			   <th style="text-align:center;">วันที่ติดตาม</th>
			   <th style="text-align:center; width: 40px; ">ไข้</th>
			   <th style="text-align:center; width: 40px;">ไอ</th>
			   <th style="text-align:center; width: 50px;">เจ็บคอ</th>
			   <th style="text-align:center;">มีน้ำมูก</th>
			   <th style="text-align:center; width: 60px;">มีเสมหะ</th>
			   <th style="text-align:center; width: 100px;">หายใจลำบาก</th>
			   <th style="text-align:center; width: 100px;">หอบเหนื่อย</th>
			   <th style="text-align:center; width: 110px;">ปวดกล้ามเนื้อ</th>
			   <th style="text-align:center; width: 90px;">ปวดศีรษะ</th>
			   <th style="text-align:center; width: 80px;">ถ่ายเหลว</th>
			   <th style="text-align:left; width: 150px;">เพิ่มเติม</th>
			   </tr>
			   <tbody>
			   <?php 
         $strStartDate = $datestart;
		 $strEndDate = $datestop;
		 $intTotalDay = ((strtotime($strEndDate) - strtotime($strStartDate))/  ( 60 * 60 * 24 )) + 1;
		 $r = 1;
					//while($rs = mysql_fetch_assoc($res)){

						while (strtotime($strStartDate) <= strtotime($strEndDate)) {
							$DayOfWeek = date("w", strtotime($strStartDate));

			$sql = "SELECT * FROM covid_followup WHERE covid_id = '$getOid' AND fdate = '$strStartDate'  AND flag = '1' ";
			$res = mysql_query($sql);
			$Num_Rows = mysql_num_rows($res);
			$rs = mysql_fetch_assoc($res);

						

		  $fdate =   date_sub_thai($strStartDate);
		  if($Num_Rows != 0){
		  $sick_data =  $rs['sick_data'];
		  $sick = getFollowupCheck($rs['sick']);
		  $cough = getFollowupCheck($rs['cough']);
		  $sorethroat = getFollowupCheck($rs['sorethroat']);
		  $runnynose = getFollowupCheck($rs['runnynose']);
		  $phlegm = getFollowupCheck($rs['phlegm']);
		  $respire = getFollowupCheck($rs['respire']);
		  $gasp = getFollowupCheck($rs['gasp']);
		  $muscle = getFollowupCheck($rs['muscle']);
		  $headache = getFollowupCheck($rs['headache']);
		  $diarrhea = getFollowupCheck($rs['diarrhea']);
		  $remark = $rs['remark'];
		  }else{
			$sick = "";
			$cough = "";
			$sorethroat = "";
			$runnynose = "";
			$phlegm = "";
			$respire = "";
			$gasp = "";
			$muscle = "";
			$headache = "";
			$diarrhea = "";
			$remark = $rs['remark'];
		  }

		  
					?>

<tr>
	
			   <td style="text-align:center;"><?php echo $r;?></td>
			   <td style="text-align:center;"><?php echo $fdate;?></td>
			   <td style="text-align:center;"><?php echo $sick; 
			   if($rs['sick'] == '1'){
			   echo $sick_data;  
			   }
			   ?></td>
			   <td style="text-align:center;"><?php echo $cough;?></td>
			   <td style="text-align:center;"><?php echo $sorethroat;?></td>
			   <td style="text-align:center;"><?php echo $runnynose;?></td>
			   <td style="text-align:center;"><?php echo $phlegm;?></td>
			   <td style="text-align:center;"><?php echo $respire;?></td>
			   <td style="text-align:center;"><?php echo $gasp;?></td>
			   <td style="text-align:center;"><?php echo $muscle;?></td>
			   <td style="text-align:center;"><?php echo $headache;?></td>
			   <td style="text-align:center;"><?php echo $diarrhea;?></td>
			   <td><?php echo $remark;?></td>
			   </tr>


					<?php 
					$strStartDate = date("Y-m-d", strtotime("+1 day", strtotime($strStartDate)));
				$r++;
				} ?>
			   
			  
			  <tbody>
			  </table>

			  <br>
<table>
<tr><td style="text-align:center;" width='50%'>______________________________________</td>
<td style="text-align:center;"></td></tr>
<tr><td style="text-align:center;">ผู้ติดตาม</td>
<td style="text-align:center;"></tr>

</table>


 
</body>
</html> 

<?php

$html = ob_get_contents();
ob_end_clean();

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'orientation' => 'L',
    'tempDir' => __DIR__ . '/tmp'
]);
$mpdf->SetDisplayMode('fullpage');
$mpdf->WriteHTML($html);
//$footer_txt = 'เอกสารพิมพ์เมื่อ: '.datetime_sub_thai(date('Y-m-d H:i:s'));
$mpdf->SetFooter($footer_txt);
$mpdf->Output();

?>



