<?php
	if(!isset($_SESSION)) { session_start(); }
	$sql = ' SELECT * FROM pk_cauinhsieuam WHERE 1';
	$service = new dataservice();
	$data = $service->ExecuteQuery($sql);
	$phangiai = $data[0]['phangiai'];
	$array_phangiai = explode('x',$phangiai);
	
	$vks = new pk_vungkhaosatsieuam();
	$datavks = $vks->LayDanhSach('','','');
	$ndatavks = $datavks == false ? 0:count($datavks);
?>
	<style>
	.zoom_img:hover{text-decoration: underline;}
	</style>
	<script language="JavaScript">
		var sa2017_array_hinh = [];

		function LayDanhSachPhieuSA(maphieusa){
				$.ajax({
					url:'./frames/dsAnhSieuAm.php',
					type: 'POST',
					dateType:'text',
					data:{maphieusa:maphieusa},
					success: function(html){ 
							$('#show_anhsieuam').html(html);
						}
				});	
		};


		function LayDanhSachLichSuSieuAm(mabn){
			
				$.ajax({
					url:'./frames/dsLichSuSieuAm.php',
					type: 'POST',
					dateType:'text',
					data:{_mabn:mabn},
					success: function(html){ 
							//jAlert(html);
							$('.table_lichsu_sieuam').html(html);
						}
				});	
		};


	//Xem chi tiết
	function XemChiTietSieuAm(maphieusa){
		$.ajax({
			type: "GET",
			url: "./frames/fr_lichsusieuam.php",
			data: {maphieusa:maphieusa},
			success: function(data){
				
				$('#showlichsusieuam').html(data);
				$('#showlichsusieuam').dialog('open');
				
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
		
	}


		function capnhatcauhinhsieuam(){
				$.ajax({
					url:'./actions/cauhinhsieuam_xuly.php',
					type: 'POST',
					dateType:'text',
					data:{macauhinh:'cauhinh1',phangiai:$('#cauhinhsieuam').val()},
					success: function(html){ 
							//jAlert(html);
							$('#showcauhinh').dialog('close');
							location.reload();
						}
				});	
		};

		function Cauhinhcamerasieuam(){
				$.ajax({
					url:'./frames/fr_cauhinhsieuam.php',
					type: 'POST',
					dateType:'text',
					success: function(html){ 
							$('#showcauhinh').html(html);
							$('#showcauhinh').dialog('open');
						}
				});	
		};

		function Taomoiphieusieuam(){
				$.ajax({
					url:'./actions/pk_sieuam_capnhat.php',
					type: 'POST',
					dateType:'text',
					data:{_mabn:$("#mabn").val()},
					success: function(data){ 
							$('#maphieusa').val(data);
							anhien_formsieuam_button();
							sa2017_array_hinh = [];
						}
				});	
		};

		function Luuphieusieuam(inphieu){
				if(sa2017_array_hinh.length == 0){	
					$(".img_sa").each(function () {                  
						var imageURI = $(this).attr('src'); 
						sa2017_array_hinh.push(imageURI);
					});
				}	 
				var maphieusa = $("#maphieusa").val();
				$.ajax({
					url:'./actions/pk_sieuam_capnhat.php',
					type: 'POST',
					dateType:'text',
					data:{
						_maphieusa:$("#maphieusa").val(),
						_ngaysa:$("#ngaysa").val(),
						_vungmota:CKEDITOR.instances['KetQua'].getData(),
						_ketluan:$("#ketluansieuam").val(),
						_nguoithuchien:'<?php echo $_SESSION["tennguoidung_pkdk"] ?>',
						_manguoithuchien:'<?php echo $_SESSION["manguoidung_pkdk"] ?>',
						_tenvungkhaosat:$("#vungkhaosat option:selected").text(),
						_mavks:$("#vungkhaosat").val(),
						_path_luuanhsa:sa2017_array_hinh,
					},
					success: function(data){ //jAlert(data.trim());
							if(data.trim() != 'ERROR_ADD' && data.trim() != 'ERROR_UPDATE' && data.trim() != 'ERROR'){
								$('#maphieusa').val('');
								anhien_formsieuam_button();
								CKEDITOR.instances['KetQua'].setData('');
								if(inphieu.trim() == 1){
									var path = './frames/In_phieusieuam_khoA4ngang.php?maphieusa='+maphieusa; 
									window.open(path,'mywindow','width=800,height=800');	
								}
								LayDanhSachLichSuSieuAm($('#mabn').val());
							}else jAlert(data.trim());
						}
				});	
		};


		const video = document.querySelector('#video');
		const widthInput = '<?php echo $array_phangiai[0] ?>';
		const heightInput = '<?php echo $array_phangiai[1] ?>';
		let stream;
		const canvas =document.querySelector('#canvas');
		
		const vgaConstraints = {			
		  video: {width: {exact: widthInput},height: {exact: heightInput}}
		};

		function luutemp_anhchup(base64img){
			var tenimg = Math.random().toString(36).substring(7);
			var html =	"<table class='tb_img_sieuam' value='0' id='IMG_"+tenimg+"' border='1' style='width:80px;margin-left:10px;margin-top:10px;float:left;cursor:pointer;'>"+
							"<tr><td style='font-size:9pt;text-align:center;color:#FFFFFF'><lable class='zoom_img'  onClick=\"zoom('"+base64img+"')\"  > Zoom</lable></td><td style='text-align:center;color:red;background-color:#FFFFFF' onClick=\"remove_img('IMG_"+tenimg+"')\" >X</td></tr>"+
							"<tr><td colspan='2' style='height:60px' ><img  class='img_sa'  tbid='IMG_"+tenimg+"' value='0' src='"+base64img+"' style='width:100%;height:100%' ></td></tr>"+
							"<tr><td colspan='2' style='height:20px;text-align:center;color:#FFFFFF;font-size:8pt'>IMG_"+tenimg+".jpg</td></tr>"+
						"</table>";					
			var html_hientai = html + $('#show_anhsieuam').html();	
			$('#show_anhsieuam').html(html_hientai);			
		}

		
		function gotStream(mediaStream) {
		
		  stream = window.stream = mediaStream; // stream available to console
		  video.srcObject = mediaStream;
		  const track = mediaStream.getVideoTracks()[0];
		  const constraints = track.getConstraints();

		}

		function zoom(link){	
				$('#zoomtemp').attr('src',link);
				$('#zoom').dialog('open');
		}

		function remove_img(PID){	
                jConfirm(" Bạn muốn xóa ảnh siêu âm <b>"+PID+"</b> này", "Cảnh Báo", function (r){ 
                  if(r){
							var PID_ID = '#'+PID;
							var code = $(PID_ID).find("img").attr('src');
							remove_array_value(sa2017_array_hinh,code);
							//jAlert(PID_ID);
							$(PID_ID).remove();
							$.ajax({
								url:'./frames/ghifile.php',
								type: 'POST',
								dateType:'text',
								data:{xuly:'3',tenfile:$('#maphieusa').val(),code:code}
							});								
							
						 }
                    });						
		}


		function getMedia(constraints) {
		  if (stream) {
			stream.getTracks().forEach(track => {
			  track.stop();
			});
		  }
			if (navigator.getUserMedia) {
					  navigator.mediaDevices.getUserMedia(constraints)
						  .then(gotStream)
						  .catch(e => {
							errorMessage('getUserMedia', e.message, e.name);
						  });
			} else {
			   console.log("getUserMedia not supported");
			}				 
		}



		function imageIsLoaded(e) {
			luutemp_anhchup(e.target.result);
			var basedata = e.target.result;
			xml('2',$('#maphieusa').val(),basedata);	
		};


	function anhien_formsieuam_button(){	
		if($('#maphieusa').val() == ''){
			$("#taomoisieuam").removeClass("btDis").addClass("btAction");
			$("#taomoisieuam").prop("disabled", false);				
			$("#luusieuam").removeClass("btAction").addClass("btDis");
			$("#luusieuam").prop("disabled", true);				
			$("#luuvainsieuam").removeClass("btAction").addClass("btDis");
			$("#luuvainsieuam").prop("disabled", true);		
			$("#huysieuam").removeClass("btAction").addClass("btDis");
			$("#huysieuam").prop("disabled", true);	

			$('#ngaysa').css('background-color','#A4A4A4');
			$('#ngaysa').attr('readonly', true);		
			$('#maphieusa').css('background-color','#A4A4A4');
			$('#maphieusa').attr('readonly', true);
			$('#vungkhaosat').css('background-color','#A4A4A4');
			$("#vungkhaosat").prop("disabled", true);	
			$('#vungkhaosat').val('');
			$('#show_anhsieuam').html('');
			
			
		}else{
			$("#taomoisieuam").removeClass("btDis").addClass("btDis");
			$("#taomoisieuam").prop("disabled", true);				
			$("#luusieuam").removeClass("btDis").addClass("btAction");
			$("#luusieuam").prop("disabled", false);		
			$("#luuvainsieuam").removeClass("btDis").addClass("btAction");
			$("#luuvainsieuam").prop("disabled", false);				
			$("#huysieuam").removeClass("btDis").addClass("btHuy");
			$("#huysieuam").prop("disabled", false);	

			$('#ngaysa').css('background-color','#FFFFFF');
			$('#ngaysa').attr('readonly', false);	
			$('#vungkhaosat').css('background-color','#FFFFFF');
			$("#vungkhaosat").prop("disabled", false);				
		}	
	}

	function laymotavks(mavks)
	{ 
		$.ajax({
		type: "POST",
		cache: false,
		url: "./actions/laymota_vks.php",
		data: {mavks:mavks
		},
		dataType: "json",
		success: function(json){ 
			CKEDITOR.instances['KetQua'].setData(json.mota);
			$('#ketluansieuam').text(json.ketluan);
		}                    
	  });
				  
	}; 

	function Layphieusieuamchitiet(maphieusa)
	{ 
		$.ajax({
		type: "POST",
		cache: false,
		url: "./actions/pk_phieusieuam_json.php",
		data: {_maphieusa:maphieusa
		},
		dataType: "json",
		success: function(json){ 
			CKEDITOR.instances['KetQua'].setData(json.vungmota);
			$('#ketluansieuam').text(json.ketluan);
			$('#ngaysa').val(json.ngaysa);
			$('#vungkhaosat').val(json.mavks);
			$('#maphieusa').val(json.maphieusa);
			anhien_formsieuam_button();
			$('#showlichsusieuam').dialog('close');
			LayDanhSachPhieuSA($('#maphieusa').val());	
			sa2017_array_hinh = [];
		}                    
	  });
				  
	}; 
		
	function clear_form_sieuam(){
				$('#ngaysa').val('<?php echo date("d/m/Y H:i") ?>');
				CKEDITOR.instances['KetQua'].setData('');
				$('#vungkhaosat').val('');
				$('#maphieusa').val('');
				$('#show_anhsieuam').html('');
				sa2017_array_hinh = [];
	}


	//Xóa Thuốc//
	function XoaPhieuSa(ngaykham,maphieusa){
		jConfirm(" Xác nhận <b>"+ngaykham+"</b>", "Cảnh Báo", function (r){ 
		  if(r){		
					$.ajax({
						type: "POST",
						url: "./actions/pk_phieusieuam_xoa.php",
						data:{_maphieusa:maphieusa},
						success : function(result){
							if(result.trim() == ""){  LayDanhSachLichSuSieuAm($('#mabn').val())}
							else{ jAlert(result); }
						},
						error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
					});
					if($('#maphieusa').val() == maphieusa){
						clear_form_sieuam();
						anhien_formsieuam_button();
					}
				}
        });

	}
		
		
	function inlaiketqua(maphieusa){
		var path = './frames/In_phieusieuam_khoA4ngang.php?maphieusa='+maphieusa; 
		window.open(path,'mywindow','width=800,height=800');			
	}	
		$(function()
		{	
			CKEDITOR.replace('KetQua',{height:'400px'},{autoGrow_minHeight:300});		
			LayDanhSachPhieuSA($('#maphieusa').val());	
			LayDanhSachLichSuSieuAm($('#mabn').val());
			anhien_formsieuam_button();
			
			$('#zoom').dialog({
			  autoOpen: false,
			  modal: true,
			  width: '620',
			  height: '490',
			});	

			$('#showlichsusieuam').dialog({
			  autoOpen: false,
			  modal: true,
			  width: '1200',
			});	
			
			$('#showcauhinh').dialog({
			  autoOpen: false,
			  modal: true,
			  width: '300',
			  height: '150',
			});
			
			video.style.width = '320';


			$('#tankshot').click(function(){
			  if($('#maphieusa').val() != ''){
				  canvas.width = video.videoWidth;
				  canvas.height = video.videoHeight;
				  canvas.getContext('2d').drawImage(video, 0, 0);
				  // Other browsers will fall back to image/png
				  var basedata = canvas.toDataURL('image/webp');
				  var maphieusa = $('#maphieusa').val();
				  xml('2',maphieusa,basedata);				  
				  luutemp_anhchup(basedata)	;	
			  }else jAlert('Chưa khởi tạo phiếu kết quả siêu âm !<br> Vui lòng ấn tạo phiếu mới !');
			});
			
		   $('.img_sa').livequery('click',function(){
				var sa2017_value_tb = $(this).attr('value');
				var tbid = '#'+$(this).attr('tbid');
				if(sa2017_value_tb == 0){
					$(tbid).css('opacity','0.5');
					$(tbid).css('background-color','#5EBF60');
					$(this).attr('value','1');
					sa2017_array_hinh.push($(this).attr('src'));
				}
				else {$(tbid).css('opacity','1');$(this).attr('value',0);$(tbid).css('background-color','#36B5E7');remove_array_value(sa2017_array_hinh,$(this).attr('src'))}
				//print_r(sa2017_array_hinh);
		   });	



			$("#file_sieuam").change(function() {
				if (this.files && this.files[0]) {
					var reader = new FileReader();

					reader.onload = imageIsLoaded;
					reader.readAsDataURL(this.files[0]);
				}
			});	
			
			$('#sa2017_taianhlen').click(function(){
				if($('#maphieusa').val() != ''){
					$("#file_sieuam").click();
				}else jAlert('Chưa khởi tạo phiếu kết quả siêu âm !<br> Vui lòng ấn tạo phiếu mới !');
			});
			
			$('#vungkhaosat').change(function(){
				laymotavks($(this).val());
			})
			
			getMedia(vgaConstraints);
			//LayDanhSachLichSu($("#mabn").val());
			$('#huysieuam').click(function(){
				XoaPhieuSa($('#ngaysa').val(),$('#maphieusa').val());
			})
			
		})
		
	</script>
						
						<table border='1' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
							<tr>
								<td style='height:400px;vertical-align:text-top' rowspan='4' >
									<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
										<tr>
											<td style='width:100px;text-align:right; margin-right:10px'>Ngày SA:</td>
											<td style='width:180px'><input  id='ngaysa' class='ngaytim' type='text' style='width:100%;padding-left:10px' Value='<?php echo date('d/m/Y H:i') ?>' ></td>
											<td style='width:100px;text-align:right; margin-right:10px'>SAID:</td>
											<td ><input type='text' id='maphieusa' readonly='readonly' value='' ></td>
										</tr>
										<tr>
											<td style='width:100px;text-align:right; margin-right:10px'>Vùng khảo sát:</td>
											<td colspan='3'>
												<select id='vungkhaosat' style='width:100%' >
													<option value=''></option>
													<?php for($i=0;$i<$ndatavks;$i++){ ?>
													<option value='<?php echo $datavks[$i]['mavks'] ?>'><?php echo ($i+1).'. '.$datavks[$i]['tenvks'] ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr>
											<td colspan='4'>
												<textarea id="KetQua"  ></textarea>									
											</td>
										</tr>
									</table>
								</td>
								<td  style='width:25%;vertical-align:top;height:200px'>
									<div id='td_video' style='width:100%'>
										<video id='video' width="100%" height="100%" playsinline autoplay></video>
										<canvas id='canvas' style="display:none;"></canvas>										
									</div>
								</td>
								<td rowspan='2' style='width:20%;vertical-align:top'>
									<table class='table_lichsu_sieuam'  style='width:100%; border-spacing: 1px;border-collapse: separate;'></table>
								</td>
							</tr>
							<tr>
								<td style='height:50px'>
									<div>
										<img id='tankshot' src="data:image/png;base64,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" class="button_record" title='Chụp ảnh/ phím tắt F2' >
										<img id='sa2017_taianhlen'  src="data:image/png;base64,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" title='Upload ảnh'  class="button_record" >
										<img id='cauhinh_camera_sieuam' onClick='Cauhinhcamerasieuam()' src="data:image/png;base64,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" title='Cấu hình'  class="button_record"  >
										<input type='file' id='file_sieuam' style="display:none" />
									</div>								
								</td>
							</tr>
							<tr>
								<td colspan='2' id='show_anhsieuam' style='height:150px'></td>
							</tr>
							<tr>
								<td colspan='2' style='height:150px'>
									<div class='sitebar' style='width:98%;height:20px'>Kết luận </div>
									<textarea id="ketluansieuam" style='width:100%;min-height:120px'></textarea>
								</td>
							</tr>
						</table>						
						<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
							<tr>
								<td style='width:15%'><button  style='width:100%;' class='btAction' id='taomoisieuam' onClick='Taomoiphieusieuam()' ><img  style='vertical-align:middle' src='./images/iconfinder_application_form_add_35648.png' > Tạo phiếu mới </button></td>
								<td style='width:10%'><button  style='width:100%;' class='btAction' id='luusieuam' onClick='Luuphieusieuam("0")' ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu </button></td>
								<td style='width:15%'><button  style='width:100%;' class='btAction' id='luuvainsieuam' onClick='Luuphieusieuam("1")'   ><img  style='vertical-align:middle' src='./images/printer.png' > Lưu và in </button></td>
								<td style='width:12%'><button  style='width:100%;' class='btHuy' id='huysieuam' ><img  style='vertical-align:middle' src='./images/iconfinder_edit-delete_43783.png' > Hủy kết quả </button></td>
								<td style='width:12%'></td>
								<td style='width:12%'></td>
								<td></td>
							</tr>
							<tr>
								<td colspan='8' id='lichsusieuam' style='vertical-align:middle'></td>
							</tr>										
						</table>
						<div style='display:none;' id='zoom'  ><img src='' style='width:100%' id='zoomtemp' ></div>
						<div style='display:none;' id='showcauhinh'  ></div>
						<div style='display:none;' id='showlichsusieuam'  ></div>
