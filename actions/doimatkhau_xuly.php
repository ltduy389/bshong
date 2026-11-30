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
        $file = '../classes/' . $TenLop. '.php';
        if (is_readable($file))
        {
            require_once($file);
        }
        else
            trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
    });
    if(isset($_POST['_user'])) $user = $_POST['_user']; else $user = "";
    if(isset($_POST['_pass_old'])) $pass_old = $_POST['_pass_old']; else $pass_old = "";
    if(isset($_POST['_pass_new'])) $pass_new = $_POST['_pass_new']; else $pass_new = "";
    if(isset($_POST['_pass_new_v1'])) $pass_new_v1 = $_POST['_pass_new_v1']; else $pass_new_v1 = "";
	$value = '';
    if($pass_old != ''){ 

		$service = new dataservice();
		$sql = "SELECT * FROM  pk_nguoidung WHERE manguoidung='".$user."' ";
		//echo $sql;
		$data = $service->ExecuteQuery($sql);
		$ndata = $data == false ? 0:count($data);
		if($ndata>0){
			//$_SESSION["makho_phongthuchien_sa"] = $dmakho[0]['makho'];
			$data_dangnhap = base64_decode($data[0]['matkhau']);
			$array_dangnhap = explode('LEODUY',$data_dangnhap);
			if($pass_old == $array_dangnhap[1]){
				if($pass_new != '' && $pass_new_v1 !=''){
					if($pass_new == $pass_new_v1){
							$sql1 = "UPDATE  pk_nguoidung SET matkhau='". base64_encode($user.'LEODUY'.$pass_new) ."' WHERE manguoidung='".$user."' ";
							$kq = $service->ExecuteNonQuery($sql1);
							if($kq) $value ='TRUE';
							else  $value ='FALSE';
					}else $value = 'Mật khẫu mới không trùng khớp với mật khẫu xác nhận !';
				}else  $value = 'Mật khẫu mới hoặc xác nhận mật khẫu mới không được để trống !';
			}else $value = 'Mật khẫu hiện tại không đúng !. Vui lòng kiểm tra lại ';
		}else{
			$value = 'Sai tên đăng nhập';
		}
    }else $value = 'Vui lòng nhập mật khẫu hiện tại trước !';
	
   echo $value;
?>