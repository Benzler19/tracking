<?php



$stmt_user_role = $conn->prepare("SELECT byear,byear_active FROM project_byear WHERE byear_active = '1'");
$stmt_user_role->execute();
$row = $stmt_user_role->fetch(PDO::FETCH_ASSOC);
$b_year_th = ($row['byear']+543); // ปีงบ
$b_year = $row['byear']; // ปีงบ

if($_SESSION['byear'] == ''){
	$b_year = $b_year;
	$b_year_th = $b_year_th;
}else{
	$b_year = $_SESSION['byear'];
	$b_year_th = ($_SESSION['byear']+543);
}



function date_saveto_db($date_param){
	if($date_param==""){
		$date_return = NULL;
	}else{
		$date_return = (substr($date_param,6,4)-543)."-".substr($date_param,3,2)."-".substr($date_param,0,2);
	}

	return $date_return;
}

function decimal_saveto_db($decimal_param){
	if($decimal_param==""){
		$decimal_return = NULL;
	}else{
		$decimal_return = $decimal_param;
	}
	return $decimal_return;
}

function date_db_2form($date_param){
	if($date_param==""){
		$date_return = NULL;
	}else{
		$date_return = substr($date_param,8,2)."/".substr($date_param,5,2)."/".(substr($date_param,0,4)+543);
	}

	return $date_return;
}

?>