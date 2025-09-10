<?php
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_STRING);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);
$compid = base64_decode($id);
$action = base64_decode($act);
if($action == "edit"){
	$txt_title = "แก้ไข";
	$action = $action;

	$stmt_data = $conn->prepare ("SELECT c.*,o.org_name FROM ".DB_PREFIX."company_main c 
	LEFT JOIN ".DB_PREFIX."org_main o ON c.org_id = o.org_id 
	WHERE c.comp_id = '$compid'  LIMIT 1");
	$stmt_data->execute();	
	$row_user = $stmt_data->fetch(PDO::FETCH_ASSOC);


}else{
	$txt_title = "เพิ่ม";
	$action = "add";
}
?>

		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header">
				<h3 class="card-title">
					<i class="fas fa-user"></i>&nbsp;<?php echo $txt_title;?>ผู้ชนะ 
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<a href="dashboard.php?module=<?php echo $module;?>&page=company-list" class="btn btn-defalse btn-sm font-weight-bold mr-2" title="ย้อนกลับ"><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></a>
					</div>
				</div>
			</div>


<form class="form" enctype="multipart/form-data" >
<input type="hidden" class="form-control"  name="act" id="act" value="<?php echo $action;?>"/>
<input type="hidden" class="form-control"  name="compid" id="compid" value="<?php echo $compid;?>"/>
<input type="hidden" class="form-control"  name="org_id" id="org_id" value="<?php echo $logged_org_id;?>"/>
	<div class="card-body">
	<div class="row">
	<div class="col-lg-12">

    <div class="form-group row">
					<div class="col-lg-2">
						<label>ประเภท</label>
						<select class="form-control "  name="comp_type" id="comp_type">
							<option value="1" <?php if($row_user['comp_type'] == '1' ){echo "selected";} ?>>บุคคล</option>
							<option value="2" <?php if($row_user['comp_type'] == '2' ){echo "selected";} ?>>นิติบุคคล</option>
							
						</select>
					</div>
				</div>

		<div class="form-group row">
			<div class="col-lg-9">
				<label>ชื่อ-สกุล / ชื่อบริษัท</label>
				<input type="text" class="form-control"  name="comp_name" id="comp_name" placeholder="ชื่อ-สกุล / ชื่อบริษัท" value="<?php echo $row_user['comp_name'];?>"/>
				
			</div>
			<div class="col-lg-3">
				<label>เลขบัตรประชาชน/เลขผู้เสียภาษี</label>
				<input type="text" class="form-control" name="comp_code" id="comp_code" placeholder="เลขบัตรประชาชน/เลขผู้เสียภาษี" value="<?php echo $row_user['comp_code'];?>"/>
		
			</div>
		</div>


		<div class="form-group row">
            <div class="col-lg-4">
				<label>ผู้ติดต่อ</label>
				<input type="text" class="form-control"  name="comp_username" id="comp_username" placeholder="ผู้ติดต่อ" value="<?php echo $row_user['comp_username'];?>"/>
				
			</div>

			<div class="col-lg-3">
				<label>โทรศัพท์</label>
				<input type="text" class="form-control"  name="comp_telephone" id="comp_telephone" placeholder="โทรศัพท์" value="<?php echo $row_user['comp_telephone'];?>"/>
				<span class="form-text text-muted"></span>
				
			</div>

			

		</div>

		<div class="form-group row">
			<div class="col-lg-12">
				<label>ที่อยู่</label>
				<textarea class="form-control"  rows="3"  name="comp_addr" id="comp_addr"><?php echo $row_user['comp_addr'];?></textarea>
			</div>
			

			
		</div>



		

		

		</div><!--col-->

		
		


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<button type="button" class="btn btn-primary mr-2" id="btnSaveComp"><i class="fa fa-save" title="บันทึก" ></i> บันทึก</button>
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
$('#btnSaveComp').click(function(e){
        e.preventDefault();
        if($('#comp_type').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุประเภทบุคคล',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if($('#comp_name').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุชื่อ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else{

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/supplies/company-add.php",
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
                    window.location.replace("dashboard.php?module=supplies&page=company-list");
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

