<?php session_start();


include_once "../config/config.php";
include_once "../config/database.php";
include_once "../core/functions.php";

//error_reporting(E_ALL);
//ini_set('display_errors', 1);

$cid = $_POST["cid"];
$sql = "SELECT * FROM breast_risk b WHERE b.cid = '$cid' AND b.flag = '1' ";
$stmt = $conn->prepare($sql);
$stmt->execute();	
$count_number = $stmt->rowCount();

$sql_nextdate = "SELECT t.maxdate,DATE_ADD(t.maxdate, INTERVAL 30 DAY) AS nextdate FROM (
  SELECT MAX(checkdate) AS maxdate FROM breast_risk b WHERE b.cid = '$cid' AND b.flag = '1'
  )t";

if($count_number != 0){
$stmt_nextdate = $conn->prepare($sql_nextdate);
$stmt_nextdate->execute();	
$row_nextdate = $stmt_nextdate->fetch(PDO::FETCH_ASSOC);
$next_date = $row_nextdate['nextdate'];

}

?>

<div class="alert alert-primary " role="alert">
<p class="text-danger">ตรวจครั้งต่อไปวันที่ <?php echo date_db_2form($next_date); ?></p>
  <p>** ให้ตรวจในช่วงมีประจำเดือนประมาณ 7-10 วัน โดยเริ่มนับตั้งแต่วันแรกของการมีประจำเดือนหรือตรวจในช่วงที่รู้สึกว่าเต้านมนิ่มลง</p>
  <p>สำหรับผู้ที่เข้าสู่วันทองซึ่งประจำเดือนหมดไปแล้วหรือได้รับการผ่าตัดมดลูกออกไปแล้ว ให้กำหนดวันที่แน่นอนสำหรับตรวจเต้านมด้วยตนเองเป็นประจำทุกเดือนเพื่อจดจำง่าย</p>
</div>
<hr>
<div class="card">
<div class="table-responsive">
<table class="table table-sm table-hover" width="100%">
<thead>
<tr>
  <th class="text-center">#</th>
  <th>วันที่ประเมิน</th>
  <th>ผลการประเมิน</th>
  <th class="text-center">รายละเอียด</th>
</tr>
</thead>
<tbody>
<?php 
if($count_number == 0){ ?>
<tr>
<td class="text-center" colspan="4">ไม่พบข้อมูล</td>
</tr>
<?php }else{
$r = 1;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
  $risk_id = $row['risk_id'];
  if(($row['risk1']=='1') OR ($row['risk2']=='1') OR ($row['risk3']=='1') OR ($row['risk4']=='1') OR ($row['risk5']=='1')){
    $risk = "risk";
    $risk_show = "<span class='text-danger'><i class='fa fa-times  m-r-5'></i>ผิดปกติ</span>";
  }else{
    $risk = "norisk";
    $risk_show = "<span class='text-success'><i class='fa fa-check  m-r-5'></i>ปกติ</span>";
  }
  ?>
<tr>
<td class="text-center"><?php echo $r;?></td>
<td><?php echo date_db_2form($row['checkdate']);?></td>
<td><?php echo $risk_show;?></td>
<td class="text-center"><a  href="?p=risk-myself-detail&riskid=<?php echo base64_encode($row['risk_id'])?>"><i class="fa fa-list  m-r-5"></i></a></td>
</tr>
<?php 
$r++;
} 
}
?>


</table>
</div>
</div>

