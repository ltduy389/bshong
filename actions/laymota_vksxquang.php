<?php
    spl_autoload_register(function ($TenLop) {
    $file = '../classes/' . $TenLop. '.php';
    if (is_readable($file))
    {
        require_once($file);
    }
        else
            trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
    });

       
	$mavks = trim($_POST['mavks']);
	$vks= new pk_vungkhaosatxquang();
	$str = $vks->LayDanhSach($mavks,'','');
	$array = array();

	if(isset($str[0]['ketluan']) && $str[0]['ketluan'] != null) $array['ketluan'] = $str[0]['ketluan']; else $array['ketluan'] ='';
	if(isset($str[0]['motavks']) && $str[0]['motavks'] != null) $array['mota'] = $str[0]['motavks']; else $array['mota'] ='';
	echo json_encode($array);
        
      
    
?>