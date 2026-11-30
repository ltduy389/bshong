<?php
	ob_start();
	session_start();
?>
<script>
	function fr_doimatkhau_capnhat(){
				$.ajax({
					url:'./actions/doimatkhau_xuly.php',
					type: 'POST',
					dateType:'text',
					data:{_user:$('#user_doimatkhau').val(),_pass_old:$('#pass_old').val(),_pass_new:$('#password_moi').val(),_pass_new_v1:$('#password_xacnhan_moi').val()  },
					success: function(html){ 
							if(html.trim() == 'TRUE') jAlert('Đổi mật khẫu thành công !');
							else jAlert(html.trim());
						}
				});	
	}

</script>
<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
	<tr>
		<td style='vertical-align:middle;width:150px'>Tên đăng nhập:</td>
		<td><input type='text' id='user_doimatkhau'  style='width:100%;' readonly='readonly' value='<?php echo $_SESSION["manguoidung_pkdk"] ?>'></td>
	</tr>
	<tr>
		<td style='vertical-align:middle;width:150px'>Mật khẫu củ:</td>
		<td><input type='password' id='pass_old'  style='width:100%;' value=''></td>
	</tr>
	<tr>
		<td style='vertical-align:middle;width:150px'>Mật khẫu mới:</td>
		<td><input type='password' id='password_moi'  style='width:100%;' value=''></td>
	</tr>
	<tr>
		<td style='vertical-align:middle;width:180px'>Xác nhận mật khẫu mới:</td>
		<td><input type='password' id='password_xacnhan_moi'  style='width:100%;' value=''></td>
	</tr>
	<tr>
		<td colspan='2' style='height:30px'></td>
	</tr>
	<tr>
		<td colspan='2' style='text-align:center'><button  style='width:120px;'  Onclick="fr_doimatkhau_capnhat()" ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Cập nhật</button></td>
	</tr>
</table>