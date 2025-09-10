<?php
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

/**
 * Get Art
 */
// create GET HTTP request
// $app->get('/api/users', function( Request $request, Response $response){
//      $sql = "SELECT * FROM user";
 
//     try {
//       // Get DB Object
//       $db = new db();
  
//       // connect to DB
//       $db = $db->connect();
  
//       // query
//       $stmt = $db->query( $sql );
//       $arts = $stmt->fetchAll( PDO::FETCH_OBJ );
//       $db = null; // clear db object
  
//       // print out the result as json format
//       echo json_encode( $arts );    
        
//     } catch( PDOException $e ) {
//       // show error message as Json format
//       echo '{"error": {"msg": ' . $e->getMessage() . '}';
//     }
// });

// create POST HTTP request
$app->post('/api/user/login', function( Request $request, Response $response){

  $username = $request->getParam('username');
  $password = $request->getParam('password');
  
  if( $username == "" && $password == "" ){
    $res_data = array("status"=>"success", "msg"=>"Require Username and Password", "profile"=>"not found");
    return $response->withStatus(200)
        ->withHeader('Content-Type', 'application/json')
        ->write(json_encode($res_data));

  }else{

    try {
      $db = new db();
  
      $db = $db->connect();

      $sql9 = "SELECT * FROM sys_member WHERE username = '".$username."' and password = '".md5($password)."' AND status='yes'";
      $stmt = $db->prepare( $sql9 );
      $stmt->execute();
      $q = $stmt->rowCount();
      $row_profile = $stmt->fetchAll(PDO::FETCH_ASSOC); 
      
      if ($q == 1){
        //profile
        foreach($row_profile as $row){
          $member_id = $row['id'];
          $member_firstname = $row['firstname'];
          $member_lastname = $row['lastname'];
          $member_office = $row['officename'];
          $member_officename = $row['off_name'];
          $member_email = $row['email'];
          $member_phone = $row['mobile'];                 
      }
      

      //check admin
      $sql8 = "SELECT * FROM sys_admin WHERE username = '".$username."' and password = '".md5($password)."' and active = '1';";
      $query8 = $db->prepare($sql8);
      $query8->execute();
      $rows8 = $query8->fetchAll(PDO::FETCH_ASSOC);
      if($query8->rowCount() == 1){//if found
        foreach($rows8 as $data8){
          $admin_level = $data8['level'];
          $admin_dlevel = $data8['dlevel'];
        } 

      } else{
          $admin_level = 3;
          $admin_dlevel = 0;
      }

      $data = [
        'id'=>$member_id,
        'name' => $member_firstname,
        'lastname' => $member_lastname,
        'officeid' => $member_office,
        'officename' => $member_officename,
        'email'=> $member_email,
        'phone'=> $member_phone,
        'role_level'=>$admin_level,
        'role_pm_level'=>$admin_dlevel
    ];

        $res_data = array("status"=>"success", "msg"=>"logined", "profile"=>$data);
        

        return $response->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->write(json_encode($res_data));

      }else{

        $res_data = array("status"=>"success", "msg"=>"Username Or Password incorrect", "profile"=>"not found");
        return $response->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->write(json_encode($res_data));
        
      }
      
      
     
  
    } catch( PDOException $e ) {
      // return error message as Json format
      echo '{"error": {"msg": ' . $e->getMessage() . '}';
    }

  }
 
});