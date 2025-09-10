<?php
$projectid = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);
?>		
        <!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
                <i class="fas fa-list"></i>&nbsp;ประวัติการทำรายการ
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
                    <button type="button" class="btn btn-danger" onclick="javascript:history.back()" ><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></button>

					</div>
				</div>
			</div>



	<div class="card-body">

<?php

$stmt_data = $conn->prepare ("SELECT l.*,u.`name` AS uname FROM project_log l 
LEFT JOIN users u ON l.add_users = u.user_id
WHERE l.project_id = '$projectid' ");
$stmt_data->execute();	

?>
<!-- <span>จำนวน <?php echo $numb_data;?> รายการ</span> -->
<div class="table-responsive">
	<table class="table table-bordered table-hover table-strip " id="tbData" style="margin-top: 13px !important; min-height: 300px;">
    <thead>
    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>วันที่ทำรายการ</th>
                        <th>ผู้ทำรายการ</th>
                        <th>ทำรายการ</th>
                        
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
                $act = $row['act'];
                $add_date = $row['add_date'];
                $uname = $row['uname'];
         

      

                ?>
                <tr>
                            <td class="text-center"><?php echo $i;?></td>
                            <td><?php echo $add_date;?></td>
                            <td><?php echo $uname;?></td>
                            <td><?php echo $act;?></td>
  

                            
                           
                </tr>

            <?php 
            } // end while
            ?>
            </tbody>
            </table>
        </div>

        </div>
        </div>