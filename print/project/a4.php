<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



// add Lib mPDF to projectr
require_once "../../config/database.php";
//require_once ABSPATH."/core/checklogin.php";
require_once "../../vendor/autoload.php";
//require_once ABSPATH."/core/functions.php";

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");
$project_id_enc = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($project_id_enc);

$stmt_data = $conn->prepare ("SELECT p.project_id,p.project_byear,p.project_name,p.project_place,p.road
        ,p.budget_approve,p.budget_balance,b.b_title,s.sts_name,p.project_date,a.approve_name
        ,wt.w_title ,eg.exp_title,et.e_title FROM ".DB_PREFIX."project p
        LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id
        LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
        LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id 
        WHERE p.flag = '1' AND p.qrcode_gen = '1'  AND p.project_id = '$projectid'
        $max");
        $stmt_data->execute();
		
		$row = $stmt_data->fetch(PDO::FETCH_ASSOC);
        $project_name = $row['project_name'];

//function เช็คชั่วโมง
/*function chkdup($arr){
	$val = array();
	$val1 = '';
	$result = array();
	$datas =explode(',',$arr);
	$check = array();
	$check1 = array();

	 for ($i=0; $i<count($datas); $i++) {
		 $check[$datas[$i]]++; //mark array
		 
	 	if ($check[$datas[$i]]>1){ 
			$check1[] = $datas[$i]; 
			}
			 
	   }

		$result = array_diff($datas, $check1);
		
		$i=0;
		foreach($result as $key_arr){
			$val[$i] = $key_arr;
			$i++;
		}

if(count($result) == 2){
	$val1 = $val[0].':00-'.$val[1].':00';
}elseif(count($result) == 4){
	$val1 = $val[0].':00-'.$val[1].':00'.','.$val[2].':00-'.$val[3].':00';
}elseif(count($result) == 6){
    $val1 = $val[0].':00-'.$val[1].':00'.','.$val[2].':00-'.$val[3].':00'.','.$val[4].':00-'.$val[5].':00';
}elseif(count($result) == 8){
    $val1 = $val[0].':00-'.$val[1].':00'.','.$val[2].':00-'.$val[3].':00'.','.$val[4].':00-'.$val[5].':00'.','.$val[6].':00-'.$val[7].':00';
}
//$results = print_r($val, true);  
//$results = print_r($result, true);
  
return $val1;
//return $results;

}*/



$img = $projectid.".png";





$html = "<div style='color:black;position:absolute;top:100px;left:100px;'><img src='../../admin/uploads/qrcode/$img' width='600'></div>
<div style='color:black;position:absolute;top:700px;left:100px;'>$project_name</div>";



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
    'default_font_size' => 25,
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
$mpdf->SetDocTemplate('qrcode.pdf',true);

$mpdf->AddPage();


$mpdf->WriteHTML($html);
$mpdf->Output();

?>
