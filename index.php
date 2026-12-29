<?php
    define('_JEXEC', 1);
    session_start();
    spl_autoload_register(function ($TenLop){
    $file = 'classes/' . $TenLop. '.php';
    if (is_readable($file))
    {
        require_once($file);
    }
        else
            trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
    });
	
	function check_https() {
		
		if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443) {
			
			return true; 
		}
		return false;
	}
	
    if (!isset($_SESSION["manguoidung_pkdk"])) {
        $_SESSION["manguoidung_pkdk"] = '';
    }
    $isLoggedIn = is_scalar($_SESSION["manguoidung_pkdk"])
        && (string) $_SESSION["manguoidung_pkdk"] !== '';
    $pageTitle = 'Phần mềm quản lý khám bệnh';
    // Do not run legacy database-dependent initialization on the public login page.
    if ($isLoggedIn) {
        require_once("function.php");
        require_once("lp-config.php");
        $sc = new SystemConfig();
        $pageTitle = $sc->Get_title();
    }

	if(!check_https()){
		
		//echo "<script type='text/javascript'>alert('Chuyển trang sử dụng HTTPS'); window.location='https://27.71.232.198/bstu/';</script>";
	}
				

?>

<html>
    <head>
        <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="css/style.css" />
        <link rel="stylesheet" type="text/css" href="css/style.css" />
        <link rel="stylesheet" type="text/css" href="css/stickytooltip.css" />
        <link rel="stylesheet" type="text/css" href="css/jquery-ui.css" />
        <link rel="stylesheet" type="text/css" href="css/jquery.alerts.css" />
        <link rel="icon" href="favicon.ico" type="image/x-icon" />
        <script type="text/javascript" src="js/jquery-1.11.1.js"></script>
        <script type="text/javascript" src="js/jquery-migrate-1.1.1.js"></script>
        <script type="text/javascript" src="js/jquery-ui.js"></script>
        <script type="text/javascript" src="js/jquery.validate.min.js"></script>
		<script type="text/javascript" src='js/ckeditor_cls/ckeditor.js'></script>
        <script type="text/javascript" src="js/jquery.alerts.js"></script>
		<script type="text/javascript" src="js/jquery.validate.min.js"></script>
		<script type="text/javascript" src="js/jquery.livequery.js"></script>
	</head>
	<style>
	..menu {
	  width: 200px;
	}

	.menu a {
	  background-color: #eee;
	  color: blue;
	  display: block;
	  padding: 10px;
	  text-decoration: none;
	  padding-left:10pt;
	}

	.menu a:hover {
	  background-color: #c9e0f5;
	  text-decoration:underline;
	  cursor: pointer;
	}

	.menu a.active {
		/* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#88bfe8+0,70b0e0+100;Blue+3D+%2317 */
		background: #88bfe8; /* Old browsers */
		background: -moz-linear-gradient(top, #88bfe8 0%, #70b0e0 100%); /* FF3.6-15 */
		background: -webkit-linear-gradient(top, #88bfe8 0%,#70b0e0 100%); /* Chrome10-25,Safari5.1-6 */
		background: linear-gradient(to bottom, #88bfe8 0%,#70b0e0 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
		filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#88bfe8', endColorstr='#70b0e0',GradientType=0 ); /* IE6-9 */
		color: white;
	}
	
	
	.menu a.cl_lis{
		padding-left:20pt
	}
	
	input {
		color:blue;
		height:25px;
		font-size:12pt;
		border:1px #4A66A0 ridge ;
	}
	textarea {
		color:blue;
		height:50px;
		font-family:NotoSans;
		font-size:12pt;
		border:1px #4A66A0 ridge ;
	}
	select {
		color:blue;
		height:25px;
		font-size:12pt;
		border:1px #4A66A0 ridge ;
	}

	.text_ff:hover{
		text-decoration:underline;
		cursor:pointer;
	}
	
	.btTimkiem {
		box-shadow:inset 0px 1px 0px 0px #9acc85;
		background:linear-gradient(to bottom, #74ad5a 5%, #68a54b 100%);
		background-color:#74ad5a;
		border:1px solid #3b6e22;
		display:inline-block;
		cursor:pointer;
		color:#ffffff;
		font-family:Arial;
		font-size:12px; 
		padding:6px 12px;
		text-decoration:none;
		height:30px;
	}
	.btTimkiem:hover {
		background:linear-gradient(to bottom, #68a54b 5%, #74ad5a 100%);
		background-color:#68a54b;
	}
	.btTimkiem:active {
		position:relative;
		top:1px;
	}

     	
	.btAction {
		box-shadow:inset 0px 1px 0px 0px #54a3f7;
		background:linear-gradient(to bottom, #007dc1 5%, #0061a7 100%);
		background-color:#007dc1;
		border:1px solid #124d77;
		display:inline-block;
		cursor:pointer;
		color:#ffffff;
		font-family:Arial;
		font-size:13px;
		padding:6px 24px;
		text-decoration:none;
		text-shadow:0px 1px 0px #154682;
		height:30px;
	}
	.btAction:hover {
		background:linear-gradient(to bottom, #0061a7 5%, #007dc1 100%);
		background-color:#0061a7;
	}
	.btAction:active {
		position:relative;
		top:1px;
	}


	.btAction_kedon {
		box-shadow:inset 0px 1px 0px 0px #54a3f7;
		background:linear-gradient(to bottom, #007dc1 5%, #0061a7 100%);
		background-color:#007dc1;
		border:1px solid #124d77;
		display:inline-block;
		cursor:pointer;
		color:#ffffff;
		font-family:Arial;
		font-size:10pt;
		padding:5px 5px;
		text-decoration:none;
		text-shadow:0px 1px 0px #154682;
		height:25px;
	}
	.btAction_kedon:hover {
		background:linear-gradient(to bottom, #eb675e 5%, #e4685d 100%);
		background-color:#eb675e;
	}
	.btAction_kedon:focus  {
		background:linear-gradient(to bottom, #eb675e 5%, #e4685d 100%);
		background-color:#eb675e;
	}
	.btAction_kedon:active {
		position:relative;
		top:1px;

	}


	.btHuy {
		box-shadow:inset 0px 1px 0px 0px #e67a73;
		background:linear-gradient(to bottom, #e4685d 5%, #eb675e 100%);
		background-color:#e4685d;
		border:1px solid #ffffff;
		display:inline-block;
		cursor:pointer;
		color:#ffffff;
		font-family:Arial;
		font-size:13px;
		padding:6px 24px;
		text-decoration:none;
		height:30px;
	}
	.btHuy:hover {
		background:linear-gradient(to bottom, #eb675e 5%, #e4685d 100%);
		background-color:#eb675e;
	}
	.btHuy:active {
		position:relative;
		top:1px;
	}

	.btDis {
		box-shadow:inset 0px 1px 0px 0px #ffffff;
		background:linear-gradient(to bottom, #ffffff 5%, #f6f6f6 100%);
		background-color:#ffffff;
		border:1px solid #dcdcdc;
		display:inline-block;
		cursor:pointer;
		color:#666666;
		font-family:Arial;
		font-size:13px;
		font-weight:bold;
		padding:6px 12px;
		text-decoration:none;
	}
	.btDis:hover {
		background:linear-gradient(to bottom, #f6f6f6 5%, #ffffff 100%);
		background-color:#f6f6f6;
	}
	.btDis:active {
		position:relative;
		top:1px;
	}



	.sitebar {

		border-width: 1px;
		padding: 4px;
		color: #fff;
		border-style: solid;
		border-color: #2788B4;
		background: #cedbe9; /* Old browsers */
		background: -moz-linear-gradient(top, #cedbe9 0%, #6199c7 0%, #3a84c3 0%, #aac5de 0%, #3a84c3 1%, #3a84c3 1%, #419ad6 26%, #4bb8f0 50%, #3a8bc2 84%, #26558b 100%); /* FF3.6+ */
		background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#cedbe9), color-stop(0%,#6199c7), color-stop(0%,#3a84c3), color-stop(0%,#aac5de), color-stop(1%,#3a84c3), color-stop(1%,#3a84c3), color-stop(26%,#419ad6), color-stop(50%,#4bb8f0), color-stop(84%,#3a8bc2), color-stop(100%,#26558b)); /* Chrome,Safari4+ */
		background: -webkit-linear-gradient(top, #cedbe9 0%,#6199c7 0%,#3a84c3 0%,#aac5de 0%,#3a84c3 1%,#3a84c3 1%,#419ad6 26%,#4bb8f0 50%,#3a8bc2 84%,#26558b 100%); /* Chrome10+,Safari5.1+ */
		background: -o-linear-gradient(top, #cedbe9 0%,#6199c7 0%,#3a84c3 0%,#aac5de 0%,#3a84c3 1%,#3a84c3 1%,#419ad6 26%,#4bb8f0 50%,#3a8bc2 84%,#26558b 100%); /* Opera 11.10+ */
		background: -ms-linear-gradient(top, #cedbe9 0%,#6199c7 0%,#3a84c3 0%,#aac5de 0%,#3a84c3 1%,#3a84c3 1%,#419ad6 26%,#4bb8f0 50%,#3a8bc2 84%,#26558b 100%); /* IE10+ */
		background: linear-gradient(to bottom, #cedbe9 0%,#6199c7 0%,#3a84c3 0%,#aac5de 0%,#3a84c3 1%,#3a84c3 1%,#419ad6 26%,#4bb8f0 50%,#3a8bc2 84%,#26558b 100%); 

		background: #b3dced; /* Old browsers */
		background: -moz-linear-gradient(top, #b3dced 0%, #29b8e5 50%, #bce0ee 100%); /* FF3.6+ */
		background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#b3dced), color-stop(50%,#29b8e5), color-stop(100%,#bce0ee)); /* Chrome,Safari4+ */
		background: -webkit-linear-gradient(top, #b3dced 0%,#29b8e5 50%,#bce0ee 100%); /* Chrome10+,Safari5.1+ */
		background: -o-linear-gradient(top, #b3dced 0%,#29b8e5 50%,#bce0ee 100%); /* Opera 11.10+ */
		background: -ms-linear-gradient(top, #b3dced 0%,#29b8e5 50%,#bce0ee 100%); /* IE10+ */
		background: linear-gradient(to bottom, #b3dced 0%,#29b8e5 50%,#bce0ee 100%); /* W3C */
		filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#b3dced', endColorstr='#bce0ee',GradientType=0 ); background: #49c0f0; /* Old browsers */
		background: -moz-linear-gradient(top, #49c0f0 0%, #2cafe3 100%); /* FF3.6+ */
		background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#49c0f0), color-stop(100%,#2cafe3)); /* Chrome,Safari4+ */
		background: -webkit-linear-gradient(top, #49c0f0 0%,#2cafe3 100%); /* Chrome10+,Safari5.1+ */
		background: -o-linear-gradient(top, #49c0f0 0%,#2cafe3 100%); /* Opera 11.10+ */
		background: -ms-linear-gradient(top, #49c0f0 0%,#2cafe3 100%); /* IE10+ */
		background: linear-gradient(to bottom, #49c0f0 0%,#2cafe3 100%); /* W3C */
		filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#49c0f0', endColorstr='#2cafe3',GradientType=0 );
		color: #FFFFFF;
		height: 25px;
		cursor:pointer;
	}        

	.sitetabs{
		
	/* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#eeeeee+0,cccccc+100;Gren+3D */
	background: #eeeeee; /* Old browsers */
	background: -moz-linear-gradient(top, #eeeeee 0%, #cccccc 100%); /* FF3.6-15 */
	background: -webkit-linear-gradient(top, #eeeeee 0%,#cccccc 100%); /* Chrome10-25,Safari5.1-6 */
	background: linear-gradient(to bottom, #eeeeee 0%,#cccccc 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#eeeeee', endColorstr='#cccccc',GradientType=0 ); /* IE6-9 */
	cursor:pointer;		
		
	}

	
	.tb_danhsach{
		background-color:#FFF;
	}
	
	.tb_danhsach td{
	  border: 1px solid #C9E0F5;
	}

	.tb_danhsach th {
	  border: 1px solid #C9E0F5;
	}

	.tb_danhsach {
	  border-collapse: collapse;
	  width: 100%;
	}

	.tb_danhsach td {
	  height: 25px;
	  vertical-align: bottom;
	}

	.tb_danhsach tr:hover {
			background:#CFE4F7;
			cursor: pointer;
	}
	

	

	.table_lichsu tr:hover {
			background:#F0F8FF;
			cursor: pointer;
			color:blue;
	}



#loading_save_2018  {
    width: 180px;
    height: 60px;
    margin: 0 auto;
    position: absolute;
    left:50%;
    top: 20%;
    border-radius: 10px;
    background: #ffffff; /* Old browsers */
    background: -moz-linear-gradient(top, #ffffff 0%, #f6f6f6 47%, #ededed 100%); /* FF3.6-15 */
    background: -webkit-linear-gradient(top, #ffffff 0%,#f6f6f6 47%,#ededed 100%); /* Chrome10-25,Safari5.1-6 */
    background: linear-gradient(to bottom, #ffffff 0%,#f6f6f6 47%,#ededed 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
    filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#ededed',GradientType=0 ); /* IE6-9 */    text-align: center;
    display: none;  
 }

#warningGradientOuterBarG2018{
    height:7px;
    width:100%;
    border:0px solid rgb(0,0,0);
    overflow:hidden;
    background-color:rgba(102,182,252,0.98);
    margin:auto;
    background: gradient(linear, 0% 0%, 0% 100%, from(rgba(102,182,252,0.97)), to(rgb(178,225,255)));
        background: -o-gradient(linear, 0% 0%, 0% 100%, from(rgba(102,182,252,0.97)), to(rgb(178,225,255)));
        background: -ms-gradient(linear, 0% 0%, 0% 100%, from(rgba(102,182,252,0.97)), to(rgb(178,225,255)));
        background: -webkit-gradient(linear, 0% 0%, 0% 100%, from(rgba(102,182,252,0.97)), to(rgb(178,225,255)));
        background: -moz-gradient(linear, 0% 0%, 0% 100%, from(rgba(102,182,252,0.97)), to(rgb(178,225,255)));
    background: linear-gradient(top, rgb(255,255,255), rgb(102,182,252));
        background: -o-linear-gradient(top, rgb(255,255,255), rgb(102,182,252));
        background: -ms-linear-gradient(top, rgb(255,255,255), rgb(102,182,252));
        background: -webkit-linear-gradient(top, rgb(255,255,255), rgb(102,182,252));
        background: -moz-linear-gradient(top, rgb(255,255,255), rgb(102,182,252));
}

.warningGradientBarLineG{
    background-color:rgb(255,255,255);
    float:left;
    width:5px;
    height:45px;
    margin-right:9px;
    margin-top:-10px;
    transform:rotate(45deg);
        -o-transform:rotate(45deg);
        -ms-transform:rotate(45deg);
        -webkit-transform:rotate(45deg);
        -moz-transform:rotate(45deg);
}

.warningGradientAnimationG{
    width:100%;
    animation-name:warningGradientAnimationG;
        -o-animation-name:warningGradientAnimationG;
        -ms-animation-name:warningGradientAnimationG;
        -webkit-animation-name:warningGradientAnimationG;
        -moz-animation-name:warningGradientAnimationG;
    animation-duration:1.5s;
        -o-animation-duration:1.5s;
        -ms-animation-duration:1.5s;
        -webkit-animation-duration:1.5s;
        -moz-animation-duration:1.5s;
    animation-iteration-count:infinite;
        -o-animation-iteration-count:infinite;
        -ms-animation-iteration-count:infinite;
        -webkit-animation-iteration-count:infinite;
        -moz-animation-iteration-count:infinite;
    animation-timing-function:linear;
        -o-animation-timing-function:linear;
        -ms-animation-timing-function:linear;
        -webkit-animation-timing-function:linear;
        -moz-animation-timing-function:linear;
}

@keyframes warningGradientAnimationG{
    0%{
        margin-left:0px;
    }

    100%{
        margin-left:-14px;
    }
}

@-o-keyframes warningGradientAnimationG{
    0%{
        margin-left:0px;
    }

    100%{
        margin-left:-14px;
    }
}

@-ms-keyframes warningGradientAnimationG{
    0%{
        margin-left:0px;
    }

    100%{
        margin-left:-14px;
    }
}

@-webkit-keyframes warningGradientAnimationG{
    0%{
        margin-left:0px;
    }

    100%{
        margin-left:-14px;
    }
}

@-moz-keyframes warningGradientAnimationG{
    0%{
        margin-left:0px;
    }

    100%{
        margin-left:-14px;
    }
}


.list_tree{
	text-decoration:none;
	list-style-image: url('./images/iconfinder_medical_icon_1_1290990 (1).png');
	margin-left:10px;
}

.list_tree li{
	margin-top:5px;
	font-size:14pt;
	cursor: pointer;
}



.list_tree li:hover{
	cursor: pointer;
	text-decoration:underline;
	color: blue;
}

.link_laylaimatkhau:hover{
	cursor: pointer;
	text-decoration:underline;
}		


</style>
	
	
	<body>
		<table style='width:100%;height:100%' border='1'>
		<?php if($isLoggedIn){ ?>
			<tr>
				<td style='width:20%;vertical-align:top;background-color:#FFFFFF'>
				<?php     require_once("frames/fr_menu.php"); ?>
				</td>
				<script>
				$(function()
				{ 	
					$.ajax({
						url:'./frames/fr_timkiembenhnhan.php',
						type: 'POST',
						dateType:'text',
						success: function(html){ 
								$('#noidung').html(html);
							}
					});	

				})		
				</script>
				<td style='vertical-align:top;' id='noidung'></td>
			</tr>
			<tr>
				<td  style='height:8%'>
					Bản quyền: <i><label class='text_ff' value='laybanquyen' >Chưa cấp số</label></i>
				</td>
				<td>
					Phần mềm quản lý khám bệnh<br>
					Thiết kế: KS. Lê Tuấn Duy | Điện thoại: 0901 223 599 | Công ty cổ phần Leopardjsc - Công nghệ mới - cuộc sống mới
				</td>
			</tr>
		<?php }else{ ?>
		
			<script>
			function xulydangnhap(){
						$.ajax({
							url:'dangnhap_xuly.php',
							type: 'POST',
							dateType:'text',
							data:{_user:$('#user').val(),_pass:$('#password').val()},
							success: function(html){ 
									if(html.trim() != '') jAlert(html.trim());
									else location.reload();									
								}
						});	
			}
			
			function clear_f(){
				('#user').focus();
				('#user').val('');
				('#password').val('');
			}
			
			$(function()
			{ 	
					$('#btdangnhap').click(function(){
						xulydangnhap();
					});
					
					$('#user').keyup(function(e)
					{
						  if(e.keyCode == 13 )
						  {
							$('#password').focus();
						  };
					});
					
					$('#password').keyup(function(e)
					{
						  if(e.keyCode == 13 )
						  {
							xulydangnhap();
						  };
					});
			})		
			</script>
			<tr>
				<td style='text-align:center'>
					<div style='width:500px;height:250px;  background-image: url(images/background12.jpg);background-size: cover; margin: auto;border-radius: 25px;'>
						<table style='width:100%;height:100%;' border='0'>
							<tr>
								<td colspan='3' style='font-size:16pt;font-weight:bold;text-align:center'>ĐĂNG NHẬP HỆ THỐNG</td>
							</tr>
							<tr>
								<td style='width:10%'></td>
								<td style='width:120px;text-align:right'></td>
								<td></td>
								<td style='width:10%'></td>
							</tr>
							<tr>
								<td style='width:10%;height:30px'></td>
								<td style='width:120px;text-align:right'> Tên đăng nhập: </td>
								<td><input type='text' class='input_text_dangnhap' id='user'  style='width:100%;opacity: 0.8;' ></td>
								<td style='width:10%;' ></td>
							</tr>
							<tr>
								<td style='width:10%;height:30px'></td>
								<td style='width:120px;text-align:right'>Mật khẫu:</td>
								<td><input type='password' class='input_text_dangnhap' id='password' style='width:100%;opacity: 0.8;' ></td>
								<td style='width:10%'></td>
							</tr>
							<tr>
								<td style='width:10%'></td>
								<td colspan='2'  style='text-align:center'><button class='btTimkiem' id='btdangnhap' ><img style='vertical-align:middle' src='images/iconfinder_login_54230.png'>  Đăng nhập</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class='btHuy' onclick='clear_f()' ><img style='vertical-align:middle' src='images/iconfinder_logout_54331.png'> Thoát</button></td>
								<td style='width:10%'></td>
							</tr>
							<tr>
								<td style='width:10%'></td>
								<td style='width:120px;text-align:right'></td>
								<td></td>
								<td style='width:10%'></td>
							</tr>
							<tr>
								<td style='width:10%;height:30px'></td>
								<td colspan='2' style='width:120px;text-align:left;color:blue'><label class='link_laylaimatkhau' onclick="jAlert('Soạn tin nhắn theo cu pháp: <br> Tendangnhap_tenphongkham <br> GỬI ĐẾN SỐ <b>0901223599</b> ')" >+ Hướng dẫn lấy lại mật khẫu </label></td>
								<td style='width:10%'></td>
							</tr>
							<tr>
								<td style='width:10%'></td>
								<td style='width:120px;text-align:right'></td>
								<td></td>
								<td style='width:10%'></td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
			<tr>
				<td  style='height:8%'>
					Phần mềm quản lý khám bệnh<br>
					Thiết kế: KS. Lê Tuấn Duy | Điện thoại: 0901 223 599 | Công ty cổ phần Leopardjsc - Công nghệ mới - cuộc sống mới
				</td>
			</tr>
		<?php } ?>
		</table>
		<div id="loading_save_2018">
			<label id="text_loading_save_2018" style='font-size:11pt; color:blue'></label>
			<img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAADBklEQVRIS+2UW0gUYRiG39lxd0nFUNfZ8bweKrUo04su6kJC2g4SBGFBqAR2gLqQiEIDoSgJKjFCjAgyQ9Mk6EAFSVR0JxKBYmqumrtqjriuu+vszuzM/LFTLZ7F013/xdx8P+/z/e/3zkdhnQ+1zvr4D5jjsPGNsdScml3RMWLB15xuak0t2vohmWTHpeFG0m0Uth/HsG1y7WYwXfyarRRWYRA/vo2tDcAvXrHrIrJ0OfCLDwo/4XaLsHY5Vg+YLd7vGYBPVNDfMQ4hQi5b1QwyWpLIkz3VYGiT2rllqg8AhYFOO9y8CO4kt/IhRz9nyX1zecCWXrcFNE3D2uvAxJgHXDGnNq9+ot+xROYUNXJc0Z/CYodtZEmZuQj5oadQMnAGw/wv6LRBGLW6MWp1BcRVAPuKJeYtWbgQex4PuEdo/vJ5YQgBxTQwSmHuflyKuIor1hJ0Obuh1+phH/NiqMeB0dOjMxqk0t6byNnteWh1tuFyTDmOtZ+DvWdqXghTz5Dc3ZmojK1BNXcLH7lP0Gt1mHSKGOqcwEjxTHH1BektyWRnIoPgID14SVgQYmwykowd8UJdcp3+teMZno40QUsHwen0QXD50G62zGstxb5kSUJUuG+b0aD1yj5IAPaGH0BVb23gJcxjhsRnRqIxvRZtrlbU2Gqg0WjgdkngLE4MFgwvODfKvzsoiapINUbCZNgIUVEgKQr2RR5SIfDPXgPUZ93DuJfHzcHrkBQZ/JQMu82NvnzboqFQi+xbllAeCummKESFhUCQJEhQkGc4DGvQdxzZcAJ2wYO7Q5Vwik54eAVuu4CuvP4lExe44E+TzkcjLcWAkGC9CpGJjMTgBByNKEDV0B1V3MuTRT2fHe8ZHbAvWKKTaaRvigKt1UCWFYiKBEEWoKF08PIyeIeIzoN9S3b+DzTnItvMkhBai5TNkVBAoCgEskIwxfuWLR74k2c/y9hgJOFhwYgzhUEmBC6XuCLxBQH+AvOQIYaY0L8ZwrJsmd7wol76Iep++ru4ltpR89V/A6T7cDkjLCP/AAAAAElFTkSuQmCC">
			<br>
			<div id="warningGradientOuterBarG2018">
				<div id="warningGradientFrontBarG2018" class="warningGradientAnimationG">
					<div class="warningGradientBarLineG"></div>
					<div class="warningGradientBarLineG"></div>
					<div class="warningGradientBarLineG"></div>
					<div class="warningGradientBarLineG"></div>
					<div class="warningGradientBarLineG"></div>
					<div class="warningGradientBarLineG"></div>
				</div>
			</div>
		</div>
	</body>
</html>
