<?php 
include_once "config/config.php";
echo $url_enc = filter_input(INPUT_GET, 'url_redirct', FILTER_SANITIZE_STRING);


header( "location: ".WEB_URL."?p=project-cer&projectid=".$url_enc );
exit(0);


?>