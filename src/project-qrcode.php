<?php
$projectid = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid);

if ($projectid != '') {
    $search_data = " AND p.project_id = '$projectid'  ";
}

$numb_data = $conn->query("SELECT count(1) FROM ".DB_PREFIX."project p WHERE p.flag = '1' $search_data  ")->fetchColumn();

     
$stmt_data = $conn->prepare ("SELECT p.project_id,p.project_byear,p.project_name,p.project_place,p.road,p.purchase_type,p.egp_code,pt.p_title AS purchase_typename
,p.budget_approve,p.budget_balance,b.b_title,s.sts_name,p.project_date,a.approve_name,p.contract_startdate,p.contract_enddate,p.contract_numdate,p.warranty,p.warranty_expire,p.contract_boarddate,p.contract_receivedate,p.purchase_winname,p.purchase_winprice
,wt.w_title ,eg.exp_title,et.e_title FROM ".DB_PREFIX."project p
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
        $contract_startdate = date_db_2form($row['contract_startdate']);
        $contract_enddate = date_db_2form($row['contract_enddate']);
        $contract_numdate = $row['contract_numdate'];
        $warranty = $row['warranty'];
        if($warranty > 0){
            $warranty = $warranty." ปี";
        }else{
            $warranty = "-";
        }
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

<h4 class="card-title">QRCODE : ข้อมูลโครงการ</h4>
<hr>




<div class="card">
<div class="card-block">
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-12">

<div class="" id="printableArea" style="display:block;">
<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important; width: 21cm;
  height: 20.7cm; ">
    <thead>
    <tr>

                        
     <th class="text-center"><img src="admin/uploads/qrcode/<?php echo $projectid;?>.png" width="650"></th>


    </tr>
    <tr>

    <th  class="text-center"><?php echo $project_name;?></th>
    </tr>
    </thead>
    <tbody>
            

            </tbody>
            </table>
        </div>
        </div>


        <center>
        <button class="btn btn-default" onclick="printDiv('printableArea')"><i class="fa fa-print" aria-hidden="true" style="    font-size: 17px;"> Print</i></button>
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
