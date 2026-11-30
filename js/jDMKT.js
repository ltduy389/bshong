var s_khoaphong = [];
function loadKhoaPhong(maphong){
	$('#jsTree_KhoaPhong_json').html('<div id="jsTree_KhoaPhong" style="height: 150px;overflow: auto;margin-top: 2px; margin-left: 0; vertical-align: top; border-top: #136fd8 1px solid;"></div>');
	$.ajax({
		type: "POST",
		url: "banggia_dichvu_caykhoakhong_json.php",
		data:{ _maphong:maphong},
		dataType: "json",
		beforeSend:function(){
			$(".loading").fadeIn(1);
		},
		success : function(json){ //jAlert(json[2]) ;
			//Cây khoa phòng
			$('#jsTree_KhoaPhong')
				.jstree({
					'core' : {
						'data' : json,
						'themes' : {
							'responsive' : false
						}
					},
					"search" : {
						"show_only_matches" : true
					},
					'plugins' : ['contextmenu','checkbox','search']
				}).bind("select_node.jstree", function (event, data) {
					return data.instance.toggle_node(data.node);
				})
				.on('changed.jstree', function (e, data) {
					var i, j, p = [];
					s_khoaphong = [];
					for(i = 0, j = data.selected.length; i < j; i++) {
					  s_khoaphong.push(data.instance.get_node(data.selected[i]).id);
					}
					//$('#test').html(s_nguoidung.join('-'));
				})
				;
			$(".loading").hide();
		}
	});
}

function deleteDGDV(){
	
}
function disableFrom_GiaDichVu(){
	//$('#lbl_giadichvu').fadeIn(1);
	$('#lbl_addgiadichvu').fadeIn(1);
	$('#vungLuuCapNhat_Gia').fadeOut(1);
	$('#vungLuuCapNhat_Gia_Moi').fadeOut(1);
	$("#data_dichvu").find("input[type=text],input[type=checkbox]").each(function(){
		$(this).removeClass('error');
		$(this).attr("readonly", "readonly");
		$(this).css('background', '#F5FFFA');
		//$(this).css('border', 'none');
		/*$('#jsTree_KhoaPhong li').each( function() {
			$("#jsTree_KhoaPhong").jstree().disable_node(this.id);
		});*/
	});
}
function disableFrom_GiaDichVu_Insert(){
	$('#lbl_giadichvu').fadeIn(1);
	$('#vungLuuCapNhat_Gia').fadeOut(1);
	$('#vungLuuCapNhat_Gia_Moi').fadeOut(1);
	$("#data_dichvu").find("input[type=text],input[type=checkbox]").each(function(){
		$(this).removeClass('error');
		$(this).attr("readonly", "readonly");
		$(this).css('background', '#F5FFFA');
		//$(this).css('border', 'none');
		/*$('#jsTree_KhoaPhong li').each( function() {
			$("#jsTree_KhoaPhong").jstree().disable_node(this.id);
		});*/
	});
}
function enableFrom_GiaDichVu(){
	$('#lbl_addgiadichvu').fadeOut(1);
	$('#vungLuuCapNhat_Gia_Moi').fadeOut(1);
	$('#vungLuuCapNhat_Gia').fadeIn(1);
	$('#lbl_giadichvu').fadeOut(1);
	$("#data_dichvu").find("input[type=text],textarea").each(function(){
		$(this).removeClass('error');
		$(this).removeAttr("readonly");
		$(this).css('background', '#FFF');
		//$(this).css('border', 'none');
	});
}
function enableFrom_GiaDichVu_Insert(){
	$('#vungLuuCapNhat_Gia_Moi').fadeIn(1);
	$('#lbl_addgiadichvu').fadeOut(1);
	$('#madinhgiadv').val('');
	$('#ngayapdung_gia').val('15/07/2018');
	$("#data_dichvu").find("input[type=text],textarea").each(function(){
		$(this).removeClass('error');
		$(this).removeAttr("readonly");
		$(this).css('background', '#FFF');
		//$(this).css('border', 'none');
	});
}
function ClearFrom_GiaDichVu(){
	$("#data_dichvu").find("input[type=text],textarea").each(function(){
		$(this).val('0');
	});
	$('#ngayapdung_gia').val('');
}
function disableFrom_ThongTin(){
	$('#lbl_thongtin').fadeIn(1);
	$('#vungLuuCapNhat').fadeOut(1);
	$("#frmDM_DichVu").find("input[type=text],textarea").each(function(){
		$(this).removeClass('error');
		$(this).attr("readonly", "readonly");
		$(this).css('background', '#F5FFFA');
		//$(this).css('border', 'none');
	});
	$("#frmDM_DichVu").find("input[type=checkbox],input[type=radio],select").each(function(){
		$(this).removeClass('error');
		$(this).prop('disabled', true);
		$(this).css('background', '#F5FFFA');
		//$(this).css('border', 'none');
	});
}
function enableFrom_ThongTin(){
	$('#vungLuuCapNhat').fadeIn(1);
	$('#lbl_thongtin').fadeOut(1);
	$("#frmDM_DichVu").find("input[type=text],textarea").each(function(){
		$(this).removeClass('error');
		$(this).removeAttr("readonly");
		$(this).css('background', '#FFF');
		//$(this).css('border', 'none');
	});
	$("#frmDM_DichVu").find("input[type=checkbox],input[type=radio],select").each(function(){
		$(this).removeClass('error');
		$(this).prop('disabled', false);
		$(this).css('background', '#FFF');
		//$(this).css('border', 'none');
	});
}
function openChiTiet(){
	$("#dialogChiTietDichVu").dialog({
		autoOpen: false,
		modal : true,
		width: $(window).width() - 50,
        height: $(window).height() - 50,
		show: { effect: "blind", duration: 100 },
		hide: { effect: "blind", duration: 100 }
	});
	$("#dialogChiTietDichVu").dialog("open");
}
function TroGiup(){
	$("#dialogHelp").dialog({
		autoOpen: false,
		modal : true,
		minWidth: 400
	});
	$("#dialogHelp").dialog("open");
}

//Reset lại các input 
function clearInput(){
	$("#data_dichvu :input[type=text]").each(function(){
		$(this).val('');
		$(this).removeClass('error');
	});
	$(".khoaphong").val('');
	if($("#ckApGia").is(':checked')){
		$('#ck').val('yes');
	}else{
		$('#ck').val('no');
	}
}

function loadThongTin_Xem(madv,tinhtrang)
{
	$.ajax({
		type: "GET",
		url: "banggia_dichvu_xemchitiet_thongtin.php",
		data: {_madv:madv,_tinhtrang:tinhtrang},
		success: function(data){
			$("#thongtinDV").html(data);
			if(madv!='lp_insert_leopard_2016')
				disableFrom_ThongTin();
			//disableFrom_GiaDichVu();
			ClearFrom_GiaDichVu();
		}
	});
}

function loadMaNhomCha(madv)
{//jAlert(madv);
	$.ajax({
		type: "GET",
		url: "banggia_dichvu_timnhomcha_ajax.php",
		data: {_madv:madv},
		success: function(data){//jAlert(data);
			$("#show_manhomdv_cha").val(data);
		}
	});
}
function saveApGiaDichVu(insert="0")
{
	//alert($("#giadichvu").val());
	//return false;
	if($('#data_dichvu').valid()){
		$.ajax({
			type: "POST",
			url: "banggia_dichvu_dinhgia_xuly.php",
			data: $("#data_dichvu :input").serialize()+'&listphong='+s_khoaphong+'&insert='+insert,
			beforeSend:function(){
				$(".loading").fadeIn(1);
			},
			success: function(data){//jAlert(data);
				if(data.trim()=='') {
					if ($("#ckApGia").is(':checked')) {
						loadThongTin_Gia($('#madv').val(),1,$("#madinhgiadv").val());
						if ($("#ckApGiaKhoaPhongNULL").is(':checked')) {
							loadList_DaApGia_KhoaPhongNULL();
							
						} else {
							loadListFULL();
						}
						//jAlert('Cập nhật giá dịch vụ thành công!');
					}
					else {
						//jAlert('Thiết lập giá dịch vụ thành công!');
						loadListFULL();
						//$("#dialogChiTietDichVu").dialog("close");
					}
					
					loadListFULL_GiaTheoThoiGian($('#madv').val());
					disableFrom_GiaDichVu();
				}
				else {jAlert(data);}
				//loadListFULL();
				
				$(".loading").fadeOut(1);
			}
		});
	}
}
function saveThongTinDichVu(loai,madv="")
{
	if(madv=='') madv = $('#idmadv').val();
	//alert($('#madv').val()+" (1)");
	if($("#frmDM_DichVu").valid())// Kiểm tra trước khi xử lý
	{
		$.ajax({
			type: "GET",
			url: "banggia_dichvu_luu_thongtin.php",
			data: {loai: loai, data: $('#frmDM_DichVu').serialize()},
			success: function (result) {//jAlert(result);
				//alert($('#madv').val()+" (2)");
				if(result.trim()!='')
				{
					jAlert(result);
				}
				else
				{
					//alert($('#madv').val()+" (3)");
					if(loai=='update') loadThongTin_Xem(madv,1);
					if(loai=='insert') {
						$('#id_lbl_show_log').html('Thêm dịch vụ thành công!');
						//$('#id_lbl_show_log').delay(3000).fadeOut(100);
					}
					loadListFULL_GiaTheoThoiGian(madv);
					loadListFULL();
				}
			}
		});
	}
}
function loadThongTin_Gia(madv,tinhtrang,madinhgiadv="",admin="0")
{
	//alert(admin);
	$.ajax({
		type: "POST",
		cache: false,
		url: "banggia_dichvu_dinhgia_json.php",
		data: {_madv:madv,_tinhtrang:tinhtrang,_madinhgiadv:madinhgiadv},
		dataType: "json",
		success: function(json) { //jAlert(json);
			// GÁN GIÁ TRỊ TRONG JSON VÀO CÁC INPUT
			$("#madv").val(json.madv);
			$("#madinhgiadv").val(madinhgiadv);
			$("#tendv").val(json.tendv);
			$("#giadichvu").val(json.giadichvu);
			$("#thuphi").val(json.thuphi);
			$("#treem").val(json.treem);
			$("#bvsk").val(json.bvsk);
			$("#bhyt").val(json.bhyt);
			$("#giachuongtrinh").val(json.giachuongtrinh);
			$("#ngayapdung_gia").val(json.ngayapdung);

			tinhtien_PhuThu();

			loadKhoaPhong(json.maphong);

			
			if (tinhtrang == 0){
				$('#lbl_giadichvu').fadeOut(1);
				$('#vungLuuCapNhat_Gia').fadeIn(1);
				enableFrom_GiaDichVu();
			}

			
			$('#id_lbl_show_log').html(json.show_log);

			if($("#ckApGia").is(':checked')) disableFrom_GiaDichVu();
			if (admin=='1'){enableFrom_GiaDichVu();}
			$("#thuphi").focus();
		}
	});
}
function loadChiTiet(madv,tinhtrang)
{
	openChiTiet();
	loadThongTin_Xem(madv,tinhtrang);
	//loadKhoaPhong('');
	loadListFULL_GiaTheoThoiGian(madv);
	//loadThongTin_Gia(madv,tinhtrang);
}

function close_FromThem(){
	$("#dialogChiTietDichVu").dialog("close");
	clearInput();
}
function loadFromThem()
{
	openChiTiet();
	loadThongTin_Xem('lp_insert_leopard_2016',0);
	//enableFrom_ThongTin();
	disableFrom_GiaDichVu();
	clearInput();
	loadKhoaPhong('');
	loadListFULL_GiaTheoThoiGian('NULLLLLLLLLLLLLLLLLL');
	$('#lbl_giadichvu').fadeOut(1);
	$('#vungLuuCapNhat_Gia').fadeOut(1);
	$('#id_lbl_show_log').html('');
	//loadThongTin_Gia(madv,tinhtrang);
}

function khoaDichVu(tinhtrang,madv,tendv)
{
	jConfirm("Khóa dịch vụ <b>"+tendv+"</b>?",'Thông báo',function(r){
		if(r)
		{
			$.ajax({
				type: "GET",
				url: "banggia_dichvu_anhien.php",
				data:{
					tinhtrang:tinhtrang,
					madv:madv
				},
				success: function(result){//jAlert(result);
					loadListFULL();
				}
			});
		}
	});
}
function loadListFULL_GiaTheoThoiGian(madv)
{
	$('#madv').val(madv);
	$.ajax({
		type: "POST",
		url: "banggia_dichvu_danhsach_giadvkt_theothoigian.php",
		data:{
			_madv:madv
		},
		beforeSend:function(){
			$("#dsGiaSuDungTheoThoiGian").html("<div style='height:250px;text-align: center;margin-top: 10px;font-size: 10pt;margin: 5px;opacity: 0.9'>Đang lấy dữ liệu giá DV...<br/>Nhấn [<b>F5</b>] nếu thấy quá lâu!</div>");
		},
		success: function(result){
			$('#dsGiaSuDungTheoThoiGian').html(result);
		}
	});
}
function loadListFULL()
{
	$.ajax({
		type: "GET",
		url: "banggia_dichvu_danhsach.php",
		data:{
			_page : $("#tranghientai").val(),
			_keyword:$('#txtdichvu').val(),
			tinhtrang:$("#ckApGia").is(':checked') ? 1 : 0,
			khoaphongnull:$("#ckApGiaKhoaPhongNULL").is(':checked') ? 1 : 0,
			loaidv: $("#ckLaDichVu").is(':checked') ? 1 : 0,
			manhom: $("#nhomdichvu").val(),
			chuyenkhoadv: $("#chuyenkhoadv").val(),
			anhien: $("#anhien").val(),
			dvkythuatcao: $("#dvkythuatcao").val(),
			dvtuxacnhan: $("#dvtuxacnhan").val(),
			dichvuthuongdung: $("#dichvuthuongdung").val(),
			trongdm_bhyt: $("#trongdm_bhyt").val(),
			phantuyenkythuat: $("#phantuyenkythuat").val(),
			vuottuyen: $("#vuottuyen").val(),
			gioitinh_sudung: $("#gioitinh_sudung").val(),
			chenhlech: $("#chenhlech").val(),
			idngayapdung: $("#idngayapdung").val()
		}, // tìm DVKT đã định giá
		beforeSend:function(){
			$(".dsDichVuDinhGia").html("<div style='height:250px;text-align: center;margin-top: 10px;font-size: 10pt;margin: 5px;opacity: 0.9'>Đang lấy dữ liệu...<br/>Nhấn [<b>F5</b>] nếu thấy quá lâu!</div>");
		},
		success: function(result){
			$('.dsDichVuDinhGia').html(result);
			
		}
	});
}

/*Number.prototype.formatMoney = function(c, d, t){
var n = this, 
    c = isNaN(c = Math.abs(c)) ? 2 : c, 
    d = d == undefined ? "." : d, 
    t = t == undefined ? "," : t, 
    s = n < 0 ? "-" : "", 
    i = String(parseInt(n = Math.abs(Number(n) || 0).toFixed(c))), 
    j = (j = i.length) > 3 ? j % 3 : 0;
   return s + (j ? i.substr(0, j) + t : "") + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + t) + (c ? d + Math.abs(n - i).toFixed(c).slice(2) : "");
 };*/

function tinhtien_PhuThu(){
	var tien_phuthu = 0;
	if($("#bhyt").val().trim()!='' && $("#giadichvu").val().trim() != '' && isNaN($("#bhyt").val())==false && isNaN($("#giadichvu").val())==false) {
		tien_phuthu = $("#giadichvu").val() - $("#bhyt").val();
		//tien_phuthu = tien_phuthu.formatMoney(0, '.', ',');
		if(tien_phuthu >= 0)
		{
			$("#tien_phuthu").html(tien_phuthu);
			$("#giadichvu_phuthu").val(tien_phuthu);
		}
	}
}
function loadList_DaApGia_KhoaPhongNULL(page){//Hàm load danh sách các DV đã áp giá chưa có khoa phòng
		$.ajax({
			type: "POST",  
			url: "dsDichVuDinhGiaKhoaPhongNULL.php",
			data: {_page:page},
			beforeSend:function(){
				$(".loading").fadeIn(1);  
			},
			success : function(html){
				$(".dsDichVuDinhGia").html(html);
				$(".loading").fadeOut(1);
			}
		});
}

function xuatdsdichvu()
{
	$.ajax({
		type: "POST",
		url: "dmdichvukythuat_export.php",
		data:"",
		success: function(data){//jAlert(data);
			location.href = data;
		}
	});
}

$(function(){
	document.title = 'CÀI ĐẶT | Định giá dịch vụ';
	/* Tìm kiếm */
	$('#txtTimKiemKhoaPhong').keyup(function () { 
		var v = $('#txtTimKiemKhoaPhong').val();
		$('#jsTree_KhoaPhong').jstree(true).search(v); 
	});
	// Đối tượng thời gian hiện tại
	//var d = new Date();
	
	$("#ngayapdung_gia").datepicker({yearRange: '2014:2020'});
	//$("#ngayapdung_gia").datepicker({yearRange: '2017:'+ (d.getFullYear()+1) )});
	
	//loadKhoaPhong('');
	$.validator.messages.required = "";
	$.validator.messages.number = "";
	$('#data_dichvu').validate();
	$('#frmDM_DichVu').validate();
	$(document).tooltip();
	loadListFULL();
	/*$(document).delegate("td.xemchitiet","click",function(e){
	//$("td.xemchitiet").livequery('click',function(){
		openChiTiet();
		loadChiTiet();
	});*/
	$('#thuphi').number( true, 0 );
	$('#bhyt').number( true, 0 );
	$('#treem').number( true, 0 );
	$('#bvsk').number( true, 0 );
	$('#giadichvu').number( true, 0 );
	$('#giadichvu_phuthu').number( true, 0 );
	//$('#tien_phuthu').number( true, 0 );
	
	//$("#ngayapdung_gia").mask("99/99/9999",{placeholder:" "});
	
	$("#ckApGia").click(function(){
		$("#tranghientai").val(1);
		if($("#ckApGia").is(':checked')){
			$('#anhiencheck').fadeIn('1');
			loadListFULL();$('#ck').val('yes');
		}else{
			$('#anhiencheck').fadeOut('1');
			loadListFULL();$('#ck').val('no');
		}
	});
	
	$("#ckApGiaKhoaPhongNULL").click(function(){  
		if($("#ckApGiaKhoaPhongNULL").is(':checked')){ 
			loadList_DaApGia_KhoaPhongNULL(1);$('#ck').val('yes')
		}else{loadListFULL();$('#ck').val('yes')}
	});
	
	$("#ckLaDichVu").click(function(){  
		if($("#ckApGiaKhoaPhongNULL").is(':checked')){ 
			loadList_DaApGia_KhoaPhongNULL(1);$('#ck').val('yes')
		}else{loadListFULL();$('#ck').val('yes')}
	});
	
	$("#id_tendv").keyup(function() {
		if($("#id_tentt37").val().trim()=='')
		{
			$("#id_tentt37").val($("#id_tendv").val());
		}
	});
	$("#giadichvu").keyup(function(){
		tinhtien_PhuThu();
	});
	$("#bhyt").keyup(function(){
		$("#treem").val($(this).val());
		$("#giadichvu").val($(this).val());
		tinhtien_PhuThu();
	});
	$("#thuphi").keyup(function(){
		//$("#giadichvu").val($(this).val());
	});
	$("a.ClickPage").livequery('click',function(e) {
		e.preventDefault();
		$('#tranghientai').val($(this).attr('val'));
		loadListFULL();
	});
	
	/* Tìm kiếm */
	$("#txtdichvu").keyup(function(e){ 
		if(e.keyCode == 13)
			loadListFULL(); 
	});
	/* Lọc theo nhóm dv */
	$("#nhomdichvu").change(function() { loadListFULL(); });
	$("#chuyenkhoadv").change(function() { loadListFULL(); });
	$("#anhien").change(function() { loadListFULL(); });
	$("#dvkythuatcao").change(function() { loadListFULL(); });
	$("#dvtuxacnhan").change(function() { loadListFULL(); });
	$("#dichvuthuongdung").change(function() { loadListFULL(); });
	$("#phantuyenkythuat").change(function() { loadListFULL(); });
	$("#vuottuyen").change(function() { loadListFULL(); });
	$("#trongdm_bhyt").change(function() { loadListFULL(); });
	$("#gioitinh_sudung").change(function() { loadListFULL(); });
	$("#chenhlech").change(function() { loadListFULL(); });

	$('#kt_nhomdv').livequery('change',function(){loadMaNhomCha($(this).val()); });

	$(".khoaphong").change(function() {
		$.ajax({
			type: "POST",
			url: "dmkhoa_chonkhoa_ajax.php",
			data: {_makhoa:$(this).val()},
			success: function(result){
				$('.phongkhoa').html(result);
			}
		});
	});
});