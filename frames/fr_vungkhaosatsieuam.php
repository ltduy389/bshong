<?php

	date_default_timezone_set('Asia/Ho_Chi_Minh');
	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){ require_once($file); }else trigger_error('The class ' . $TenLop . ' or the file ' . $TenLop . ' failed to spl_autoload');
	});
?>
<script>
	//Lấy danh sách Đơn Thuốc//
	function fr_vungkhaosatsieuam_LayDanhSach(){
		$.ajax({
			type: "POST",
			url: "./frames/dsVungkhaosatsieuam.php",
			data:{_tenvks:$('#tenvungkhaosat').val()},
			success : function(result){ $('#fr_dsvungkhaosat_mau').html(result); },
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	//Lấy danh sách Đơn Thuốc//
	function fr_vungkhaosatsieuam_taovungmoi(mavks){
		$.ajax({
			type: "POST",
			url: "./frames/fr_vungkhaosatsieuam_chitiet.php",
			data:{_mavks:mavks},
			success : function(result){ $('#show_danhmuc').html(result); },
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	//Xóa Thuốc//
	function fr_vungkhaosatsieuam_Xoa(madt,tenthuoc){

		jConfirm(" Xác nhận xóa vùng khảo sát <b>"+tenthuoc+"</b>", "Cảnh Báo", function (r){ 
		  if(r){		
					$.ajax({
						type: "POST",
						url: "./actions/vungkhaosatsieuam_xoa.php",
						data:{_mavks:madt},
						success : function(result){
							if(result.trim() == ""){ fr_vungkhaosatsieuam_LayDanhSach();}
							else{ jAlert(result); }
						},
						error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
					});
				}
        });

	}
	

	
	$(function()
	{
		fr_vungkhaosatsieuam_LayDanhSach();
								
		$('#tenvungkhaosat').keyup(function(e)
		{
		  if(e.keyCode == 13 )
		  {
			  fr_vungkhaosatsieuam_LayDanhSach();
		  };
		});

	})


</script>
<html>
	<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
		<tr>
			<td style='height:400px;vertical-align:text-top'>
				<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
					<tr>
						<td colspan='4'>
							<table border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;' >
								<tr>
									<td style='width:100px'>&nbsp; Tên VKS: </td>
									<td><input type='text' id='tenvungkhaosat' style='width:100%' ></td>														
								</tr>
								<tr>
									<td colspan='4' >
										<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
											<td></td>
											<td style='width:120px'><button  style='width:100%;'  class='btTimkiem'   onclick="fr_vungkhaosatsieuam_LayDanhSach()" ><img  style='vertical-align:middle;width:16px;height:16pt' src='./images/iconfinder_find_18655.png' > Tìm kiếm</button></td>
											<td style='width:25%'><button  style='width:100%;' class='btAction' onclick='fr_vungkhaosatsieuam_taovungmoi("")'  ><img  style='vertical-align:middle' src='./images/iconfinder_application_form_add_35648.png' > Tạo VKS mới</button></td>
										</table>
									</td>										
								</tr>
								<tr>
									<td colspan='4' style='border-bottom:2px #15a3db solid;height:5px;' ></td>
								</tr>
							</table>	
							<table id='fr_dsvungkhaosat_mau' class='tb_danhsach'></table>
						</td>									
					</tr>
				</table>
			</td>
		</tr>
	</table>
</html>