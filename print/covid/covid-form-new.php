<?php  session_start(); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once("../../func/func_chk_login.php");
require_once("../../condb/conndb.inc.php");
require_once("../../func/func.inc.php");
//$getOid = $_GET['oid'];
$login_distcode = $_SESSION['login_distcode'];
$login_provcode = $_SESSION['login_provcode'];
$login_personname = $_SESSION['login_personname'];
$login_name = $_SESSION['login_name'];
$login_staffname = $_SESSION['login_staffname'];
if($login_staffname ==''){
    $login_staffname = "ไม่ระบุ";
}
$login_staffoffice = $_SESSION['login_staffoffice'];

// add Lib mPDF to projectr
//require_once "../../config.php";
//require_once ABSPATH."/core/checklogin.php";
require_once "../../vendor/autoload.php";
//require_once ABSPATH."/core/functions.php";

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");

$getid = $_GET['oid'];
//$getid = base64_decode($getid);
//$data_explode = explode("-", $getid);
//$hospcode_check =  $data_explode[0]; // hospcode
//$getOid = $data_explode[1]; // oid


$sql = "SELECT p.oid,p.cid,CONCAT(t.titlename,p.fname,' ',p.lname) AS fullname
,p.sex AS sex , p.birth,p.age_y 
,p.typearea,p.telephone,p.latitude,p.longitude
,p.house,p.village,ctb.tambonname,cam.AMPURNAME,cch.CHANGWATNAME AS changwatname
,CONCAT(p.house,'  หมู่ที่ ',p.village,'  ต.',ctb.tambonname,'   อ.',cam.AMPURNAME,'  จ.',cch.CHANGWATNAME) AS addr
,p.datebegin,p.datedx,p.diagnosis,p.opdipd,statusreport
,p.officename,oc.occupaname,REPLACE(REPLACE(h.hosname,'โรงพยาบาลส่งเสริมสุขภาพตำบล','รพ.สต.'),'โรงพยาบาล','รพ.') AS hosname
,p.wbc,p.plt,p.hct,p.lym,p.editdate,p.approvestatus,p.hospital,p.flagsend,p.refer_status,co.c_name,p.country,n.nationname AS countryname,p.provinceback
,pro.changwatname AS provincename,p.hospcode,p.addusers,p.adddate,p.editusers,IFNULL(p.road,'-') AS road,p.datecovid,p.datefollowup,na.nationname AS personnation
FROM person_covid p
LEFT JOIN ctitle t ON p.prename = t.titlecode
LEFT JOIN ctambon ctb ON CONCAT(p.changwat,p.ampur,p.tambon) = ctb.tamboncodefull 
LEFT JOIN campur cam on CONCAT(p.changwat,p.ampur) = cam.ampurcodefull
LEFT JOIN cchangwat cch ON p.changwat = cch.changwatcode
LEFT JOIN coccupa oc ON p.occupation = oc.occupacode
LEFT JOIN chospital h ON p.hospcode = h.hoscode 
LEFT JOIN covid_group co ON p.covid_group = co.c_id
LEFT JOIN cnation n ON p.country = n.nationcode
LEFT JOIN cnation na ON p.nation = na.nationcode
LEFT JOIN cchangwat pro ON p.provinceback = pro.changwatcode
WHERE p.oid = '$getid'    LIMIT 1 ";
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

if($sex == '1'){
	$sex_m_show = "X";
}else if($sex == '2'){
	$sex_fm_show = "X";
}else{
	$sex_m_show = "";
	$sex_fm_show = "";
}

$personnation = $res_data['personnation'];

$datestart = $res_data['datefollowup'];
$date1 = str_replace('-', '/', $datestart);
$datestop =   date('Y-m-d',strtotime($date1 . "+13 days"));

$d_start = substr($datestart,8,2);
$m_start = month_to_thai_full(substr($datestart,5,2));
$y_start = (substr($datestart,0,4) + 543);

$d_stop = substr($datestop,8,2);
$m_stop = month_to_thai_full(substr($datestop,5,2));
$y_stop = (substr($datestop,0,4) + 543);



$html = "<div style='color:black;position:absolute;top:219px;left:250px;'>$login_staffname</div>
<div style='color:black;position:absolute;top:243;left:420px;'>$login_staffoffice</div>
<div style='color:black;position:absolute;top:288px;left:220px;'>$fullname</div>
<div style='color:black;position:absolute;top:288px;left:485px; width: 20px;'>$age_y</div>
<div style='color:black;position:absolute;top:288px;left:610px; width: 60px;'>$personnation</div>
<div style='color:black;position:absolute;top:310px;left:230px;'>$cid</div>
<div style='color:black;position:absolute;top:355px;left:460px;'>$telephone</div>

<div style='color:black;position:absolute;top:334px;left:125px; width: 80px;'>$house</div>
<div style='color:black;position:absolute;top:334px;left:250px; width: 50px;'>$village</div>
<div style='color:black;position:absolute;top:334px;left:450px; width: 120px;'>$road</div>

<div style='color:black;position:absolute;top:334px;left:550px; width: 200px;'>$tambonname</div>
<div style='color:black;position:absolute;top:355px;left:135px; width: 200px;'>$ampurname</div>

<div style='color:black;position:absolute;top:595px;left:180px;'>$login_staffname</div>
<div style='color:black;position:absolute;top:595px;left:500px;'>$fullname</div>
<div style='color:black;position:absolute;top:1019px;left:180px;'>$login_staffname</div>
<div style='color:black;position:absolute;top:1019px;left:500px;'>$fullname</div>

<div style='color:black;position:absolute;top:690px;left:230px;'>$fullname</div>
<div style='color:black;position:absolute;top:690px;left:510px; width: 20px;'>$age_y</div>
<div style='color:black;position:absolute;top:713px;left:230px;'>$cid</div>

<div style='color:black;position:absolute;top:468px;left:220px; width: 50px;'>$d_start</div>
<div style='color:black;position:absolute;top:468px;left:275px; width: 100px;'>$m_start</div>

<div style='color:black;position:absolute;top:468px;left:460px; width: 50px;'>$d_stop</div>
<div style='color:black;position:absolute;top:468px;left:515px; width: 100px;'>$m_stop</div>


<div style='color:black;position:absolute;top:757px;left:215px; width: 50px;'>$d_start</div>
<div style='color:black;position:absolute;top:757px;left:275px; width: 100px;'>$m_start</div>

<div style='color:black;position:absolute;top:757px;left:450px; width: 50px;'>$d_stop</div>
<div style='color:black;position:absolute;top:757px;left:515px; width: 100px;'>$m_stop</div>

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
$mpdf->SetDocTemplate('form-covid-new.pdf',true);

$mpdf->AddPage();


$mpdf->WriteHTML($html);
$mpdf->Output();

?>
