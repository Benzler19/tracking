<script src="https://d.line-scdn.net/liff/1.0/sdk.js"></script>

<!--<script src="node_modules/jquery/dist/jquery.min.js"></script>-->

               
<?php

?>
<h4 class="card-title">สมัครสมาชิก</h4>

<hr>
    
                     <!-- Row -->
                     <div class="row">
                    <!-- Column -->
                    <div class="col-lg-12 col-xlg-12 col-md-12">
                        <div class="card">
                            <div class="card-block">
                                <form class="form-horizontal form-material" id="frmRegister" autocomplete="off">
                                <input type="hidden" id="province" name="province" value="<?php echo $prov;?>">
                                <input type="hidden" id="sex" value="2">
                                <input type="hidden" id="lineid">
                                <input type="hidden" id="linename">
                                <input type="hidden" id="lineprofile">
                                <input type="hidden" id="linetoken">
                                <input type="hidden" id="lineutouid">
                                <input type="hidden" id="lineroomid">
                                <input type="hidden" id="linegroupid">


                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <div class="thumbnail">
                                            <img id="pictureUrl" style="width: 100%;"  >
                                            </div>
                                        </div>
                                    </div>
                                        <!--/row-->
<br>

                                    <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>เลขบัตรประชาชน/Passport</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line" name="cid" id="cid" maxlength="13">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->

                                
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>ชื่อ</label>
                                                    <input type="text" class="form-control" name="fname" id="fname">
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>สกุล</label>
                                                    <input type="text" class="form-control" name="lname" id="lname">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->



                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>ปีเกิด</label>
                                                    <select class="form-control custom-select" name="birth_year" id="birth_year">
                                                        <option value="">ระบุ</option>
                                             
                                                        <?php
                                                        $yearnow = date("Y");
                                                        for ($x = ($yearnow - 80); $x <= $yearnow; $x++) { 
                                                            $y = ($x + 543);
                                                            ?>
                                                            <option value="<?php echo $x;?>"><?php echo $y;?></option>
                                                          <?php }
                                                        
                                                        ?>
                                                        

                                                    </select>
                                                    
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>สถานภาพ</label>
                                                    <select class="form-control custom-select" name="member_status" id="member_status">
                                                        <option value="">ระบุ</option>
                                                        <option value="1">โสด</option>
                                                        <option value="2">สมรส</option>
                                                        <option value="3">หย่าร้าง</option>
                                                        

                                                    </select>
                                                </div>
                                            </div>
                                            <!--/span-->

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>โทรศัพท์</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line" name="telephone" id="telephone" maxlength="10">
                                                </div>
                                            </div>
                                            <!--/span-->

                                        </div>
                                        <!--/row-->


                                        <div class="row">

                                        <div class="col-md-1">
                                                <div class="form-group">
                                                    <label>หมู่ที่</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line" name="village" id="village" >
                                                    
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <input type="hidden" placeholder="" class="form-control form-control-line" name="txt_ampur" id="txt_ampur" >
                                            <input type="hidden" placeholder="" class="form-control form-control-line" name="txt_tambon" id="txt_tambon" >

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>จังหวัด</label>
                                                    <select class="form-control custom-select" name="changwat" id="changwat">
                                                        <?php
                                                            $stmt = $conn->prepare ("SELECT * FROM cchangwat c ");
                                                            $stmt->execute();
                                                            echo "<option value=''>-ระบุ-</option>";
                                                            while ($row = $stmt->fetch(PDO::FETCH_OBJ)){
                                                            $id = $row->changwatcode;
                                                            $name = $row->changwatname;
                                                            echo "<option value='$id'>$name</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!--/span-->

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>อำเภอ</label>
                                                    <select class="form-control custom-select" name="ampur" id="ampur">
                                                        <option>--ระบุ--</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!--/span-->

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>ตำบล</label>
                                                    <select class="form-control custom-select" name="tambon" id="tambon">
                                                        <option>--ระบุ--</option>
                                                    </select>
                                                    
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->

                                        <hr>

<span class="text-danger">** ข้าพเจ้ายอมรับเงื่อนไขข้อตกลงการสมัครสมาชิกเพื่อใช้งาน แอพพลิเคชั่น สตรีหาดใหญ่ใส่ใจมะเร็งเต้านม</span>
<p class=""><a href="#" data-toggle="modal" data-target="#exampleModalCenter"> >> อ่านเงื่อนไขการสมัครสมาชิก</a></p>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    
                                                </div>
                                            </div>
                                            <!--/span-->
                                            
                                        </div>
                                        <!--/row-->



                             
                                   
               
                             

                                    


                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success"   id="btnSave">ยอมรับและสมัครสมาชิก</button>
                                            <button class="btn btn-warning" onclick="liff.closeWindow();" id="btnClose">ยกเลิก</button>
                                        </div>
                                    </div>
                                </form>
                                
                                

                            </div>

                            
                        </div>

                                </br>
                                <p>* เพื่อสิทธิ์และประโยชน์ของท่าน กรุณากรอกข้อมูลให้ครบถ้วน และถูกต้องก่อนสมัครสมาชิก</p>
                                </br>
                                </br>
                                </br>
                                </br>
                                </br>
                    </div>
                    <!-- Column -->
                </div>
                <!-- Row -->



<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">เงื่อนไขการใช้งาน</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ข้าพเจ้ายินยอมให้นำข้อมูลของข้าพเจ้าไปใช้ทางการแพทย์และสาธารณสุขเท่านั้น ไม่อนุญาตให้นำไปเผยแพร่หรือดำเนินการในทางที่ผิดกฏหมาย
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

                
<script>





$('#btnSave').click(function(e){
        e.preventDefault();


       
        if ($('#cid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเลขบัตรประชาชน',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#cid').val().length < "13"){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเลขบัตรประชาชน 13 หลัก',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#fname').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุชื่อ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#lname').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุนามสกุล',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#sex').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเพศ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#birth_year').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุปีเกิด',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#member_status').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุสถานภาพ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#telephone').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุหมายเลขโทรศัพท์',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#telephone').val().length < "10"){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุหมายเลขโทรศัพท์ 10 หลัก',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#village').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุหมู่ที่',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#changwat').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุจังหวัด',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#ampur').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุอำเภอ',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#tambon').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุตำบล',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else {
        var fname = $("#fname").val();
        var lname = $("#lname").val();
        var sex = $("#sex").val();
        var cid = $("#cid").val();
        var birthdate = $("#birthdate").val();
        var telephone = $("#telephone").val();
        var member_status = $("#member_status").val();
        var birth_year = $("#birth_year").val();

        var village = $("#village").val();
        var changwat = $("#changwat").val();
        var ampur = $("#ampur").val();
        var tambon = $("#tambon").val();

  
        
        var lineid = $("#lineid").val();
        var linename = $("#linename").val();
        var lineprofile = $("#lineprofile").val();
        var linetoken = $("#linetoken").val();
        var lineutouid = $("#lineutouid").val();
        var lineroomid = $("#lineroomid").val();
        var linegroupid = $("#linegroupid").val();

        var membertype = [];
        // Initializing array with Checkbox checked values
        $("input[name='member_type']:checked").each(function(){
            membertype.push(this.value);
        });

        //console.log(membertype);

        $.ajax({


            type: "POST",
            url: "core/reg-save-data.php",
            dataType: "json",
            data: {fname:fname,lname:lname,sex:sex,cid:cid,birthdate:birthdate,telephone:telephone,birth_year:birth_year,member_status:member_status
            ,village:village,changwat:changwat,ampur:ampur,tambon:tambon
                ,lineid:lineid,linename:linename,lineprofile:lineprofile,linetoken:linetoken,lineutouid:lineutouid,lineroomid:lineroomid,linegroupid:linegroupid
                },
            
            success: function(data) {

              //console.log(data.message);
                
              if (data.code == "200") {
                //swal("ลงทะเบียนเรียบร้อยแล้ว")

                Swal.fire({
                icon: 'success',
                title: 'บันทึกสำเร็จ',
                //text: '(TO BE NUMBER ONE) เป็นหนึ่งโดยไม่พึ่งยาเสพติด',
                showConfirmButton: false,
  //timer: 1500,
                footer: '<a href = "index.php">กลับหน้าหลัก</a>'
                })

                    /*.then((value) => {
                    //liff.closeWindow();
                });*/ 


                } else if (data.code == "404") {
                  //swal("ไม่สามารถบันทึกข้อมูลได้ กรุณาลองอีกครั้ง")
                   Swal.fire({
                    icon: 'error',
                    title: 'ไม่สามารถบันทึกข้อมูลได้'
                    })
                    .then((value) => {
                      //liff.closeWindow();
                  });
                }else if (data.code == "405") {
                  //swal("เคยลงทะเบียนด้วย LINE ID นี้ไปแล้ว")
                  Swal.fire({
                    icon: 'error',
                    title: 'ไม่สามารถบันทึกข้อมูลได้',
                    text: 'เลขบัตรประชาชนนี้ ได้สมัครสมาชิกไปแล้ว'
                    })
                    .then((value) => {
                      //liff.closeWindow();
                  });

                }

            } // success
        });

        }
    
      }); //  click

      function getoptselect_amphur(){

        var changwatcode = $("#changwat").val();
        var ampur = $("#txt_ampur").val();
            $.ajax({
                type: "POST",
                url: "core/fn-get-ampur.php",
                //dataType: "json",
                data: {changwatcode:changwatcode,ampur:ampur},
                success: function(data) {
                
                    $("#ampur").empty();
                    $("#ampur").append(data);
                } // success
            });
      
      }

      function getoptselect_tambon(){

            var changwatcode = $("#changwat").val();
            var ampurcode = $("#ampur").val();
            var ampur = $("#txt_ampur").val();
            var tambon = $("#txt_tambon").val();
            $.ajax({
                type: "POST",
                url: "core/fn-get-tambon.php",
                //dataType: "json",
                data: {changwatcode:changwatcode,ampurcode:ampurcode,ampur:ampur,tambon:tambon},
                success: function(data) {
                
                    $("#tambon").empty();
                    $("#tambon").append(data);
                } // success
            });

        }


$("#changwat").change(function() {
    getoptselect_amphur();
});


$("#ampur").change(function() {
    getoptselect_tambon();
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
    document.getElementById("pictureUrl").src = profile.pictureUrl
    document.getElementById("lineid").value =  profile.userId; 
    document.getElementById("lineprofile").value =  profile.pictureUrl;
    document.getElementById("linename").value =  profile.displayName;

    /*Swal.fire({
                icon: 'success',
                title: 'มีแล้ว',
                showConfirmButton: false,
                timer: 1500
                }) */

    //console.log('ccccc');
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

                Swal.fire({
                icon: 'success',
                title: 'คุณได้สมัครสมาชิกแล้ว',
                showConfirmButton: false,
                timer: 1500
                })

                    /*.then((value) => {
                    //liff.closeWindow();
                });*/ 


                document.getElementById("cid").value =  data.cid;
                document.getElementById("cid").disabled = true;
                document.getElementById("fname").value =  data.fname;
                document.getElementById("fname").disabled = true;
                document.getElementById("lname").value =  data.lname;
                document.getElementById("lname").disabled = true;
                //document.getElementById("sex").value =  data.sex;
                //document.getElementById("sex").disabled = true;
                document.getElementById("telephone").value =  data.telephone;
                document.getElementById("telephone").disabled = true;

                document.getElementById("birth_year").value =  data.birthyear;
                document.getElementById("birth_year").disabled = true;

                document.getElementById("member_status").value =  data.memberstatus;
                document.getElementById("member_status").disabled = true;

                document.getElementById("village").value =  data.village;
                document.getElementById("village").disabled = true;

                document.getElementById("changwat").value =  data.changwat;
                document.getElementById("changwat").disabled = true;

                document.getElementById("ampur").value =  data.ampur;
                document.getElementById("txt_ampur").value =  data.ampur;
                getoptselect_amphur();
                document.getElementById("ampur").disabled = true;

                document.getElementById("tambon").value =  data.tambon;
                document.getElementById("txt_tambon").value =  data.tambon;
                getoptselect_tambon();
                document.getElementById("tambon").disabled = true;

                //document.getElementById("birthdate").value =  data.birth;

                        //var dobnew = data.birth;
						//formated = dobnew.substring(8, 10) + "/"
                   		// + dobnew.substring(5, 7) + "/"
                   		// + (parseFloat(dobnew.substring(0, 4)) + parseFloat(543))  ;
						//$("#birthdate").val(formated);

                        //document.getElementById("birthdate").value = formated;
                        //document.getElementById("birthdate").disabled = true;

                        document.getElementById("btnSave").disabled = true;
                        document.getElementById("btnClose").disabled = true;
						
						//var get_age=formated.split('/');
						//var d=new Date();
						//var n=d.getFullYear();
						//var age_y=n-(get_age[2]-543);
						
						//$("#age_y").val(age_y);
                


                } else if (data.code == "404") {
                //swal("ไม่สามารถบันทึกข้อมูลได้ กรุณาลองอีกครั้ง")
                //Swal.fire({
                    //icon: 'error',
                    //title: 'กรุณาสมัครสมาชิก'
                    //})
                   // .then((value) => {
                    //liff.closeWindow();
                //});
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


/*$('#birthdate').datepicker({
        autoclose: true
});*/

</script>
                      
                                    
                                    
         