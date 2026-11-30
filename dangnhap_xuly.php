<?php    
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $d = strtotime("+0 Minutes");
    $time_dx = date("Y-m-d H:i:s", $d);
    if(!isset($_SESSION))
    {
        ob_start();
        session_start();
    }
    spl_autoload_register(function ($TenLop) {
        $file = 'classes/' . $TenLop. '.php';
        if (is_readable($file))
        {
            require_once($file);
        }
        else
            trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
    });
    if(isset($_POST['_user'])) $user = $_POST['_user']; else $user = "";
    if(isset($_POST['_pass'])) $pass = $_POST['_pass']; else $pass = "";
	$value = '';
    if($user != '' && $pass != ''){ 

		$service = new dataservice();
		$sql = "SELECT * FROM  pk_nguoidung WHERE manguoidung='".$user."' ";
		$data = $service->ExecuteQuery($sql);
		$ndata = $data == false ? 0:count($data);
		if($ndata>0){
			//$_SESSION["makho_phongthuchien_sa"] = $dmakho[0]['makho'];
			$data_dangnhap = base64_decode($data[0]['matkhau']);
			$array_dangnhap = explode('LEODUY',$data_dangnhap);
			if($pass == $array_dangnhap[1]){
				$_SESSION["manguoidung_pkdk"] = $data[0]['manguoidung'];	
				$_SESSION["tennguoidung_pkdk"] = $data[0]['tennguoidung'];
			}else $value = 'Sai mật khẫu, vui lòng kiểm tra lại !';
			
		}else{
			$value = 'Tên đăng nhập không tồn tại !';
		}
    }else $value = 'Tên đăng nhập hoặc mật khẫu không được để trống !';
	
   echo $value;
?>