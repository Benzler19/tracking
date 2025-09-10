<script src="https://d.line-scdn.net/liff/1.0/sdk.js"></script>

<!--<script src="node_modules/jquery/dist/jquery.min.js"></script>-->

               
<?php

?>
<h4 class="card-title">สมัครสมาชิก (นักเรียน นักศึกษา) | <span><?php echo "จังหวัด".$provname;?></span></h4>

<hr>
    
                     <!-- Row -->
                     <div class="row">
                    <!-- Column -->
                    <div class="col-lg-12 col-xlg-12 col-md-12">
                        <div class="card">
                            <div class="card-block">
                                <form class="form-horizontal form-material" id="frmRegister">
                                <input type="hidden" id="province" name="province" value="<?php echo $prov;?>">
                                <input type="hidden" id="lineid">
                                <input type="hidden" id="linename">
                                <input type="hidden" id="lineprofile">
                                <input type="hidden" id="linetoken">
                                <input type="hidden" id="lineutouid">
                                <input type="hidden" id="lineroomid">
                                <input type="hidden" id="linegroupid">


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
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>วันเกิด</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line " name="birthdate" id="birthdate" data-provide="datepicker" data-date-language="th-th" maxlength="10">
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>เพศ</label>
                                                    <select class="form-control custom-select" name="sex" id="sex">
                                                        <option value="">--ระบุ--</option>
                                                        <option value="1">ชาย</option>
                                                        <option value="2">หญิง</option>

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
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>บ้านเลขที่</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line" name="house" id="house">
                                                </div>
                                            </div>
                                            <!--/span-->

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>หมู่บ้าน/ชุมชน</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line" name="community" id="community" >
                                                </div>
                                            </div>
                                            <!--/span-->

                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label>หมู่ที่</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line" name="village" id="village" >
                                                </div>
                                            </div>
                                            <!--/span-->

                                            

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>ถนน</label>
                                                    <input type="text" placeholder="" class="form-control form-control-line" name="road" id="road" >
                                                    
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->

                                        <div class="row">
                                            <div class="col-md-4">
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

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>ระดับการศึกษา</label>
                                                    <select class="form-control custom-select" name="education" id="education">
                                                        <?php
                                                            $stmt = $conn->prepare ("SELECT * FROM ceducation c ");
                                                            $stmt->execute();
                                                            echo "<option value=''>-ระบุ-</option>";
                                                            while ($row = $stmt->fetch(PDO::FETCH_OBJ)){
                                                            $id = $row->educationcode;
                                                            $name = $row->educationname;
                                                            echo "<option value='$id'>$name</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>สถานศึกษา</label>
                                                    <input type="text" class="form-control" name="educationname" id="educationname">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>เหตุผลการเข้าร่วม</label>
                                                    <select class="form-control custom-select" name="reason" id="reason">
                                                        <?php
                                                            $stmt = $conn->prepare ("SELECT * FROM creason c ");
                                                            $stmt->execute();
                                                            echo "<option value=''>-ระบุ-</option>";
                                                            while ($row = $stmt->fetch(PDO::FETCH_OBJ)){
                                                            $id = $row->reasonid;
                                                            $name = $row->reasonname;
                                                            echo "<option value='$id'>$name</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label>เหตุผลการเข้าร่วม(อื่นๆ)</label>
                                                <input type="text" class="form-control" name="reasonother" id="reasonother">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->


                                        <div class="row">
                                            <div class="col-md-12">
                                            <label>เลือกประเภทสมาชิก</label>
                                            <div class="card">
                                                    <div class="card-body">
                                                        
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control" id="member_type" name="member_type" value="1">
                                                            <label class="custom-control-label" for="customCheck1">TO BE NUMBER ONE IDOL</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control" id="member_type" name="member_type" value="2">
                                                            <label class="custom-control-label" for="customCheck2">แกนนำ TO BE NUMBER ONE CAMP</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control" id="member_type" name="member_type" value="3" >
                                                            <label class="custom-control-label" for="customCheck3">TO BE NUMBER ONE TEEN DANCERCISE</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            
                                        </div>
                                        <!--/row-->
                                       
                                        <div class="row">
                                            <div class="col-md-12">
                                            <label>เลือกชมรม</label>
                                            <select class="form-control custom-select " name="club[]" id="club" multiple="multiple" style="width: 100%;">
                                                        
                                                        <?php
                                                            $stmt = $conn->prepare ("SELECT * FROM club c  WHERE c.club_changwat = '$prov' AND c.flag = '1' AND c.active = '1' ");
                                                            $stmt->execute();
                                                            echo "<option value='0'>-ระบุ-</option>";
                                                            while ($row = $stmt->fetch(PDO::FETCH_OBJ)){
                                                            $id = $row->club_id;
                                                            $name = $row->club_name;
                                                            echo "<option value='$id'>$name</option>";
                                                            }
                                                        ?>


                                                    </select>

                                            


                                           
                                            </div>
                                            <!--/span-->
                                            
                                        </div>
                                        <!--/row-->




                                        <hr>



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
                                            <button class="btn btn-success"   id="btnSave">บันทึก</button>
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



                
<script>


$("#changwat").change(function() {
    var changwatcode = $("#changwat").val();
    $.ajax({
        type: "POST",
        url: "core/fn-get-ampur.php",
        //dataType: "json",
        data: {changwatcode:changwatcode},
        success: function(data) {
        
            $("#ampur").empty();
            $("#ampur").append(data);
        } // success
    });
});


$("#ampur").change(function() {
    var changwatcode = $("#changwat").val();
    var ampurcode = $("#ampur").val();
    $.ajax({
        type: "POST",
        url: "core/fn-get-tambon.php",
        //dataType: "json",
        data: {changwatcode:changwatcode,ampurcode:ampurcode},
        success: function(data) {
        
            $("#tambon").empty();
            $("#tambon").append(data);
        } // success
    });
});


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
        }else if ($('#birthdate').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุวันเกิด',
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
        }else if ($('#education').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุระดับการศึกษา',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else if ($('#reason').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเหตุผลการเข้าร่วม',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else{
        var fname = $("#fname").val();
        var lname = $("#lname").val();
        var sex = $("#sex").val();
        var cid = $("#cid").val();
        var birthdate = $("#birthdate").val();
        var telephone = $("#telephone").val();

        var house = $("#house").val();
        var village = $("#village").val();
        var road = $("#road").val();
        var community = $("#community").val();
        var changwat = $("#changwat").val();
        var ampur = $("#ampur").val();
        var tambon = $("#tambon").val();
        var province = $("#province").val();
        var education = $("#education").val();
        var educationname = $("#educationname").val();
        var reason = $("#reason").val();
        var reasonother = $("#reasonother").val();
        var club = $("#club").val();
        console.log(club);
        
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
            data: {fname:fname,lname:lname,sex:sex,cid:cid,birthdate:birthdate,telephone:telephone
                ,house:house,village:village,road:road,community:community,changwat:changwat,ampur:ampur,tambon:tambon,province:province
                ,education:education,educationname:educationname,reason:reason,reasonother:reasonother
                ,lineid:lineid,linename:linename,lineprofile:lineprofile,linetoken:linetoken,lineutouid:lineutouid,lineroomid:lineroomid,linegroupid:linegroupid,club:club,membertype:membertype
                },
            
            success: function(data) {

              //console.log(data.message);
                
              if (data.code == "200") {
                //swal("ลงทะเบียนเรียบร้อยแล้ว")

                Swal.fire({
                icon: 'success',
                title: 'บันทึกสำเร็จ',
                text: '(TO BE NUMBER ONE) เป็นหนึ่งโดยไม่พึ่งยาเสพติด',
                showConfirmButton: false,
  //timer: 1500,
                footer: '<a href = "main.php?province=<?php echo $prov;?>">กลับหน้าหลัก</a>'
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



// แจ้ง line notify 
/*function linenotify(){
  var act = "success";
  $.ajax({
            type: "POST",
            url: "core/reg-save-data-notify.php",
            data: {act:act},
            success: function(data) {

            } // success
        });

}*/


       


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

    document.getElementById("lineid").value =  profile.userId; 
    document.getElementById("lineprofile").value =  profile.pictureUrl;
    document.getElementById("linename").value =  profile.displayName;
    
  }).catch(function (error) {
      window.alert("Error getting profile: " + error);
  });

  var accessToken = liff.getAccessToken();

  document.getElementById("linetoken").value =  accessToken; 
  document.getElementById("lineutoid").value =  data.context.utouId;
  document.getElementById("lineroomid").value =  data.context.roomId; 
  document.getElementById("linegroupid").value =  data.context.groupId;

}

$('#club').select2();

$('#birthdate').datepicker({
        autoclose: true
});

</script>
                      
                                    
                                    
         