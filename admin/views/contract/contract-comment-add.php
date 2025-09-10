<?php
$projectid_enc = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid_enc);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);


$action = base64_decode($act);
if($action == "edit"){
	$txt_title = "แก้ไข";
	$action = $action;
  
  $sql_data = "SELECT p.* FROM ".DB_PREFIX."project p WHERE p.project_id = '$projectid' AND p.flag = '1'  LIMIT 1";
  $stmt_data = $conn->prepare ($sql_data);
  $stmt_data->execute();	
  $row_data = $stmt_data->fetch(PDO::FETCH_ASSOC);

  $contract_startdate = $row_data['contract_startdate'];
  $contract_enddate = $row_data['contract_enddate'];
  $contract_receivedate = $row_data['contract_receivedate'];

  $qrcode_gen = $row_data['qrcode_gen'];
  $qrcode_date = $row_data['qrcode_date'];
  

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
                <i class="far fa-calendar-check"></i>&nbsp;<?php //echo $txt_title;?>บันทึกหมายเหตุ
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
				<textarea class="form-control " name="project_name" id="project_name" rows="6" disabled><?php echo $row_data['project_name'];?></textarea>
				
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
        <span><i class="fas fa-list"></i> หมายเหตุ
        <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddcommentparcel"><i class="far fa-plus-square"></i> เจ้าหน้าที่พัสดุ</a>
        <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddcommenthead"><i class="far fa-plus-square"></i> ผู้คุมงาน</a>
        <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddcommentinspector"><i class="far fa-plus-square"></i> คณะกรรมการตรวจรับ</a>
        </span>
  <hr>  


            <div class="form-group row">
            <div class="col-lg-3">
				<label>วันที่</label>
				<input type="text" class="form-control"  name="contract_approvedate_show" id="contract_approvedate_show" placeholder="วันที่" value="<?php echo date_db_2form($row_data['comment_parcel_date']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

		    </div>

            <div class="form-group row">
            <div class="col-lg-12">
				<label>หมายเหตุของเจ้าหน้าที่พัสดุ</label>
				<textarea class="form-control " name="get_comment_parcel" id="get_comment_parcel" rows="6" disabled><?php echo $row_data['comment_parcel'];?></textarea>

			</div>

            

		    </div>

<hr>
            

<div class="form-group row">
            <div class="col-lg-3">
				<label>วันที่</label>
				<input type="text" class="form-control"  name="contract_approvedate_show" id="contract_approvedate_show" placeholder="วันที่" value="<?php echo date_db_2form($row_data['comment_head_date']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

		    </div>

            <div class="form-group row">
            <div class="col-lg-12">
				<label>หมายเหตุของผู้คุมงาน</label>
				<textarea class="form-control " name="get_comment_head" id="get_comment_head" rows="6" disabled><?php echo $row_data['comment_head'];?></textarea>

			</div>

            

		    </div>

<hr>
             
<div class="form-group row">
            <div class="col-lg-3">
				<label>วันที่</label>
				<input type="text" class="form-control"  name="contract_approvedate_show" id="contract_approvedate_show" placeholder="วันที่" value="<?php echo date_db_2form($row_data['comment_inspector_date']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

		    </div>

            <div class="form-group row">
            <div class="col-lg-12">
				<label>หมายเหตุของคณะกรรมการตรวจรับ</label>
				<textarea class="form-control " name="get_comment_inspector" id="get_comment_inspector" rows="6" disabled><?php echo $row_data['comment_inspector'];?></textarea>

			</div>

            

		    </div>

<hr>


				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
            <!-- <?php
             //if(($contract_startdate != "") AND ($contract_enddate != "") AND ($contract_receivedate != "") ){
            ?>
				<button type="button" class="btn btn-primary mr-2" id="btnAddContractApprove"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button>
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
         <div class="modal fade" id="modalAddcommentparcel" tabindex="-1" role="dialog" aria-labelledby="modalAddcommentparcel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> หมายเหตุเจ้าหน้าที่พัสดุ</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                        <input type="hidden" class="form-control"  name="act" id="act" value="edit"/>
                                        <input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
                       
                                          

                                        <div class="form-group row">
            <div class="col-lg-12">
				<label>หมายเหตุ</label>
				<textarea class="form-control " name="commentparcel" id="commentparcel" rows="6" ><?php echo $row_data['comment_parcel'];?></textarea>
                <span class="form-text text-muted"></span>
			</div>
		    </div>
                                          <div class="form-group row">
                                            <div class="col-lg-2">
                                            <button type="button" class="btn btn-success mr-2" id="btnAddCommentparcel"><i class="far fa-save"></i> บันทึก</button>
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


         <!--begin::Modal-->
         <div class="modal fade" id="modalAddcommenthead" tabindex="-1" role="dialog" aria-labelledby="modalAddcommenthead" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> หมายเหตุผู้คุมงาน</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                        <input type="hidden" class="form-control"  name="act" id="act" value="edit"/>
                                        <input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
                       
                                          

                                        <div class="form-group row">
            <div class="col-lg-12">
				<label>หมายเหตุ</label>
				<textarea class="form-control " name="commenthead" id="commenthead" rows="6" ><?php echo $row_data['comment_head'];?></textarea>
                <span class="form-text text-muted"></span>
			</div>
		    </div>
                                          <div class="form-group row">
                                            <div class="col-lg-2">
                                            <button type="button" class="btn btn-success mr-2" id="btnAddCommenthead"><i class="far fa-save"></i> บันทึก</button>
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


         <!--begin::Modal-->
         <div class="modal fade" id="modalAddcommentinspector" tabindex="-1" role="dialog" aria-labelledby="modalAddcommentinspactor" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> หมายเหตุคณะกรรมการตรวจรับ</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                        <input type="hidden" class="form-control"  name="act" id="act" value="edit"/>
                                        <input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
                       
                                          

                                        <div class="form-group row">
            <div class="col-lg-12">
				<label>หมายเหตุ</label>
				<textarea class="form-control " name="commentinspector" id="commentinspector" rows="6" ><?php echo $row_data['comment_inspector'];?></textarea>
                <span class="form-text text-muted"></span>
			</div>
		    </div>
                                          <div class="form-group row">
                                            <div class="col-lg-2">
                                            <button type="button" class="btn btn-success mr-2" id="btnAddCommentinspector"><i class="far fa-save"></i> บันทึก</button>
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
$('#contract_approvedate').datepicker({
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



$('#btnAddCommentparcel').click(function(e){
        e.preventDefault();
        if ($('#commentparcel').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/contract/contract-parcel-add.php",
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

      $('#btnAddCommenthead').click(function(e){
        e.preventDefault();
        if ($('#commenthead').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/contract/contract-head-add.php",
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

      $('#btnAddCommentinspector').click(function(e){
        e.preventDefault();
        if ($('#commentinspector').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/contract/contract-inspector-add.php",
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



