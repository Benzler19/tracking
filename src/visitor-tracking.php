<?php session_start();
include_once "../config/config.php";
include_once "../config/database.php";

$syst = filter_input(INPUT_POST, 'syst', FILTER_SANITIZE_STRING);  // 
$p = filter_input(INPUT_POST, 'p', FILTER_SANITIZE_STRING);  // 
        
         $visitor_date = date("Y-m-d H:i:s");
         $visitor_session = session_id();
         $visitor_page = $p;
         $visitor_system = $syst;

        $sql = "INSERT INTO visitors_table (visitor_date,visitor_session,visitor_page,visitor_system) VALUES (?,?,?,?)";
        $stmt_data = $conn->prepare ($sql);
        $stmt_data->execute([$visitor_date,$visitor_session,$visitor_page,$visitor_system]);		


?>