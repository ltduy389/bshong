<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/23/2019 9:56:31 PM
	 */ 

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");

	/* POST */
	if(isset($_GET["term"])) $tenthuoc = $_GET["term"]; else $tenthuoc = "";
    $return_arr = array();
	/* LOAD */
	$dmthuoc = new dmthuoc();
	$dmthuoc->Set_tenthuoc($tenthuoc);
	$data_thuoc = $dmthuoc->LayDanhSach();
        $count = $data_thuoc == false ? 0 : count($data_thuoc);
        for($i = 0; $i < $count; $i++)
        {      
            $row_array['value_tenbietduoc'] = $data_thuoc[$i]['tenthuoc'] . ' (' . $data_thuoc[$i]['tengoc'] .' '. $data_thuoc[$i]['hamluong'].' ) ';
            $row_array['value_tengoc']      = $data_thuoc[$i]['tengoc'];
            $row_array['view']      = $data_thuoc[$i]['tenthuoc'];
            $row_array['id']        = $data_thuoc[$i]['mathuoc'];
            $row_array['donvi']     = $data_thuoc[$i]['donvi'];               
            $row_array['dongia']     = number_format($data_thuoc[$i]['dongia']);               
            array_push($return_arr,$row_array);
        }
        
        echo json_encode($return_arr);

?>
