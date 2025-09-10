

<script src="https://d.line-scdn.net/liff/1.0/sdk.js"></script>

<h4 class="card-title text-primary">แบบประเมินความเสี่ยงมะเร็งปากมดลูกและเยื่อบุโพรงมดลูก(ด้วยตัวเอง)</h4>
<p><a href="#" class="btn btn-success"><i class="fa fa-check  m-r-5"></i>ด้วยตัวเอง</a> | 
<a href="https://liff.line.me/1654656528-XJ9kJZqa" class="btn btn-info "><i class="fa fa-users  m-r-5"></i>สำหรับเจ้าหน้าที่</a></p>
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
    <th>ปัจจัยเสี่ยง</th>
    <th width="100px" class="text-center">ไม่ใช่</th>
    <th width="100px" class="text-center">ใช่</th>
</tr>
</thead>
<tbody>

<tr>
    <td>1.ไม่เคยตรวจมะเร็งปากมดลูก </td>
    <td class="text-center"><input type="radio" id="check1" name="check1" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check1" name="check1" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>2.มีประวัติเป็นโรคติดต่อทางเพศสัมพันธ์</td>
    <td class="text-center"><input type="radio" id="check2" name="check2" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check2" name="check2" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>3.มีเพศสัมพันธ์ตั้งแต่อายุยังน้อย หรือมีคู่นอนหลายคน </td>
    <td class="text-center"><input type="radio" id="check3" name="check3" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check3" name="check3" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>4.ทานยาคุมกำเนิดต่อเนื่องเป็นระยะเวลานาน</td>
    <td class="text-center"><input type="radio" id="check4" name="check4" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check4" name="check4" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>5.ประวัติมีบุตรยาก /แท้งบุตรง่าย
    </td>
    <td class="text-center"><input type="radio" id="check5" name="check5" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check5" name="check5" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>6.มีตกขาวผิดปกติหรือประจำเดือนมาไม่ปกติ ***
    </td>
    <td class="text-center"><input type="radio" id="check6" name="check6" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check6" name="check6" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>7.มีเลือดออกในระหว่างหรือหลังมีเพศสัมพันธ์***
    </td>
    <td class="text-center"><input type="radio" id="check7" name="check7" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check7" name="check7" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>8.ปวดเก็งท้องน้อยแบบถ่วงๆ หนักๆ ตื้อๆ***
    </td>
    <td class="text-center"><input type="radio" id="check8" name="check8" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check8" name="check8" value="1"><br>ใช่</td>
    
</tr>
<tr>
    <td>9.มีเลือดออกหลังวัยหมดประจำเดือน***
    </td>
    <td class="text-center"><input type="radio" id="check9" name="check9" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check9" name="check9" value="1"><br>ใช่</td>
</tr>

<tr>
    <td>10. 5 ปีที่ผ่านมาท่านไม่เคยตรวจมะเร็งปากมดลูก
    </td>
    <td class="text-center"><input type="radio" id="check10" name="check10" value="0"><br>ไม่ใช่</td>
    <td class="text-center"><input type="radio" id="check10" name="check10" value="1"><br>ใช่</td>
</tr>

<tr>
    <td>11. จากข้อ 10. ถ้าตอบไม่ใช่ ระบุ ตรวจครั้งสุดท้าย ปี พ.ศ.
    </td>
    <td class="text-center" colspan="2"><select class="form-control custom-select" name="check10_year" id="check10_year" disabled>
                                                        <option value="">ระบุ ปี</option>
                                             
                                                        <?php
                                                        $yearnow = date("Y");
                                                        for ($x = ($yearnow - 80); $x <= $yearnow; $x++) { 
                                                            $y = ($x + 543);
                                                            ?>
                                                            <option value="<?php echo $x;?>"><?php echo $y;?></option>
                                                          <?php }
                                                        
                                                        ?>
                                                        

                                                    </select></td>
</tr>

<tr>
    <td colspan="4"><span class="text-danger">หมายเหตุ : </span></td>
</tr>

</tbody>

<tfoot>

<tr>
    <td colspan="4">
                                    <div class="form-group">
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
    $('input:radio[name="check10"]').change(function() {
       var check1 = $('input:radio[name=check10]:checked').val();
        if (check1 == '0') {
            $('#check10_year').prop('disabled', false); 
        } else {
            $('#check10_year').prop('disabled', true);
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
        var check6 = $('input:radio[name=check6]:checked').val();
        var check7 = $('input:radio[name=check7]:checked').val();
        var check8 = $('input:radio[name=check8]:checked').val();
        var check9 = $('input:radio[name=check9]:checked').val();
        var check10 = $('input:radio[name=check10]:checked').val();
        
    
        if ($('#cid').val().length == ""){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุเลขบัตรประชาชน',
                    showConfirmButton: false,
                    timer: 1000
                    });
        }else  if(check1===undefined || check2===undefined || check3===undefined || check4===undefined || check5===undefined || check6===undefined || check7===undefined || check8===undefined || check9===undefined || check10===undefined){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาตอบให้ครบทุกข้อ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else if(check10== '0' && $('#check10_year').val().length == "" ){
                Swal.fire({
                    icon: 'error',
                    title: 'กรุณาระบุปีที่ตรวจ',
                    showConfirmButton: false,
                    timer: 1000
                    })
		
        }else{
        var cid = $("#cid").val();
        var checkdate = $("#checkdate").val();
        var check10_year = $("#check10_year").val();
       

        var lineid = $("#lineid").val();
        var linename = $("#linename").val();
        var lineprofile = $("#lineprofile").val();
        var linetoken = $("#linetoken").val();
        var lineutouid = $("#lineutouid").val();
        var lineroomid = $("#lineroomid").val();
        var linegroupid = $("#linegroupid").val();



        $.ajax({


            type: "POST",
            url: "core/cervix-check-save-data.php",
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
                ,check8:check8
                ,check9:check9
                ,check10:check10
                ,check10_year:check10_year
                },
            
            success: function(data) {

              //console.log(data.message);
                
              if (data.code == "200") {
                //swal("ลงทะเบียนเรียบร้อยแล้ว")
if(data.msg == "risk"){


    Swal.fire({
                icon: 'error',
                title: 'พบมีความเสี่ยง',
                text: 'ตอบว่าใช่เกิน 5 ข้อ  : พบว่า คุณอาจมีความเสี่ยงจากการไม่รู้ ด้วยการไม่ตรวจหามะเร็งปากมดลูกและเยื่อบุโพรงมดลูก ตอบว่าใช่ มากกว่า 5 -9 ข้อ : พบว่า คุณอาจมีความเสี่ยงมะเร็งปากมดลูกและเยื่อบุโพรงมดลูกแนะนำให้หมั่นเอาใจใส่ดูแลสุขภาพ และตรวจสุขภาพเป็นประจำทุกปี แต่ถ้าพบว่า ใช่ ในข้อ 6-9  คือมีอาการร่วมด้วย แนะนำให้รีบปรึกษา เจ้าหน้าที่และแพทย์ผู้เชี่ยวชาญด้านสูตินรีเวช',
                showConfirmButton: false,
  //timer: 1500,
                footer: '<a href = "index.php">กลับเมนูหลัก</a>'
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
    