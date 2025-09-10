<?php  session_start(); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once("../../func/func_chk_login.php");
require_once("../../condb/conndb.inc.php");
require_once("../../func/func.inc.php");
$getOid = $_GET['oid'];
$login_distcode = $_SESSION['login_distcode'];
$login_provcode = $_SESSION['login_provcode'];

// add Lib mPDF to projectr
//require_once "../../config.php";
//require_once ABSPATH."/core/checklogin.php";
require_once "../../vendor/autoload.php";
//require_once ABSPATH."/core/functions.php";

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");

$sql = "SELECT p.oid,p.cid,CONCAT(t.titlename,p.fname,' ',p.lname) AS fullname
,p.sex , p.birth,p.age_y 
,p.typearea,p.telephone,p.latitude,p.longitude,p.village,p.house,p.tambon,p.ampur,p.changwat
,CONCAT(p.house,'  หมู่ที่ ',p.village,'  ต.',ctb.tambonname,'   อ.',cam.AMPURNAME,'  จ.',cch.CHANGWATNAME) AS addr
,p.datebegin,p.datedx,p.diagnosis,p.opdipd,statusreport
,p.officename,oc.occupaname,REPLACE(h.hosname,'โรงพยาบาลส่งเสริมสุขภาพตำบล','รพ.สต.') AS hosname,p.hospital
,p.wbc,p.plt,p.hct,p.lym,p.note,d.diseasenamethai,cam.AMPURNAME,cch.CHANGWATNAME,ctb.tambonname
FROM person_dengue p
LEFT JOIN ctitle t ON p.prename = t.titlecode
LEFT JOIN ctambon ctb ON CONCAT(p.changwat,p.ampur,p.tambon) = ctb.tamboncodefull 
LEFT JOIN campur cam on CONCAT(p.changwat,p.ampur) = cam.ampurcodefull
LEFT JOIN cchangwat cch ON p.changwat = cch.changwatcode
LEFT JOIN coccupa oc ON p.occupation = oc.occupacode
LEFT JOIN chospital h ON p.hospital = h.hoscode 
LEFT JOIN cdisease d ON p.diagnosis = d.mapdisease
WHERE p.oid = '$getOid' AND p.flag = '1' AND h.provcode = '$login_provcode' AND h.distcode = '$login_distcode'   ";
$res = mysql_query($sql);
$num = mysql_num_rows($res);

$res_data = mysql_fetch_assoc($res);
$oid = $res_data['oid'];
$cid = $res_data['cid'];
$sex = $res_data['sex'];
$age_y = $res_data['age_y'];
if($sex == '1'){
	$sex_m_show = "/";
}else if($sex == '2'){
	$sex_fm_show = "/";
}else{
	$sex_m_show = "";
	$sex_fm_show = "";
}
$fullname =  $res_data['fullname'];
$occupaname = $res_data['occupaname'];
$officename = $res_data['officename'];
$house = $res_data['house'];
$village = $res_data['village'];
$tambonname = $res_data['tambonname'];
$AMPURNAME = $res_data['AMPURNAME'];
$CHANGWATNAME = $res_data['CHANGWATNAME'];

$datebegin = date_sub_thai($res_data['datebegin']);
$diagnosis = $res_data['diagnosis'];
$diseasenamethai = $res_data['diseasenamethai'];
$diagnosis = $diagnosis.":".$diseasenamethai;


$html = "<div style='color:black;position:absolute;top:150px;left:150px;'>$fullname</div>
<div style='color:black;position:absolute;top:150px;left:530px;'>$cid</div>
<div style='color:black;position:absolute;top:180px;left:130px; width: 50px;'>$age_y</div>
<div style='color:black;position:absolute;top:180px;left:189px; width: 50px;'>$sex_m_show</div>
<div style='color:black;position:absolute;top:180px;left:228px; width: 50px;'>$sex_fm_show</div>
<div style='color:black;position:absolute;top:180px;left:308px; '>$occupaname</div>
<div style='color:black;position:absolute;top:180px;left:540px; width: 200px;'>$officename</div>
<div style='color:black;position:absolute;top:205px;left:230px; width: 200px;'>$house</div>
<div style='color:black;position:absolute;top:205px;left:320px; width: 200px;'>$village</div>
<div style='color:black;position:absolute;top:205px;left:540px; width: 200px;'>$tambonname</div>
<div style='color:black;position:absolute;top:231px;left:140px; width: 200px;'>$AMPURNAME</div>
<div style='color:black;position:absolute;top:231px;left:360px; width: 200px;'>$CHANGWATNAME</div>
<div style='color:black;position:absolute;top:423px;left:320px; width: 200px;'>$diagnosis</div>
<div style='color:black;position:absolute;top:422px;left:238px; width: 50px;'>/</div>
<div style='color:black;position:absolute;top:448px;left:163px; width: 200px;'>$datebegin</div>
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
$mpdf->SetDocTemplate('r506_1.pdf',true);

$mpdf->AddPage();


$mpdf->WriteHTML($html);
$mpdf->Output();

?>
