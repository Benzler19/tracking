<?php

define('DB_HOST', '43.229.134.24'); 
define('DB_PORT', 3306); 
define('DB_USER', 'koratpao_users');
define('DB_PASS', 'paodb2022**'); 
define('DB_NAME', 'koratpao_db');
define('DB_PREFIX', ''); 
define('DB_CHARSET', 'utf8'); 
define('DB_COLLATE', 'utf8_general_ci'); 

//---------------------------

$dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET.";port=".DB_PORT;
$opt = [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => false,
		PDO::ATTR_PERSISTENT => true,
];

try {	
	$conn = new PDO($dsn, DB_USER, DB_PASS, $opt);
}catch (PDOException $e) {
    print "Error! " . $e->getMessage() . "<br/>";
    die();
}

// $stmt = $conn->prepare("SELECT name, value FROM ".DB_PREFIX."settings");
// $stmt->execute();
// while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
// 	$name = $row['name']; 
// 	$value = $row['value']; 
// 	$name = $value;
// };
// $stmt->closeCursor();