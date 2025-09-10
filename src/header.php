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
                            <img src="img/logo-pao.png" alt="homepage" class="dark-logo" width="30" />
                            
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span style="font-size: 18px;">
                            <!-- dark Logo text -->
                            อบจ.นครราชสีมา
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
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: 18px;"><i class="fas fa-tags"></i> ระบบบริหารงานโครงการ<?php 
                            //echo $_SESSION["province_code"];
                            // if($_SESSION['login_pass'] == 1){ echo $_SESSION['login_personname']; } ?></a>
                        </li>

                         <?php }
                         ?>
                        
                    </ul>
                </div>
            </nav>
        </header>



 <!-- Modal -->
 <div class="modal fade" id="ModalByear"  role="dialog" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="">เปลี่ยนปีแสดงข้อมูล</h4>
      </div>
      <div class="modal-body">

			
        <form role="form" action="src/change-byear.php" method="post">
       
			            <div class="form-group">
			              <label for="txt_username"><i class="fa fa-calendar"></i> เลือกปีงบประมาณ :</label>
                   
			              <select name="list_byear_change" id="list_byear_change" class="form-control">
                    <?php 

$stmt_user_role = $conn->prepare("SELECT byear FROM project_byear ");
$stmt_user_role->execute();
while ($row = $stmt_user_role->fetch(PDO::FETCH_ASSOC)) {
    $pyear = $row['byear']; // ปีงบ


            
                    


                    ?>
                    <option value="<?php echo $pyear;?>" <?php if($pyear == $b_year){echo "selected";}?>  ><?php echo ($pyear+543);?></option>

                    <?php
                    
                    }
                    
                    ?>


                    </select>
			            </div>
			            
			              <button type="submit" class="btn btn-danger btn-block" ><i class="fa fa-retweet"></i> เปลี่ยน</button>
			          </form>
			          
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> ยกเลิก</button>
      </div>
    </div>
  </div>
</div>
