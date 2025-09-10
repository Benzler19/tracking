<?php
session_start();
require_once 'core/config.php';
require_once ABSPATH.'/checklogin.php';
require_once ABSPATH.'/functions.php';

$page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_STRING);
$catg = filter_input(INPUT_GET, 'catg', FILTER_SANITIZE_STRING); // รหัสหมวดหมู่สินค้า
$pid = filter_input(INPUT_GET, 'pid', FILTER_SANITIZE_STRING); // รหัสสินค้า
if (!$page) {
    $page = 'main';
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="utf-8" />
    <title>Thai Akitech - E-Shoping Platform</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Thai Akitech - E-Shoping Platform" />
    <meta name="keywords" content="Thai Akitech - E-Shoping Platform" />
    <meta name="author" content="admin@teamtamweb.com" />
    <meta name="email" content="admin@teamtamweb.com" />
    <meta name="website" content="https://www.teamtamweb.com" />
    <meta name="Version" content="v1.0" />
    <!-- favicon -->
    <link rel="shortcut icon" href="images/favicon.ico">
    <?php include 'src/global-header.php'; ?>

</head>

<body>
    <!-- Loader -->
    <div id="preloader">
        <div id="status">
            <div class="spinner">
                <div class="double-bounce1"></div>
                <div class="double-bounce2"></div>
            </div>
        </div>
    </div>
    <!-- Loader -->

    <?php include 'src/top-nav.php'; ?>


    <?php
        //include("src/views/main.php");

                // ADMIN pages
                if (!file_exists('src/views/'.$page.'.php')) {
                    include 'src/views/404.php';
                } else {
                    switch ($page) {
                        case $page:
                            include 'src/views/'.$page.'.php';
                            break;

                        default:
                            include 'src/views/main.php';
                            break;
                    }
                }

        ?>

    <!-- End -->

    <?php
        include 'src/footer.php';
        ?>

    <!-- Back to top -->
    <a href="#" class="btn btn-icon btn-soft-primary back-to-top" style="margin-bottom: 70px;"><i data-feather="arrow-up" class="icons"></i></a>
    <!-- Back to top -->

    <?php include 'src/global-footer.php'; ?>


</body>
<!-- GetButton.io widget -->
<script type="text/javascript">
(function() {
    var options = {
        facebook: "100958361261347", // Facebook page ID
        call_to_action: "สอบถามเพิ่มเติม", // Call to action
        position: "right", // Position may be 'right' or 'left'
    };
    var proto = document.location.protocol,
        host = "getbutton.io",
        url = proto + "//static." + host;
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.src = url + '/widget-send-button/js/init.js';
    s.onload = function() {
        WhWidgetSendButton.init(host, proto, options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
})();
</script>
<!-- /GetButton.io widget -->

</html>