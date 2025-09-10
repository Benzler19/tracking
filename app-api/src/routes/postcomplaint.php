<?php
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;



// $app->post('/api/projectperpage', function( Request $request, Response $response){

//     // ค่าสำหรับ method post
//     // $username = $request->getParam('username');
//     // $password = $request->getParam('password');

//     // // echo $username.$password;

//     $page = (isset($_GET['page']) && $_GET['page'] > 0) ? $_GET['page'] : 1;
//     $limit = isset($_GET['limit']) ? $_GET['limit'] : 10;

//     $countsql = "SELECT COUNT(*) as COUNT FROM project";
//     $datasql = "SELECT * FROM project LIMIT :limit OFFSET :offset";

//     $input=array();
//     $data = getData ($countsql, $datasql, $page, $limit, $input);
    
//     // echo $data;
//     return $response->withStatus(200)
//       ->withHeader('Content-Type', 'application/json')
//       ->write($data);

    
 
// });


$app->post('/api/postcomplaint', function (Request $request, Response $response){

    $_input = $request->getParsedBody();

    $_orgid = 1;
    $_flag = 1;
    $_status = 1;
    $_datenow = date("Y-m-d H:i:s");
    $_data_1 = $_input['fname'];
    $_data_2 = $_input['telephone'];
    $_data_3 = $_input['cid'];
    $_data_4 = $_input['title'];
    $_data_5 = $_input['detail'];
    $_data_6 = $_input['latitude'];
    if($_data_6 == ""){
        $_data_6 = 0.000000;
    }
    $_data_7 = $_input['longitude'];
    if($_data_7 == ""){
        $_data_7 = 0.000000;
    }
    
    $_data_8 = $_input['img'];

    // SAVE image base64 to png
    // $img = str_replace('data:image/png;base64,', '', $img);
	// $img = str_replace(' ', '+', $img);
	// $data = base64_decode($img);
	// $file = UPLOAD_DIR . uniqid() . '.png';
	// $success = file_put_contents($file, $data);

    $rsp = array();

    if(!empty($_data_1 && !empty($_data_2))){

  

        $db = new db();
        $db = $db->connect();
   
        $query = "INSERT INTO complaint (org_id,complaint_title,complaint_username,complaint_cid,complaint_telephone,complaint_detail,latitude,longitude,flag,add_date,complaint_status) VALUES (?,?,?,?,?,?,?,?,?,?,?)"; 
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_orgid, PDO::PARAM_STR);
        $stmt->bindParam(2, $_data_4, PDO::PARAM_STR);
        $stmt->bindParam(3, $_data_1, PDO::PARAM_STR);
        $stmt->bindParam(4, $_data_3, PDO::PARAM_STR);
        $stmt->bindParam(5, $_data_2, PDO::PARAM_STR);
        $stmt->bindParam(6, $_data_5, PDO::PARAM_STR);
        $stmt->bindParam(7, $_data_6, PDO::PARAM_STR);
        $stmt->bindParam(8, $_data_7, PDO::PARAM_STR);
        $stmt->bindParam(9, $_flag, PDO::PARAM_STR);
        $stmt->bindParam(10, $_datenow, PDO::PARAM_STR);
        $stmt->bindParam(11, $_status, PDO::PARAM_STR);
        $stmt->execute();
        $lastid = $db->lastInsertId(); // last inserted ID

        $query = "INSERT INTO complaint_images (complaint_id,file_data,flag,add_date) VALUES (?,?,?,?)"; 
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $lastid, PDO::PARAM_STR);
        $stmt->bindParam(2, $_data_8);
        $stmt->bindParam(3, $_flag, PDO::PARAM_STR);
        $stmt->bindParam(4, $_datenow, PDO::PARAM_STR);
        $stmt->execute();



        $rsp["error"] = false;
        $rsp['message'] = "success";

          return $response->withStatus(200)
        ->withHeader('Content-Type', 'application/json')
        ->withHeader('Access-Control-Allow-Origin', '*.*')
        ->write(json_encode($rsp));


    }else{

        $rsp["error"] = false;
        $rsp['message'] = "error" ;

            return $response->withStatus(404)
        ->withHeader('Content-Type', 'application/json')
        ->withHeader('Access-Control-Allow-Origin', '*.*')
        ->write(json_encode($rsp));

    }

    
});