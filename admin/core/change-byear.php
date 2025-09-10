<?php session_start();

if (isset($_POST['list_byear_change'])) {
	
	
    $list_byear = $_POST['list_byear_change'];

    $_SESSION['budgetyear'] = $list_byear;
    

		?>
			<script type="text/javascript">    
					window.location = '../dashboard.php?act=byearchange';
			</script>	
<?php	
exit;	
}
?>