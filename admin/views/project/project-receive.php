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
      <div class="ribbon-target bg-primary" style="top: 10px; right: -2px;">4</div>
				<h3 class="card-title">
                <i class="far fa-calendar-check"></i>&nbsp;<?php //echo $txt_title;?>บันทึกรับเอกสารโครงการ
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

		
		<div class="col-lg-6 border-x-0 border-x-md border-y border-y-md-0">
        <span><i class="fas fa-list"></i> ข้อมูลการรับเอกสาร <!--<a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddApprove"><i class="far fa-plus-square"></i> บันทึกจัดซื้อ/จัดจ้าง</a>--></span>
  <hr>  
            
  <!-- <div id="approve_detail"></div>   -->

            <div class="form-group row">
                <div class="col-lg-6">
                    <label>วันที่รับเอกสาร</label>
                    <input type="text" class="form-control"  name="receivedate" id="receivedate" placeholder="วันที่โครงการ" value="<?php echo date_db_2form($row_data['project_receivedate']);?>"  data-date-language="th-th" maxlength="10" />
                    <span class="form-text text-muted"></span>
				
			    </div>

		    </div>

            <div class="form-group row">

            <div class="col-lg-12">
                <label>ผู้รับเอกสาร</label>
                <textarea class="form-control " name="project_receivename" id="project_receivename" ><?php echo $row_data['project_receivename'];?></textarea>
                
            </div>
            </div>



				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<button type="button" class="btn btn-primary mr-2" id="btnAddReceive"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button>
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




        <script>
$(document).ready(function () {
    'use strict';
    loaddata_audit_status();
}); 

$('#projectdate').datepicker({
        autoclose: true
});
$('#approvedate').datepicker({
        autoclose: true
});
$('#receivedate').datepicker({
        autoclose: true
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


</script>

		                             
<script>



$('#btnAddReceive').click(function(e){
        e.preventDefault();
        if ($('#projectid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#receivedate').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุวันที่รับเอกสาร',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#project_receivename').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุผู้รับเอกสาร',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/project/project-receive-add.php",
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
                      //$('#modalAddApprove').modal('hide');
                      //loaddata_approve_status();
                    window.location.replace("dashboard.php?module=project");
                    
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
                }else if (data.code == "201") {
                  //swal("ไม่สามารถบันทึกข้อมูลได้ กรุณาลองอีกครั้ง")
                   Swal.fire({
                    icon: 'error',
                    title: 'ไม่สามารถบันทึกข้อมูลได้',
                    text: 'ยอดเงินเกินจำนวนค่าซ่อม'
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



