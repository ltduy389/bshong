// MoKhoaHoSo
function MoKhoaHoSo(mahs,mapk,ttpk){ 
	jConfirm("Xác nhận mở khóa ?","Xác nhận",function (r){ 
		if(r){     
			$.ajax({
				type: "POST",
				url: "../lp-kham-benh/hosongoaitru_khamxong_mokhoa.php",  
				data: {mahs:mahs,mapk:mapk,ttpk:ttpk},
				beforeSend:function(){
					$(".loading").fadeIn('1');  
				},
				success: function(data){
					LayDanhSachBenhNhan();
					jAlert(data);  
					$(".loading").fadeOut('1');
				}
			}); 
		}
	});     
}
//openHelpLeo
function openHelpLeo(){
	$("#dialogLeoHelp").dialog({
		autoOpen: false,
		modal : true,
		minWidth: 900,
		show: { effect: "blind", duration: 100 },
		hide: { effect: "blind", duration: 100 }
	});
	$("#dialogLeoHelp").dialog("open");
}
//
function xemChiTietHoSoNgoaiTru(mahs) {
	$.ajax({
		type: "POST",
		url: "../lp-kham-benh/hosongoaitru_khamxong.php",
		data: {mahs:mahs}, 
		beforeSend:function(){
			//$(".loading").fadeIn(1);  
		},
		success : function(html){
			$("#ChiTietHoSoNgoaiTru").html(html);
			$(".loading").fadeOut(1);
		},
		error: function(jqXHR, exception) {
			errorInfo(jqXHR, exception);
		}
	});
	$( '#ChiTietHoSoNgoaiTru' ).dialog('open');        
}
// ThongTinHoSo
function ThongTinHoSo(){
	$.ajax({
		type: "POST",
		url: "../lp-kho-chan/phatthuoc_thongtinhoso.php",
		data: {
			k_tungay:$("#itungay").val(),
			k_denngay:$("#idenngay").val(),
			_maloaihs:$("#smaloaihs").val() 
		},
		dataType: "json",
		success: function(data){//jAlert(data);
			$('#SUM').html(data.SUM);
			$('#THUOC').html(data.THUOC);
			$('#NO_THUOC').html(data.NO_THUOC);
			$('#NO_THUOC').html(data.NO_THUOC);
			$('#CLS').html(data.CLS);
			$('#CT').html(data.CT);
			$('#NV').html(data.NV);
		}
	});
}

// CanhBaoHoSo
function CanhBaoHoSo(str){
	if(str != "") jAlert(str);
}
// XemMau01
function XemMau01(mahs){
	window.open('../lp-in-tong-hop/xem-truoc-bang-ke-'+mahs, 'myWindow' , 'toolbar=yes, scrollbars=yes, resizable=yes, top=0, left=0', 'width=800,height=800');
}
//Hiện thị
function LoadToaThuoc(mabn, mahs, mapk, maloaihs, dain,dathanhtoan,ngaythanhtoan, madonthuoc, math, nxk_dt, nxk_vt){
	$.ajax({
		type: "POST",
		url: "../lp-kho-chan/xemtruoc_mau01.php",
		data: {	_mapk:mapk, 
				_mahs:mahs, 
				_mabn:mabn, 
				_maloaihs:maloaihs, 
				_dain:dain,
				_dathanhtoan:dathanhtoan,
				_ngaythanhtoan:ngaythanhtoan,
				_madonthuoc:madonthuoc,
				_math:math,
				_nxk_dt:nxk_dt,
				_nxk_vt:nxk_vt
		},
		beforeSend:function(){ $('img.loading').fadeIn(1); },
		success: function(result){  
			$('#Show_Toa').html(result);
			$('img.loading').hide();
			$('html,body').animate({
				scrollTop: 0
			}, 100);
		}
	});
}
function GhiLog(mahs, mapk){
	$.ajax({
		type: "POST",
		url: "toathuoc_kiemtra.php",
		data: {
			_mapk:mapk, 
			_mahs:mahs, 
			_makho:$("#makho").val(), 
			_html:$('#toathuoc_a3').html(),
			_overwirte: 0
		},
		success: function(result){ 
			if(result == "true"){
				//LuuToaPhatThuoc(mahs, mapk, maloaihs);
				LayDanhSachBenhNhan();
				$('.loading').hide();
				$('#Show_Toa').html("");
			}
		}
	});
}
function LuuToa(mahs, mapk, mabn, maloaihs){
	//Kiem tra don thuoc.
	var dathanhtoan = $("#dathanhtoan").val();
	var phantram_thu = $("#phantram_thu").val();
	var tinhtrang_thuphi = $("#tinhtrang_thuphi").val();
	if("Thu 0%" != phantram_thu){
		/*if(dathanhtoan != "Hồ sơ đã thanh toán"){
			jAlert("Hồ sơ chưa thanh toán viện phí trên hệ thống, hãy báo bộ phân liên quan để kết thúc quy trình khám!");
		}
		else*/ 
		if(tinhtrang_thuphi != "1"){
			jAlert("Hồ sơ chưa thanh toán viện phí trên hệ thống, hãy báo bộ phân liên quan để kết thúc quy trình khám!");
		}
		else{
			var str = "- Số khám bệnh: <b>" + $("#ct_skb").val() + "</b><br/>" + "- Họ tên: <b>" + $("#ct_hotenbn").val() + "</b><br/>" + "- Tổng chi: <b>" + $("#ct_tongchi").val() + "</b><br/>";
			jConfirm("<b>Xác nhận phát thuốc/vật tư cho bệnh nhân?</b><br/>" + str + "<br/>Nhấn [<b>Đồng ý</b>] để tiếp tục!","Xác nhận",function (r){ 
				if(r){
					LuuToaPhatThuoc(mahs, mapk, maloaihs);
				}
			});
		}
	}else{
		var str = "- Số khám bệnh: <b>" + $("#ct_skb").val() + "</b><br/>" + "- Họ tên: <b>" + $("#ct_hotenbn").val() + "</b><br/>" + "- Tổng chi: <b>" + $("#ct_tongchi").val() + "</b><br/>";
		jConfirm("<b>Xác nhận phát thuốc/vật tư cho bệnh nhân?</b><br/>" + str + "<br/>Nhấn [<b>Đồng ý</b>] để tiếp tục!","Xác nhận",function (r){ 
			if(r){
				LuuToaPhatThuoc(mahs, mapk, maloaihs);
			}
		});
	}
}
function guidulieuconggiamdinh(mahs,manhapvien,noigui,kieugui,guikhi){
    //kieugui=1:tudong
    //guikhi=1:intonghop
    //noigui='duoc': && la ngoai tru
    $.ajax({
      type: "POST",
      url: "../lp-in-tong-hop/guidulieuconggiamdinh.php",
	  data: {k_mahs:mahs,k_manhapvien:manhapvien,k_noigui:noigui,k_kieugui:kieugui,k_guikhi:guikhi},
      success : function(data){//jAlert(data);return false;
      
        if(data=='1'){
           //jAlert('Đã gửi dữ liệu BHXH...','Thông báo');return false;
        }else if(data=='0'){
           jAlert('Lỗi gửi dữ liệu BHXH...','Thông báo');return false;
        }else if(data=='3'){
           //jAlert('Lỗi gửi dữ liệu...');return false;
        }else{
           jAlert('Chưa khởi động Core Server...');return false;   
        }  
      }
    });
  }
function LuuToaPhatThuoc(mahs, mapk, maloaihs){
	GhiLog(mahs, mapk);
	$.ajax({
		type: "POST",
		url: "../includes/duyetdon.php",
		data: {
			 _Key:'DUYETDON',
			 _id:mahs,
			 _makho:$("#makho").val(),
			 _manguoidung:$("#dmanguoidung").val(),
			 _ngay:$("#dngayduyet").val()
		},
		beforeSend:function(){ $('.loading').fadeIn(1); },
		success: function(data){
			$(".loading").fadeOut(1);
			
			if(data == "DONE"){
				
				//GhiLog(mahs, mapk);
				//LayDanhSachBenhNhan();
				$('#showList').html("");
				$('#showListDetail').html("");
				$( "#isokb" ).val("");
				$( "#isokb" ).focus();
				guidulieuconggiamdinh(mahs,'0','duoc',1,0);
			}
			else if(data == "RELOADLIST"){
				//jAlert("Lỗi:<br/>Số lượng trong kho không đủ đáp ứng!");//Show chi tiết
				LoadDanhSachDapUng(mahs);
			}
			else{
				//jAlert("Lỗi:<br/>" + data + "<br/>Vui lòng kiểm tra lại!");
				var res = data.split("$");
				var str = "";
				if(res[0] == "FAIL1"){
					str = res[2];
				}
				else{
					str = res[1];
				}
				jConfirm("Xảy ra sự cố::<br/>" + data + "<br/>- Kết nối server kém!<br/>Nhấn [<b>Đồng ý</b>] để xem chi tiết số lượng đáp ứng của kho, hoặc nhấn <b>Lưu đơn</b> để thực hiện lại thao tác!", "Thông báo", function (r){ 
					if(r){
						LoadDanhSachDapUng(mahs);
					}
				});
				
			}
		}
	});
}


function LuuToaKhongRoBot(mahs, mapk, mabn, maloaihs){
	//Kiem tra don thuoc.
	var dathanhtoan = $("#dathanhtoan").val();
	var phantram_thu = $("#phantram_thu").val();
	var tinhtrang_thuphi = $("#tinhtrang_thuphi").val();
	if("Thu 0%" != phantram_thu){
		/*if(dathanhtoan != "Hồ sơ đã thanh toán"){
			jAlert("Hồ sơ chưa thanh toán viện phí trên hệ thống, hãy báo bộ phân liên quan để kết thúc quy trình khám!");
		}
		else*/ 
		if(tinhtrang_thuphi != "1"){
			jAlert("Hồ sơ chưa thanh toán viện phí trên hệ thống, hãy báo bộ phân liên quan để kết thúc quy trình khám!");
		}
		else{
			var str = "- Số khám bệnh: <b>" + $("#ct_skb").val() + "</b><br/>" + "- Họ tên: <b>" + $("#ct_hotenbn").val() + "</b><br/>" + "- Tổng chi: <b>" + $("#ct_tongchi").val() + "</b><br/>";
			jConfirm("<b>Xác nhận phát thuốc/vật tư cho bệnh nhân?</b><br/>" + str + "<br/>Nhấn [<b>Đồng ý</b>] để tiếp tục!","Xác nhận",function (r){ 
				if(r){
					LuuToaPhatThuocKhongRoBot(mahs, mapk, maloaihs);
				}
			});
		}
	}else{
		var str = "- Số khám bệnh: <b>" + $("#ct_skb").val() + "</b><br/>" + "- Họ tên: <b>" + $("#ct_hotenbn").val() + "</b><br/>" + "- Tổng chi: <b>" + $("#ct_tongchi").val() + "</b><br/>";
		jConfirm("<b>Xác nhận phát thuốc/vật tư cho bệnh nhân?</b><br/>" + str + "<br/>Nhấn [<b>Đồng ý</b>] để tiếp tục!","Xác nhận",function (r){ 
			if(r){
				LuuToaPhatThuocKhongRoBot(mahs, mapk, maloaihs);
			}
		});
	}
}



function LuuToaPhatThuocKhongRoBot(mahs, mapk, maloaihs){
	GhiLog(mahs, mapk);
	$.ajax({
		type: "POST",
		url: "../includes/duyetdon_khongrobot.php",
		data: {
			 _Key:'DUYETDON',
			 _id:mahs,
			 _makho:$("#makho").val(),
			 _manguoidung:$("#dmanguoidung").val(),
			 _ngay:$("#dngayduyet").val()
		},
		beforeSend:function(){ $('.loading').fadeIn(1); },
		success: function(data){
			$(".loading").fadeOut(1);
			
			if(data.trim() == "TRUE"){
				
				$('#showList').html("");
				$('#showListDetail').html("");
				$( "#isokb" ).val("");
				$( "#isokb" ).focus();
				
			}
		}
	});
}



function TraThuoc_MoKhoaHoSo(mahs,mapk,ttpk,ngaybd) {//alert();
	jConfirm('Đồng ý trả thuốc về kho?','Cảnh báo',function(r){
        if(r)
        {
			$.ajax({
				type: "POST",
				url: "../lp-kho-chan/hosongoaitru_daphatthuoc_xuly.php",
				data: {
					_mahs:mahs,
					_mapk:mapk,
					_makho:$("#makho").val(),
					ttpk:ttpk,
					_ngaybd:ngaybd
				}, 
				beforeSend:function(){
					$(".loading").fadeIn(1);  
				},
				success : function(data){
					LayDanhSachBenhNhan();
					DongToaThuoc();
					jAlert(data);
					$(".loading").fadeOut(1);
				},
				error: function(jqXHR, exception) {
					errorInfo(jqXHR, exception);
				}
			});
		}});
	$( '#ChiTietHoSoNgoaiTru' ).dialog('close');        
}

function HuyToa(mahs, mapk, mabn, maloaihs){
	var str = "- Số khám bệnh: <b>" + $("#ct_skb").val() + "</b><br/>" + "- Họ tên: <b>" + $("#ct_hotenbn").val() + "</b><br/>" + "- Tổng chi: <b>" + $("#ct_tongchi").val() + "</b><br/>";
	jConfirm("<b>Xác nhận hủy toa?</b><br/>" + str + "<br/>Nhấn [<b>Đồng ý</b>] để tiếp tục!","Xác nhận",function (r){ 
		if(r){
			$.ajax({
				type: "POST",
				url: "toathuoc_huytoa.php",					  
				data: {
					_mapk:mapk, 
					_mahs:mahs,
					_makho:$("#makho").val(), 
					_maloaihs:maloaihs
				},
				beforeSend:function(){
					$('img.loading').fadeIn(1);
				},
				success: function(result){
					LayDanhSachBenhNhan();
					$('img.loading').hide();
				}
			});
		}
	});		
}

function XemBangKe(mahs = ""){
    if(mahs != ""){
        var link = '../lp-in-tong-hop/xem-truoc-bang-ke-' + mahs;
        window.open(link,'myWindow' , 'toolbar=yes, scrollbars=yes, resizable=yes, top=0, left=0', 'width=800,height=800');
    }
}

function XemBangKe02(mahs = ""){
    if(mahs != ""){
        var link = '../lp-in-tong-hop/noi-tru-xem-truoc-bang-ke-' + mahs;
        window.open(link,'myWindow' , 'toolbar=yes, scrollbars=yes, resizable=yes, top=0, left=0', 'width=800,height=800');
    }
}

function InToaThuocNgoaiTru(mahs, mapk){
    window.open('../lp-kham-benh/in-toa-thuoc-'+mapk+'-'+mahs,'mywindow','width=800,height=800');    
}

function InToaVTYTNgoaiTru(mahs){
    window.open('../lp-kham-benh/in-phieu-vtyt-ngoai-tru-null-'+mahs,'mywindow','width=800,height=800');    
}

function DongToaThuoc(mahs, mapk){ 
	$('#Show_Toa').html("");
	$("#dngayduyet").val("");
}

function LayDanhSachBenhNhan(){
	$("#showList").html(html_loading);
	$.ajax({
		type: "POST",
		url: "../lp-kho-chan/phatthuoc_danhsach.php",
		data: {
			cauhinh_skb:$("#cauhinh_skb").val(),
			stype:$("#stype").val(),
			mabn:$("#imabn").val(),
			sokb:$("#isokb").val(),
			tenbn:$("#itenbn").val(),
			maloaihs:$("#smaloaihs").val(),
			dain:$("#sdain").val(),
			tungay:$("#itungay").val(),
			denngay:$("#idenngay").val(),
			makho:$("#makho").val()
		},
		beforeSend:function(){
			//$('img.loading').fadeIn(1);
		},
		success: function(result){  
			$('#showList').html(result);
		},
		error: function(jqXHR, exception) {
			errorInfo(jqXHR, exception);
		}
	});
	
}
//XemChiTietPhatThuoc
function XemChiTietPhatThuoc(mahs, type){
	if(mahs != ""){
		$("#showListDetail").html(html_loading);
		$.ajax({
			type: "POST",
			url: "../lp-kho-chan/phatthuoc_chitiet.php",
			data: {
				_mahs:mahs,
				_type:type,
				cauhinh_skb:$("#cauhinh_skb").val(),
				makho:$("#makho").val()
			},
			success : function(html){
				$("#showListDetail").html(html);
				
				$( "#btnLuuDon" ).focus();
			},
			error: function(jqXHR, exception) {
				errorInfo(jqXHR, exception);
			}
		});
	}
	else{
		$("#showListDetail").html("Chưa chọn hồ sơ!");
	}
}
//
function DanhSachHoSoChiTiet(key){
	$.ajax({
		type: "POST",  
		url: "../lp-kho-chan/phatthuoc_xemchitiet.php",
		data: {	_key:key, 
				_tungay:$("#itungay").val(),
				_denngay:$("#idenngay").val(),
				_maloaihs:$("#smaloaihs").val()
		},            
		success: function(html){
			$( "#frm_ChiTiet" ).dialog( "open" );
			$("#chitiet_kiemke").html(html);
		}
	});
}
//
function InDanhSachHoSoChiTiet(key){
	LoadDanhSachHoSoChiTiet(key);
	
}
function DongHienThiChiTiet(){
	$("#showListDetail").html("");
}
//
function LoadDanhSachHoSoChiTiet(key){
	$.ajax({
		type: "POST",  
		url: "../lp-kho-chan/phatthuoc_xemchitiet_in.php",
		data: {	_key:key, 
				_tungay:$("#itungay").val(),
				_denngay:$("#idenngay").val(),
				_maloaihs:$("#smaloaihs").val()
		},            
		success: function(html){
			$("#chitiet_kiemke").html(html);
			$('#frm_ChiTiet').fadeIn(1);
			InDanhSachHoSo();
		}
	});
}

function InDanhSachHoSo(){
	$('#chitiet_kiemke').print();
}

function LoadDanhSachDapUng(mahs = ""){
    if(mahs != ""){
		$("#showSoLuongDapUng").html("Đang lấy dữ liệu...<br/>Nhấn tìm kiếm, hoặc nhấn [<b>F5</b>] để tải lại hệ thống nếu thấy lâu!");
		$("#dialogSoLuongDapUng").dialog({
			autoOpen: false,
			modal : true,
			minWidth: 900,
			show: { effect: "blind", duration: 100 },
			hide: { effect: "blind", duration: 100 }
		});
		$("#dialogSoLuongDapUng").dialog("open");
		
		$.ajax({
			type: "POST",
			url: "../lp-kho-chan/drug_phatthuoc_sldapung.php",
			data: {
				_mahs:mahs,
				_makho:$("#makho").val()
			},
			success : function(html){
				$("#showSoLuongDapUng").html(html);
			}
		});
	}
}

function LoadDanhSachHoSoKemTheo(ngayhs, ngay1, ngay2){
    
	$("#showDanhSachKemTheo").html(html_loading);
	$("#dialogDanhSachKemTheo").dialog({
		autoOpen: false,
		modal : true,
		minWidth: 900,
		show: { effect: "blind", duration: 100 },
		hide: { effect: "blind", duration: 100 }
	});
	$("#dialogDanhSachKemTheo").dialog("open");
	
	$.ajax({
		type: "POST",
		url: "../lp-kho-chan/phatthuoc_hosokemtheo.php",
		data: {
			cauhinh_skb:$("#cauhinh_skb").val(),
			_ngayhs:ngayhs,
			_ngay1:ngay1,
			_ngay2:ngay2,
			_makho:$("#makho").val()
		},
		success : function(html){
			$("#showDanhSachKemTheo").html(html);
		}
	});
}

function LoadDanhSachHoSoKemTheoExcel(ngayhs, ngay1, ngay2){
    var link = '../lp-drug-export/export_daphatthuoc_ngoaitru.php?_ngayhs=' + ngayhs +
                                                       '&cauhinh_skb=' + $("#cauhinh_skb").val() +
                                                       '&_ngay1=' + ngay1 +
                                                       '&_ngay2=' + ngay2+
                                                       '&_makho=' + $("#makho").val();
	window.open(link,'_blank');
}
function TraThuocVeKho(mahs) {
	$.ajax({
		type: "POST",
		url: "../lp-kho-chan/hosongoaitru_daphatthuoc.php",
		data: {mahs:mahs}, 
		beforeSend:function(){
			$(".loading").fadeIn(1);  
		},
		success : function(html){
			$("#ChiTietHoSoNgoaiTru").html(html);
			$(".loading").fadeOut(1);
		},
		error: function(jqXHR, exception) {
			errorInfo(jqXHR, exception);
		}
	});
	$( '#ChiTietHoSoNgoaiTru' ).dialog('open');        
}
$(function(){
	document.title += ' | Phát thuốc';
	$( document ).tooltip();
	var d = new Date();
	$( "#imabn" ).focus();
	//LayDanhSachBenhNhan();
	//ThongTinHoSo();
	$("#tonghs").html("300");
	$("#btnTim").click(function(){
		LayDanhSachBenhNhan();
		ThongTinHoSo();
	});
	$( ".Enter" ).keypress(function( event ) {
        if ( event.which == 13 ) {
            LayDanhSachBenhNhan();
        }
    });
	
	$( "#imabn" ).keyup(function( e ) {
		var str = $("#imabn").val();
        if(str[str.length - 1] == '$'){
			$("#imabn").val(str.substring(0, str.length - 1));
			LayDanhSachBenhNhan();
		}
		else if(e.keyCode == '13'){
			$("#imabn").val(str);
			LayDanhSachBenhNhan();
		}
    });
	
	$( '#ChiTietHoSoNgoaiTru' ).dialog({
		autoOpen: false,
		modal: true,
		minWidth: 800,
		minHeight: 380
	});
	
	$(".dialogInfo").dialog({
        autoOpen: false,
        modal : true,
        minWidth: 800,
        show: { effect: "blind", duration: 100 },
        hide: { effect: "blind", duration: 100 }
    });
	
	$(".goiten").livequery('click',function() {
		$.ajax({
			type: "POST",
			url: "../includes/goiten.php",  
			data: {word:$(this).attr('val')},
			beforeSend:function(){
				$("#GoiTenBenhNhan").html('<label style="font-family: Time New Romans;font-style: italic;">Vui lòng đợi . . . </label>');  
			},
			success: function(result){  
				$('#GoiTenBenhNhan').html(result);
				$("img.loading").hide();
			}
		});
	});

	$(".idate").datepicker({ yearRange: '2000:' + (d.getFullYear() +20)});
	$(".idatetime").datetimepicker({lang:'vi',step:5,format:'d/m/Y H:i'});
	$("#chkTrongNgay").click(function(){testTrongNgay();});
	$('.frmdialog_close').click(function(){
        $( ".dialogInfo" ).dialog( "close" );
        
    });
	$("#splitter").zinoSplitter({
        panes: [
            {size: 450}, 
            {region: "east"}
        ]
    });
	
}); 
