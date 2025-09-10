<?php
$projectid = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid);

if ($projectid != '') {
    $search_data = " AND p.project_id = '$projectid'  ";
}

$numb_data = $conn->query("SELECT count(1) FROM ".DB_PREFIX."project p WHERE p.flag = '1' $search_data  ")->fetchColumn();

     
$stmt_data = $conn->prepare ("SELECT p.project_id,p.project_byear,p.project_name,p.project_place,p.road,p.purchase_type,p.egp_code,pt.p_title AS purchase_typename
,p.budget_approve,p.budget_balance,b.b_title,s.sts_name,p.project_date,a.approve_name,p.contract_startdate,p.contract_enddate,p.contract_numdate,p.warranty,p.warranty_expire,p.contract_boarddate,p.contract_receivedate,p.purchase_winname,p.purchase_winprice
,wt.w_title ,eg.exp_title,et.e_title ,p.contract_number,p.qrcode_gen
FROM ".DB_PREFIX."project p
LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
LEFT JOIN cbureau b ON p.bureau_id = b.b_id
LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id 
LEFT JOIN cpurchase_type pt ON p.purchase_type  = pt.p_id
WHERE p.flag = '1' $search_data 
$max");
$stmt_data->execute();	

$row = $stmt_data->fetch(PDO::FETCH_ASSOC);
        $i++;
        $no++;
        $projectid = $row['project_id'];
        $projectid_enc = base64_encode($projectid);
        $project_name = $row['project_name'];
        $project_date = date_db_2form($row['project_date']);
        $project_byear = ($row['project_byear']+543);
        $w_title = $row['w_title'];
        $exp_title = $row['exp_title'];
        $e_title = $row['e_title'];
        $road = $row['road'];
        $budget_balance = number_format($row['budget_balance'],2,".",",");
        $budget_approve = number_format($row['budget_approve'],2,".",",");
        $b_title = $row['b_title'];
        $project_place = $row['project_place'];
        $purchase_typename = $row['purchase_typename'];
        $egp_code = $row['egp_code'];
        $contract_number = $row['contract_number'];
        $contract_startdate = date_db_2form($row['contract_startdate']);
        $contract_enddate = date_db_2form($row['contract_enddate']);
        $contract_numdate = $row['contract_numdate'];
        $warranty = $row['warranty'];
        if($warranty > 0){
            $warranty = $warranty." ปี";
        }else{
            $warranty = "-";
        }
        $qrcode_gen = $row['qrcode_gen'];
        $warranty_expire = date_db_2form($row['warranty_expire']);
        $contract_receivedate = date_db_2form($row['contract_receivedate']);
        $contract_boarddate = date_db_2form($row['contract_boarddate']);
        $purchase_winprice = number_format($row['purchase_winprice']);
        $purchase_winname = $row['purchase_winname'];

        $sql_win = "SELECT * FROM company_main WHERE comp_id = '$purchase_winname' ";
        $stmt_win = $conn->prepare ($sql_win);
        $stmt_win->execute();	
        $row_w = $stmt_win->fetch(PDO::FETCH_ASSOC);

        $winname = $row_w['comp_name'];


        $sql_ampur = "SELECT GROUP_CONCAT(a.ampurname) AS ampur_name 
        FROM project_ampur pa
        LEFT JOIN campur a  ON CONCAT(pa.changwat,pa.ampur) = a.ampurcodefull
        WHERE pa.project_id = '$projectid' AND pa.flag = '1' ";
        $stmt_data_ampur = $conn->prepare ($sql_ampur);
        $stmt_data_ampur->execute();	
        $row_ampur = $stmt_data_ampur->fetch(PDO::FETCH_ASSOC);
        $ampur_name = $row_ampur['ampur_name'];
        




?>

<h4 class="card-title">สรุปข้อมูลโครงการ</h4>
<hr>




<div class="card">
<div class="card-block">
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-12">

<div class="" id="printableArea" style="display:block;">
<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
    <thead>
    <tr>

                        <th colspan="3"><i class="fas fa-check text-success"></i> <?php echo $project_name;?></th>
                        <th ><?php if($qrcode_gen != ""){?><img src="admin/uploads/qrcode/<?php echo $projectid;?>.png" width="120"><?php } ?></th>


    </tr>
    </thead>
    <tbody>
            
                <tr>
                            <td class="text-left" width = "20%">วันที่รับโครงการ</td>
                            <td class="text-left"><?php echo $project_date;?></td>
                            <td class="text-left" width = "20%">ปีงบประมาณ</td>
                            <td class="text-left"><?php echo $project_byear;?></td>

                </tr>

                <tr>
                            <td class="text-left" >หน่วยงาน</td>
                            <td class="text-left"><?php echo $b_title;?></td>
                            <td class="text-left" >งาน</td>
                            <td class="text-left"><?php echo $w_title;?></td>

                </tr>
            
                <tr>
                            <td class="text-left">หมวดรายจ่าย</td>
                            <td class="text-left"><?php echo $exp_title;?></td>
                            <td class="text-left">ประเภทรายจ่าย</td>
                            <td class="text-left"><?php echo $e_title;?></td>

                </tr>
      
                <tr>
                            <td class="text-left">ถนน</td>
                            <td class="text-left" colspan="3"><?php echo $road;?></td>

                </tr>
                <tr>
                            <td class="text-left">สถานที่</td>
                            <td class="text-left" colspan="3"><?php echo $project_place;?></td>

                </tr>
                <tr>
                            <td class="text-left">อำเภอ</td>
                            <td class="text-left" colspan="3"><?php echo $ampur_name;?></td>

                </tr>
                <tr>
                            <td class="text-left">งบประมาณ(บาท)</td>
                            <td class="text-left" colspan="3"><?php echo $budget_approve;?> บาท</td>

                </tr>

                <tr>
                            <td class="text-left">ประเภทการจัดหา</td>
                            <td class="text-left" ><?php echo $purchase_typename;?> </td>
                            <td class="text-left">เลขที่สัญญา</td>
                            <td class="text-left" ><?php echo $contract_number;?> </td>

                </tr>


                <tr>
                            <td class="text-left">วันที่เริ่มสัญญา</td>
                            <td class="text-left" ><?php echo $contract_startdate;?> </td>
                            <td class="text-left">วันที่จบสัญญา</td>
                            <td class="text-left" ><?php echo $contract_enddate;?> </td>

                </tr>

                <tr>
                            <td class="text-left">ระยะเวลา(วัน)</td>
                            <td class="text-left" ><?php echo $contract_numdate;?> </td>
                            <td class="text-left"></td>
                            <td class="text-left" ></td>

                </tr>

                <tr>
                            <td class="text-left">ระยะเวลารับประกัน(ปี)</td>
                            <td class="text-left" ><?php echo $warranty;?> </td>
                            <td class="text-left">วันที่หมดประกัน</td>
                            <td class="text-left" ><?php echo $warranty_expire;?> </td>

                </tr>

                <tr>
                            <td class="text-left">วันส่งมอบงาน</td>
                            <td class="text-left" ><?php echo $contract_receivedate;?> </td>
                            <td class="text-left">วันกรรมการตรวจรับ</td>
                            <td class="text-left" ><?php echo $contract_boarddate;?> </td>

                </tr>

                <tr>
                            <td class="text-left">ผู้ชนะ</td>
                            <td class="text-left" colspan="3"><?php echo $winname;?> </td>
    

                </tr>

                <tr>
                            <td class="text-left">ราคาชนะราคา(บาท)</td>
                            <td class="text-left" ><?php echo $purchase_winprice;?> บาท</td>
                            <td class="text-left"></td>
                            <td class="text-left" ></td>

                </tr>

            </tbody>
            </table>
        </div>
        </div>


        <center>
        <button class="btn btn-default" onclick="printDiv('printableArea')"><i class="fa fa-print" aria-hidden="true" style="    font-size: 17px;"> Print</i></button>
	<a href="https://koratpao.go.th/petition65/frm_telpage.php" target="_blank"><button class="btn btn-default" ><i class="fas fa-bullhorn" aria-hidden="true" style="font-size: 17px;"> แจ้งเรื่องร้องเรียน</i></button></a> 

	</center>

  


                    </div>
</div>
		

</div>
</div>	




<script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}

</script>
