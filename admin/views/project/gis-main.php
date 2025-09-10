
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $map_key;?>&callback=initMap" async defer></script>
<link rel="stylesheet" href="assets/css/geo.css">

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

  $project_name = $row_data['project_name'];

}else{
	$txt_title = "เพิ่ม";
	$action = "add";
}
?>



		<!--begin::Card-->
		<div class="card card-custom gutter-b example example-compact">
			<div class="card-header ribbon ribbon-right">
      <div class="ribbon-target bg-danger" style="top: 10px; right: -2px;">1</div>
				<h3 class="card-title">
                <i class="fas fa-map"></i>&nbsp;<?php //echo $txt_title;?>ข้อมูลพิกัด GIS
				</h3>
				<div class="card-toolbar">
					<div class="example-tools justify-content-center">
                    <!-- <a href="dashboard.php?module=project&page=project-add&projectid=<?php echo $projectid_enc;?>&act=ZWRpdA==" class="btn btn-primary btn-sm font-weight-bold mr-2" title=""><i class="fas fa-angle-double-left"></i>ขั้นตอนก่อนหน้า</a> -->

                    <a href="dashboard.php?module=project&page=gis-add&projectid=<?php echo $projectid_enc;?>&act=ZWRpdA==" class="btn btn-primary btn-sm font-weight-bold mr-2" title=""><i class="fas fa-plus"></i>เพิ่มพิกัด</a>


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
				<textarea class="form-control " name="project_name" id="project_name"  rows="6" disabled ><?php echo $row_data['project_name'];?></textarea>
				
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
        <span><i class="fas fa-list"></i> ข้อมูลพิกัด <!--<a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddApprove"><i class="far fa-plus-square"></i> บันทึกจัดซื้อ/จัดจ้าง</a>--></span>
  <hr>  
         
  <div class="form-group row">
      <input type="hidden" class="form-control"  name="zoom" id="zoom" placeholder="zoom"  />
      <input type="hidden" class="form-control"  name="lat" id="lat" placeholder="zoom"  />
      <input type="hidden" class="form-control"  name="lng" id="lng" placeholder="zoom"  />
      
      
      <!-- <div class="col-lg-4">
				<label>Latitude</label>
				<input type="text" class="form-control"  name="lat" id="lat" placeholder="Latitude" value="<?php echo $row_follow['latitude'];?>"  />
			</div>
      <div class="col-lg-4">
				<label>Logitude</label>
				<input type="text" class="form-control"  name="lng" id="lng" placeholder="Logitude" value="<?php echo $row_follow['longitude'];?>"  />
			</div> -->

					
				</div>


  <div id="mainmap" class="geo-map"></div> 

            
            







				</div>


		</div><!--col-->
		</div><!--row-->



	<div class="card-footer">
		<div class="row">
			<div class="col-lg-6">
				<!-- <button type="button" class="btn btn-primary mr-2" id="btnAddPurchase"><i class="fa fa-save" title="ย้อนกลับ" ></i> บันทึก</button> -->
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
    initMap();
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





function initMap() {

var map = new google.maps.Map(document.getElementById('mainmap'), {
center: {
  lat: 7.141011,
  lng: 100.572609
},
zoom: 14,
mapTypeId: 'roadmap'
});

//infoWindow = new google.maps.InfoWindow;
window.initMap = initMap;

if (navigator.geolocation) {
navigator.geolocation.getCurrentPosition(function(position) {
  var pos = {
    lat: position.coords.latitude,
    lng: position.coords.longitude
  };

  document.getElementById("lat").value = pos.lat;
  document.getElementById("lng").value = pos.lng;
  document.getElementById("zoom").value = map.getZoom();

//   var marker = new google.maps.Marker({
//     map: map,
//     icon: "<?php echo 'assets/images/pin-red.png';?>",
//     draggable: true,
//     animation: google.maps.Animation.DROP,
//     position: pos
//   });
  // marker.addListener('click', toggleBounce);
  // infoWindow.setPosition(pos);
  // infoWindow.setContent('ตำแหน่งของฉัน');
  // infoWindow.open(map);

  <?php
		      
          $sql = "SELECT u.* 
		  FROM project_map u 
		  WHERE u.flag = '1' AND u.project_id = '$projectid' ";
    

   

        
        $stmt_data = $conn->prepare ($sql);
        $stmt_data->execute();		
        while($result = $stmt_data->fetch(PDO::FETCH_ASSOC)){
                 $oid = $result["oid"];
                // $eq_name = $result["eq_name"];
				// $eq_code = $result["eq_code"];
				// $eq_number = $result["eq_number"];
                // $org_name = $result["org_name"];
				// $eq_typename = $result['eq_typename'];
                // $eqtypeid = $result['eq_typeid'];
                // if($eqtypeid == 1){
                //     $eq_typeother = "<br>(".$result['eq_typeother'].")";  
                // }else{
                //     $eq_typeother = "";
                // }
                $remark = $result["remark"];
                $latitude = $result["latitude"];
                $longitude = $result["longitude"];
        ?>

    var contentString = '<div id="content">' + '<div id="siteNotice">' + '</div>' +
        '<div id="bodyContent">' + '<p><?php echo "<b>".$eq_name."</b>";?></p><p><?php echo "ชื่อโครงการ : ".$project_name;?></p><p><?php echo "Note : ".$remark;?></p>' + "<p>เส้นทาง : <a href='https://maps.google.com?saddr=Current+Location&daddr=<?php echo $latitude; ?>,<?php echo $longitude; ?>' target='_blank'>แสดงเส้นทาง</a></p><p>แก้ไข : <a href='dashboard.php?module=project&page=gis-edit&projectid=<?php echo $projectid_enc;?>&oid=<?php echo $oid;?>&act=ZWRpdA==' >แก้ไขพิกัด</a></p>"+ '</div>' + '</div>';
    var myLatlng = new google.maps.LatLng(<?php echo $result["latitude"]; ?>, <?php echo $result["longitude"]; ?>);
    var marker = new google.maps.Marker({
        position: myLatlng,
        map: map,
        content: contentString,
        icon: "<?php echo 'assets/images/pin-red.png';?>",
        title: '<?php echo $org_name; ?>'
    });
    var infowindow = new google.maps.InfoWindow({
        content: contentString
    });

    /* marker.addListener('click', function() {
         		 infowindow.open(map, marker);
       	 }); */

    google.maps.event.addListener(marker, 'click', function() {
        infowindow.setContent(this.content);
        infowindow.open(map, this);
    });
    <?php
                    } // close while
                ?>





  map.addListener('zoom_changed', function() {
    document.getElementById("zoom").value = map.getZoom();
  });



  marker.addListener('dragend', function() {

    var new_Point = marker.getPosition();
    map.panTo(new_Point);
    document.getElementById("lat").value = new_Point.lat();
    document.getElementById("lng").value = new_Point.lng()
    document.getElementById("zoom").value = map.getZoom();
  });

  map.setCenter(pos);
}, function() {
  handleLocationError(true, infoWindow, map.getCenter());
});
} else {
// Browser doesn't support Geolocation
handleLocationError(false, infoWindow, map.getCenter());
}

function handleLocationError(browserHasGeolocation, infoWindow, pos) {
infoWindow.setPosition(pos);
infoWindow.setContent(browserHasGeolocation ?
'Error: The Geolocation service failed.' :
'Error: Your browser doesn\'t support geolocation.');
infoWindow.open(map);
}

function toggleBounce() {
if (marker.getAnimation() !== null) {
marker.setAnimation(null);
} else {
marker.setAnimation(google.maps.Animation.BOUNCE);
}
}

}

</script>



