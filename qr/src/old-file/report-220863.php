<h4 class="card-title">สรุปผลการประเมินความเสียง</h4>
<hr>
<?php

$query = "SELECT * FROM member m WHERE m.flag = '1' ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_member = $stmt->rowCount(); // จำนวนสมาชิก


$query = "SELECT * FROM breast_risk r WHERE r.flag = '1' ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_breast_risk = $stmt->rowCount(); // จำนวนประเมิน

$query = "SELECT * FROM breast_risk r WHERE r.flag = '1' AND (r.risk1 = '1' OR r.risk2 = '1' OR r.risk3 = '1' OR r.risk4 = '1' OR r.risk5 = '1' ) ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_breast_risk_abnormal = $stmt->rowCount(); // ผิดปกติ

$query = "SELECT * FROM breast_risk r WHERE r.flag = '1' AND r.risk1 = '0' AND r.risk2 = '0' AND r.risk3 = '0' AND r.risk4 = '0' AND r.risk5 = '0'  ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_breast_risk_normal = $stmt->rowCount(); // ผิดปกติ


$query = "SELECT * FROM breast_risk_factor r WHERE r.flag = '1' ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_breast_risk_factor = $stmt->rowCount(); // จำนวนประเมิน

$query = "SELECT * FROM breast_risk_factor r WHERE r.flag = '1' AND (r.risk1 = '1' OR r.risk2 = '1' OR r.risk3 = '1' OR r.risk4 = '1' OR r.risk5 = '1' OR r.risk6 = '1' OR r.risk7 = '1' ) ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_breast_risk_factor_abnormal = $stmt->rowCount(); // ผิดปกติ

$query = "SELECT * FROM breast_risk_factor r WHERE r.flag = '1' AND r.risk1 = '0' AND r.risk2 = '0' AND r.risk3 = '0' AND r.risk4 = '0' AND r.risk5 = '0'  AND r.risk6 = '0' AND r.risk7 = '0' ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_breast_risk_factor_normal = $stmt->rowCount(); // ผิดปกติ

?>
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-female text-success"></i> จำนวนสมาชิก</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php echo $count_member;?></h2>
                                    <span class="text-muted">คน</span>
                                </div>
                                
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
</div>                    
<h4 class="card-title">สรุปผลการประเมินความเสียงด้วยตัวเอง</h4>
<hr>

<div class="row">
                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fas fa-chart-pie text-info"></i> จำนวนประเมิน</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php echo $count_breast_risk;?></h2>
                                    <span class="text-muted">ครั้ง</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->

                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-times text-danger"></i> ผิดปกติ</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php echo $count_breast_risk_abnormal;?></h2>
                                    <span class="text-muted">ครั้ง</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->

                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-check text-success"></i> ปกติ</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php echo $count_breast_risk_normal;?></h2>
                                    <span class="text-muted">ครั้ง</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->


                </div>
                <!-- Row -->


                <h4 class="card-title">สรุปผลการประเมินกลุ่มเสียง</h4>
<hr>

<div class="row">
                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fas fa-chart-pie text-info"></i> จำนวนประเมิน</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php echo $count_breast_risk_factor;?></h2>
                                    <span class="text-muted">ครั้ง</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->

                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-times text-danger"></i> เสี่ยง</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php echo $count_breast_risk_factor_abnormal;?></h2>
                                    <span class="text-muted">ครั้ง</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->

                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-check text-success"></i> ปกติ</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php echo $count_breast_risk_factor_normal;?></h2>
                                    <span class="text-muted">ครั้ง</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->


                </div>
                <!-- Row -->
    
    