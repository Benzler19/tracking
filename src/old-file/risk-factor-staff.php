

<script src="https://d.line-scdn.net/liff/1.0/sdk.js"></script>

<h4 class="card-title text-primary">ประเมินกลุ่มเสี่ยงมะเร็งเต้านม(สำหรับเจ้าหน้าที่)</h4>
<p><a href="https://liff.line.me/1654656528-EO0JlMqW
" class="btn btn-success"><i class="fa fa-user  m-r-5"></i>ด้วยตัวเอง</a> | 
<a href="#" class="btn btn-info "><i class="fa fa-check  m-r-5"></i>สำหรับเจ้าหน้าที่</a></p>
<h5 class="card-title text-danger">วันที่ประเมิน <?php echo date_db_2form(date("Y-m-d"));?></h5>
<hr>
       <!-- Row -->
       <div class="row">
                    <!-- Column -->
                    <div class="col-lg-12 col-xlg-12 col-md-12">
                    <div class="card">
                            <div class="card">

                            <form class="form-horizontal form-material" id="frmCheckRisk">
                                <input type="hidden" id="checkdate" value="<?php echo date("Y-m-d");?>">
                                
                                <input type="hidden" id="lineid">
                                <input type="hidden" id="linename">
                                <input type="hidden" id="lineprofile">
                                <input type="hidden" id="linetoken">
                                <input type="hidden" id="lineutouid">
                                <input type="hidden" id="lineroomid">
                                <input type="hidden" id="linegroupid">

                                <div class="card-block">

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
                                                        for ($x = ($yearnow - 100); $x <= $yearnow; $x++) { 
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

                                        </div>
           

<div class="table-responsive">


<table class="table table-bordered table-hover " >
<thead>
<tr>
    <th>ปัจจัยเสี่ยง</th>
    <th width="100px" class="text-center">ไม่ใช่</th>
    <th width="100px" class="text-center">ใช่</th>
</tr>
</thead>
<tbody>

<tr>
    <td>1.ผู้มีประวัติคนในครอบครัวสายตรง(แม่,น้อง,พี่,ลูกสาว)เป็นมะเร็งเต้านม</td>
    <td class="text-center"><input type="radio" id="check1" name="check1" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check1" name="check1" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>2.ผู้เคยเป็นมะเร็งเต้านมมาก่อน</td>
    <td class="text-center"><input type="radio" id="check2" name="check2" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check2" name="check2" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>3.ผู้เป็นโรคของเต้านมบางชนิด เช่น เนื้องอกหรือถุงน้ำ ก้อนตุ่มไตที่ผิดปกติ</td>
    <td class="text-center"><input type="radio" id="check3" name="check3" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check3" name="check3" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>4.ผู้มีบุตรแรก เมื่ออายุมากกว่า 30 ปี</td>
    <td class="text-center"><input type="radio" id="check4" name="check4" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check4" name="check4" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>5.ผู้มีฮอร์โมนเอสโตเจนสูง เช่น กินฮอร์โมนเพศหญิง
    </td>
    <td class="text-center"><input type="radio" id="check5" name="check5" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check5" name="check5" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>6.ผู้มีความบกพร่องของสารพันธุกรรม เช่น ผู้ที่มียีน BRCA1 หรือ BRCA2
    </td>
    <td class="text-center"><input type="radio" id="check6" name="check6" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check6" name="check6" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>7.ผู้ที่เคยได้รับการฉายรังสีบริเวรทรวงอกก่อนอายุ 30 ปีจากโรคอื่น เช่น มะเร็งต่อมน้ำเหลือง เป็นต้น
    </td>
    <td class="text-center"><input type="radio" id="check7" name="check7" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check7" name="check7" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td colspan="4"><span class="text-danger">หมายเหตุ : </span></td>
</tr>

</tbody>

<tfoot>

<tr>
    <td colspan="4"><div class="form-group">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success"   id="btnSaveCheck">บันทึก</button>
                                            <button class="btn btn-warning" onclick="liff.closeWindow();" id="btnClose">ยกเลิก</button>
                                        </div>
                                    </div></td>
</tr>
</tfoot>
</table>

</form>

</div>


                </div>
                    <!-- Column -->
                </div>
                <!-- Row -->

                </div>
                    <!-- Column -->
                </div>
                <!-- Row -->



                                
<script>

$(function() {
    

});



$('#btnSaveCheck').click(function(e){
        e.preventDefault();


        var check1 = $('input:radio[name=check1]:checked').val();
        var check2 = $('input:radio[name=check2]:checked').val();
        var check3 = $('input:radio[name=check3]:checked').val();
        var check4 = $('input:radio[name=check4]:checked').val();
        var check5 = $('input:radio[name=check5]:checked').val();
        var check6 = $('input:radio[name=check6]:checked').val();
        var check7 = $('input:radio[name=check7]:checked').val();
        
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
        }else  if ($('#birth_year').val().length == ""){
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
        }else if(check1===undefined || check2===undefined || check3===undefined || check4===undefined || check5===undefined || check6===undefined || check7===undefined){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาตอบให้ครบทุกข้อ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else {
        var cid = $("#cid").val();
        var checkdate = $("#checkdate").val();
        var fname = $("#fname").val();
        var lname = $("#lname").val();
        var sex = $("#sex").val();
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



        $.ajax({


            type: "POST",
            url: "core/risk-factor-staff-save-data.php",
            dataType: "json",
            data: {
                fname:fname,lname:lname,sex:sex,cid:cid,birthdate:birthdate,telephone:telephone,birth_year:birth_year,member_status:member_status
            ,village:village,changwat:changwat,ampur:ampur,tambon:tambon
                ,lineid:lineid
                ,checkdate:checkdate
                ,check1:check1
                ,check2:check2
                ,check3:check3
                ,check4:check4
                ,check5:check5
                ,check6:check6
                ,check7:check7
                },
            
            success: function(data) {

              //console.log(data.message);
                
              if (data.code == "200") {
                //swal("ลงทะเบียนเรียบร้อยแล้ว")
if(data.msg == "risk"){


    Swal.fire({
                icon: 'error',
                title: 'พบมีความเสี่ยง',
                text: 'กรุณาปรึกษาเจ้าหน้าที่ ที่โรงพยาบาลส่งเสริมสุขภาพตำบลหรือโรงพยาบาลใกล้บ้าน',
                showConfirmButton: false,
  //timer: 1500,
                footer: '<a href = "index.php?p=risk-myself">ทำแบบประเมินตรวจมะเร็งเต้านม</a>'
                })

                    /*.then((value) => {
                    //liff.closeWindow();
                });*/ 


}else{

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


}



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


                //document.getElementById("cid").value =  data.cid;
     

                } else if (data.code == "404") {
                //swal("ไม่สามารถบันทึกข้อมูลได้ กรุณาลองอีกครั้ง")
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


</script>
    