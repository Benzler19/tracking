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
      <div class="ribbon-target bg-danger" style="top: 10px; right: -2px;">3</div>
				<h3 class="card-title">
                <i class="far fa-calendar-check"></i>&nbsp;<?php //echo $txt_title;?>บันทึกจัดหาพัสดุ
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
                    <a href="dashboard.php?module=purchase&page=purchase-add&projectid=<?php echo $projectid_enc;?>&act=ZWRpdA==" class="btn btn-primary btn-sm font-weight-bold mr-2" title=""><i class="fas fa-angle-double-left"></i>ขั้นตอนก่อนหน้า</a>
						<a href="dashboard.php?module=<?php echo $module;?>" class="btn btn-default btn-sm font-weight-bold mr-2" title="ย้อนกลับ"><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></a>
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
				<textarea class="form-control " name="project_name" id="project_name" rows='6' disabled><?php echo $row_data['project_name'];?></textarea>
				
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

  <span><i class="fas fa-list"></i> รายชื่อกรรมการ <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddBoard"><i class="far fa-plus-square"></i> เพิ่มกรรมการ</a></span>
  <hr>  
            
  <div id="board_detail"></div>  

        

	


		</div><!--col-->

		
		<div class="col-lg-6 border-x-0 border-x-md border-y border-y-md-0">
        <span><i class="fas fa-list"></i> ข้อมูลจัดหาพัสดุ <!--<a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddApprove"><i class="far fa-plus-square"></i> บันทึกจัดซื้อ/จัดจ้าง</a>--></span>
  <hr>  
  <!-- <div id="approve_detail"></div>   -->

  <div class="form-group row">
            <div class="col-lg-4">
				<label>ประเภทการจัดหา</label>
                    <select class="form-control " name="purchase_type" id="purchase_type" >
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."cpurchase_type  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['p_id'];
                                    $title_selected = stripslashes($row['p_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>" <?php if($row_data['purchase_type'] == $id_selected ){echo "selected";} ?>><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>
            <div class="col-lg-4">
				<label>เลขที่ e-GP</label>
				<input type="text" class="form-control"  name="egp_code" id="egp_code" placeholder="เลขที่ e-GP" value="<?php echo $row_data['egp_code'];?>" />
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-4">
				<label>เลขที่สัญญา</label>
				<input type="text" class="form-control"  name="contract_number" id="contract_number" placeholder="เลขที่สัญญา" value="<?php echo $row_data['contract_number'];?>" />
				<span class="form-text text-muted"></span>
				
			</div>

		    </div>


  <span><i class="fas fa-list"></i> ข้อมูลสัญญา <!--<a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddApprove"><i class="far fa-plus-square"></i> บันทึกจัดซื้อ/จัดจ้าง</a>--></span>
  <hr>  
            
  <!-- <div id="approve_detail"></div>   -->

            <div class="form-group row">
            <input type="hidden" class="form-control"  name="supplies_approvedate" id="supplies_approvedate" placeholder="วันที่อนุมัติ" value="<?php echo date_db_2form($row_data['supplies_approvedate']);?>"  data-date-language="th-th" maxlength="10" />

            <div class="col-lg-4">
				<label>วันที่เริ่มสัญญา</label>
				<input type="text" class="form-control"  name="contractstartdate" id="contractstartdate" placeholder="วันที่เริ่มสัญญา" value="<?php echo date_db_2form($row_data['contract_startdate']);?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div>
            <div class="col-lg-4">
				<label>วันที่จบสัญญา</label>
				<input type="text" class="form-control"  name="contractenddate" id="contractenddate" placeholder="วันที่จบสัญญา" value="<?php echo date_db_2form($row_data['contract_enddate']);?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div>
            <div class="col-lg-4">
				<label>ระยะเวลา(วัน)</label>
				<input type="text" class="form-control"  name="contractnumdate" id="contractnumdate" placeholder="ระยะเวลา(วัน)" value="<?php echo $row_data['contract_numdate'];?>" />
				<span class="form-text text-muted"></span>
				
			</div>
		    </div>


            <div class="form-group row">
            
            <div class="col-lg-4">
				<label>ระยะเวลารับประกัน(ปี)</label>
				
				<select class="form-control " name="warranty" id="warranty" >
                                    <option value="">ไม่มีการรับประกัน</option>
                                    <?php for ($x = 1; $x <= 20; $x++) {?>
                                        <option value="<?php echo $x;?>" <?php if($x == $row_data['warranty']){echo "selected";}?> ><?php echo $x;?></option>
                                    <?php } ?>
                                   
                                    
                        </select>
				
			</div>

            <div class="col-lg-4">
				<label>วันที่หมดประกัน</label>
				<input type="text" class="form-control"  name="warranty_expire" id="warranty_expire" placeholder="วันที่หมดประกัน" value="<?php echo date_db_2form($row_data['warranty_expire']);?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div>

  

		    </div>


            <span><i class="fas fa-list"></i> ข้อมูลการตรวจรับพัสดุ</span>
            <hr>  
            <input type="hidden" class="form-control"  name="contractreceivedate" id="contractreceivedate" placeholder="วันกำหนดส่งมอบงานตามสัญญา" value="<?php echo date_db_2form($row_data['contract_receivedate']);?>"  data-date-language="th-th" maxlength="10" />
				<input type="hidden" class="form-control"  name="contractboarddate" id="contractboarddate" placeholder="วันกรรมการตรวจรับ" value="<?php echo date_db_2form($row_data['contract_boarddate']);?>"  data-date-language="th-th" maxlength="10" />

            <!-- <div class="form-group row">
            <div class="col-lg-4">
				<label>วันกำหนดส่งมอบงานตามสัญญา</label>
				<input type="hidden" class="form-control"  name="contractreceivedate" id="contractreceivedate" placeholder="วันกำหนดส่งมอบงานตามสัญญา" value="<?php echo date_db_2form($row_data['contract_receivedate']);?>"  data-date-language="th-th" maxlength="10" />
				<input type="hidden" class="form-control"  name="contractboarddate" id="contractboarddate" placeholder="วันกรรมการตรวจรับ" value="<?php echo date_db_2form($row_data['contract_boarddate']);?>"  data-date-language="th-th" maxlength="10" />
				
			</div> -->

            <!-- <div class="col-lg-4">
				<label>วันกรรมการตรวจรับ</label>
				<input type="text" class="form-control"  name="contractboarddate" id="contractboarddate" placeholder="วันกรรมการตรวจรับ" value="<?php echo date_db_2form($row_data['contract_boarddate']);?>"  data-date-language="th-th" maxlength="10" />
				
				
			</div> -->
		    <!-- </div> -->


            
  

          


            <span><i class="fas fa-users"></i> ผู้ชนะ <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalSelectWin"><i class="fas fa-list"></i> เลือกผู้ชนะ</a> | <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddWin"><i class="far fa-plus-square"></i> เพิ่มผู้ชนะ</a></span>
    <hr> 

    <div id="win_detail"></div>

            <div class="form-group row">
            <div class="col-lg-6">
				<label>ราคาชนะ</label>
				<input type="number" class="form-control"  name="purchase_winprice" id="purchase_winprice" placeholder="ราคาชนะ" value="<?php echo $row_data['purchase_winprice'];?>"  />
				
			</div>
            </div>

    <!-- <div id="service_detail"></div>  -->


            <!-- <div class="form-group row">

                <div class="col-lg-12">
                    <label>ผู้ชนะ</label>
                    <textarea class="form-control " name="purchase_winname" id="purchase_winname" ><?php echo $row_data['purchase_winname'];?></textarea>
                    
                </div>
            </div> -->

            


            <!-- <div class="form-group row">

            <div class="col-lg-12">
                <label>รายละเอียด</label>
                <textarea class="form-control editor" name="purchase_detail" id="purchase_detail" ><?php echo $row_data['purchase_detail'];?></textarea>
                
            </div>
            </div> -->

                <!-- <div class="form-group row">
                <div class="col-lg-4">
                    <label>ประเภทเอกสารแนบ</label>
                        <select class="form-control " name="files_type" id="files_type" >
                                    <option value="">ระบุ</option>
                                    <option value="pricecenter">ราคากลาง</option>
                                    <option value="tor">TOR</option>
                                    <option value="win">ผู้ชนะ</option>
                                    <option value="supplies">หน้าประกาศผู้ชนะ</option>
                                    <option value="contract">สัญญาลงนามแล้ว</option>
                                    
                        </select>
                    
                </div>
                </div>



               <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสาร TOR</label>
						<input type="file" name="files[]" id="filer_example2" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div> -->

                <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารแนบ : ราคากลาง</label>
						<input type="file" name="files_pricecenter[]" id="filer_example2" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div>

                <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารแนบ : TOR</label>
						<input type="file" name="files_tor[]" id="filer_example1" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div>

                <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารแนบ : ประกาศรายชื่อผู้เสนอราคา</label>
						<input type="file" name="files_supplies[]" id="filer_example3" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div>

                <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารแนบ : ประกาศรายชื่อผู้ชนะ</label>
						<input type="file" name="files_win[]" id="filer_example4" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div>

                <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารแนบ : สัญญาลงนามแล้ว</label>
						<input type="file" name="files_contract[]" id="filer_example5" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div>

                <div class="form-group row">
					<div class="col-lg-12">
						<label>เลือกเอกสารแนบ : หนังสือส่งมอบงาน</label>
						<input type="file" name="files_sendto[]" id="filer_example6" class="form-control " multiple="multiple">
						<span class="form-text text-muted">.pdf .doc .docx .xls .xlsx เท่านั้น</span>
					</div>
				</div>


                <span><i class="fas fa-list"></i> เอกสารแนบทั้งหมด </span>
  <hr>  
            
  <div id="tor_detail"></div> 



				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<button type="button" class="btn btn-primary mr-2" id="btnAddSupplies"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button>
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
 <div class="modal fade" id="modalSelectWin" tabindex="-1" role="dialog" aria-labelledby="modalSelectWin" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-plus"></i> ผู้ชนะ</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <!--begin: Datatable-->
	
    <?php


    $sql_eq = "SELECT c.* FROM ".DB_PREFIX."company_main c 
    WHERE  c.flag = '1' AND c.org_id = '$logged_org_id'  
    ORDER BY c.comp_id DESC ";
    $stmt_data = $conn->prepare ($sql_eq);
    $stmt_data->execute();		


?>



<div class="table-responsive">
<table class="table table-separate table-hover table-head-custom table-checkable" id="tbData">
<thead>
<tr>
                    <th class="text-center">ลำดับ</th>
                    <th>ประเภท</th>
                        <th>ชื่อสกุล/ชื่อหน่วยงาน</th>
                        <th>ผู้ติดต่อ</th>
                        <th>โทรศัพท์</th>
                        <th class="text-center">ที่อยู่</th>
                    <th class="text-center">เลือก</th>	
</tr>
</thead>
<tbody>
        
        <?php

        $i  = 0;
        while ($row_c = $stmt_data->fetch(PDO::FETCH_ASSOC))
        {
                $i++;
                $compid = $row_c['comp_id'];
                $compid_enc = base64_encode($compid);
                $comp_name = $row_c['comp_name'];
                $comp_code = $row_c['comp_code'];
                $comp_username = $row_c['comp_username'];
                $comp_telephone = $row_c['comp_telephone'];
                $comp_addr = $row_c['comp_addr'];
                $comp_type = $row_c['comp_type'];
                if($comp_type == '1'){
                    $comp_type_show = "บุคคล";
                }else if($comp_type == '2'){
                    $comp_type_show = "นิติบุคคล";
                }else {

                }

            ?>
            <tr>
                        <td class="text-center"><?php echo $i;?></td>
                        <td class="text-center"><?php echo $comp_type_show;?></td>
                            <td><?php echo $comp_name;?></br><small>เลขบัตร : <?php echo $comp_code;?></small></td>
                            <td><?php echo $comp_username;?></td>
                            <td><?php echo $comp_telephone;?></td>
                            <td ><?php echo $comp_addr;?></td>
                        <td class="text-center">
                        <a href="#" class="btn btn-outline-success btn-sm" onclick="addWin('<?php echo $compid;?>','<?php echo $projectid;?>')">
                        <i class="far fa-check-square"></i> เลือก
</a>
                        </td>
                
            </tr>

        <?php 
        } // end while
        ?>
        </tbody>
        </table>
    </div>
    <!--end: Datatable-->
    
    
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="far fa-times-circle"></i> ปิด</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Modal-->





 <!--begin::Modal-->
 <div class="modal fade" id="modalAddWin" tabindex="-1" role="dialog" aria-labelledby="modalAddWin" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-plus"></i> เพิ่มผู้ชนะ</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">


<form class="form" enctype="multipart/form-data" >
<input type="hidden" class="form-control"  name="act" id="act" value="add"/>
<input type="hidden" class="form-control"  name="org_id" id="org_id" value="<?php echo $logged_org_id;?>"/>
<input type="hidden" class="form-control"  name="projectid" id="projectid" value="<?php echo $projectid;?>"/>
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
				<!-- <button type="button" class="btn btn-warning" onclick="javascript:history.back()" ><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></button> -->
			</div>
			<div class="col-lg-6 text-right">
				<!--<button type="reset" class="btn btn-danger">Delete</button>-->
			</div>
		</div>
	</div>
</form>


                                     
    
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="far fa-times-circle"></i> ปิด</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Modal-->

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
    loaddata_tor_files();
    loaddata_win();
    loaddata_board_data();

    var table = $('#tbData');

// begin first table
table.DataTable({
  "searching": true,
  "pageLength": 10
        
});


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

$('#warranty_expire').datepicker({
        autoclose: true
});

 //Example 2
 $('#filer_example1').filer({
        limit: 10,
        maxSize: 30,
        //extensions: ['jpg', 'jpeg', 'png', 'gif','pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar'],
		extensions: ['pdf', 'doc', 'docx', 'xls','xlsx'],
        changeInput: true,
        showThumbs: true,
        addMore: true
    });


    $('#filer_example2').filer({
        limit: 10,
        maxSize: 30,
        //extensions: ['jpg', 'jpeg', 'png', 'gif','pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar'],
		extensions: ['pdf', 'doc', 'docx', 'xls','xlsx'],
        changeInput: true,
        showThumbs: true,
        addMore: true
    });

    $('#filer_example3').filer({
        limit: 10,
        maxSize: 30,
        //extensions: ['jpg', 'jpeg', 'png', 'gif','pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar'],
		extensions: ['pdf', 'doc', 'docx', 'xls','xlsx'],
        changeInput: true,
        showThumbs: true,
        addMore: true
    });

    $('#filer_example4').filer({
        limit: 10,
        maxSize: 30,
        //extensions: ['jpg', 'jpeg', 'png', 'gif','pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar'],
		extensions: ['pdf', 'doc', 'docx', 'xls','xlsx'],
        changeInput: true,
        showThumbs: true,
        addMore: true
    });

    $('#filer_example5').filer({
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


$("#contractenddate").change(function(e) {
    //$('#btnSavePerson').click(function(e){
    e.preventDefault();
    calNumdate();
});


function calNumdate(){
    
    var dstart = $("#contractstartdate").val();
    var dend = $("#contractenddate").val();

       $.ajax({
           type: "POST",
           url: "views/supplies/contractdate-cal.php",
           dataType: "json",
           //data: data,
           data: {dstart:dstart,dend:dend},
           // processData: false,
           // contentType: false,
           success: function(data) {  
             
                       //console.log('xxxxxx');
                       $("#contractnumdate").val(data.returndate);
                   
           } // success
       });
}


$("#warranty").change(function(e) {
    //$('#btnSavePerson').click(function(e){
    e.preventDefault();
    calWarranty();
});

function calWarranty(){
    
    //var dateStr = $("#contractstartdate").val();  // วันที่วันที่เริ่มสัญญา
    var dateStr = $("#supplies_approvedate").val(); // วันที่อนุมัติ
    
    var days = $("#warranty").val();

       $.ajax({
           type: "POST",
           url: "views/supplies/warranty-cal.php",
           dataType: "json",
           //data: data,
           data: {dateStr:dateStr,days:days},
           // processData: false,
           // contentType: false,
           success: function(data) {  
             
                       //console.log('xxxxxx');
                       $("#warranty_expire").val(data.returndate);
                   
           } // success
       });
}

function loaddata_win() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/supplies/win-data.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#win_detail").empty(); //add preload
                        $("#win_detail").append(data);

                    } // success
                });
}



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

function loaddata_board_data() {
            var projectid = $("#projectid").val();
                $.ajax({
                    type: "POST",
                    url: "views/contract/board-data.php",
                    //dataType: "json",
                    data: {projectid:projectid},
                    success: function(data) {
                        $("#board_detail").empty(); //add preload
                        $("#board_detail").append(data);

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



function addWin(compid, projectid) {
var act = "edit";
$.ajax({
  type: "POST",
  url: "core/supplies/supplies-win-add.php",
  dataType: "json",
  data: {
    act,
    compid,
    projectid
  },
  //cache:false,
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
                    //window.location.reload();
                    $('#modalSelectWin').modal('hide');
                    loaddata_win();
                    
                }); 
                }else if (data.code == "404") {
                Swal.fire({
                icon: 'error',
                title: 'เลือกรายการซ่้ำ',
                showConfirmButton: false,
                timer: 1500
                })
                    .then((value) => {
                    //liff.closeWindow();
                    //window.location.replace("dashboard.php?module=equipment");
                }); 
                }
    loaddata_service_detail();
  }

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
                      loaddata_board_data();
                    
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


$('#btnAddSupplies').click(function(e){
        e.preventDefault();
        if ($('#projectid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#purchase_type').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุประเภทการจัดหา',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/supplies/supplies-add.php",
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
                    //window.location.replace("dashboard.php?module=supplies&page=company-list");
                    $('#modalAddWin').modal('hide');
                    loaddata_win();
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



