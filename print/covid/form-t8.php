<?php
 session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../func/func_chk_login.php';
require_once '../../condb/conndb.inc.php';
require_once '../../func/func.inc.php';
//$getOid = $_GET['oid'];
$login_distcode = $_SESSION['login_distcode'];
$login_provcode = $_SESSION['login_provcode'];
$login_personname = $_SESSION['login_personname'];
$login_userposition = $_SESSION['login_userposition'];
$login_name = $_SESSION['login_name'];
$login_staffname = $_SESSION['login_staffname'];
if ($login_staffname == '') {
    $login_staffname = 'ไม่ระบุ';
}
$login_staffoffice = $_SESSION['login_staffoffice'];

// add Lib mPDF to projectr
//require_once "../../config.php";
//require_once ABSPATH."/core/checklogin.php";
require_once '../../vendor/autoload.php';
//require_once ABSPATH."/core/functions.php";

ob_start();
$datenow = date('Y-m-d');
$dtnow = date('Y-m-d H:i:s');

$getid = $_GET['oid'];
//$getid = base64_decode($getid);
//$data_explode = explode("-", $getid);
//$hospcode_check =  $data_explode[0]; // hospcode
//$getOid = $data_explode[1]; // oid

$sql = "SELECT p.oid,p.cid,CONCAT(t.titlename,p.fname,' ',p.lname) AS fullname
,p.fname , t.titlename , p.lname
,p.sex AS sex , p.birth,p.age_y 
,p.typearea,p.telephone,p.latitude,p.longitude
,p.house,p.village,ctb.tambonname,cam.AMPURNAME,cch.CHANGWATNAME AS changwatname
,CONCAT(p.house,'  หมู่ที่ ',p.village,'  ต.',ctb.tambonname,'   อ.',cam.AMPURNAME,'  จ.',cch.CHANGWATNAME) AS addr
,p.datebegin,p.datedx,p.diagnosis,p.opdipd,statusreport
,p.officename,oc.occupaname,REPLACE(REPLACE(h.hosname,'โรงพยาบาลส่งเสริมสุขภาพตำบล','รพ.สต.'),'โรงพยาบาล','รพ.') AS hosname
,p.wbc,p.plt,p.hct,p.lym,p.editdate,p.approvestatus,p.hospital,p.flagsend,p.refer_status,co.c_name,p.country,n.nationname AS countryname,p.provinceback
,pro.changwatname AS provincename,p.hospcode,p.addusers,p.adddate,p.editusers,IFNULL(p.road,'-') AS road,p.datecovid,p.datefollowup,na.nationname AS personnation
,p.passport,p.staythai,p.country_stayed,p.is_diarrhoea,p.is_vomiting,p.is_abdominal_pain,p.is_fever,p.is_rash,p.is_headache,p.is_jaundice
,p.is_cough,p.is_lymph,p.is_symptom_oth,p.symptom_oth_detail,p.transport_from,p.transport_to,p.transport_seat,p.transport,p.transport_desc,p.temperature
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
$titlename = $res_data['titlename'];
$fname = $titlename.$res_data['fname'];
$lname = $res_data['lname'];
$fullname = $res_data['fullname'];
$cid = $res_data['cid'];
$sex = $res_data['sex'];
$birthdate = $res_data['birth'];
if ($birthdate != '0000-00-00') {
    $birthdate = substr($res_data['birth'], 8, 2).'/'.substr($res_data['birth'], 5, 2).'/'.(substr($res_data['birth'], 0, 4) + 543);
} else {
    $birthdate = '';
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
if ($datebegin != '0000-00-00') {
    $datebegin = substr($res_data['datebegin'], 8, 2).'/'.substr($res_data['datebegin'], 5, 2).'/'.(substr($res_data['datebegin'], 0, 4) + 543);
} else {
    $datebegin = '';
}

$datedx = $res_data['datedx'];
if ($datedx != '0000-00-00') {
    $datedx = substr($res_data['datedx'], 8, 2).'/'.substr($res_data['datedx'], 5, 2).'/'.(substr($res_data['datedx'], 0, 4) + 543);
} else {
    $datedx = '';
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
if ($datesuccess == '') {
    $datesuccess = '';
} elseif ($datesuccess != '0000-00-00') {
    $datesuccess = substr($res_data['datesuccess'], 8, 2).'/'.substr($res_data['datesuccess'], 5, 2).'/'.(substr($res_data['datesuccess'], 0, 4) + 543);
} else {
    $datesuccess = '';
}

$province_back = $res_data['provinceback'];
$provincename = $res_data['provincename'];
$road = $res_data['road'];
//$nationname = $res_data['nationname'];
$datecovid = $res_data['datecovid'];
$countryname = $res_data['countryname'];

if ($province_back != '') {
    $comeback_show = $provincename;
} elseif ($province_back == '' and $country != '') {
    $comeback_show = $countryname;
} else {
    $comeback_show = '-';
}

if ($sex == '1') {
    $sex_m_show = 'X';
} elseif ($sex == '2') {
    $sex_fm_show = 'X';
} else {
    $sex_m_show = '';
    $sex_fm_show = '';
}

$personnation = $res_data['personnation'];

$staythai = $res_data['staythai'];
$country_stayed = $res_data['country_stayed'];
$passport = $res_data['passport'];

$is_diarrhoea  = $res_data['is_diarrhoea'];
$is_vomiting = $res_data['is_vomiting'];
$is_abdominal_pain  = $res_data['is_abdominal_pain'];
$is_fever = $res_data['is_fever'];
$is_rash = $res_data['is_rash'];
$is_headache = $res_data['is_headache'];
$is_jaundice = $res_data['is_jaundice'];
$is_cough = $res_data['is_cough'];
$is_lymph = $res_data['is_lymph'];
$is_symptom_oth = $res_data['is_symptom_oth'];
$symptom_oth_detail = $res_data['symptom_oth_detail'];

$transport_from = $res_data['transport_from'];
$transport_to = $res_data['transport_to'];
$transport_seat = $res_data['transport_seat'];
$transport = $res_data['transport'];
$transport_desc = $res_data['transport_desc'];
$temperature = $res_data['temperature'];

$html = "
<div style='color:black;position:absolute;top:254px;left:110px;'>x</div>
<div style='color:black;position:absolute;top:254px;left:230px;'>x</div>
<div style='color:black;position:absolute;top:254px;left:355px;'>x</div>

<div style='color:black;position:absolute;top:284px;left:230px;'>".($transport == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:284px;left:330px;'>".($transport == 1 ? $transport_desc : '')."</div>
<div style='color:black;position:absolute;top:284px;left:482px;'>".($transport == 2 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:284px;left:588px;'>".($transport == 2 ? $transport_desc : '')."</div>

<div style='color:black;position:absolute;top:328px;left:230px;'>".($transport == 4 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:328;left:283px;'>".($transport == 4 ? $transport_desc : '')."</div>
<div style='color:black;position:absolute;top:328;left:482px;'>".($transport == 3 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:328;left:613px;'>".($transport == 3 ? $transport_desc : '')."</div>

<div style='color:black;position:absolute;top:370;left:230px;'>".($transport == 5 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:370;left:330px;'>".($transport == 5 ? $transport_desc : '')."</div>

<div style='color:black;position:absolute;top:435;left:110px;width: 100px;'>$transport_from</div>
<div style='color:black;position:absolute;top:435;left:330px;width: 100px;'>$transport_to</div>
<div style='color:black;position:absolute;top:435;left:588px;width: 100px;'>$transport_seat</div>

<div style='color:black;position:absolute;top:478px;left:150px;'>$fullname</div>
<div style='color:black;position:absolute;top:478px;left:500px; width: 100px;'>$personnation</div>

<div style='color:black;position:absolute;top:522px;left:127px; width: 20px;'>$age_y</div>
<div style='color:black;position:absolute;top:522px;left:273px; width: 80px;'>".($sex == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:522px;left:320px; width: 50px;'>".($sex == 2 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:522px;left:480px; width: 50px;'>$occupaname</div>

<div style='color:black;position:absolute;top:565px;left:145px; width: 120px;'>$passport</div>

<div style='color:black;position:absolute;top:608px;left:175px; width: 120px;'>$staythai</div>

<div style='color:black;position:absolute;top:671px;left:100px; width: 300px;'>$country_stayed</div>

<div style='color:black;position:absolute;top:761px;left:142px; width: 200px;'>".($is_diarrhoea == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:761px;left:348px; width: 200px;'>".($is_vomiting == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:761px;left:487px; width: 200px;'>".($is_abdominal_pain == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:761px;left:633px; width: 200px;'>".($is_fever == 1 ? 'x' : '')."</div>

<div style='color:black;position:absolute;top:805px;left:142px; width: 200px;'>".($is_rash == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:805px;left:348px; width: 200px;'>".($is_headache == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:805px;left:487px; width: 200px;'>".($is_jaundice == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:805px;left:633px; width: 200px;'>".($is_cough == 1 ? 'x' : '')."</div>

<div style='color:black;position:absolute;top:847px;left:142px; width: 200px;'>".($is_lymph == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:847px;left:348px; width: 200px;'>".($is_symptom_oth  == 1 ? 'x' : '')."</div>
<div style='color:black;position:absolute;top:847px;left:487px; width: 200px;'>$symptom_oth_detail</div>

<div style='color:black;position:absolute;top:915px;left:527px; width: 200px;'>x</div>

<div style='color:black;position:absolute;top:985px;left:527px; width: 200px;'>x</div>

<div style='color:black;position:absolute;top:994px;left:177px; width: 200px;'>$cid</div>
<div style='color:black;position:absolute;top:1014px;left:207px; width: 200px;'>$transport_from</div>
<div style='color:black;position:absolute;top:1034px;left:127px; width: 200px;'>x</div>
<div style='color:black;position:absolute;top:1054px;left:157px; width: 200px;'>$temperature</div>

<div style='color:black;position:absolute;top:1074px;left:527px; width: 200px;'>x</div>
<div style='color:black;position:absolute;top:1074px;left:677px; width: 200px;'>x</div>


";

$defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge($fontDirs, [
        __DIR__.'/ttfonts',
    ]),
    'fontdata' => $fontData + [
        'cordianew' => [
            'R' => 'CORDIA.ttf',
            //'I' => 'THSarabunNew Italic.ttf',
            //'B' => 'THSarabunNew Bold.ttf',
        ],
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
    'tempDir' => __DIR__.'/tmp',
]);

//$mpdf->SetImportUse();
$mpdf->SetDocTemplate('t8-form.pdf', true);

$mpdf->AddPage();

$mpdf->WriteHTML($html);
$mpdf->Output();
