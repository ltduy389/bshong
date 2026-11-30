<?php 
	ob_start();
	session_start();

	spl_autoload_register(function ($TenLop) {
		$file = 'classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
    require_once('function.php');
    $hashleo = new hashleo();
	if(isset($_POST["_color"])) $color =  $_POST["_color"]; else $color = "dadminLEODUYduy123";
	if($color != ''){
		echo base64_encode($color);
	}else echo '';
	
?>

