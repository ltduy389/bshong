<?php
	if (isset($_POST['_loai']) && $_POST['_loai'] === 'khamnamkhoa') {
		$namkhoaAction = 'save';
		require __DIR__ . '/phieukham_namkhoa.php';
	}
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/29/2019 10:48:18 PM
	 */

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}
		else trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
	if(!isset($_SESSION)) { session_start(); }
	function doingaybang4($ngaydb){
		$arry1 = explode('/',$ngaydb);
	 return $arry1[2]."-".$arry1[1]."-".$arry1[0]." ".date('H:i:s');
	} 
	/**
	 * Post field 
	 */
	 require_once '../classes/qvDataLaravels.php';
if(isset($_POST["_mahs"])) $mahs = $_POST["_mahs"]; else $mahs = "";
if(isset($_POST['_loai'])) $loai = $_POST['_loai']; else $loai ='';
if ($mahs == '' || !in_array($loai, array('khamthai', 'khamphu', 'khamhiemmuon'), true)) {
	echo 'ERROR';
	exit;
}
if(isset($_POST['_khamtoanthan'])) $khamtoanthan = $_POST['_khamtoanthan']; else $khamtoanthan ='';
if(isset($_POST['_tongkhamkhac'])) $tongkhamkhac = $_POST['_tongkhamkhac']; else $tongkhamkhac ='';
if(isset($_POST['_phanphu'])) $phanphu = $_POST['_phanphu']; else $phanphu ='';
if(isset($_POST['_tuicung'])) $tuicung = $_POST['_tuicung']; else $tuicung ='';
if(isset($_POST['_khamphukhac'])) $khamphukhac = $_POST['_khamphukhac']; else $khamphukhac ='';
if(isset($_POST['_becaotucung'])) $becaotucung = $_POST['_becaotucung']; else $becaotucung ='';
if(isset($_POST['_timthai1'])) $timthai1 = $_POST['_timthai1']; else $timthai1 ='';
if(isset($_POST['_timthai2'])) $timthai2 = $_POST['_timthai2']; else $timthai2 ='';
if(isset($_POST['_cogo'])) $cogo = $_POST['_cogo']; else $cogo ='';
if(isset($_POST['_tongtrang'])) $tongtrang = $_POST['_tongtrang']; else $tongtrang ='';
if(isset($_POST['_tim'])) $tim = $_POST['_tim']; else $tim ='';
if(isset($_POST['_phoi'])) $phoi = $_POST['_phoi']; else $phoi ='';
if(isset($_POST['_bung'])) $bung = $_POST['_bung']; else $bung ='';
if(isset($_POST['_chieucaotucung'])) $chieucaotucung = $_POST['_chieucaotucung']; else $chieucaotucung ='';
if(isset($_POST['_amho'])) $amho = $_POST['_amho']; else $amho ='';
if(isset($_POST['_amdao'])) $amdao = $_POST['_amdao']; else $amdao ='';
if(isset($_POST['_cotucung'])) $cotucung = $_POST['_cotucung']; else $cotucung ='';
if(isset($_POST['_ngoithai'])) $ngoithai = $_POST['_ngoithai']; else $ngoithai ='';
if(isset($_POST['_oi'])) $oi = $_POST['_oi']; else $oi ='';
if(isset($_POST['_khungchau'])) $khungchau = $_POST['_khungchau']; else $khungchau ='';
if(isset($_POST['_yeutonguyco'])) $yeutonguyco = $_POST['_yeutonguyco']; else $yeutonguyco ='';
if(isset($_POST['_huongxutri'])) $huongxutri = $_POST['_huongxutri']; else $huongxutri ='';
if(isset($_POST['_toathuoc'])) $toathuoc = $_POST['_toathuoc']; else $toathuoc ='';
if(isset($_POST['_chidinh'])) $chidinh = $_POST['_chidinh']; else $chidinh ='';
if(isset($_POST['_taikham'])) $taikham = $_POST['_taikham']; else $taikham ='';
if(isset($_POST['_tuoithai'])) $tuoithai = $_POST['_tuoithai']; else $tuoithai ='';
if(isset($_POST['_ngaydusanh'])) $ngaydusanh = $_POST['_ngaydusanh']; else $ngaydusanh ='';
if(isset($_POST['_dando'])) $dando = $_POST['_dando']; else $dando ='';
if(isset($_POST['_tucung'])) $tucung = $_POST['_tucung']; else $tucung ='';


	$datapk = pkphieukhamphusan::where('mahs',$mahs)->first();
	if (isset($datapk->loai) && $datapk->loai === 'khamnamkhoa') {
		echo 'ERROR_CONFLICT';
		exit;
	}

	/**
	 * Set field 
	 */

	 $pk_hoso = new oppinc();
	 $pk_hoso->Set_tableName("pk_phieukhamphusan");
	 $pk_hoso->Set_tableNameKey("mahs");
	 $pk_hoso->Set_tableKey("HS");
	 $pk_hoso->Set_Field("mahs", $mahs);	
	 $pk_hoso->Set_Field('loai', $loai); 
	 $pk_hoso->Set_Field('khamtoanthan', $khamtoanthan); 
	 $pk_hoso->Set_Field('tongkhamkhac', $tongkhamkhac); 
	 $pk_hoso->Set_Field('phanphu', $phanphu); 
	 $pk_hoso->Set_Field('tuicung', $tuicung); 
	 $pk_hoso->Set_Field('khamphukhac', $khamphukhac); 
	 $pk_hoso->Set_Field('becaotucung', $becaotucung); 
	 $pk_hoso->Set_Field('timthai1', $timthai1); 
	 $pk_hoso->Set_Field('timthai2', $timthai2); 
	 $pk_hoso->Set_Field('cogo', $cogo); 
	 $pk_hoso->Set_Field('tongtrang', $tongtrang); 
	 $pk_hoso->Set_Field('tim', $tim); 
	 $pk_hoso->Set_Field('phoi', $phoi); 
	 $pk_hoso->Set_Field('bung', $bung); 
	 $pk_hoso->Set_Field('chieucaotucung', $chieucaotucung); 
	 $pk_hoso->Set_Field('amho', $amho); 
	 $pk_hoso->Set_Field('amdao', $amdao); 
	 $pk_hoso->Set_Field('cotucung', $cotucung); 
	 $pk_hoso->Set_Field('ngoithai', $ngoithai); 
	 $pk_hoso->Set_Field('oi', $oi); 
	 $pk_hoso->Set_Field('khungchau', $khungchau); 
	 $pk_hoso->Set_Field('yeutonguyco', $yeutonguyco); 
	 $pk_hoso->Set_Field('huongxutri', $huongxutri); 
	 $pk_hoso->Set_Field('toathuoc', $toathuoc); 
	 $pk_hoso->Set_Field('chidinh', $chidinh); 
	 $pk_hoso->Set_Field('taikham', $taikham); 
	 $pk_hoso->Set_Field('ngaydusanh', $ngaydusanh); 
	 $pk_hoso->Set_Field('tuoithai', $tuoithai); 
	 $pk_hoso->Set_Field('dando', $dando); 
	 $pk_hoso->Set_Field('tucung', $tucung); 


	if(!isset($datapk->mahs)){
		$kq = $pk_hoso->Add(); 
		if($kq){
			echo 'true';
		}
		else echo "ERROR_ADD";
	}else {
		$kq = $pk_hoso->Update();
		if($kq){
			echo 'true';
		}
		else echo "ERROR_UPDATE";
	}
?>
