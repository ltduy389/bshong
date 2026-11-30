<?php
include('database_xml.php');
$xuly ='1';
$tenfile = '';
$data = '';

if(isset($_POST['xuly'])) $xuly = $_POST['xuly']; 
if(isset($_POST['tenfile'])) $tenfile = $_POST['tenfile']; 
if(isset($_POST['code'])) $data = $_POST['code']; 
if($xuly == 1) create_table($tenfile,array('base64code'));  
else
{
	if (!file_exists('./uploads/'.$tenfile.'.xml'))
	{
		 create_table($tenfile,array('base64code'));  
	}	
	if($xuly == 2) add_data($tenfile,array($data));
	if($xuly == 3) del_data($tenfile,'base64code',array($data));
}
echo 'true';
?>
