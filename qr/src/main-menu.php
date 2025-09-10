<?php
$project_code = filter_input(INPUT_GET, 'project_code', FILTER_SANITIZE_STRING);
$contract_number = filter_input(INPUT_GET, 'contract_number', FILTER_SANITIZE_STRING);


if ($project_code != '') {
    $project_code_search = " AND p.project_code = '$project_code'   ";
    $contract_number_search = "  ";
}
if ($contract_number != '') {
    $contract_number_search = " AND p.contract_number = '$contract_number'  ";
}else{
    if ($project_code != '') {
        $contract_number_search = "  ";
    }else{
        $contract_number_search = " AND p.contract_number = 'xxxxx'  ";
    }
   
}


//echo "SELECT count(1) FROM ".DB_PREFIX."project p WHERE p.flag = '1'  AND p.qrcode_gen = '1'  $project_code_search $contract_number_search  ";
$numb_data = $conn->query("SELECT count(1) FROM ".DB_PREFIX."project p WHERE p.flag = '1'  AND p.qrcode_gen = '1'  $project_code_search $contract_number_search  ")->fetchColumn();


?>

<h4 class="card-title">ระบบบริหารงานโครงการ อบจ.นครราชสีมา | Korat PAO Project Tracking </h4>
<hr>
    


<div class="card">
<div class="card-block">
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-12">


    <form class="form" enctype="multipart/form-data" method="GET">


   

            <div class="form-group row">

            <div class="col-lg-3">
				<label>รหัสโครงการ</label>
				
							<input type="text" class="form-control " placeholder="รหัสโครงการ"  name="project_code" id="project_code"  value="<?php echo $project_code;?>"/>
							
			</div>


             <div class="col-lg-6">
				<label>เลขที่สัญญา</label>
				<div class="input-group">
							<input type="text" class="form-control " placeholder="เลขที่สัญญา"  name="contract_number" id="contract_number"  value="<?php echo $contract_number;?>"/>
							<div class="input-group-append">
								<button class="btn btn-danger " type="submit" ><i class="fas fa-search"></i></button>
							</div>
						</div>
			</div>

            </div>

    </form> 




    <?php

        
   

  
        if (!(isset($pagenum))) { $pagenum = 1; }
        if ($numb_data==0) { ?>

   
            <table class="table table-bordered table-hover table-striped table-sm"  id="tbData">
                <tr>
                    <td>กรุณาระบุเลขที่โครงการหรือเลขที่สัญญา เพื่อพิมพ์ Qrcode โครงการ</td>
                </tr>
                </table>
      
    
        <?php }
        else{
        $page_rows = 1;
        $last = ceil($numb_data/$page_rows);

        if ($pagenum < 1)
        {
        $pagenum = 1;
        }
        elseif ($pagenum > $last)
        {
        $pagenum = $last;
        }

        //สำหรับจัดการหน้า
        $numb_data = $numb_data;
        if($numb_data<=$page_rows)	{
            $Num_Pages =1;
        }else if(($numb_data % $page_rows)==0){
            $Num_Pages =($numb_data/$page_rows) ;
        }else{
            $Num_Pages =($numb_data/$page_rows)+1;
            $Num_Pages = (int)$Num_Pages;
        }
        $Page_Start = ($pagenum - 1) * $page_rows; // สำหรับลำดับ
        $max = ' LIMIT ' .($pagenum - 1) * $page_rows .',' .$page_rows;	
     
        $stmt_data = $conn->prepare ("SELECT p.project_id,p.project_byear,p.project_name,p.project_place,p.road
        ,p.budget_approve,p.budget_balance,b.b_title,s.sts_name,p.project_date,a.approve_name
        ,wt.w_title ,eg.exp_title,et.e_title FROM ".DB_PREFIX."project p
        LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id 
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id
        LEFT JOIN cproject_status s ON p.project_status  = s.sts_id 
        LEFT JOIN cproject_approve a ON p.project_approve  = a.approve_id 
        WHERE p.flag = '1' AND p.qrcode_gen = '1'  $project_code_search $contract_number_search 
        $max");
        $stmt_data->execute();		


    ?>



<div class="table-responsive">
	<table class="table table-bordered table-hover "  id="tbData">
    <thead>
    <tr>
                        <th class="text-center">พิมพ์ Qrcode</th>
                        <th>ชื่อโครงการ</th>

    </tr>
    </thead>
    <tbody>
            
            <?php

            $i  = 0;
            $no = 1;
	        $no = $no * $Page_Start;
            while ($row = $stmt_data->fetch(PDO::FETCH_ASSOC))
            {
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
                $project_road = $row['road'];
                $project_place = $row['project_place'];
                $budget_balance = number_format($row['budget_balance'],2,".",",");
                $budget_approve = number_format($row['budget_approve'],2,".",",");
                $bureau_name = $row['b_title'];
                $project_status = $row['sts_name'];
                $approve_status = $row['approve_name'];

                ?>
                <tr >
                            <td class="text-center"><a href="/print/project/a4.php?projectid=<?php echo $projectid_enc;?>" target="_blank" title="พิมพ์ Qrcode"><i class="fas fa-qrcode text-danger"></i></a></td>
                            <td class="text-left text-nowrap"><?php echo $project_name;?></td>
     
                </tr>

            <?php 
            } // end while
            ?>
            </tbody>
            </table>
        </div>
  


        </div>
</div>


            
<?php
					} // end if
					?>

</div>
</div>

</div>
</div>	



