<?php

	date_default_timezone_set('Asia/Ho_Chi_Minh');
	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){ require_once($file); }else trigger_error('The class ' . $TenLop . ' or the file ' . $TenLop . ' failed to spl_autoload');
	});
?>
<script>

	//Lấy danh sách Đơn Thuốc//
	function LayDanhSachDuoc(){
		$.ajax({
			type: "POST",
			url: "./frames/dsDuoc.php",
			data:{_page:$('#tranghientai').val(),_tenthuoc:$('#dm_tenthuoc').val(),_tengoc:$('#dm_tengoc').val()},
			success : function(result){ $('#fr_dmdiachi_danhsach').html(result); },
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	function XoaDuoc(matk,tendiachi){
		jConfirm(" Xác nhận xóa thuốc: <b>"+tendiachi+"</b>", "Cảnh Báo", function (r){ 
			if(r){		
					$.ajax({
						type: "POST",
						url: "./actions/dmthuoc_xoa.php",
						data:{_mathuoc:matk},
						success : function(result){
							if(result.trim() == ""){ LayDanhSachDuoc()}
							else{ jAlert(result); }
						},
						error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
					});
				}
        });
	}

	//Thêm mới
	function fr_dmduoc_ThemMoi(){
		$("#mathuoc").val('');
		
		if($("#tenthuoc").val() == '') {jAlert('Chưa nhập tên thuốc ! <br>Vui lòng kiểm tra lại !'); return false ;}
		$.ajax({
			type: "POST",
			url: "./actions/dmthuoc_capnhat.php",
			data: {
				_tenthuoc:$("#dm_tenthuoc").val(),
				_tengoc:$("#dm_tengoc").val(),
				_hamluong:$("#dm_hamluong").val(),
                _donvi:$("#dm_donvi").val(),
                _dongia:$("#dm_dongia").val(),
			},
			success: function(data){
				if(data == "ERROR"){ jAlert("Thêm mới không thành công!"); }
				else if(data == "TRUE"){
						$("#dm_mathuoc").val('');
						$("#dm_tenthuoc").val('');
						$("#dm_tengoc").val('');
						$("#dm_hamluong").val('');
                        $("#dm_donvi").val('');
                        $("#dm_dongia").val('');
						$('#text_loading_save_2018').html('Lưu thành công!');
						$('#loading_save_2018').fadeIn(1);
						$('#loading_save_2018').fadeOut(2000);
						LayDanhSachDuoc();
				}else jAlert(data);
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}



	//Thêm mới
	function fr_dmduoc_capnhat(){

		if($("#tenthuoc").val() == '') {jAlert('Chưa nhập tên thuốc ! <br>Vui lòng kiểm tra lại !'); return false ;}
		$.ajax({
			type: "POST",
			url: "./actions/dmthuoc_capnhat.php",
			data: {
				_mathuoc:$("#dm_mathuoc").val(),
				_tenthuoc:$("#dm_tenthuoc").val(),
				_tengoc:$("#dm_tengoc").val(),
				_hamluong:$("#dm_hamluong").val(),
				_donvi:$("#dm_donvi").val(),
                _dongia:$("#dm_dongia").val(),
			},
			success: function(data){
				if(data == "ERROR"){ jAlert("Thêm mới không thành công!"); }
				else{
						$("#dm_mathuoc").val('');
						$("#dm_tenthuoc").val('');
						$("#dm_tengoc").val('');
						$("#dm_hamluong").val('');
						$("#dm_donvi").val('');
                        $("#dm_dongia").val('');
						$('#text_loading_save_2018').html('Lưu thành công!');
						$('#loading_save_2018').fadeIn(1);
						$('#loading_save_2018').fadeOut(2000);
						LayDanhSachDuoc();
				}
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}
	
	function lammoi(){
		
		$("#dm_mathuoc").val('');
		$("#dm_tenthuoc").val('');
		$("#dm_tengoc").val('');
		$("#dm_hamluong").val('');
		$("#dm_donvi").val('');
        $("#dm_dongia").val('');
	}
	
		
		
		


function fr_dmduoc_XemChiTiet(mathuoc){

	$.ajax({
		type: "POST",
		cache: false,
		url: "./actions/dmthuoc_json.php",
		data: {_mathuoc:mathuoc},
		dataType: "json",
		success: function(json){
			$("#dm_mathuoc").val(json.mathuoc);
			$("#dm_tenthuoc").val(json.tenthuoc);
			$("#dm_tengoc").val(json.tengoc);
			$("#dm_hamluong").val(json.hamluong);
			$("#dm_donvi").val(json.donvi);
            $("#dm_dongia").val(json.dongia);
		},
		error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
	});
}

	
	$(function()
	{
		LayDanhSachDuoc();
         /* GO TO PAGE */
        $('.ClickPage').livequery('click',function() {
                var page = $(this).attr('val');
                $('#tranghientai').attr('value',page);
                LayDanhSachDuoc();
        });	

        $('#dm_tenthuoc').keyup(function(e)
        {
          if(e.keyCode == 13 )
          {
				$('#tranghientai').attr('value',1);
                LayDanhSachDuoc();
          };
		  
        });	

        $('#dm_tengoc').keyup(function(e)
        {
			  if(e.keyCode == 13 )
			  {
					$('#tranghientai').attr('value',1);
					LayDanhSachDuoc();
			  };
        });		
	})
</script>
<input type='text' style='display:none' id='tranghientai' value='1' >
<html>
	<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
		<tr style='display:none'>
			<td style='width:100px'></td>
			<td style='' colspan='3' ><input id='dm_mathuoc' type='text' style='width:100%' ></td>
		</tr>
		<tr>
			<td style='width:100px'>Tên thuốc:</td>
			<td style='' colspan='3' ><input id='dm_tenthuoc' type='text' style='width:100%' ></td>
		</tr>
		<tr>
			<td style='width:100px'>Tên gốc:</td>
			<td style='' colspan='3' ><input id='dm_tengoc' type='text' style='width:100%' ></td>
		</tr>
		<tr>
			<td style='width:100px'>Hàm lượng:</td>
			<td style='' colspan='3' ><input id='dm_hamluong' type='text' style='width:100%' ></td>
		</tr>
		<tr>
			<td style='width:100px'>Đơn vị:</td>
			<td style='' colspan='3' ><input id='dm_donvi' type='text' style='width:100%' ></td>
		</tr>
        <tr>
            <td style='width:100px'>Đơn giá:</td>
            <td style='' colspan='3' ><input id='dm_dongia' type='number' style='width:100%' ></td>
        </tr>
		<tr>
			<td colspan='4' style='text-align:right'>
		
				<button  style='width:120px;' onclick="lammoi()" ><img  style='vertical-align:middle;width:16px;height:16pt' src='./images/iconfinder_edit-clear_15273.png' > làm mới</button>
				&nbsp
				<button  style='width:120px;' onclick="LayDanhSachDuoc()" ><img  style='vertical-align:middle;width:16px;height:16pt' src='./images/iconfinder_find_18655.png' > Tìm kiếm</button>
				&nbsp
				<button  style='width:120px;' Onclick="fr_dmduoc_ThemMoi()" ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu mới</button>
				&nbsp
				<button  style='width:120px;' Onclick="fr_dmduoc_capnhat()" ><img  style='vertical-align:middle' src='./images/iconfinder_gtk-refresh_48111.png' > Cập nhật</button>
			</td>		
		</tr>
		
		<tr>
			<td colspan='4' style='vertical-align:top;' >
				<br>
				<table border='0' style='width:100%;' >
					<tr>
						<td class='sitebar' style='width:200px;text-align:center'>DANH SÁCH </td>
						<td style='border-bottom:3px #15a3db solid'></td>
					</tr>
				</table>
				<div id='fr_dmdiachi_danhsach' style='width:100%'></div>
			</td>
		</tr>
	</table>
</html>