<?php
$projectid = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);


$action = base64_decode($act);
if($action == "edit"){
	$txt_title = "แก้ไข";
	$action = $action;
  
  $sql_data = "SELECT p.* FROM ".DB_PREFIX."project_plan_main p WHERE p.project_id = '$projectid' AND p.flag = '1'  LIMIT 1";
  $stmt_data = $conn->prepare ($sql_data);
  $stmt_data->execute();	
  $row_data = $stmt_data->fetch(PDO::FETCH_ASSOC);

}else{
	$txt_title = "เพิ่ม";
	$action = "add";
}
?>



		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header ribbon ribbon-right">
      <!-- <div class="ribbon-target bg-primary" style="top: 10px; right: -2px;">1</div> -->
				<h3 class="card-title">
                <i class="fas fa-plus"></i>&nbsp;<?php echo $txt_title;?>แผนดำเนินโครงการ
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
	<div class="col-lg-12">

    
<span><i class="fas fa-list"></i> ข้อมูลแผนดำเนินโครงการ</span>
  <hr>      
  <div class="form-group row">

            <!-- <div class="col-lg-3">
				<label>รหัสโครงการ</label>
				<input type="text" class="form-control"  name="project_code" id="project_code" placeholder="รหัสโครงการ" value="<?php echo $row_data['project_code'];?>"  disabled/>
				<span class="form-text text-muted"></span>
				
			</div> -->


            <div class="col-lg-1">
				<label>ปีงบ</label>
				<select class="form-control " name="byear" id="byear">
                               
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."project_byear  ORDER BY byear DESC ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['byear'];
                                    $title_selected = $row['byear'] + 543;
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['project_byear'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            <div class="col-lg-2">
				<label>เดือนที่เริ่ม</label>
				<select class="form-control " name="project_startmonth" id="project_startmonth">
                <option value="" <?php if($row_data['project_startmonth'] == "" ){echo "selected";} ?>>ระบุ</option>
                               
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cmonth  ORDER BY month_id ASC ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['month_id'];
                                    $title_selected = $row['month_fullname'];
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['project_startmonth'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            <div class="col-lg-2">
				<label>สัปดาห์ที่เริ่ม</label>
				<select class="form-control " name="project_startweek" id="project_startweek">
                <option value="" <?php if($row_data['project_startweek'] == "" ){echo "selected";} ?>>ระบุ</option>
                                <?php
                               for ($x = 1; $x <= 4; $x++) {
                                    
                                    $id_selected = $x;
                                    $title_selected = $x;
                                    ?>
                                    <option value="<?php echo $x;?>" <?php if($row_data['project_startweek'] == $x ){echo "selected";} ?>><?php echo $x;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            <div class="col-lg-2">
				<label>เดือนที่สิ้นสุด</label>
				<select class="form-control " name="project_endmonth" id="project_endmonth">
                <option value="" <?php if($row_data['project_endmonth'] == "" ){echo "selected";} ?>>ระบุ</option>
                               
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cmonth  ORDER BY month_id ASC ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['month_id'];
                                    $title_selected = $row['month_fullname'];
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['project_endmonth'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            <div class="col-lg-2">
				<label>สัปดาห์ที่สิ้นสุด</label>
				<select class="form-control " name="project_endweek" id="project_endweek">
                <option value="" <?php if($row_data['project_endweek'] == "" ){echo "selected";} ?>>ระบุ</option>
                                <?php
                               for ($x = 1; $x <= 4; $x++) {
                                    
                                    $id_selected = $x;
                                    $title_selected = $x;
                                    ?>
                                    <option value="<?php echo $x;?>" <?php if($row_data['project_endweek'] == $x ){echo "selected";} ?>><?php echo $x;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            <div class="col-lg-3">
				<label>ความสำคัญ</label>
				<select class="form-control " name="project_priority" id="project_priority">
                <option value="" <?php if($row_data['project_priority'] == "" ){echo "selected";} ?>>ระบุ</option>
                               
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cpriority  ORDER BY priority_id ASC ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['priority_id'];
                                    $title_selected = $row['priority_title'];
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['project_priority'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>



            <!-- <div class="col-lg-2">
				<label>วันที่เริ่ม</label>
				<input type="text" class="form-control"  name="projectstartdate" id="projectstartdate" placeholder="วันที่เริ่ม" value="<?php echo date_db_2form($row_data['project_startdate']);?>"  data-date-language="th-th" maxlength="10"/>
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-2">
				<label>วันที่สิ้นสุด</label>
				<input type="text" class="form-control"  name="projectenddate" id="projectenddate" placeholder="วันที่สิ้นสุด" value="<?php echo date_db_2form($row_data['project_enddate']);?>"  data-date-language="th-th" maxlength="10"/>
				<span class="form-text text-muted"></span>
				
			</div> -->

            

    </div>

    <div class="form-group row">

            <div class="col-lg-12">
				<label>กลยุทธ์ (ไม่มีให้ระบุ -)</label>
				<textarea class="form-control " name="strategy" id="strategy" rows="2"><?php echo $row_data['strategy'];?></textarea>
				
			</div>
            
		</div>


    <div class="form-group row">
        <div class="col-lg-4">
				<label>ยุทธศาสตร์</label>
                    <select class="form-control " name="stag_id" id="stag_id">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cplan_strategy ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['stag_id'];
                                    $title_selected = stripslashes($row['stag_name']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['stag_id'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            <div class="col-lg-4">
				<label>แผนงาน</label>
                    <select class="form-control " name="plan_typeid" id="plan_typeid">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cplan_type ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['plan_typeid'];
                                    $title_selected = stripslashes($row['plan_typename']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['plan_typeid'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>



    </div>

    



  <div class="form-group row">

            <div class="col-lg-12">
				<label>ชื่อโครงการ</label>
				<textarea class="form-control " name="project_name" id="project_name" rows="4"><?php echo $row_data['project_name'];?></textarea>
				
			</div>
            </div>
            <div class="form-group row">
            
            <div class="col-lg-4">
				<label>ระบุกรณี</label>
                    <select class="form-control " name="project_condition" id="project_condition">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cplan_condition ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['condition_id'];
                                    $title_selected = stripslashes($row['condition_name']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['project_condition'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            
		</div>


        <div class="form-group row">

            <div class="col-lg-12">
				<label>กิจกรรม</label>
				<textarea class="form-control " name="project_activity" id="project_activity" rows="2"><?php echo $row_data['project_activity'];?></textarea>
				
			</div>
            
		</div>

        <div class="form-group row">

            <div class="col-lg-12">
				<label>สถานที่</label>
				<textarea class="form-control " name="project_place" id="project_place" rows="2"><?php echo $row_data['project_place'];?></textarea>
				
			</div>
            
		</div>

  <div class="form-group row">

            <div class="col-lg-4">
				<label>หน่วยงานรับผิดชอบ</label>
                    <select class="form-control " name="bureau" id="bureau">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cbureau WHERE flag = '1'  AND org_id = '$logged_org_id' ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['b_id'];
                                    $title_selected = stripslashes($row['b_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['bureau_id'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>


            <div class="col-lg-4">
				<label>งาน</label>
                    <select class="form-control " name="worktype" id="worktype">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cwork_type WHERE flag = '1'  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['w_id'];
                                    $title_selected = stripslashes($row['w_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['work_typeid'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>


            <div class="col-lg-4">
				<label>หมวดค่าใช้จ่าย</label>
                    <select class="form-control " name="expenses_group" id="expenses_group">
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


            

		
			
		</div>


		<div class="form-group row">

        <div class="col-lg-3">
				<label>ประเภทค่าใช้จ่าย</label>
                    <select class="form-control " name="expenses_type" id="expenses_type">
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

            

    

            
            <div class="col-lg-3">
				<label>ประมาณการโครงการ</label>
				<input type="number" class="form-control"  name="budget" id="budget" placeholder="ประมาณการโครงการ" value="<?php echo $row_data['budget'];?>" />
				
			</div>


	

            <div class="col-lg-3">
				<label>พันธกิจ</label>
				<!-- <input type="text" class="form-control"  name="mission" id="mission" placeholder="" value="<?php echo $row_data['mission'];?>" /> -->

                <select class="form-control " name="mission" id="mission">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cplan_mission ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['mission_id'];
                                    $title_selected = stripslashes($row['mission_name']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['mission'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>


				
			</div>

            <div class="col-lg-3">
				<label>ประเภทโครงการ</label>
				<!-- <input type="text" class="form-control"  name="project_type" id="project_type" placeholder="" value="<?php echo $row_data['project_type'];?>" /> -->

                <select class="form-control " name="project_type" id="project_type">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cplan_projecttype ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['project_typeid'];
                                    $title_selected = stripslashes($row['project_typename']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['project_type'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>
    </div>


    <div class="form-group row">

<div class="col-lg-12">
    <label>หมายเหตุ</label>
    <textarea class="form-control " name="remark" id="remark" ><?php echo $row_data['remark'];?></textarea>
    
</div>

</div>


    


	


		</div><!--col-->

<!-- 		
		<div class="col-lg-3 border-x-0 border-x-md border-y border-y-md-0">

                
                


				</div> -->


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<button type="button" class="btn btn-primary mr-2" id="btnSave"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button>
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

//     $('#project_refid').select2({});

//  $("#checkAll").click(function () {
//      $('input:checkbox').not(this).prop('checked', this.checked);
//  });
						
}); 

$('#projectdate').datepicker({
        autoclose: true
});

$('#projectstartdate').datepicker({
        autoclose: true
});

$('#projectenddate').datepicker({
        autoclose: true
});


</script>

		                             
<script>


$('#btnSave').click(function(e){
        e.preventDefault();
        if ($('#project_name').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุชื่อโครงการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#worktype').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุงาน',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#expenses_group').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุหมวดรายจ่าย',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#expenses_type').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุประเภทรายจ่าย',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/project-plan/project-plan-add.php",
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
                    
                    window.location.replace("dashboard.php?module=project-plan");
                    //window.location.replace("dashboard.php?module=project&page=project-audit&projectid="+data.projectid+"&act="+data.act);
                    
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



