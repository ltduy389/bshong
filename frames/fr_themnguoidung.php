<script>
	function Laydulieuuser(){
		$.ajax({
			type: "POST",
			url: "./frames/dsuser.php",
			data: {
				_page:$('#tranghientai').val(),
			},
			success: function(data){
				$('#showdatabaocao_dsuser').html(data);
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	function xulythemnguoidung(){
		$.ajax({
			type: "POST",
			url: "./frames/themnguoidungxuly.php",
			data: {
				_hoten:$('#hoten').val(),
				_user:$('#user').val(),
				_matkhau:$('#matkhau').val()
			},
			success: function(data){
				Laydulieuuser();
				$('#hoten').val('');
				$('#user').val('');
				$('#matkhau').val('');
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}	
	
	$(function()
	{ 	
		Laydulieuuser();
         /* GO TO PAGE */
        $('.ClickPage').livequery('click',function() {
                var page = $(this).attr('val');
                $('#tranghientai').attr('value',page);
                Laydulieuuser();
        });			
		
	})

</script>
<input type='text' style='display:none' id='tranghientai' value='1' >
<table border='1' style='width:100%'>
	<tr>
		<td colspan='2' class='sitebar' style='width:200px;text-align:center'>Danh sách người dùng</td>
		<td colspan='6' ></td>
	</tr>
	<tr><td colspan='8' style='border-top:3px #15a3db solid;height:5px'></td></tr>
	<tr>
		<td style='width:130px'>họ tên:</td>
		<td style='width:230px' ><input style='width:100%;text-align:center' id='hoten' type='text' value='' ></td>
		<td style='width:130px'>Tên đăng nhập</td>
		<td style='width:230px' ><input style='width:100%;text-align:center' id='user' type='text' value='' ></td>
		<td style='width:130px'>Mật khẫu</td>
		<td style='width:230px' ><input style='width:100%;text-align:center' id='matkhau' type='password' value='' ></td>
		<td style='width:25%'><button  style='width:90%;' class='btAction' onclick='xulythemnguoidung()' ><img  style='vertical-align:middle' src='./images/iconfinder_lightning_go_5461.png' > Thêm người dùng</button></td>
		<td ></td>
	</tr>
	<tr><td colspan='8' style='border-bottom:3px #15a3db solid;height:5px'></td></tr>
</table>
<div id='showdatabaocao_dsuser' style='width:100%;height:90%;background-color: #F2F2F2'><div>


