<?php 
include('database_xml.php');
$sa2017_n =0;
if(isset($_POST['maphieusa'])) $maphieusa = $_POST['maphieusa']; else $maphieusa ='';
if($maphieusa != ''){
	$filename = $maphieusa;
	if (file_exists('./uploads/'.$filename.'.xml'))
	{
		$sa2017_data_anh=  get_data($filename,'*',''); $sa2017_array = $sa2017_data_anh; 
		$sa2017_n= count($sa2017_array);
		if($sa2017_n>0){    
			for($i=($sa2017_n-1);$i>=0;$i--){
				$name = "IMG_".substr(md5(rand(10,100)), 0, 5);
				$base64 = $sa2017_array[$i]['base64code'];  
				$html =	"<table class='tb_img_sieuam' value='0' id='".$name."' border='1' style='width:80px;margin-left:10px;margin-top:10px;float:left;cursor:pointer;'>".
								"<tr><td style='font-size:9pt;text-align:center;color:#FFFFFF'><lable class='zoom_img'  onClick=\"zoom_noisoi('".$base64."')\"  > Zoom</lable></td><td style='text-align:center;color:red;background-color:#FFFFFF' onClick=\"remove_img_noisoi('".$name."')\" >X</td></tr>".
								"<tr><td colspan='2' style='height:60px' ><img class='img_ns' value='0' tbid='".$name."' src='".$base64."' style='width:100%;height:100%' ></td></tr>".
								"<tr><td colspan='2' style='height:20px;text-align:center;color:#FFFFFF;font-size:8pt'>".$name.".jpg</td></tr>".
							"</table>";	
				echo $html;
			} 
		} 
	 }
}