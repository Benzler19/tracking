<?php
include_once "config/config.php";
include_once "config/database.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>แจ้งข้อร้องเรียน</title>
    <script src="https://kit.fontawesome.com/cbf89b2c6a.js"></script>
    <!-- <script src="node_modules/jquery/dist/jquery.min.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
    <link rel="stylesheet" href="node_modules/bulma/css/bulma.min.css">
    <link rel="stylesheet" href="src/css/reg.css">
    <script src="node_modules/sweetalert/dist/sweetalert.min.js"></script>
    <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDqW1ctFsoPKm69118Q2_JnK30YrRGRTlM&region=TH&language=th" async defer></script> -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDqW1ctFsoPKm69118Q2_JnK30YrRGRTlM&region=TH&language=th&callback=initMap" async defer></script>
    <script type="text/javascript" src="webcamjs/webcam.min.js"></script>

    <style>
    .section {
        padding: 1rem 1.5rem;
    }

    .input {
        font-family: "Kanit", sans-serif;
    }

    .textarea {
        font-family: "Kanit", sans-serif;
    }

    .button {
        font-family: "Kanit", sans-serif;
    }

    #my_camera {
        width: 320px;
        height: 240px;
        border: 1px solid black;
    }
    </style>


</head>

<!-- <body onload="initMap()"> -->

<body>

    <div class="nav has-text-centered reg-h1">
        <div class="notification">
            <strong>แจ้งข้อร้องเรียน</strong>
        </div>
    </div>



    <main class="site-content">
        <section class="section">
            <div class="container">

                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">ชื่อ-สกุล</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <input class="input" type="text" id="name" placeholder="ชื่อ สกุล">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">เลขที่บัตรประชาชน</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <input class="input" type="text" id="cid" placeholder="เลขที่บัตรประชาชน">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">เบอร์โทร</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <input class="input" type="text" id="mobile" placeholder="เบอร์มือถือ">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">หัวข้อร้องเรียน</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <input class="input" type="text" id="subject" placeholder="หัวข้อร้องเรียน">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">รายละเอียด</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <textarea class="textarea" id="detail" placeholder="รายละเอียดข้อร้องเรียน" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">ภาพประกอบ</label>
                    </div>
                    <div class="field-body">
                        <div class="columns is-multiline is-vcentered is-mobile">
                            <div class="column">
                                <button onclick="take_snapshot()" class="button is-fullwidth is-success"><i class="fas fa-camera"></i></button>
                            </div>
                            <!-- <div class="column is-6">
                                <button class="button is-fullwidth is-success"><i class="fas fa-image"></i></button>
                            </div> -->
                        </div>
                    </div>

                    <div class="field-footer">
                        <div id="my_camera" style="display:none;"></div>
                        <div id="cam_rs"></div>
                    </div>
                </div>


                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">ตำแหน่งจุดแจ้งเหตุ</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <p class="control is-expanded">
                                <input class="input" type="text" id="tumbon" name="tumbon" placeholder="ตำบล" readonly>
                            </p>
                        </div>
                        <div class="field">
                            <p class="control is-expanded">
                                <input class="input" type="text" id="ampur" name="ampur" placeholder="อำเภอ" readonly>
                            </p>
                        </div>
                        <div class="field">
                            <p class="control is-expanded">
                                <input class="input" type="text" id="province" name="province" placeholder="จังหวัด" readonly>
                            </p>
                        </div>
                        <div class="field">
                            <p class="control is-expanded">
                                <input class="input" type="text" id="lat" name="lat" placeholder="LAT" readonly>
                            </p>
                        </div>
                        <div class="field">
                            <p class="control is-expanded">
                                <input class="input" type="text" id="lng" name="lng" placeholder="LNG" readonly>
                            </p>
                        </div>
                        <div class="field">
                            <p class="control is-expanded">
                                <input class="input" type="hidden" id="zoom" name="zoom" placeholder="ZOOM" readonly>
                            </p>
                        </div>
                    </div>
                    <div class="field-footer">
                        *สามารถเลื่อนหมุดเพื่อระบุตำแหน่งให้ถูกต้องได้
                    </div>
                </div>

                <div id='main' class="geo-map" style="height: 300px;width: 100%;"></div>


                <div class="field is-horizontal">
                    <div class="field-label">
                        <!-- Left empty for spacing -->
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <div class="buttons are-medium">
                                    <button class="button is-success is-fullwidth is-medium" onclick="save();">
                                        <i class="fas fa-upload"></i>&nbsp; ส่งข้อร้องเรียน
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>


    <!-- <div class="nav has-text-centered">
        <div class="notification">
            <p class="reg-h1">
                ออกแบบและพัฒนาโดย <a href="https://www.teamtamweb.com/">ทีมทำเว็บ</a>
            </p>
        </div>
    </div> -->

</body>

</html>

<script>
var map, infoWindow;

Webcam.set({
    width: 640,
    height: 480,
    image_format: 'png',
    jpeg_quality: 100,
    flip_horiz: false
});
// preload shutter audio clip
// var shutter = new Audio();
// shutter.autoplay = false;
// shutter.src = navigator.userAgent.match(/Firefox/) ? 'shutter.ogg' : 'shutter.mp3';

function take_snapshot() {
    Webcam.attach('#my_camera');
    // play sound effect
    // shutter.play();

    // take snapshot and get image data
    Webcam.snap(function(data_uri) {
        // display results in page
        document.getElementById('cam_rs').innerHTML =
            '<br><img id="imageprev" src="' + data_uri + '"/>';
    });

    // Webcam.reset();
}


function initMap() {

    var map = new google.maps.Map(document.getElementById('main'), {
        center: {
            lat: 14.971970,
            lng: 102.098619
        },
        zoom: 15,
    });

    infoWindow = new google.maps.InfoWindow();

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var pos = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            document.getElementById("lat").value = pos.lat;
            document.getElementById("lng").value = pos.lng;
            document.getElementById("zoom").value = map.getZoom();
            //เรียกใช้
            geocodeLatLng(pos.lat, pos.lng);

            // infoWindow.setPosition(pos);
            // infoWindow.setContent('พิกัดจุดเกิดเหตุ สามารถเลื่อนตำแหน่งได้');
            // infoWindow.open(map);

            var marker = new google.maps.Marker({
                map: map,
                draggable: true,
                animation: google.maps.Animation.DROP,
                position: pos,
            });

            marker.addListener('click', toggleBounce);
            map.addListener('zoom_changed', function() {
                document.getElementById("zoom").value = map.getZoom();
            });

            marker.addListener('dragend', function() {

                var new_Point = marker.getPosition();
                map.panTo(new_Point);
                document.getElementById("lat").value = new_Point.lat();
                document.getElementById("lng").value = new_Point.lng()
                document.getElementById("zoom").value = map.getZoom();
                geocodeLatLng(new_Point.lat(), new_Point.lng());
            });

            map.setCenter(pos);
        }, showError);

    } else {
        // Browser doesn't support Geolocation
        handleLocationError(false, infoWindow, map.getCenter());
        console.log('Browser does not support Geolocation')
    }


}

function showError(error) {
    switch (error.code) {
        case error.PERMISSION_DENIED:
            console.log("User denied the request for Geolocation.")
            swal({
                    title: "GPS ปิดอยู่?",
                    text: "กรุณาเปิดการใช้งาน GPS ด้วยครับ",
                    icon: 'warning',
                })
                .then((value) => {

                });
            break;
        case error.POSITION_UNAVAILABLE:
            console.log("Location information is unavailable.")
            break;
        case error.TIMEOUT:
            console.log("The request to get user location timed out.")
            break;
        case error.UNKNOWN_ERROR:
            console.log("An unknown error occurred.")
            break;
    }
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

function geocodeLatLng(glat, glng) {
    var lat = glat;
    var lng = glng;
    var latlng = {
        lat: parseFloat(lat),
        lng: parseFloat(lng)
    };
    var geocoder = new google.maps.Geocoder;
    geocoder.geocode({
        'location': latlng
    }, function(results, status) {
        if (status === 'OK') {
            if (results[1]) {

                var rs = results[1].formatted_address;

                var tmp = rs.split('ตำบล'); //this will output ["1234", "56789"]
                var tmp = tmp[1].split('อำเภอ');
                var tumbon_name = tmp[0];

                var tmp = rs.split('อำเภอ');
                var tmp = tmp[1].split(" ");
                var ampur_name = tmp[0];

                var province_name = tmp[1];

                document.getElementById("tumbon").value = tumbon_name;
                document.getElementById("ampur").value = ampur_name;
                document.getElementById("province").value = province_name;

            } else {
                window.alert('No results found');
            }
        } else {
            window.alert('Geocoder failed due to: ' + status);
        }
    });
}

function save() {
    var base64image = "";
    if (document.getElementById('imageprev')) {
        base64image = document.getElementById("imageprev").src;
    }

    // var base64image = document.getElementById("imageprev").src;
    // alert(base64image);

    if ($("#name").val() == "") {
        swal("บันทึกข้อมูลไม่ครบถ้วน!", "ชื่อ สกุล");
        return false;
    } else if ($("#cid").val() == "") {
        swal("บันทึกข้อมูลไม่ครบถ้วน!", "หมายเลขบัตรประชาชน");
        return false;
    } else if ($("#mobile").val() == "") {
        swal("บันทึกข้อมูลไม่ครบถ้วน!", "หมายเลขติดต่อกลับ");
        return false;
    } else if ($("#subject").val() == "") {
        swal("บันทึกข้อมูลไม่ครบถ้วน!", "หัวข้อเรื่องร้องเรียน");
        return false;
    } else if ($("#detail").val() == "") {
        swal("บันทึกข้อมูลไม่ครบถ้วน!", "รายละเอียดเรื่องร้องเรียน");
        return false;
    } else if (base64image == "") {
        swal("บันทึกข้อมูลไม่ครบถ้วน!", "ขาดภาพถ่าย");
        return false;
    } else if ($("#lat").val() == "" || $("#lng").val() == "") {
        swal("บันทึกข้อมูลไม่ครบถ้วน!", "ขาดพิกัดตำแหน่ง");
        return false;
    } else {




        // console.log("save");
        $.ajax({
            type: "POST",
            url: "upload.php",
            data: {
                fname: $("#name").val(),
                cid: $("#cid").val(),
                telephone: $("#mobile").val(),
                title: $("#subject").val(),
                detail: $("#detail").val(),
                latitude: $("#lat").val(),
                longitude: $("#lng").val(),
                img: base64image,
            },
            success: function(response) {
                console.log(response)
                if (!response.error) {
                    swal("ส่งเรื่องข้อร้องเรียน", "เรียบร้อยแล้ว");
                } else {
                    swal("ERROR1 : ", response.message);
                }

            },
            error: function(xhr, textStatus, error) {
                swal("ERROR2: ", xhr.statusText + textStatus + error);
                // console.log(xhr.statusText);
                // console.log(textStatus);
                // console.log(error);
            }
        });

    }

}
</script>