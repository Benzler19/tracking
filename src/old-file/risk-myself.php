<script src="https://d.line-scdn.net/liff/1.0/sdk.js"></script>

<h4 class="card-title text-primary">ประเมินภาวะเสี่ยงมะเร็งเต้านม(ด้วยตัวเอง)</h4>
<p><a href="#" class="btn btn-success"><i class="fa fa-check  m-r-5"></i>ด้วยตัวเอง</a> | 
<a href="https://liff.line.me/1654656528-GWmqPAwL" class="btn btn-info "><i class="fa fa-users  m-r-5"></i>สำหรับเจ้าหน้าที่</a></p>
<h5 class="card-title text-danger">วันที่ประเมิน <?php echo date_db_2form(date("Y-m-d"));?></h5>
<hr>
       <!-- Row -->
       <div class="row">
                    <!-- Column -->
                    <div class="col-lg-12 col-xlg-12 col-md-12">
                    <div class="card">
                            <div class="card">
           

<div class="table-responsive">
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

<table class="table table-bordered table-hover " >
<thead>
<tr>
    <th>ท่านได้ตรวจด้วยตาแล้วคลำด้วยมือ </th>
    <th width="100px" class="text-center">ปกติ</th>
    <th width="100px" class="text-center">ผิดปกติ</th>
    <th width="100px" class="text-center">เต้านม</th>
</tr>
</thead>
<tbody>

<tr>
    <td>1.เต้านมสองข้างมีการเปลี่ยนแปลงจากปกติ หรือไม่</td>
    <td class="text-center"><input type="radio" id="check1" name="check1" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check1" name="check1" value="1"><br>ใช่</td>
    <td class="text-center">
        <select class="form-control" id="breast1" name="breast1" disabled>
            <option value="">ระบุ</option>
            <option value="l">ซ้าย</option>
            <option value="r">ขวา</option>
            <option value="d">ทั้งสองข้าง</option>
        </select> 
    </td>
</tr>
<tr>
    <td>2.หัวนมมีการเปลี่ยนสีหรือมีของเหลวออกจาก หัวนมปกติหรือไม่</td>
    <td class="text-center"><input type="radio" id="check2" name="check2" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check2" name="check2" value="1"><br>ใช่</td>
    <td class="text-center">
    <select class="form-control" id="breast2" name="breast2" disabled>
            <option value="">ระบุ</option>
            <option value="l">ซ้าย</option>
            <option value="r">ขวา</option>
            <option value="d">ทั้งสองข้าง</option>
        </select> 
    </td>
</tr>
<tr>
    <td>3.หัวนมบิดเบี้ยวหรือไม่</td>
    <td class="text-center"><input type="radio" id="check3" name="check3" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check3" name="check3" value="1"><br>ใช่</td>
    <td class="text-center">
    <select class="form-control" id="breast3" name="breast3" disabled>
            <option value="">ระบุ</option>
            <option value="l">ซ้าย</option>
            <option value="r">ขวา</option>
            <option value="d">ทั้งสองข้าง</option>
        </select> 
    </td>
</tr>
<tr>
    <td>4.มีรอยยุบหรือรอยบุ๋มที่เต้านมหรือไม่</td>
    <td class="text-center"><input type="radio" id="check4" name="check4" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check4" name="check4" value="1"><br>ใช่</td>
    <td class="text-center">
    <select class="form-control" id="breast4" name="breast4" disabled>
            <option value="">ระบุ</option>
            <option value="l">ซ้าย</option>
            <option value="r">ขวา</option>
            <option value="d">ทั้งสองข้าง</option>
        </select> 
    </td>
</tr>
<tr>
    <td>5.คลำด้วยมือตามขั้นตอนต่อไปนี้ ท่านคิดว่ามีสิ่งผิดปกติหรือไม่
    <br>
    <span>-นอนหงายในท่าสบายสอดผ้าขนหนูม้วนใต้ไหล่ข้างที่จะตรวจโดยเอาแขนตั้งฉากกับไหล่</span>
    <br>
    <span>-ใช้กึ่งกลางตอนบนของ 3 นิ้ว กดเป็นวงกลม ขนาดเท่าเหรียญสิบบาท</span>
    <br>
    <span>-กด 3 ระดับ เบา กลาง หนัก เคลื่อนนิ้วให้ทั่ว เต้านมโดยไม่ยกนิ้ว</span>
    <br>
    <span>-คลำจากบริเวณใต้ราวนมจนถึงกระดูก ไห ปลาร้าในแนวขึ้นลงจนทั่วบริเวณเต้านม ถึง บริเวณใต้ท้องเเขน</span>
    
    </td>
    <td class="text-center"><input type="radio" id="check5" name="check5" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check5" name="check5" value="1"><br>ใช่</td>
    <td class="text-center">
    <select class="form-control" id="breast5" name="breast5" disabled>
            <option value="">ระบุ</option>
            <option value="l">ซ้าย</option>
            <option value="r">ขวา</option>
            <option value="d">ทั้งสองข้าง</option>
        </select> 
    </td>
</tr>
<tr>
    <td colspan="4"><span class="text-danger">หมายเหตุ : ถ้าพบว่าผิดปกติ ให้ไปปรึกษาเจ้าหน้าที่ ที่ โรงพยาบาลส่งเสริมสุขภาพตำบล หรือ โรงพยาบาล. ใกล้บ้าน</span></td>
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
    $('input:radio[name="check1"]').change(function() {
       var check1 = $('input:radio[name=check1]:checked').val();
        if (check1 == '1') {
            $('#breast1').prop('disabled', false); 
        } else {
            $('#breast1').prop('disabled', true);
        }
    });

    $('input:radio[name="check2"]').change(function() {
       var check2 = $('input:radio[name=check2]:checked').val();
        if (check2 == '1') {
            $('#breast2').prop('disabled', false); 
        } else {
            $('#breast2').prop('disabled', true);
        }
    });

    $('input:radio[name="check3"]').change(function() {
       var check3 = $('input:radio[name=check3]:checked').val();
        if (check3 == '1') {
            $('#breast3').prop('disabled', false); 
        } else {
            $('#breast3').prop('disabled', true);
        }
    });

    $('input:radio[name="check4"]').change(function() {
       var check4 = $('input:radio[name=check4]:checked').val();
        if (check4 == '1') {
            $('#breast4').prop('disabled', false); 
        } else {
            $('#breast4').prop('disabled', true);
        }
    });

    $('input:radio[name="check5"]').change(function() {
       var check5 = $('input:radio[name=check5]:checked').val();
        if (check5 == '1') {
            $('#breast5').prop('disabled', false); 
        } else {
            $('#breast5').prop('disabled', true);
        }
    });

});



$('#btnSaveCheck').click(function(e){
        e.preventDefault();


        var check1 = $('input:radio[name=check1]:checked').val();
        var check2 = $('input:radio[name=check2]:checked').val();
        var check3 = $('input:radio[name=check3]:checked').val();
        var check4 = $('input:radio[name=check4]:checked').val();
        var check5 = $('input:radio[name=check5]:checked').val();

        
    
        if ($('#cid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเลขบัตรประชาชน',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else  if(check1===undefined || check2===undefined || check3===undefined || check4===undefined || check5===undefined){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาตอบให้ครบทุกข้อ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else if(check1== '1' && $('#breast1').val().length == "" ){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเต้านมที่ผิดปกติ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else if(check2== '1' && $('#breast2').val().length == "" ){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเต้านมที่ผิดปกติ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else if(check3== '1' && $('#breast3').val().length == "" ){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเต้านมที่ผิดปกติ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else if(check1== '4' && $('#breast4').val().length == "" ){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเต้านมที่ผิดปกติ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else if(check5== '1' && $('#breast5').val().length == "" ){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเต้านมที่ผิดปกติ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else{
        var cid = $("#cid").val();
        var checkdate = $("#checkdate").val();
       

        var lineid = $("#lineid").val();
        var linename = $("#linename").val();
        var lineprofile = $("#lineprofile").val();
        var linetoken = $("#linetoken").val();
        var lineutouid = $("#lineutouid").val();
        var lineroomid = $("#lineroomid").val();
        var linegroupid = $("#linegroupid").val();

        var breast1 = $("#breast1").val();
        var breast2 = $("#breast2").val();
        var breast3 = $("#breast3").val();
        var breast4 = $("#breast4").val();
        var breast5 = $("#breast5").val();

        $.ajax({


            type: "POST",
            url: "core/risk-myself-save-data.php",
            dataType: "json",
            data: {
                lineid:lineid,cid:cid
                ,checkdate:checkdate
                ,check1:check1,breast1:breast1
                ,check2:check2,breast2:breast2
                ,check3:check3,breast3:breast3
                ,check4:check4,breast4:breast4
                ,check5:check5,breast5:breast5
                },
            
            success: function(data) {

              //console.log(data.message);
                
              if (data.code == "200") {
                //swal("ลงทะเบียนเรียบร้อยแล้ว")
if(data.msg == "risk"){


    Swal.fire({
                icon: 'error',
                title: 'พบอาการผิดปกติ',
                text: 'กรุณาปรึกษาเจ้าหน้าที่ ที่โรงพยาบาลส่งเสริมสุขภาพตำบลหรือโรงพยาบาลใกล้บ้าน',
                showConfirmButton: false,
  //timer: 1500,
                footer: '<a href = "index.php">กลับหน้าหลัก</a>'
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
    