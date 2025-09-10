<?php  session_start(); 
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);


//require_once("../../func/func_chk_login.php");
require_once("../../condb/conndb.inc.php");
require_once("../../func/func.inc.php");

require_once "../../vendor/autoload.php";
//require_once ABSPATH."/core/functions.php";

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");

$cid_enc = $_GET['cid'];
$cid = base64_decode($cid_enc);

$dtnow = datetime_sub_thai($dtnow);




$sql = "SELECT *,a.ampurname,c.changwatname
FROM covid_moph_ic ic 
LEFT JOIN campur a ON ic.amp_code = a.ampurcode AND ic.chw_code = a.changwatcode
LEFT JOIN cchangwat c ON ic.chw_code = c.changwatcode 
WHERE ic.cid = '$cid' LIMIT 1  ";
$res = mysql_query($sql);
$num = mysql_num_rows($res);

$res_data = mysql_fetch_assoc($res);
$cid = $res_data['cid'];
$person_name = $res_data['person_name'];
$person_age_year = $res_data['person_age_year'];
$appointment_date = $res_data['appointment_date'];
$appointment_time = substr($res_data['appointment_time'],0,5);
$hospital_name = $res_data['hospital_name'];
$mobile_phone = $res_data['mobile_phone'];
$ampurname = $res_data['ampurname'];
$changwatname = $res_data['changwatname'];
$hospital_appointment_slot_id = $res_data['hospital_appointment_slot_id'];
$appointment_dose_type_id = $res_data['appointment_dose_type_id']; // เข็มที่



$html = "<div style='color:black;position:absolute;top:172px;left:220px; width: 150px;'><b>$cid</b></div>
<div style='color:black;position:absolute;top:132px;left:160px; width:250px;'><b>$person_name</b></div>
<div style='color:black;position:absolute;top:172px;left:480px; width: 150px;'><b>$mobile_phone</b></div>
<div style='color:black;position:absolute;top:132px;left:570px; width: 100px;'><b>$person_age_year</b></div>

<div style='color:black;position:absolute;top:242px;left:130px; width: 100px;'><b>$appointment_date</b></div>
<div style='color:black;position:absolute;top:242px;left:350px; width: 100px;'><b>$appointment_time</b></div>
<div style='color:black;position:absolute;top:242px;left:490px; width: 100px;'><b>$appointment_dose_type_id</b></div>

<div style='color:black;position:absolute;top:280px;left:130px; width: 500px;'><b>$hospital_name</b></div>
<div style='color:black;position:absolute;top:318px;left:150px; width: 250px;'><b>$ampurname</b></div>
<div style='color:black;position:absolute;top:353px;left:130px; width: 250px;'><b>$changwatname</b></div>
<div style='color:black;position:absolute;top:470px;left:140px; width: 250px;'><b>$hospital_appointment_slot_id</b></div>
<div style='color:black;position:absolute;top:508px;left:140px; width: 250px; font-size: 14px;'>$dtnow</div>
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
    'default_font_size' => 20,
    'default_font' => 'cordianew', //browallia
    'mode' => 'utf-8',
    'format' => [148,210],
    'margin_left' => 15,    	// 15 margin_left
	'margin_right' => 15,    	// 15 margin right
	// 'mgt' => $headerTopMargin,     // 16 margin top
    // 'mgb' => $footerTopMargin,    	// margin bottom
    'margin_top' => 10,
    'margin_bottom' => 10,
	'margin_header' => 0,     // 9 margin header
	'margin_footer' => 0,     // 9 margin footer
	'orientation' => 'L',  	// L - landscape, P - portrait
    'tempDir' => __DIR__ . '/tmp',
]);

//$mpdf->SetImportUse();
$mpdf->SetDocTemplate('form-ap-2.pdf',true);

$mpdf->AddPage();


$mpdf->WriteHTML($html);
$mpdf->Output();

?>
