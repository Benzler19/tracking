<?php

$query = "SELECT * FROM member m WHERE m.province = '$prov'  ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_user = $stmt->rowCount();


$query = "SELECT * FROM club m WHERE m.club_changwat = '$prov'  ";
$stmt = $conn->prepare($query);
$stmt->execute();
$count_club = $stmt->rowCount();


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
                                    <h2 class="font-light m-b-0"> <?php echo $count_user;?></h2>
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
                                    <h2 class="font-light m-b-0"> <?php echo $count_club;?></h2>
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

                <?php 
                $conditons = " a.`status` != 'delete' ";
                $stmt_articles = $conn->prepare ("SELECT a.article_id, a.user_id, a.categ_id, a.title, a.slug, a.content, a.date_added, a.image, a.hits, a.status ,a.priority,ac.categ_id AS gr_catg
                FROM articles a 
                LEFT JOIN articles_categ ac ON a.article_id = ac.article_id 
                WHERE  $conditons GROUP BY a.article_id  ORDER BY a.article_id DESC LIMIT 6");
                $stmt_articles->execute();	

					while ($row = $stmt_articles->fetch(PDO::FETCH_ASSOC))
					{
						$article_id = $row['article_id'];
						$user_id = $row['user_id'];												
						$categ_id = $row['categ_id'];												
						$title = stripslashes($row['title']);
						$slug = $row['slug'];						
						$content = strip_tags(html_entity_decode(stripslashes($row['content'])));
						$date_added = $row['date_added'];
						$image = $row['image'];
						$hits = $row['hits'];
						$status = $row['status'];
						$priority = $row['priority'];					
						$content_short = substr($content, 0, 400);
						

						// author details
						$stmt_author = $conn->prepare ("SELECT name FROM users WHERE user_id = ? LIMIT 1");
						$stmt_author->execute([$user_id]);
						$row = $stmt_author->fetch(PDO::FETCH_ASSOC);
						$author_name = stripslashes($row['name']);
                        ?>
                        

                    <!-- Column -->
                    <div class="col-lg-4">
                        <div class="card">
                        <?php if($image != ""){?>
                                              
                                                
                                                <img class="card-img-top img-responsive" src="<?php echo ADMIN_URL?>/uploads/small/<?php echo $image;?>" alt="Card" style="width: 100%; height: 250px; object-fit: contain;">


												<?php }else{?>
                                          
                                                <img class="card-img-top img-responsive" src="img/pic-demo-1.jpg" alt="Card">
                                                <?php } ?>
                                                

                            
                            <div class="card-block">
                                <ul class="list-inline font-14">
                                    <li class="p-l-0"><?php echo $date_added;?></li>
                                    <li><a href="javascript:void(0)" class="link"><?php echo $hits;?> อ่าน</a></li>
                                </ul>
                                <h5 class=" text-primary"><a href="news.php?id=<?php echo $article_id;?>"> <?php echo $title;?></a></h5>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->

                    <?php 
					} // end while
					?>
                   
           
                </div>
                <!-- Row -->