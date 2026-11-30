document.onkeydown = function (e) {
	e = e || window.event;//Get event
	if (e.ctrlKey) {
		var c = e.which || e.keyCode;//Get key code
		switch (c) {
			case 49://Block Ctrl+1
			case 50://Block Ctrl+2
			case 83://Block Ctrl+S
			case 87://Block Ctrl+W --Not work in Chrome
				e.preventDefault();     
				e.stopPropagation();
			break;
		}
	}
};


//Lấy danh sách
function LogCanhBaoTiepNhan(noidung,thaotac){
	$.ajax({
		type: "POST",
		url: "../lp-tiep-nhan-kham/log_thaotactiepnhan_capnhat.php",
		data:{ _noidung:noidung, _thaotac:thaotac},
		success : function(result){ }
	});
}
	//
	var jsonThongTinThe = '';
    var s_dichvu = null;
    //
    var trangthai_dangky_dichvu = 0;
    //Mảng chứa mã nơi đối tượng sinh sống (K1, K2, K3)
    var arr_k = ["K1","K2","K3"];
    var loaitiepnhan = 'moi';
    function timkiemBenhNhan(){
        var ngay = 'everyday';
        if($("#bn_trongngay").is(':checked')){
            ngay = 'now';
        }
        $.ajax({
            type: "POST",
            url: "dsBenhNhanTimKiem.php",
            data: {k_ma:$("#mabn_tim").val(),k_ten:$("#tenbn_tim").val(),k_cmnd:$("#cmnd_tim").val(),k_bhyt:$("#sobhyt_tim").val(),k_ngay:ngay,_page:$('#tranghientai').val()},
            success: function(result){
                $('#dsKetQuaTimKiem').html(result);
            }
        });
    }
	
	function kiemtra_mabv(){
		var the_bhyt_mabv = $('#the1_bhyt_2_kytu_bv').val()+$('#the1_bhyt_3_kytu_bv').val();
        return $.ajax({
            type: "POST",
            url: '../lp-confirm/check_thebhyt_ajax.php',
            data: {mabv: the_bhyt_mabv},
            async: !1,
            error: function(jqXHR, exception) {
                if (jqXHR.status === 0) {
                    jAlert('Not connect.n Verify Network.','Lỗi');
                } else if (jqXHR.status == 404) {
                    jAlert('Requested page not found. [404]','Lỗi');
                } else if (jqXHR.status == 500) {
                    jAlert('Internal Server Error [500].','Lỗi');
                } else if (exception === 'parsererror') {
                    jAlert('Requested JSON parse failed.','Lỗi');
                } else if (exception === 'timeout') {
                    jAlert('Time out error.');
                } else if (exception === 'abort') {
                    jAlert('Ajax request aborted.','Lỗi');
                } else {
                    jAlert('Uncaught Error.n' + jqXHR.responseText);
                }
                $(".loading").fadeOut(1);
            }
        });
    }
	
	function KiemTraHSD_BHYT()
	{
		//jAlert ("Khong goi ham.");
		if($("input.the1_NgayThamGia").val().trim() != '')
		{ 
			var dateStart = parseDate($("input.the1_NgayThamGia").val());//Ngày tham gia
			var dateEnd = parseDate($("#the1_HanSuDung").val());//Hạn sử dụng
			var dateNow = new Date();//Ngày hiện tại
			var HSD_NTG = dateEnd.getTime() - dateStart.getTime(); // lấy độ lệch của HSD và NTG, đơn vị tính là millisecond
			var HT_HSD = dateNow.getTime() - dateEnd.getTime(); // lấy độ lệch của NOW và HSD, đơn vị tính là millisecond
			var HT_NTG = dateNow.getTime() - dateStart.getTime(); // lấy độ lệch của NOW và NTG, đơn vị tính là millisecond
			var time_HSD_NTG = Math.round(HSD_NTG / 1000 / 60 / 60 / 24);// > 0
			var time_HT_HSD = Math.round(HT_HSD / 1000 / 60 / 60 / 24);  // > 0   
			var time_HT_NTG = Math.round(HT_NTG / 1000 / 60 / 60 / 24);  // > 0
			
			//jAlert('NTG: ' + dateStart + ' | ' + time_HSD_NTG + '<br>HSD: ' + dateEnd + ' | ' +time_HT_HSD + '<br>HT: ' + dateNow + ' | ' + time_HT_NTG);

				if(time_HT_NTG >= 0) // ngày tham gia < ngày hiện tại --> thẻ chưa sử dụng được
				{
					if(time_HT_HSD >= 1)
					{
						jAlert('Thẻ BHYT đã hết <strong>hạn sử dụng</strong>!');
						TroChuot('#the1_HanSuDung');
					}
					else if(time_HT_HSD == 0)
					{
						jAlert('Hạn sử dụng thẻ BHYT còn <strong>' + 1 + '</strong> ngày');
					}
					else if(time_HT_HSD < 0 && Math.abs(time_HT_HSD) < 30)
					{
						jAlert('Hạn sử dụng thẻ BHYT còn <strong>' + Math.abs(time_HT_HSD) + '</strong> ngày');
						TroChuot('#NoiGioiThieu_BHYT');
					}
				}
				else
				{
					jAlert('Thẻ BHYT chưa có hiệu lực!');
					TroChuot('#the1_NgayThamGia');
				}
			

		}
	}
	
	function load_frmTiepNhanNhanh_ChiTiet(){
		$.ajax({
            type: "POST",
            url: "frmTiepNhanNhanh.php",
            success: function(result){
                $('#frmNhanBenhNhan').html(result);
            }
        });
	}
	function load_frmTiepNhanNhanh(){
		$("#frmNhanBenhNhan").dialog({
            autoOpen: false,
            modal : true,
            width: 950,
            show: { effect: "blind", duration: 100 },
            hide: { effect: "blind", duration: 100 }
        });
		load_frmTiepNhanNhanh_ChiTiet();
		//Load frm nhap lieu
		$("#frmNhanBenhNhan").dialog("open");
		
	}
	
	function timkiemBenhNhan_ID(){
        $.ajax({
            type: "POST",
            url: "dsBenhNhanTimKiem_ID.php",
            data: {id:$("#IDMaBN").val().trim()},
            success: function(result){
				if(result.trim().length == 19)
				{
					jsonThongTinTimKiemBenhNhan(result);
					$( "#tabs" ).tabs({
						active: 0
					});

				}
				else jAlert('KHÔNG TÌM THẤY '+result);
            }
        });
    }
    //Tìm kiếm theo số thẻ BHYT
    /*
     * 
     * @param {type} sothe
     * @returns 
     * khongtimthay : chưa tồn tại trong hệ thống --> bệnh nhân mới
     * cungmotnguoi :  tiếp nhận dư thừa dữ liệu
     * BN67074200415217969 : trả về 1 mabn đầy đủ 19 ký tự --> bệnh nhân cũ
     */

	 
function hienthithonhtinthetuconggiamdinh(sothe,hoten,ngaysinh,gioitinh,noidkbd,ngaytu,ngayden,diachi,ketnoithongtuyen){
	//jAlert(diachi);
	
		 $.ajax({
				type: "POST",
				cache: false,
				url: "./kiemtra_lichsukham_hethongbhyt2018.php",
				data: {_tenbn:hoten,_sothe:sothe,_namsinh:ngaysinh,_gioitinh:gioitinh,_maDKBD:noidkbd,_gtTheTu:ngaytu,_gtTheDen:ngayden,_diachi:diachi
				},
				dataType: "json",
				timeout: 5000,
				success: function(json){				
						$('#thongtinthebhyt_tucong').html(json.thongtindung);						
						$('#the1_bhyt_kytu_k').val(json.maKV.trim());
						$('#the1_NgayThamGia').val(json.gtTheTu.trim());
						$('#the1_HanSuDung').val(json.gtTheDen.trim());
						$('#the1_NgayBHYT05Nam').val(json.ngayDu5Nam.trim());
						$('.the1_KCBBD').html(json.tenDKBD.trim());
						/*$('#NLV_CoQuan_BHYT').val(json.diaChi.trim());
						$('.BHYT_DiaChi').html(json.diaChi.trim());
						$('.the1_KCBBD').html(json.tenDKBD.trim());
						if(json.gioiTinh.trim()=='Nam') $('#GioiTinh').val('1');
						else if(json.gioiTinh.trim()=='Nữ') $('#GioiTinh').val('2');
						else $('#GioiTinh').val('3');
						$('.the_gioitinh').html(json.gioiTinh.trim());*/
						jsonThongTinThe = json;
						
					},
				error: function(xmlhttprequest, textstatus, message) {
					if(textstatus==="timeout") {
					   $('#thongtinthebhyt_tucong').html("9999-Công giám định quá tải, vui lòng nhập bằng phương pháp thủ công");
					} else {
					   $('#thongtinthebhyt_tucong').html("9999-Công giám định quá tải, vui lòng nhập bằng phương pháp thủ công");
					}
				}
			})


}

function luutiepnhan(sothe,hoten,ngaysinh,gioitinh,noidkbd,ngaytu,ngayden,diachi,url2){

		 $.ajax({
				type: "POST",
				cache: false,
				url: "./kiemtra_lichsukham_hethongbhyt2018.php",
				data: {_tenbn:hoten,_sothe:sothe,_namsinh:ngaysinh,_gioitinh:gioitinh,_maDKBD:noidkbd,_gtTheTu:ngaytu,_gtTheDen:ngayden,_diachi:diachi
				},
				dataType: "json",
				timeout: 5000,
				success: function(json){				
						if(json.maKetQua.trim()=="999" || json.maKetQua.trim()=="000" || json.maKetQua.trim()=="001" || json.maKetQua.trim()=="002" || json.maKetQua.trim()=="003" || json.maKetQua.trim()=="004" || json.maKetQua.trim()=="100" || json.maKetQua.trim()=="101" || json.maKetQua.trim()=="130" || json.maKetQua.trim()=="1010" || json.maKetQua.trim()=="1006"){
							KiemTraHSD_BHYT;
							document.forms["TiepNhanBenhNhan"].action = url2;
							document.forms["TiepNhanBenhNhan"].submit();  							
						}else{
							jAlert('Thẻ lỗi không thể tiếp tục khám. <br>Vui lòng kiểm tra lại .!'+json.maKetQua.trim());
						}						
						
					},
				error: function(xmlhttprequest, textstatus, message) {
					if(textstatus==="timeout") {
						KiemTraHSD_BHYT;
						document.forms["TiepNhanBenhNhan"].action = url2;
						document.forms["TiepNhanBenhNhan"].submit();  					  
					} else {
						KiemTraHSD_BHYT;
						document.forms["TiepNhanBenhNhan"].action = url2;
						document.forms["TiepNhanBenhNhan"].submit();  					   
					}
				}
			})

}	 
	 
    //Tìm kiếm bệnh nhận theo mabn và load thông tin hành chánh + thông tin thẻ (nếu có) lên form
    function jsonThongTinTimKiemBenhNhan(mabn,str=''){
        $("#lblTiepNhan").html('TIẾP NHẬN CŨ');$("#MaBN").css('color','#F00');loaitiepnhan='cu';
        $.ajax({
            type: "POST",
            cache: false,
            url: "benhnhan_chitiet_json.php",
            data: {mabn:mabn},
            dataType: "json",
            success: function(json){
                // GÁN GIÁ TRỊ TRONG JSON VÀO CÁC INPUT TƯƠNG ỨNG
                $("#IDMaBN").val(json.id);
                $("#MaBN").val(json.mabn);
                $("#CMND").val(json.cmnd);
                $("#hoten").val(json.hotenbn).trigger("change");
				$('#hoten').prop('readonly', true);
                $("#GioiTinh").val(json.gioitinh).trigger("chosen:updated");$("#GioiTinh").trigger("change");
                $("#DanToc").val(json.madantoc).trigger("chosen:updated");
                $("#Tuoi").prop('readonly', true);
                $("#Ngay").val(json.ngaysinh);$("#Ngay").prop('readonly', true);
                $("#Thang").val(json.thangsinh);$("#Thang").prop('readonly', true);
                $("#Nam").val(json.namsinh).trigger('change');$("#Nam").prop('readonly', true);
                $("#QuocTich").val(json.quoctich);$("#QuocTich").trigger("chosen:updated");
                if(json.mapx != json.mapx_bhyt)
                {
                    $('#chkDiaChiBHYT').prop('checked', false);
                }
                else
                    $('#chkDiaChiBHYT').prop('checked', true);
                if(json.coquan_bhyt == '') {$(".chk_CoQuan_BHYT").prop('checked', false);$(".lbCoQuan_BHYT").css('text-decoration','line-through');}
                $("#TinhThanh_CMND").val(json.matt).trigger("chosen:updated");
                if($('#chkDiaChiBHYT').is(':checked'))
                {
                        $("#TinhThanh_BHYT").val(json.matt).trigger("chosen:updated");
                        $("#TinhThanh_BHYT").trigger('change');
                }
                //$("#TinhThanh_CMND").trigger('change');
                //$("#Quan_CMND").val(json.maqh).trigger("chosen:updated");
                //$("#Quan_CMND").val('665-Huyện Đắk Song').trigger("chosen:updated");
                //document.getElementById('Quan_CMND').value = json.maqh;
                //$('#Quan_CMND option[value="'+json.maqh+'"]').attr('selected','selected').trigger("chosen:updated");

                $.ajax({
                    type: "POST",
                    url: 'LayDanhSachQuan.php',
                    data: {id: json.matt,pos:'CMND',maqh:json.maqh},
                    success: function(result){
                        $("#Quan_CMND").html(result).trigger("chosen:updated");
                        if($('#chkDiaChiBHYT').is(':checked'))
                        {
                            $("#Quan_BHYT").val(json.maqh).trigger("chosen:updated");
                            $("#Quan_BHYT").trigger("change");
                        }
                    } 
                });
                //$("#Quan_CMND").trigger('change');
                $.ajax({
                    type: "POST",
                    url: 'LayDanhSachPhuongXa.php',
                    data: {id: json.maqh,pos:'CMND',mapx:json.mapx},
                    success: function(result){
                        $("#PhuongXa_CMND").html(result).trigger("chosen:updated");//$("#PhuongXa_CMND").trigger('change');
                        if($('#chkDiaChiBHYT').is(':checked'))
                        {
                            //$("#PhuongXa_BHYT").html(result).trigger("chosen:updated");
                            $("#PhuongXa_BHYT").val(json.mapx).trigger("chosen:updated");
                            $("#PhuongXa_BHYT").trigger("change");
                        }
                    } 
                });
                //$("#PhuongXa_CMND").trigger("chosen:updated");
                //$("#PhuongXa_CMND").val(json.mapx).trigger('change');
                $("#ThonPho_CMND").val(json.thonpho);
                $("#SoNha_CMND").val(json.sonha);
                $("#NoiLamViec").val(json.noilamviec);
                $("#MaNgheNghiep").val(json.manghenghiep);
                $("#NgheNghiep").val(json.nghenghiep);
                $("#DiaChiNguoiThan").val(json.nguoithan_diachi);
                $("#SDTNguoiThan").val(json.nguoithan_sdt);
                $("#DienThoai").val(json.dienthoai);
                $("#Email").val(json.email);
                $("#NguoiThan").val(json.nguoithan);
				if(json.nguoithan_loaiquanhe.trim()!='')
					$("#loaiquanhe_thannhan").val(json.nguoithan_loaiquanhe).trigger("chosen:updated");
                if(json.hosocu == 'BH')
                {
                    $("#the1_bhyt_kytu_12").val(json.kytu12);
                    $("#the1_bhyt_kytu_3").val(json.kytu3);
                    $("#the1_bhyt_kytu_45").val(json.kytu45);
                    $("#the1_bhyt_kytu_67").val(json.kytu67);
                    $("#the1_bhyt_kytu_890").val(json.kytu890);
                    $("#the1_bhyt_5_kytu_cuoi").val(json.kytu1112131415);
                    $("#the1_bhyt_2_kytu_bv").val(json.the2_kytu_bv);
                    $("#the1_bhyt_3_kytu_bv").val(json.the3_kytu_bv);$("#the1_bhyt_3_kytu_bv").trigger("keyup");
                    $("#the1_bhyt_kytu_k").val(json.manoidoituongsinhsong);
                    $("#the1_NgayThamGia").val(json.ngaythamgia);
                    $("#the1_HanSuDung").val(json.hansudung);
                    //$("#treem_giaychungsinh").val(json.hansudung);
                    $("#the1_NgayBHYT05Nam").val(json.ngay05nam);
                    $(".CoQuan_BHYT").val(json.coquan_bhyt).trigger('keyup');
                    $("#ThonPho_BHYT").val(json.thonpho_bhyt).trigger('keyup');

					var duy_sothe = json.kytu12.trim()+json.kytu3.trim()+json.kytu45.trim()+json.kytu67.trim()+json.kytu890.trim()+json.kytu1112131415.trim();
					var duy_hoten = $('#hoten').val().trim();
					var duy_ngaysinh = json.namsinh.trim();
					if(json.thangsinh.trim() != ''){ 

						if(json.thangsinh.trim().length ==2 ) duy_ngaysinh = json.thangsinh.trim()+"/"+duy_ngaysinh ;
						else duy_ngaysinh = "0"+json.thangsinh.trim()+"/"+duy_ngaysinh ;
						
						if(json.ngaysinh.trim() != '') {
							if(json.ngaysinh.trim().length ==2 ) duy_ngaysinh = json.ngaysinh.trim()+"/"+duy_ngaysinh ;
							else duy_ngaysinh = "0"+json.ngaysinh.trim()+"/"+duy_ngaysinh ;
						}
					}
					var duy_gioitinh = json.gioitinh.trim();
					var duy_noidkbd = json.the2_kytu_bv.trim()+json.the3_kytu_bv.trim();
					hienthithonhtinthetuconggiamdinh(duy_sothe,duy_hoten,duy_ngaysinh,duy_gioitinh,duy_noidkbd,json.ngaythamgia,json.hansudung,$('#NLV_CoQuan_BHYT').val(),ketnoithongtuyen);
					
                }
                else if(json.hosocu == 'TE')
                {
                    //$("#treem_kytu_12").val(json.kytu12);
                    //$("#treem_kytu_3").val(json.kytu3);
                    $("#treem_kytu_45").val(json.kytu45);
                    $("#treem_kytu_67").val(json.kytu67);
                    //$("#treem_kytu_890").val(json.kytu890);
                    $("#treem_5_kytu_cuoi").val(json.kytu1112131415);
                    $("#bhyt_2_kytu_bv").val(json.the2_kytu_bv);
                    $("#bhyt_3_kytu_bv").val(json.the3_kytu_bv);//$("#the1_bhyt_3_kytu_bv").trigger("keyup");
                    $("#treem_giaychungsinh").val(json.giaychungsinh);
                    $("#treem_NgayThamGia").val(json.ngaythamgia);
                    $("#treem_HanSuDung").val(json.hansudung);
                    $(".CoQuan_BHYT").val(json.coquan_bhyt).trigger('keyup');
					
					$( "#tabs" ).tabs({
						active: 2
					});
                }
                else if(json.hosocu == 'BV')
                {
                    $("#BVSK_SoThe").val(json.sothe);
                    $("#BVSK_NgayThamGia").val(json.ngaythamgia);
                    $("#BVSK_HanSuDung").val(json.hansudung);
                }
                else
                {
                    //xóa null thẻ BHYT
                    $("#the1_bhyt_kytu_12").val('');
                    $("#the1_bhyt_kytu_3").val('');
                    $("#the1_bhyt_kytu_45").val('');
                    $("#the1_bhyt_kytu_67").val('');
                    $("#the1_bhyt_kytu_890").val('');
                    $("#the1_bhyt_5_kytu_cuoi").val('');
                    $("#the1_bhyt_2_kytu_bv").val('');
                    $("#the1_bhyt_3_kytu_bv").val('');
                    $("#the1_bhyt_kytu_k").val('');
                    $("#the1_NgayThamGia").val('');
                    $("#the1_HanSuDung").val('');
                    $("#the1_NgayBHYT05Nam").val('');
                    $(".CoQuan_BHYT").val('').trigger('keyup');
                    //xóa null thẻ Trẻ Em
                    //$("#treem_kytu_12").val('');
                    //$("#treem_kytu_3").val('');
                    $("#treem_kytu_45").val('');
                    $("#treem_kytu_67").val('');
                    //$("#treem_kytu_890").val('');
                    $("#treem_5_kytu_cuoi").val('');
                    $("#bhyt_2_kytu_bv").val('');
                    $("#bhyt_3_kytu_bv").val('');//$("#the1_bhyt_3_kytu_bv").trigger("keyup");
                    $("#treem_giaychungsinh").val('');
                    $("#treem_NgayThamGia").val('');
                    $("#treem_HanSuDung").val('');
                    $(".CoQuan_BHYT").val('').trigger('keyup');
                    //xóa null thẻ BVSK
                    $("#BVSK_SoThe").val('');
                    $("#BVSK_NgayThamGia").val('');
                    $("#BVSK_HanSuDung").val('');
                }
				
				if(str.trim()!='') getInformation_BHYT(str);	
				//KiemTraHSD_BHYT();
            }
        });
    }
    //Làm mới tiếp nhận
    function resetTiepNhan(){
        loaitiepnhan = 'moi';
        $.ajax({
            type: "POST",
            url: "benhnhan_layid_ajax.php",
            success: function(result){
               $("#MaBN").val(result.trim());$("#MaBN").css('color','#00008B');
            }
        });
        $("#lblTiepNhan").html('TIẾP NHẬN MỚI');
        $("#IDMaBN").val('');
        $("#QR_SCAN").val('');$("#QR_SCAN").focus();
        $("#CMND").val('');
        $("#hoten").val('');
        $("#GioiTinh").val('');
        $("#DanToc").val('');
        $("#Ngay").val('');
        $("#Thang").val('');
        $("#Nam").val('');
        //$("#QuocTich").text(json.quoctich);$("#QuocTich").trigger("chosen:updated");
        $('#chkDiaChiBHYT').prop('checked', true);
        $(".chk_CoQuan_BHYT").prop('checked', false);
        $(".lbCoQuan_BHYT").css('text-decoration','line-through');
        $("#ThonPho_CMND").val('');
        $("#SoNha_CMND").val('');
        $("#NoiLamViec").val('');
        $("#NgheNghiep").val('');
        $("#DienThoai").val('');
        $("#Email").val('');
        $("#NguoiThan").val('');
        //xóa null thẻ BHYT
        $("b.the_hoten").html('');
        $("span.the_hoten").html('');
        $("span.the_ngaysinh").html('');
        $("label.BHYT_DiaChi").html('');
        $("#the1_bhyt_kytu_12").val('');
        $("#the1_bhyt_kytu_3").val('');
        $("#the1_bhyt_kytu_45").val('');
        $("#the1_bhyt_kytu_67").val('');
        $("#the1_bhyt_kytu_890").val('');
        $("#the1_bhyt_5_kytu_cuoi").val('');
        $("#the1_bhyt_2_kytu_bv").val('');
        $("#the1_bhyt_3_kytu_bv").val('');
        $("#the1_bhyt_kytu_k").val('');
        $("#the1_NgayThamGia").val('');
        $("#the1_HanSuDung").val('');
        $("#the1_NgayBHYT05Nam").val('');
        $(".CoQuan_BHYT").val('').trigger('keyup');
        //xóa null thẻ Trẻ Em
        //$("#treem_kytu_12").val('');
        //$("#treem_kytu_3").val('');
        $("#treem_kytu_45").val('');
        $("#treem_kytu_67").val('');
        //$("#treem_kytu_890").val('');
        $("#treem_5_kytu_cuoi").val('');
        $("#bhyt_2_kytu_bv").val('');
        $("#bhyt_3_kytu_bv").val('');
        $("#treem_giaychungsinh").val('');
        $("#treem_NgayThamGia").val('');
        $("#treem_HanSuDung").val('');
        //xóa null thẻ BVSK
        $("#BVSK_SoThe").val('');
        $("#BVSK_NgayThamGia").val('');
        $("#BVSK_HanSuDung").val('');
    }

    function chonTNTT(id_selector){
        if($("#"+id_selector).val()!='0' && $("#"+id_selector).val()!='')
        {
            $("#DiaDiem"+id_selector).fadeIn(1);
        }
        else
            $("#DiaDiem"+id_selector).fadeOut(1);
    }
    
    function kiemtraSoTheBHYT() {
		//jAlert(isValidDate($('#the1_NgayThamGia').val()));
        var mathe_bhyt = $('#the1_bhyt_kytu_12').val()+$('#the1_bhyt_kytu_3').val()+$('#the1_bhyt_kytu_45').val()+$('#the1_bhyt_kytu_67').val()+$('#the1_bhyt_kytu_890').val()+$('#the1_bhyt_5_kytu_cuoi').val();
        if(mathe_bhyt.length == 15) {
            var text_temp = kiemtraHoSoBenhNhan().responseText;//jAlert(text_temp);
            if(text_temp!='' && text_temp!='1')
                jAlert(text_temp);
        }else{
            jAlert('Kiểm tra lại số thẻ BHYT (15 ký tự)');
        }
    }
    function kiemtraSoThe_CauHinh(){
        return $.ajax({
            type: "POST",
            url: 'bhyt_kiemtra_cauhinhthe.php',
            dataType: "html",
            data: {kytu: $('#the1_bhyt_kytu_12').val()+$('#the1_bhyt_kytu_3').val()},
            async: !1,
            error: function() {
                jAlert("Error occured");
            }
        });
    }
    function kiemtraHoSoBenhNhan(){
		var mathe_bhyt = $('#the1_bhyt_kytu_12').val()+$('#the1_bhyt_kytu_3').val()+$('#the1_bhyt_kytu_45').val()+$('#the1_bhyt_kytu_67').val()+$('#the1_bhyt_kytu_890').val()+$('#the1_bhyt_5_kytu_cuoi').val();
        return $.ajax({
            type: "POST",
            url: "benhnhan_kiemtra_ketthuc_hoso.php",
            dataType: "html",
            data: {mabn:$('#MaBN').val(),mathe_bhyt:mathe_bhyt,ten:$('#hoten').val(),ns:$('#Nam').val()},
            async: !1,
            error: function() {
		        jAlert("Error occured");
            }
        });
    }
    function BHYT_XuLy(inthe)
    {
		var mathe_bhyt = $('#the1_bhyt_kytu_12').val()+$('#the1_bhyt_kytu_3').val()+$('#the1_bhyt_kytu_45').val()+$('#the1_bhyt_kytu_67').val()+$('#the1_bhyt_kytu_890').val()+$('#the1_bhyt_5_kytu_cuoi').val();
        if($("#hoten").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>họ tên</strong> của bệnh nhân');
            TroChuot("#hoten");
        }
        else if($("#GioiTinh").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>giới tính</strong> của bệnh nhân');
            $("#GioiTinh").focus();
            TroChuot("#GioiTinh");
        }
        else if($("#DanToc").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>dân tộc</strong> của bệnh nhân');
            TroChuot("#DanToc");
        }
        else if($("#Nam").val().trim() == '' || $('.tinhtuoi').text().trim() == 'lỗi ngày sinh' || $('.tinhtuoi').text().trim() == 'ngày tháng sai')
        {
            jAlert('Kiểm tra lại <strong>ngày sinh</strong> của bệnh nhân');
            if($("#Nam").val().trim() == '')TroChuot("#Nam");
            if($('.tinhtuoi').text().trim() == 'ngày tháng sai')TroChuot("#Thang");
        }
        else if($(".the1_bhyt_kytu_12").val().trim() == '' || $(".the1_bhyt_kytu_3").val().trim() == '' || $(".the1_bhyt_kytu_45").val().trim() == '' || $(".the1_bhyt_kytu_67").val().trim() == '' || $(".the1_bhyt_kytu_890").val().trim() == '' || $(".the1_bhyt_5_kytu_cuoi").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ <strong>Mã thẻ BHYT</strong> (15 ký tự)');
            if($(".the1_bhyt_kytu_12").val().trim() == '') TroChuot(".the1_bhyt_kytu_12");
            if($(".the1_bhyt_kytu_3").val().trim() == '') TroChuot(".the1_bhyt_kytu_3");
            if($(".the1_bhyt_kytu_45").val().trim() == '') TroChuot(".the1_bhyt_kytu_45");
            if($(".the1_bhyt_kytu_67").val().trim() == '') TroChuot(".the1_bhyt_kytu_67");
            if($(".the1_bhyt_kytu_890").val().trim() == '') TroChuot(".the1_bhyt_kytu_890");
            if($(".the1_bhyt_5_kytu_cuoi").val().trim() == '') TroChuot(".the1_bhyt_5_kytu_cuoi");
        }
        else if($(".the1_bhyt_2_kytu_bv").val().trim() == '' || $(".the1_bhyt_3_kytu_bv").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ <strong>Mã đăng ký KCB ban đầu</strong> (5 ký tự)');
            if($(".the1_bhyt_2_kytu_bv").val().trim() == '') TroChuot(".the1_bhyt_2_kytu_bv");
            if($(".the1_bhyt_3_kytu_bv").val().trim() == '') TroChuot(".the1_bhyt_3_kytu_bv");
        }
        /*else if(!$('#chkDiaChiBHYT').is(':checked') && $("#PhuongXa_BHYT").val() == '' || $("#PhuongXa_BHYT").val() == '00000' && $(".CoQuan_BHYT").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ địa chỉ đăng ký thẻ BHYT');
            if($('#chk_CoQuan_BHYT').is(':checked')){  TroChuot(".CoQuan_BHYT");}
        }*/
        else if($("#the1_NgayThamGia").val() == '' || $("#the1_HanSuDung").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ hạn sử dụng thẻ BHYT');
            if($("#the1_NgayThamGia").val().trim() == '') TroChuot("#the1_NgayThamGia");
            if($("#the1_HanSuDung").val().trim() == '') TroChuot("#the1_HanSuDung");
        }
		else if($(".the1_bhyt_2_kytu_bv").val().trim() == 'TE' && $("#NguoiThan").val().trim() != '')
		{
			jAlert('Vui lòng nhập đầy đủ tên <b>cha (mẹ)</b> của trẻ em!'); TroChuot("#NguoiThan");
		}
        else if($("#NLV_CoQuan_BHYT").val().trim() == '')
		{
			jAlert('Vui lòng nhập đầy đủ địa chỉ/nơi làm việc ghi trên thẻ BHYT!'); TroChuot("#NLV_CoQuan_BHYT");
		}
		else if(mathe_bhyt.length > 15)
		{
			jAlert('Vui lòng kiểm tra lại số thẻ BHYT (vượt quá 15 ký tự)!');
		}
		else if(!isValidDate($("#the1_NgayThamGia").val()))
		{
			jAlert('Thời hạn sử dụng thẻ sai định dạng (ngày bắt đầu)!');
		}
		else if(!isValidDate($("#the1_HanSuDung").val()))
		{
			jAlert('Thời hạn sử dụng thẻ sai định dạng (hạn sử dụng)!');
		}
        else
        {
			var kiemtramabv = kiemtra_mabv().responseText;//jAlert(kiemtramabv);
			if(kiemtramabv!='') {jAlert(kiemtramabv); return false;}
            if(loaitiepnhan == 'moi')
            {
                var url = 'tiep-nhan-benh-nhan-bhyt-1';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-bhyt-2';
            }
            else
            {
                var url = 'tiep-nhan-benh-nhan-bhyt-3';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-bhyt-4';
            }
            if($('input.the1_NgayThamGia').val().trim() != '')
            {
                if($('input.the1_HanSuDung').val().trim() != '')
                {
                    var dateStart = parseDate($('input.the1_NgayThamGia').val());//Ngày tham gia
                    var dateEnd = parseDate($("input.the1_HanSuDung").val());//Hạn sử dụng
                    var dateNow = new Date();//Ngày hiện tại
                    var HSD_NTG = dateEnd.getTime() - dateStart.getTime(); // lấy độ lệch của HSD và NTG, đơn vị tính là millisecond
                    var HT_HSD = dateNow.getTime() - dateEnd.getTime(); // lấy độ lệch của NOW và HSD, đơn vị tính là millisecond
                    var HT_NTG = dateNow.getTime() - dateStart.getTime(); // lấy độ lệch của NOW và NTG, đơn vị tính là millisecond
                    var time_HSD_NTG = Math.round(HSD_NTG / 1000 / 60 / 60 / 24);// > 0
                    var time_HT_HSD = Math.round(HT_HSD / 1000 / 60 / 60 / 24);  // > 0   
                    var time_HT_NTG = Math.round(HT_NTG / 1000 / 60 / 60 / 24);  // > 0

                    if(time_HSD_NTG > 0)
                    {
                        if(time_HT_NTG >= 0) // ngày tham gia < ngày hiện tại --> thẻ chưa sử dụng được
                        {
                            if(time_HT_HSD > 1)
                            {
                                jAlert('Thẻ BHYT đã hết <strong>hạn sử dụng</strong> <br>');
                            }
                            else
                            {
							if($('#PhuongXa_CMND').val() == "") {jAlert("Chưa chọn phường/xã ! "); return false;}	
								if(ketnoithongtuyen=='0'){
                                 
								                document.forms["TiepNhanBenhNhan"].action = url;
                                                document.forms["TiepNhanBenhNhan"].submit();  
								}else{
										var duy_sothe = $('#the1_bhyt_kytu_12').val().trim()+$('#the1_bhyt_kytu_3').val().trim()+$('#the1_bhyt_kytu_45').val().trim()+$('#the1_bhyt_kytu_67').val().trim()+$('#the1_bhyt_kytu_890').val().trim()+$('#the1_bhyt_5_kytu_cuoi').val().trim();
										var duy_hoten = $('#hoten').val().trim();
										var duy_ngaysinh = $('#Nam').val().trim();
										if($('#Thang').val().trim() != ''){ 

											if($('#Thang').val().trim().length ==2 ) duy_ngaysinh = $('#Thang').val().trim()+"/"+duy_ngaysinh ;
											else duy_ngaysinh = "0"+$('#Thang').val().trim()+"/"+duy_ngaysinh ;
											
											if($('#Ngay').val().trim() != '') {
												if($('#Ngay').val().trim().length ==2 ) duy_ngaysinh = $('#Ngay').val().trim()+"/"+duy_ngaysinh ;
												else duy_ngaysinh = "0"+$('#Ngay').val().trim()+"/"+duy_ngaysinh ;
											}
										}
										var duy_gioitinh = $('#GioiTinh').val().trim();
										var duy_noidkbd = $('#the1_bhyt_2_kytu_bv').val().trim()+$('#the1_bhyt_3_kytu_bv').val().trim();
										luutiepnhan(duy_sothe,duy_hoten,duy_ngaysinh,duy_gioitinh,duy_noidkbd,"","",$('#NLV_CoQuan_BHYT').val(),url);
												
								}
                            }
                        }
                        else
                        {
                            jAlert('Thẻ BHYT chưa có hiệu lực');
                        }
                    }
                    else
                    {
                        jAlert('Hạn sử dụng phải <strong>lớn hơn ngày</strong> tham gia');
                    }
                }
                else
                {
                    jAlert('Kiểm tra lại ngày hết hạn thẻ BHYT');    
                }
            }
            else
            {
                jAlert('Kiểm tra lại thời gian sử dụng thẻ BHYT');    
            }
        }    
    }
    function BHYT(inthe)
    {       
        var kiemtrahs = kiemtraHoSoBenhNhan().responseText;//jAlert(kiemtrahs);
	
        if(kiemtrahs=='')
        {
            loaitiepnhan = 'cu';
            BHYT_XuLy(inthe);
        }
        if(kiemtrahs!='' && kiemtrahs.length > 2)
        {
            
            if(kiemtrahs.indexOf('Vui lòng liên hệ quản trị kiểm tra và xử lý') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
            else if(kiemtrahs.indexOf('đang nằm viện điều trị') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
			else if(kiemtrahs.indexOf('có bệnh án ngoại trú tại') != (-1))
            {
                jAlert(kiemtrahs);
            }
			else if(kiemtrahs.indexOf('Chưa in tờ phơi thanh toán để kết thúc') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
            else if(kiemtrahs.indexOf('vừa xuất viện trong ngày') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
            else if(kiemtrahs.indexOf('Đơn thuốc BHYT còn thuốc') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>",'Thông báo',function(r){
                    if(r)
                    {	
						LogCanhBaoTiepNhan(kiemtrahs,'Yes');
                        loaitiepnhan = 'cu';
                        BHYT_XuLy(inthe);     
                    }
                    else
                    {
						LogCanhBaoTiepNhan(kiemtrahs,'No');
                        loaitiepnhan = 'moi';  
                    }
                });
            }
            else if(kiemtrahs.indexOf('ngày hôm nay đã sử dụng số thẻ') != (-1))
            {
                if($("#CapCuu_BHYT").is(':checked')) {
                    jConfirm(kiemtrahs + "<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>", 'Thông báo', function (r) {
                        if (r) {
							LogCanhBaoTiepNhan(kiemtrahs,'Yes');
                            loaitiepnhan = 'cu';
                            BHYT_XuLy(inthe);
                        }
                        else {
							LogCanhBaoTiepNhan(kiemtrahs,'No');
                            loaitiepnhan = 'moi';
                        }
                    });
                }
                else
                {
                    jAlert(kiemtrahs + "<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>KHÔNG THỂ ĐĂNG KÝ KCB<label>", 'Thông báo');
                }
            }
            else if(kiemtrahs.indexOf('đã được tiếp nhận trong ngày') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>",'Thông báo',function(r){
                    if(r)
                    {	
						LogCanhBaoTiepNhan(kiemtrahs,'Yes');
                        if($('#lblTiepNhan').text()=='TIẾP NHẬN MỚI')
                            loaitiepnhan = 'moi';
                        else
                            loaitiepnhan = 'cu';
                        //alert($('#lblTiepNhan').text());
                        BHYT_XuLy(inthe);     
                    }
                });
            }
            else if(kiemtrahs.indexOf('đã từng được các bệnh nhân sử dụng như sau') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>",'Thông báo',function(r){
                    if(r)
                    {
						LogCanhBaoTiepNhan(kiemtrahs,'Yes');
                        if($('#lblTiepNhan').text()=='TIẾP NHẬN MỚI')
                            loaitiepnhan = 'moi';
                        else
                            loaitiepnhan = 'cu';
                        //alert($('#lblTiepNhan').text());
                        BHYT_XuLy(inthe);
                    }
                });
            }
			else if(kiemtrahs.indexOf('đang điều trị bệnh án ngoại trú tại') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận, cho phép bệnh nhân khám ngoại trú<label>",'Thông báo',function(r){
                    if(r)
                    {
						LogCanhBaoTiepNhan(kiemtrahs,'Yes');
                        if($('#lblTiepNhan').text()=='TIẾP NHẬN MỚI')
                            loaitiepnhan = 'moi';
                        else
                            loaitiepnhan = 'cu';
                        //alert($('#lblTiepNhan').text());
                        BHYT_XuLy(inthe);
                    }
                });
            }
        }
        if(kiemtrahs=='1')
        {
            loaitiepnhan = 'moi';
            BHYT_XuLy(inthe);
        }

    }
    //
    function MienPhi_XuLy(inthe)
    {
        if($("#hoten").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>họ tên</strong> của bệnh nhân');
            TroChuot("#hoten");
        }
        else if($("#GioiTinh").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>giới tính</strong> của bệnh nhân');
            $("#GioiTinh").focus();
            TroChuot("#GioiTinh");
        }
        else if($("#DanToc").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>dân tộc</strong> của bệnh nhân');
            TroChuot("#DanToc");
        }
        else if($("#Nam").val().trim() == '' || $('.tinhtuoi').text().trim() == 'lỗi ngày sinh' || $('.tinhtuoi').text().trim() == 'ngày tháng sai')
        {
            jAlert('Kiểm tra lại <strong>ngày sinh</strong> của bệnh nhân');
            if($("#Nam").val().trim() == '')TroChuot("#Nam");
            if($('.tinhtuoi').text().trim() == 'ngày tháng sai')TroChuot("#Thang");
        }
        else
        {
            if(loaitiepnhan == 'moi')
            {
                var url = 'tiep-nhan-benh-nhan-mien-phi-1';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-mien-phi-2';
            }
            else
            {
                var url = 'tiep-nhan-benh-nhan-mien-phi-3';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-mien-phi-4';
            }
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }    
    }
    function MienPhi(inthe)
    {       
        var kiemtrahs = kiemtraHoSoBenhNhan().responseText;//jAlert(kiemtrahs);
        if(kiemtrahs=='')
        {
            loaitiepnhan = 'cu';
            MienPhi_XuLy(inthe);
        }
        if(kiemtrahs!='' && kiemtrahs.length > 2)
        {
            if(kiemtrahs.indexOf('Vui lòng liên hệ quản trị kiểm tra và xử lý') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
            else if(kiemtrahs.indexOf('Đơn thuốc BHYT còn thuốc') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>",'Thông báo',function(r){
                    if(r)
                    {
                        loaitiepnhan = 'cu';
                        MienPhi_XuLy(inthe);     
                    }
                    else
                    {
                        loaitiepnhan = 'moi';  
                    }
                });
            }
        }
        if(kiemtrahs=='1')
        {
            loaitiepnhan = 'moi';
            MienPhi_XuLy(inthe);
        }
    }
    //
    function DichVu_XuLy(inthe)
    {
        if($("#hoten").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>họ tên</strong> của bệnh nhân');
            TroChuot("#hoten");
        }
        else if($("#GioiTinh").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>giới tính</strong> của bệnh nhân');
            $("#GioiTinh").focus();
            TroChuot("#GioiTinh");
        }
        else if($("#DanToc").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>dân tộc</strong> của bệnh nhân');
            TroChuot("#DanToc");  
        }
        else if($("#PhuongXa_CMND").val().trim() == '')
        {
            jAlert('<strong>Địa chỉ</strong> của bệnh nhân ít nhất 3 cấp (Tỉnh - Quận Huyện - Phường Xã)');
            TroChuot("#PhuongXa_CMND");  
        }
        else if($("#Nam").val().trim() == '' || $('.tinhtuoi').text().trim() == 'lỗi ngày sinh' || $('.tinhtuoi').text().trim() == 'ngày tháng sai')
        {
            jAlert('Kiểm tra lại <strong>ngày sinh</strong> của bệnh nhân');
            if($("#Nam").val().trim() == '')TroChuot("#Nam");
            if($('.tinhtuoi').text().trim() == 'ngày tháng sai')TroChuot("#Thang");
        }
        else if($("#DangKyDichVu").val()=='lamdichvu' && s_dichvu == null)
        {
            jAlert('Chưa đăng ký dịch vụ cho bệnh nhân');    
        } 
        else
        {
            if(loaitiepnhan == 'moi')
            {
                var url = 'tiep-nhan-benh-nhan-dv-1';
                if(inthe=='yes' && $("#DangKyDichVu").val() != 'lamdichvu') url = 'tiep-nhan-benh-nhan-dv-2';
                else if(inthe=='yes' && $("#DangKyDichVu").val() == 'lamdichvu') url = 'tiep-nhan-benh-nhan-dv-8-' + s_dichvu;
                else if(inthe=='no' && $("#DangKyDichVu").val() == 'lamdichvu') url = 'tiep-nhan-benh-nhan-dv-7-' + s_dichvu;
            }
            else
            {
                var url = 'tiep-nhan-benh-nhan-dv-3-' + s_dichvu;
                if(inthe=='yes' && $("#DangKyDichVu").val().trim() != 'lamdichvu') url = 'tiep-nhan-benh-nhan-dv-4-' + s_dichvu;
                else if(inthe=='no' && $("#DangKyDichVu").val() == 'lamdichvu') url = 'tiep-nhan-benh-nhan-dv-5-' + s_dichvu;
            }
            
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }
    }
    function DichVu(inthe)
    {
        var kiemtrahs = kiemtraHoSoBenhNhan().responseText;//jAlert(kiemtrahs);
        if(kiemtrahs=='')
        {
            loaitiepnhan = 'cu';
            DichVu_XuLy(inthe);
        }
        if(kiemtrahs!='' && kiemtrahs.length > 2)
        {
            if(kiemtrahs.indexOf('Vui lòng liên hệ quản trị kiểm tra và xử lý') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
			else
            {
				loaitiepnhan = 'cu';
				DichVu_XuLy(inthe);     
            }
            /*else if(kiemtrahs.indexOf('Đơn thuốc BHYT còn thuốc') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>",'Thông báo',function(r){
                    if(r)
                    {
                        loaitiepnhan = 'cu';
                        DichVu_XuLy(inthe);     
                    }
                    else
                    {
                        loaitiepnhan = 'moi';    
                    }
                });
            }*/
        }
        if(kiemtrahs=='1')
        {
            loaitiepnhan = 'moi';
            DichVu_XuLy(inthe);
        }
    }
    //
    function Treem_XuLy(inthe)
    {
        if($("#hoten").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>họ tên</strong> của trẻ em');
            $("#hoten").focus();
            TroChuot("#hoten");
        }
        else if($("#GioiTinh").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>giới tính</strong> của trẻ em');
            $("#GioiTinh").focus();
            TroChuot("#GioiTinh");
        }
        else if($("#DanToc").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>dân tộc</strong> của trẻ em');
            TroChuot("#DanToc");
        }
        else if($("#PhuongXa_CMND").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>địa chỉ</strong> của trẻ em');
        }
        else if($("#Nam").val().trim() == '' || $('.tinhtuoi').text().trim() == 'lỗi ngày sinh' || $('.tinhtuoi').text().trim() == 'ngày tháng sai')
        {
            jAlert('Kiểm tra lại <strong>ngày sinh</strong> của trẻ em');
        }
        else if($(".treem_kytu_45").val().trim() == '' || $(".treem_kytu_67").val().trim() == '' || $(".treem_kytu_890").val().trim() == '' || $(".treem_5_kytu_cuoi").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ <strong>Mã thẻ TRẺ EM</strong>');
        }
        else if($(".bhyt_2_kytu_bv").val().trim().length != 2 || $(".bhyt_3_kytu_bv").val().trim().length != 3)
        {
            jAlert('Chưa nhập đầy đủ <strong>Mã đăng ký KCB ban đầu</strong> (5 ký tự)');
        }
        else if($("#NguoiThan").val().trim() == '')
        {
            jAlert('Chưa nhập tên <strong>người thân</strong> của trẻ em');
            $("#NguoiThan").focus();
        }
        else if($(".KCBBD_treem").val() == '')
        {
            jAlert('Chưa nhập địa chỉ đăng ký thẻ BHYT tam');
        }
        else if($("#treem_NgayThamGia").val() == '' || $("#treem_HanSuDung").val() == '')
        {
            jAlert('Chưa nhập đầy đủ thời hạn sử dụng thẻ');
        }
        else
        {
            if(loaitiepnhan == 'moi')
            {
                //alert('moi');
                var url = 'tiep-nhan-benh-nhan-tre-em-1';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-tre-em-2';
            }
            else
            {
                var url = 'tiep-nhan-benh-nhan-tre-em-3';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-tre-em-4';
                //alert('cu');
            }
            
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }
    }
    function Treem(inthe)
    {
        var kiemtrahs = kiemtraHoSoBenhNhan().responseText;
        if(kiemtrahs=='')
        {
            loaitiepnhan = 'cu';
            Treem_XuLy(inthe);
        }
        if(kiemtrahs!='' && kiemtrahs.length > 2)
        {
            if(kiemtrahs.indexOf('Vui lòng liên hệ quản trị kiểm tra và xử lý') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
            else if(kiemtrahs.indexOf('Đơn thuốc BHYT còn thuốc') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>",'Thông báo',function(r){
                    if(r)
                    {
                        loaitiepnhan = 'cu';
                        Treem_XuLy(inthe);     
                    }
                    else
                    {
                        loaitiepnhan = 'moi';    
                    }
                });
            }
        } 
        if(kiemtrahs=='1')
        {
            loaitiepnhan = 'moi';
            Treem_XuLy(inthe);
        }  
    }
    //
    function BVSK_XuLy(inthe)
    {
        if($("#hoten").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>họ tên</strong> của bệnh nhân');
            $("#hoten").focus();
        }
        else if($("#GioiTinh").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>giới tính</strong> của bệnh nhân');
            $("#GioiTinh").focus();
        }
        else if($("#DanToc").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>dân tộc</strong> của bệnh nhân');
        }
        else if($("#PhuongXa_CMND").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>địa chỉ</strong> của bệnh nhân');
        }
        else if($("#Nam").val().trim() == '' || $('.tinhtuoi').text().trim() == 'lỗi ngày sinh' || $('.tinhtuoi').text().trim() == 'ngày tháng sai')
        {
            jAlert('Kiểm tra lại <strong>ngày sinh</strong> của bệnh nhân');
        }
        else if($("#BVSK_SoThe").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ <strong>Mã thẻ BVSK</strong>');
        }
        else if($(".KCBBD_BVSK").val() == '')
        {
            jAlert('Chưa nhập nơi đăng ký thẻ BVSK');
        }
        else if($("#BVSK_NgayThamGia").val() == '' || $("#BVSK_HanSuDung").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ hạn sử dụng thẻ BVSK');
        }
        else
        {
            if(loaitiepnhan == 'moi')
            {
                var url = 'tiep-nhan-benh-nhan-bvsk-1';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-bvsk-2';
            }
            else
            {
                var url = 'tiep-nhan-benh-nhan-bvsk-3';
                if(inthe=='yes') url = 'tiep-nhan-benh-nhan-bvsk-4';
            }
            
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }
    }
    function BVSK(inthe)
    {
        var kiemtrahs = kiemtraHoSoBenhNhan().responseText;
        if(kiemtrahs=='')
        {
            loaitiepnhan = 'cu';
            BVSK_XuLy(inthe);
        }
        if(kiemtrahs!='' && kiemtrahs.length > 2)
        {
            if(kiemtrahs.indexOf('Vui lòng liên hệ quản trị kiểm tra và xử lý') != (-1))
            {
                jAlert(kiemtrahs);
                return false;
            }
            else if(kiemtrahs.indexOf('Đơn thuốc BHYT còn thuốc') != (-1))
            {
                jConfirm(kiemtrahs+"<br><label style='width:100%;display: inline-block;color: #F00;text-align:center;vertical-align:middle;'>Bấm đồng ý để tiếp tục lưu tiếp nhận<label>",'Thông báo',function(r){
                    if(r)
                    {
                        loaitiepnhan = 'cu';
                        BVSK_XuLy(inthe);     
                    }
                    else
                    {
                        loaitiepnhan = 'moi';    
                    }
                });
            }
        } 
        if(kiemtrahs=='1')
        {
            loaitiepnhan = 'moi';
            BVSK_XuLy(inthe);
        } 
    }
    //
    function isValidDate(str) {
		var parts = str.split('/');
		if (parts.length < 3)
			return false;
		else {
			var day = parseInt(parts[0]);
			var month = parseInt(parts[1]);
			var year = parseInt(parts[2]);
			if (isNaN(day) || isNaN(month) || isNaN(year)) {
				return false;
			}
			if (day < 1 || year < 1)
				return false;
			if(month>12||month<1)
				return false;
			if ((month == 1 || month == 3 || month == 5 || month == 7 || month == 8 || month == 10 || month == 12) && day > 31)
				return false;
			if ((month == 4 || month == 6 || month == 9 || month == 11 ) && day > 30)
				return false;
			if (month == 2) {
				if (((year % 4) == 0 && (year % 100) != 0) || ((year % 400) == 0 && (year % 100) == 0)) {
					if (day > 29)
						return false;
				} else {
					if (day > 28)
						return false;
				}      
			}
			return true;
		}
	}
    function TinhTuoi()
    {
        var ngay =  $("#Ngay").val() == "" ? 1 : $("#Ngay").val();
        var thang = $("#Thang").val() =="" ? 1 : $("#Thang").val();
        var nam = $("#Nam").val();
        
        if(nam.length == 4)
        {
            var tuoi =  nam + "-" + thang + "-" + ngay;
            if(tuoi != ""){
                // Gán text cho class thongbao trước khi AJAX response
                $(".tinhtuoi").html('tính tuổi...');  
            }
             
            $.ajax({
                type: "POST",              // Phương thức gởi đi
                url: "benhnhan_tinhtuoi_ajax.php",  // File xử lý dữ liệu được gởi
                data: {action: 'check', NgaySinh: tuoi},// Dữ liệu gởi đến cho url
                success: function(result){// Hàm chạy khi dữ liệu gởi thành công
                    $(".tinhtuoi").html(result);    
                }
            });
        }    
    }
    //Sổ tay gõ tắt
    function GoTat(selector,e)
    {
        var data = $(selector).val().trim();
        var terms = data.split(' ');
        if(e.keyCode == 32){ 
                $.ajax({
                    type: 'GET',
                    url: "sotaygotat_auto.php",
                    cache: false,
                    data: {term: terms[terms.length-1]},
                    success : function(html){
                        if(html!=false)
                        {
                            terms.pop();
                            terms.push(html);
                            terms.push( "" );
                            $(selector).val(terms.join(' '));
                            //$(selector).val($(this).trim());
							$(selector).trigger('keyup');
                        }
                }
            });
        }    
    }
    //
    function loadNgaySinh()
    {
        var ngay =  $("#Ngay").val() == "" ? 1 : $("#Ngay").val();
        var thang = $("#Thang").val() =="" ? 1 : $("#Thang").val();
        var nam = $("#Nam").val();
        if(nam.length == 4)
            TinhTuoi();// gọi hàm tính tuổi
        var ngaysinh =  ngay + "/" + thang + "/" + nam;
        if($("#Ngay").val() == '' || $("#Thang").val() == '')
            ngaysinh = nam;
        $('span.the_ngaysinh').html('Ngày sinh: ' + ngaysinh);
        $('span.CMND_ngaysinh').html(ngaysinh);
    }
    //
    function resizeInput() 
    {
        $(this).attr('size', $(this).val().length);
    }
    //
    //Chuyển chuỗi kí tự (string) sang đối tượng Date()
    function parseDate(str) {
        var mdy = str.split('/');
        return new Date(mdy['2'],mdy['1']-1,mdy['0']);
    }
    //
    function loadDSDV(arr_dv){
         $.ajax({
            type: "POST",
            url: "dsDVChon.php",
            data: {_arrID_dv:arr_dv,_giamgia:$("#giamgia").val(),_voucher:$("#voucher").val()},
            beforeSend:function(){
                //$(".loading").fadeIn('1');  
            },
            success : function(html){
                $("#dsDichVu").html(html);
                //$(".loading").fadeOut('1');
            }
        });
    }
    //
    function loadDanhSachPhongTheoDichVu(madv,selector){
        $.ajax({
            type: "POST",
            url: "dsPhongTheoDichVu.php",
            data: {_madv:madv},
            success: function(html){//jAlert(html);
                $(selector).html(html);
                $(selector).trigger("chosen:updated");
            }
        });
    }
    //
    function loadDichVu(){ 
        $.ajax({
            type: "POST", 
            url: "dsChiDinhDichVu_json.php",
            dataType: "json", 
            beforeSend:function(){
                $(".loading").fadeIn('1');  
            },
            success : function(json){ 
                /* Đổ dữ liệu vào cây thư mục */
                $('#jsTree_ChiDinhDichVu')
                    .jstree({
                        'core' : { 
                            'data' : json,
                            'themes' : {
                                'responsive' : false,
                                'icons': false
                            }
                        },
                        "search" : {
                            "show_only_matches" : true
                        },
                        'plugins' : ['search', 'html_data', 'checkbox', 'types'],
                        'checkbox' : {
                          "three_state": false
                        },
                        "types" : {
                          "types": {
                            "disabled" : { // Defining new type 'disabled'
                              "check_node" : false, 
                              "uncheck_node" : false 
                            }, 
                            "default" : { // Override default functionality
                              "check_node" : function (node) {
                                $(node).children('ul').children('li').children('a').children('.jstree-checkbox').click();
                                return true;
                              },
                              "uncheck_node" : function (node) {
                                $(node).children('ul').children('li').children('a').children('.jstree-checkbox').click();
                                return true;
                              }
                            } 
                          }
                        }
                    }).bind("select_node.jstree", function (event, data) {
                        return data.instance.toggle_node(data.node);
                    }).on('changed.jstree', function (e, data) {
                        var i, j;
                        j = data.selected.length;
                        s_dichvu = null;
                        nhom_dv = [];
                        if(j != 0){
                            s_dichvu = [];
                            for(i = 0; i < j; i++){
                                id_temp = data.instance.get_node(data.selected[i]).id;
                                if(id_temp.substr(0,2) == 'DV')
                                    s_dichvu.push(id_temp);
                                else{
                                    text_temp = data.instance.get_node(data.selected[i]).text;
                                    nhom_dv.push(text_temp);
                                }
                            }
                            /*if(nhom_dv.length != 0){
                                text = nhom_dv.join('<br/>-');
                                jAlert('Vui lòng xem lại?<br/>Bạn đã chọn tất cả các dịch vu trong nhóm: <b><br/>-' + text + '</b>','Chọn dịch vụ');
                            }*/
                        }
                        loadDSDV(s_dichvu);
                    });
                
                $(".loading").hide();
            }
        });  
    }
    checkAlt = false;
    //(
    $(function()
    {
        //$('#PhanThongTinTiepNhanDoiTuong').css('width', '100%').css('width', '-=414px');
        $('*').keydown(function(e){
            var SelectedTabIndex = $("ul li.ui-state-active").index();
            if(e.keyCode=='18'){
                checkAlt=true;
            }
            if(e.keyCode=='118'){
                if(SelectedTabIndex==0) BHYT('no');
                if(SelectedTabIndex==1) DichVu('no');
                if(SelectedTabIndex==2) Treem('no');
                if(SelectedTabIndex==3) BVSK('no');
                if(SelectedTabIndex==4) MienPhi('no');
                //jAlert('Bạn vừa mới ấn phim F7 trong tabs BHYT . '+SelectedTabIndex);//BHYT('no');
            }
            if(e.keyCode=='119'){
                if(SelectedTabIndex==0)  BHYT('yes');
                if(SelectedTabIndex==1) DichVu('yes');
                if(SelectedTabIndex==2) Treem('yes');
                if(SelectedTabIndex==3) BVSK('yes');
                if(SelectedTabIndex==4) MienPhi('yes');
            }
        });
        
        $('*').keyup(function(e){
            if(e.keyCode=='18'){
                checkAlt=false;
            }
        });
        
        $('*').keydown(function(event){
            if(checkAlt){
                if(event.keyCode=='49'){
                    //jAlert('Bạn vừa mới ấn tổ hợp phim ALT 1')
                    //checkAlt=false;
                    //$('#tabs-1').trigger('click');
                    $('#the1_bhyt_kytu_12').focus();
                    $( "#tabs" ).tabs({
                        active: 0
                    });
                }
                if(event.keyCode=='50'){
                    //jAlert('Bạn vừa mới ấn tổ hợp phim ALT 2')
                    //checkAlt=false;
                    $('#txtTimDV').focus();
                    $( "#tabs" ).tabs({
                        active: 1
                    });
                }
                if(event.keyCode=='51'){
                    //jAlert('Bạn vừa mới ấn tổ hợp phim ALT 3')
                    //checkAlt=false;
                    $('.treem_giaychungsinh').focus();
                    $( "#tabs" ).tabs({
                        active: 2
                    });
                }
                if(event.keyCode=='52'){
                    //jAlert('Bạn vừa mới ấn tổ hợp phim ALT 4')
                    //checkAlt=false;
                    $('#BVSK_SoThe').focus();
                    $( "#tabs" ).tabs({
                        active: 3
                    });
                }
                if(event.keyCode=='53'){
                    //jAlert('Bạn vừa mới ấn tổ hợp phim ALT 5')
                    //checkAlt=false;
                    //$('#sobhyt_tim').focus();
                    $( "#tabs" ).tabs({
                        active: 4
                    });
                }
                if(event.keyCode=='54'){
                    //jAlert('Bạn vừa mới ấn tổ hợp phim ALT 5')
                    //checkt=false;
                    $('#sobhyt_tim').focus();
                    $( "#tabs" ).tabs({
                        active: 5
                    });
                }
                if(event.keyCode=='67'){
                    $('#CMND').focus();
                }
                if(event.keyCode=='72'){
                    $('#hoten').focus();
                }
                if(event.keyCode=='71'){
                    $('#GioiTinh').trigger('chosen:activate');
                }
                if(event.keyCode=='84'){
                    $('#Tuoi').focus();
                }
                if(event.keyCode=='78'){
                    $('#Ngay').focus();
                }
				if(event.keyCode=='76'){
                    $('#NLV_CoQuan_BHYT').focus();
                }
            }
        });
        
        $("a.ClickPage").livequery('click',function() {
            $('#tranghientai').val($(this).attr('val'));
            timkiemBenhNhan();
        });
        timkiemBenhNhan();
        $("#bn_trongngay").click(function(){timkiemBenhNhan();});
        $("#mabn_tim").keyup(function(){timkiemBenhNhan();});
        $("#tenbn_tim").keyup(function(e){
	
		}); 
        $("#cmnd_tim").keyup(function(){timkiemBenhNhan();}); 
        $("#sobhyt_tim").keyup(function(){timkiemBenhNhan();});
		
        $("#IDMaBN").keyup(function(e){
			if(e.keyCode == '13')
			{
				//jAlert('ok');
				timkiemBenhNhan_ID();
			}
		});
		
        //QR code
        $('#QR_SCAN').keyup(function(e){
            var str = $("#QR_SCAN").val().trim();
            var sothe_bhyt_qr = [];
            //Nếu mấy qute61 insert chuỗi thành công vào input hoặc keyup đến phím Enter
            if(str[str.length - 1] == '$' || e.keyCode == '13'){//jAlert('Quét QR code thẻ BHYT thành công');
				//This javascript replaces all 3 types of line breaks with a space
				str = str.replace(/(\r\n|\n|\r)/gm," ");
                $("#QR_SCAN").val('');
                sothe_bhyt_qr = getInformationCard(str);
                $.ajax({
                    type: "POST",
                    url: 'benhnhan_timkiem_theosotheBHYT.php',
                    data: {k_bhyt:sothe_bhyt_qr['sothe']},
                    success: function(data){//jAlert(data);
                        if(data == 'cungmotnguoi')
                        {
                            $('#sobhyt_tim').val(sothe_bhyt_qr['sothe']).trigger('keyup');
							//KiemTraHSD_BHYT();

                            $( "#tabs" ).tabs({
                                active: 4
                            });
                        }
                        else if(data == 'khongtimthay')
                        {
                            $('#tenbn_tim').val(sothe_bhyt_qr['hoten']).trigger('keyup');
                            getInformation(str);
							$('#hoten').trigger('change');
                            $( "#tabs" ).tabs({
                                active: 0
                            });
							//KiemTraHSD_BHYT();
                        }
                        else if(data.trim().length == 19)
                        {
                            jsonThongTinTimKiemBenhNhan(data,str);						
							
							//KiemTraHSD_BHYT();
                            $( "#tabs" ).tabs({
                                active: 0
                            });
							//getInformation_BHYT(str);
							
                        }
                        else
                            jAlert(data);
						
							var duy_sothe = $('#the1_bhyt_kytu_12').val().trim()+$('#the1_bhyt_kytu_3').val().trim()+$('#the1_bhyt_kytu_45').val().trim()+$('#the1_bhyt_kytu_67').val().trim()+$('#the1_bhyt_kytu_890').val().trim()+$('#the1_bhyt_5_kytu_cuoi').val().trim();
							var duy_hoten = $('#hoten').val().trim();
							var duy_ngaysinh = $('#Nam').val().trim();
							if($('#Thang').val().trim() != ''){ 

								if($('#Thang').val().trim().length ==2 ) duy_ngaysinh = $('#Thang').val().trim()+"/"+duy_ngaysinh ;
								else duy_ngaysinh = "0"+$('#Thang').val().trim()+"/"+duy_ngaysinh ;
								
								if($('#Ngay').val().trim() != '') {
									if($('#Ngay').val().trim().length ==2 ) duy_ngaysinh = $('#Ngay').val().trim()+"/"+duy_ngaysinh ;
									else duy_ngaysinh = "0"+$('#Ngay').val().trim()+"/"+duy_ngaysinh ;
								}
							}
							var duy_gioitinh = $('#GioiTinh').val().trim();
							var duy_noidkbd = $('#the1_bhyt_2_kytu_bv').val().trim()+$('#the1_bhyt_3_kytu_bv').val().trim();
							hienthithonhtinthetuconggiamdinh(duy_sothe,duy_hoten,duy_ngaysinh,duy_gioitinh,duy_noidkbd,"","",$('#NLV_CoQuan_BHYT').val(),ketnoithongtuyen);
                    },
                    error: function(){
                         jAlert("Error occured")
                    }
                });
                
                //ViewInformationCard(str, '#HienThi');//HIỆN THỊ
            }
	});
        
        $('img.xoachidinhdv').livequery('click',function(){
            s_dichvu.splice(s_dichvu.indexOf($(this).attr('val')),1);
            $('#jsTree_ChiDinhDichVu').jstree("uncheck_node",$(this).attr('val'));
            loadDSDV(s_dichvu);
            return false;
        });
        //
        ////load danh sách dịch vụ đã chọn
        $("#giamgia").change(function(){ 
            if($(this).val() != '')
                loadDSDV(s_dichvu);
            else
                $(this).val('0');
        });
        $("#voucher").change(function(){ 
            if($(this).val() != '')
                loadDSDV(s_dichvu); 
            else
                $(this).val('0');
        });
        //
        document.title = 'TIẾP NHẬN | Tiếp nhận mới';
        //
        $("#QR_SCAN").focus();
        /* Tìm kiếm */
        /*$('#txtTimDV').keyup(function () { 
            var v = $('#txtTimDV').val();
            $('#jsTree_ChiDinhDichVu').jstree(true).search(v); 
        });*/
		$('#txtTimDV').keypress(function( event ) {
			if ( event.which == 13 ) {
				var v = $('#txtTimDV').val();
				$('#jsTree_ChiDinhDichVu').jstree(true).search(v); 
			}
		});
        //
        loadDichVu();
        // kiểm tra nhập form
        $.validator.messages.required = "";
        $.validator.messages.digits = "";
        $.validator.messages.number = "";
        $("#TiepNhanBenhNhan").validate();

        $("#CMND").keyup(function(){
            if(isFinite($(this).val()))
                $("input.CMND").val($(this).val());
            else
            {
                $(this).val('');
                $("input.CMND").val('');
            }
        });
        
        // tạo tab cho phần nhập thông tin thẻ
        $("#tabs").tabs(); 
        $("#DanToc").chosen({no_results_text:'Không tìm thấy!'});
        $("#QuocTich").chosen({no_results_text:'Không tìm thấy!'});

        $("#DT_BHYT_quyenloi").chosen({disable_search: true});
        $("#TaiNan_BHYT").chosen({disable_search: true});
        //$("#phong_BHYT").chosen({no_results_text:'Không tìm thấy!'});
        //
        /*$(".add_the_bhyt").click(function(){ 
            $('#The_BHYT_2').fadeIn('1');
        });*/
        //
        $(".delete_the_bhyt").click(function(){ 
            $('#The_BHYT_2').hide();
        });
        //
        //$("input.the1_NgayThamGia").datepicker({yearRange: '1950:<?php echo date("Y") + 20; ?>'});
        //$("input.the1_HanSuDung").datepicker({yearRange: '1950:<?php echo date("Y") + 20; ?>'});
        $("input.the1_NgayThamGia").mask("99/99/9999",{placeholder:" "});
        $("input.the1_HanSuDung").mask("99/99/9999",{placeholder:" "});
        $("#the1_NgayThamGia").keyup(function(){
            if($(this).val().length() == 6)jAlert(1); //$("#the1_HanSuDung").focus();
        });
        //
        $("input.the1_NgayThamGia").change(function(){
            if($('input.the1_HanSuDung').val().trim() != '')
            {
                var dateStart = parseDate($(this).val());//Ngày tham gia
                var dateEnd = parseDate($("input.the1_HanSuDung").val());//Hạn sử dụng
                var dateNow = new Date();//Ngày hiện tại
                var HSD_NTG = dateEnd.getTime() - dateStart.getTime(); // lấy độ lệch của HSD và NTG, đơn vị tính là millisecond
                var HT_HSD = dateNow.getTime() - dateEnd.getTime(); // lấy độ lệch của NOW và HSD, đơn vị tính là millisecond
                var HT_NTG = dateNow.getTime() - dateStart.getTime(); // lấy độ lệch của NOW và NTG, đơn vị tính là millisecond
                var time_HSD_NTG = Math.round(HSD_NTG / 1000 / 60 / 60 / 24);// > 0
                var time_HT_HSD = Math.round(HT_HSD / 1000 / 60 / 60 / 24);  // > 0   
                var time_HT_NTG = Math.round(HT_NTG / 1000 / 60 / 60 / 24);  // > 0
                
                //jAlert('NTG: ' + dateStart + ' | ' + time_HSD_NTG + '<br>HSD: ' + dateEnd + ' | ' +time_HT_HSD + '<br>HT: ' + dateNow + ' | ' + time_HT_NTG);
                
                if(time_HSD_NTG > 0)
                {
                    if(time_HT_NTG >= 0) // ngày tham gia < ngày hiện tại --> thẻ chưa sử dụng được
                    {
                        if(time_HT_HSD >= 1)
                        {
                            jAlert('Thẻ BHYT đã hết <strong>hạn sử dụng</strong>');
                        }
                        else if(time_HT_HSD == 0)
                        {
                            jAlert('Hạn sử dụng thẻ BHYT còn <strong>' + 1 + '</strong> ngày');
                        }
                        else if(time_HT_HSD < 0 && Math.abs(time_HT_HSD) < 30)
                        {
                            jAlert('Hạn sử dụng thẻ BHYT còn <strong>' + Math.abs(time_HT_HSD) + '</strong> ngày');
                        }
                    }
                    else
                    {
                        jAlert('Thẻ BHYT chưa có hiệu lực');
                    }
                }
                else
                {
                    jAlert('Hạn sử dụng phải <strong>lớn hơn ngày</strong> tham gia');
                }
            }
        }); 
        //
        $("input.the1_HanSuDung").change(function(){
            if($("input.the1_NgayThamGia").val().trim() != '')
            { 
                var dateStart = parseDate($("input.the1_NgayThamGia").val());//Ngày tham gia
                var dateEnd = parseDate($(this).val());//Hạn sử dụng
                var dateNow = new Date();//Ngày hiện tại
                var HSD_NTG = dateEnd.getTime() - dateStart.getTime(); // lấy độ lệch của HSD và NTG, đơn vị tính là millisecond
                var HT_HSD = dateNow.getTime() - dateEnd.getTime(); // lấy độ lệch của NOW và HSD, đơn vị tính là millisecond
                var HT_NTG = dateNow.getTime() - dateStart.getTime(); // lấy độ lệch của NOW và NTG, đơn vị tính là millisecond
                var time_HSD_NTG = Math.round(HSD_NTG / 1000 / 60 / 60 / 24);// > 0
                var time_HT_HSD = Math.round(HT_HSD / 1000 / 60 / 60 / 24);  // > 0   
                var time_HT_NTG = Math.round(HT_NTG / 1000 / 60 / 60 / 24);  // > 0
                
                //jAlert('NTG: ' + dateStart + ' | ' + time_HSD_NTG + '<br>HSD: ' + dateEnd + ' | ' +time_HT_HSD + '<br>HT: ' + dateNow + ' | ' + time_HT_NTG);
                
                if(time_HSD_NTG > 0)
                {
                    if(time_HT_NTG >= 0) // ngày tham gia < ngày hiện tại --> thẻ chưa sử dụng được
                    {
                        if(time_HT_HSD >= 1)
                        {
                            jAlert('Thẻ BHYT đã hết <strong>hạn sử dụng</strong>');
                            TroChuot('#the1_HanSuDung');
                        }
                        else if(time_HT_HSD == 0)
                        {
                            jAlert('Hạn sử dụng thẻ BHYT còn <strong>' + 1 + '</strong> ngày');
                        }
                        else if(time_HT_HSD < 0 && Math.abs(time_HT_HSD) < 30)
                        {
                            jAlert('Hạn sử dụng thẻ BHYT còn <strong>' + Math.abs(time_HT_HSD) + '</strong> ngày');
                            TroChuot('#NoiGioiThieu_BHYT');
                        }
                    }
                    else
                    {
                        jAlert('Thẻ BHYT chưa có hiệu lực');
                        TroChuot('#the1_NgayThamGia');
                    }
                }
                else
                {
                    jAlert('Hạn sử dụng phải <strong>lớn hơn ngày</strong> tham gia');
                    TroChuot('#the1_HanSuDung');
                }
            }
        });
        // change ngày tháng năm sinh --> tính tuổi
        $("#Nam").keyup(function(){
            if(isNaN($(this).val())==true || $(this).val() == ''){$(this).val('');$("#Tuoi").val('');return false;}
            TinhTuoi();
            loadNgaySinh();
        });
        $("#Nam").change(function(){
            var d=new Date();
            var tuoi_temp = d.getFullYear() - $(this).val();
            if(isNaN($(this).val())==true || $(this).val() == ''){$(this).val('');$("#Tuoi").val('');return false;}
            if(tuoi_temp < 0 || tuoi_temp > 120)
            {
                $(this).val('');$("#Tuoi").val('');$(".tinhtuoi").html('');$(this).focus();return false;
            }
            loadNgaySinh();
        });
        $("#Thang").keyup(function(){                            
            if(isNaN($(this).val())==true || $(this).val() > 12 || $(this).val() < 1){$(this).val('');$("#Tuoi").val('');return false;}

            ngay =  $("#Ngay").val() == "" ? 1 : $("#Ngay").val();
            if($("#Nam").val() != '')
                TinhTuoi();
            loadNgaySinh();
            
            if($(this).val().length==2) 
                $("#Nam").focus();
        });
        $("#Ngay").keyup(function(){
            if(isNaN($(this).val())==true || $(this).val() > 31 || $(this).val() < 1){$(this).val('');$("#Tuoi").val('');return false;}
            thang = $("#Thang").val() =="" ? 1 : $("#Thang").val();
            if($("#Nam").val() != '')
                TinhTuoi();
            loadNgaySinh();
            //
            if($(this).val().length==2) 
                $("#Thang").focus();
        });

        //sự kiện khi chọn TNTT
        $("#TaiNan_BHYT").change(function(){ chonTNTT('TaiNan_BHYT'); });
        $("#TaiNan_BVSK").change(function(){ chonTNTT('TaiNan_BVSK'); });
        $("#TaiNan_Treem").change(function(){ chonTNTT('TaiNan_Treem'); });
        $("#TaiNan_DichVu").change(function(){ chonTNTT('TaiNan_DichVu'); });
        $("#TaiNan_MienPhi").change(function(){ chonTNTT('TaiNan_MienPhi'); });
        
        //Xử lý chọn gói dịch vụ
        $("#ChonGoiDV").change(function(){
            //jAlert($(this).val());
            $.ajax({
                type: "POST",
                cache: false,
                url: "goidichvu_chon_json.php",
                data: {_id:$(this).val()},
                dataType: "json",
                success: function(json){//jAlert(json);
                    $.jstree.reference('#jsTree_ChiDinhDichVu').deselect_all(); 
                    $.jstree.reference('#jsTree_ChiDinhDichVu').close_all (); 
                    $.jstree.reference('#jsTree_ChiDinhDichVu').check_node(json);
                    $('#jsTree_ChiDinhDichVu').trigger('change');
					$('#txtTimDV').focus();
                }
            });
            
        });
        $("#loaiquanhe_thannhan").chosen({no_results_text:'Không tìm thấy!'});
        //$("#treem_loaigiay").chosen({disable_search: true});
        //Xử lý chọn khoa phòng theo madv

        //$("#DangKyDichVu_BHYT").chosen({disable_search: true});
        $("#DangKyDichVu_BHYT").change(function(){
            loadDanhSachPhongTheoDichVu($(this).val(),'#phong_BHYT');
            //$("#phong_BHYT").trigger("chosen:updated");
        });
        //$("#DangKyDV_Treem").chosen({disable_search: true});
        $("#DangKyDV_Treem").change(function(){//jAlert($(this).val())
            loadDanhSachPhongTheoDichVu($(this).val(),'#phongBHYT_Treem');
        });
        //$("#DangKyDV_BVSK").chosen({disable_search: true});
        $("#DangKyDV_BVSK").change(function(){//jAlert($(this).val())
            loadDanhSachPhongTheoDichVu($(this).val(),'#phongBHYT_BVSK');
        });
        //$("#DangKyDichVu_MienPhi").chosen({disable_search: true});
        $("#DangKyDichVu_MienPhi").change(function(){//jAlert($(this).val())
            loadDanhSachPhongTheoDichVu($(this).val(),'#phong_MienPhi');
        });
        //Chọn Tỉnh --> Load ds các huyện CMND
        $("#TinhThanh_CMND").chosen({no_results_text:'Không tìm thấy!'}).change(function(){//jAlert($(this).val());
            if($('#chkDiaChiBHYT').is(':checked'))
            {
                $("#TinhThanh_BHYT").val($(this).val()).trigger("chosen:updated");
                $("#TinhThanh_BHYT").trigger("change");
            }
            $("span.CMND_TinhThanh").html(this.options[this.selectedIndex].innerHTML);
            var matt = $(this).val().split("-");
            $.ajax({
              type: "POST",
              url: 'LayDanhSachQuan.php',
              data: {id: $(this).val(),pos:'CMND'},
              success: function(result){
                    //jAlert(result);
                    $("#Quan_CMND").html(result).trigger("chosen:updated");       
              } 
            });
        });
        //Chọn Tỉnh --> Load ds các huyện BHYT
        $("#TinhThanh_BHYT").chosen({no_results_text:'Không tìm thấy!'}).change(function(){//jAlert($(this).val());
            $.ajax({
              type: "POST",
              url: 'LayDanhSachQuan.php',
              data: {id: $(this).val(),pos:'BHYT'},
              success: function(result){
                  $("#Quan_BHYT").html(result); 
                  $("#Quan_BHYT").trigger("chosen:updated");
              } 
            });
        });
        //Chọn Huyện --> Load ds các phường xã
        $("#Quan_CMND").chosen({no_results_text:'Không tìm thấy!'}).change(function(){
            if($('#chkDiaChiBHYT').is(':checked'))
            {
                $("#Quan_BHYT").val($(this).val()).trigger("chosen:updated");
                $("#Quan_BHYT").trigger("change");
            }
            var maqh = $(this).val().split("-");
            if($(this).val() != '')
                $("span.CMND_QuanHuyen").html(this.options[this.selectedIndex].innerHTML + ' - ');
            $.ajax({
              type: "POST",
              url: 'LayDanhSachPhuongXa.php',
              data: {id: $(this).val(),pos:'CMND'},
              success: function(result){
                    $("#PhuongXa_CMND").html(result);
                    $("#PhuongXa_CMND").trigger("chosen:updated");
              } 
            });
        });
        //Chọn Huyện --> Load ds các phường xã
        $("#Quan_BHYT").chosen({no_results_text:'Không tìm thấy!'}).change(function(){
            $.ajax({
              type: "POST",
              url: 'LayDanhSachPhuongXa.php',
              data: {id: $(this).val(),pos:'BHYT'},
              success: function(result){  //jAlert(result);
                  $("#PhuongXa_BHYT").html(result); 
                  $("#PhuongXa_BHYT").trigger("chosen:updated");
              } 
            });
        });
        //load text Phuong xa vào CMND
        $("#PhuongXa_CMND").chosen({no_results_text:'Không tìm thấy!'}).change(function(){
            if($('#chkDiaChiBHYT').is(':checked'))
            {
                //var mapx = $(this).val().split("-");
                $("#PhuongXa_BHYT").val($(this).val()).trigger("chosen:updated");
                $("#PhuongXa_BHYT").trigger("change");
            }
            if($(this).val() != '')
                $("span.CMND_PhuongXa").html(this.options[this.selectedIndex].innerHTML); 
        });
        //Chọn Huyện --> Load ds các phường xã
        $("#PhuongXa_BHYT").chosen({no_results_text:'Không tìm thấy!'}).change(function(){
            if($(this).val() != '' && $("#PhuongXa_BHYT").val() != '00000' && $('#Quan_BHYT').val() != '' && $('#TinhThanh_BHYT').val() != '' && $('.CoQuan_BHYT').val().trim() == '')
            {   
                var thonpho_bhyt = '';
                if($("#ThonPho_BHYT").val().trim()!='') 
                    thonpho_bhyt = $("#ThonPho_BHYT").val().trim() + ' - ';
                $('label.BHYT_DiaChi').html(thonpho_bhyt + this.options[this.selectedIndex].innerHTML + ' - ' + $('#Quan_BHYT option:selected').text() + ' - ' + $('#TinhThanh_BHYT option:selected').text());
            }
            else
            {
                $('label.BHYT_DiaChi').html($(".CoQuan_BHYT").val());
            }
        });
		//check cung diachi
        $("#chk_DiaChiNguoiThan").click(function(){
			var diachi = '';
			if($(this).is(':checked')){
				if($("#SoNha_CMND").val().trim()!='') 
					diachi = $("#SoNha_CMND").val().trim() + ', ';
				if($("#ThonPho_CMND").val().trim()!='') 
					diachi = $("#ThonPho_CMND").val().trim() + ', ';
				$('#DiaChiNguoiThan').val(diachi + $('#PhuongXa_CMND option:selected').text() + ', ' + $('#Quan_CMND option:selected').text() + ', ' + $('#TinhThanh_CMND option:selected').text());
			}else{
				$('#DiaChiNguoiThan').val('');
			}
		});			
        $(".chk_CoQuan_BHYT").click(function(){ 
            if($(this).is(':checked')){ 
                $(".chk_CoQuan_BHYT").prop('checked', true);
                $(".lbCoQuan_BHYT").css('text-decoration','none');
                $('label.BHYT_DiaChi').html($('.CoQuan_BHYT').val());
            }
            else
            {
                $(".chk_CoQuan_BHYT").prop('checked', false);
                $(".lbCoQuan_BHYT").css('text-decoration','line-through');
                $(".CoQuan_BHYT").val('');
                $('label.BHYT_DiaChi').html('');
                $('#PhuongXa_BHYT').trigger('change');
            }
        });
        $("#NLV_CoQuan_BHYT").keyup(function(){
            //$(".CoQuan_BHYT").val($(this).val());
            if($(this).val().trim() != '')
            {
                $(".lbCoQuan_BHYT").css('text-decoration','none');
                $('label.BHYT_DiaChi').html( $(this).val());
                $(".chk_CoQuan_BHYT").prop('checked', true);
            }
            else if($('#PhuongXa_BHYT').val().trim() != '' && $("#PhuongXa_BHYT").val().trim() != '00000' && $('#Quan_BHYT').val() != '' && $('#TinhThanh_BHYT').val() != '')
            {
                $('label.BHYT_DiaChi').html($('#PhuongXa_BHYT option:selected').text() + ' - ' + $('#Quan_BHYT option:selected').text() + ' - ' + $('#TinhThanh_BHYT option:selected').text());
            }
            if($(this).val().trim() == '') $('label.BHYT_DiaChi').html('');
        });
        //Chọn Tỉnh --> Load ds các huyện CMND
        $("#lay_TE").click(function(){
            $.ajax({
                url: 'bhyt_LaySoTheTE.php',
                success: function(data){//jAlert(data);
                  $(".treem_5_kytu_cuoi").val(data);    
                } 
            });
        });

        //load mã nơi đối tượng sinh sống
        $("#the1_bhyt_kytu_k").autocomplete({
            source: arr_k,
            search: function(event, ui) {
                if (ui.item) {
                    $(this).val(ui.item.value);
                } else {
                    $(this).val('');
                }
            },
            minLength: 0,
            select: function(event, ui){
                //$('input.the1_bhyt_kytu_k').trigger('keyup');
				$("input.TraiTuyen_BHYT").prop('checked', false);				
            }
        });
        //load dmnghenghiep autocomplete
        $("#NgheNghiep").autocomplete({
            source: "dmnghenghiep_ten_auto.php",
            search: function(event, ui) {
                if (ui.item) {
                    $(this).val(ui.item.value);
                } else {
                    $(this).val('');
                }
            },
            minLength: 0,
            select: function(event, ui) {
                $('#MaNgheNghiep').val(ui.item.id);
            }
        });
        $("#MaNgheNghiep").autocomplete({
            source: "dmnghenghiep_ma_auto.php",
            minLength: 0,
            select: function(event, ui) {
                $('#NgheNghiep').val(ui.item.id);
            }
        });
        //load dmquocgia autocomplete
        /*$("#QuocTich").autocomplete({
            source: "dmquocgia_auto.php",
            minLength: 0
        });*/
         $("#NgheNghiep").click(function(){
             if($(this).val().trim() == '')
                $("#NgheNghiep").trigger('keydown');
         });
         $("#the1_bhyt_kytu_k").click(function(){
             if($(this).val().trim() == '')
                $("#the1_bhyt_kytu_k").trigger('keydown');
         });
        //load dmbenhvien autocomplete KCBBD_BVSK
        $(".KCBBD_treem").autocomplete({
            source: "dmbenhvien_auto.php",
            minLength: 0
        });
        //load dmbenhvien autocomplete 
        $("#NoiGioiThieu_BHYT").autocomplete({
            source: "dmbenhvien_ten_auto.php",
            minLength: 0,
            select: function(event, ui) {
                $('#MaNoiGioiThieu_BHYT').val(ui.item.id);
                //$('#NoiGioiThieu_BHYT').val(ui.item.view);
                $("input.TraiTuyen_BHYT").prop('checked', false);
            }
        });
        $("#MaNoiGioiThieu_BHYT").autocomplete({
            source: "dmbenhvien_ma_auto.php",
            minLength: 0,
            select: function(event, ui) {
                //$('#MaNoiGioiThieu_BHYT').val(ui.item.view);
                $('#NoiGioiThieu_BHYT').val(ui.item.ids);
                $("input.TraiTuyen_BHYT").prop('checked', false);
            }
        });
		/*$("#NoiGioiThieu_TreEm").autocomplete({
            source: "dmbenhvien_auto.php",
            minLength: 0,
            select: function(event, ui) {
                $("input.TraiTuyen_BHYT").prop('checked', false); 
            }
        });
        //load dmbenhvien autocomplete NoiGioiThieu_BHYT_BVSK
        $("#NoiGioiThieu_BHYT_BVSK").autocomplete({
            source: "dmbenhvien_auto.php",
            minLength: 0,
            select: function(event, ui) {
                $("input.TraiTuyen_BHYT").prop('checked', false); 
            }
        });*/
        //auto-complete-email
        $("#Email").completer({
            separator: "@",
            source: ["gmail.com", "yahoo.com", "hotmail.com", "outlook.com", "live.com", "aol.com", "mail.com"]
        });
        // đổ chức năng gõ tắt vào các input cần thiết
        $('#ThonPho_CMND').keyup(function(e){
            GoTat('#ThonPho_CMND',e);
            if($('#chkDiaChiBHYT').is(':checked'))
            {
                $('#ThonPho_BHYT').val($(this).val());
                $('#PhuongXa_BHYT').trigger('change');
            }
        });  
        $('.ThongTinDiaChiTheBHYT').hide();
        $('#chkDiaChiBHYT').click(function(){
            if($('#chkDiaChiBHYT').is(':checked'))
            {
                $('#TinhThanh_BHYT').val($('#TinhThanh_CMND').val()).trigger('change');
                $('#Quan_BHYT').each(function(){
                    $('#Quan_BHYT').val($('#Quan_CMND').val()).trigger("chosen:updated");
                });
                
                $('#Quan_BHYT').trigger("change");
                $('#PhuongXa_BHYT').val($('#PhuongXa_CMND').val());
                $('#ThonPho_BHYT').trigger($('#ThonPho_CMND').val());
                $('.ThongTinDiaChiTheBHYT').fadeOut(1);
                $('#AnHienCoQuan').fadeIn(1);
            }
            else
            {
                $('.ThongTinDiaChiTheBHYT').fadeIn(1);
                $('#AnHienCoQuan').fadeOut(1);
            }
        });
        $('#ThonPho_CMND').change(function(){
            if($('#chkDiaChiBHYT').is(':checked'))
            {
                $('#ThonPho_BHYT').val($(this).val());
                $('#PhuongXa_BHYT').trigger('change');
            }
        });        
        $('#SoNha_CMND').keyup(function(e){ GoTat('#SoNha_CMND',e);});        
        $('.CoQuan_BHYT').keyup(function(e){ GoTat('.CoQuan_BHYT',e);});        
        $("#NoiLamViec").keyup(function(e){ GoTat('#NoiLamViec',e);});
        $("#DienThoai").keyup(function(e){ GoTat('#DienThoai',e);});
        $("#Email").keyup(function(e){ GoTat('#Email',e);});
        $("#NguoiThan").keyup(function(e){ GoTat('#NguoiThan',e);});
        // nhập tuổi/tháng tuổi tính ngày tháng năm sinh
        $("#Tuoi").keyup(function(){
            if($('#thangtuoi').is(':checked')){
                if(isNaN($(this).val()) || $(this).val()=="" ){$('#Nam').val('');$('#Thang').val('');$('#Ngay').val('');return false;}
                if($(this).val() <= 0 || $(this).val() > 12*6){$('#Nam').val('');$(this).val('');return false;}
                var now = new Date();
                var ngaysinh = new Date(now.getFullYear(), now.getMonth() - $(this).val(), now.getDate()).getDate();                
                var thangsinh = new Date(now.getFullYear(), now.getMonth() - $(this).val(), now.getDate()).getMonth() + 1;                
                var namsinh = new Date(now.getFullYear(), now.getMonth() - $(this).val(), now.getDate()).getFullYear();                
                $('#Nam').val(namsinh); 
                $('#Ngay').val(ngaysinh); 
                $('#Thang').val(thangsinh);
                $(".tinhtuoi").html('');
                //TinhTuoi(); 
            }
            else
            {
                if(isNaN($(this).val()) || $(this).val()=="" ){$('#Nam').val('');$('#Thang').val('');$('#Ngay').val('');return false;}
                if($(this).val() <= 0 || $(this).val() > 120){$('#Nam').val('');$(this).val('');return false;}
                var d=new Date();
                //namsinh = d.getFullYear() - $(this).val() + 1;
                namsinh = d.getFullYear() - $(this).val();
                $('#Nam').val(namsinh); 
                $('#Ngay').val(''); 
                $('#Thang').val('');
                $(".tinhtuoi").html('');
                //TinhTuoi();
            }
            $('#Nam').trigger('change'); 
        });
        // đổ tên BN xuống the BHYT, CMND
        $("#hoten").change(function(e){
            $.ajax({
                  type: "POST",
                  url: 'DinhDangTen.php',
                  data: {hoten: $(this).val()},
                  success: function(data){
                      $("#hoten").val(data);    
                      $("b.the_hoten").html(data.toUpperCase());    
                      $("span.the_hoten").html(data.toUpperCase());    
                  } 
            });
        });
        //đổ họ tên vào tìm kiếm
        $("#hoten").keyup(function(e){
            $('#tenbn_tim').val($(this).val()).trigger('keyup');
			  if(e.keyCode == 13 )
			  { 
					timkiemBenhNhan();
			  };
            $( "#tabs" ).tabs({
                active: 5
            });
        });
        // đổ tên giới tính xuống thề BHYT
        $("#GioiTinh").chosen({disable_search: true}).change(function(){ //jAlert($(this).val());
            switch($(this).val())
            {
                case '1':
                    $('span.the_gioitinh').html('Giới tính: Nam');
                    $("span.the_gioitinh").trigger("chosen:updated");
                    break;
                case '2':
                    $('span.the_gioitinh').html('Giới tính: Nữ');
                    $("span.the_gioitinh").trigger("chosen:updated");
                    break;
                case '3':
                    $('span.the_gioitinh').html('Giới tính: Khác');
                    $("span.the_gioitinh").trigger("chosen:updated");
                    break;
                default:
                    $('span.the_gioitinh').html('');
                    $("span.the_gioitinh").trigger("chosen:updated");
                    break;
            }
        });
        // chọn chế độ nhập năm tuổi hay tháng tuổi
        $("#thangtuoi").click(function(){  
            if($(this).is(':checked')){ // nhập tháng tuổi
                $('#Tuoi').attr('placeholder','th.tuổi');
                $("#Tuoi").trigger('keyup');
            }else{// nhập năm tuổi
                $('#Tuoi').attr('placeholder','tuổi');
                $("#Tuoi").trigger('keyup');    
            }
        });
        //Ẩn hình CMND
        $("#click_CMND").click(function(){  
             $("#Giay_CMND").fadeToggle('1');    
        });
        //Ẩn hiện đăng ký nhiều DV và ngược lại
        //$("#text_dangkydichvu").click(function(){
            //loadDichVu();
        //});
        //     
        $(document).tooltip();// title check nhập tháng tuổi
        $('#check_traituyen').tooltip();// title check ca tiếp nhận trái tuyến
        //Cấp cứu thì đúng tuyến (bỏ check trái tuyến), CC là thanh toán lần cuối
        $('input.CapCuu_BHYT').click(function(){ 
            if($(this).is(':checked')){ 
                $("input.TraiTuyen_BHYT").prop('checked', false);
                $("#BHYT_ThanhToanSau").prop('checked', true);
                $("#TreEm_ThanhToanSau").prop('checked', true);
            }
            else
            {
                $("#BHYT_ThanhToanSau").prop('checked', false);
                $("#TreEm_ThanhToanSau").prop('checked', false);
            }    
        });
        
        $('#CapCuu_DichVu').click(function(){ 
            if($(this).is(':checked')){ 
                $("#DV_ThanhToanSau").prop('checked', true);
            }
            else
            {
                $("#DV_ThanhToanSau").prop('checked', false);
            }    
        });
        //Trài tuyến thì không phải cấp cứu
        $('input.TraiTuyen_BHYT').click(function(){ 
            if($(this).is(':checked')){ 
                $("input.CapCuu_BHYT").prop('checked', false);
            }    
        });
        //Nhấn phím 2 ký tự đầu tiên của thẻ BHYT (ô thứ 1)
        //thẻ 1
        $('.the1_bhyt_kytu_12').keyup(function(e){
            if(!isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$(this).val($(this).val().toUpperCase());$('.the1_bhyt_kytu_3').focus();}
            if(e.keyCode == 39){ 
                $('.the1_bhyt_kytu_3').focus();
            }
        });
        //thẻ 2
        $('.the2_bhyt_kytu_12').keyup(function(e){
            if(!isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$(this).val($(this).val().toUpperCase());$('.the2_bhyt_kytu_3').focus();}
            if(e.keyCode == 39){ 
                $('.the2_bhyt_kytu_3').focus();
            }
        });
        //
        //Nhấn phím ký tự thứ 3 của thẻ BHYT (ô thứ 2)
        //thẻ 1
        $('.the1_bhyt_kytu_3').keyup(function(e){
            if($(this).val().length == 1 && $('#the1_bhyt_kytu_12').val().length == 2){
                var text_temp = kiemtraSoThe_CauHinh().responseText;
                if(text_temp >= 1)
                {
                    $('.the1_bhyt_kytu_45').focus();
                }
                else
                {
                    jAlert('Thẻ <strong>'+$($('#the1_bhyt_kytu_12')).val()+$(this).val()+'</strong> không tồn tại hoặc chưa được cấu hình!<br>Vui lòng kiểm tra lại và liên hệ quản trị');
                    $('.the1_bhyt_kytu_3').focus();
                    TroChuot('.the1_bhyt_kytu_3');
                }
            }
            if(e.keyCode == 8 && $(this).val().trim() == ''){ 
                $('.the1_bhyt_kytu_12').focus();
            }
            if(e.keyCode == 37){ 
                $('.the1_bhyt_kytu_12').focus();
            }
            if(e.keyCode == 39){ 
                $('.the1_bhyt_kytu_45').focus();
            }
        });
        //thẻ 2
        $('.the2_bhyt_kytu_3').keyup(function(e){
            //if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 1){$('.the2_bhyt_kytu_45').focus();}
            if(e.keyCode == 8 && $(this).val().trim() == ''){ 
                $('.the2_bhyt_kytu_12').focus();
            }
            if(e.keyCode == 37){ 
                $('.the2_bhyt_kytu_12').focus();
            }
            if(e.keyCode == 39){ 
                $('.the2_bhyt_kytu_45').focus();
            }
        });
        
        //Nhấn phím ký tự thứ 4 và 5 của thẻ BHYT (ô thứ 3)
        //thẻ 1
        $('.the1_bhyt_kytu_45').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the1_bhyt_kytu_67').focus();}
            if(e.keyCode == 8 && $(this).val().trim() == ''){ 
                $('.the1_bhyt_kytu_3').focus();
            }
            if(e.keyCode == 37){
                $('.the1_bhyt_kytu_3').focus();
            }
            if(e.keyCode == 39){ 
                $('.the1_bhyt_kytu_67').focus();
            }
        });
        //thẻ 2
        $('.the2_bhyt_kytu_45').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the2_bhyt_kytu_67').focus();}
            if(e.keyCode == 37){ 
                $('.the2_bhyt_kytu_3').focus();
            }
            if(e.keyCode == 39){ 
                $('.the2_bhyt_kytu_67').focus();
            }
        });
        
        //Nhấn phím ký tự thứ 6 và 7 của thẻ BHYT (ô thứ 4)
        //thẻ 1
        $('.the1_bhyt_kytu_67').keyup(function(e){
            //if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the1_bhyt_kytu_890').focus();}
            if(e.keyCode == 37){ 
                $('.the1_bhyt_kytu_45').focus();
            }
            if(e.keyCode == 39){ 
                $('.the1_bhyt_kytu_890').focus();
            }
        });
        //thẻ 2
        $('.the2_bhyt_kytu_67').keyup(function(e){
            //if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the2_bhyt_kytu_890').focus();}
            if(e.keyCode == 37){ 
                $('.the2_bhyt_kytu_45').focus();
            }
            if(e.keyCode == 39){ 
                $('.the2_bhyt_kytu_890').focus();
            }
        });
        
        //Nhấn phím ký tự thứ 8, 9 và 10 của thẻ BHYT (ô thứ 5)
        //thẻ 1
        $('.the1_bhyt_kytu_890').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 3){$('.the1_bhyt_5_kytu_cuoi').focus();}
            if(e.keyCode == 37){ 
                $('.the1_bhyt_kytu_67').focus();
            }
            if(e.keyCode == 39){ 
                $('.the1_bhyt_5_kytu_cuoi').focus();
            }
        });
        //the 2
        $('.the2_bhyt_kytu_890').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 3){$('.the2_bhyt_5_kytu_cuoi').focus();}
            if(e.keyCode == 37){ 
                $('.the2_bhyt_kytu_67').focus();
            }
            if(e.keyCode == 39){ 
                $('.the2_bhyt_5_kytu_cuoi').focus();
            }
        });
        
        //Nhấn phím 5 ký tự cuối cùng của thẻ BHYT (ô thứ 6)
        //thẻ 2
        $('.the1_bhyt_5_kytu_cuoi').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 5){$('.the1_bhyt_2_kytu_bv').focus();}
            if(e.keyCode == 37){ 
                $('.the1_bhyt_kytu_890').focus();
            }
            if(e.keyCode == 39){ 
                $('.the1_bhyt_2_kytu_bv').focus();
            }
        });
        //thẻ 2
        $('.the2_bhyt_5_kytu_cuoi').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 5){$('.the2_bhyt_2_kytu_bv').focus();}
            if(e.keyCode == 37){ 
                $('.the2_bhyt_kytu_890').focus();
            }
            if(e.keyCode == 39){ 
                $('.the2_bhyt_2_kytu_bv').focus();
            }
        });
        
        //Nhấn phím 2 ký tự đầu tiên của mã BV trên thẻ BHYT
        //thẻ 1
        $('.the1_bhyt_2_kytu_bv').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the1_bhyt_3_kytu_bv').val('');$('.the1_bhyt_3_kytu_bv').focus();}
            if(e.keyCode == 37){ 
                $('.the1_bhyt_5_kytu_cuoi').focus();
            }
            if(e.keyCode == 39){ 
                $('.the1_bhyt_3_kytu_bv').focus();
            }
        });
        //thẻ 2
        $('.the2_bhyt_2_kytu_bv').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the2_bhyt_3_kytu_bv').val('');$('.the2_bhyt_3_kytu_bv').focus();}
            if(e.keyCode == 37){ 
                $('.the2_bhyt_5_kytu_cuoi').focus();
            }
            if(e.keyCode == 39){ 
                $('.the2_bhyt_3_kytu_bv').focus();
            }
        });
        
        //Nhấn phím 3 ký tự cuối cùng của mã BV trên thẻ BHYT
        //thẻ 1
        $('input.the1_bhyt_3_kytu_bv').keyup(function(e){
            //if(isNaN($(this).val())){$(this).val('');}
			if(e.keyCode == 13){
				if($(this).val().length == 3){
					var duy_sothe = $('#the1_bhyt_kytu_12').val().trim()+$('#the1_bhyt_kytu_3').val().trim()+$('#the1_bhyt_kytu_45').val().trim()+$('#the1_bhyt_kytu_67').val().trim()+$('#the1_bhyt_kytu_890').val().trim()+$('#the1_bhyt_5_kytu_cuoi').val().trim();
					var duy_hoten = $('#hoten').val().trim();
					var duy_ngaysinh = $('#Nam').val().trim();
					if($('#Thang').val().trim() != ''){ 
					
						if($('#Thang').val().trim().length ==2 ) duy_ngaysinh = $('#Thang').val().trim()+"/"+duy_ngaysinh ;
						else duy_ngaysinh = "0"+$('#Thang').val().trim()+"/"+duy_ngaysinh ;
						
						if($('#Ngay').val().trim() != '') {
							if($('#Ngay').val().trim().length ==2 ) duy_ngaysinh = $('#Ngay').val().trim()+"/"+duy_ngaysinh ;
							else duy_ngaysinh = "0"+$('#Ngay').val().trim()+"/"+duy_ngaysinh ;
						}
					}
					var duy_gioitinh = $('#GioiTinh').val().trim();
					var duy_noidkbd = $('#the1_bhyt_2_kytu_bv').val().trim()+$('#the1_bhyt_3_kytu_bv').val().trim();
					hienthithonhtinthetuconggiamdinh(duy_sothe,duy_hoten,duy_ngaysinh,duy_gioitinh,duy_noidkbd,"","",$('#NLV_CoQuan_BHYT').val(),ketnoithongtuyen);
					$('#the1_bhyt_kytu_k').focus();
				   $.ajax({ // lấy tên nơi đăng ký ban đầu
					  type: "POST",
					  url: 'laythongtinbenhvien_ajax.php',
					  data: {id1: $('.the1_bhyt_2_kytu_bv').val(), id2:$(this).val()},
					  success: function(data){
						  $("span.the1_KCBBD").html(data);    
						  $("input.the1_KCBBD").val(data);
						  $('.the1_bhyt_kytu_k').focus();
					  } 
				   });
				   $.ajax({// kiểm tra đúng tuyến, trái tuyến
					  type: "POST",
					  url: 'laythongtinbenhvien_traituyen_ajax.php',
					  data: {id1: $('.the1_bhyt_2_kytu_bv').val(), id2:$(this).val(),test:'MABVDKBD'},
					  success: function(data){
							//$("input.TraiTuyen_BHYT").prop('checked', data);
							if(!data){$("#NoiGioiThieu_BHYT").val('')}
					  } 
				   });
				   
				}
			}
            if(e.keyCode == 37){ 
                $('.the1_bhyt_2_kytu_bv').focus();
            }
			
        });
        //thẻ 2       
        $('input.the2_bhyt_3_kytu_bv').keyup(function(e){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 3){
               $.ajax({
                  type: "POST",
                  url: 'laythongtinbenhvien_ajax.php',
                  data: {id1: $('.the2_bhyt_2_kytu_bv').val(), id2:$(this).val()},
                  success: function(data){
                      $("span.the2_KCBBD").html(data);    
                      $("input.the2_KCBBD").val(data);    
                  } 
               });
               $.ajax({
                  type: "POST",
                  url: 'laythongtinbenhvien_traituyen_ajax.php',
                  data: {id1: $('.the2_bhyt_2_kytu_bv').val(), id2:$(this).val(),test:'MABVDKBD'},
                  success: function(data){
                        //$("input.TraiTuyen_BHYT").prop('checked', data);
                        if(!data){$("#NoiGioiThieu_BHYT").val('')}
                  } 
               }); 
            }
            if(e.keyCode == 37){ 
                $('.the2_bhyt_2_kytu_bv').focus();
            }
        });
        
        $('input.the1_bhyt_kytu_k').keyup(function(e){
            if($(this).val()!='')
            {
               $.ajax({
                  type: "POST",
                  url: 'laythongtinbenhvien_traituyen_ajax.php',
                  data: {id1: $('.the1_bhyt_kytu_45').val(), id2:$('.the1_bhyt_kytu_67').val(),test:'K'},
                  success: function(data){
                        $("input.TraiTuyen_BHYT").prop('checked', data);
                        if(!data){$("#NoiGioiThieu_BHYT").val('')}
                  } 
               });
            }
            else
            {
                $('input.the1_bhyt_3_kytu_bv').trigger('keyup');
            }
            if(e.keyCode == 37){ 
                $('.the2_bhyt_3_kytu_bv').focus();
            }
        });
        $('input.the1_bhyt_kytu_k').change(function(){$('input.the1_bhyt_kytu_k').trigger('keyup')});
        $('input.the1_bhyt_kytu_45').change(function(){$('input.the1_bhyt_kytu_k').trigger('keyup')});
        $('input.the1_bhyt_kytu_67').change(function(){$('input.the1_bhyt_kytu_k').trigger('keyup')});
        
        //Nhấn phím ký tự thứ 4 và 5 của thẻ BHYT trẻ em
        //thẻ 1
        $('.treem_kytu_45').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.treem_kytu_67').focus();}
        });
        //Nhấn phím ký tự thứ 6 và 7 của thẻ BHYT trẻ em
        //thẻ 1
        $('.treem_kytu_67').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.treem_5_kytu_cuoi').focus();}
        });
        //Nhấn 5 ký tự cuối của thẻ BHYT trẻ em
        //thẻ 1
        $('.treem_5_kytu_cuoi').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 5){$('.bhyt_2_kytu_bv').focus();}
        });
        //Nhấn 2 ký tự BV thẻ BHYT trẻ em
        //thẻ 1
        $('.bhyt_2_kytu_bv').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.bhyt_3_kytu_bv').focus();}
        });
        //Nhấn 3 ký tự BV thẻ BHYT trẻ em
        //thẻ 1
        $('.bhyt_3_kytu_bv').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 3){$('.KCBBD_treem').focus();}
        });
    }); 

    ///CAMERA
    // Put event listeners into place
    window.addEventListener("DOMContentLoaded", function() {
        // Create variables (in this scope) to hold the API and image size
    var jcrop_api, boundx, boundy;

    function showCoords(c) { // show all coords
        $('#x').val(c.x);
        $('#y').val(c.y);
        $('#x2').val(c.x2);
        $('#y2').val(c.y2);
        $('#w').val(c.w);
        $('#h').val(c.h);
    }
        
        $('.frmdialog_camera').dialog({
            autoOpen: false,
            modal: true,
            minWidth: 680,
            minHeight: 480
        });
        //
        $("#camera, #camera1, #camera2, #camera3").click(function(){
            $( '.frmdialog_camera' ).dialog('open');
        });
        // Grab elements, create settings, etc.
        var canvas = document.getElementById("canvas"),
            context = canvas.getContext("2d"),
            video = document.getElementById("video"),
            videoObj = { "video": true }, 
            errBack = function(error) {
                console.log("Video capture error: ", error.code); 
            };

        // Put video listeners into place
        if(navigator.getUserMedia) { // Standard
            navigator.getUserMedia(videoObj, function(stream) {
                video.src = stream;
                video.play();
            }, errBack);
        } else if(navigator.webkitGetUserMedia) { // WebKit-prefixed
            navigator.webkitGetUserMedia(videoObj, function(stream){
                video.src = window.webkitURL.createObjectURL(stream);
                video.play();
            }, errBack);
        } else if(navigator.mozGetUserMedia) { // WebKit-prefixed
            navigator.mozGetUserMedia(videoObj, function(stream){
                video.src = window.URL.createObjectURL(stream);
                video.play();
            }, errBack);
        }

        // Trigger photo take
        document.getElementById("snap").addEventListener("click", function() {
            context.drawImage(video, 0, 0, 640, 480);
            $('#ThumbResult').html('<img id="canvasThumbResult" src="'+canvas.toDataURL("image/png")+'"/>');
            $('#ThumbResult').fadeIn('slow');
            $('#canvasThumbResult').Jcrop({
                onChange: showCoords,
                onSelect: showCoords,
                bgFade: true,
                minSize: [90, 110], // min crop size
/*                maxSize: [360, 440], */// max crop size
                aspectRatio: 9/11, //keep aspect ratio
                bgOpacity: .8
            },function(){
                jcrop_api = this;
            });
            
            // Littel effects
            $('#video').fadeOut(1);
            //$('#canvas').fadeIn(500);
            $('#snap').fadeOut(1);
            $('#new').fadeIn();
            // Allso show upload button
            $('#upload').fadeIn();
        });
        
        // Capture New Photo
        document.getElementById("new").addEventListener("click", function() {
            $('#video').fadeIn('slow');
            //$('#canvas').fadeOut('slow');
            $('#ThumbResult').fadeOut(1);
            $('#snap').fadeIn(1);
            $('#new').hide();
            $('#upload').fadeOut(1);
        });
        
        // Upload image to sever 
        document.getElementById("upload").addEventListener("click", function(){
            var canvas_save     = document.getElementById("canvas_save");
            var context_save    = canvas_save.getContext("2d");
            var img             = document.getElementById("canvasThumbResult"),
                $img = $(img),
                imgW = img.width,
                imgH = img.height;
            
            var ratioY = imgH / $img.height(),
                ratioX = imgW / $img.width();
            
            var getX = $('#x').val() * ratioX,
                getY = $('#y').val() * ratioY,
                getWidth = $('#w').val() * ratioX,
                getHeight = $('#h').val() * ratioY;
            
            context_save.drawImage(img,getX,getY,getWidth,getHeight,0,0,270,330);
            var dataUrl = canvas_save.toDataURL();
            
            $('.avatar_benhnhan').html("<img class='avatar' title='Hình đại diện' src='" + dataUrl + "' alt='' style='width:100%;height:100%'/>");
            $('.hinhdaidienbenhnhan').val(dataUrl);
            $( '.frmdialog_camera' ).dialog('close');
            $('#video').fadeIn('slow');
            $('#canvas').fadeOut('slow');
            $('#snap').show();
            $('#new').hide();
            $('#upload').fadeOut(1);
            $('#ThumbResult').fadeOut(1);
        });
    }, false);