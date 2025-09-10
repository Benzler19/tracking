<?php
require_once __DIR__ . '../../../../vendor/autoload.php';
require_once ABSPATH."/BarcodeQR.php";

use BaconQrCode\Renderer\Image\Png;
use BaconQrCode\Writer;

$projectid = filter_input(INPUT_GET, 'projectid', FILTER_SANITIZE_STRING);
$projectid = base64_decode($projectid);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);


$action = base64_decode($act);
if ($action == "edit") {
    $txt_title = "แก้ไข";
    $action = $action;

    $sql_data = "SELECT p.* FROM " . DB_PREFIX . "project p WHERE p.project_id = '$projectid' AND p.flag = '1'  LIMIT 1";
    $stmt_data = $conn->prepare($sql_data);
    $stmt_data->execute();
    $row_data = $stmt_data->fetch(PDO::FETCH_ASSOC);
} else {
    $txt_title = "เพิ่ม";
    $action = "add";
    $data = 'Hello, World!';

    // QR code size (optional)
    $size = 300;

    // Output directory (optional)
    $outputDir = 'uploads/qrcode/';

    // QR code filename (optional)
    $filename = '7345';

    // Create QR code writer
    $renderer = new Png();
    $renderer->setWidth($size);
    $renderer->setHeight($size);

    $writer = new Writer($renderer);
    // Generate QR code
    $qrCode = $writer->writeString('https://project.koratpao.go.th/?p=project-cer&projectid=NzM0NQ==');

    // Save QR code image to file
    file_put_contents($outputDir . $filename . '.png', $qrCode);
}
?>



<!--begin::Card-->
<div class="card card-custom gutter-b example example-compact">
    <div class="card-header ribbon ribbon-right">
        <div class="ribbon-target bg-primary" style="top: 10px; right: -2px;">1</div>
        <h3 class="card-title">
            <i class="fas fa-plus"></i>&nbsp;<?php echo $txt_title; ?>โครงการ
        </h3>
        <div class="card-toolbar">
            <div class="example-tools justify-content-center">
                <a href="dashboard.php?module=<?php echo $module; ?>" class="btn btn-defalse btn-sm font-weight-bold mr-2" title="ย้อนกลับ"><i class="fa fa-chevron-left" title="ย้อนกลับ"></i></a>
            </div>
        </div>
    </div>


    <form class="form" enctype="multipart/form-data">
        <input type="hidden" class="form-control" name="act" id="act" value="<?php echo $action; ?>" />
        <input type="hidden" class="form-control" name="projectid" id="projectid" value="<?php echo $projectid; ?>" />
        <input type="hidden" class="form-control" name="org_id" id="org_id" value="<?php echo $logged_org_id; ?>" />
        <div class="card-body">


            <div class="row">
                <div class="col-lg-9">


                    <span><i class="fas fa-list"></i> ข้อมูลโครงการ</span>
                    <hr>
                    <div class="form-group row">

                        <div class="col-lg-3">
                            <label>รหัสโครงการ</label>
                            <input type="text" class="form-control" name="project_code" id="project_code" placeholder="รหัสโครงการ" value="<?php echo $row_data['project_code']; ?>" disabled />
                            <span class="form-text text-muted"></span>

                        </div>

                        <div class="col-lg-2">
                            <label>วันที่โครงการ</label>
                            <input type="text" class="form-control" name="projectdate" id="projectdate" placeholder="วันที่โครงการ" value="<?php echo date_db_2form($row_data['project_date']); ?>" data-date-language="th-th" maxlength="10" />
                            <span class="form-text text-muted"></span>

                        </div>

                        <div class="col-lg-3">
                            <label>ปีงบ</label>
                            <select class="form-control " name="byear" id="byear">

                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "project_byear  ORDER BY byear DESC ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['byear'];
                                    $title_selected = $row['byear'] + 543;
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['project_byear'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
                                <?php
                                }
                                ?>
                            </select>

                        </div>

                        <div class="col-lg-2">
                            <label>วันที่เริ่ม</label>
                            <input type="text" class="form-control" name="projectstartdate" id="projectstartdate" placeholder="วันที่เริ่ม" value="<?php echo date_db_2form($row_data['project_startdate']); ?>" data-date-language="th-th" maxlength="10" />
                            <span class="form-text text-muted"></span>

                        </div>

                        <div class="col-lg-2">
                            <label>วันที่สิ้นสุด</label>
                            <input type="text" class="form-control" name="projectenddate" id="projectenddate" placeholder="วันที่สิ้นสุด" value="<?php echo date_db_2form($row_data['project_enddate']); ?>" data-date-language="th-th" maxlength="10" />
                            <span class="form-text text-muted"></span>

                        </div>



                    </div>

                    <div class="form-group row">

                        <div class="col-lg-12">
                            <!-- <label>โครงการในข้อบัญญัติ</label> -->
                            <label>โครงการในแผน</label>
                            <select class="form-control " name="project_refid" id="project_refid">
                                <option value="" <?php if ($row_data['project_refid'] == "0") {
                                                        echo "selected";
                                                    } ?>>ไม่มีโครงการในแผน</option>

                                <?php
                                //$budgetyear = $budgetyear+1;
                                //$stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."project  WHERE flag = '1' AND project_byear = '$budgetyear' ");
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "project_plan_main  WHERE flag = '1' ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['project_id'];
                                    $title_selected = $row['project_name'];
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['project_refid'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
                                <?php
                                }
                                ?>
                            </select>


                        </div>

                    </div>

                    <div class="form-group row">

                        <div class="col-lg-12">
                            <label>ชื่อโครงการ</label>
                            <textarea class="form-control " name="project_name" id="project_name" rows="6"><?php echo $row_data['project_name']; ?></textarea>

                        </div>

                    </div>

                    <div class="form-group row">

                        <div class="col-lg-4">
                            <label>หน่วยงานรับผิดชอบ</label>
                            <select class="form-control " name="bureau" id="bureau">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "cbureau WHERE flag = '1'  AND org_id = '$logged_org_id' ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['b_id'];
                                    $title_selected = stripslashes($row['b_title']);
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['bureau_id'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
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
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "cwork_type WHERE flag = '1'  ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['w_id'];
                                    $title_selected = stripslashes($row['w_title']);
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['worktype_id'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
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
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "cexpenses_group WHERE flag = '1'  ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['exp_id'];
                                    $title_selected = stripslashes($row['exp_title']);
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['expenses_group'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
                                <?php
                                }
                                ?>
                            </select>

                        </div>






                    </div>


                    <div class="form-group row">

                        <div class="col-lg-4">
                            <label>ประเภทค่าใช้จ่าย</label>
                            <select class="form-control " name="expenses_type" id="expenses_type">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "cexpenses_type WHERE flag = '1'  ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['e_id'];
                                    $title_selected = stripslashes($row['e_title']);
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['expenses_type'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
                                <?php
                                }
                                ?>
                            </select>

                        </div>

                        <div class="col-lg-4">
                            <label>งบประมาณ</label>
                            <select class="form-control " name="budget_type" id="budget_type">
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "cbudget_type WHERE flag = '1'  ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['bg_id'];
                                    $title_selected = stripslashes($row['bg_title']);
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['budget_type'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
                                <?php
                                }
                                ?>
                            </select>

                        </div>




                        <div class="col-lg-3">
                            <label>งบประมาณอนุมัติ</label>
                            <input type="number" class="form-control" name="budget_approve" id="budget_approve" placeholder="งบประมาณอนุมัติ" value="<?php echo $row_data['budget_approve']; ?>" />

                        </div>


                    </div>


                    <div class="form-group row">

                        <div class="col-lg-12">
                            <label>ถนน</label>
                            <input type="text" class="form-control" name="road" id="road" placeholder="ถนน" value="<?php echo $row_data['road']; ?>" />

                        </div>
                    </div>

                    <div class="form-group row">

                        <div class="col-lg-12">
                            <label>สถานที่</label>
                            <textarea class="form-control " name="project_place" id="project_place"><?php echo $row_data['project_place']; ?></textarea>

                        </div>
                    </div>


                    <span><i class="fas fa-list"></i> ข้อมูลจัดซื้อจัดจ้าง</span>
                    <hr>


                    <div class="form-group row">
                        <div class="col-lg-3">
                            <label>อนุมัติจัดซื้อจัดจ้าง</label>
                            <!-- <select class="form-control " name="project_purchase" id="project_purchase">
                        
                        <option value="">รออนุมัติ</option>
                        <option value="1" <?php if ($row_data['project_purchase'] == "1") {
                                                echo "selected";
                                            } ?>>อนุมัติจัดซื้อ/จัดจ้าง</option>
                        <option value="0" <?php if ($row_data['project_purchase'] == "0") {
                                                echo "selected";
                                            } ?>>ไม่อนุมัติจัดซื้อ/จัดจ้าง</option>        
                                
                    </select> -->

                            <select class="form-control " name="project_purchase" id="project_purchase">

                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM " . DB_PREFIX . "cpurchase_approve   ");
                                $stmt_user_role->execute();
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
                                    $id_selected = $row['purchase_apid'];
                                    $title_selected = stripslashes($row['purchase_apname']);
                                ?>
                                    <option value="<?php echo $id_selected; ?>" <?php if ($row_data['project_purchase'] == $id_selected) {
                                                                                    echo "selected";
                                                                                } ?>><?php echo $title_selected; ?></option>
                                <?php
                                }
                                ?>
                            </select>


                        </div>

                    </div>

                    <div class="form-group row">

                        <div class="col-lg-12">
                            <label>เหตุผลไม่อนุมัติ</label>
                            <textarea class="form-control " name="project_purchase_unapprove" id="project_purchase_unapprove"><?php echo $row_data['project_purchase_unapprove']; ?></textarea>

                        </div>
                    </div>






                </div><!--col-->


                <div class="col-lg-3 border-x-0 border-x-md border-y border-y-md-0">

                    <div class="form-group row">
                        <div class="col-lg-12">
                            <label>อำเภอ</label>
                            <div class="checkbox-list">


                                <label class="checkbox">
                                    <input type="checkbox" id="checkAll" />
                                    <span></span>
                                    เลือกทั้งหมด
                                </label>

                                <?php

                                $stmt_categ = $conn->prepare("SELECT GROUP_CONCAT(a.ampur) AS g_ampur FROM " . DB_PREFIX . "project_ampur a 
                        WHERE a.project_id = ?  ");
                                $stmt_categ->execute([$projectid]);
                                $row = $stmt_categ->fetch(PDO::FETCH_ASSOC);
                                $g_ampur = $row['g_ampur'];
                                $g_ampur_exp = explode(",", $g_ampur);


                                $stmt = $conn->prepare("SELECT * FROM campur a WHERE a.changwatcode = '30' ");
                                $stmt->execute();
                                while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
                                    $iddata = $row->ampurcode;
                                    $name = $row->ampurname; ?>
                                    <label class="checkbox">
                                        <input type="checkbox" name="ampur_code[]" id="ampur_code[]" <?php if (isset($g_ampur_exp) && in_array($iddata, $g_ampur_exp)) {
                                                                                                            echo "checked";
                                                                                                        } ?> value="<?php echo $iddata; ?>" />
                                        <span></span>
                                        <?php echo $name; ?>
                                    </label>

                                <?php
                                }
                                ?>



                            </div>
                        </div>
                    </div>




                </div>


            </div><!--col-->
        </div><!--row-->



        <div class="card-footer">
            <div class="row">
                <div class="col-lg-6">
                    <button type="button" class="btn btn-primary mr-2" id="btnSave"><i class="fa fa-save" title="ย้อนกลับ"></i> บันทึก</button>
                    <button type="button" class="btn btn-danger" onclick="javascript:history.back()"><i class="fa fa-chevron-left" title="ย้อนกลับ"></i></button>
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
    $(document).ready(function() {
        'use strict';

        $('#project_refid').select2({});

        $("#checkAll").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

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
    $('#btnSave').click(function(e) {
        e.preventDefault();
        if ($('#project_name').val().length == "") {
            Swal.fire({
                icon: 'error',
                title: 'กรุณาระบุชื่อโครงการ',
                showConfirmButton: false,
                timer: 1000
            });
        } else if ($('#worktype').val().length == "") {
            Swal.fire({
                icon: 'error',
                title: 'กรุณาระบุงาน',
                showConfirmButton: false,
                timer: 1000
            });
        } else if ($('#expenses_group').val().length == "") {
            Swal.fire({
                icon: 'error',
                title: 'กรุณาระบุหมวดรายจ่าย',
                showConfirmButton: false,
                timer: 1000
            });
        } else if ($('#expenses_type').val().length == "") {
            Swal.fire({
                icon: 'error',
                title: 'กรุณาระบุประเภทรายจ่าย',
                showConfirmButton: false,
                timer: 1000
            });
        } else if ($('input[name="ampur_code[]"]:checked').length == "") {
            Swal.fire({
                icon: 'error',
                title: 'กรุณาเลือกอำเภอ',
                showConfirmButton: false,
                timer: 1000
            });
        } else {

            var data = new FormData(this.form);
            $.ajax({
                type: "POST",
                url: "core/project/project-add.php",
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

                                window.location.replace("dashboard.php?module=project");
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