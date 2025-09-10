
<?php
$riskid = $_GET['riskid'];
$riskid = base64_decode($riskid);
$sql = "SELECT * FROM breast_risk b WHERE b.risk_id = '$riskid' AND b.flag = '1'  ";
$stmt = $conn->prepare($sql);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);	
$risk1 = $row['risk1'];
$breast1 = $row['breast1'];
    if($breast1 == 'r'){
        $breast1_show = "ข้างขวา";
    }else if($breast1 == 'l'){
        $breast1_show = "ข้างซ้าย";
    }else if($breast1 == 'd'){
        $breast1_show = "ทั้งสองข้าง";
    }else{
        $breast1_show = "";
    }

$risk2 = $row['risk2'];
$breast2 = $row['breast2'];
    if($breast2 == 'r'){
        $breast2_show = "ข้างขวา";
    }else if($breast2 == 'l'){
        $breast2_show = "ข้างซ้าย";
    }else if($breast2 == 'd'){
        $breast2_show = "ทั้งสองข้าง";
    }else{
        $breast2_show = "";
    }

$risk3 = $row['risk3'];
$breast3 = $row['breast3'];
    if($breast3 == 'r'){
        $breast3_show = "ข้างขวา";
    }else if($breast3 == 'l'){
        $breast3_show = "ข้างซ้าย";
    }else if($breast3 == 'd'){
        $breast3_show = "ทั้งสองข้าง";
    }else{
        $breast3_show = "";
    }

$risk4 = $row['risk4'];
$breast4 = $row['breast4'];
    if($breast4 == 'r'){
        $breast4_show = "ข้างขวา";
    }else if($breast4 == 'l'){
        $breast4_show = "ข้างซ้าย";
    }else if($breast4 == 'd'){
        $breast4_show = "ทั้งสองข้าง";
    }else{
        $breast4_show = "";
    }

$risk5 = $row['risk5'];
$breast5 = $row['breast5'];
    if($breast5 == 'r'){
        $breast5_show = "ข้างขวา";
    }else if($breast5 == 'l'){
        $breast5_show = "ข้างซ้าย";
    }else if($breast5 == 'd'){
        $breast5_show = "ทั้งสองข้าง";
    }else{
        $breast5_show = "";
    }
?>
<h4 class="card-title text-primary">ผลการประเมินภาวะเสี่ยงมะเร็งเต้านมด้วยตัวเอง</h4>
<h5 class="card-title text-danger">วันที่ประเมิน <?php echo date_db_2form(date($row['checkdate']));?></h5>
<hr>
       <!-- Row -->
       <div class="row">
                    <!-- Column -->
                    <div class="col-lg-12 col-xlg-12 col-md-12">
                    <div class="card">
                            <div class="card">
           

<div class="table-responsive">
<form class="form-horizontal form-material" id="frmCheckRisk">
                                <input type="hidden" id="checkdate" value="<?php echo date("Y-m-d");?>">
                                <input type="hidden" id="cid" value="">
                                <input type="hidden" id="lineid">
                                <input type="hidden" id="linename">
                                <input type="hidden" id="lineprofile">
                                <input type="hidden" id="linetoken">
                                <input type="hidden" id="lineutouid">
                                <input type="hidden" id="lineroomid">
                                <input type="hidden" id="linegroupid">

<table class="table table-bordered table-hover " >
<thead>
<tr>
    <th>ท่านได้ตรวจด้วยตาแล้วคลำด้วยมือ </th>
    <th width="100px" class="text-center">ปกติ</th>
    <th width="100px" class="text-center">ผิดปกติ</th>
    <th width="100px" class="text-center">เต้านม</th>
</tr>
</thead>
<tbody>

<tr>
    <td>1.เต้านมสองข้างมีการเปลี่ยนแปลงจากปกติ หรือไม่</td>
    <td class="text-center"><?php if($risk1 == 0){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php if($risk1 == 1){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php echo $breast1_show;?></td>
</tr>
<tr>
    <td>2.หัวนมมีการเปลี่ยนสีหรือมีของเหลวออกจาก หัวนมปกติหรือไม่</td>
    <td class="text-center"><?php if($risk2 == 0){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php if($risk2 == 1){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php echo $breast2_show;?></td>
</tr>
<tr>
    <td>3.หัวนมบิดเบี้ยวหรือไม่</td>
    <td class="text-center"><?php if($risk3 == 0){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php if($risk3 == 1){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php echo $breast3_show;?></td>
</tr>
<tr>
    <td>4.มีรอยยุบหรือรอยบุ๋มที่เต้านมหรือไม่</td>
    <td class="text-center"><?php if($risk4 == 0){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php if($risk4 == 1){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php echo $breast4_show;?></td>
</tr>
<tr>
    <td>5.คลำด้วยมือตามขั้นตอนต่อไปนี้ ท่านคิดว่ามีสิ่งผิดปกติหรือไม่
    <br>
    <span>-นอนหงายในท่าสบายสอดผ้าขนหนูม้วนใต้ไหล่ข้างที่จะตรวจโดยเอาแขนตั้งฉากกับไหล่</span>
    <br>
    <span>-ใช้กึ่งกลางตอนบนของ 3 นิ้ว กดเป็นวงกลม ขนาดเท่าเหรียญสิบบาท</span>
    <br>
    <span>-กด 3 ระดับ เบา กลาง หนัก เคลื่อนนิ้วให้ทั่ว เต้านมโดยไม่ยกนิ้ว</span>
    <br>
    <span>-คลำจากบริเวณใต้ราวนมจนถึงกระดูก ไห ปลาร้าในแนวขึ้นลงจนทั่วบริเวณเต้านม ถึง บริเวณใต้ท้องเเขน</span>
    
    </td>
    <td class="text-center"><?php if($risk5 == 0){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php if($risk5 == 1){echo "<i class='fa fa-check text-success'  ></i>";}?></td>
    <td class="text-center"><?php echo $breast5_show;?></td>
</tr>
<tr>
    <td colspan="4"><span class="text-danger">หมายเหตุ : ถ้าพบว่าผิดปกติ ให้ไปปรึกษาเจ้าหน้าที่ ที่ โรงพยาบาลส่งเสริมสุขภาพตำบล หรือ โรงพยาบาล. ใกล้บ้าน</span></td>
</tr>

</tbody>

<tfoot>

<tr>
    <td colspan="4"><div class="form-group">
                                        <div class="col-sm-12">
                                            
                                            <button class="btn btn-warning" onclick="liff.closeWindow();" id="btnClose">ปิด</button>
                                        </div>
                                    </div></td>
</tr>
</tfoot>
</table>

</form>

</div>


                </div>
                    <!-- Column -->
                </div>
                <!-- Row -->

                </div>
                    <!-- Column -->
                </div>
                <!-- Row -->



 