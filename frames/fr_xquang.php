<?php
	if(!isset($_SESSION)) { session_start(); }

	$vks = new pk_vungkhaosatxquang();
	$datavks = $vks->LayDanhSach('','','');
	$ndatavks = $datavks == false ? 0:count($datavks);
?>

	<script language="JavaScript">
		function laymotavksXQ(mavks)
		{ 
			$.ajax({
			type: "POST",
			cache: false,
			url: "./actions/laymota_vksxquang.php",
			data: {mavks:mavks
			},
			dataType: "json",
			success: function(json){ 
				CKEDITOR.instances['KetQuaXquang'].setData(json.mota);
			}                    
		  });
					  
		}; 	

		function Taomoiphieuxquang(){
				$.ajax({
					url:'./actions/pk_xquang_capnhat.php',
					type: 'POST',
					dateType:'text',
					data:{_mabn:$("#mabn").val()},
					success: function(data){ 
							$('#maphieuxq').val(data);
							anhien_formxquang_button();
						}
				});	
		};

	function anhien_formxquang_button(){	
		if($('#maphieuxq').val() == ''){
			$("#taomoixquang").removeClass("btDis").addClass("btAction");
			$("#taomoixquang").prop("disabled", false);				
			$("#luuxquang").removeClass("btAction").addClass("btDis");
			$("#luuxquang").prop("disabled", true);				
			$("#luuvainxquang").removeClass("btAction").addClass("btDis");
			$("#luuvainxquang").prop("disabled", true);		
			$("#huyxquang").removeClass("btAction").addClass("btDis");
			$("#huyxquang").prop("disabled", true);	

			$('#ngayxq').css('background-color','#A4A4A4');
			$('#ngayxq').attr('readonly', true);		
			$('#maphieuxq').css('background-color','#A4A4A4');
			$('#maphieuxq').attr('readonly', true);
			$('#vungkhaosatxq').css('background-color','#A4A4A4');
			$("#vungkhaosatxq").prop("disabled", true);	
			$('#vungkhaosatxq').val('');
			$('#show_anhxquang').html('');
			
			
		}else{
			$("#taomoixquang").removeClass("btDis").addClass("btDis");
			$("#taomoixquang").prop("disabled", true);				
			$("#luuxquang").removeClass("btDis").addClass("btAction");
			$("#luuxquang").prop("disabled", false);		
			$("#luuvainxquang").removeClass("btDis").addClass("btAction");
			$("#luuvainxquang").prop("disabled", false);				
			$("#huyxquang").removeClass("btDis").addClass("btHuy");
			$("#huyxquang").prop("disabled", false);	

			$('#ngayxq').css('background-color','#FFFFFF');
			$('#ngayxq').attr('readonly', false);	
			$('#vungkhaosatxq').css('background-color','#FFFFFF');
			$("#vungkhaosatxq").prop("disabled", false);				
		}	
	}



	function clear_form_xquang(){
				$('#ngayxq').val('<?php echo date("d/m/Y H:i") ?>');
				CKEDITOR.instances['KetQuaXquang'].setData('');
				$('#vungkhaosatxq').val('');
				$('#ketluanxquang').val('');
				$('#maphieuxq').val('');
				$('#show_anhxquang').html('');
	}

		function Luuphieuxquang(inphieu){
				var maphieuns = $("#maphieuxq").val();
				$.ajax({
					url:'./actions/pk_xquang_capnhat.php',
					type: 'POST',
					dateType:'text',
					data:{
						_maphieuxq:$("#maphieuxq").val(),
						_ngaysa:$("#ngayxq").val(),
						_vungmota:CKEDITOR.instances['KetQuaXquang'].getData(),
						_ketluan:$("#ketluannoisoi").val(),
						_nguoithuchien:'<?php echo $_SESSION["tennguoidung_pkdk"] ?>',
						_manguoithuchien:'<?php echo $_SESSION["manguoidung_pkdk"] ?>',
						_tenvungkhaosat:$("#vungkhaosatxq option:selected").text(),
						_mavks:$("#vungkhaosatxq").val()

					},
					success: function(data){ //jAlert(data.trim());
							if(data.trim() != 'ERROR_ADD' && data.trim() != 'ERROR_UPDATE' && data.trim() != 'ERROR'){
								$('#maphieuxq').val('');
								anhien_formxquang_button();
								clear_form_xquang();
								CKEDITOR.instances['KetQuaXquang'].setData('');
								if(inphieu.trim() == 1){
									var path = './frames/phieuxquang_Inketqua_leo.php?maphieusa='+maphieuns; 
									window.open(path,'mywindow','width=800,height=800');	
								}
								LayDanhSachLichSuXquang($('#mabn').val());
							}else jAlert(data.trim());
						}
				});	
		};

		function luutemp_anhchup_xquang(base64img){
			var tenimg = Math.random().toString(36).substring(7);
			var html =	"<table class='tb_img_sieuam' value='0' id='IMG_"+tenimg+"' border='1' style='width:80px;margin-left:10px;margin-top:10px;float:left;cursor:pointer;'>"+
							"<tr><td style='font-size:9pt;text-align:center;color:#FFFFFF'><lable class='zoom_img'  onClick=\"zoomXQ('"+base64img+"')\"  > Zoom</lable></td><td style='text-align:center;color:red;background-color:#FFFFFF' onClick=\"remove_img_xquang('IMG_"+tenimg+"')\" >X</td></tr>"+
							"<tr><td colspan='2' style='height:60px' ><img   tbid='IMG_"+tenimg+"' value='0' src='"+base64img+"' style='width:100%;height:100%' ></td></tr>"+
							"<tr><td colspan='2' style='height:20px;text-align:center;color:#FFFFFF;font-size:8pt'>IMG_"+tenimg+".jpg</td></tr>"+
						"</table>";					
			var html_hientai = html + $('#show_anhxquang').html();	
			$('#show_anhxquang').html(html_hientai);			
		}

		function imageIsLoadedXQ(e){
			luutemp_anhchup_xquang(e.target.result);
			var basedata = e.target.result;
			xml('2',$('#maphieuxq').val(),basedata);	
		};		


		function zoomXQ(link){	
				$('#zoomtemp_xquang').attr('src',link);
				$('#zoom_xquang').dialog('open');
		}
		
		function remove_img_xquang(PID){	
                jConfirm(" Bạn muốn xóa ảnh Xquang <b>"+PID+"</b> này", "Cảnh Báo", function (r){ 
                  if(r){
							var PID_ID = '#'+PID;
							var code = $(PID_ID).find("img").attr('src');
							$(PID_ID).remove();
							$.ajax({
								url:'./frames/ghifile.php',
								type: 'POST',
								dateType:'text',
								data:{xuly:'3',tenfile:$('#maphieuxq').val(),code:code}
							});								
							
						 }
                    });						
		}

		function LayDanhSachPhieuXQ(maphieusa){
				$.ajax({
					url:'./frames/dsAnhXquang.php',
					type: 'POST',
					dateType:'text',
					data:{maphieusa:maphieusa},
					success: function(html){ 
							$('#show_anhxquang').html(html);
						}
				});	
		};

		function LayDanhSachLichSuXquang(mabn){
			
				$.ajax({
					url:'./frames/dsLichSuXquang.php',
					type: 'POST',
					dateType:'text',
					data:{_mabn:mabn},
					success: function(html){ 
							//jAlert(html);
							$('.table_lichsu_xquang').html(html);
						}
				});	
		};

	//Xóa Thuốc//
	function XoaPhieuXq(ngaykham,maphieusa){
		jConfirm(" Xác nhận <b>"+ngaykham+"</b>", "Cảnh Báo", function (r){ 
		  if(r){		
					$.ajax({
						type: "POST",
						url: "./actions/pk_phieuxquang_xoa.php",
						data:{_maphieusa:maphieusa},
						success : function(result){
							if(result.trim() == ""){  LayDanhSachLichSuXquang($('#mabn').val())}
							else{ jAlert(result); }
						},
						error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
					});
					if($('#maphieuxq').val() == maphieusa){
						clear_form_xquang();
						anhien_formxquang_button();
					}
				}
        });

	}

	//Xem chi tiết
	function XemChiTietXquang(maphieusa){
		$.ajax({
			type: "GET",
			url: "./frames/fr_lichsuxquang.php",
			data: {maphieusa:maphieusa},
			success: function(data){
				
				$('#showlichsuxquang').html(data);
				$('#showlichsuxquang').dialog('open');
				
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
		
	}

	function inlaiketquaXquang(maphieusa){
		var path = './frames/phieuxquang_Inketqua_leo.php?maphieusa='+maphieusa; 
		window.open(path,'mywindow','width=800,height=800');			
	}

	function Layphieuxquangchitiet(maphieusa)
	{ 
		//jAlert(maphieusa);
		$.ajax({
		type: "POST",
		cache: false,
		url: "./actions/pk_phieuxquang_json.php",
		data: {_maphieusa:maphieusa
		},
		dataType: "json",
		success: function(json){ 
			CKEDITOR.instances['KetQuaXquang'].setData(json.vungmota);
			$('#ketluanxquang').text(json.ketluan);
			$('#ngayxq').val(json.ngaysa);
			$('#vungkhaosatxq').val(json.mavks);
			$('#maphieuxq').val(json.maphieusa);
			anhien_formxquang_button();
			$('#showlichsuxquang').dialog('close');
			LayDanhSachPhieuXQ($('#maphieuxq').val());	
			
		}                    
	  });
				  
	}; 
	
		$(function()
		{	
			$('#zoom_xquang').dialog({
			  autoOpen: false,
			  modal: true,
			  width: 'auto',
			});	

			$('#showlichsuxquang').dialog({
			  autoOpen: false,
			  modal: true,
			  width: 'auto',
			});	
		
			LayDanhSachLichSuXquang($('#mabn').val());
			CKEDITOR.replace('KetQuaXquang',{height:'400px'},{autoGrow_minHeight:300});		
			$('#vungkhaosatxq').change(function(){
				laymotavksXQ($(this).val());
			});
			anhien_formxquang_button();
			
			$("#file_xquang").change(function() {
				if (this.files && this.files[0]) {
					var reader = new FileReader();

					reader.onload = imageIsLoadedXQ;
					reader.readAsDataURL(this.files[0]);
				}
			});	
			
			$('#taianhxquanglen').click(function(){
				if($('#maphieuxq').val() != ''){
					$("#file_xquang").click();
				}else jAlert('Chưa khởi tạo phiếu kết quả Xquang !<br> Vui lòng ấn tạo phiếu mới !');
			});

			$('#huyxquang').click(function(){
				XoaPhieuXq($('#ngayxq').val(),$('#maphieuxq').val());
			})
			
		})
	</script>
						
						<table border='1' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
							<tr>
								<td style='height:400px;vertical-align:text-top' rowspan='4' >
									<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
										<tr>
											<td style='width:100px;text-align:right; margin-right:10px'>Ngày XQ:</td>
											<td style='width:180px'><input  id='ngayxq' class='ngaytim' type='text' style='width:100%;padding-left:10px' Value='<?php echo date('d/m/Y H:i') ?>' ></td>
											<td style='width:100px;text-align:right; margin-right:10px'>XQID:</td>
											<td ><input type='text' style='width:100%'  readonly='readonly'  id='maphieuxq' value='' ></td>
										</tr>
										<tr>
											<td style='width:100px;text-align:right; margin-right:10px'>Vùng khảo sát:</td>
											<td colspan='3'>
												<select id='vungkhaosatxq' style='width:100%' >
													<option value=''></option>
													<?php for($i=0;$i<$ndatavks;$i++){ ?>
													<option value='<?php echo $datavks[$i]['mavks'] ?>'><?php echo ($i+1).'. '.$datavks[$i]['tenvks'] ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr>
											<td colspan='4'>
												<textarea id="KetQuaXquang"  ></textarea>									
											</td>
										</tr>
									</table>
								</td>
								<td  style='width:15%;vertical-align:top;text-align:center'>
									<button class='btAction' id='taianhxquanglen' ><img  style='vertical-align:middle' src='./images/iconfinder_folder_download_1526.png' > Upload ảnh KTS</button>
									<div style='width:100%;height:100%;text-align:center' id='show_anhxquang'></div>
								</td>								
								<td style='width:20%;vertical-align:top'>
									<table class='table_lichsu_xquang'  style='width:100%; border-spacing: 1px;border-collapse: separate;'></table>
								</td>
							</tr>
						</table>						
						<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
							<tr>
								<td style='width:15%'><button  style='width:100%;' class='btAction' id='taomoixquang' onClick='Taomoiphieuxquang()' ><img  style='vertical-align:middle' src='./images/iconfinder_application_form_add_35648.png' > Tạo phiếu mới </button></td>
								<td style='width:10%'><button  style='width:100%;' class='btAction' id='luuxquang' onClick='Luuphieuxquang("0")' ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu </button></td>
								<td style='width:15%'><button  style='width:100%;' class='btAction' id='luuvainxquang' onClick='Luuphieuxquang("1")'   ><img  style='vertical-align:middle' src='./images/printer.png' > Lưu và in </button></td>
								<td style='width:12%'><button  style='width:100%;' class='btHuy' id='huyxquang' ><img  style='vertical-align:middle' src='./images/iconfinder_edit-delete_43783.png' > Hủy kết quả </button></td>
								<td style='width:12%'></td>
								<td style='width:12%'></td>
								<td></td>
							</tr>
							<tr>
								<td colspan='8' id='lichsuxquang' style='vertical-align:middle'></td>
							</tr>										
						</table>
						<input type='file' id='file_xquang' style="display:none" />
						<div style='display:none;' id='zoom_xquang'  ><img src='' style='width:100%' id='zoomtemp_xquang' ></div>
						<div style='display:none;' id='showlichsuxquang'  ></div>
