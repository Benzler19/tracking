<?php
$byear_enc = filter_input(INPUT_GET, 'byear', FILTER_SANITIZE_STRING);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);
 $byear = base64_decode($byear_enc);
$action = base64_decode($act);
if($action == "edit"){
	$txt_title = "แก้ไข";
	$action = $action;

	$stmt_data = $conn->prepare ("SELECT * FROM ".DB_PREFIX."project_byear u
	WHERE u.byear = '$byear' LIMIT 1");
	$stmt_data->execute();	
	$row = $stmt_data->fetch(PDO::FETCH_ASSOC);
	$byear = $row['byear']+543;





}else{
	$txt_title = "เพิ่ม";
	$action = "add";

}
?>

		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
				<i class="fas fa-th-list"></i>&nbsp;<?php echo $txt_title;?>ปีงบ 
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<a href="#" onclick="javascript:history.back()" class="btn btn-defalse btn-sm font-weight-bold mr-2"  title="ย้อนกลับ"><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></a>
					</div>
				</div>
			</div>


<form class="form" enctype="multipart/form-data" >
<input type="hidden" class="form-control"  name="act" id="act" value="<?php echo $action;?>"/>
<!-- <input type="hidden" class="form-control"  name="byear" id="byear" value="<?php echo $byear;?>"/> -->
<input type="hidden" class="form-control"  name="org_id" id="org_id" value="<?php echo $logged_org_id;?>"/>
	<div class="card-body">
	<div class="row">
	<div class="col-lg-12">
		
		<div class="form-group row">
			<div class="col-lg-4">
				<label>ปีงบประมาณ</label>
				<input type="text" class="form-control"  name="byear" id="byear" placeholder="ปีงบ" value="<?php echo $byear;?>"/>
				
			</div>

					<div class="col-lg-2">
						<label>สถานะใช้งาน</label>
						<select class="form-control "  name="byear_active" id="byear_active">
							<option value="1" <?php if($row['byear_active'] == '1' ){echo "selected";} ?>>เปิดใช้งาน</option>
							<option value="0" <?php if($row['byear_active'] == '0' ){echo "selected";} ?>>ปิดใช้งาน</option>
						</select>
					</div>
				</div>
		

		


		</div>
		</div><!--row-->
		</div>



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<button type="button" class="btn btn-primary mr-2" id="btnSave"><i class="fa fa-save" title="บันทึก" ></i> บันทึก</button>
				<button type="button" class="btn btn-warning" onclick="javascript:history.back()" ><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></button>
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



						
}); 






$('#btnSave').click(function(e){
        e.preventDefault();
        if ($('#byear').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาปีงบ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else{
		// var org_id = $("#org_id").val();
        // var org_name = $("#org_name").val();
		// var flag = $("#flag").val();
        

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/systems/byear-add.php",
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
                    //liff.closeWindow();
                    window.location.replace("dashboard.php?module=systems&page=byear");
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