<?php
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

/**
 * Get Art
 */
// create GET HTTP request
$app->get('/api/lookuptable/{tableName}', function( Request $request, Response $response){
    $tableName = $request->getAttribute('tableName');

    $lookupTables = array("cage", "cancno","cabogroup","cacontrol","caddresstype","capptype","ccdeath","cchronic","cclinic","ccmi51drg","ccmihosp","ccode506","ccomservice"
                        ,"cdrug24","chospital","cerror","cerror_new");

    if (!in_array($tableName, $lookupTables)) {
        echo '{"error": {"msg": "Access denied"}}';
    }else{
        $sql = "SELECT * FROM ".$tableName;
 
        try {
        // Get DB Object
        $db = new db();
    
        // connect to DB
        $db = $db->connect();
    
        // query
        $stmt = $db->query( $sql );
        $arts = $stmt->fetchAll( PDO::FETCH_OBJ );
        $db = null; // clear db object
    
        // print out the result as json format
        echo json_encode( $arts );    
            
        } catch( PDOException $e ) {
        // show error message as Json format
        echo '{"error": {"msg": ' . $e->getMessage() . '}';
        }
    }

    
});