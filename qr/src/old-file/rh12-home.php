<?php

$query = "SELECT * FROM api_geolocation_users ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_user = $stmt->rowCount();

?>
<h4 class="text-danger">TO BE NUMBER ONE - เป็นหนึ่งโดยไม่พึ่งยาเสพติด</h4>
<hr />
<div class="row">
                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-users text-success"></i> จำนวนสมาชิก</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> <?php //echo $count_user;?>0</h2>
                                    <span class="text-muted">ชาย 0 | หญิง 0</span>
                                </div>
                                
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-building-o text-info"></i> จำนวนชมรม</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> 0</h2>
                                    <span class="text-muted">ชมรม</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->

                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-heartbeat text-danger"></i> จำนวนศูนย์เพื่อนใจ</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> 0</h2>
                                    <span class="text-muted">ศูนย์</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->

                    <!-- Column -->
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-block">
                                <h3 class="card-title"><i class="fa fa-star text-warning"></i> TO BE 1 IDOL</h3>
                                <div class="text-right">
                                    <h2 class="font-light m-b-0"> 0</h2>
                                    <span class="text-muted">คน</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->


                </div>
                <!-- Row -->

<h4 class="text-info">ภาพกิจกรรมและประชาสัมพันธ์</h4>
<hr />
                <!-- Row -->
                <div class="row">

                </div>
                <!-- Row -->