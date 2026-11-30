<?php
	if(!isset($_SESSION)) { session_start(); }
	$sqlnoisoi = ' SELECT * FROM pk_cauinhnoisoi WHERE 1';
	$service_noisoi = new dataservice();
	$datanoisoi = $service_noisoi->ExecuteQuery($sqlnoisoi);
	$phangiai = $datanoisoi[0]['phangiai'];
	$array_phangiai = explode('x',$phangiai);
	
	$vks = new pk_vungkhaosatnoisoi();
	$datavks = $vks->LayDanhSach('','','');
	$ndatavks = $datavks == false ? 0:count($datavks);
?>
	<style>
	.zoom_img:hover{text-decoration: underline;}
	</style>
<script language="JavaScript">
		//alert('ok');
		var ns2017_array_hinh = [];
		
		function Taomoiphieunoisoi(){
				$.ajax({
					url:'./actions/pk_noisoi_capnhat.php',
					type: 'POST',
					dateType:'text',
					data:{_mabn:$("#mabn").val()},
					success: function(data){ 
							$('#maphieuns').val(data);
							anhien_formnoisoi_button();
							ns2017_array_hinh = [];
						}
				});	
		};


		const videons = document.querySelector('#videons');
		const widthInput_ns = '<?php echo $array_phangiai[0] ?>';
		const heightInput_ns = '<?php echo $array_phangiai[1] ?>';
		let streamns;
		const canvas_ns =document.querySelector('#canvas_ns');
		
		const vgaConstraints_ns = {			
		  video: {width: {exact: widthInput_ns},height: {exact: heightInput_ns}}
		};
		
		function gotStreamNS(mediaStream) {
		
		  streamns = window.stream = mediaStream; // stream available to console
		  videons.srcObject = mediaStream;
		  const trackNS = mediaStream.getVideoTracks()[0];
		  const constraintsNS = trackNS.getConstraints();

		}

		function getMediaNS(constraints) {
		  if (streamns) {
			  streamns.getTracks().forEach(trackNS => {
			  trackNS.stop();
			});
		  }
			if (navigator.getUserMedia) {
					  navigator.mediaDevices.getUserMedia(constraints)
						  .then(gotStreamNS)
						  .catch(e => {
							errorMessage('getUserMedia', e.message, e.name);
						  });
			} else {
			   console.log("getUserMedia not supported");
			}				 
		}		

		function luutemp_anhchup_noisoi(base64img){
			var tenimg = Math.random().toString(36).substring(7);
			var html =	"<table class='tb_img_sieuam' value='0' id='IMG_"+tenimg+"' border='1' style='width:80px;margin-left:10px;margin-top:10px;float:left;cursor:pointer;'>"+
							"<tr><td style='font-size:9pt;text-align:center;color:#FFFFFF'><lable class='zoom_img'  onClick=\"zoomNS('"+base64img+"')\"  > Zoom</lable></td><td style='text-align:center;color:red;background-color:#FFFFFF' onClick=\"remove_img_noisoi('IMG_"+tenimg+"')\" >X</td></tr>"+
							"<tr><td colspan='2' style='height:60px' ><img  class='img_ns'  tbid='IMG_"+tenimg+"' value='0' src='"+base64img+"' style='width:100%;height:100%' ></td></tr>"+
							"<tr><td colspan='2' style='height:20px;text-align:center;color:#FFFFFF;font-size:8pt'>IMG_"+tenimg+".jpg</td></tr>"+
						"</table>";					
			var html_hientai = html + $('#show_anhnoisoi').html();	
			$('#show_anhnoisoi').html(html_hientai);			
		}


		function LayDanhSachPhieuNS(maphieusa){
				$.ajax({
					url:'./frames/dsAnhNoiSoi.php',
					type: 'POST',
					dateType:'text',
					data:{maphieusa:maphieusa},
					success: function(html){ 
							$('#show_anhnoisoi').html(html);
						}
				});	
		};


		function LayDanhSachLichSuNoiSoi(mabn){
				$.ajax({
					url:'./frames/dsLichSuNoiSoi.php',
					type: 'POST',
					dateType:'text',
					data:{_mabn:mabn},
					success: function(html){ 
							$('.table_lichsu_noisoi').html(html);
						}
				});	
		};



		function capnhatcauhinhnoisoi(){
				$.ajax({
					url:'./actions/cauhinhnoisoi_xuly.php',
					type: 'POST',
					dateType:'text',
					data:{macauhinh:'cauhinh1',phangiai:$('#cauhinhnoisoi').val()},
					success: function(html){ 
							//jAlert(html);
							$('#showcauhinhnoisoi').dialog('close');
							location.reload();
						}
				});	
		};

		function Cauhinhcameranoisoi(){
				$.ajax({
					url:'./frames/fr_cauhinhnoisoi.php',
					type: 'POST',
					dateType:'text',
					success: function(html){ 
							$('#showcauhinhnoisoi').html(html);
							$('#showcauhinhnoisoi').dialog('open');
						}
				});	
		};

		function zoomNS(link){	
				$('#zoomtemp_noisoi').attr('src',link);
				$('#zoom_noisoi').dialog('open');
		}
		
		function remove_img_noisoi(PID){	
                jConfirm(" Bạn muốn xóa ảnh nội soi <b>"+PID+"</b> này", "Cảnh Báo", function (r){ 
                  if(r){
							var PID_ID = '#'+PID;
							var code = $(PID_ID).find("img").attr('src');
							remove_array_value(ns2017_array_hinh,code);
							//jAlert(PID_ID);
							$(PID_ID).remove();
							$.ajax({
								url:'./frames/ghifile.php',
								type: 'POST',
								dateType:'text',
								data:{xuly:'3',tenfile:$('#maphieuns').val(),code:code}
							});								
							
						 }
                    });						
		}

	function imageIsLoadedNS(e) {
		luutemp_anhchup_noisoi(e.target.result);
		var basedata = e.target.result;
		xml('2',$('#maphieuns').val(),basedata);	
	};		

	function anhien_formnoisoi_button(){	
		if($('#maphieuns').val() == ''){
			$("#taomoinoisoi").removeClass("btDis").addClass("btAction");
			$("#taomoinoisoi").prop("disabled", false);				
			$("#luunoisoi").removeClass("btAction").addClass("btDis");
			$("#luunoisoi").prop("disabled", true);				
			$("#luuvainnoisoi").removeClass("btAction").addClass("btDis");
			$("#luuvainnoisoi").prop("disabled", true);		
			$("#huynoisoi").removeClass("btAction").addClass("btDis");
			$("#huynoisoi").prop("disabled", true);	

			$('#ngayns').css('background-color','#A4A4A4');
			$('#ngayns').attr('readonly', true);		
			$('#maphieuns').css('background-color','#A4A4A4');
			$('#maphieuns').attr('readonly', true);
			$('#vungkhaosatnoisoi').css('background-color','#A4A4A4');
			$("#vungkhaosatnoisoi").prop("disabled", true);	
			$('#vungkhaosatnoisoi').val('');
			$('#show_anhnoisoi').html('');
			
			
		}else{
			$("#taomoinoisoi").removeClass("btDis").addClass("btDis");
			$("#taomoinoisoi").prop("disabled", true);				
			$("#luunoisoi").removeClass("btDis").addClass("btAction");
			$("#luunoisoi").prop("disabled", false);		
			$("#luuvainnoisoi").removeClass("btDis").addClass("btAction");
			$("#luuvainnoisoi").prop("disabled", false);				
			$("#huynoisoi").removeClass("btDis").addClass("btHuy");
			$("#huynoisoi").prop("disabled", false);	

			$('#ngayns').css('background-color','#FFFFFF');
			$('#ngayns').attr('readonly', false);	
			$('#vungkhaosatnoisoi').css('background-color','#FFFFFF');
			$("#vungkhaosatnoisoi").prop("disabled", false);				
		}	
	}

	function clear_form_noisoi(){
				$('#ngayns').val('<?php echo date("d/m/Y H:i") ?>');
				CKEDITOR.instances['KetQuaNoiSoi'].setData('');
				$('#vungkhaosatnoisoi').val('');
				$('#ketluannoisoi').val('');
				$('#maphieuns').val('');
				$('#show_anhnoisoi').html('');
				ns2017_array_hinh = [];
	}


	function laymotavksnoisoi(mavks)
	{ 
		$.ajax({
		type: "POST",
		cache: false,
		url: "./actions/laymota_vksnoisoi.php",
		data: {mavks:mavks
		},
		dataType: "json",
		success: function(json){ 
			CKEDITOR.instances['KetQuaNoiSoi'].setData(json.mota);
			$('#ketluannoisoi').text(json.ketluan);
		}                    
	  });
				  
	}; 


		function Luuphieunoisoi(inphieu){
				var maphieuns = $("#maphieuns").val();
				$.ajax({
					url:'./actions/pk_noisoi_capnhat.php',
					type: 'POST',
					dateType:'text',
					data:{
						_maphieuns:$("#maphieuns").val(),
						_ngaysa:$("#ngayns").val(),
						_vungmota:CKEDITOR.instances['KetQuaNoiSoi'].getData(),
						_ketluan:$("#ketluannoisoi").val(),
						_nguoithuchien:'<?php echo $_SESSION["tennguoidung_pkdk"] ?>',
						_manguoithuchien:'<?php echo $_SESSION["manguoidung_pkdk"] ?>',
						_tenvungkhaosatnoisoi:$("#vungkhaosatnoisoi option:selected").text(),
						_mavks:$("#vungkhaosatnoisoi").val(),
						_path_luuanhsa:ns2017_array_hinh,
					},
					success: function(data){ //jAlert(data.trim());
							if(data.trim() != 'ERROR_ADD' && data.trim() != 'ERROR_UPDATE' && data.trim() != 'ERROR'){
								$('#maphieuns').val('');
								anhien_formnoisoi_button();
								CKEDITOR.instances['KetQuaNoiSoi'].setData('');
								if(inphieu.trim() == 1){
									var path = './frames/phieunoisoi_Inketqua_leo.php?maphieusa='+maphieuns; 
									window.open(path,'mywindow','width=800,height=800');	
								}
								LayDanhSachLichSuNoiSoi($('#mabn').val());
							}else jAlert(data.trim());
						}
				});	
		};
	
	function XemChiTietNoiSoi(maphieusa){
		$.ajax({
			type: "GET",
			url: "./frames/fr_lichsunoisoi.php",
			data: {maphieusa:maphieusa},
			success: function(data){
				
				$('#showlichsunoisoi').html(data);
				$('#showlichsunoisoi').dialog('open');
				
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
		
	}

	function inlaiketquanoisoi(maphieusa){
		var path = './frames/phieunoisoi_Inketqua_leo.php?maphieusa='+maphieusa; 
		window.open(path,'mywindow','width=800,height=800');			
	}

	function Layphieunoisoichitiet(maphieusa)
	{ 
		$.ajax({
		type: "POST",
		cache: false,
		url: "./actions/pk_phieunoisoi_json.php",
		data: {_maphieusa:maphieusa
		},
		dataType: "json",
		success: function(json){ 
			CKEDITOR.instances['KetQuaNoiSoi'].setData(json.vungmota);
			$('#ketluannoisoi').text(json.ketluan);
			$('#ngayns').val(json.ngaysa);
			$('#vungkhaosatnoisoi').val(json.mavks);
			$('#maphieuns').val(json.maphieuns);
			anhien_formnoisoi_button();
			$('#showlichsunoisoi').dialog('close');
			LayDanhSachPhieuNS($('#maphieuns').val());	
			
		}                    
	  });
				  
	}; 

	function XoaPhieuNS(ngaykham,maphieusa){
		jConfirm(" Xác nhận <b>"+ngaykham+"</b>", "Cảnh Báo", function (r){ 
		  if(r){		
					$.ajax({
						type: "POST",
						url: "./actions/pk_phieunoisoi_xoa.php",
						data:{_maphieusa:maphieusa},
						success : function(result){
							if(result.trim() == ""){  LayDanhSachLichSuNoiSoi($('#mabn').val())}
							else{ jAlert(result); }
						},
						error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
					});
					if($('#maphieuns').val() == maphieusa){
						clear_form_noisoi();
						anhien_formnoisoi_button();
					}
				}
        });

	}	

	$(function()
	{	
		CKEDITOR.replace('KetQuaNoiSoi',{height:'400px'},{autoGrow_minHeight:300});	
		videons.style.width = '320';
		getMediaNS(vgaConstraints_ns);
		LayDanhSachLichSuNoiSoi($('#mabn').val());
		
		$('#tankshot_noisoi').click(function(){
		  if($('#maphieuns').val() != ''){
			  canvas_ns.width = videons.videoWidth;
			  canvas_ns.height = videons.videoHeight;
			  canvas_ns.getContext('2d').drawImage(videons, 0, 0);
			  // Other browsers will fall back to image/png
			  var basedata = canvas_ns.toDataURL('image/webp');
			  var maphieusa = $('#maphieuns').val();
			  xml('2',maphieusa,basedata);				  
			  luutemp_anhchup_noisoi(basedata)	;	
		  }else jAlert('Chưa khởi tạo phiếu kết quả nội soi !<br> Vui lòng ấn tạo phiếu mới !');
		});			

		$('#showcauhinhnoisoi').dialog({
		  autoOpen: false,
		  modal: true,
		  width: '300',
		  height: '150',
		});
		
		$('#zoom_noisoi').dialog({
		  autoOpen: false,
		  modal: true,
		  width: '620',
		  height: '490',
		});	


		$('#showlichsunoisoi').dialog({
		  autoOpen: false,
		  modal: true,
		  width: '1200',
		});	

	   $('.img_ns').livequery('click',function(){
			var sa2017_value_tb = $(this).attr('value');
			var tbid = '#'+$(this).attr('tbid');
			if(sa2017_value_tb == 0){
				$(tbid).css('opacity','0.5');
				$(tbid).css('background-color','#5EBF60');
				$(this).attr('value','1');
				ns2017_array_hinh.push($(this).attr('src'));
			}
			else {$(tbid).css('opacity','1');$(this).attr('value',0);$(tbid).css('background-color','#36B5E7');remove_array_value(ns2017_array_hinh,$(this).attr('src'))}
			//print_r(ns2017_array_hinh);
	   });	

		$("#file_noisoi").change(function() {
			if (this.files && this.files[0]) {
				var reader = new FileReader();

				reader.onload = imageIsLoadedNS;
				reader.readAsDataURL(this.files[0]);
			}
		});	
		
		$('#sa2017_taianhlen_noisoi').click(function(){
			if($('#maphieuns').val() != ''){
				$("#file_noisoi").click();
			}else jAlert('Chưa khởi tạo phiếu kết quả nội soi !<br> Vui lòng ấn tạo phiếu mới !');
		});

		anhien_formnoisoi_button();	
		
		$('#vungkhaosatnoisoi').change(function(){
			laymotavksnoisoi($(this).val());
		})
		
		LayDanhSachPhieuNS($('#maphieuns').val());				

		$('#huynoisoi').click(function(){
			XoaPhieuNS($('#ngayns').val(),$('#maphieuns').val());
		})

	})
	
</script>
						
						<table border='1' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
							<tr>
								<td style='height:400px;vertical-align:text-top' rowspan='4' >
									<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
										<tr>
											<td style='width:100px;text-align:right; margin-right:10px'>Ngày NS:</td>
											<td style='width:180px'><input  id='ngayns' class='ngaytim' type='text' style='width:100%;padding-left:10px' Value='<?php echo date('d/m/Y H:i') ?>' ></td>
											<td style='width:100px;text-align:right; margin-right:10px'>NSID:</td>
											<td ><input type='text' id='maphieuns'  readonly='readonly'  value='' ></td>
										</tr>
										<tr>
											<td style='width:100px;text-align:right; margin-right:10px'>Vùng khảo sát:</td>
											<td colspan='3'>
												<select id='vungkhaosatnoisoi' style='width:100%' >
													<option value=''></option>
													<?php for($i=0;$i<$ndatavks;$i++){ ?>
													<option value='<?php echo $datavks[$i]['mavks'] ?>'><?php echo ($i+1).'. '.$datavks[$i]['tenvks'] ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr>
											<td colspan='4'>
												<textarea id="KetQuaNoiSoi"  ></textarea>									
											</td>
										</tr>
									</table>
								</td>
								<td  style='width:25%;vertical-align:top;height:200px'>
									<div id='td_video' style='width:100%'>
										<video id='videons' width="100%" height="100%" playsinline autoplay></video>
										<canvas id='canvas_ns' style="display:none;"></canvas>										
									</div>
								</td>
								<td rowspan='2' style='width:20%;vertical-align:top'>
									<table class='table_lichsu_noisoi'  style='width:100%; border-spacing: 1px;border-collapse: separate;'></table>
								</td>
							</tr>
							<tr>
								<td style='height:50px'>
									<div>
										<img id='tankshot_noisoi' src="data:image/png;base64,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" class="button_record" title='Chụp ảnh/ phím tắt F2' >
										<img id='sa2017_taianhlen_noisoi'  src="data:image/png;base64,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" title='Upload ảnh'  class="button_record" >
										<img id='cauhinh_camera_noisoi' onClick='Cauhinhcameranoisoi()' src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAF6klEQVRYR62Xa1CUVRjH/8/ZXZZlLwgOkpAmLLcUUfPSSH1yGkXpMpONo/khx5qmnGnELO1DlGNeEh1rpqlsrHCUnLIGzQmQaUapGRlFTbklyEUUSEVAYGFhL+85zdl1l91lF1bG8/F9n3P+v/Oc5/yf9yWEOZL/vBzNHBEvEqNlJDCPc54kwEwABIgPELGbAK4R6Cyzq/9ofCXDEs7SNFFQWnlNhuJk2xmUtWAscqL4h++HCfy4QqrPW3Iym8ebExIgq7xaPyxoFwS9B0AVprBfGOdwMhIHhwcHd3SsyR4OtkZQgPSy6nQOKgZo9mSEg8ypEQKvNq+a2xL4bgyAubxmIRRRzohNfUzi7mU4ugC2oil3zjXfdf0A5M6dAucfu7hHkaNLELJ9M+EFcJ05p6pgaU/Ta/BCnAG9dgUn71hgE2LSyRFcqR4Zsi711IQXIK2s5qAAbQm28pLoSBQuToJGrYLDqWDv9U4UdQ6MCxGnVaHg6ScwYHdg879dfrFEtO9GTuZH8qELQF41waluvGr3hRBCYGNVK84/GFvYehVhT0Y8lifGwuFw4OztLuS19I+5HUTIkEfhAjCX1BUyJjb4RsWqCTpG6LRz72MXxJIkaFQqNDyw4OWLt8ZkYWd6HNYmxWPEZkN3Ty/ebepH47BzTJwgcbg5J+ttkg6nsmvuBprMUpMGmxP02No64Adx+tmnkBFjhMVmx8JzN/wWZgDKs5MQr1W7xCv6bNh5ezDoUSkcQwY1j6eU0pr1RFQUGJWl1+CLZCPuO7gfRMXzZiQYdOi2jiD771GTk+K/LZ6JFIMWVzvv44LFjuIeG+7ZlZC1IiDWUOqZ2h8gsDEwSlrfTxlTEKdh6HZwVFkciFEzrEiMQbTJBJvTiXUXb6LOYoOveFXHfWxp7YdFCeOmCByitLLaywJYGAxzgV6N3bOM0DJ/vzIZDV6I9RdvYkdGvGvnjyTuugFKJaWUVPcQY7Gh8jRDq8KauEikRKpcu5oeoUJCBIMHQhabHI8q7r6C/C6ZS2odjEEdrrNMVRMOmqOR+uN3iDQYoM7LQ1//ALY29+PSwEi4y3jihiWAnTFowpkZwTkKf/kKM60DiGUCtqEhWN7YgPjVq2FXuKsm6gfdGQlzWMlcWt0djvdL8eJj+5HE3QJSvOd2O7A0G9EFBZgSbcKIw12Y4UJwLu5QSlntJQIWjUesFgpOHT0wRrzXFAPbkaNI1GlgNBhcEPJ23LXaYHVyFLX34tc7oT+MBPh5CXCYgLdCAYQSl3ZcPysNu/M+w8FkExIjmBdC9gvZN+Q40daFjxv8e4FHS0B8TalldesAcTwYgBQ/eewAkhX/tEvx9mkJ+PCdfPQa3V4hTUvekMphIL+5F5lGLQ7Nn4G4KC2W/dWIzpGxdgxgNaX/3mDkEY57AHS+EIxznCo6ALPirmzPmQeKe+bkzzRgTpQaaxv6vMt4+sKeug4c6Rh9LgO4wgeHhSPe3Q3Lqr8XYG/6AqTda8fJ0sKwxGXQ+4l65MZqXQDSvuXwAHzwTxtOdwX0BMK3TTlzN7m74Zm6FCjieqAflB/Zi7jBPle1h9q5BzpTr8aXySZcHXSgot/h+lr/JH0atLooLKpohHO0qYKD2zXg6Q0rF7R5PTa1tGYfiLb5ZiF2aADbfv4GzzRU+515qILNjY3Epuk6RD607jabgv0dVjRYJdDo4FzsasnNypdPvABPnqjU6YzGCwCyAgVm32pCe9x0WKIME/qLUUVI06kxpHDcGFHAA3oSAVe4iHyueVWqq7L9ukxKaa2ZBCrBMG1CpUkESOPRMCVbpt4zfcxneWpJ/XyAlz9uCCkOtVjesmKe/PTzjqA/Jq5MEIqDHcckNi7TfIXB+ZrvzkNmwPNC1kSUyfSpooitj9It/YoN3A5OBUS6XZ4zD9zAhD+nMhtgYjtX6HUVgz6cDEiTYWp2TCWcBcF2PeERBBOZc67eYBtRVpKgZURKFkDJAixaXnjORT8x0QqQ6/d8yGk7899Li6zhwP4PiX3Afk2zVkwAAAAASUVORK5CYII=" title='Cấu hình'  class="button_record"  >
										<input type='file' id='file_noisoi' style="display:none" />
									</div>								
								</td>
							</tr>
							<tr>
								<td colspan='2' id='show_anhnoisoi' style='height:150px'></td>
							</tr>
							<tr>
								<td colspan='2' style='height:150px'>
									<div class='sitebar' style='width:98%;height:20px'>Kết luận </div>
									<textarea id="ketluannoisoi" style='width:100%;min-height:120px'></textarea>
								</td>
							</tr>
						</table>						
						<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
							<tr>
								<td style='width:15%'><button  style='width:100%;' class='btAction' id='taomoinoisoi' onClick='Taomoiphieunoisoi()' ><img  style='vertical-align:middle' src='./images/iconfinder_application_form_add_35648.png' > Tạo phiếu mới </button></td>
								<td style='width:10%'><button  style='width:100%;' class='btAction' id='luunoisoi' onClick='Luuphieunoisoi("0")' ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu </button></td>
								<td style='width:15%'><button  style='width:100%;' class='btAction' id='luuvainnoisoi' onClick='Luuphieunoisoi("1")'   ><img  style='vertical-align:middle' src='./images/printer.png' > Lưu và in </button></td>
								<td style='width:12%'><button  style='width:100%;' class='btHuy' id='huynoisoi'  ><img  style='vertical-align:middle' src='./images/iconfinder_edit-delete_43783.png' > Hủy kết quả </button></td>
								<td style='width:12%'></td>
								<td style='width:12%'></td>
								<td></td>
							</tr>
							<tr>
								<td colspan='8' id='lichsunoisoi' style='vertical-align:middle'></td>
							</tr>										
						</table>
						<div style='display:none;' id='zoom_noisoi'  ><img src='' style='width:100%' id='zoomtemp_noisoi' ></div>
						<div style='display:none;' id='showcauhinhnoisoi'  ></div>
						<div style='display:none;' id='showlichsunoisoi'  ></div>
