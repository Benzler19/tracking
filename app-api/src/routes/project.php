<?php
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;


// create POST HTTP request

$app->get('/api/nametest/{userInput}', function  (\Slim\Http\Request $request, \Slim\Http\Response $response, $args) {
  $userName = $request->getAttribute('userInput');
  echo "Hello, $userName";
});


$app->get('/api/projectperpage', function( Request $request, Response $response){

    // ค่าสำหรับ method post
    // $username = $request->getParam('username');
    // $password = $request->getParam('password');

    // // echo $username.$password;

    $page = (isset($_GET['page']) && $_GET['page'] > 0) ? $_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? $_GET['limit'] : 10;

    $condition = " p.flag = '1' AND  p.project_byear = '2021' AND ( p.project_name != '' OR p.project_name IS NOT NULL) ";

    $countsql = "SELECT COUNT(*) as COUNT FROM project p WHERE $condition   ";
    $datasql = "SELECT p.project_id AS projectid,p.project_byear,p.project_name,p.project_place,p.road,p.ampur_name
    ,p.budget_approve,p.project_date,b.b_title,wt.w_title ,eg.exp_title,et.e_title 
        FROM project p 
        LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id
    WHERE $condition LIMIT :limit OFFSET :offset";

    $input=array();
    $data = getData ($countsql, $datasql, $page, $limit, $input);
    
    // echo $data;
    return $response->withStatus(200)
      ->withHeader('Content-Type', 'application/json')
      ->withHeader('Access-Control-Allow-Origin', '*.*')
      ->write($data);

    
 
});

// add by chip
// API ค้นหาโครงการตามชื่อ เรียงตามวันที่โครงการ
// Apr 19, 2021
$app->get('/api/searchprojectperpage', function( Request $request, Response $response){

  $page = (isset($_GET['page']) && $_GET['page'] > 0) ? $_GET['page'] : 1;
  $limit = isset($_GET['limit']) ? $_GET['limit'] : 10;
  $keyword = isset($_GET['s']) ? $_GET['s'] : 'ChipOK';

  $condition = " p.flag = '1' AND  p.project_byear = '2021' AND ( p.project_name != '' OR p.project_name IS NOT NULL) AND p.project_name LIKE '%$keyword%' ";
  $order = " ORDER BY p.project_date DESC ";

  $countsql = "SELECT COUNT(*) as COUNT FROM project p WHERE $condition   ";
  $datasql = "SELECT p.project_id AS projectid,p.project_byear,p.project_name,p.project_place,p.road,p.ampur_name
  ,p.budget_approve,p.project_date,b.b_title,wt.w_title ,eg.exp_title,et.e_title 
      FROM project p 
      LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
      LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
      LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id
      LEFT JOIN cbureau b ON p.bureau_id = b.b_id
  WHERE $condition $order LIMIT :limit OFFSET :offset";

  $input=array();
  $data = getData ($countsql, $datasql, $page, $limit, $input);
  
  // echo $data;
  return $response->withStatus(200)
    ->withHeader('Content-Type', 'application/json')
    ->withHeader('Access-Control-Allow-Origin', '*.*')
    ->write($data);

});


$app->get('/api/projectsum', function( Request $request, Response $response){

$condition = " p.flag = '1' AND  p.project_byear = '2021' AND ( p.project_name != '' OR p.project_name IS NOT NULL)  ";

$datasql = "SELECT COUNT(*) AS p_count ,SUM(p.budget_approve)  AS p_budget_approve
FROM project p
WHERE $condition ";

$db = new db();
$db = $db->connect();
$dataQuery = $db->prepare( $datasql );
$dataQuery->execute();

$data_arr=array();
while ($row = $dataQuery->fetch(PDO::FETCH_ASSOC)){
extract($row);
$data_item = array(
"projectcount" => $p_count,
"sumbudget" => $p_budget_approve
);
array_push($data_arr, $data_item);
}

// echo json_encode($data_arr);
return $response->withStatus(200)
      ->withHeader('Content-Type', 'application/json')
      ->withHeader('Access-Control-Allow-Origin', '*.*')
      ->write(json_encode($data_arr));
  

});


$app->get('/api/projectdetail', function( Request $request, Response $response){

  $projectid = $_GET['projectid'];
  if($projectid != ""){

  $condition = " p.flag = '1' AND  p.project_byear = '2021' AND ( p.project_name != '' OR p.project_name IS NOT NULL)  ";
  
  $datasql = "SELECT p.project_id,p.project_byear,p.project_name,p.project_place,p.road,tt.ampurname
    ,p.budget_approve,p.project_date,b.b_title,wt.w_title ,eg.exp_title,et.e_title 
        FROM project p 
        LEFT JOIN cwork_type wt ON p.worktype_id = wt.w_id
        LEFT JOIN cexpenses_group eg ON p.expenses_group  = eg.exp_id
        LEFT JOIN cexpenses_type et ON p.expenses_type  = et.e_id
        LEFT JOIN cbureau b ON p.bureau_id = b.b_id
        LEFT JOIN (SELECT pa.project_id,GROUP_CONCAT(a.ampurname ) ampurname
FROM project_ampur pa 
LEFT JOIN campur a ON CONCAT(pa.changwat,pa.ampur) = a.ampurcodefull
WHERE project_id = '$projectid')tt ON p.project_id = tt.project_id
    WHERE $condition  AND p.project_id = '$projectid' ";
  
  $db = new db();
  $db = $db->connect();
  $dataQuery = $db->prepare( $datasql );
  $dataQuery->execute();
  
  $data_arr=array();
  while ($row = $dataQuery->fetch(PDO::FETCH_ASSOC)){
  extract($row);
  $data_item = array(
  "project_name" => $project_name,
  "project_date" => date_db_2form($project_date),
  "project_place" => $project_place,
  "road" => $road,
  "ampur_name" => $ampurname,
  "b_title" => $b_title,
  "w_title" => $w_title,
  "exp_title" => $exp_title,
  "e_title" => $e_title,
  "budget_approve" => $budget_approve,
  "project_byear" => ($project_byear+543)
  );
  array_push($data_arr, $data_item);
  }
  
  // echo json_encode($data_arr);
  return $response->withStatus(200)
        ->withHeader('Content-Type', 'application/json')
        ->withHeader('Access-Control-Allow-Origin', '*.*')
        ->write(json_encode($data_item));

}else{

  return $response->withStatus(404)
        ->withHeader('Content-Type', 'application/json')
        ->withHeader('Access-Control-Allow-Origin', '*.*')
        ->write(json_encode($data_item));


}
    
  
  });


  $app->get('/api/projectaudit', function( Request $request, Response $response){

    $projectid = $_GET['projectid'];
    if($projectid != ""){
    $db = new db();
    $db = $db->connect();
    $array = $db->query("SELECT ps.status_numb,ps.status_date,s.sts_name
    FROM project_status ps 
    LEFT JOIN cproject_status s ON ps.status_id = s.sts_id
    WHERE ps.flag = '1' AND ps.project_id = '$projectid'  ORDER BY  ps.status_numb ASC ")->fetchAll(PDO::FETCH_ASSOC);
     $output = ['data' => $array];

    // echo json_encode($data_arr);
    return $response->withStatus(200)
          ->withHeader('Content-Type', 'application/json')
          ->withHeader('Access-Control-Allow-Origin', '*.*')
          ->write(json_encode($output));
  
  }else{
  
    return $response->withStatus(404)
          ->withHeader('Content-Type', 'application/json')
          ->withHeader('Access-Control-Allow-Origin', '*.*')
          ->write(json_encode($data_item));
  
  
  }
      
    
    });


    $app->get('/api/projectfiles', function( Request $request, Response $response){

      $projectid = $_GET['projectid'];
      if($projectid != ""){
      $db = new db();
      $db = $db->connect();
      $array = $db->query("SELECT ps.project_id,f.f_title,ps.file_oldname,CONCAT('https://project.koratpao.go.th/admin/uploads/purchase/',ps.file_name) AS file_url
      FROM project_files ps 
      LEFT JOIN cfiles_type f ON ps.file_type = f.f_code
      WHERE ps.flag = '1' AND ps.file_type IN ('tor','supplies','win','pricecenter','contract' )  AND  ps.project_id = '$projectid'   ")->fetchAll(PDO::FETCH_ASSOC);
       $output = ['data' => $array];
  
      // echo json_encode($data_arr);
      return $response->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('Access-Control-Allow-Origin', '*.*')
            ->write(json_encode($output));
    
    }else{
    
      return $response->withStatus(404)
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('Access-Control-Allow-Origin', '*.*')
            ->write(json_encode($data_item));
    
    
    }
        
      
      });