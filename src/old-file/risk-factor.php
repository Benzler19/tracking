

<script src="https://d.line-scdn.net/liff/1.0/sdk.js"></script>

<h4 class="card-title text-primary">ประเมินกลุ่มเสี่ยงมะเร็งเต้านม(ด้วยตัวเอง)</h4>
<p><a href="#" class="btn btn-success"><i class="fa fa-check  m-r-5"></i>ด้วยตัวเอง</a> | 
<a href="https://liff.line.me/1654656528-yXM5W0P2" class="btn btn-info "><i class="fa fa-users  m-r-5"></i>สำหรับเจ้าหน้าที่</a></p>
<h5 class="card-title text-danger">วันที่ประเมิน <?php echo date_db_2form(date("Y-m-d"));?></h5>


<div class="row">
                                        <div class="col-sm-10 text-center">
                                            
                                        </div>
                                    </div>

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
        }else  if(check1===undefined || check2===undefined || check3===undefined || check4===undefined || check5===undefined || check6===undefined || check7===undefined){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาตอบให้ครบทุกข้อ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else {
        var cid = $("#cid").val();
        var checkdate = $("#checkdate").val();
       

        var lineid = $("#lineid").val();
        var linename = $("#linename").val();
        var lineprofile = $("#lineprofile").val();
        var linetoken = $("#linetoken").val();
        var lineutouid = $("#lineutouid").val();
        var lineroomid = $("#lineroomid").val();
        var linegroupid = $("#linegroupid").val();



        $.ajax({


            type: "POST",
            url: "core/risk-factor-save-data.php",
            dataType: "json",
            data: {
                lineid:lineid,cid:cid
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
    