<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



// add Lib mPDF to projectr
//require_once "../../config.php";
//require_once ABSPATH."/core/checklogin.php";
require_once "../../vendor/autoload.php";
//require_once ABSPATH."/core/functions.php";

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");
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









$html = "<div style='color:black;position:absolute;top:108px;left:90px;'><strong>นายประเทือง เลื่องลือ</strong></div>
<div style='color:black;position:absolute;top:108px;left:382px;'><strong>1   2 3 4 5 6 7 8 9 10 11 12 13</strong></div>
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
    'default_font_size' => 13,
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
$mpdf->SetDocTemplate('b.pdf',true);

$mpdf->AddPage();


$mpdf->WriteHTML($html);
$mpdf->Output();

?>
