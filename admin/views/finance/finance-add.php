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

  $status_last_id = addStatusNumber($projectid);

}else{
	$txt_title = "เพิ่ม";
	$action = "add";
}
?>



		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header ribbon ribbon-right">
      <div class="ribbon-target bg-danger" style="top: 10px; right: -2px;">5</div>
				<h3 class="card-title">
                <i class="far fa-calendar-check"></i>&nbsp;<?php //echo $txt_title;?>บันทึกการจ่ายเงิน
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
                    <a href="dashboard.php?module=contract&page=contract-add&projectid=<?php echo $projectid_enc;?>&act=ZWRpdA==" class="btn btn-primary btn-sm font-weight-bold mr-2" title=""><i class="fas fa-angle-double-left"></i>ขั้นตอนก่อนหน้า</a>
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
				<input type="text" class="form-control"  name="budget_approve" id="budget_approve" placeholder="งบประมาณอนุมัติ" value="<?php echo number_format($row_data['budget_approve'],2,".",",");?>"  disabled/>
				
			</div>


		</div>

        <div class="form-group row">

    
        <div class="col-lg-3">
				<label>ราคาชนะ(บาท)</label>
                <input type="text" class="form-control"  name="purchase_winprice" id="purchase_winprice" placeholder="ราคาชนะ" value="<?php echo number_format($row_data['purchase_winprice'],2,".",",");?>" disabled />
				
				
				
			</div>

            <div class="col-lg-3">
				<label>อัตราค่าปรับ(%)</label>
            
				<input type="number" class="form-control"  name="fine_rate" id="fine_rate" placeholder="อัตราค่าปรับ(%)" value="<?php echo $row_data['fine_rate'];?>"  maxlength="5" disabled/>
				
				
			</div>
            <div class="col-lg-3">
				<label>จำนวน(วัน)</label>
				<input type="number" class="form-control"  name="fine_day" id="fine_day" placeholder="จำนวน(วัน)" value="<?php echo $row_data['fine_day'];?>"  maxlength="5"  disabled/>
				
				
			</div>
            <div class="col-lg-3">
				<label>เงินค่าปรับ(บาท)</label>
                <input type="text" class="form-control"  name="fine_pay_show" id="fine_pay_show" placeholder="เงินค่าปรับ(บาท)" value="<?php echo number_format($row_data['fine_pay'],2,".",",");?>" disabled/>
				
				
				
			</div>


		</div>

        <div class="form-group row">
            
            <div class="col-lg-3">
				<label>สถานะปรับ</label>
				
				      <select class="form-control " name="fine_status" id="fine_status" disabled >
                                   
                                    <option value="0" <?php if($row_data['fine_status'] == '0'){echo "selected";}?> >สงวนสิทธิ์ค่าปรับ</option> 
                                    <option value="1" <?php if($row_data['fine_status'] == '1'){echo "selected";}?> >ไม่สงวนสิทธิ์ค่าปรับ</option>
                                   
                        </select>
				
			</div>
        <?php
        if($row_data['fine_status'] == '1'){
            $pay_total = $row_data['purchase_winprice'] - $row_data['fine_pay'];
            $pay_total = number_format($pay_total,2,".",",");
        }else{
            $pay_total = $row_data['purchase_winprice'];
            $pay_total = number_format($pay_total,2,".",",");
        }
        ?>
            <div class="col-lg-9">
				<label>รวมจ่ายเงินทั้งสิ้น(บาท)</label>
				<input type="text" class="form-control text-danger"  name="fine_desc" id="fine_desc" placeholder="รวมจ่ายเงิน" value="<?php echo $pay_total;?>"  disabled/>
				<span class="form-text text-muted"></span>
				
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

        

	


		</div><!--col-->

		
		<div class="col-lg-6 border-x-0 border-x-md border-y border-y-md-0">
        <span><i class="fas fa-list"></i> สถานะจ่ายเงิน <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddPayment"><i class="far fa-plus-square"></i> บันทึกจ่ายเงิน</a></span>
        <hr>  
            
        <div id="payment_detail"></div>  


        <span><i class="fas fa-list"></i> รหัสครุภัณฑ์ <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddEquipment"><i class="far fa-plus-square"></i> บันทึกรหัสครุภัณฑ์</a></span>
        <hr>  
            
        <div id="eq_detail"></div>  

				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<!-- <button type="button" class="btn btn-primary mr-2" id="btnSave"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button> -->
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
         <div class="modal fade" id="modalAddPayment" tabindex="-1" role="dialog" aria-labelledby="modalAddPayment" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> บันทึกจ่ายเงิน</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                        <input type="hidden" class="form-control"  name="act" id="act" value="add"/>
                                        <input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
                       
                                          

                                        <div class="form-group row">

            <div class="col-lg-2">
				<label>วันที่จ่ายเงิน</label>
				<input type="text" class="form-control"  name="paymentdate" id="paymentdate" placeholder="วันที่จ่ายเงิน" value=""  data-date-language="th-th" maxlength="10"/>
				<span class="form-text text-muted"></span>
				
			</div>
            <div class="col-lg-3">
				<label>ประเภทการจ่ายเงิน</label>
                    <select class="form-control " name="payment_method" id="payment_method" >
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cpayment_type  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['m_id'];
                                    $title_selected = stripslashes($row['m_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" ><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

            <div class="col-lg-3">
				<label>จำนวนเงิน</label>
				<input type="number" class="form-control"  name="payment_amount" id="payment_amount" placeholder="จำนวนเงิน" value="" />
				<span class="form-text text-muted"></span>
				
			</div>

            </div>

            <div class="form-group row">

<div class="col-lg-12">
    <label>บันทึกเพิ่มเติม</label>
    <textarea class="form-control " name="payment_remark" id="payment_remark" ></textarea>
    
</div>

</div>

                


                                          <div class="form-group row">
                                            <div class="col-lg-2">
                                            <button type="button" class="btn btn-success mr-2" id="btnAddPayment"><i class="far fa-save"></i> บันทึก</button>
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
         <div class="modal fade" id="modalAddEquipment" tabindex="-1" role="dialog" aria-labelledby="modalAddEquipment" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> บันทึกรหัสครุภัณฑ์ 
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                        <input type="hidden" class="form-control"  name="act" id="act" value="add"/>
                                        <input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
                       
                                        
                                        <?php for ($x = 0; $x <= 5; $x++) {?>
                                            <div class="copy">
                                       
                                            <div class="form-group row">
                                        <div class="col-lg-12 copy">
                                           
                                            <input type="text" class="form-control"  name="eqcode[]" id="eqcode[]" placeholder="รหัสครุภัณฑ์" value="" />
                                        </div>

                                        </div>
                                        </div>
                                        <?php } ?>
                                        
                                       

                                        <div class="after-add-more"></div>

                                        


                <div class="form-group row">
                                            <div class="col-lg-4">
                                            <button type="button" class="btn btn-success btn-sm mr-2" id="btnAddEquipment"><i class="far fa-save"></i> บันทึก</button>
                                            
                                            <button class="btn btn-info btn-sm add-more" type="button"><i class="fas fa-plus"></i> เพิ่มแถว</button>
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
    loaddata_payment_status();		
    loaddata_eqcode();	

}); 

$(".add-more").click(function(){ 
		  //alert(99);
          var html = $(".copy").html();
          $(".after-add-more").after(html);
      });


$('#projectdate').datepicker({
        autoclose: true
});
$('#statusdate').datepicker({
        autoclose: true
});

$('#paymentdate').datepicker({
        autoclose: true
});


function loaddata_payment_status() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/finance/finance-add-data.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#payment_detail").empty(); //add preload
                        $("#payment_detail").append(data);

                    } // success
                });
}

function loaddata_eqcode() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/finance/eq-add-data.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#eq_detail").empty(); //add preload
                        $("#eq_detail").append(data);

                    } // success
                });
}



</script>

		                             
<script>



$('#btnAddPayment').click(function(e){
        e.preventDefault();
        if ($('#projectid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#paymentdate').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุวันที่จ่ายเงิน',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#payment_method').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุประเภทการจ่ายเงิน',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#payment_amount').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุจำนวนเงิน',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/finance/finance-add.php",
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
                      $('#modalAddPayment').modal('hide');
                      loaddata_payment_status();
                    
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




$('#btnAddEquipment').click(function(e){
        e.preventDefault();
        if ($('#projectid').val().length == ""){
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
            url: "core/finance/eq-code-add.php",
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
                      //$('#modalAddEquipment').modal('hide');
                      //loaddata_payment_status();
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


      function confirm_payment_delete(id) {
                    Swal.fire({
                        title: 'แน่ใจนะ?',
                        text: "ต้องการยกเลิกรายการ",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        cancelButtonText: 'ยกเลิก',
                        confirmButtonText: 'ใช่, ต้องการยกเลิกรายการ !'
                    }).then((result) => {
                        if (result.value) { //Yes
                            $.post("core/finance/payment-del.php", {id: id}, function(result){
                                //  $("test").html(result);
                                // console.log(result.code);
                                location.reload();
                            });
                        }
                    })
            }


            function confirm_eqcode_delete(id) {
                    Swal.fire({
                        title: 'แน่ใจนะ?',
                        text: "ต้องการยกเลิกรายการ",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        cancelButtonText: 'ยกเลิก',
                        confirmButtonText: 'ใช่, ต้องการยกเลิกรายการ !'
                    }).then((result) => {
                        if (result.value) { //Yes
                            $.post("core/finance/eq-code-del.php", {id: id}, function(result){
                                //  $("test").html(result);
                                // console.log(result.code);
                                location.reload();
                            });
                        }
                    })
            }


</script>



