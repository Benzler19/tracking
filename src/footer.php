<footer class="footer text-center">
     ©2021 <a href="#" target="_blank">อบจ.นครราชสีมา</a> <!--| Made with <i class="fas fa-heart text-danger"></i><a href="#" target="_blank"> TTW--></a> 
</footer>


<script>
$(document).ready(function () {
    'use strict';
    visitor_tracking();
}); 
function visitor_tracking(){

     var syst = 'project';
     var p = '<?php echo $p;?>';

           $.ajax({
                type: "POST",
                url: "src/visitor-tracking.php",
                //dataType: "json",
                // data: data,
                // processData: false,
                // contentType: false,
                data: {syst:syst,p:p},
                success: function(data) {
                    //console.log('xxxx');
                    // $("#rpt_preview").empty();
                    // $("#rpt_preview").append(data);
                } // success
        });

}
</script>