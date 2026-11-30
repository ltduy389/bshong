<?php
ob_start();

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

/* Khai báo class */
$hash = new hashleo();   
$maphieusa = $_GET['maphieusa'];
$phieusieuam = new pk_noisoi(); 
$phieusieuam->Set_maphieuns($maphieusa);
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
			<td style='width:15%'><button  style='width:100%;' class='btAction' onclick='inlaiketquanoisoi("<?php echo $maphieusa ?>")' ><img  style='vertical-align:middle' src='./images/printer.png' > In lại kết quả</button></td>
			<td style='width:10px'>&nbsp;</td>
			<td style='width:15%'><button  style='width:100%;' class='btAction' onclick='Layphieunoisoichitiet("<?php echo $maphieusa ?>")' ><img  style='vertical-align:middle' src='./images/iconfinder_Change_edit_options_pencil_settings_tools_write_1886543.png' > Chỉnh sửa </button></td>
			<td></td>
	</table>
</div>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<div id="vungin" style="width: 20cm;  height:28.7cm; border: 1px #8FBC8F solid; background-color: #FFFFFF; margin: 10px auto; padding: 1cm; font-size: 12pt; font-family: Times New Roman;">
 				<style>
				@media print
				{
					* {
						-webkit-print-color-adjust:exact;/*Chrome and Safari*/
						-moz-print-color-adjust:exact;
						-ms-print-color-adjust:exact;
						-o-print-color-adjust:exact;
					}					
				}
				</style>
				<div style='width:100%; margin:auto'>
						<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
							<tr style='color:#0177B7'>
								<td rowspan='4' style='vertical-align:top;text-align:center;width:1.3cm'><?php echo $icon ?></td>
								<td><b><?php echo mb_strtoupper($tencoso,"UTF-8"); ?></b></td>
								<td></td>
								<td rowspan='4' style='vertical-align:top;text-align:center;'></td>
							</tr>
							<tr  style='color:#0177B7'>
								<td>ĐC: <?php echo $diachicoso; ?></td>
								<td></td>

							</tr>
							<tr  style='color:#0177B7'>
								<td>Tell: <?php echo $tell; ?></td>
								<td></td>

							</tr>
							<tr>
								<td style='height:20px'></td>
								<td></td>
							</tr>
						</table>
                <br>
                <table width="100%"  border='0'  cellpadding="0" cellspacing="0">
                	<tr style="width:100%" align="center" ><td colspan="6" style="color:red; font-size:16pt"><b>KẾT QUẢ NỘI SOI</b></td></tr>
                   	<tr style="width:100%"><td style="width:15%; font-weight:bold">Họ tên:</td><td style='width:40%'><?php echo mb_strtoupper($hotenbn_In,'UTF-8'); ?></td><td style="width:13%; font-weight:bold">Năm sinh:</td><td ><?php echo $namsinh_In; ?></td><td style="width:13%; font-weight:bold">Giới tính:</td><td align="left"><?php echo $gt; ?></td></tr>
                    <tr style="width:100%"><td style="width:15%; font-weight:bold">Địa chỉ:</td><td colspan="5" style="width:85%;"><?php echo $diachi_In; ?></td></tr>
                </table>
                <div style="width: 100%; min-height: 15.5cm;">
                <div style="text-align: center; margin-top:0.5cm; font-weight:bold; color: blue"><?php echo mb_strtoupper($tenvks
			,'UTF-8'); ?></div>
			
                <table width="100%" border='0' >
                    <tr><td  style='vertical-align: text-top; width:15%; font-size: 14pt; font-weight: bold;'>Mô tả</td><td width="80%"></td></tr>
                    <tr><td colspan="2"><?php echo ($mota);?></td></tr>
                    <tr><td style='vertical-align: text-top; width:15%;font-size: 14pt;font-weight: bold;'>Kết luận:</td><td><label style="font-weight:bold;color: blue; min-height:0.5cm;font-size: 12pt; font-family: Times New Roman;"><?php echo  nl2br($ketluan_In) ; ?></label></td></tr>
                    <tr><td  style='vertical-align: text-top; width:15%;font-size: 14pt;font-weight: bold;'>Đề nghị:</td><td><textarea readonly="readonly" rows="<?php echo tinhsodong(600,$ketluan_In); ?>" style=" resize:none;width:100%; min-height:0.5cm; border:none;font-size: 12pt; font-family: Times New Roman; color:black"><?php echo $ketluan_In; ?></textarea></td></tr>
                </table>
                 <div style="text-align: center; font-weight:bold">Hình ảnh Nội Soi</div>
                 <div id="anhns" align="center" style="width:100%; ">
										<?php 
									
										$sa2017_n =0;
										$sl =0;	
										$filename = $maphieusa;
										if (file_exists('./ketqua/'.$filename.'.xml'))
										{
											$sa2017_data_anh=  get_data($filename,'*',''); $sa2017_array = $sa2017_data_anh; 
											$sa2017_n= count($sa2017_array);
											$sl = $sa2017_n;
											for($i=0;$i<4;$i++){
												if(isset($sa2017_array[$i]['base64code']) && $sa2017_array[$i]['base64code']!=''){
													$base64 = $sa2017_array[$i]['base64code'];
													if($base64 != ''){												
														echo '<img  style="width:24%; margin-top:5px;margin-left:5px" src="'.$base64.'" >';	
													}
												}
											}											
										} 
										?> 
                </div></div>
               
      <table style="width: 100%; font-size: 12pt; " border='0'  cellpadding="0" cellspacing="0">
        <tr>
            <td style=" text-align: center; width: 50%;">

            </td>
            <td style=" text-align: center;">
                <label style="font-style: italic;">
                Ngày
                <?php echo $arry_ngayin[2]; ?>
                tháng
                <?php echo $arry_ngayin[1]; ?>
                năm
               <?php echo $arry_ngayin[0]; ?>
                </label>
                <br>
                <label style="font-weight:bold;">BÁC SĨ CHUYÊN KHOA</label>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
                <label style="font-weight: bold;">
					<?php echo $tenbacsi ?>
                </label>
            </td>
        </tr>
      </table> 
</div>

 