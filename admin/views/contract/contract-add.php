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

  $approve_last_id = addApproveNumber($projectid);

}else{
	$txt_title = "เพิ่ม";
	$action = "add";
}
?>



		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header ribbon ribbon-right">
      <div class="ribbon-target bg-danger" style="top: 10px; right: -2px;">4</div>
				<h3 class="card-title">
                <i class="far fa-calendar-check"></i>&nbsp;<?php //echo $txt_title;?>บันทึกสัญญา/ตรวจรับพัสดุ
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
                    <a href="dashboard.php?module=supplies&page=supplies-add&projectid=<?php echo $projectid_enc;?>&act=ZWRpdA==" class="btn btn-primary btn-sm font-weight-bold mr-2" title=""><i class="fas fa-angle-double-left"></i>ขั้นตอนก่อนหน้า</a>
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
				<textarea class="form-control " name="project_name" id="project_name" rows="6"  disabled><?php echo $row_data['project_name'];?></textarea>
				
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
        <span><i class="fas fa-list"></i> ข้อมูลสัญญา <!--<a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddApprove"><i class="far fa-plus-square"></i> บันทึกจัดซื้อ/จัดจ้าง</a>--></span>
  <hr>  
            
  <!-- <div id="approve_detail"></div>   -->

            <div class="form-group row">
            <div class="col-lg-4">
				<label>วันที่เริ่มสัญญา</label>
				<input type="text" class="form-control"  name="contractstartdate" id="contractstartdate" placeholder="วันที่เริ่มสัญญา" value="<?php echo date_db_2form($row_data['contract_startdate']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

            <!-- <div class="col-lg-4">
				<label>วันที่ตรวจรับ</label>
				<input type="text" class="form-control"  name="contractcheckdate" id="contractcheckdate" placeholder="วันที่ตรวจรับ" value="<?php echo date_db_2form($row_data['contract_checkdate']);?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div> -->
           
            

            <div class="col-lg-4">
				<label>วันที่จบสัญญา</label>
				<input type="text" class="form-control"  name="contractenddate" id="contractenddate" placeholder="วันที่จบสัญญา" value="<?php echo date_db_2form($row_data['contract_enddate']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-4">
				<label>ระยะเวลา(วัน)</label>
				<input type="text" class="form-control"  name="contractnumdate" id="contractnumdate" placeholder="ระยะเวลา(วัน)" value="<?php echo $row_data['contract_numdate'];?>"  disabled/>
				<span class="form-text text-muted"></span>
				
			</div>


            

		    </div>
            <div class="form-group row">
            
            <div class="col-lg-4">
				<label>ระยะเวลารับประกัน(ปี)</label>
				
				<select class="form-control " name="warranty" id="warranty" disabled>
                                    <option value="">ระบุ</option>
                                    <?php for ($x = 1; $x <= 20; $x++) {?>
                                        <option value="<?php echo $x;?>" <?php if($x == $row_data['warranty']){echo "selected";}?> ><?php echo $x;?></option>
                                    <?php } ?>
                                   
                                    
                        </select>
				
			</div>

            <div class="col-lg-4">
				<label>วันที่หมดประกัน</label>
				<input type="text" class="form-control"  name="warranty_expire" id="warranty_expire" placeholder="วันที่หมดประกัน" value="<?php echo date_db_2form($row_data['warranty_expire']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

  

		    </div>


            <span><i class="fas fa-list"></i> ข้อมูลการตรวจรับพัสดุ</span>
            <hr>  

            <div class="form-group row">
            <div class="col-lg-4">
				<label>วันกำหนดส่งมอบงานตามสัญญา</label>
				<input type="text" class="form-control"  name="contractreceivedate" id="contractreceivedate" placeholder="วันกำหนดส่งมอบงานตามสัญญา" value="<?php echo date_db_2form($row_data['contract_receivedate']);?>"  data-date-language="th-th" maxlength="10" disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-4">
				<label>วันกรรมการตรวจรับ</label>
				<input type="text" class="form-control"  name="contractboarddate" id="contractboarddate" placeholder="วันกรรมการตรวจรับ" value="<?php echo date_db_2form($row_data['contract_boarddate']);?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-4">
				<label>วันส่งมอบงานจริง</label>
				<input type="text" class="form-control"  name="contractrealdate" id="contractrealdate" placeholder="วันส่งมอบงานจริง" value="<?php echo date_db_2form($row_data['contract_realdate']);?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div>

            
		    </div>

            <div class="form-group row">
            <div class="col-lg-3">
				<label>ราคาชนะ(บาท)</label>
                <input type="number" class="form-control"  name="purchase_winprice" id="purchase_winprice" placeholder="ราคาชนะ" value="<?php echo $row_data['purchase_winprice'];?>" disabled />
				
				
				
			</div>

            <div class="col-lg-3">
				<label>อัตราค่าปรับ(%)</label>
            
				<input type="number" class="form-control"  name="fine_rate" id="fine_rate" placeholder="อัตราค่าปรับ(%)" value="<?php echo $row_data['fine_rate'];?>"  maxlength="5" />
				
				
			</div>
            <div class="col-lg-3">
				<label>จำนวน(วัน)</label>
				<input type="number" class="form-control"  name="fine_day" id="fine_day" placeholder="จำนวน(วัน)" value="<?php echo $row_data['fine_day'];?>"  maxlength="5" />
				
				
			</div>
            <div class="col-lg-3">
				<label>เงินค่าปรับ(บาท)</label>
                <input type="number" class="form-control"  name="fine_pay_show" id="fine_pay_show" placeholder="เงินค่าปรับ(บาท)" value="<?php echo $row_data['fine_pay'];?>" disabled/>
				<input type="hidden" class="form-control"  name="fine_pay" id="fine_pay" placeholder="เงินค่าปรับ(บาท)" value="<?php echo $row_data['fine_pay'];?>"  />
				
				
			</div>
		    </div>


            <div class="form-group row">
            
            <div class="col-lg-3">
				<label>สถานะปรับ</label>
				
				      <select class="form-control " name="fine_status" id="fine_status" >
                                    
                                    <option value="0" <?php if($row_data['fine_status'] == '0'){echo "selected";}?> >สงวนสิทธิ์ค่าปรับ</option> 
                                    <option value="1" <?php if($row_data['fine_status'] == '1'){echo "selected";}?> >ไม่สงวนสิทธิ์ค่าปรับ</option>
                                    
                        </select>
				
			</div>

            <div class="col-lg-9">
				<label>หมายเหตุ</label>
				<input type="text" class="form-control"  name="fine_desc" id="fine_desc" placeholder="หมายเหตุ" value="<?php echo $row_data['fine_desc'];?>" />
				<span class="form-text text-muted"></span>
				
			</div>

  

		    </div>




            <!-- <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารตรวจรับงาน</label>
						<input type="file" name="files[]" id="filer_example2" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div> -->

                <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารแนบ : เอกสารตรวจรับงาน</label>
						<input type="file" name="files_receive[]" id="filer_example6" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div>



                <span><i class="fas fa-list"></i> เอกสารตรวจรับงานทั้งหมด </span>
  <hr>  
            
  <div id="receive_detail"></div> 

  <span><i class="fas fa-list"></i> รายชื่อกรรมการ</span>
  <!-- <span><i class="fas fa-list"></i> รายชื่อกรรมการ <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddBoard"><i class="far fa-plus-square"></i> เพิ่มกรรมการ</a></span> -->
  <hr>  
            
  <div id="board_detail_show"></div>  





				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<button type="button" class="btn btn-primary mr-2" id="btnAddContract"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button>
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
         <div class="modal fade" id="modalAddBoard" tabindex="-1" role="dialog" aria-labelledby="modalAddBoard" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> บันทึกกรรมการ</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                    <input type="hidden" class="form-control"  name="act" id="act" value="<?php echo $action;?>"/>
                                        <input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
                                        
                                        <?php for ($x = 0; $x <= 3; $x++) {?>  
                                        <div class="copy">
                                        <div class="form-group row ">

                                            <div class="col-lg-6">
                                                <label>ชื่อ-สกุล</label>
                                                <input type="text" class="form-control"  name="boardname[]" id="boardname[]" placeholder="ชื่อ-สกุล" value="" />
                                                <span class="form-text text-muted"></span>
                                                
                                            </div>

                                            <div class="col-lg-3">
                                                <label>เลขบัตร</label>
                                                <input type="text" class="form-control"  name="boardcid[]" id="boardcid[]" placeholder="เลขบัตร" value="" maxlength="13" />
                                                <span class="form-text text-muted"></span>
                                                
                                            </div>
           

                         
                                        <div class="col-lg-3">
                                            <label>ประเภท</label>
                                                <select class="form-control " name="boardtype[]" id="boardtype[]" >
                                                            <option value="">ระบุ</option>
                                                            <?php
                                                            $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cboard_type  ");
                                                            $stmt_user_role->execute();		
                                                            while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                                                {
                                                                $id_selected = $row['b_id'];
                                                                $title_selected = stripslashes($row['b_title']);
                                                                ?>
                                                                <option value="<?php echo $id_selected;?>" ><?php echo $title_selected;?></option>
                                                                <?php
                                                                }
                                                            ?>
                                                </select>
                                            
                                        </div>

                                        </div>
                                        </div>
                                        <?php } ?>

                                        <div class="after-add-more"></div>


                
                                          <div class="form-group row">
                                            <div class="col-lg-4">
                                            <button type="button" class="btn btn-success btn-sm mr-2" id="btnAddBoard"><i class="far fa-save"></i> บันทึก</button>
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
    loaddata_audit_status();
    //loaddata_purchase_files();
    //loaddata_tor_files();
    loaddata_receive_files();
    loaddata_board_data_show();
}); 

$('#fine_rate, #fine_day').on('input',function() {
    fineRatePay();
   
}); 


//$('#contractrealdate').on('onchange',function() {
$('#contractrealdate').change(function(e){
    showDays();
}); 



function showDays(){

    var start = $('#contractreceivedate').val();
    var newstartdate = start.split("/").reverse().join("-");
    var yearstart = newstartdate.substring(0, 4)-543;
    var startDay = yearstart + "-" + newstartdate.substring(5,7)+"-"+ newstartdate.substring(8,10);

    var end = $('#contractrealdate').val();
    var newenddate = end.split("/").reverse().join("-");
    var yearend = newenddate.substring(0, 4)-543;
    var endDay = yearend + "-" + newenddate.substring(5,7)+"-"+ newenddate.substring(8,10);



    var startDay = new Date(startDay);
    var endDay = new Date(endDay);
    var millisecondsPerDay = 1000 * 60 * 60 * 24;

    var millisBetween = endDay - startDay;
    var days = millisBetween / millisecondsPerDay;

    // // Round down.
    dd = ( Math.floor(days));
    
    console.log(dd);

    $('#fine_day').val(dd);
    fineRatePay();

}


function fineRatePay(){

    var winprice = parseFloat($('#purchase_winprice').val());
    var finerate = parseFloat($('#fine_rate').val());
    var fineday = parseFloat($('#fine_day').val());
    // $('#fine_pay').val(( ((winprice * finerate)/100) * fineday ? ((winprice * finerate)/100) * fineday : 0  ).toFixed(2));
    // $('#fine_pay_show').val(( ((winprice * finerate)/100) * fineday ? ((winprice * finerate)/100) * fineday : 0  ).toFixed(2));

     $('#fine_pay').val(( ((winprice * finerate)/100) * fineday ? ((winprice * finerate)/100) * fineday : 0  ).toFixed(2));
    // $('#fine_pay_show').val(( ((winprice * finerate)/100) * fineday ? ((winprice * finerate)/100) * fineday : 0  ).toFixed(2));
    //$('#fine_pay_show').val(( (winprice * finerate) * fineday ? (winprice * finerate) * fineday : 0  ).toFixed(2));
    // ((ราคาชนะ * อัตราค่าปรับ) / 100 ) x จำนวนวันที่ปรับ
    var rate_cal = ( ((winprice * finerate)/100) ? ((winprice * finerate)/100) : 0  ).toFixed(2);
    
    if(rate_cal <= 0){
        // ถ้าน้อยกว่า 100 บาท / วัน ให้ตั้งค่าเป็น 100 บาท / วัน
        rate_cal = 0;
    }else if(rate_cal > 0 && rate_cal < 100){
        // ถ้าน้อยกว่า 100 บาท / วัน ให้ตั้งค่าเป็น 100 บาท / วัน
        rate_cal = 100.00;
    }else{
        rate_cal = rate_cal;
    }


    $('#fine_pay_show').val((rate_cal * fineday).toFixed(2));
    $('#fine_pay').val((rate_cal * fineday).toFixed(2));

}




$(".add-more").click(function(){ 
		  //alert(99);
          var html = $(".copy").html();
          $(".after-add-more").after(html);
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

$('#contractstartdate').datepicker({
        autoclose: true
});
$('#contractenddate').datepicker({
        autoclose: true
});
$('#contractcheckdate').datepicker({
        autoclose: true
});

$('#contractreceivedate').datepicker({
        autoclose: true
});
$('#contractboarddate').datepicker({
        autoclose: true
});

$('#contractrealdate').datepicker({
        autoclose: true
});

 //Example 2
 $('#filer_example2').filer({
        limit: 10,
        maxSize: 30,
        //extensions: ['jpg', 'jpeg', 'png', 'gif','pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar'],
		extensions: ['pdf', 'doc', 'docx', 'xls','xlsx'],
        changeInput: true,
        showThumbs: true,
        addMore: true
    });

    $('#filer_example6').filer({
        limit: 10,
        maxSize: 30,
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

function loaddata_board_data_show() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/contract/board-data-show.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#board_detail_show").empty(); //add preload
                        $("#board_detail_show").append(data);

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


function loaddata_tor_files() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/supplies/supplies-files-data.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#tor_detail").empty(); //add preload
                        $("#tor_detail").append(data);

                    } // success
                });
}


function loaddata_receive_files() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/contract/contract-files-data.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#receive_detail").empty(); //add preload
                        $("#receive_detail").append(data);

                    } // success
                });
}



$('#btnAddBoard').click(function(e){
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
            url: "core/contract/board-add.php",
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
                      $('#modalAddBoard').modal('hide');
                      loaddata_board_data_show();
                    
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


$('#btnAddContract').click(function(e){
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
            url: "core/contract/contract-add.php",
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
                    //window.location.replace("dashboard.php?module=project");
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

      function delFiles(id) {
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
                            $.post("core/contract/contract-del.php", {id: id}, function(result){
                                //  $("test").html(result);
                                // console.log(result.code);
                                location.reload();
                            });
                        }
                    })
            }



      function delBoard(id) {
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
                            $.post("core/contract/board-del.php", {id: id}, function(result){
                                //  $("test").html(result);
                                // console.log(result.code);
                                location.reload();
                            });
                        }
                    })
            }



$('.editor').trumbowyg({
    removeformatPasted: true,
    lang: 'th',
    autogrow: true,
    btnsDef: {
        // Create a new dropdown
        image: {
            dropdown: ['insertImage', 'noembed'],
            ico: 'insertImage'
        }
    },


    btns: [
        ['viewHTML'],
        ['undo', 'redo'],
        ['formatting'],
        'btnGrp-semantic',
        ['link'],
        ['table'],
        ['image'],
        'btnGrp-justify',
        'btnGrp-lists',
        ['horizontalRule'],
        ['removeformat'],
        ['fullscreen'],
        ['noembed'],
        ['foreColor', 'backColor'],
        ['justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'],
    ],

    plugins: {
        upload: {
            serverPath: '<?php echo ADMIN_URL; ?>/assets/plugins/trumbowyg/texteditor-upload.php',
            fileFieldName: 'image'
        }
    },
    table: {
        // Some table plugin options, see details below
    }

});


var defaultOptions = {
    rows: 8,
    columns: 8,
    styler: 'table'
};

$.extend(true, $.trumbowyg, {
    langs: {
        en: {
            table: 'Insert table',
            tableAddRow: 'Add row',
            tableAddColumn: 'Add column',
            tableDeleteRow: 'Delete row',
            tableDeleteColumn: 'Delete column',
            tableDestroy: 'Delete table',
            error: 'Error'
        }

    },

    plugins: {
        table: {
            init: function(t) {
                t.o.plugins.table = $.extend(true, {}, defaultOptions, t.o.plugins.table || {});

                var buildButtonDef = {
                    fn: function() {
                        t.saveRange();

                        var btnName = 'table';

                        var dropdownPrefix = t.o.prefix + 'dropdown',
                            dropdownOptions = { // the dropdown
                                class: dropdownPrefix + '-' + btnName + ' ' + dropdownPrefix + ' ' +
                                    t.o.prefix + 'fixed-top'
                            };
                        dropdownOptions['data-' + dropdownPrefix] = btnName;
                        var $dropdown = $('<div/>', dropdownOptions);

                        if (t.$box.find("." + dropdownPrefix + "-" + btnName).length === 0) {
                            t.$box.append($dropdown.hide());
                        } else {
                            $dropdown = t.$box.find("." + dropdownPrefix + "-" + btnName);
                        }

                        // clear dropdown
                        $dropdown.html('');

                        // when active table show AddRow / AddColumn
                        if (t.$box.find("." + t.o.prefix + "table-button").hasClass(t.o.prefix +
                                'active-button')) {
                            $dropdown.append(t.buildSubBtn('tableAddRow'));
                            $dropdown.append(t.buildSubBtn('tableAddColumn'));
                            $dropdown.append(t.buildSubBtn('tableDeleteRow'));
                            $dropdown.append(t.buildSubBtn('tableDeleteColumn'));
                            $dropdown.append(t.buildSubBtn('tableDestroy'));
                        } else {
                            var tableSelect = $('<table></table>');
                            for (var i = 0; i < t.o.plugins.table.rows; i += 1) {
                                var row = $('<tr></tr>').appendTo(tableSelect);
                                for (var j = 0; j < t.o.plugins.table.columns; j += 1) {
                                    $('<td></td>').appendTo(row);
                                }
                            }
                            tableSelect.find('td').on('mouseover', tableAnimate);
                            tableSelect.find('td').on('mousedown', tableBuild);

                            $dropdown.append(tableSelect);
                            $dropdown.append($('<center>1x1</center>'));
                        }

                        t.dropdown(btnName);
                    }
                };

                var tableAnimate = function(column_event) {
                    var column = $(column_event.target),
                        table = column.parents('table'),
                        colIndex = this.cellIndex,
                        rowIndex = this.parentNode.rowIndex;

                    // reset all columns
                    table.find('td').removeClass('active');

                    for (var i = 0; i <= rowIndex; i += 1) {
                        for (var j = 0; j <= colIndex; j += 1) {
                            table.find("tr:nth-of-type(" + (i + 1) + ")").find("td:nth-of-type(" + (j +
                                1) + ")").addClass('active');
                        }
                    }

                    // set label
                    table.next('center').html((colIndex + 1) + "x" + (rowIndex + 1));
                };

                var tableBuild = function(column_event) {
                    t.saveRange();

                    var tabler = $('<table></table>');
                    if (t.o.plugins.table.styler) {
                        tabler.attr('class', t.o.plugins.table.styler);
                    }

                    var column = $(column_event.target),
                        colIndex = this.cellIndex,
                        rowIndex = this.parentNode.rowIndex;

                    for (var i = 0; i <= rowIndex; i += 1) {
                        var row = $('<tr></tr>').appendTo(tabler);
                        for (var j = 0; j <= colIndex; j += 1) {
                            $('<td></td>').appendTo(row);
                        }
                    }

                    t.range.deleteContents();
                    t.range.insertNode(tabler[0]);
                    t.$c.trigger('tbwchange');
                };

                var addRow = {
                    title: t.lang['tableAddRow'],
                    text: t.lang['tableAddRow'],
                    ico: 'row-below',

                    fn: function() {
                        t.saveRange();

                        var node = t.doc.getSelection().focusNode;
                        var table = $(node).closest('table');

                        if (table.length > 0) {
                            var row = $('<tr></tr>');
                            // add columns according to current columns count
                            for (var i = 0; i < table.find('tr')[0].childElementCount; i += 1) {
                                $('<td></td>').appendTo(row);
                            }
                            // add row to table
                            row.appendTo(table);
                        }

                        return true;
                    }
                };

                var addColumn = {
                    title: t.lang['tableAddColumn'],
                    text: t.lang['tableAddColumn'],
                    ico: 'col-right',

                    fn: function() {
                        t.saveRange();

                        var node = t.doc.getSelection().focusNode;
                        var table = $(node).closest('table');

                        if (table.length > 0) {
                            $(table).find('tr').each(function() {
                                $(this).find('td:last').after('<td></td>');
                            });
                        }

                        return true;
                    }
                };

                var destroy = {
                    title: t.lang['tableDestroy'],
                    text: t.lang['tableDestroy'],
                    ico: 'table-delete',

                    fn: function() {
                        t.saveRange();

                        var node = t.doc.getSelection().focusNode,
                            table = $(node).closest('table');

                        table.remove();

                        return true;
                    }
                };

                var deleteRow = {
                    title: t.lang['tableDeleteRow'],
                    text: t.lang['tableDeleteRow'],
                    ico: 'row-delete',

                    fn: function() {
                        t.saveRange();

                        var node = t.doc.getSelection().focusNode,
                            row = $(node).closest('tr');

                        row.remove();

                        return true;
                    }
                };

                var deleteColumn = {
                    title: t.lang['tableDeleteColumn'],
                    text: t.lang['tableDeleteColumn'],
                    ico: 'col-delete',

                    fn: function() {
                        t.saveRange();

                        var node = t.doc.getSelection().focusNode,
                            table = $(node).closest('table'),
                            td = $(node).closest('td'),
                            cellIndex = td.index();

                        $(table).find('tr').each(function() {
                            $(this).find('td:eq(' + cellIndex + ')').remove();
                        });

                        return true;
                    }
                };

                t.addBtnDef('table', buildButtonDef);
                t.addBtnDef('tableAddRow', addRow);
                t.addBtnDef('tableAddColumn', addColumn);
                t.addBtnDef('tableDeleteRow', deleteRow);
                t.addBtnDef('tableDeleteColumn', deleteColumn);
                t.addBtnDef('tableDestroy', destroy);
            }
        }
    }
});


</script>



