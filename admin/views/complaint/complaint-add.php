<?php
$maps_key = "AIzaSyDqW1ctFsoPKm69118Q2_JnK30YrRGRTlM"; // google map key
$latlong_default = "14.970686, 102.098921";






$complaintid = filter_input(INPUT_GET, 'complaintid', FILTER_SANITIZE_STRING);
$complaintid = base64_decode($complaintid);
$act = filter_input(INPUT_GET, 'act', FILTER_SANITIZE_STRING);


$action = base64_decode($act);
if($action == "edit"){
	$txt_title = "แก้ไข";
	$action = $action;
  
  $sql_data = "SELECT p.* FROM ".DB_PREFIX."complaint p WHERE p.complaint_id = '$complaintid' AND p.flag = '1'  LIMIT 1";
  $stmt_data = $conn->prepare ($sql_data);
  $stmt_data->execute();	
  $row_data = $stmt_data->fetch(PDO::FETCH_ASSOC);

  $approve_last_id = addApproveNumber($complaintid);

  $sql_map = "SELECT c.*
FROM complaint c
WHERE  c.latitude > 0 AND c.longitude > 0  AND   c.complaint_id = '$complaintid' " ; 
$stmt_map = $conn->prepare ($sql_map);
$stmt_map ->execute();



}else{
	$txt_title = "เพิ่ม";
	$action = "add";
}
?>



		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header ribbon ribbon-right">
      <div class="ribbon-target bg-primary" style="top: 10px; right: -2px;">7</div>
				<h3 class="card-title">
                <i class="far fa-calendar-check"></i>&nbsp;<?php //echo $txt_title;?>จัดการเรื่องร้องเรียน
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
						<a href="dashboard.php?module=<?php echo $module;?>" class="btn btn-defalse btn-sm font-weight-bold mr-2" title="ย้อนกลับ"><i class="fa fa-chevron-left" title="ย้อนกลับ" ></i></a>
					</div>
				</div>
			</div>


<form class="form" enctype="multipart/form-data" >
<input type="hidden" class="form-control"  name="act" id="act" value="<?php echo $action;?>"/>
<input type="hidden" class="form-control"  name="complaintid" id="complaintid" value="<?php echo $complaintid;?>"/>
<input type="hidden" class="form-control"  name="org_id" id="org_id" value="<?php echo $logged_org_id;?>"/>
	<div class="card-body">

	
	<div class="row">
	<div class="col-lg-6">

    
<span><i class="fas fa-list"></i> รายละเอียดเรื่องร้องเรียน</span>
  <hr>      

  <div class="form-group row">

            <div class="col-lg-12">
				<label>เรื่องร้องเรียน</label>
				<textarea class="form-control " name="complaint_title" id="complaint_title" disabled><?php echo $row_data['complaint_title'];?></textarea>
				
			</div>
            
		</div>

        <div class="form-group row">

<div class="col-lg-12">
    <label>รายละเอียด</label>
    <textarea class="form-control " name="complaint_detail" id="complaint_detail" disabled><?php echo $row_data['complaint_detail'];?></textarea>
    
</div>
</div>




		<div class="form-group row">

    

            <div class="col-lg-6">
				<label>ผู้ร้องเรียน</label>
				<input type="text" class="form-control"  name="complaint_username" id="complaint_username" placeholder="วันที่โครงการ" value="<?php echo $row_data['complaint_username'];?>"  disabled/>
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-6">
				<label>เลขบัตรประชาชน</label>
				<input type="number" class="form-control"  name="complaint_cid" id="complaint_cid" placeholder="เลขบัตรประชาชน" value="<?php echo $row_data['complaint_cid'];?>"  disabled/>
				
			</div>


		</div>


        <div class="form-group row">

            <div class="col-lg-6">
				<label>โทรศัพท์</label>
				<input type="text" class="form-control"  name="complaint_telephone" id="complaint_telephone" placeholder="โทรศัพท์" value="<?php echo $row_data['complaint_telephone'];?>"  disabled/>
				
			</div>

            <div class="col-lg-6">
				<label>วันที่ร้องเรียน</label>
				<input type="text" class="form-control"  name="add_date" id="add_date" placeholder="วันที่ร้องเรียน" value="<?php echo $row_data['add_date'];?>"  disabled/>
				
			</div>
		</div>

       

        <span><i class="fas fa-list"></i> พิกัดร้องเรียน </span>
        <hr>  
            
        <div id="map"></div> 

        

	


		</div><!--col-->

		
		<div class="col-lg-6 border-x-0 border-x-md border-y border-y-md-0">
        

  <span><i class="fas fa-list"></i> รายละเอียดรับเรื่องร้องเรียน <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddAudit"><i class="far fa-plus-square"></i> บันทึกรับเรื่องร้องเรียน</a></span>
  <hr>  
            
  <div id="complaint_view"></div>  


  <span><i class="fas fa-list"></i> รูปสถานที่เกิดเรื่องร้องเรียน </span>
  <hr>  


  <div class="form-group row">

<?php 

					$sql_files = "SELECT * FROM ".DB_PREFIX."complaint_images WHERE complaint_id = '$complaintid' AND flag = '1' ORDER BY file_id ASC ";
					$stmt_files = $conn->prepare ($sql_files);
					$stmt_files->execute();
													
					while ($row_files = $stmt_files->fetch(PDO::FETCH_ASSOC)){
						$file_id = $row_files['file_id'];
						$file_name = $row_files['file_name'];
                        $file_data = $row_files['file_data'];
						?>

	        <div class="col-lg-6">
                    <div class="symbol symbol-150 mr-3">
                    <img src="<?php echo $file_data;?>" alt="image" class="img img-responsive"/>
                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="ดูรูปภาพ">
                                    <!-- <a href="#" onclick='confirm_delete(<?php echo $file_id; ?>)'><i class="ki ki-bold-close icon-xs text-muted"></i></a> -->
                                    <a href="<?php echo $file_data;?>" target="_blank"><i class="fas fa-eye fa-success"></i></a>
                                </span>
                    </div>
			</div>

	<?php } 
					?>


</div>





				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<!-- <button type="button" class="btn btn-primary mr-2" id="btnAddContract"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button> -->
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
         <div class="modal fade" id="modalAddAudit" tabindex="-1" role="dialog" aria-labelledby="modalAddAudit" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"><i class="far fa-plus-square"></i> บันทึกรับเรื่องร้องเรียน</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                    <form class="form" enctype="multipart/form-data" autocomplete="off">
                                    <input type="hidden" class="form-control"  name="act" id="act" value="<?php echo $action;?>"/>
                                        <input type="hidden" class="form-control"  name="complaintid" id="complaintid" value="<?php echo $complaintid;?>"/>
                                        
                                          

                                        <div class="form-group row">

                                        <div class="col-lg-3">
				<label>วันที่ดำเนินการ</label>
				<input type="text" class="form-control"  name="auditdate" id="auditdate" placeholder="วันที่ดำเนินการ" value="<?php echo date_db_2form($row_data['audit_date']);?>"  data-date-language="th-th" maxlength="10" />
				<span class="form-text text-muted"></span>
				
			</div>

            <div class="col-lg-3">
				<label>ดำเนินการ</label>
                    <select class="form-control " name="audit_status" id="audit_status" >
                                <option value="">ระบุ</option>
                                <?php
                                $stmt_user_role = $conn->prepare("SELECT * FROM ".DB_PREFIX."ccomplaint_status  ");
                                $stmt_user_role->execute();		
                                while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC))
                                    {
                                    $id_selected = $row['c_id'];
                                    $title_selected = stripslashes($row['c_title']);
                                    ?>
                                    <option value="<?php echo $id_selected;?>"><?php echo $title_selected;?></option>
                                    <?php
                                    }
                                ?>
                    </select>
				
			</div>

                                        </div>

                                        <div class="form-group row">
                                        <div class="col-lg-12">
                                            <label>รายละเอียดดำเนินการ</label>
                                            <textarea class="form-control editor" name="audit_desc" id="audit_desc" ><?php echo $row_data['audit_desc'];?></textarea>
                                                
                                            
                                        </div>

                                        </div>

                
                                          <div class="form-group row">
                                            <div class="col-lg-2">
                                            <button type="button" class="btn btn-success mr-2" id="btnAddAudit"><i class="far fa-save"></i> บันทึก</button>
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



                        <style>
    #map {
        height: 400px;
        width: 100%;
    }
</style>


<script>

    var map;
    var Mobj;
    var myMarker; 
    var myLocation;
    var myPoint;
	//var rd = document.getElementById('rd').value;
	//var latitude = document.getElementById('latitude').value;
	//var longitude = document.getElementById('longitude').value;
	//var zoom = document.getElementById('zoom').value;
    function initMap() {
		//var rd = document.getElementById('rd').value;
        Mobj = new Object(google.maps);
        var mapType=Mobj.MapTypeId.ROADMAP;
        var divObj=$("#map")[0];
        myLocation  = new Mobj.LatLng(<?php echo $latlong_default;?>); 
        var myOptions = {
            zoom: 10,
            center: myLocation,
            mapTypeId:mapType
        };
        //getLocation();
        map = new google.maps.Map(document.getElementById('map'), myOptions);
        map = new Mobj.Map(divObj,myOptions);

        myMarker = new Mobj.Marker({  
            position: myLocation,   
            //map: map,  
            draggable:false, // true ลากได้
            title:"คลิกลากเพื่อหาตำแหน่งจุดที่ต้องการ!" 
        });
        setPointOnload(); 
        <?php

              while($result = $stmt_map->fetch(PDO::FETCH_ASSOC)){

                $complaint_title = "".$result["complaint_title"];
                $complaint_username = "".$result["complaint_username"];
                $complaint_telephone = "".$result["complaint_telephone"];
                $addr = " ".$result["org_address"]." ต.".$result["tambonname"]." อ.".$result["ampurname"]." จ.".$result["changwatname"];
                $org_img = $result["org_img"];
                  

                ?>
               
            // 	      var contentString = '<div id="content">'+ '<div id="siteNotice">'+'</div>'+
            // '<div id="bodyContent">'+ '<p><img src= "https://project.koratpao.go.th/admin/assets/images/logo-pao.png" width="250px"></p>' +
            // '<p><?php echo "<b> เรื่องร้องเรียน : ".$complaint_title." </p><p>ผู้ร้องเรียน :".$complaint_username."</p><p>โทรศัพท์ :".$complaint_telephone."</p>"; ?></div>'
            // +'</div>';

            var contentString = '<div id="content">'+ '<div id="siteNotice">'+'</div>'+
            '<div id="bodyContent">'+ '' +
            '<p><?php echo "<b> เรื่องร้องเรียน : ".$complaint_title." </p><p>ผู้ร้องเรียน :".$complaint_username."</p><p>โทรศัพท์ :".$complaint_telephone."</p>"; ?></div>'
            +'</div>';
                    
                    
                    var myLatlng = new google.maps.LatLng(<?php echo $result["latitude"]; ?>,<?php echo $result["longitude"]; ?>);
                    var marker = new google.maps.Marker({
                        position: myLatlng,
                        map: map,
                        content: contentString,
                        icon: "<?php 
                                // if($result['setcolor'] == 'danger'){ 
                                //     echo 'img/c001.png'; // สีแดง
                                // }else if($result['setcolor'] == 'warning' ){ 
                                //     echo 'img/c003.png'; // สีเหลือง
                                // }else {
                                    echo 'assets/images/marker-pin.png'; // สีเขียว
                                //}
                        ?>",
                        title: '<?php echo "เรื่องร้องเรียน : ".$complaint_title; ?>'
                    });
           		 var infowindow = new google.maps.InfoWindow({
         				 content: contentString
      	    		 });
      		
                    /* marker.addListener('click', function() {
         		 infowindow.open(map, marker);
       	 }); */
			
       	    google.maps.event.addListener(marker, 'click', function() {
       		  infowindow.setContent(this.content);
       		  infowindow.open(map,this);
    		 });
                <?php
                    } // close while
                ?>
				

    } // close initMap


    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    function showPosition(position) {
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;
        map.setCenter(new google.maps.LatLng(lat, lng));
        myMarker.setPosition(new google.maps.LatLng(lat, lng));
        setPointOnload();  
    }

    function setPointOnload(){
        var setPoint = myMarker.getPosition();
        $("#latitude").val(setPoint.lat());  
        $("#longitude").val(setPoint.lng()); 
        $("#zoom").val(map.getZoom()); 
    }



</script>

<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?php echo $maps_key;?>&callback=initMap&language=th">
</script>






        <script>
$(document).ready(function () {
    'use strict';
    loaddata_complaint_data();
}); 

$('#auditdate').datepicker({
        autoclose: true
});


function loaddata_complaint_data() {
            var complaintid = $("#complaintid").val();
            
                $.ajax({
                    type: "POST",
                    url: "views/complaint/complaint-data.php",
                    //dataType: "json",
                    data: {complaintid:complaintid},
                    success: function(data) {
                        $("#complaint_view").empty(); //add preload
                        $("#complaint_view").append(data);
                        //console.log('xxx');

                    } // success
                });
}






$('#btnAddAudit').click(function(e){
        e.preventDefault();
        if ($('#complaintid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาทำรายการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#audit_status').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุการดำเนินการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#auditdate').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุวันที่ดำเนินการ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {

		var data = new FormData(this.form);
        $.ajax({
            type: "POST",
            url: "core/complaint/complaint-audit-add.php",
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
                      $('#modalAddAudit').modal('hide');
                      loaddata_complaint_data();
                    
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



