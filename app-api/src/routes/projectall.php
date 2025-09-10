<?php
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

/**
 * Get Art
 */
// create GET HTTP request
$app->get('/api/projectall/{tableName}', function( Request $request, Response $response){
    $tableName = $request->getAttribute('tableName');

    $lookupTables = array("project");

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