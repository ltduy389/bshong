//GET INFORMATION CARD BHYT
function getInformationCard(str){    
    var arr_set_info = [];
    var arr_info = str.split("|");
    if(arr_info.length < 11){
        arr_set_info['error'] = "Mã QR Code không đúng định dạng thẻ bảo hiểm!";
    }
    else{
		if(arr_info[0].length > 15)
			arr_set_info['sothe'] = arr_info[0].substr(0,15);
        else 
			arr_set_info['sothe']          =  arr_info[0];
        arr_set_info['hoten']          =  ConvertHexToString(arr_info[1]).toUpperCase();
        arr_set_info['ngaysinh']       =  arr_info[2];
        arr_set_info['gioitinh']       =  arr_info[3];
        arr_set_info['diachi']         =  ConvertHexToString(arr_info[4]);
        arr_set_info['manoidk']        =  arr_info[5];
        arr_set_info['ngaybd']         =  arr_info[6];
        arr_set_info['ngaykt']         =  arr_info[7];
        arr_set_info['ngaylap']        =  arr_info[8];
        arr_set_info['nguoithan']      =  arr_info[10];
        arr_set_info['thongtinkhac']   =  arr_info[9]     + "|" + 
										arr_info[10]    + "|" +
                                        arr_info[11]    + "|" + 
                                        arr_info[12]    + "|" + 
                                        arr_info[13];
										
	}
	return arr_set_info;
}

function getInformationCard(str){    
    var arr_set_info = [];
    var arr_info = str.split("|");
    if(arr_info.length < 11){
        arr_set_info['error'] = "Mã QR Code không đúng định dạng thẻ bảo hiểm!";
    }
    else{
		if(arr_info[0].length > 15)
			arr_set_info['sothe'] = arr_info[0].substr(0,15);
        else 
			arr_set_info['sothe']          =  arr_info[0];
        arr_set_info['hoten']          =  ConvertHexToString(arr_info[1]).toUpperCase();
        arr_set_info['ngaysinh']       =  arr_info[2];
        arr_set_info['gioitinh']       =  arr_info[3];
        arr_set_info['diachi']         =  ConvertHexToString(arr_info[4]);
        arr_set_info['manoidk']        =  arr_info[5];
        arr_set_info['ngaybd']         =  arr_info[6];
        arr_set_info['ngaykt']         =  arr_info[7];
        arr_set_info['ngaylap']        =  arr_info[8];
        arr_set_info['nguoithan']      =  arr_info[10];
        arr_set_info['thongtinkhac']   =  arr_info[9]     + "|" + 
										arr_info[10]    + "|" +
                                        arr_info[11]    + "|" + 
                                        arr_info[12]    + "|" + 
                                        arr_info[13];
										
	}
	return arr_set_info;
}


//VIEW INFORMATION CARD BHYT
function ViewInformationCard(str, show){
	var arr_set_info = getInformationCard(str);
	var result = "";
	var sothe = arr_set_info['sothe'];
	var noidk = arr_set_info['manoidk'];
	var arr_info = arr_set_info['ngaylap'];
	var ngaylap = 'Ngày ' + arr_info[0] + arr_info[1] + ' tháng ' + arr_info[3] + arr_info[4] + ' năm ' + arr_info[6] + arr_info[7] + arr_info[8] + arr_info[9];
	var gt = "";
	if(arr_set_info['gioitinh'] == 1)
		gt   =  "Nam";
	else gt  =  "Nữ";
	result = '<div id="BHYT" style="border: 2px solid #5F8BE4;width: 590px; background-color: #FFF;margin: 0px auto; padding: 0px; font-family: Times New Roman; font-size: 12pt;  background-image: url(../images/bacgroudBHYT_100.png); background-repeat: no-repeat; background-position: center; padding: 1px;">' +
				'<table style="width:100%; margin-right: 1px; border: 1px solid #5F8BE4;" cellspacing="5">' +
					'<tr>' +
						'<td rowspan="2" style="width: 65px;text-align: center;">' +
							'<img src="../images/logo_bhyt.png" style="width: 65px;cursor: pointer;" alt="logo BHYT" class="add_the_bhyt" title="Sử dụng thẻ BHYT liên tục">' +
						'</td>' +
						'<td style="text-align: center;" colspan="2" >' +
							'<label style="font-weight: bold;color: #195BB2;text-decoration: underline; font-size: 14pt">BẢO HIỂM XÃ HỘI VIỆT NAM</label><br>' +
							'<label style="font-weight: bold;color: #E82115; font-size: 15.5pt">THẺ BẢO HIỂM Y TẾ</label>' +
						'</td>' +
					'</tr>' +
					'<tr> ' +
						'<td style="text-align: center; font-size: 12pt;" colspan="2">' +
							'<b>Số:&nbsp;&nbsp;' +
								'<label name="kytu_12" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + sothe[0] + sothe[1] + '</label>' +
								'<label name="kytu_3" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + sothe[2] + '</label>' +
								'<label name="kytu_45" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + sothe[3] + sothe[4] + '</label>' +
								'<label name="kytu_67" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + sothe[5] + sothe[6] + '</label>' +
								'<label name="kytu_890" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + sothe[7] + sothe[8] + sothe[9] + '</label>' +
								'<label name="5_kytu_cuoi" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + sothe[10] + sothe[11] + sothe[12] + sothe[13] + sothe[14] + '</label>' +
								'&nbsp;-&nbsp;<label name="2_kytu_bv" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + noidk[0] + noidk[1] + '</label>' +
								'<label name="3_kytu_bv" style="border: 1px #000 solid; padding: 1px 7px; margin: 1px;">' + noidk[5] + noidk[6] + noidk[7] + '</label>' +
							'</b>' +
						'</td>' +            
					'</tr>' +
					'<tr>' +
						'<td rowspan="5" style="width: 100px; vertical-align: top;">' +
							'<div style="width: 90px;height: 105px;padding: 2px; margin-top: 5px; border: 1px dotted #000;text-align: center;"></div>' +
						'</td>' +
						'<td colspan="2"><label>Họ và tên: ' + arr_set_info['hoten'] + '</label></td>' +
					'</tr>' +
					'<tr>' +
						'<td colspan="2">' +
							'<label>Ngày sinh: ' + arr_set_info['ngaysinh'] + '</label>' +
							'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' +
							'<label>Giới tính: ' + gt + '</label>' +
							'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' +
							//'<label>K1</label>' +
						'</td>' +
					'</tr>' +
					'<tr>' +
						'<td colspan="2">' +
							'<label>Địa chỉ: ' + arr_set_info['diachi'] + '</label>' +
						'</td>' +
					'</tr>' +
					'<tr>' +
						'<td colspan="2">' +
							'<label>Nơi ĐK KCB BĐ: ' + getNoiDK_KCB_BD(noidk).responseText + ' (Mã: ' + arr_set_info['manoidk'] + ')</label>' +
						'</td>' +
					'</tr>' +
					'<tr>' +
						'<td colspan="2">' +
							'<label>Thời hạn sử dụng: từ ' + arr_set_info['ngaybd'] + ' đến ' + arr_set_info['ngaykt'] + '</label>' +
						'</td>' +
					'</tr>' +
					'<tr>' +
						//'<td colspan="1" style="height: 50px;"></td>' + 
						'<td colspan="3">' + 
							'<div style="height: 110px; width: 150px; text-align: center; float:left;">' +
								'<div id="QRCODE" style=" height: 100px; width: 100px; margin: 0px auto; text-align: center;"></div>' +										
							'</div>' +
							'<div style="height: 100px; border:0px #FF0 solid; float:right; margin: 0px auto; text-align: center;">' +
							ngaylap +
							'</div>' +
						'</td>' +

					'</tr>' +
				'</table>' +
				//'<audio src="../data/sound/beep.wav" controls autoplay style="display: none;"></audio>' +
			'</div>';
	$(show).html(result);
	jQuery('#QRCODE').qrcode(str);
}


function getInformation(str){
	var QR = getInformationCard(str);
        
	var sothe = QR['sothe'];
	
	if(sothe.length > 15)
	{
		sothe = sothe.substr(0,15);
	}
	
	var noidk = QR['manoidk'];
	
        if(QR['diachi'] == '') {$(".chk_CoQuan_BHYT").prop('checked', false);$(".lbCoQuan_BHYT").css('text-decoration','line-through');}
        else if(QR['diachi'] != '') {$(".chk_CoQuan_BHYT").prop('checked', true);$(".lbCoQuan_BHYT").css('text-decoration','none');}
        
		//alert(QR['hoten']);
		//$("#NoiLamViec").val(QR['hoten']);//document.write(QR['hoten']);
		$("#hoten").val(QR['hoten'].trim()).trigger("change");
        if(QR['nguoithan'] != '-')
            $("#NguoiThan").val(ConvertHexToString(QR['nguoithan']).toUpperCase());
	if(QR['gioitinh'] == 1){
		$("#GioiTinh").val('1').trigger("chosen:updated");
	}
	else $("#GioiTinh").val('2').trigger("chosen:updated");
	$("#GioiTinh").trigger("change");
	if(QR['ngaysinh'].length == 10){
		$("#Ngay").val(QR['ngaysinh'][0] + QR['ngaysinh'][1]);
		$("#Thang").val(QR['ngaysinh'][3] + QR['ngaysinh'][4]);
		$("#Nam").val(QR['ngaysinh'][6] + QR['ngaysinh'][7] + QR['ngaysinh'][8] + QR['ngaysinh'][9]).trigger('change');
	}
	else if(QR['ngaysinh'].length == 7){
		$("#Thang").val(QR['ngaysinh'][0] + QR['ngaysinh'][1]);
		$("#Nam").val(QR['ngaysinh'][3] + QR['ngaysinh'][4] + QR['ngaysinh'][5] + QR['ngaysinh'][6]).trigger('change');
	}
	else if(QR['ngaysinh'].length == 4){
		$("#Nam").val(QR['ngaysinh'][0] + QR['ngaysinh'][1] + QR['ngaysinh'][2] + QR['ngaysinh'][3]).trigger('change');
	}
	
	$("#the1_bhyt_kytu_12").val(sothe[0] + sothe[1]);
	$("#the1_bhyt_kytu_3").val(sothe[2]);
	$("#the1_bhyt_kytu_45").val(sothe[3] + sothe[4]);
	$("#the1_bhyt_kytu_67").val(sothe[5] + sothe[6]);
	$("#the1_bhyt_kytu_890").val(sothe[7] + sothe[8] + sothe[9]);
	$("#the1_bhyt_5_kytu_cuoi").val(sothe[10] + sothe[11] + sothe[12] + sothe[13] + sothe[14]);
	$("#the1_bhyt_2_kytu_bv").val(noidk[0] + noidk[1]);
	$("#the1_bhyt_3_kytu_bv").val(noidk[5] + noidk[6] + noidk[7]);$("#the1_bhyt_3_kytu_bv").trigger("keyup");
	$("#the1_bhyt_kytu_k").val('');
	$("#the1_NgayThamGia").val(QR['ngaybd']);
	$("#the1_HanSuDung").val(QR['ngaykt']);
	$("#the1_NgayBHYT05Nam").val('');
	var matt = sothe[3] + sothe[4];
	var maqh = sothe[5] + sothe[6];
	
	$("#TinhThanh_CMND").val(matt).trigger("chosen:updated");$("#TinhThanh_CMND").trigger('change');
	
	
	var diachi = QR['diachi'].split(",");
	if(diachi.length == 1) diachi = QR['diachi'].split("-");
	
	var type = "";
	var	value = diachi[n];
	var level = "TT";
	var	ID_cha = "";
	var mapx = "";
	type = "STT";
	value = maqh;
	level = "QH";
	ID_cha = matt;
	var maqh_full = getDiaChi(type, value, level, ID_cha).responseText;
	//$("#Quan_CMND").val(maqh_full).trigger("chosen:updated");
        //$("#Quan_CMND").trigger('change');
        $.ajax({
            type: "POST",
            url: 'LayDanhSachQuan.php',
            data: {id: matt,pos:'CMND',maqh:maqh_full},
            success: function(result){
                $("#Quan_CMND").html(result).trigger("chosen:updated");$("#Quan_CMND").trigger('change');
                if($('#chkDiaChiBHYT').is(':checked'))
                {
                    $("#Quan_BHYT").val(maqh_full).trigger("chosen:updated");
                    $("#Quan_BHYT").trigger("change");
                }
            } 
        });
	
	var gt_lay = -1;
	var n = 0;
	if(diachi.length > 1){
		while(n < diachi.length){
			if(mapx == ""){
				type = "";
				value = diachi[n];
				level = "PX";
				ID_cha = maqh_full;
				mapx = getDiaChi(type, value, level, ID_cha).responseText;
				gt_lay = n;
				n++;				
				if(mapx == "NULL"){ mapx = ""; gt_lay = -1;}
				else{ break;}
				
			}else break;
		}
	}
	if(mapx != ""){
            //$("#PhuongXa_CMND").trigger("chosen:updated");$("#PhuongXa_CMND").val(mapx).trigger('change');
            $.ajax({
                type: "POST",
                url: 'LayDanhSachPhuongXa.php',
                data: {id: maqh_full,pos:'CMND',mapx:mapx},
                success: function(result){
                    $("#PhuongXa_CMND").html(result).trigger("chosen:updated");
                    if($('#chkDiaChiBHYT').is(':checked'))
                    {
                        $("#PhuongXa_BHYT").html(result).trigger("chosen:updated");
                        $("#PhuongXa_BHYT").val(mapx).trigger("chosen:updated");
                        $("#PhuongXa_BHYT").trigger("change");

                    }
                } 
            });
            if(gt_lay > 0){
                    $("#ThonPho_CMND").val(diachi[gt_lay - 1]).trigger('keyup');
                    //jAlert(diachi[gt_lay - 1]);
            }
	}
	else{ 
		//$(".CoQuan_BHYT").val(QR['diachi']).trigger('keyup');
		//jAlert(QR['diachi']);
	}//jAlert('TT: ' + matt + " - QH: " + maqh_full + " - PX: " + mapx);
	$(".CoQuan_BHYT").val(QR['diachi']).trigger('keyup');
}

//IS VALUE
function isValue(chr){
	if(chr == '?') return 'AAF';
	else if(isNaN(parseInt(chr, 16))) return '  ';
	else return chr;
}

//STRING IS HEX
function isStringHex(str){
	var resuft = "";
	 for(var i = 0; i < str.length; i++){
		 resuft += isValue(str[i]);
	 }
	return resuft;
}

//CONVERT HEX TO STRING
function ConvertHexToString(str){ 
    var arr_dec = [];
    var resuft = "";
	str = isStringHex(str);
    for(var i = 0; i < str.length - 1; i += 2){ 
        var dec;
		try{
			dec = parseInt((str[i]+str[i+1]), 16);
			arr_dec.push(dec); 
		}catch(err){ i -= 1;jAlert(arr_dec.length) }
    }
	try { result = decodeUtf8(arr_dec); } catch(err){ result = ""; }
    return result;
}

//DECODEUTF8
function decodeUtf8(arr_dec) {
    var result = "";
    var i = 0;
    var c = 0;
    var c1 = 0;
    var c2 = 0;

    var data = new Uint8Array(arr_dec);
    if (data.length >= 3 && data[0] === 0xef && data[1] === 0xbb && data[2] === 0xbf) { i = 3; }

    while (i < data.length) {
        c = data[i];

        if (c < 128) {
            try { result += String.fromCharCode(c); } catch(err){ result += ""; }
			//result += String.fromCharCode(c);			
            i++;
        }
		else if (c > 191 && c < 224) {
            if( i+1 >= data.length ) {
                throw "UTF-8 Decode failed. Two byte character was truncated.";
            }
            c2 = data[i+1];
			try { result += String.fromCharCode( ((c&31)<<6) | (c2&63) ); } catch(err){ result += ""; }
            //result += String.fromCharCode( ((c&31)<<6) | (c2&63) );
            i += 2;
        } 
		else {
            if (i+2 >= data.length) {
                throw "UTF-8 Decode failed. Multi byte character was truncated.";
            }
            c2 = data[i+1];
            c3 = data[i+2];
			try { result += String.fromCharCode( ((c&15)<<12) | ((c2&63)<<6) | (c3&63) ); } catch(err){ result += ""; }
            //result += String.fromCharCode( ((c&15)<<12) | ((c2&63)<<6) | (c3&63) );
            i += 3;
        }
    }
    return result;
}

function getInformation_BHYT(str){
	var QR = getInformationCard(str);
        
	var sothe = QR['sothe'];
	
	if(sothe.length > 15)
	{
		sothe = sothe.substr(0,15);
	}
	
	if(QR['ngaysinh'].length == 10){
		$("#Ngay").val(QR['ngaysinh'][0] + QR['ngaysinh'][1]);
		$("#Thang").val(QR['ngaysinh'][3] + QR['ngaysinh'][4]);
		$("#Nam").val(QR['ngaysinh'][6] + QR['ngaysinh'][7] + QR['ngaysinh'][8] + QR['ngaysinh'][9]).trigger('change');
	}
	
	var noidk = QR['manoidk'];
	
    if(QR['diachi'] == '') {$(".chk_CoQuan_BHYT").prop('checked', false);$(".lbCoQuan_BHYT").css('text-decoration','line-through');}
    else if(QR['diachi'] != '') {$(".chk_CoQuan_BHYT").prop('checked', true);$(".lbCoQuan_BHYT").css('text-decoration','none');}
 
	$("#the1_bhyt_kytu_12").val(sothe[0] + sothe[1]);
	$("#the1_bhyt_kytu_3").val(sothe[2]);
	$("#the1_bhyt_kytu_45").val(sothe[3] + sothe[4]);
	$("#the1_bhyt_kytu_67").val(sothe[5] + sothe[6]);
	$("#the1_bhyt_kytu_890").val(sothe[7] + sothe[8] + sothe[9]);
	$("#the1_bhyt_5_kytu_cuoi").val(sothe[10] + sothe[11] + sothe[12] + sothe[13] + sothe[14]);
	$("#the1_bhyt_2_kytu_bv").val(noidk[0] + noidk[1]);
	$("#the1_bhyt_3_kytu_bv").val(noidk[5] + noidk[6] + noidk[7]);$("#the1_bhyt_3_kytu_bv").trigger("keyup");
	$("#the1_bhyt_kytu_k").val('');
	$("#the1_NgayThamGia").val(QR['ngaybd']);
	$("#the1_HanSuDung").val(QR['ngaykt']);
	$("#the1_NgayBHYT05Nam").val('');
}

//LẤY THÔNG TIN NƠI ĐĂNG KÝ KHÁM CHỮA BỆNH BAN ĐẦU
function getNoiDK_KCB_BD(noidk){   
   return $.ajax({
	  type: "POST",
	  url: 'laythongtinbenhvien_ajax.php',
	  dataType: "html",
	  data: {id1: noidk[0] + noidk[1], id2: noidk[5] + noidk[6] + noidk[7]},
	  async: !1,
	  error: function() {
		jAlert("Error occured")
	  }
   });
}

//LẤY THÔNG TIN ĐỊA CHỈ
function getDiaChi(type, value, level, ID_cha){   
   return $.ajax({
	  type: "POST",
	  url: 'QR_DC.php',
	  dataType: "html",
	  data: {_type:type, _value:value, _level:level, _ID_cha:ID_cha},
	  async: !1,
	  error: function() {
		jAlert("Error occured")
	  }
   });
}