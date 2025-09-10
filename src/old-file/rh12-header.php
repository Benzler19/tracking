 <header class="topbar">
            <nav class="navbar top-navbar navbar-toggleable-sm navbar-light">
                <!-- ============================================================== -->
                <!-- Logo -->
                <!-- ============================================================== -->
                <div class="navbar-header">
                    <a class="navbar-brand" href="index.php">
                        <!-- Logo icon -->
                        <b>
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="img/logo-moph.png" alt="homepage" class="dark-logo" width="30" />
                            
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span style="font-size: 18px;">
                            <!-- dark Logo text -->
                            เขตสุขภาพที่ 12
                           <!-- <img src="../assets/images/logo-text.png" alt="homepage" class="dark-logo" />-->
                        </span>
                    </a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav mr-auto mt-md-0 ">
                        <!-- This is  -->
                        <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                        <li class="nav-item hidden-sm-down">
                          <!--<a class="nav-link " href="#"><i class="fa fa-stethoscope"></i> TO BE NUMBER ONE</a>-->
                        </li>
                    </ul>
                    <!-- ============================================================== -->
                    <!-- User profile and search -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav my-lg-0">
                         <?php
                         if($_SESSION['usrloginpass'] == '1'){?>

                         <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="img/guese-user.png" alt="user" class="profile-pic m-r-5" />คุณ<?php echo $_SESSION['usrfullname']; ?></a>
                        </li>

                         <?php }else{?>

                         <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-heartbeat"></i> TO BE NUMBER ONE <?php// if($_SESSION['login_pass'] == 1){ echo $_SESSION['login_personname']; } ?></a>
                        </li>

                         <?php }
                         ?>
                        
                    </ul>
                </div>
            </nav>
        </header>