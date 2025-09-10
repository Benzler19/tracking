<script src="https://d.line-scdn.net/liff/1.0/sdk.js"></script>
<h4 class="card-title text-primary">ปฎิทินการตรวจมะเร็งเต้านมด้วยตัวเอง</h4>
<hr>
<form class="form-horizontal form-material" id="frmCheckRisk">
                                <input type="hidden" id="checkdate" value="<?php echo date("Y-m-d");?>">
                                <input type="hidden" id="cid" value="">
                                <input type="hidden" id="lineid">
                                <input type="hidden" id="linename">
                                <input type="hidden" id="lineprofile">
                                <input type="hidden" id="linetoken">
                                <input type="hidden" id="lineutouid">
                                <input type="hidden" id="lineroomid">
                                <input type="hidden" id="linegroupid">
</form>                                
    
       <!-- Row -->
       <div class="row">
            <!-- Column -->
            <div class="col-lg-12 col-xlg-12 col-md-12">
                   
                            <div class="card">
                            <div id="calendar_data_result"></div>
                    
                </div><!-- card -->
        </div><!-- Column -->
    </div><!-- Row -->


    
                                
<script>

$(function() {
    
    
    /*$('input:radio[name="check1"]').change(function() {
       var check1 = $('input:radio[name=check1]:checked').val();
        if (check1 == '1') {
            $('#breast1').prop('disabled', false); 
        } else {
            $('#breast1').prop('disabled', true);
        }
    });*/
  

});





</script>

<script>
window.onload = function (e) {
  liff.init(function (data) {
      initializeApp(data);
      
      
  });
        
};

function initializeApp(data) {
  // get user profile
  liff.getProfile().then(function (profile) {
    //var picUrl = profile.pictureUrl
    //document.getElementById("pictureUrl").src = profile.pictureUrl
    document.getElementById("lineid").value =  profile.userId; 
    document.getElementById("lineprofile").value =  profile.pictureUrl;
    document.getElementById("linename").value =  profile.displayName;

    
    // get member check
    var lineid = $("#lineid").val();
    //console.log(lineid);

    $.ajax({
            type: "POST",
            url: "core/fn-get-member.php",
            dataType: "json",
            data: {lineid:lineid},

            success: function(data) {

            //console.log(data.message);
                
            if (data.code == "200") {
                //swal("ลงทะเบียนเรียบร้อยแล้ว")

                //Swal.fire({
                //icon: 'success',
                //title: 'คุณได้สมัครสมาชิกแล้ว',
                //showConfirmButton: false,
                //timer: 1500
                //})

                    /*.then((value) => {
                    //liff.closeWindow();
                });*/ 


                document.getElementById("cid").value =  data.cid;

                loaddata_calendar();
                console.log('55');
     

                } else if (data.code == "404") {
                    document.getElementById("cid").value =  data.cid;
                    loaddata_calendar();
                    console.log('55');
                

                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาสมัครสมาชิกก่อนการประเมิน'
                    })
                    .then((value) => {
                    //liff.closeWindow();
                    
                    window.location.replace("https://liff.line.me/1654656528-DW6Vm7dW");
                });

               
                }

            } // success
    });


    
  }).catch(function (error) {
      window.alert("Error getting profile: " + error);
  });

  var accessToken = liff.getAccessToken();

  document.getElementById("linetoken").value =  accessToken; 
  document.getElementById("lineutoid").value =  data.context.utouId;
  document.getElementById("lineroomid").value =  data.context.roomId; 
  document.getElementById("linegroupid").value =  data.context.groupId;



}


function loaddata_calendar(){
    //var cid = document.getElementById("cid").value;
    var cid = $("#cid").val();
	$.ajax({
        url: "src/risk-calendar-data.php",
        type: "post",
        //data: $("form").serialize(), //serialize ฟอร์มที่ต้องการส่งข้อมูล
		data: {cid:cid},
        success: function (data) {

			//$("#resultupload").append( data );
			//$("#msgwaitingupload").addClass('hidden'); //add preload
            
			//$('#report_period').html('success : ' + data);
			$("#calendar_data_result").empty(  );
			$("#calendar_data_result").append( data );
            }
		});
		
	}


</script>
