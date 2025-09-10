<?php
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$conditons = " a.`status` != 'delete' AND a.article_id = '$id' ";
$stmt_articles = $conn->prepare ("SELECT a.article_id, a.user_id, a.categ_id, a.title, a.slug, a.content, a.date_added, a.image, a.hits, a.status ,a.priority,ac.categ_id AS gr_catg
FROM articles a 
LEFT JOIN articles_categ ac ON a.article_id = ac.article_id 
WHERE  $conditons GROUP BY a.article_id  ORDER BY a.article_id DESC ");
$stmt_articles->execute();	

    $row = $stmt_articles->fetch(PDO::FETCH_ASSOC);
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

<!-- Row -->
<div class="row">
                    <!-- Column -->
                    <div class="col-lg-5 col-xlg-3 col-md-5">
                    <div class="card">
                            
                            <?php if($image != ""){?>
                                              
                                                
                                              <img class="card-img-top img-responsive" src="<?php echo ADMIN_URL?>/uploads/small/<?php echo $image;?>" alt="Card">


                                              <?php }else{?>
                                        
                                              <img class="card-img-top img-responsive" src="img/pic-demo-1.jpg" alt="Card">
                                              <?php } ?>
                            <div class="card-block">
                                <ul class="list-inline font-14">
                                    <li class="p-l-0"><?php echo $date_added;?></li>
                                    <li><a href="javascript:void(0)" class="link"><?php echo $hits;?> อ่าน</a></li>
                                </ul>
                               
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="col-lg-7 col-xlg-9 col-md-7">
                        <div class="card">
                            <div class="card-block">
                                <h5><?php echo $title;?></h5>
                                <hr>
                                <p><?php echo $content;?></p>
<hr>
<div class="col-lg-12">
                                            <a href="#" class="btn btn-success" onClick="history.go(-1); return false;" ><i class="fa fa-chevron-left  m-r-5"></i></a>
                                            <a href="#" class="btn btn-info" ><i class="fa fa-external-link-square  m-r-5"></i>แชร์</a>
                                        </div>

                            </div>
                            
                        </div>

                        
                    </div>
                    <!-- Column -->
                </div>
                <!-- Row -->

<!-- Row -->
<div class="row">


                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-block">
                                <select class="custom-select pull-right">
                                <option selected>ทั้งหมด</option>
                                    <option >ข่าวประชาสัมพันธ์</option>
                                    <option value="1">ภาพกิจกรรม</option>
                                    <option value="2">ประกวด</option>
                                   
                                </select>
                                <h4 class="card-title">ข่าวทั้งหมด</h4>

                                <?php 
                $conditons = " a.`status` != 'delete' ";
                $stmt_articles = $conn->prepare ("SELECT a.article_id, a.user_id, a.categ_id, a.title, a.slug, a.content, a.date_added, a.image, a.hits, a.status ,a.priority,ac.categ_id AS gr_catg
                FROM articles a 
                LEFT JOIN articles_categ ac ON a.article_id = ac.article_id 
                WHERE  $conditons GROUP BY a.article_id  ORDER BY a.article_id DESC ");
                $stmt_articles->execute();	

					
                        ?>

                                <div class="table-responsive m-t-40">
                                    <table class="table stylish-table">
                                        <thead>
                                            <tr>
                                                <th colspan="2">หัวข้อข่าว</th>
                                                <th>หมวดหมู่</th>
                                                <th>วันที่</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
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
                                        <tr class="">
                                                <td width="60"><span class="">
                                                
                                                    <?php if($image != ""){?>
                                                     <img class="" src="<?php echo ADMIN_URL?>/uploads/small/<?php echo $image;?>" alt="Card" width="50">
                                                        <?php }else{?>
                                                    
                                                        <img class="" src="img/pic-demo-1.jpg" alt="Card" width="50">
                                                        <?php } ?>
                                                
                                                
                                                </span></td>
                                                <td>
                                                    <h6 ><a href="news.php?id=<?php echo $article_id;?>" class="text-primary"><?php echo $title;?></a></h6></td>
                                                <td></td>
                                                <td></td>
                                            </tr>

                                            <?php 
					} // end while
                    ?>
                    
                                            
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Row -->