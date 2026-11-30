<?php
	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
	$macauhinh = $_POST['macauhinh'];
	$dophangiai = $_POST['phangiai'];
	$sql = ' UPDATE pk_cauinhnoisoi SET phangiai="'.$dophangiai.'" WHERE macauhinh="'.$macauhinh.'" ';
//	echo $sql;
	$service = new dataservice();
	return $service->ExecuteNonQuery($sql);	
	
?>