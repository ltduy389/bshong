
<script>
	//L?y danh sách Ðon Thu?c//
	function LayDanhSachDungThuoc(){
		$.ajax({
			type: "POST",
			url: "./frames/dsCachDungThuoc.php",
			data:{_page:$('#tranghientai').val(),_kytu:$('#fr_dmcachdung_kytu').val(),_cachdung:$('#fr_dmcachdung_cachdung').val()},
			success : function(result){ $('#fr_dmcachdung_danhsach').html(result); },
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	//Thêm m?i
	function fr_dmcachdung_ThemMoi(){
		if($("#fr_dmcachdung_kytu").val() == '') {jAlert('Chua nh?p ký t? gõ t?t! <br>Vui lòng ki?m tra l?i !'); return false ;}
		else if($("#fr_dmcachdung_kytu").val().length <2 ){jAlert('Ký t? gõ t?t ph?i có d? dài ít nh?t là 2 ký t?! <br>Vui lòng ki?m tra l?i !'); return false ;}
		if($("#fr_dmcachdung_cachdung").val() == '') {jAlert('Chua nh?p cách dùng thu?c! <br>Vui lòng ki?m tra l?i !'); return false ;}
		$.ajax({
			type: "POST",
			url: "./actions/dmcachdungthuoc_capnhat.php",
			data: {
				_kytu:$("#fr_dmcachdung_kytu").val(),
				_cachdung:$("#fr_dmcachdung_cachdung").val(),
				_donvidung:$("#fr_dmcachdung_dvt").val(),
				_quydoi:$("#fr_dmcachdung_tudongquydoi").val(),
				_slquydoi:$("#fr_dmcachdung_slquydoi").val(),
			},
			success: function(data){
				if(data == "ERROR"){ jAlert("Thêm m?i không thành công!"); }
				else if(data == "TRUE"){
						$("#fr_dmcachdung_kytu").val('');
						$("#fr_dmcachdung_cachdung").val('');
						$("#fr_dmcachdung_dvt").val('');
						$("#fr_dmcachdung_tudongquydoi").val('1');
						$("#fr_dmcachdung_slquydoi").val('2');
						$('#text_loading_save_2018').html('Luu thành công!');
						$('#loading_save_2018').fadeIn(1);
						$('#loading_save_2018').fadeOut(2000);
						LayDanhSachDungThuoc();
				}else jAlert(data);
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	function XoaCachdung(code,tendiachi){
		jConfirm(" Xác nh?n xóa gõ t?t : <b>"+tendiachi+"</b>", "C?nh Báo", function (r){ 
			if(r){		
					$.ajax({
						type: "POST",
						url: "./actions/dmcachdungthuoc_xoa.php",
						data:{_id:code},
						success : function(result){
							if(result.trim() == ""){ LayDanhSachDungThuoc()}
							else{ jAlert(result); }
						},
						error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
					});
				}
        });
	}
	
	$(function()
	{
		LayDanhSachDungThuoc();
         /* GO TO PAGE */
        $('.ClickPage').livequery('click',function() {
                var page = $(this).attr('val');
                $('#tranghientai').attr('value',page);
                LayDanhSachDungThuoc();
        });	

        $('#fr_dmcachdung_kytu').keyup(function(e)
        {
          if(e.keyCode == 13 )
          {
				$('#tranghientai').attr('value',1);
                LayDanhSachDungThuoc();
          };
		  
        });	
		
        $('#fr_dmcachdung_cachdung').keyup(function(e)
        {
          if(e.keyCode == 13 )
          {
				$('#tranghientai').attr('value',1);
                LayDanhSachDungThuoc();
          };
		  
        });			

	})
</script>
<input type='text' style='display:none' id='tranghientai' value='1' >
<html>
	<table border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;' >
		<tr>
			<td style='width:100px;text-align:right'>Ký tự:</td>
			<td  style='width:120px;'><input type='text' placeholder="Ký tư gõ tắt" id='fr_dmcachdung_kytu' style='width:100%'></td>
			<td style='width:60px;text-align:right'>Đơn vị:</td>
			<td  style='vertical-align:top;'><input type='text' placeholder="Ðơn vị dùng" id='fr_dmcachdung_dvt' style='width:100%'></td>
		</tr>
		<tr>
			<td style='text-align:right'>Cách dùng:</td>
			<td  style='vertical-align:top;' colspan='3'><input type='text' placeholder="hướng dẫn dùng" id='fr_dmcachdung_cachdung' style='width:100%'></td>
		</tr>
		<tr>
			<td style='width:40px;text-align:right'>SL quy đổi:</td>
			<td  style='width:120px;vertical-align:top;'><input type='text' placeholder="Số lượng quy đổi" id='fr_dmcachdung_slquydoi' style='width:100%'></td>
			<td style='width:60px;text-align:right'>Quy đổi:</td>
			<td  style='vertical-align:top;'><select style='width:100%' id='fr_dmcachdung_tudongquydoi' ><option value='1'>Tư dộng nhân sô lượng khi kê don (SL Quy đổi x số ngày kê)</option><option value='0'>Lấy số lương quy đổi làm số lượng kê don</option></select></td>
		</tr>
	</table>
	<br>
	<table border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;' >
		<tr>
			<td colspan='4' style='text-align:right'>
				<button  style='width:120px;margin-right:10px' id='fr_dmcachdung_timkiem' onclick="LayDanhSachDungThuoc()" ><img  style='vertical-align:middle;width:16px;height:16pt' src='./images/iconfinder_find_18655.png' > Tìm kiếm</button>
				<button  style='width:120px;' id='fr_dmcachdung_luumoi' Onclick="fr_dmcachdung_ThemMoi()" ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Luu mới</button>							
			</td>
		</tr>
	</table>
	<table border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;' >
		<tr>
			<td colspan='4' style='vertical-align:top;' >
				<br>
				<table border='0' style='width:100%;' >
					<tr>
						<td class='sitebar' style='width:200px;text-align:center'>DANH SÁCH </td>
						<td style='border-bottom:3px #15a3db solid'></td>
					</tr>
				</table>
				<div id='fr_dmcachdung_danhsach' style='width:100%'></div>
			</td>
		</tr>
	</table>
</html>