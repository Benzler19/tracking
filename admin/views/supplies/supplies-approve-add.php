<?php
$projectid = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);


$action = base64_decode($act);
if($action == "edit"){
	$txt_title = "แก้ไข";
	$action = $action;
  
  $sql_data = "SELECT p.* FROM ".DB_PREFIX."project p WHERE p.project_id = '$projectid' AND p.flag = '1'  LIMIT 1";
  $stmt_data = $conn->prepare ($sql_data);
  $stmt_data->execute();	
  $row_data = $stmt_data->fetch(PDO::FETCH_ASSOC);

  $approve_last_id = addApproveNumber($projectid);

}else{
	$txt_title = "เพิ่ม";
	$action = "add";
}
?>



		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header ribbon ribbon-right">
      <div class="ribbon-target bg-primary" style="top: 10px; right: -2px;">3</div>
				<h3 class="card-title">
                <i class="far fa-calendar-check"></i>&nbsp;<?php //echo $txt_title;?>บันทึกอนุมัติดำเนินการตรวจรับ
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<a href="dashboard.php?module=<?php echo $module;?>" class="btn btn-defalse btn-sm font-weight-bold mr-2" title="ย้อนกลับ"><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></a>
					</div>
				</div>
			</div>


<form class="form" enctype="multipart/form-data" >
<input type="hidden" class="form-control"  name="act" id="act" value="<?php echo $action;?>"/>
<input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
<input type="hidden" class="form-control"  name="org_id" id="org_id" value="<?php echo $logged_org_id;?>"/>
	<div class="card-body">

	
	<div class="row">
	<div class="col-lg-6">

    
<span><i class="fas fa-list"></i> ข้อมูลโครงการ</span>
  <hr>      

  <div class="form-group row">

            <div class="col-lg-12">
				<label>ชื่อโครงการ</label>
				<textarea class="form-control " name="project_name" id="project_name" disabled><?php echo $row_data['project_name'];?></textarea>
				
			</div>
            
		</div>

  <div class="form-group row">
            <div class="col-lg-4">
				<label>งาน</label>
                    <select class="form-control " name="worktype" id="worktype" disabled>
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cwork_type WHERE flag = '1'  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['w_id'];
                                    $title_selected = stripslashes($row['w_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['worktype_id'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>


            <div class="col-lg-4">
				<label>หมวดค่าใช้จ่าย</label>
                    <select class="form-control " name="expenses_group" id="expenses_group" disabled>
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cexpenses_group WHERE flag = '1'  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['exp_id'];
                                    $title_selected = stripslashes($row['exp_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['expenses_group'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>


            <div class="col-lg-4">
				<label>ประเภทค่าใช้จ่าย</label>
                    <select class="form-control " name="expenses_type" id="expenses_type" disabled>
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cexpenses_type WHERE flag = '1'  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['e_id'];
                                    $title_selected = stripslashes($row['e_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['expenses_type'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

		
			
		</div>


		<div class="form-group row">

    

            <div class="col-lg-6">
				<label>วันที่โครงการ</label>
				<input type="text" class="form-control"  name="projectdate" id="projectdate" placeholder="วันที่โครงการ" value="<?php echo date_db_2form($row_data['project_date']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-6">
				<label>งบประมาณอนุมัติ</label>
				<input type="number" class="form-control"  name="budget_approve" id="budget_approve" placeholder="งบประมาณอนุมัติ" value="<?php echo $row_data['budget_approve'];?>"  disabled/>
				
			</div>


		</div>


        <div class="form-group row">

            <div class="col-lg-12">
				<label>ถนน</label>
				<input type="text" class="form-control"  name="road" id="road" placeholder="ถนน" value="<?php echo $row_data['road'];?>"  disabled/>
				
			</div>
		</div>

        <div class="form-group row">

            <div class="col-lg-12">
				<label>สถานที่</label>
                <textarea class="form-control " name="project_place" id="project_place" disabled><?php echo $row_data['project_place'];?></textarea>
				
			</div>
		</div>

        <span><i class="fas fa-list"></i> สถานะโครงการ </span>
  <hr>  
            
  <div id="status_detail"></div> 

        

	


		</div><!--col-->

        <?php
         $numb_pricecenter = $conn->query("SELECT COUNT(1) FROM project_files pf WHERE pf.flag = '1' AND pf.project_id = '$projectid' AND pf.file_type = 'pricecenter'")->fetchColumn();
         $numb_tor = $conn->query("SELECT COUNT(1) FROM project_files pf WHERE pf.flag = '1' AND pf.project_id = '$projectid' AND pf.file_type = 'tor'")->fetchColumn();
         $numb_supplies = $conn->query("SELECT COUNT(1) FROM project_files pf WHERE pf.flag = '1' AND pf.project_id = '$projectid' AND pf.file_type = 'supplies'")->fetchColumn();
         $numb_win = $conn->query("SELECT COUNT(1) FROM project_files pf WHERE pf.flag = '1' AND pf.project_id = '$projectid' AND pf.file_type = 'win'")->fetchColumn();
         $numb_contract = $conn->query("SELECT COUNT(1) FROM project_files pf WHERE pf.flag = '1' AND pf.project_id = '$projectid' AND pf.file_type = 'contract'")->fetchColumn();
        
        ?>
		
		<div class="col-lg-6 border-x-0 border-x-md border-y border-y-md-0">
        <span><i class="fas fa-list"></i> อนุมัติให้ตรวจรับ <!--<a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddApprove"><i class="far fa-plus-square"></i> บันทึกจัดซื้อ/จัดจ้าง</a>-->
        <?php if(($numb_pricecenter > 0) AND ($numb_tor > 0) AND ($numb_supplies > 0) AND ($numb_win > 0) AND ($numb_contract > 0)){ ?>

     <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddApprove"><i class="far fa-plus-square"></i> อนุมัติตรวจรับ</a>

 <?php }else{ ?>
    <a href="#" class="btn btn-sm btn-default" ><i class="far fa-plus-square"></i> อนุมัติตรวจรับ</a>
        <?php } ?>
        </span>
  <hr>  

  <?php 

 if(($numb_pricecenter > 0) AND ($numb_tor > 0) AND ($numb_supplies > 0) AND ($numb_win > 0) AND ($numb_contract > 0)){
     //echo "seccuess";
 }else{ ?>
     <div class="alert alert-custom alert-notice alert-light-danger fade show" role="alert">
                        <div class="alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="alert-text">ไม่สามารถอนุมัติตรวจรับงานได้ เนื่องจากไฟล์เอกสารไม่ครบ</div>
                        <div class="alert-close">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true"><i class="ki ki-close"></i></span>
                            </button>
                        </div>
                    </div>
 <?php }
  
  ?>

<?php 
	
    if($row_data['supplies_approve'] == '1' ){ ?>
        <div class="alert alert-custom alert-notice alert-light-success fade show" role="alert">
                           <div class="alert-icon"><i class="fas fa-check"></i></div>
                           <div class="alert-text">อนุมัติตรวจรับสำเร็จ </div>
                           <div class="alert-close">
                               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                   <span aria-hidden="true"><i class="ki ki-close"></i></span>
                               </button>
                           </div>
                       </div>
    <?php }
     
     ?>

            
  <!-- <div id="approve_detail"></div>   -->

            <div class="form-group row">
            <div class="col-lg-3">
				<label>วันที่อนุมัติ</label>
				<input type="text" class="form-control"  name="supplies_approvedate_show" id="supplies_approvedate_show" placeholder="วันที่" value="<?php echo date_db_2form($row_data['supplies_approvedate']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-9">
				<label>สถานะอนุมัติ</label>
				<select class="form-control " name="supplies_approve_show" id="supplies_approve_show" disabled>
                       <option value="0" <?php if($row_data['supplies_approve'] == '0' ){echo "selected";} ?>>W-รอดำเนินการ</option>
                       <option value="1" <?php if($row_data['supplies_approve'] == '1' ){echo "selected";} ?>>X-อนุมัติให้ตรวจรับ</option>
                       <option value="2" <?php if($row_data['supplies_approve'] == '2' ){echo "selected";} ?>>C-รออนุมัติ</option>
                              
                    </select>
				
			</div>

		    </div>


            <div class="form-group row">
            <div class="col-lg-12">
				<label>ผู้อนุมัติ</label>
                <?php 
                $supplies_approveusers = $row_data['supplies_approveusers'];
                $supplies_approveusers = getUsers($supplies_approveusers);
                ?>
				<input type="text" class="form-control"  name="supplies_approveusers_show" id="supplies_approveusers_show" placeholder="" value="<?php echo $supplies_approveusers;?>"  disabled/>

				
			</div>

            

		    </div>

    
           


            



				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
            <!-- <?php
            //if(($numb_pricecenter > 0) AND ($numb_tor > 0) AND ($numb_supplies > 0) AND ($numb_win > 0) AND ($numb_contract > 0)){
            ?>
				<button type="button" class="btn btn-primary mr-2" id="btnAddSuppliesApprove"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button>
            <?php //} ?> -->
				<button type="button" class="btn btn-danger" onclick="javascript:history.back()" ><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></button>
			</div>
			<div class="col-lg-6 text-right">
				<!--<button type="reset" class="btn btn-danger">Delete</button>-->
			</div>
		</div>
	</div>
</form>

</div>
		<!--end::Card-->




         <!--begin::Modal-->
         <div class="modal fade" id="modalAddApprove" tabindex="-1" role="dialog" aria-labelledby="modalAddApprove" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> อนุมัติตรวจรับงาน</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                        <input type="hidden" class="form-control"  name="act" id="act" value="edit"/>
                                        <input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
                       
                                          

                                        <div class="form-group row">
            <div class="col-lg-3">
				<label>วันที่</label>
				<input type="text" class="form-control"  name="supplies_approvedate" id="supplies_approvedate" placeholder="วันที่" value="<?php echo date_db_2form($row_data['supplies_approvedate']);?>"  data-date-language="th-th" maxlength="10"/>
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-9">
				<label>สถานะอนุมัติ</label>
				<select class="form-control " name="supplies_approve" id="supplies_approve">
                       <option value="0" <?php if($row_data['supplies_approve'] == '0' ){echo "selected";} ?>>W-รอดำเนินการ</option>
                       <option value="1" <?php if($row_data['supplies_approve'] == '1' ){echo "selected";} ?>>A-อนุมัติให้ตรวจรับ</option>
                       <option value="2" <?php if($row_data['supplies_approve'] == '2' ){echo "selected";} ?>>C-รออนุมัติ</option>
                              
                    </select>
				
			</div>

		    </div>


          

                


                                          <div class="form-group row">
                                            <div class="col-lg-2">
                                            <button type="button" class="btn btn-success mr-2" id="btnAddSuppliesApprove"><i class="far fa-save"></i> บันทึก</button>
                                            </div>
                                            
                                          </div>
                                   
    
    
                                    </div>
                                    <div class="modal-footer">
                                    
                                        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="far fa-times-circle"></i> ปิด</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form>
                        <!--end::Modal-->




        <script>
$(document).ready(function () {
    'use strict';
    loaddata_audit_status();
    //loaddata_purchase_files();
}); 

$('#projectdate').datepicker({
        autoclose: true
});
$('#supplies_approvedate').datepicker({
        autoclose: true
});
$('#receivedate').datepicker({
        autoclose: true
});

 //Example 2
 $('#filer_example2').filer({
        limit: 10,
        maxSize: 10,
        //extensions: ['jpg', 'jpeg', 'png', 'gif','pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar'],
		extensions: ['pdf', 'doc', 'docx', 'xls','xlsx'],
        changeInput: true,
        showThumbs: true,
        addMore: true
    });


function loaddata_audit_status() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/project/project-audit-data-view.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#status_detail").empty(); //add preload
                        $("#status_detail").append(data);

                    } // success
                });
}


function loaddata_purchase_files() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/purchase/purchase-files-data.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#files_detail").empty(); //add preload
                        $("#files_detail").append(data);

                    } // success
                });
}


</script>

		                             
<script>



$('#btnAddSuppliesApprove').click(function(e){
        e.preventDefault();
        if ($('#projectid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#supplies_approvedate').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุวันที่',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/supplies/supplies-approve-add.php",
            dataType: "json",
			data: data,
			processData: false,
            contentType: false,
            success: function(data) {  
              if (data.code == "200") {
                Swal.fire({
                icon: 'success',
                title: 'บันทึกสำเร็จ',
                showConfirmButton: false,
                timer: 1500
                })
                    .then((value) => {
                    window.location.reload();
                    
                }); 
                } else if (data.code == "404") {
                  //swal("ไม่สามารถบันทึกข้อมูลได้ กรุณาลองอีกครั้ง")
                   Swal.fire({
                    icon: 'error',
                    title: 'ไม่สามารถบันทึกข้อมูลได้',
                    text: 'กรุณาลองใหม่อีกครั้ง'
                    })
                    .then((value) => {
                      //liff.closeWindow();
                  });
                }
            } // success
        });

        }
    
      }); //  click



</script>



