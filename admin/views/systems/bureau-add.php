<?php
$bid = filter_input(INPUT_GET, 'bid', FILTER_SANITIZE_STRING);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);
$bid = base64_decode($bid);
$action = base64_decode($act);
if($action == "edit"){
	$txt_title = "แก้ไข";
	$action = $action;

	$stmt_data = $conn->prepare ("SELECT * FROM ".DB_PREFIX."cbureau u
	WHERE u.b_id = '$bid' LIMIT 1");
	$stmt_data->execute();	
	$row = $stmt_data->fetch(PDO::FETCH_ASSOC);





}else{
	$txt_title = "เพิ่ม";
	$action = "add";

}
?>

		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
					<i class="fas fa-building"></i>&nbsp;<?php echo $txt_title;?>หน่วยงานย่อย 
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<a href="#" onclick="javascript:history.back()" class="btn btn-defalse btn-sm font-weight-bold mr-2"  title="ย้อนกลับ"><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></a>
					</div>
				</div>
			</div>


<form class="form" enctype="multipart/form-data" >
<input type="hidden" class="form-control"  name="act" id="act" value="<?php echo $action;?>"/>
<input type="hidden" class="form-control"  name="b_id" id="b_id" value="<?php echo $bid;?>"/>
<input type="hidden" class="form-control"  name="org_id" id="org_id" value="<?php echo $logged_org_id;?>"/>
	<div class="card-body">
	<div class="row">
	<div class="col-lg-12">
		
		<div class="form-group row">
			<div class="col-lg-4">
				<label>ชื่อหน่วยงานย่อย</label>
				<input type="text" class="form-control"  name="b_title" id="b_title" placeholder="ชื่อหน่วยงานย่อย" value="<?php echo $row['b_title'];?>"/>
				
			</div>
			<!-- <div class="col-lg-6">
				<label>Line Key</label>
				<input type="text" class="form-control"  name="line_key" id="line_key" placeholder="Line Key" value="<?php echo $row['line_key'];?>"/>
				
			</div> -->
					<div class="col-lg-2">
						<label>สถานะใช้งาน</label>
						<select class="form-control "  name="flag" id="flag">
							<option value="1" <?php if($row['flag'] == '1' ){echo "selected";} ?>>เปิดใช้งาน</option>
							<option value="0" <?php if($row['flag'] == '0' ){echo "selected";} ?>>ปิดใช้งาน</option>
						</select>
					</div>
				</div>



			<div class="form-group row">

							<div class="col-lg-6">
								<label>Line Key Step 2</label>
								<input type="text" class="form-control"  name="line_key2" id="line_key2" placeholder="" value="<?php echo $row['line_key2'];?>"/>
							</div>
							<div class="col-lg-6">
								<label>Line Key Step 3</label>
								<input type="text" class="form-control"  name="line_key3" id="line_key3" placeholder="" value="<?php echo $row['line_key3'];?>"/>
							</div>

			</div>

			<div class="form-group row">

							<div class="col-lg-6">
								<label>Line Key Step 4</label>
								<input type="text" class="form-control"  name="line_key4" id="line_key4" placeholder="" value="<?php echo $row['line_key4'];?>"/>
							</div>
							<div class="col-lg-6">
								<label>Line Key Step 5</label>
								<input type="text" class="form-control"  name="line_key5" id="line_key5" placeholder="" value="<?php echo $row['line_key5'];?>"/>
							</div>

			</div>
		
		

		


		</div>
		</div><!--row-->
		</div>



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<button type="button" class="btn btn-primary mr-2" id="btnSave"><i class="fa fa-save" title="บันทึก" ></i> บันทึก</button>
				<button type="button" class="btn btn-secondary" onclick="javascript:history.back()" ><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i> ย้อนกลับ</button>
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
        if ($('#b_title').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุชื่อหน่วยงานย่อย',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else{
		var org_id = $("#org_id").val();
        var org_name = $("#org_name").val();
		var flag = $("#flag").val();
        

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/systems/bureau-add.php",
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
                    window.location.replace("dashboard.php?module=systems&page=bureau-main");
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