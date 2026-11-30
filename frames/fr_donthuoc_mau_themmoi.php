<?php

	date_default_timezone_set('Asia/Ho_Chi_Minh');
	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){ require_once($file); }else trigger_error('The class ' . $TenLop . ' or the file ' . $TenLop . ' failed to spl_autoload');
	});
	
	if(isset($_POST["_madt"])) $madt = $_POST["_madt"]; else $madt = "";
?>
<script>

	function fr_donthuoc_anhien(){
			if($('#madt_mau').val() == ''){	

				$('#fr_donthuoc_songaykedon').css('background-color','#FFFFFF');
				$('#fr_donthuoc_songaykedon').attr('readonly', false);
				$('#fr_donthuoc_toathuocmau').css('background-color','#FFFFFF');
				$("#fr_donthuoc_toathuocmau").prop("disabled", false);	
				
				$('#fr_donthuoc_tenthuoc').css('background-color','#A4A4A4');
				$('#fr_donthuoc_tenthuoc').attr('readonly', true);		
				
				$('#fr_donthuoc_dvt').css('background-color','#A4A4A4');
				$('#fr_donthuoc_dvt').attr('readonly', true);		
				$('#fr_donthuoc_cachdungthuoc').css('background-color','#A4A4A4');
				$('#fr_donthuoc_cachdungthuoc').attr('readonly', true);
				$('#fr_donthuoc_soluong').css('background-color','#A4A4A4');
				$('#fr_donthuoc_soluong').attr('readonly', true);			

			}else{
				$('#fr_donthuoc_songaykedon').css('background-color','#A4A4A4');
				$('#fr_donthuoc_songaykedon').attr('readonly', true);
				$('#fr_donthuoc_toathuocmau').css('background-color','#A4A4A4');
				$("#fr_donthuoc_toathuocmau").prop("disabled", true);
				
				$('#fr_donthuoc_tenthuoc').css('background-color','#FFFFFF');
				$('#fr_donthuoc_tenthuoc').attr('readonly', false);		
				
				$('#fr_donthuoc_dvt').css('background-color','#FFFFFF');
				$('#fr_donthuoc_dvt').attr('readonly', false);		
				$('#fr_donthuoc_cachdungthuoc').css('background-color','#FFFFFF');
				$('#fr_donthuoc_cachdungthuoc').attr('readonly', false);
				$('#fr_donthuoc_soluong').css('background-color','#FFFFFF');
				$('#fr_donthuoc_soluong').attr('readonly', false);	
						
			}
	}	



	//Lấy danh sách Đơn Thuốc//
	function fr_donthuoc_quaylai(){
		$.ajax({
			type: "POST",
			url: "./frames/fr_donthuoc_mau.php",
			success : function(result){ $('#show_danhmuc').html(result); },
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}


	//Lấy danh sách Đơn Thuốc//
	function fr_donthuoc_LayDanhSachKeDon(){
		$.ajax({
			type: "POST",
			url: "./frames/dsDonThuocMau_Chitiet.php",
			data:{_madt:$("#madt_mau").val()},
			success : function(result){ $('#fr_donthuoc_dsDonThuoc').html(result); },
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}


	//Tạo mới đơn thuốc//
	function fr_donthuoc_ThemMoiDonThuoc(){
		if($('#fr_donthuoc_toathuocmau').val() == ''){ jAlert('Vui lòng nhập vào tên đơn thuốc mẫu'); return false; }		
		$.ajax({
			type: "POST",
			url: "./actions/donthuoc_mau_capnhat.php",
			data: {
				_tendonmau:$("#fr_donthuoc_toathuocmau").val(),
				_songayuong:$('#fr_donthuoc_songaykedon').val(),
			},
			success: function(data){ //jAlert(data);
				if(data == "ERROR"){
					$('#text_loading_save_2018').html('Thêm mới không thành công!');
					$('#loading_save_2018').fadeIn(1);
					$('#loading_save_2018').fadeOut(2000);
				}
				else{ $("#madt_mau").val(data.trim());fr_donthuoc_anhien();}
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}


	//Tạo mới đơn thuốc//
	function fr_donthuoc_SaveDonThuoc(){	
		$.ajax({
			type: "POST",
			url: "./actions/donthuoc_mau_capnhat.php",
			data: {
				_madt:$("#madt_mau").val(),
				_tinhtrang:'1',
			},
			success: function(data){ //jAlert(data);
				if(data == "ERROR"){
					$('#text_loading_save_2018').html('Thêm mới không thành công!');
					$('#loading_save_2018').fadeIn(1);
					$('#loading_save_2018').fadeOut(2000);
				}
				else{
					$('#madt_mau').val('');
					fr_donthuoc_LayDanhSachKeDon();
					fr_donthuoc_anhien();
					LayDonThuocMauKhambenh();
					fr_donthuoc_quaylai();
					
				}
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}


	function fr_donthuoc_gotat_cachdungthuoc(kytu){
		$.ajax({
			type: "GET",
			cache: false,
			url: "./actions/dmcachdungthuoc_json.php",
			data: {_kytu:kytu},
			dataType: "json",
			success: function(json){
				if(json.kytu != ''){
					$('#fr_donthuoc_cachdungthuoc').val(json.cachdung); 
					if(json.quydoi == 1){
							var soluong = parseInt($('#fr_donthuoc_songaykedon').val())*parseInt(json.slquydoi);
							$('#fr_donthuoc_soluong').val(soluong);
					}else $('#fr_donthuoc_soluong').val(json.slquydoi);						
				}
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});			
	}


	function  fr_donthuoc_kedonthuoc(){
		if($("#fr_donthuoc_tenthuoc").val().trim() == '') { jAlert('Chưa nhập tên thuốc !');return false;}
		if($("#fr_donthuoc_cachdungthuoc").val().trim() == '') { jAlert('Chưa nhập cách dùng thuốc !');return false;}
		if($("#fr_donthuoc_soluong").val().trim() == '') { jAlert('Chưa nhập số lượng thuốc !');return false;}
		$.ajax({
			type: "POST",
			url: "./actions/donthuoc_mau_chitiet_capnhat.php",
			data: {
				_madt:$("#madt_mau").val(),
				_mathuoc:$("#fr_donthuoc_mathuoc").val(),
				_tenthuoc:$("#fr_donthuoc_tenthuoc_view").val(),
				_donvi:$("#fr_donthuoc_dvt").val(),
				_cachdung:$("#fr_donthuoc_cachdungthuoc").val(),
				_soluong:$("#fr_donthuoc_soluong").val(),

			},
			success: function(data){
				if(data.trim() == "ERROR"){ 
						$('#text_loading_save_2018').html('Kê thuốc không thành công!');
						$('#loading_save_2018').fadeIn(1);
						$('#loading_save_2018').fadeOut(2000);
				}
				else if(data.trim() == "TRUE") { fr_donthuoc_LayDanhSachKeDon(); }
				else{ jAlert(data); }
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}		


	function fr_donthuoc_gotat_cachdungthuoc(kytu){
		$.ajax({
			type: "GET",
			cache: false,
			url: "./actions/dmcachdungthuoc_json.php",
			data: {_kytu:kytu},
			dataType: "json",
			success: function(json){
				if(json.kytu != ''){
					$('#fr_donthuoc_cachdungthuoc').val(json.cachdung); 
					if(json.quydoi == 1){
							var soluong = parseInt($('#fr_donthuoc_songaykedon').val())*parseInt(json.slquydoi);
							$('#fr_donthuoc_soluong').val(soluong);
					}else $('#fr_donthuoc_soluong').val(json.slquydoi);						
				}
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});			
	}
	
	//Xóa Thuốc//
	function fr_donthuoc_XoaThuocDonMau_Chitiet(madt,tenthuoc){

		jConfirm(" Xác nhận <b>"+tenthuoc+"</b>", "Cảnh Báo", function (r){ 
		  if(r){		
					$.ajax({
						type: "POST",
						url: "./actions/donthuoc_mau_chitiet_xoa.php",
						data:{_madt_mau:madt},
						success : function(result){
							if(result.trim() == ""){ fr_donthuoc_LayDanhSachKeDon();}
							else{ jAlert(result); }
						},
						error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
					});
				}
        });

	}


	
	$(function()
	{
		fr_donthuoc_anhien();
		fr_donthuoc_LayDanhSachKeDon();
	   $("#fr_donthuoc_tenthuoc").autocomplete({
			source: function(request, response){
				$.ajax({
					dataType: "json",
					type: "GET",
					url: "./actions/dmthuoc_auto.php",
					data:{
						term: request.term,
					},
					success: function(data){
						response(data);
					}
				});
			},
			minLength: 0,
			select: function(event, ui){
				$('#fr_donthuoc_mathuoc').val(ui.item.id);
				$('#fr_donthuoc_tenthuoc').val(ui.item.view);
				$('#fr_donthuoc_tenthuoc_view').val(ui.item.value_tenbietduoc);
				var donvithuoc = ui.item.donvi.toLowerCase();
				$('#fr_donthuoc_dvt').val(ui.item.donvi);
				event.preventDefault();
				if(event.keyCode=='13'){
					setTimeout(function(){$('#fr_donthuoc_cachdungthuoc').focus(); }, 300);
				  
				} 
				if(event.keyCode=='9'){
				  $('#fr_donthuoc_cachdungthuoc').focus();
				} 
			}
		}).data("ui-autocomplete")._renderItem = function(ul, item) {
			var highlighted_tbd = String(item.value_tenbietduoc).replace( new RegExp(this.term, "gi"),"<strong style='color:#009AFD'>$&</strong>");
			var highlighted_tg = String(item.value_tengoc + " | " + (item.dongia ?? 0) + " VND").replace( new RegExp(this.term, "gi"),"<strong style='color:#009AFD'>$&</strong>");
			return $("<li></li>")
				.data("item.autocomplete", item)
				.append("<a style='font-family:NotoSans;width:500px'>" + highlighted_tbd + " (" + item.donvi + ")"
						+ "<br><label style='font-size:9pt'>"
						+ highlighted_tg + "</label>" + "</a>")
				.appendTo(ul);
		};		

		$('#fr_donthuoc_cachdungthuoc').keyup(function(e){
					if(e.keyCode=='13'){
						fr_donthuoc_gotat_cachdungthuoc($(this).val());
						$('#fr_donthuoc_soluong').focus();
					} 			
		})	

		$('#fr_donthuoc_soluong').keyup(function(e){
					if(e.keyCode=='13'){
					 // $('#btKethuoc').focus();
						fr_donthuoc_kedonthuoc();
						setTimeout(function(){$("#fr_donthuoc_tenthuoc").val(''),$("#fr_donthuoc_tenthuoc").focus();$("#fr_donthuoc_tenthuoc_view").val('');$("#fr_donthuoc_mathuoc").val('');$("#fr_donthuoc_cachdungthuoc").val(''); }, 300);
					} 			
		})	


		$('#fr_donthuoc_cachdungthuoc').autocomplete({              
				source: "./actions/dmcachdungthuoc_auto.php",
				autoFocus: true,
				minLength: 0,
				select: function(event, ui) {
				  $('#fr_donthuoc_cachdungthuoc').val(ui.item.value); 
				  if(ui.item.quydoi == 1){
						var soluong = parseInt($('#fr_donthuoc_songaykedon').val())*parseInt(ui.item.id);
						$('#fr_donthuoc_soluong').val(soluong);
				  }else $('#fr_donthuoc_soluong').val(ui.item.id);	
				}      
		});

		
	})
</script>

<html>
<input type='text' style='display:none' id='madt_mau' value='<?php echo $madt ?>' >
	<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
		<tr>
			<td style='height:400px;vertical-align:text-top'>
				<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
					<tr>
						<td colspan='4'>
							<table border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;' >
								<tr>
									<td style='width:120px'>Số ngày kê đơn:</td>
									<td style='width:50px'><input  id='fr_donthuoc_songaykedon' type='text' style='width:100%;padding-left:10px' Value='7' ></td>
									<td style='width:130px'>&nbsp; Tên toa thuốc: </td>
									<td><input type='text' id='fr_donthuoc_toathuocmau' style='width:100%' ></td>														
								</tr>
								<tr>
									<td colspan='4' >
										<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
											<td></td>
											<td style='width:25%'><button  style='width:100%;' class='btAction' onclick='fr_donthuoc_ThemMoiDonThuoc()' id='fr_donthuoc_btTaoHoSoMoi' ><img  style='vertical-align:middle' src='./images/iconfinder_application_form_add_35648.png' > Tạo đơn mới </button></td>
											<td style='width:15%'><button  style='width:100%;' class='btAction' onclick='fr_donthuoc_SaveDonThuoc()' id='fr_donthuoc_btSaveDonThuocMau' ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu </button></td>
											<td style='width:25%'><button  style='width:100%;' class='btTimkiem' onclick='fr_donthuoc_quaylai()' id='btQuayLai' ><img  style='vertical-align:middle' src='./images/iconfinder_42_62699.png' > Quay lại </button></td>
										</table>
									</td>										
								</tr>
								<tr>
									<td colspan='4' style='border-bottom:2px #15a3db solid;height:5px;' ></td>
								</tr>
							</table>	
							<table class='tb_danhsach'>
								<tr  style='background-color:#41c0f2'>
									<td  style="vertical-align:middle;text-align:center;width:3%">STT</td>
									<td  style="vertical-align:middle;text-align:center;width:30%">Tên thuốc</td>
									<td  style="vertical-align:middle;text-align:center;;width:10%">ĐVT</td>
									<td  style="vertical-align:middle;text-align:center;">Cách dùng thuốc</td>
									<td  style="vertical-align:middle;text-align:center;;width:8%">Số lượng</td>
									<td  style="vertical-align:middle;text-align:center;;width:3%"></td>
								</tr>
								<tr style='display:none'><td cols='6'><input type='text' id='fr_donthuoc_mathuoc' value='' ><input type='text' id='fr_donthuoc_tenthuoc_view' value='' ></td></tr>
								<tr >
									<td colspan='2' style="vertical-align:middle;"><input placeholder="Gõ tên thuốc vào đây"  id='fr_donthuoc_tenthuoc' type='text' style='width:100%;padding-left:10px' Value='' ></td>
									<td  style="vertical-align:middle;text-align:center;;width:5%"><input  id='fr_donthuoc_dvt' type='text' style='width:100%;padding-left:10px;text-align:center' Value='' ></td>
									<td  style="vertical-align:middle;text-align:center;"><input  id='fr_donthuoc_cachdungthuoc' type='text' style='width:100%;padding-left:10px' Value='' ></td>
									<td  style="vertical-align:middle;text-align:center;;width:8%"><input  id='fr_donthuoc_soluong' type='text' style='width:100%;padding-left:10px;text-align:center' Value='' ></td>
									<td  style="vertical-align:middle;text-align:center;;width:3%"><button  id='fr_donthuoc_btKethuoc' class='btAction_kedon' onclick='fr_donthuoc_kedonthuoc()' style='width:100%;'>&#8595;</button></td>
								</tr>

							</table>
							<table id='fr_donthuoc_dsDonThuoc' class='tb_danhsach'></table>
						</td>									
					</tr>
				</table>
			</td>
		</tr>
	</table>
</html>