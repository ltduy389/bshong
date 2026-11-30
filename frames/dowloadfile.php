<?php
$img = $_POST['img'];
$tenfile =$_POST['tenhinh']; 
$path = './downloads/'.$tenfile.'.png';
$img = str_replace('data:image/jpeg;base64,', '', $img);
$img = str_replace('data:image/png;base64,', '', $img);
//$img = str_replace(' ', '+', $img);

$data = base64_decode($img);
//file_put_contents('/tmp/image.png', $data);
if(file_put_contents($path, $data)) echo $path; else echo "0";


?>