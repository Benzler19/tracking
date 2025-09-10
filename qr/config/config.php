<?php

if(!true){
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
}

if(!defined('ABSPATH')) define('ABSPATH', dirname(__FILE__)); 

if (!extension_loaded('pdo') ){
	exit('<strong>FATAL ERROR! This software requires PDO extension (PHP Data Objects).</strong> Please contact your hosting!<br /><br />Read more about <a href="http://php.net/manual/en/book.pdo.php" target="_blank">PHP PDO</a>');
}

// check for PHP version
if (version_compare(phpversion(), '5.5', '<')) {
	// php version isn't high enough
	$php_version = phpversion();		
	exit('Error! Your version of PHP ('.$php_version.') is very old. You need at least PHP 5.5.1 to be installed on your server!');
}


// define('ADMIN_URL', 'https://healthcare.skho.moph.go.th/dashboard'); // URL where admin is inslatted. Without ending slash
// define('WEB_URL', 'https://healthcare.skho.moph.go.th'); // URL where website is inslatted. Without ending slash
// define('DOMAIN_URL', 'https://healthcare.skho.moph.go.th');

