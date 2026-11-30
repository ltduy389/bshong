<?php
if(!isset($_SESSION))
{
	ob_start();
	session_start();
}
spl_autoload_register(function ($TenLop) {
        $file = '../classes/' . $TenLop. '.php';
        if (is_readable($file)){
                require_once($file);
        }else
                trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
});
function tinhsodong($px,$str)
{
	$lines_arr = preg_split('/\n|\r/',$str);
	$row = count($lines_arr);
	$tongrow = 0;
	for($i=0; $i<$row;$i++)
	{
		//$n= ceil(strlen($lines_arr[$i])/$str_row);\
		list($left,, $right) = imageftbbox( 12, 0, '../fonts/times.ttf',$lines_arr[$i]);		
		$str_row = $right - $left;  
		$du = $str_row % $px;
		$n = ($str_row -$du) / $px;		
		if ($du >0) 
		{
			$n = $n +1;
		}		
		$tongrow = $tongrow  +($n);
	}
	$max = $tongrow;		
	return $max;
}

require_once ('../function.php');
require_once('database_xml_ketqua.php');
/* Khai báo class */
$hash = new hashleo();   
$maphieusa = $_GET['maphieusa'];
$phieusieuam = new pk_sieuam(); 
$phieusieuam->Set_maphieusa($maphieusa);
$data = $phieusieuam->LayDaTa();

$hotenbn_In = $data[0]['hotenbn'];
$diachi_In = $data[0]['diachi'];
$namsinh_In = $data[0]['ngaysinh'];
if($data[0]['gioitinh'] == 1)
	$gt='Nam';
else $gt='Nữ';
$idbn = $data[0]['idbn']; 
$tenvks = $data[0]['tenvungkhaosat']; 
$mota = str_replace('font-size:8px','font-size:13pt',$data[0]['vungmota']); 
$mota = str_replace('font-size:9px','font-size:13pt',$mota); 
$mota = str_replace('font-size:10px','font-size:13pt',$mota); 
$mota = str_replace('font-size:11px','font-size:13pt',$mota); 
$mota = str_replace('font-size:12px','font-size:13pt',$mota); 
$mota = str_replace('font-size:13px','font-size:13pt',$mota); 
$mota = str_replace('font-size:14px','font-size:13pt',$mota); 
$mota = str_replace('font-size:15px','font-size:13pt',$mota); 
$mota = str_replace('font-size:16px','font-size:13pt',$mota); 
$mota = str_replace('font-size:17px','font-size:13pt',$mota); 
$mota = str_replace('font-size:18px','font-size:13pt',$mota); 
$mota = str_replace('font-size:19px','font-size:13pt',$mota); 
$mota = str_replace('font-size:20px','font-size:13pt',$mota); 
$nguoithuchien = $data[0]['nguoithuchien']; 
$ketluan_In = $data[0]['ketluan']; 
$arr_ngay = $data[0]['ngaysa']; 
$arry_ngay2 = explode(' ',$arr_ngay);
$arry_ngayin = explode('-',$arry_ngay2[0]);

$thongtincoso = new thongtinphongkham();
$datacoso = $thongtincoso->LayDanhSach();
$tencoso = $datacoso[0]['tenphongkham'];
$diachicoso = $datacoso[0]['diachiphongkham'];
$tell = $datacoso[0]['tell'];
$icon = $datacoso[0]['icon'];
$tenbacsi = $datacoso[0]['tenbacsi'];
$icon = "<img style='width:1.2cm' src='".$icon."' >";


?>
<div style='width:100%;text-align:center;'>
	<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
			<td style='width:15%'><button  style='width:100%;' class='btAction' onclick='inlaiketqua("<?php echo $maphieusa ?>")' ><img  style='vertical-align:middle' src='./images/printer.png' > In lại kết quả</button></td>
			<td style='width:10px'>&nbsp;</td>
			<td style='width:15%'><button  style='width:100%;' class='btAction' onclick='Layphieusieuamchitiet("<?php echo $maphieusa ?>")' ><img  style='vertical-align:middle' src='./images/iconfinder_Change_edit_options_pencil_settings_tools_write_1886543.png' > Chỉnh sửa </button></td>
			<td></td>
	</table>
</div>

	<div id='a5' style='margin: 10px auto; background-color: #FFFFFF;  -webkit-box-shadow:0 0 20px rgba(0, 0, 0, 0.6);-moz-box-shadow:0 0 20px rgba(0, 0, 0, 0.6);box-shadow:0 0 20px rgba(0, 0, 0, 0.6); '>
        <div style="width: 30cm; height:20cm; font-family: Times New Roman;">
            <table border='0' style='width:100%; margin-left:10px' >
			  <tr>
					<td rowspan='2' style='vertical-align: text-top;'>
						<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
							<tr>
								<td rowspan='4' style='vertical-align:top;text-align:center;width:1.3cm'><?php echo $icon ?></td>
								<td><b><?php echo mb_strtoupper($tencoso,"UTF-8"); ?></b></td>
								<td></td>
								<td rowspan='4' style='vertical-align:top;text-align:center;'></td>
							</tr>
							<tr>
								<td>ĐC: <?php echo $diachicoso; ?></td>
								<td></td>

							</tr>
							<tr>
								<td>Tell: <?php echo $tell; ?></td>
								<td></td>

							</tr>
							<tr>
								<td style='height:20px'></td>
								<td></td>
							</tr>
						</table>
						  <label style='display:inline-block;width:100%;font-size:16px;color:red;text-align:center'><b>KẾT QUẢ SIÊU ÂM</b></label>	
						  <br>
						  <br>
						  <label style='border-bottom:1px blue solid;color:blue; font-weight:bold;'>I. THÔNG TIN HÀNH CHÁNH</label><label> IDBN: <?php echo $idbn ?></label>
						  <br>
						  <table style="width: 100%;" border='0'  cellpadding="0" cellspacing="0">							 
							 <tr><td colspan="2" style='padding-left:10px'><label>Họ tên: </label><input readonly="true" style="width: 6cm; border: none;  font-weight: bold;font-family: Time News Roman" value="<?php echo mb_strtoupper($hotenbn_In,'UTF-8'); ?>"><label> Tuổi: </label><input readonly="true" style="font-size:12pt; width: 3cm; border: none;  font-weight: bold;font-family: Time News Roman" value="<?php echo $namsinh_In;  ?>"><label> Giới tính: </label><input readonly="true" style="width: 1cm; border: none;  font-weight: bold;font-family: Time News Roman;font-size:12pt; " value="<?php echo $gt; ?>"></td></tr>
							 <tr><td colspan="2" style='padding-left:10px'><label>Địa chỉ: </label><input readonly="true" style="font-family: Time News Roman;text-align:center; width: 13cm; border: none; font-size:12pt; " value="<?php echo $diachi_In; ?>"></td></tr>						 
						  </table>
						   <br>
							<label style='border-bottom:1px blue solid;color:blue; font-weight:bold;'>II. MÔ TẢ KẾT QUẢ <?php echo mb_strtoupper($tenvks,'UTF-8'); ?></label>
						   <br>
						  <table style="width: 100%;" border='0'  cellpadding="0" cellspacing="0">								
							<tr>
								<td style="vertical-align: text-top; ">
									<div style="min-height:10cm;font-size:13pt"><?php echo ($mota);?></div>
								</td>
						  </table>

					</td>
					<td style='vertical-align: text-top;width:45%'>
						<table style='width:100%'>
								<tr>
									<td style="vertical-align: text-top; text-align:Center" colspan='2' >
									<label style="font-weight:bold;color:blue;">HÌNH SIÊU ÂM</label><br><br>
										<div style="min-height:5cm; text-align:center">
										<?php 

										$sa2017_n =0;
										$sl =0;	
										$filename = $maphieusa;
										if (file_exists('./ketqua/'.$filename.'.xml'))
										{
											$sa2017_data_anh=  get_data($filename,'*',''); $sa2017_array = $sa2017_data_anh; 
											$sa2017_n= count($sa2017_array);
											$sl = $sa2017_n;
											

												if($sl ==1){
													if(isset($sa2017_array[0]['base64code']) && $sa2017_array[0]['base64code'] != '') 
													{
													$base64 = $sa2017_array[0]['base64code'];												
													echo '<img  style="width: 95%; margin-top:5px" src="'.$base64.'" >';	
													}
												}else if($sl >1) {
													echo '<img  style="width: 55%; margin-top:5px" src="'.$sa2017_array[0]['base64code'].'" >';	
													echo '<img  style="width: 55%; margin-top:10px" src="'.$sa2017_array[1]['base64code'].'" >';	
												}												
											

										} 
										?>   
										</div>
									</td>
								</tr>
								<tr>
									<td colspan='2'>
										<label style='border-bottom:1px blue solid;color:blue; font-weight:bold;'>III. KẾT LUẬN</label>
										<br><textarea readonly="readonly" rows="<?php if(tinhsodong(644,$ketluan_In) > 5) echo tinhsodong(644,$ketluan_In); else echo '3' ?>"  style=" width:98%;resize:none;width:95%;  border:none; font-family: Times New Roman; color:red; font-weight: bold"><?php echo $ketluan_In; ?></textarea>									
									</td>
								</tr>
						</table>						 
					</td>
				</tr>
				<tr>
					<td>
						<table style="width: 100%; min-height: 3cm;margin-top: 0.5cm;" border='0'  cellpadding="0" cellspacing="0">
							<td style= "text-align: center"><label style="font-style: italic;">Ngày <?php echo $arry_ngayin[2]; ?> tháng <?php echo $arry_ngayin[1]; ?> năm <?php echo $arry_ngayin[0]; ?></label> 
							<br><label style="font-weight: bold;">Bác sĩ siêu âm</label>
							<br>
							<br>
							<br>
							<br>
							<br><b><?php echo mb_strtoupper($nguoithuchien,"UTF-8") ?></b>
							<br>
							<tr><td style='font-style: italic'>In lúc: <?php echo date('d/m/Y H:i:s');  ?></td><td></td></tr>
						 </table>					
					</td>
				</tr>
			</table>			
		</div>

