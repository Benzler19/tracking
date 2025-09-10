<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// add Lib mPDF to projectr
require_once "../../config.php";
require_once "../../vendor/autoload.php";
require_once "../../core/functions.php";

ob_start();
$datenow = date("Y-m-d");
$dtnow = date("Y-m-d H:i:s");

$poid = filter_input(INPUT_GET, 'poid', FILTER_SANITIZE_STRING);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../print-style.css">



 
    <title>PO Print</title>

</head>
<body>
    <?php
    $sql = "SELECT po.*,cu.customer_name,cu.member_code,cu.customer_code,car.car_plate,driver.driver_name,pc.purchase_name
    ,pr.pnumber as prebuy_docno
    FROM market_po po 
    LEFT JOIN customer cu ON po.customer_id = cu.customer_id
    LEFT JOIN cpurchase_type_market pc ON po.purchase_type = pc.purchase_id
    LEFT JOIN customer_car car ON po.car_id = car.id
    LEFT JOIN customer_driver driver ON po.driver_id = driver.id
    LEFT JOIN market_prebuy2 pr ON po.prebuy_id = pr.oid
    WHERE po.flag = '1'  AND  po.oid = '$poid' ";
// echo $sql;
$result = $conn->prepare ($sql);
//$rs_count = count($conn->prepare ($sql));
$result->execute();

$rs = $result->fetch(PDO::FETCH_ASSOC);

$pnumber = $rs['pnumber'];
$pdate = $rs['pdate'];
$customer_code = $rs['customer_code'];
$customer_name = $rs['customer_name']; //ผู้ขาย
$car_id = $rs['car_id'];  // 
$driver_id = $rs['driver_id'];
$purchase_name = $rs['purchase_name'];  // ประเภทการขาย
$car_id = $rs['car_id'];
$car_plate = $rs['car_plate'];
$driver_id = $rs['driver_id'];
$driver_name = $rs['driver_name'];
$rubber_code = $rs['rubber_code'];
$rec_refno = $rs['rec_refno'];
$prebuy_id = $rs['prebuy_id'];

?>
<p style="font-size: 16px;">
<img src="../../uploads/images/<?php echo $cpn_cfg_logo;?>" style="width: 50px;">
<b><?php echo $cpn_cfg_name;?><br />
<?php echo $cpn_cfg_address;?></b><br />
โทรศัพท์. <?php echo $cpn_cfg_telephone;?> โทรสาร. <?php echo $cpn_cfg_fax;?></p>
<hr>
<table width="100%" border = '1'>
<tr><td colspan='3'><center><h3 style="text-decoration: underline;"> ใบชั่งยาง</h3></center></td></tr>
<tr><td colspan='3'>&nbsp;</td></tr>
<tr>
    <td width='50%'> <?php echo "<b>วันที่ชั่ง </b>".date_sub_thai($pdate); ?></td>
    <td width='10%'>&nbsp;</td>
    <td width='40%'> <?php echo "<b>เลขที่ </b> ".$pnumber; ?></td></tr>

    <tr>
<td> <?php echo "<b>ผู้ขาย/ผู้ฝาก</b> [".($customer_code!=""?$customer_code:"-")."]".$customer_name; ?></td>
    <td >&nbsp;</td>
    <td ><?php echo "<b>ประเภทการรับซื้อ</b>  ".$purchase_name; ?></td></tr>
</table>
<br>  
<table width="100%" border = '1'>
    <tr>
    <td > <?php echo "<b>ทะเบียนรถ:</b> ".$car_plate; ?></td>
    <td > <?php echo "<b>ชื่อคนขับ:</b> ".$driver_name; ?></td>
    </tr>
    <tr>
    <td > <?php echo "<b>รหัสยาง/รหัสขอนจักร:</b> ".$rubber_code; ?></td>
    <td > <?php echo "<b>เลขที่ใบแจ้ง:</b> ".($rs['prebuy_docno']!=""?$rs['prebuy_docno']:"-"); ?> </td>
    </tr>

</table>
                                                

 <br>                                               
 <table border=1 style="border:1px solid #000000; border-collapse:collapse; cellpadding:0px; cellspacing:0px;" width="100%">
 <thead>
        <tr>
            <th style="text-align:center;"><strong>ลำดับ</strong></th>
            <th style="text-align:center;"><strong>สินค้า</strong></th>
            <th style="text-align:center;"><strong>รหัสพาเลท</strong></th>
            <th>นน.รวมพาเลท(กก.)</th>
            <th>นน.พาเลท(กก.)</th>
            <th>นน.สุทธิ(กก.)</th>
         </tr>
    </thead>
        <tbody>
            <?php
             $sql = "SELECT c.*,p.product_name,p.product_fullname,pl.pallet_no FROM market_po_data c 
             LEFT JOIN cproduct p ON c.product_id = p.product_id
             LEFT JOIN market_po po ON po.oid = c.po_id
             LEFT JOIN cpallet pl ON c.pallet_number = pl.id
             WHERE c.flag = '1' AND c.po_id = '$poid' ORDER BY c.oid ASC ";
    $result = $conn->prepare ($sql);
    $rs_count = count($conn->prepare ($sql));
    $result->execute();
	$content = "";
	if ($rs_count > 0) {
		$i = 1;
		while($row = $result->fetch(PDO::FETCH_ASSOC)) {
            

            $product_id = $row['product_id'];
            $product_name = $row['product_name'];
            $product_fullname = $row['product_fullname'];
            $product_sum = $row['product_sum'];
            $product_pallet = $row['product_pallet'];
            $product_net = $row['product_net'];
            $rubber_code = $row['rubber_code'];
            $pallet_number = $row['pallet_number'];

            $s_product_net += $row['product_net'];
            $s_product_sum += $row['product_sum'];
            $s_product_pallet+= $row['product_pallet'];
            $pallet_no = $row['pallet_no'];

            ?>
			<tr style="border:1px #000;">
				<td style="text-align:center;" ><?php echo $i; ?></td>
				<td ><?php echo $product_fullname; ?></td>
				<td ><?php echo $pallet_no; ?></td>
				<td style="text-align:right;"  ><?php echo number_format($product_sum,2);?></td>
                <td style="text-align:right;"  ><?php echo number_format($product_pallet,2); ?></td>
                <td style="text-align:right;"  ><?php echo number_format($product_net,2); ?></td>
			</tr>
            <?php
			$i++;
		}
	}
        ?>                                                            
  </tbody>
        <tfoot>
            <tr>
            <td style="text-align:right;" colspan="3">รวมทั้งหมด</td>
             <td style="text-align:right;"><?php echo number_format($s_product_sum,2); ?></td>
             <td style="text-align:right;"><?php echo number_format($s_product_pallet,2); ?></td>
             <td style="text-align:right;"><?php echo number_format($s_product_net,2); ?></td>
            </tr>
            </tfoot>
      </table>

                                                                            
<span> หมายเหตุ </span>   
<?php
               $sql = "SELECT d.oid,d.po_id,d.product,d.weight_sum, p.product_name, p.product_fullname,t.product_net,pu.min AS product_min,pu.max AS product_max
             FROM market_prebuy2_data d
             LEFT JOIN market_prebuy2 pr ON d.po_id = pr.oid
             LEFT JOIN cproduct p ON d.product = p.product_id
             LEFT JOIN (
             SELECT pod.po_id,pod.product_id,SUM(pod.product_net) AS product_net,po.prebuy_id
             FROM market_po_data pod 
             LEFT JOIN market_po po ON pod.po_id = po.oid AND pod.flag = '1' 
             WHERE po.flag = '1' AND po.flag_success = '1' 
             AND po.prebuy_id = '$prebuy_id'  AND pod.po_id = '$poid'
             GROUP BY pod.product_id
             )t ON  d.product = t.product_id
             LEFT JOIN cpurchase_type_market pu ON pr.doc_type = pu.purchase_id
             WHERE d.flag = '1' AND d.po_id = '$prebuy_id'";
             ?> 
            <table border=0 style="border:1px solid #fff; border-collapse:collapse; cellpadding:0px; cellspacing:0px;" width="100%">

        <tbody>
            <?php
    $result = $conn->prepare ($sql);
    $rs_count = count($conn->prepare ($sql));
    $result->execute();
	$content = "";
	if ($rs_count > 0) {
		$i = 1;
		while($row = $result->fetch(PDO::FETCH_ASSOC)) {
            


            
            $product_fullname = $row['product_fullname'];
            //$purchase_name = $row['purchase_name'];
            $product_id = $row['product'];

            // ดึงจำนวนน้ำหนักสินค้าที่ชั่งแล้วทั้งหมด ก่อนวันที่ทำรายการเอกสารใบชั่งนี้
            $res = $conn->prepare ("SELECT pod.po_id,pod.product_id,SUM(pod.product_net) AS sum_product_net,po.prebuy_id 
            FROM market_po_data pod 
            LEFT JOIN market_po po ON pod.po_id = po.oid AND pod.flag = '1' 
            WHERE po.flag = '1' AND po.flag_success = '1' AND po.prebuy_id = '$prebuy_id' AND po.pdate < '$pdate' AND pod.product_id = '$product_id'
            GROUP BY pod.product_id");

            $res->execute();
            $rs = $res->fetch(PDO::FETCH_ASSOC);
            $sum_product_net = $rs['sum_product_net']; // จำนวนน้ำหนักสินค้าที่ชั่งแล้วทั้งหมด ก่อนวันที่ทำรายการเอกสารใบชั่งนี้

            $product_net = $row['product_net'];
            $weight_sum = $row['weight_sum']; // น้ำหนักสินค้าที่ตกลงกันไว้
            $send_sum = $row['product_net'] + $sum_product_net; // จำนวนที่ชั่งแล้วรวมทุกใบชั่ง
            if($weight_sum > $send_sum){
                $weight_diff = $weight_sum - $send_sum; // จำนวนน้ำหนักสินค้าขาดส่ง
            }else {
                $weight_diff = '0';
            }
            $product_min = $row['product_min'];
            $min_check = $weight_sum - $product_min; // จำนวนต่ำสุด
            $product_max = $row['product_max'];
            $max_check = $weight_sum + $product_max; // จำนวนสูงสุด
            if($send_sum <= $max_check){
                $product_pay = $product_net; // จำนวนจ่ายเงิน
            }else{
                $product_pay_over = $send_sum - $max_check; // จำนวนสินค้าที่เกินจากค่า MAX
                $product_pay = $product_net - $product_pay_over; // จำนวนจ่ายเงิน
            }


            ?>
			<tr style="border:1px  #d8d8d8;">
				<td style="text-align:center;" valign="top" ><?php echo $i; ?>.</td>
                <td ><?php 
                echo $product_fullname." คิดราคา".$purchase_name." ".number_format($product_pay,2)." กก. น้ำหนักขาดส่ง ".number_format($weight_diff,2)." กก. ";
                if($product_pay_over > 0){
                echo "<br>น้ำหนัก ".number_format($product_pay_over,2)." กก. คิดราคาของวันถัดไป";
                }
                //echo "<br> (".number_format($send_sum,2)."/".number_format($min_check,2)."/".number_format($max_check,2).")"; ?></td>
			</tr>
            <?php
            $i++;
            // reset ก่อนคิดใหม่ 
            $product_pay_over = 0;
            $product_pay = 0;
            $weight_diff = 0;
		}
	}
        ?>                                                            
  </tbody>
      </table>     
                                                                        <br>
                                                                        
<br>
<table>
<tr><td style="text-align:center;" width='50%'>______________________________________</td><td style="text-align:center;">___________________________________</td></tr>
<tr><td style="text-align:center;">ผู้ขายสินค้า</td><td style="text-align:center;">ผู้รับสินค้า<br>(______________________________)</td></tr>

</table>
</body>
</html> 

<?php

$html = ob_get_contents();
ob_end_clean();

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'orientation' => 'P',
    'tempDir' => __DIR__ . '/tmp'
]);
$mpdf->SetDisplayMode('fullpage');
$mpdf->WriteHTML($html);
$footer_txt = 'เอกสารพิมพ์เมื่อ: '.datetime_sub_thai(date('Y-m-d H:i:s'));
$mpdf->SetFooter($footer_txt);
$mpdf->Output();

?>



