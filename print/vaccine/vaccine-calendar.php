<?php  session_start(); 
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);


//require_once("../../func/func_chk_login.php");
//require_once("../../condb/conndb.inc.php");
require_once("../../func/func.inc.php");

require_once "../../vendor/autoload.php";
//require_once ABSPATH."/core/functions.php";

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");

$numberOfDaySelect = $_GET['pnumberOfDaySelect'];
//echo "<br>";
 $numberOfWeek = $_GET['pnumberOfWeek'];
//echo "<br>";
$birthdate = $_GET['pbirthdate'];
$birthdate_ymd = (substr($birthdate,6,4)-543)."-".substr($birthdate,3,2)."-".substr($birthdate,0,2);
$birthdate_ym = (substr($birthdate,6,4)-543)."-".substr($birthdate,3,2);
$birthdate_th = date_sub_thai($birthdate_ymd);

$y_th = substr($birthdate,6,4);
$m_th = month_to_thai(substr($birthdate,3,2));
$d_th = substr($birthdate,0,2);



##### START CAL ######
// 1M
//echo "<br>";
$date_1m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +1 months"));
$date_1m_ym = date("Y-m", strtotime("$birthdate_ymd +1 months"));
//echo "<br>";
 $date1m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_1m_ym"));
 // ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_1m_ymd <= $date1m_ofweek){
 $date1M = $date1m_ofweek;
}else{
 // นัดเดือนถัดไป
 $date_1m_ym = date("Y-m", strtotime("$date_1m_ymd +1 months"));
 //echo "<br>";
 $date1m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_1m_ym"));
 $date1M = $date1m_ofweek;
}

// 2M
//echo "<br>";
$date_2m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +2 months"));
$date_2m_ym = date("Y-m", strtotime("$birthdate_ymd +2 months"));
//echo "<br>";
$date2m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_2m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_2m_ymd <= $date2m_ofweek){
$date2M = $date2m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_2m_ym = date("Y-m", strtotime("$date_2m_ymd +1 months"));
//echo "<br>";
$date2m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_2m_ym"));
$date2M = $date2m_ofweek;
}


// 4M
//echo "<br>";
$date_4m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +4 months"));
$date_4m_ym = date("Y-m", strtotime("$birthdate_ymd +4 months"));
//echo "<br>";
$date4m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_4m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_4m_ymd <= $date4m_ofweek){
$date4M = $date4m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_4m_ym = date("Y-m", strtotime("$date_4m_ymd +1 months"));
//echo "<br>";
$date4m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_4m_ym"));
$date4M = $date4m_ofweek;
}


// 6M
//echo "<br>";
$date_6m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +6 months"));
$date_6m_ym = date("Y-m", strtotime("$birthdate_ymd +6 months"));
//echo "<br>";
$date6m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_6m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_6m_ymd <= $date6m_ofweek){
$date6M = $date6m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_6m_ym = date("Y-m", strtotime("$date_6m_ymd +1 months"));
//echo "<br>";
$date6m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_6m_ym"));
$date6M = $date6m_ofweek;
}


// 9M
//echo "<br>";
$date_9m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +9 months"));
$date_9m_ym = date("Y-m", strtotime("$birthdate_ymd +9 months"));
//echo "<br>";
$date9m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_9m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_9m_ymd <= $date9m_ofweek){
$date9M = $date9m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_9m_ym = date("Y-m", strtotime("$date_9m_ymd +1 months"));
//echo "<br>";
$date9m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_9m_ym"));
$date9M = $date9m_ofweek;
}


// 12M = 1Y
//echo "<br>";
$date_12m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +12 months"));
$date_12m_ym = date("Y-m", strtotime("$birthdate_ymd +12 months"));
//echo "<br>";
$date12m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_12m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_12m_ymd <= $date12m_ofweek){
$date12M = $date12m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_12m_ym = date("Y-m", strtotime("$date_12m_ymd +1 months"));
//echo "<br>";
$date12m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_12m_ym"));
$date12M = $date12m_ofweek;
}

// 18M = 1Y6M
//echo "<br>";
$date_18m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +18 months"));
$date_18m_ym = date("Y-m", strtotime("$birthdate_ymd +18 months"));
//echo "<br>";
$date18m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_18m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_18m_ymd <= $date18m_ofweek){
$date18M = $date18m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_18m_ym = date("Y-m", strtotime("$date_18m_ymd +1 months"));
//echo "<br>";
$date18m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_18m_ym"));
$date18M = $date18m_ofweek;
}


// 30M = 2Y6M
//echo "<br>";
$date_30m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +30 months"));
$date_30m_ym = date("Y-m", strtotime("$birthdate_ymd +30 months"));
//echo "<br>";
$date30m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_30m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_30m_ymd <= $date30m_ofweek){
$date30M = $date30m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_30m_ym = date("Y-m", strtotime("$date_30m_ymd +1 months"));
//echo "<br>";
$date30m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_30m_ym"));
$date30M = $date30m_ofweek;
}


// 48M = 24Y
//echo "<br>";
$date_48m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +48 months"));
$date_48m_ym = date("Y-m", strtotime("$birthdate_ymd +48 months"));
//echo "<br>";
$date48m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_48m_ym"));
// ถ้าวันที่ครบน้อยกว่าวันที่ให้บริการ
if($date_48m_ymd <= $date48m_ofweek){
$date48M = $date48m_ofweek;
}else{
 // นัดเดือนถัดไป
$date_48m_ym = date("Y-m", strtotime("$date_48m_ymd +1 months"));
//echo "<br>";
$date48m_ofweek =  date("Y-m-d", strtotime("$numberOfWeek $numberOfDaySelect $date_48m_ym"));
$date48M = $date48m_ofweek;
}

## DSPM

$dspm_9m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +9 months"));
$dspm_18m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +18 months"));
$dspm_30m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +30 months"));
$dspm_42m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +42 months"));
$dspm_60m_ymd = date("Y-m-d", strtotime("$birthdate_ymd +60 months"));

##### END CAL ######

$newborn = date_sub_thai($birthdate_ymd);
$vac_1m = date_sub_thai($date1M);
$vac_2m = date_sub_thai($date2M);
$vac_4m = date_sub_thai($date4M);
$vac_6m = date_sub_thai($date6M);
$vac_9m = date_sub_thai($date9M);
$vac_12m = date_sub_thai($date12M);
$vac_18m = date_sub_thai($date18M);
$vac_30m = date_sub_thai($date30M);
$vac_48m = date_sub_thai($date48M);

$dspm_9m = date_sub_thai($dspm_9m_ymd);
$dspm_18m = date_sub_thai($dspm_18m_ymd);
$dspm_30m = date_sub_thai($dspm_30m_ymd);
$dspm_42m = date_sub_thai($dspm_42m_ymd);
$dspm_60m = date_sub_thai($dspm_60m_ymd);


$html = "<div style='color:black;position:absolute;top:185px;left:97px; width: 20px;'>$d_th</div>
<div style='color:black;position:absolute;top:185px;left:160px; width: 100px;'>$m_th</div>
<div style='color:black;position:absolute;top:185px;left:230px; width: 100px;'>$y_th</div>
<div style='color:black;position:absolute;top:380px;left:190px;'>$newborn</div>
<div style='color:black;position:absolute;top:420px;left:190px;'>$vac_1m</div>
<div style='color:black;position:absolute;top:480px;left:190px;'>$vac_2m</div>
<div style='color:black;position:absolute;top:590px;left:190px;'>$vac_4m</div>
<div style='color:black;position:absolute;top:690px;left:190px;'>$vac_6m</div>
<div style='color:black;position:absolute;top:743px;left:190px;'>$vac_9m</div>
<div style='color:black;position:absolute;top:772px;left:190px;'>$vac_12m</div>
<div style='color:black;position:absolute;top:830px;left:190px;'>$vac_18m</div>
<div style='color:black;position:absolute;top:890px;left:190px;'>$vac_30m</div>
<div style='color:black;position:absolute;top:935px;left:190px;'>$vac_48m</div>

<div style='color:black;position:absolute;top:365px;left:383px;'>$dspm_9m</div>
<div style='color:black;position:absolute;top:395px;left:383px;'>$dspm_18m</div>
<div style='color:black;position:absolute;top:420px;left:383px;'>$dspm_30m</div>
<div style='color:black;position:absolute;top:450px;left:383px;'>$dspm_42m</div>
<div style='color:black;position:absolute;top:480px;left:383px;'>$dspm_60m</div>
";



$defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge($fontDirs, [
        __DIR__ . '/ttfonts',
    ]),
    'fontdata' => $fontData + [
        'cordianew' => [
            'R' => 'CORDIA.ttf',
            //'I' => 'THSarabunNew Italic.ttf',
            //'B' => 'THSarabunNew Bold.ttf',
        ]
    ],
    'default_font_size' => 14,
    'default_font' => 'cordianew', //browallia
    'mode' => 'utf-8',
    'format' => [210, 297],
    'margin_left' => 15,    	// 15 margin_left
	'margin_right' => 15,    	// 15 margin right
	// 'mgt' => $headerTopMargin,     // 16 margin top
    // 'mgb' => $footerTopMargin,    	// margin bottom
    'margin_top' => 10,
    'margin_bottom' => 10,
	'margin_header' => 0,     // 9 margin header
	'margin_footer' => 0,     // 9 margin footer
	'orientation' => 'P',  	// L - landscape, P - portrait
    'tempDir' => __DIR__ . '/tmp',
]);

//$mpdf->SetImportUse();
$mpdf->SetDocTemplate('vaccine-calendar-form-1.pdf',true);

$mpdf->AddPage();


$mpdf->WriteHTML($html);
$mpdf->Output();

?>
