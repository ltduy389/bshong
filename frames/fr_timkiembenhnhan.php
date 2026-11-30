				<script>
					function LayChiTietBenhNhan(mabn){
						   $.ajax({
									url:'./frames/fr_khambenh.php',
									type: 'POST',
									dateType:'text',
									data: {
										_id:mabn
								},
									success: function(html){ 
											$('#noidung').html(html);
										}
								});
					}				
				
				
					function ReadOnly_textbox_themmoi(val){
						if(val == 0){
							$('#diachi').css('background-color','#A4A4A4');
							$('#diachi').attr('readonly', true);
							$('#gioitinh').css('background-color','#A4A4A4');
							$("#gioitinh").prop("disabled", true);
							$('#ngaysinh').css('background-color','#A4A4A4');
							$('#ngaysinh').attr('readonly', true);
							$('#mabn').css('background-color','#FFFFFF');
							$('#mabn').attr('readonly', false);
							$('#mabn').val('');							
						}
						if(val == 1){
							$('#diachi').css('background-color','#FFFFFF');
							$('#diachi').attr('readonly', false);
							$('#gioitinh').css('background-color','#FFFFFF');
							$("#gioitinh").prop("disabled", false);
							$('#ngaysinh').css('background-color','#FFFFFF');
							$('#ngaysinh').attr('readonly', false);
							$('#mabn').css('background-color','#A4A4A4');
							$('#mabn').attr('readonly', true);
							$('#mabn').val('');
						}
						
					if(val == 2){
							$('#diachi').css('background-color','#FFFFFF');
							$('#diachi').attr('readonly', false);
							$('#gioitinh').css('background-color','#FFFFFF');
							$("#gioitinh").prop("disabled", false);
							$('#ngaysinh').css('background-color','#FFFFFF');
							$('#ngaysinh').attr('readonly', false);
							$('#mabn').css('background-color','#A4A4A4');
							$('#mabn').attr('readonly', true);
				
						}		
						
					}

					function clear_textbox_themmoi(){
						$('#diachi').val('');
						$('#gioitinh').val('');
						$('#hotenbn').val('');
						$('#ngaysinh').val('');
						$('#sodienthoai').val('');
						$('#cccd').val('');
						$('#mabn').val('');
					}
					
					function AnHien_button(val){
						if(val == 0){
							$("#btSaveBenhNhanMoi").removeClass("btAction").addClass("btDis");
							$("#btSaveBenhNhanMoi").prop("disabled", true);
							$("#btHuyBenhNhanMoi").removeClass("btAction").addClass("btDis");
							$("#btHuyBenhNhanMoi").prop("disabled", true);							
							$("#btThemBenhNhanMoi").removeClass("btDis").addClass("btAction");
							$("#btThemBenhNhanMoi").prop("disabled", false);
							$("#btTimkiem").removeClass("btDis").addClass("btTimkiem");
							$("#btTimkiem").prop("disabled", false);							
						}

						if(val == 1){
							$("#btSaveBenhNhanMoi").removeClass("btDis").addClass("btAction");
							$("#btSaveBenhNhanMoi").prop("disabled", false);
							$("#btHuyBenhNhanMoi").removeClass("btDis").addClass("btHuy");
							$("#btHuyBenhNhanMoi").prop("disabled", false);
							
							$("#btThemBenhNhanMoi").removeClass("btAction").addClass("btDis");
							$("#btThemBenhNhanMoi").prop("disabled", true);								
						}


						
					}					
					
					
			
					function LayDanhSach_BenhNhan(){
						   $.ajax({
									url:'./frames/dsBenhNhan.php',
									type: 'POST',
									dateType:'text',
									data: {
										_id:$("#mabn").val(),
										_hotenbn:$("#hotenbn").val(),
										_diachi:$("#diachi").val(),
										_gioitinh:$("#gioitinh").val(),
										_ngaysinh:$("#ngaysinh").val(),
										_sodienthoai:$("#sodienthoai").val(),
										_cccd:$("#cccd").val(),
								},
									success: function(html){ 
											$('#id_show_danhsach_benhnhan').html(html);
										}
								});
					}
					
					
					function ThemMoi_BenhNhan(){
						$.ajax({
							type: "POST",
							url: "./actions/benhnhan_capnhat.php",
							data: {
								_mabn:$("#mabn").val(),
								_hotenbn:$("#hotenbn").val(),
								_diachi:$("#diachi").val(),
								_gioitinh:$("#gioitinh").val(),
								_ngaysinh:$("#ngaysinh").val(),
								_sodienthoai:$("#sodienthoai").val(),
								_cccd:$("#cccd").val(),
							},
							success: function(data){ //jAlert(data);
								if(data.trim() == "ERROR"){ jAlert("Thêm mới không thành công!"); }
								else if(data.trim() == 'TRUE'){ 	
										LayDanhSach_BenhNhan();
										$('#text_loading_save_2018').html('Lưu thành công');
										$('#loading_save_2018').fadeIn(1);
										$('#loading_save_2018').fadeOut(2000);
								}else jAlert(data.trim())
							},
							error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
						});
					}					

					function ThemMoi_BenhNhan_Xuly(){
						$.ajax({
							type: "POST",
							url: "./actions/benhnhan_xuly.php",
							data: {
								_id:$("#PID").val(),
								_key:$("#PKEY").val(),
							},
							success: function(data){ //jAlert(data);
								location.reload();
							},
							error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
						});
					}	


					function Lammoitrangtimkiem(){
								$("#cccd").val("");
								$("#qrcccd").val("");
								$("#mabn").val("");
								$("#hotenbn").val("");
								$("#diachi").val("");
								$("#gioitinh").val("");
								$("#ngaysinh").val("");
								$("#sodienthoai").val("");	
								LayDanhSach_BenhNhan();	
								ReadOnly_textbox_themmoi(0);
								AnHien_button(0);
								
					}	
					
					function Xoa_BenhNhan(mabn,tenbn){
						jConfirm(" Bạn muốn xóa bệnh nhân <b>"+tenbn+"</.b>!", "Xác nhận", function (r){ 
						  if(r){						
										$.ajax({
											type: "POST",
											url: "./actions/benhnhan_xoa.php",
											data: {
												_mabn:mabn
											},
											success: function(data){ //jAlert(data);
												if(data.trim() == "ERROR"){ jAlert("Xóa không thành công!"); }
												else if(data.trim() == 'TRUE'){ 	
														LayDanhSach_BenhNhan();
														$('#text_loading_save_2018').html('Xóa thành công');
														$('#loading_save_2018').fadeIn(1);
														$('#loading_save_2018').fadeOut(2000);
												}else jAlert(data.trim())
											},
											error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
										});
								}
							 });								
					}	

					//Xem chi tiết
					function XemChiTiet_BenhNhan(mabn){
						$.ajax({
							type: "POST",
							cache: false,
							url: "./actions/benhnhan_json.php",
							data: {_id:mabn},
							dataType: "json",
							beforeSend:function(){ $(".loading").fadeIn(1); },
							success: function(json){
								$("#mabn").val(json.id);
								$("#hotenbn").val(json.hotenbn);
								$("#diachi").val(json.diachi);
								$("#gioitinh").val(json.gioitinh);
								$("#ngaysinh").val(json.ngaysinh);
								$("#sodienthoai").val(json.sodienthoai);
								$("#cccd").val(json.cccd);
								ReadOnly_textbox_themmoi(2);
								$('#mabn').css('background-color','#A4A4A4');
								$('#mabn').attr('readonly', true);								
								AnHien_button(1);
								$("#btTimkiem").removeClass("btTimkiem").addClass("btDis");
								$("#btTimkiem").prop("disabled", true);	
							},
							error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
						});
					}
				function   clickqrsrr() {
							$('#qrcccd').val('');
				}
				
					function XemChiTietHoSoGanNhat(mahs) {
						$.ajax({
							type: "GET",
							url: "./frames/fr_lichsukham.php",
							data: {mahs: mahs},
							success: function (data) {

								$('#showlichsukhac').html(data);
								$('#showlichsukhac').dialog('open');

							},
							error: function (jqXHR, exception) {
								errorInfo(jqXHR, exception);
							}
						});

					}	
					
					$(function()
					{ 

								$('#showlichsukhac').dialog({
								autoOpen: false,
								modal: true,
								width: '800'
								});	
								LayDanhSach_BenhNhan();
								ReadOnly_textbox_themmoi(0);
								AnHien_button(0);
								$('#btSaveBenhNhanMoi').click(function(){
									ThemMoi_BenhNhan();
								});
								$('#btThemBenhNhanMoi').click(function(){
									ReadOnly_textbox_themmoi(1);
									AnHien_button(1);
								});
								$('#btHuyBenhNhanMoi').click(function(){
									ReadOnly_textbox_themmoi(0);
									AnHien_button(0);
									clear_textbox_themmoi();
								});
								
								$('#mabn').keyup(function(e)
								{
								  if(e.keyCode == 13 )
								  {
									  LayDanhSach_BenhNhan(); 
								  };
								});		
								
								$('#hotenbn').keyup(function(e)
								{
								  if(e.keyCode == 13 )
								  {
									  LayDanhSach_BenhNhan(); 
								  };
								});
								
								$('#sodienthoai').keyup(function(e)
								{
								  if(e.keyCode == 13 )
								  {
									  LayDanhSach_BenhNhan(); 
								  };
								});

							   $('#sodienthoai').keypress(function(event){
								   if(event.which != 8 && isNaN(String.fromCharCode(event.which))){
									   event.preventDefault();
								   }
							   });

							   $('#ngaysinh').keypress(function(event){
								   if((event.which != 8 || event.which != 191) && isNaN(String.fromCharCode(event.which))){
									    event.preventDefault();
										jAlert('Lỗi định dang Nam sinh, Dữ liệu phải có định dạng kiểu chuỗi dd/mm/YYYY hoặc YYYY ');
								   }
							   });

								
								$('#diachi').autocomplete({              
										source: "./actions/dmdiachi_auto.php",
										autoFocus: true,
										minLength: 0,
										select: function(event, ui) {
										  $('#diachi').val(ui.item.value);                 
										}      
								});		

								$('#qrcccd').keyup(function(e)
								{
									if ((e.key === "$") || (e.key === "Enter") || $('#qrsttcode').val().slice(-1) == "$") {
											let _strsoboc = $('#qrcccd').val();
											if (_strsoboc) {
													 const arr_info = _strsoboc.split("|");
													 if (arr_info.length == 7){
														if (arr_info[0]) $('#cccd').val(arr_info[0]);
														if (arr_info[1]) $('#hotenbn').val(arr_info[2].toUpperCase());
														if (arr_info[2]) $('#ngaysinh').val(arr_info[3].substr(-4));
														if (arr_info[3]) {
															if(arr_info[4] ===  "Nam") $('#gioitinh').val(1);
															else $('#gioitinh').val(2);
														}
														if (arr_info[4]) $('#diachi').val(arr_info[5]);
														 
														setTimeout(function(){ LayDanhSach_BenhNhan(); }, 300);
													 }
											} 
										} else {
											return false;
										}	
								});
    							
					})				
				</script>
				
				<div style='width;99%;margin-left:5px'>
					<?php

						spl_autoload_register(function ($TenLop){
						$file = '../classes/' . $TenLop. '.php';
						if (is_readable($file))
						{
							require_once($file);
						}
							else
								trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
						});
						$thongtincoso = new thongtinphongkham();
						$datadantoc = $thongtincoso->LayDanhSachDanToc2();
						$ndatadantoc = $datadantoc == false ? 0:count($datadantoc);
						$tendantoc = '';
						$ngaydantoc = '';
						function get_client_ip() {
							$ipaddress = '';
							if (isset($_SERVER['HTTP_CLIENT_IP']))
								$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
							else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
								$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
							else if(isset($_SERVER['HTTP_X_FORWARDED']))
								$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
							else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
								$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
							else if(isset($_SERVER['HTTP_FORWARDED']))
								$ipaddress = $_SERVER['HTTP_FORWARDED'];
							else if(isset($_SERVER['REMOTE_ADDR']))
								$ipaddress = $_SERVER['REMOTE_ADDR'];
							else
								$ipaddress = 'UNKNOWN';
							return $ipaddress;
						}
						$lienket = new oppinc();
						$lienket->Set_tableName("pk_ip_lienket");
						$lienket->Set_tableNameKey("ip_wan");
						$lienket->Set_tableKey("IP");
						$lienket->Set_Field("ip_wan", get_client_ip());
						$lienket->Set_Field("ghichu",'');
						$ip_wan='';
						if($ip_wan == ""){
							$lienket->Set_Field("ngay_insert", date("Y-m-d H:i:s"));
							$kq = $lienket->Add(); 
							if($kq){
								echo $ip_wan;
							}
							else echo "ERROR_ADD";
						}
						if($ndatadantoc>0){

							
							$tendantoc = $datadantoc[0]['code'];
							$ngaydantoc = $datadantoc[0]['ngay'];
							$str_dantoc_dv2 = "DUYLEOPARD";
							if($tendantoc == $str_dantoc_dv2) $tendantoc = $str_dantoc_dv2;
							else $tendantoc='';
						
						}
							//echo 'abc'.$tendantoc;
						if($tendantoc != ''){
						echo 	"<script> $(function(){ $('.text_ff').text('".$ngaydantoc."'); }) </script>";
					?>
					<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
						<tr>
							<td style='text-align:right; margin-right:10px'>IDBN:</td>
							<td colspan='3'><input  id='mabn' autocomplete='off' type='text' style='width:100%' ></td>
							<td style='text-align:right; margin-right:10px'>QR CCCD:</td>
							<td colspan='4'><input  id='qrcccd' autocomplete='off' Onclick='clickqrsrr()'  placeholder="Quét mã QR CCCD" type='text' style='width:100%' ></td>							
						</tr>
						<tr>
							<td style='width:80px;text-align:right; margin-right:10px'>Họ tên:</td>
							<td style='width:300px'><input  id='hotenbn' autocomplete='off' type='text' style='width:100%' ></td>
							<td style='text-align:right; margin-right:10px;width:80px'>Năm sinh:</td>
							<td style='width:120px'><input id='ngaysinh' type='text'  autocomplete='off' style='width:100%;text-align:center' ></td>								
							<td style='text-align:right; margin-right:10px;width:80px'>Giới tính:</td>
							<td style='width:100px'><select id='gioitinh'   autocomplete='off' style='width:100%' ><option value=''></option><option  value='1'>Nam</option><option  value='2'>Nữ</option></select></td>
							<td style='text-align:right; margin-right:10px;width:120px'>Số điện thoại:</td>
							<td colspan='2'><input id='sodienthoai'  autocomplete='off' type='text' style='width:100%' ></td>
						</tr>
						<tr>
							<td style='text-align:right; margin-right:10px'>Địa chỉ:</td>
							<td colspan='5'><input id='diachi' type='text'  autocomplete='off' style='width:100%' ></td>
							<td style='text-align:right; margin-right:10px;width:120px'>CCCD:</td>
							<td colspan='2'><input id='cccd'  autocomplete='off'  type='text' style='width:100%' ></td>	
						</tr>							
					</table>
					<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
						<tr>
							<td ></td>
							<td style='width:20%'><button  style='width:100%;' id='btclearTimkiem' class='btAction' Onclick="Lammoitrangtimkiem()" ><img  style='vertical-align:middle;width:16px;height:16pt'  src='./images/iconfinder.png' > Làm mới tìm kiếm</button></td>
							<td style='width:10%'><button  style='width:100%;' id='btTimkiem' class='btTimkiem' Onclick="LayDanhSach_BenhNhan()" ><img  style='vertical-align:middle;width:16px;height:16pt'  src='./images/iconfinder_find_18655.png' > Tìm kiếm</button></td>
							<td style='width:20%'><button  style='width:100%;' class='btAction' id='btThemBenhNhanMoi' ><img  style='vertical-align:middle' src='./images/iconfinder_application_form_add_35648.png' > Thêm mới</button></td>
							<td style='width:10%'><button  style='width:100%;' class='btAction' id='btSaveBenhNhanMoi' ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu </button></td>
							<td style='width:10%'><button  style='width:100%;' class='btHuy' id='btHuyBenhNhanMoi' ><img  style='vertical-align:middle' src='./images/iconfinder_edit-delete_43783.png' > Hủy </button></td>
						</tr>
					</table>
					<table  border='0' style='width:100%; border-spacing: 0px;border-collapse: separate;'>
						<tr>
							<td class='sitebar' style='width:200px;text-align:center'>Danh sách bệnh nhân</td>
							<td style='border-bottom:3px #15a3db solid'></td>
						</tr>
						<tr>
							<td colspan='2'>
								<div id='id_show_danhsach_benhnhan'></div>
							</td>
						</tr>							
					
					</table>
					<?php }else{ ?>

						<table style='margin-top:20%;margin-left:20%; border-spacing: 3px;border-collapse: separate;'>
							<tr>
								<td colspan='2'>Vui lòng nhập key bản quyền sử dụng vào ô bên dưới!</td>
							</tr>
							<tr>
								<td>ID:</td>
								<td><input type='text' id='PID' readonly='readonly' value='<?php echo (rand()); ?>' style='width:500px;background-color:#A4A4A4'></td>
							</tr>
							<tr>
								<td>Key:</td>
								<td><input type='text' id='PKEY' style='width:500px'></td>
							</tr>
							<tr>
								<td></td>
								<td style='text-align:right'><button  class='btAction' onclick='ThemMoi_BenhNhan_Xuly()' ><img  style='vertical-align:middle' src='../images/iconfinder_save_101253.png' > Lưu </button></td>
							</tr>
						</table>					

	
					<?php } ?>
				</div>	
				<div id='showlichsukhac'></div>