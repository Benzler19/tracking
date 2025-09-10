<?php session_start();

//require_once("condb/conndb.inc.php");
//require_once("func/func.inc.php");

include_once "config/config.php";
include_once "config/database.php";
include_once "core/functions.php";

$pagenum = filter_input(INPUT_GET, 'pagenum', FILTER_SANITIZE_NUMBER_INT);

?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ระบบบริหารงานโครงการ อบจ.นครราชสีมา">
    <meta name="author" content="ระบบบริหารงานโครงการ อบจ.นครราชสีมา">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicon.ico">
    <title>ระบบบริหารงานโครงการ อบจ.นครราชสีมา (Korat-POA Project Tracking)</title>
    <link rel="canonical" href=""/>
	<link rel="image_src" href=""/>
  
		<!-- facebook tag -->
		<meta property="og:title" content="ระบบบริหารงานโครงการ อบจ.นครราชสีมา">
	    <meta property="og:site_name" content="">
		<meta property="fb:app_id" content="" />
	    <meta property="og:description" content="ระบบบริหารงานโครงการ อบจ.นครราชสีมา">
	    <meta property="og:type" content="article">
	    <meta property="og:image" content="">
	    <meta property="og:url" content="">
		<meta property="og:image:width" content="470"/>
		<meta property="og:image:height" content="246"/>
	<!--<meta property="fb:admins" content="639717687">-->
   
    <!-- Bootstrap Core CSS -->
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
    <link href="css/colors/pink.css" id="theme" rel="stylesheet">
    <!--date picker-->
    <link href="css/datepicker.css" rel="stylesheet" media="screen">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!--<script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="js/jquery-1.10.2.min.js"></script>-->
    
    <!-- datepicker -->
    <!--<link rel="stylesheet" href="plugins/datepicker/datepicker3.css">-->
    <!--<link rel="stylesheet" href="css/jquery.datetimepicker.css">-->
    <!-- DataTables -->    
    <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css"> 

    <!-- Placed at the end of the document so the pages load faster -->
    <script src="//getbootstrap.com/2.3.2/assets/js/jquery.js"></script>
    <script src="//getbootstrap.com/2.3.2/assets/js/google-code-prettify/prettify.js"></script>

    <!-- Datepicker Thai -->
    <script src="js/bootstrap-datepicker.js"></script>
    <script src="js/bootstrap-datepicker-thai.js"></script>
    <script src="js/locales/bootstrap-datepicker.th.js"></script>

    <script src="https://kit.fontawesome.com/cbf89b2c6a.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>

    
</head>

<!--<body class="fix-header fix-sidebar card-no-border">-->
<body class="fix-sidebar card-no-border">
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
       <?php
       require_once("src/header.php");
       ?>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar">
        <?php
       require_once("src/left-sidebar.php");
       ?>
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Bread crumb and right sidebar toggle -->
                <!-- ============================================================== -->
                
                <!-- ============================================================== -->
                <!-- End Bread crumb and right sidebar toggle -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
               
               <?php 
       //require_once("inc/breadcumb.php");
		$get_pages = (isset($_GET['p'])) ? $_GET['p'] : '';
		if($get_pages<>""){
			if(!file_exists("src/".$_GET["p"].".php")){								
				require_once("src/page404.php");
			}else{
				require_once("src/".$_GET["p"].".php");
			}
									
		}else{
            //require_once("src/rh12-home.php");
            require_once("src/main-menu.php");
			}	
		?>
		
              <?php
              // require_once("src/mainpage.php");
              // require_once("src/apm-form-add.php");
              ?>  
              <?php
              // require_once("src/clinic-link.php");
              ?>
                
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            
            <?php
		// Counter Pages
		//require_once("src/visitors_tracking.php");
		?>
            <!-- footer -->
            <!-- ============================================================== -->
            <?php
            require_once("src/footer.php");
            ?>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->

    <!--<script src="assets/plugins/jquery/jquery.min.js"></script>-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="assets/plugins/bootstrap/js/tether.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="js/sidebarmenu.js"></script>
    <!--stickey kit -->
    <script src="assets/plugins/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <!--Custom JavaScript -->
    <script src="js/custom.min.js"></script>
   <!-- <script src="plugins/jquery.datetimepicker.js"></script>-->

   <!-- JQUERY FORM -->
    <script type="text/javascript" src="js/jquery.form.min.js"></script>
   
    <!-- datepicker -->
    <!--<script src="plugins/datepicker/bootstrap-datepicker.js"></script>
    <script src="plugins/datepicker/locales/bootstrap-datepicker.th.js"></script>-->

   <!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>  -->
   <script src="js/jquery.datetimepicker.full.js"></script>
   <!-- DataTables -->
   <script src="plugins/datatables/jquery.dataTables.min.js"></script>
   <script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
   <script src="plugins/datatables/dataTables.fixedColumns.min.js"></script><!--  Add on DataTables -->
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!-- Flot Charts JavaScript -->
    <!--<script src="assets/plugins/flot/jquery.flot.js"></script>
    <script src="assets/plugins/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
    <script src="js/flot-data.js"></script>-->
    <!-- ============================================================== -->
    <!-- Style switcher -->
    <!-- ============================================================== -->
    <script src="assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>

    
</body>

</html>
