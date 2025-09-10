<?php

$numb_data = $conn->query("SELECT count(1) FROM (SELECT wt.*,COUNT(p.project_id) AS project_count
,sum(p.budget_approve) AS budget_approve
,sum(p.budget_balance) AS budget_balance
FROM cwork_type wt 
LEFT JOIN project p  ON wt.w_id = p.worktype_id
WHERE p.flag = '1'  AND p.project_byear = '$b_year' AND wt.flag = '1'
GROUP BY wt.w_id)t ")->fetchColumn();

?>

<h4 class="card-title">สรุปจำนวนโครงการ (แยกตามประเภทรายจ่าย) ปีงบ <?php echo $b_year_th;?></h4>
<hr>
    


<div class="card">
<div class="card-block">
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-12">


    




    <?php

        
   

  
        if (!(isset($pagenum))) { $pagenum = 1; }
        if ($numb_data==0) { echo "No Data"; }
        else{
        $page_rows = 100;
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
     
        $stmt_data = $conn->prepare ("SELECT wt.*,COUNT(p.project_id) AS project_count
        ,sum(p.budget_approve) AS budget_approve
        ,sum(p.budget_balance) AS budget_balance
        FROM cexpenses_type wt 
        LEFT JOIN project p  ON wt.e_id = p.expenses_type
        WHERE p.flag = '1'  AND p.project_byear = '$b_year' AND wt.flag = '1'
        GROUP BY wt.e_id
        $max");
        $stmt_data->execute();		


    ?>



<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip" id="tbData" style="margin-top: 13px !important">
    <thead>
    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>ประเภทรายจ่าย</th>
                        <th class="text-center">จำนวนโครงการ</th>
                        <th class="text-right">งบประมาณอนุมัติ</th>
                        <!-- <th>งบประมาณคงเหลือ</th> -->
                        <th class="text-center">ดู</th>	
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
                $e_id = $row['e_id'];
                $projectid = $row['project_id'];
                $projectid_enc = base64_encode($projectid);
                $e_title = $row['e_title'];
                $project_count = $row['project_count'];
                $budget_approve = $row['budget_approve'];
                $s_budget_approve +=$budget_approve;
                $budget_balance = $row['budget_balance'];
                $s_budget_balance +=$budget_balance;
                $s_project_count +=$project_count;

                ?>
                <tr>
                            <td class="text-center"><?php echo $no;?></td>
                            <td class="text-left"><?php echo $e_title;?></td>
                            <td class="text-center"><?php echo $project_count;?></td>
                            <td class="text-right"><?php echo number_format($budget_approve,2);?></td>
                            <!-- <td class="text-right"><?php echo number_format($budget_balance,2);?></td> -->
                            <td class="text-center"><a href="index.php?act=search&module=&page=main&worktype=<?php echo $w_id;?>&expenses_group=<?php echo $exp_id;?>&expenses_type=<?php echo $e_id;?>&search="><i class="fas fa-clipboard-list text-info"></i></a></td>
                    
                </tr>

            <?php 
            } // end while
            ?>
            </tbody>
            <tfoot>
            <tr>
                          
                            <td class="text-right" colspan="2">รวมทั้งหมด</td>
                            <td class="text-center" ><?php echo $s_project_count;?></td>
                            <td class="text-right"><?php echo number_format($s_budget_approve,2);?></td>
                            <!-- <td class="text-right"><?php echo number_format($s_budget_balance,2);?></td> -->
                            <td class="text-center"><a href="index.php?act=search&module=&page=main&worktype=&expenses_group=&expenses_type=&search="><i class="fas fa-clipboard-list text-info"></i></a></td>
                    
                </tr>

            </tfoot>
            </table>
        </div>
  

<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div class="d-flex flex-wrap py-2 mr-3">


<?php 
$p = 4;	//	กำหนดช่วงตัวเลขทางซ้าย และ ขวา ของหน้าที่ถูกเลือก
$Prev_Page = $pagenum-1;
$Next_Page = $pagenum+1;
$page_link = "index.php?module=$module&page=main&search=$search&pagenum";

if($pagenum==1)		//	กรณีอยู่หน้า 1 หรือยังไม่เลือกหน้า
{
    echo "<a class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";
            for($a=1;$a<=$p;$a++)
            {
                    if($pagenum+$a<$Num_Pages)
                    {
                    echo  "<a class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum+$a)."' >".($pagenum+$a)."</a>";
                    }
            }
    if($Num_Pages==2)
    {
        echo "<a class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Num_Pages'>$Num_Pages</a> ";		// แสดงหน้าสุดท้าย
        echo " <a class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Next_Page' title='หน้าถัดไป'><i class='ki ki-bold-arrow-next icon-xs'></i></a> ";		//	แสดงเครื่องหมาย >>
    }
}
else		// กรณีอยู่หน้าอื่นๆ
{
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Prev_Page' title='หน้าก่อนหน้า'><i class='ki ki-bold-arrow-back icon-xs'></i></a> ";		//	แสดงเครื่องหมาย <<
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=1'>1</a> ";		//	แสดงหมายเลข 1
}

if($pagenum==2 )	//	ถ้าอยู่หน้า 2
{
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";
        for($a=1;$a<=$p;$a++)
        {
            if($pagenum+$a<$Num_Pages)
            {		
                echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum+$a)."' >".($pagenum+$a)."</a>";
            }
        }		
}

if($pagenum>2 && $pagenum<$Num_Pages)	//	ถ้าอยู่หน้ามากกว่า 2 แต่น้อยกว่าหน้าสุดท้าย
{
    for($a=$p;$a>=1;$a--)		//	หา $p หน้าด้านซ้าย
    {
        if($pagenum-$a>1)	//	$p หน้าด้านซ้ายต้องมากกว่า 1
        {
            echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum-$a)." '>".($pagenum-$a)."</a>";
        }
    }
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";		//	หน้าปัจจุบัน
    for($a=1;$a<=$p;$a++)		//	หา $p หน้าด้านขวา
    {
        if($pagenum+$a<$Num_Pages)		//	$p หน้าด้านขวาต้องน้อยกว่าหน้าสุดท้าย
        {
            echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum+$a)."' >".($pagenum+$a)."</a>";
        }
    }
}

if($pagenum==$Num_Pages && $Num_Pages!=1 && $Num_Pages!=2)		//	ถ้าเลือกหน้าสุดท้าย
{
    for($a=$p;$a>=1;$a--)		//	หา $p หน้าด้านซ้าย
    {
        if($pagenum-$a>1)
        {
        echo  "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href='$page_link=".($pagenum-$a)." '>".($pagenum-$a)."</a>";
        }
    }
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary active mr-2 my-1' href='$page_link=$pagenum'>$pagenum</a>";		//	แสดงหน้าปัจจุบัน
}

else if($Num_Pages!=1 && $Num_Pages!=2)	//	กรณีไม่ได้เลือกหน้าสุดท้าย
{
    echo "<a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Num_Pages'>$Num_Pages</a> ";		// แสดงหน้าสุดท้าย
    echo " <a  class='btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1' href ='$page_link=$Next_Page' title='หน้าถัดไป'><i class='ki ki-bold-arrow-next icon-xs'></i></a> ";		//	แสดงเครื่องหมาย >>
}


?>



    </div>

    <div class="d-flex align-items-center py-3">
        <span class="text-muted">หน้า <?php echo $pagenum;?> / <?php echo $last;?> </span>
    </div>
</div>


            
<?php
					} // end if
					?>

                    </div>
</div>
		

</div>
</div>	



