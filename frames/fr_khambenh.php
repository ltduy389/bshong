<?php
ob_start();
session_start();

spl_autoload_register(function ($TenLop) {
	$file = '../classes/' . $TenLop . '.php';
	if (is_readable($file)) {
		require_once($file);
	} else
		trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
});
require_once('../function.php');
require_once '../classes/qvDataLaravels.php';
$dsdata = pkDmdichvu::all();

function doingaybang4($ngaydb)
{
	$arry1 = explode(' ', $ngaydb);
	$arry2 = explode('-', $arry1[0]);
	$arry3 = explode(':', $arry1[1]);
	return $arry2[0] . $arry2[1] . $arry2[2] . $arry3[0] . $arry3[1];
}

if (isset($_POST["_id"])) $id = $_POST["_id"]; else $id = "1000";
$benhnhan = new benhnhan();
$benhnhan->Set_id($id);
$dataBN = $benhnhan->LayDanhSach();

$thongtincoso = new thongtinphongkham();
$datacoso = $thongtincoso->LayDanhSach();
$tencoso = $datacoso[0]['tenphongkham'];
$diachicoso = $datacoso[0]['diachiphongkham'];
$tell = $datacoso[0]['tell'];
$icon = $datacoso[0]['icon'];
$tenbacsi = $datacoso[0]['tenbacsi'];


?>
<style>
    .checkbox-wrapper-28 {
        --size: 25px;
        position: relative;
    }

    .checkbox-wrapper-28 *,
    .checkbox-wrapper-28 *:before,
    .checkbox-wrapper-28 *:after {
        box-sizing: border-box;
    }

    .checkbox-wrapper-28 .promoted-input-checkbox {
        border: 0;
        clip: rect(0 0 0 0);
        height: 1px;
        margin: -1px;
        overflow: hidden;
        padding: 0;
        position: absolute;
        width: 1px;
    }

    .checkbox-wrapper-28 input:checked ~ svg {
        height: calc(var(--size) * 0.6);
        -webkit-animation: draw-checkbox-28 ease-in-out 0.2s forwards;
        animation: draw-checkbox-28 ease-in-out 0.2s forwards;
    }

    .checkbox-wrapper-28 label:active::after {
        background-color: #e6e6e6;
    }

    .checkbox-wrapper-28 label {
        color: #0080d3;
        line-height: var(--size);
        cursor: pointer;
        position: relative;
    }

    .checkbox-wrapper-28 label:after {
        content: "";
        height: var(--size);
        width: var(--size);
        margin-right: 8px;
        float: left;
        border: 2px solid #0080d3;
        border-radius: 3px;
        transition: 0.15s all ease-out;
    }

    .checkbox-wrapper-28 svg {
        stroke: #0080d3;
        stroke-width: 3px;
        height: 0;
        width: calc(var(--size) * 0.6);
        position: absolute;
        left: calc(var(--size) * 0.21);
        top: calc(var(--size) * 0.2);
        stroke-dasharray: 33;
    }

    @-webkit-keyframes draw-checkbox-28 {
        0% {
            stroke-dashoffset: 33;
        }
        100% {
            stroke-dashoffset: 0;
        }
    }

    @keyframes draw-checkbox-28 {
        0% {
            stroke-dashoffset: 33;
        }
        100% {
            stroke-dashoffset: 0;
        }
    }
</style>
<script type="text/javascript" src="./js/phieukham_namkhoa.js"></script>
<script>
    var tongtien = 0;
	var loaiphieukham = 'khamthai';
	function BenhNhan(){
		$.ajax({
			type: "POST",
			cache: false,
			url: "./actions/benhnhan_json.php",
			data: {_id:'<?php echo $id; ?>'},
			dataType: "json",
			success: function(json){
				$("#tiensubanthan").val(json.tiensubanthan);
				$("#tiensugiadinh").val(json.tiensugiadinh);
				$("#tiensubenh").val(json.tiensubenh);
				$("#diungvoithuoc").val(json.diungvoithuoc);
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}	
	function lichsushow(item){
		var tabs = ['phieukhamthai', 'phieukhamphu', 'phieukhamhiemmuon', 'phieukhamnamkhoa', 'donthuoc'];
		$.each(tabs, function(index, tab){
			var selected = item == 'tab_' + tab + '_lichsu';
			$('#tab_' + tab + '_lichsu').toggleClass('sitebar', selected).toggleClass('sitetabs', !selected);
			$('#div_' + tab + '_lichsu').toggle(selected);
		});
	}
		
		
    $(function () {

        $('#showlichsu').dialog({
            autoOpen: false,
            modal: true,
            width: '800'
        });
        $('#formmau_f').dialog({
            autoOpen: false,
            modal: true,
            width: '800'
        });
        $('#s_formmau_f').dialog({
            autoOpen: false,
            modal: true,
            width: '800'
        });		
        $('#showChonDichVu').dialog({
            autoOpen: false,
            modal: true,
            width: '800',
            height: '400',
            open: function (event, ui) {
                $('#tim_dich_vu').val('');
                dsHoSoThuTienFilter('');
                $('.checkboxdichvu').prop('checked', false);
            },
        });
		setTimeout(function(){ BenhNhan();loaddsmau() }, 1000);
		
        $('#s_tenmau').keyup(function (e) {
            if (e.keyCode == '13') {
				loadlismau();
            }
        })		
    })

    function anhien_form_kedon() {
		namKhoaNut();
		s_formmau_f
        if ($('#mahs').val() == '') {
            $('#ngaykham').css('background-color', '#A4A4A4');
            $('#ngaykham').attr('readonly', true);
            $('#loidan').css('background-color', '#A4A4A4');
            $('#loidan').attr('readonly', true);
            $('#ngaytaikham').css('background-color', '#A4A4A4');
            $('#ngaytaikham').attr('readonly', true);
            $('#chandoan').css('background-color', '#A4A4A4');
            $('#chandoan').attr('readonly', true);
            $('#lydokham').css('background-color', '#A4A4A4');
            $('#lydokham').attr('readonly', true);		
            $('#benhsu').css('background-color', '#A4A4A4');
            $('#benhsu').attr('readonly', true);
            $('#mach').css('background-color', '#A4A4A4');
            $('#mach').attr('readonly', true);	
            $('#nhiptho').css('background-color', '#A4A4A4');
            $('#nhiptho').attr('readonly', true);			
            $('#huyetap').css('background-color', '#A4A4A4');
            $('#huyetap').attr('readonly', true);		
            $('#nhietdo').css('background-color', '#A4A4A4');
            $('#nhietdo').attr('readonly', true);	
            $('#cannang').css('background-color', '#A4A4A4');
            $('#cannang').attr('readonly', true);	
            $('#chieucao').css('background-color', '#A4A4A4');
            $('#chieucao').attr('readonly', true);	
            $('#bmi').css('background-color', '#A4A4A4');
            $('#bmi').attr('readonly', true);				
            $('#tongtrang').css('background-color', '#A4A4A4');
            $('#tongtrang').attr('readonly', true);	
            $('#khamtoanthan').css('background-color', '#A4A4A4');
            $('#khamtoanthan').attr('readonly', true);		
            $('#khamphukhac').css('background-color', '#A4A4A4');
            $('#khamphukhac').attr('readonly', true);				
            $('#tim').css('background-color', '#A4A4A4');
            $('#tim').attr('readonly', true);	
            $('#phoi').css('background-color', '#A4A4A4');
            $('#phoi').attr('readonly', true);	
            $('#bung').css('background-color', '#A4A4A4');
            $('#bung').attr('readonly', true);	
            $('#becaotucung').css('background-color', '#A4A4A4');
            $('#becaotucung').attr('readonly', true);	
            $('#timthai').css('background-color', '#A4A4A4');
            $('#timthai').attr('readonly', true);	
            $('#cogo').css('background-color', '#A4A4A4');
            $('#cogo').attr('readonly', true);	
            $('#amho_thai').css('background-color', '#A4A4A4');
            $('#amho_thai').attr('readonly', true);	
            $('#amdao_thai').css('background-color', '#A4A4A4');
            $('#amdao_thai').attr('readonly', true);	
            $('#cotucung').css('background-color', '#A4A4A4');
            $('#cotucung').attr('readonly', true);	
            $('#ngoithai').css('background-color', '#A4A4A4');
            $('#ngoithai').attr('readonly', true);		
            $('#nuocoi').css('background-color', '#A4A4A4');
            $('#nuocoi').attr('readonly', true);	
            $('#phanphu').css('background-color', '#A4A4A4');
            $('#phanphu').attr('readonly', true);
            $('#tuicung').css('background-color', '#A4A4A4');
            $('#tuicung').attr('readonly', true);			
            $('#tucung').css('background-color', '#A4A4A4');
            $('#tucung').attr('readonly', true);			
            $('#khungchau').css('background-color', '#A4A4A4');
            $('#khungchau').attr('readonly', true);
            $('#yeutonguyco').css('background-color', '#A4A4A4');
            $('#yeutonguyco').attr('readonly', true);
            $('#toathuoc_thai').css('background-color', '#A4A4A4');
            $('#toathuoc_thai').attr('readonly', true);
            $('#hentaikhamthai').css('background-color', '#A4A4A4');
            $('#hentaikhamthai').attr('readonly', true);
            $('#dando').css('background-color', '#A4A4A4');
            $('#dando').attr('readonly', true);			
            $('#huongxutri_thai').css('background-color', '#A4A4A4');
            $('#huongxutri_thai').attr('readonly', true);		
            $('#chidinh_thai').css('background-color', '#A4A4A4');
            $('#chidinh_thai').attr('readonly', true);					
            $('#tuoithai').css('background-color', '#A4A4A4');
            $('#tuoithai').attr('readonly', true);				
            $('#ngaydusanh').css('background-color', '#A4A4A4');
            $('#ngaydusanh').attr('readonly', true);	
            $('#songaykedon').css('background-color', '#A4A4A4');
            $('#songaykedon').attr('readonly', true);
            $('#tenthuoc').css('background-color', '#A4A4A4');
            $('#tenthuoc').attr('readonly', true);
            $('#dvt').css('background-color', '#A4A4A4');
            $('#dvt').attr('readonly', true);
            $('#cachdungthuoc').css('background-color', '#A4A4A4');
            $('#cachdungthuoc').attr('readonly', true);
            $('#soluong').css('background-color', '#A4A4A4');
            $('#soluong').attr('readonly', true);
            $('#toathuocmau').css('background-color', '#A4A4A4');
            $("#toathuocmau").prop("disabled", true);
            $('#dongia').css('background-color', '#A4A4A4');
            //  $('#dongia').attr('readonly', true);
            $('#tongtien').css('background-color', '#A4A4A4');
            //$('#tongtien').attr('readonly', true);

            $('#btn_them_dich_vu').css('background-color', '#A4A4A4');
            $('#btn_them_dich_vu').css('background', '#A4A4A4');
            $('#btn_them_dich_vu').prop("disabled", true);

        } else {
			
            $('#ngaykham').css('background-color', '#FFFFFF');
            $('#ngaykham').attr('readonly', false);
            $('#loidan').css('background-color', '#FFFFFF');
            $('#loidan').attr('readonly', false);
            $('#ngaytaikham').css('background-color', '#FFFFFF');
            $('#ngaytaikham').attr('readonly', false);
            $('#chandoan').css('background-color', '#FFFFFF');
            $('#chandoan').attr('readonly', false);
            $('#lydokham').css('background-color', '#FFFFFF');
            $('#lydokham').attr('readonly', false);			
            $('#benhsu').css('background-color', '#FFFFFF');
            $('#benhsu').attr('readonly', false);		
            $('#mach').css('background-color', '#FFFFFF');
            $('#mach').attr('readonly', false);	
            $('#nhiptho').css('background-color', '#FFFFFF');
            $('#nhiptho').attr('readonly', false);				
            $('#huyetap').css('background-color', '#FFFFFF');
            $('#huyetap').attr('readonly', false);		
            $('#nhietdo').css('background-color', '#FFFFFF');
            $('#nhietdo').attr('readonly', false);	
            $('#cannang').css('background-color', '#FFFFFF');
            $('#cannang').attr('readonly', false);	
            $('#chieucao').css('background-color', '#FFFFFF');
            $('#chieucao').attr('readonly', false);	
            $('#bmi').css('background-color', '#FFFFFF');
            $('#bmi').attr('readonly', false);	
            $('#tongtrang').css('background-color', '#FFFFFF');
            $('#tongtrang').attr('readonly', false);	
            $('#khamtoanthan').css('background-color', '#FFFFFF');
            $('#khamtoanthan').attr('readonly', false);	
            $('#khamphukhac').css('background-color', '#FFFFFF');
            $('#khamphukhac').attr('readonly', false);				
            $('#tim').css('background-color', '#FFFFFF');
            $('#tim').attr('readonly', false);	
            $('#phoi').css('background-color', '#FFFFFF');
            $('#phoi').attr('readonly', false);	
            $('#bung').css('background-color', '#FFFFFF');
            $('#bung').attr('readonly', false);	
            $('#becaotucung').css('background-color', '#FFFFFF');
            $('#becaotucung').attr('readonly', false);	
            $('#timthai').css('background-color', '#FFFFFF');
            $('#timthai').attr('readonly', false);	
            $('#cogo').css('background-color', '#FFFFFF');
            $('#cogo').attr('readonly', false);	
            $('#amho_thai').css('background-color', '#FFFFFF');
            $('#amho_thai').attr('readonly', false);	
            $('#amdao_thai').css('background-color', '#FFFFFF');
            $('#amdao_thai').attr('readonly', false);	
            $('#cotucung').css('background-color', '#FFFFFF');
            $('#cotucung').attr('readonly', false);	
            $('#ngoithai').css('background-color', '#FFFFFF');
            $('#ngoithai').attr('readonly', false);		
            $('#nuocoi').css('background-color', '#FFFFFF');
            $('#nuocoi').attr('readonly', false);	
            $('#phanphu').css('background-color', '#FFFFFF');
            $('#phanphu').attr('readonly', false);		
            $('#tuicung').css('background-color', '#FFFFFF');
            $('#tuicung').attr('readonly', false);	
            $('#tucung').css('background-color', '#FFFFFF');
            $('#tucung').attr('readonly', false);					
            $('#khungchau').css('background-color', '#FFFFFF');
            $('#khungchau').attr('readonly', false);
            $('#yeutonguyco').css('background-color', '#FFFFFF');
            $('#yeutonguyco').attr('readonly', false);
            $('#toathuoc_thai').css('background-color', '#FFFFFF');
            $('#toathuoc_thai').attr('readonly', false);
            $('#hentaikhamthai').css('background-color', '#FFFFFF');
            $('#hentaikhamthai').attr('readonly', false);
            $('#dando').css('background-color', '#FFFFFF');
            $('#dando').attr('readonly', false);			
            $('#tuoithai').css('background-color', '#FFFFFF');
            $('#tuoithai').attr('readonly', false);				
            $('#ngaydusanh').css('background-color', '#FFFFFF');
            $('#ngaydusanh').attr('readonly', false);			
            $('#huongxutri_thai').css('background-color', '#FFFFFF');
            $('#huongxutri_thai').attr('readonly', false);		
            $('#chidinh_thai').css('background-color', '#FFFFFF');
            $('#chidinh_thai').attr('readonly', false);			
            $('#songaykedon').css('background-color', '#FFFFFF');
            $('#songaykedon').attr('readonly', false);
            $('#tenthuoc').css('background-color', '#FFFFFF');
            $('#tenthuoc').attr('readonly', false);
            $('#dvt').css('background-color', '#FFFFFF');
            $('#dvt').attr('readonly', false);
            $('#cachdungthuoc').css('background-color', '#FFFFFF');
            $('#cachdungthuoc').attr('readonly', false);
            $('#soluong').css('background-color', '#FFFFFF');
            $('#soluong').attr('readonly', false);
            $('#toathuocmau').css('background-color', '#FFFFFF');
            $("#toathuocmau").prop("disabled", false);
            $('#dongia').css('background-color', '#FFFFFF');
            // $('#dongia').attr('readonly', false);
            $('#tongtien').css('background-color', '#FFFFFF');
            // $('#tongtien').attr('readonly', false);

            $('#btn_them_dich_vu').css('background-color', '#74ad5a');
            $('#btn_them_dich_vu').css('background', 'linear-gradient(to bottom, #74ad5a 5%, #68a54b 100%)');
            $('#btn_them_dich_vu').prop('disabled', false);
        }
    }
	
	function lammoi(){
            $('#tongtrang').val('');
            $('#khamtoanthan').val('');
            $('#khamphukhac').val('');
            $('#tim').val('');
            $('#phoi').val('');
            $('#bung').val('');
            $('#becaotucung').val('');
            $('#timthai').val('');
            $('#cogo').val('');
            $('#amho_thai').val('');
            $('#amdao_thai').val('');        
            $('#cotucung').val('');         
            $('#ngoithai').val('');    
            $('#nuocoi').val('');	
			$('#phanphu').val('');	
			$('#tuicung').val('');	
			$('#tucung').val('');	
            $('#khungchau').val('');
            $('#yeutonguyco').val('');
            $('#toathuoc_thai').val('');
            $('#hentaikhamthai').val('');
            $('#dando').val('');
            $('#tuoithai').val('');	
            $('#ngaydusanh').val('');
            $('#chidinh_thai').val('');
            $('#huongxutri_thai').val('');
	}

    function anhien_form_button() {
		namKhoaNut();
		var chuacohoso = $('#mahs').val() == '';
		$('#btSavephieukhamhiemmuon, #btSaveVaInphieukhamhiemmuon')
			.prop('disabled', chuacohoso).toggleClass('btDis', chuacohoso).toggleClass('btAction', !chuacohoso);
		$('#btlammoiphieukhamhiemmuon')
			.prop('disabled', chuacohoso).toggleClass('btDis', chuacohoso).toggleClass('btTimkiem', !chuacohoso);
        if ($('#mahs').val() == '') {
            $("#btSaveDonThuocMoi").removeClass("btAction").addClass("btDis");
            $("#btSaveDonThuocMoi").prop("disabled", true);
            $("#btSaveVaInDonThuocMoi").removeClass("btAction").addClass("btDis");
            $("#btSaveVaInDonThuocMoi").prop("disabled", true);
            $("#btinchidinh").removeClass("btAction").addClass("btDis");
            $("#btinchidinh").prop("disabled", true);			
			
			
            $("#btSavephieukhamthai").removeClass("btAction").addClass("btDis");
            $("#btSavephieukhamthai").prop("disabled", true);
            $("#btSaveVaInphieukhamthai").removeClass("btAction").addClass("btDis");
            $("#btSaveVaInphieukhamthai").prop("disabled", true);			
            $("#btlammoiphieukhamthai").removeClass("btTimkiem").addClass("btDis");
            $("#btlammoiphieukhamthai").prop("disabled", true);	

            $("#btSavephieukhamphu").removeClass("btAction").addClass("btDis");
            $("#btSavephieukhamphu").prop("disabled", true);
            $("#btSaveVaInphieukhamphu").removeClass("btAction").addClass("btDis");
            $("#btSaveVaInphieukhamphu").prop("disabled", true);	
            $("#btlammoiphieukhamphu").removeClass("btTimkiem").addClass("btDis");
            $("#btlammoiphieukhamphu").prop("disabled", true);			
				
            $("#btHuyDonThuocMoi").removeClass("btAction").addClass("btDis");
            $("#btHuyDonThuocMoi").prop("disabled", true);
            $("#btHuyHoSoMoi").removeClass("btAction").addClass("btDis");
            $("#btHuyHoSoMoi").prop("disabled", true);
            $("#btTaoHoSoMoi").removeClass("btDis").addClass("btAction");
            $("#btTaoHoSoMoi").prop("disabled", false);
            $("#btChinhSua").removeClass("btDis").addClass("btAction");
            $("#btChinhSua").prop("disabled", false);

			
        } else {
            $("#btSaveDonThuocMoi").removeClass("btDis").addClass("btAction");
            $("#btSaveDonThuocMoi").prop("disabled", false);
            $("#btSaveVaInDonThuocMoi").removeClass("btDis").addClass("btAction");
            $("#btSaveVaInDonThuocMoi").prop("disabled", false);
            $("#btinchidinh").removeClass("btDis").addClass("btAction");
            $("#btinchidinh").prop("disabled", false);
			
            $("#btSavephieukhamthai").removeClass("btDis").addClass("btAction");
            $("#btSavephieukhamthai").prop("disabled", false);
            $("#btSaveVaInphieukhamthai").removeClass("btDis").addClass("btAction");
            $("#btSaveVaInphieukhamthai").prop("disabled", false);			
            $("#btlammoiphieukhamthai").removeClass("btDis").addClass("btTimkiem");
            $("#btlammoiphieukhamthai").prop("disabled", false);				

            $("#btSavephieukhamphu").removeClass("btDis").addClass("btAction");
            $("#btSavephieukhamphu").prop("disabled", false);
            $("#btSaveVaInphieukhamphu").removeClass("btDis").addClass("btAction");
            $("#btSaveVaInphieukhamphu").prop("disabled", false);		
            $("#btlammoiphieukhamphu").removeClass("btDis").addClass("btTimkiem");
            $("#btlammoiphieukhamphu").prop("disabled", false);	
	
            $("#btHuyDonThuocMoi").removeClass("btDis").addClass("btTimkiem");
            $("#btHuyDonThuocMoi").prop("disabled", false);
            $("#btHuyHoSoMoi").removeClass("btDis").addClass("btHuy");
            $("#btHuyHoSoMoi").prop("disabled", false);
            $("#btTaoHoSoMoi").removeClass("btDis").addClass("btDis");
            $("#btTaoHoSoMoi").prop("disabled", true);
            $("#btChinhSua").removeClass("btDis").addClass("btDis");
            $("#btChinhSua").prop("disabled", true);

        }

    }

    //Xem chi tiết
    function XemChiTietHoSo(mahs) {
        $.ajax({
            type: "GET",
            url: "./frames/fr_lichsukham.php",
            data: {mahs: mahs},
            success: function (data) {

                $('#showlichsu').html(data);
                $('#showlichsu').dialog('open');

            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });

    }


    function clear_form() {
        $('#loidan').val('');
        $('#chandoan').val('');
        $('#tenthuoc').val('');
        $('#dvt').val('');
        $('#cachdungthuoc').val('');
        $('#soluong').val('');
        $('#toathuocmau').val('');
    }

    //Tạo mới đơn thuốc//
    function ThemMoiHoSoMoi() {
		namKhoaMoi();
        $("#mahs").val("");
        $('#ngaykham').val("<?php echo date('d/m/Y') ?>");
        $('#ngaytaikham').val("<?php echo date('d/m/Y', strtotime('+7 day ', strtotime(date('Y-m-d')))); ?>");
        $.ajax({
            type: "POST",
            url: "./actions/hoso_capnhat.php",
            data: {
                _mahs: $("#mahs").val(),
                _mabn: $("#mabn").val(),
                _ngaykham: $('#ngaykham').val(),
                _mabs: $("#mauser").val(),
                _songayuong: $("#songaykedon").val(),
                _loidan: $("#loidan").val(),
                _chandoan: $("#chandoan").val(),
                _ngaytaikham: $("#ngaytaikham").val()
            },
            success: function (data) { //jAlert(data);
                if (data == "ERROR") {
                    $('#text_loading_save_2018').html('Thêm mới không thành công!');
                    $('#loading_save_2018').fadeIn(1);
                    $('#loading_save_2018').fadeOut(2000);
                } else {
                    $("#mahs").val(data.trim());
					if (loaiphieukham === 'khamnamkhoa') namKhoaTai();
                    anhien_form_button();
                    anhien_form_kedon();
                    LayDanhSachLichSuBenh();
                    LayDanhSachKeDon();
                }
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }

    //Tạo mới đơn thuốc//
    function SaveHoSoMoi(inl, onSaved) {
        return $.ajax({
            type: "POST",
            url: "./actions/hoso_capnhat.php",
            data: {
                _mahs: $("#mahs").val(),
                _mabn: $("#mabn").val(),
                _ngaykham: $('#ngaykham').val(),
                _mabs: $("#mauser").val(),
                _songayuong: $("#songaykedon").val(),
                _loidan: $("#loidan").val(),
                _chandoan: $("#chandoan").val(),
                _ngaytaikham: $("#ngaytaikham").val(),
                _tiensubenh: $("#tiensubenh").val(),
                _tiensugiadinh: $("#tiensugiadinh").val(),
                _tiensubanthan: $("#tiensubanthan").val(),
                _lydokham: $("#lydokham").val(),
                _benhsu: $("#benhsu").val(),
                _mach: $("#mach").val(),
                _nhiptho: $("#nhiptho").val(),
                _nhietdo: $("#nhietdo").val(),
                _huyetap: $("#huyetap").val(),
                _cannang: $("#cannang").val(),
                _chieucao: $("#chieucao").val(),
                _bmi: $("#bmi").val(),
                _tongtien: tongtien,
                _tinhtrang: '1',
                _diungvoithuoc: $("#diungvoithuoc").val(),
            },
            success: function (data) { //jAlert(data);
				data = $.trim(data);
                if (data == "" || data == "ERROR" || data == "ERROR_ADD" || data == "ERROR_UPDATE") {
                    $('#text_loading_save_2018').html('Lưu không thành công!');
                    $('#loading_save_2018').fadeIn(1);
                    $('#loading_save_2018').fadeOut(2000);

                } else {
					if (typeof onSaved === 'function') {
						onSaved();
						return;
					}
                    if (inl != '1') {
                        $('#text_loading_save_2018').html('Lưu thành công!');
                        $('#loading_save_2018').fadeIn(1);
                        $('#loading_save_2018').fadeOut(2000);
                        anhien_form_button();
                        anhien_form_kedon();
                        LayDanhSachLichSuBenh();
                    } else {
                        var path = './frames/In_donthuoc.php?mahs=' + $("#mahs").val();
                        window.open(path, 'mywindow', 'width=800,height=800');
                        //close();
                        anhien_form_button();
                        anhien_form_kedon();
                        LayDanhSachLichSuBenh();
                    }
                }
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }

	function luukhamthai(loai,inh){
	   if (loai === 'khamnamkhoa') { luuNamKhoa(inh); return; }
	   if (namKhoa.saved === $('#mahs').val() && namKhoa.saved) {
		   jAlert('Hồ sơ này đã có phiếu nam khoa. Vui lòng tạo hồ sơ mới cho loại phiếu khác.');
		   return;
	   }
	   if ($('#mahs').val() == '') {
		   jAlert('Vui lòng tạo phiếu khám trước!');
		   return false;
	   }
	   SaveHoSoMoi(0, function(){
       $.ajax({
            type: "POST",
            url: "./actions/hoso_capnhat_phieukham.php",
            data: {
                _mahs: $("#mahs").val(),
				_loai: loai,
				_tuicung: $('#tuicung').val(),
				_becaotucung: $('#becaotucung').val(),
				_timthai1: $('#timthai').val(),
				_cogo: $('#cogo').val(),
				_tongtrang: $('#tongtrang').val(),
				_khamphukhac: $('#khamphukhac').val(),
				_khamtoanthan: $('#khamtoanthan').val(),
				_tim: $('#tim').val(),
				_phoi: $('#phoi').val(),
				_bung: $('#bung').val(),
				_amho: $('#amho_thai').val(),
				_amdao: $('#amdao_thai').val(),
				_cotucung: $('#cotucung').val(),
				_ngoithai: $('#ngoithai').val(),
				_oi: $('#nuocoi').val(),
				_phanphu: $('#phanphu').val(),
				_tuicung: $('#tuicung').val(),
				_tucung: $('#tucung').val(),
				_khungchau: $('#khungchau').val(),
				_yeutonguyco: $('#yeutonguyco').val(),
				_huongxutri: $('#huongxutri_thai').val(),
				_toathuoc: $('#toathuoc_thai').val(),
				_chidinh: $('#chidinh_thai').val(),
				_taikham: $('#hentaikhamthai').val(),
				_dando: $('#dando').val(),
				_tuoithai: $('#tuoithai').val(),
				_ngaydusanh: $('#ngaydusanh').val(),
            },
            success: function (data) {
					if ($.trim(data) != 'true') {
						jAlert('Lưu phiếu khám không thành công!');
						return;
					}
					$('#text_loading_save_2018').html('Lưu thành công!');
					$('#loading_save_2018').fadeIn(1).fadeOut(2000);
					anhien_form_button();
					anhien_form_kedon();
					LayDanhSachLichSuBenh();
					if(loai=='khamthai' && inh == 1){			
									var path = './frames/phieukhamthai_Inketqua_leo.php?mahs=' + $("#mahs").val();
									window.open(path, 'mywindow', 'width=800,height=800');
					}else if(loai=='khamphu' && inh == 1){
						var path = './frames/phieukhamphukhoai_Inketqua_leo.php?mahs=' + $("#mahs").val();
						window.open(path, 'mywindow', 'width=800,height=800');						
					}else if(loai=='khamhiemmuon' && inh == 1){
						var path = './frames/phieukhamhiemmuon_Inketqua_leo.php?mahs=' + $("#mahs").val();
						window.open(path, 'mywindow', 'width=800,height=800');
					}
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
	   });
	   });
	}

	function moformmau(){
		$('#tenmau').val('');
		$('#formmau_f').dialog('open');
	}
	function loaddsmau(maMau){
	   var loaiMau = loaiphieukham;
       $.ajax({
            type: "POST",
            url: "./actions/Laydsmau.php",
            data: {_loai: loaiMau},
            success: function (result) {
				if ((loaiMau === 'khamnamkhoa') !== (loaiphieukham === 'khamnamkhoa')) return;
				$('#formmau').html(result);
				if (maMau) $('#formmau').val(maMau);
				}
            });
	}	
	
	function molisformmau(){
		loadlismau();
		$('#s_formmau_f').dialog('open');
	};
	
	function loadlismau(){
	   var loaiMau = loaiphieukham;
       $.ajax({
            type: "POST",
            url: "./actions/Laylistmau.php",
            data: {_tenmau:$('#s_tenmau').val(), _loai: loaiMau},
            success: function (result) {
				if ((loaiMau === 'khamnamkhoa') !== (loaiphieukham === 'khamnamkhoa')) return;
				$('#fr_dmformmau').html(result);
			}
          });		
	}
	
	function Luumau(){
	   if (loaiphieukham === 'khamnamkhoa') { namKhoaLuuMau(); return; }
	   if($("#tenmau").val() == ''){
		   jAlert('Tên mẫu không được bỏ trống');
		   return false;
	   }
       $.ajax({
            type: "POST",
            url: "./actions/hoso_capnhat_phieukham_mau.php",
            data: {
                _tenmau: $("#tenmau").val(),
                _mahs: $("#mahs").val(),
				_loai: loaiphieukham,
				_tuicung: $('#tuicung').val(),
				_becaotucung: $('#becaotucung').val(),
				_timthai1: $('#timthai').val(),
				_cogo: $('#cogo').val(),
				_tongtrang: $('#tongtrang').val(),
				_khamphukhac: $('#khamphukhac').val(),
				_khamtoanthan: $('#khamtoanthan').val(),
				_tim: $('#tim').val(),
				_phoi: $('#phoi').val(),
				_bung: $('#bung').val(),
				_amho: $('#amho_thai').val(),
				_amdao: $('#amdao_thai').val(),
				_cotucung: $('#cotucung').val(),
				_ngoithai: $('#ngoithai').val(),
				_oi: $('#nuocoi').val(),
				_phanphu: $('#phanphu').val(),
				_tuicung: $('#tuicung').val(),
				_tucung: $('#tucung').val(),
				_khungchau: $('#khungchau').val(),
				_yeutonguyco: $('#yeutonguyco').val(),
				_huongxutri: $('#huongxutri_thai').val(),
				_toathuoc: $('#toathuoc_thai').val(),
				_chidinh: $('#chidinh_thai').val(),
				_taikham: $('#hentaikhamthai').val(),
				_dando: $('#dando').val(),
				_tuoithai: $('#tuoithai').val(),
				_ngaydusanh: $('#ngaydusanh').val(),
                _loidan: $("#loidan").val(),
                _chandoan: $("#chandoan").val(),
                _ngaytaikham: $("#ngaytaikham").val(),
                _tiensubenh: $("#tiensubenh").val(),
                _tiensugiadinh: $("#tiensugiadinh").val(),
                _tiensubanthan: $("#tiensubanthan").val(),
                _lydokham: $("#lydokham").val(),
                _benhsu: $("#benhsu").val(),
                _mach: $("#mach").val(),
                _nhiptho: $("#nhiptho").val(),
                _nhietdo: $("#nhietdo").val(),
                _huyetap: $("#huyetap").val(),
                _cannang: $("#cannang").val(),
                _chieucao: $("#chieucao").val(),
                _bmi: $("#bmi").val(),
                _diungvoithuoc: $("#diungvoithuoc").val(),				
            },
            success: function (data) {
				if ($.trim(data) != 'true') {
					jAlert('Lưu mẫu không thành công!');
					return;
				}
				$('#formmau_f').dialog('close');
				setTimeout(function(){loaddsmau() }, 100);
			}
	   })
	}
	
	function checktontaiphieukham(){
		if ($('#mahs').val() == ''){
			jAlert('Vui lòng tạo phiếu khám trước!');
			return false;
		}
	}
	
	function Laymauchitiet(){
		if ($('#formmau').val() == '') return;
		var loaiMau = loaiphieukham;
		var mahsHienTai = $('#mahs').val();
		   $.ajax({
				type: "POST",
				url: "./actions/phieukham_mau_json.php",
				cache: false,
				data: {_mahs: $('#formmau').val(), _loai: loaiMau},
				dataType: "json",				
				success: function (json) {
					if (loaiMau !== loaiphieukham || mahsHienTai !== $('#mahs').val()) return;
					if (loaiMau === 'khamnamkhoa') {
						if (!json || !json.ok) { jAlert(json && json.message ? json.message : 'Không thể lấy phiếu mẫu nam khoa.'); return; }
						namKhoaApDungMau(json.data);
						return;
					}
					if (!json) return;
					$('#tuicung').val(json.tuicung);
					$('#becaotucung').val(json.becaotucung);
					$('#timthai').val(json.timthai1);
					$('#cogo').val(json.cogo);
					$('#tongtrang').val(json.tongtrang);
					$('#khamphukhac').val(json.khamphukhac);
					$('#khamtoanthan').val(json.khamtoanthan);
					$('#tim').val(json.tim);
					$('#phoi').val(json.phoi);
					$('#bung').val(json.bung);
					$('#amho_thai').val(json.amho);
					$('#amdao_thai').val(json.amdao);
					$('#cotucung').val(json.cotucung);
					$('#ngoithai').val(json.ngoithai);
					$('#nuocoi').val(json.oi);
					$('#phanphu').val(json.phanphu);
					$('#tucung').val(json.tucung);
					$('#khungchau').val(json.khungchau);
					$('#yeutonguyco').val(json.yeutonguyco);
					$('#huongxutri_thai').val(json.huongxutri);
					$('#toathuoc_thai').val(json.toathuoc);
					$('#chidinh_thai').val(json.chidinh);
					$('#hentaikhamthai').val(json.taikham);
					$('#dando').val(json.dando);
					$('#tuoithai').val(json.tuoithai);
					$('#ngaydusanh').val(json.ngaydusanh);
					$("#loidan").val(json.loidan);
					$("#chandoan").val(json.chandoan);
					$("#lydokham").val(json.lydokham);
					$("#benhsu").val(json.benhsu);
					$("#mach").val(json.mach);
					$("#nhiptho").val(json.nhiptho);
					$("#nhietdo").val(json.nhietdo);
					$("#huyetap").val(json.huyetap);
					$("#cannang").val(json.cannang);
					$("#chieucao").val(json.chieucao);
					$("#bmi").val(json.bmi);

				}
		   })
		}

	function Layphieukhamchitiet(_mahs){
		   $.ajax({
				type: "POST",
				url: "./actions/loaphieukham_chitiet.php",
				cache: false,
				data: {_mahs: _mahs},
				dataType: "json",				
				success: function (json) {
					if (!json || !json.mahs) { jAlert('Không thể nạp phiếu khám. Vui lòng kiểm tra hồ sơ và phiên đăng nhập.'); return; }
					$('#mahs').val(_mahs);
					if (json.loai === 'khamnamkhoa') {
						namKhoaNap(json);
						$('#tab_phieukhamnamkhoa').click();
						anhien_form_button(); anhien_form_kedon();
						$('#showlichsu').dialog('close');
						return;
					}
					$('#tuicung').val(json.tuicung);
					$('#becaotucung').val(json.becaotucung);
					$('#timthai').val(json.timthai1);
					$('#cogo').val(json.cogo);
					$('#tongtrang').val(json.tongtrang);
					$('#khamphukhac').val(json.khamphukhac);
					$('#khamtoanthan').val(json.khamtoanthan);
					$('#tim').val(json.tim);
					$('#phoi').val(json.phoi);
					$('#bung').val(json.bung);
					$('#amho_thai').val(json.amho);
					$('#amdao_thai').val(json.amdao);
					$('#cotucung').val(json.cotucung);
					$('#ngoithai').val(json.ngoithai);
					$('#nuocoi').val(json.oi);
					$('#phanphu').val(json.phanphu);					
					$('#tucung').val(json.tucung);
					$('#khungchau').val(json.khungchau);
					$('#yeutonguyco').val(json.yeutonguyco);
					$('#huongxutri_thai').val(json.huongxutri);
					$('#toathuoc_thai').val(json.toathuoc);
					$('#chidinh_thai').val(json.chidinh);
					$('#hentaikhamthai').val(json.taikham);
					$('#dando').val(json.dando);
					$('#tuoithai').val(json.tuoithai);
					$('#ngaydusanh').val(json.ngaydusanh);
					$("#loidan").val(json.loidan);
					$("#chandoan").val(json.chandoan);
					$("#lydokham").val(json.lydokham);
					$("#benhsu").val(json.benhsu);
					$("#mach").val(json.mach);
					$("#nhiptho").val(json.nhiptho);
					$("#nhietdo").val(json.nhietdo);
					$("#huyetap").val(json.huyetap);
					$("#cannang").val(json.cannang);
					$("#chieucao").val(json.chieucao);
					$("#bmi").val(json.bmi);
					$("#ngaytaikham").val(json.ngaytaikham);
					$("#ngaykham").val(json.ngaykham);
					$("#tiensubenh").val(json.tiensubenh);
					$("#tiensugiadinh").val(json.tiensugiadinh);
					$("#tiensubanthan").val(json.tiensubanthan);
					if(json.loai == 'khamthai'){
						$('#tab_phieukhamthai').click();
						anhien_form_button();
						anhien_form_kedon();
						$('#showlichsu').dialog('close');						
					}
					
					if(json.loai == 'khamphu'){
						$('#tab_phieukhamphu').click();
						anhien_form_button();
						anhien_form_kedon();
						$('#showlichsu').dialog('close');						
					}
					if(json.loai == 'khamhiemmuon'){
						$('#tab_phieukhamhiemmuon').click();
						anhien_form_button();
						anhien_form_kedon();
						$('#showlichsu').dialog('close');
					}
				}
		   })
		}
	
    //Lấy danh sách Đơn Thuốc//
    function LayDanhSachKeDon() {
        $.ajax({
            type: "POST",
            url: "./frames/dsDonThuoc.php",
            data: {_mahs: $('#mahs').val()},
            success: function (result) {
                $('#dsDonThuoc').html(result);
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            },
            complete: function (d) {
                tinh_tong_tien_phat_sinh();
            }

        });
    }

    //Lấy danh sách Đơn Thuốc//
    function LayDanhSachLichSuBenh() {
        $.ajax({
            type: "POST",
            url: "./frames/dsHoSo.php",
            data: {_mabn: $('#mabn').val()},
            success: function (result) {
                $('.table_lichsu').html(result);
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }

    //Xóa Thuốc//
    function XoaThuocTrongDonThuoc(madt, tenthuoc, mahs) {
        if ($('#tenthuoc').attr('readonly') == 'readonly') {
            jAlert('Vui lòng click vào nút chỉnh sửa, trước khi xóa đơn thuốc');
            return false;
        }
        jConfirm(" Xác nhận <b>" + tenthuoc + "</b>", "Cảnh Báo", function (r) {
            if (r) {
                $.ajax({
                    type: "POST",
                    url: "./actions/donthuoc_xoa.php",
                    data: {_madt: madt, _mahs: mahs},
                    success: function (result) {
                        if (result.trim() == "") {
                            LayDanhSachKeDon();
                        } else {
                            jAlert(result);
                        }
                    },
                    error: function (jqXHR, exception) {
                        errorInfo(jqXHR, exception);
                    }
                });
            }
        });

    }

	function fr_formmau_Xoa(madt, tenthuoc) {
			var tenMauHienThi = $('<div>').text(tenthuoc).html();
			jConfirm(" Xác nhận xóa mẫu<b>" + tenMauHienThi + "</b>", "Cảnh Báo", function (r) {
				if (r) {
					$.ajax({
						type: "POST",
						url: "./actions/xoaformmau.php",
						data: {_mahs: madt},
						success: function (result) {
							if ($.trim(result) !== '') { jAlert('Xóa mẫu không thành công. Vui lòng kiểm tra phiên đăng nhập.'); return; }
							loadlismau();
							loaddsmau();
						},
						error: function (jqXHR, exception) {
							errorInfo(jqXHR, exception);
						}
					});
				}
			});

		}
    //Xóa Thuốc//
    function Clear_donthuoc() {

        jConfirm(" Xác nhận xóa toàn bộ đơn thuốc này", "Cảnh Báo", function (r) {
            if (r) {
                $.ajax({
                    type: "POST",
                    url: "./actions/donthuoc_xoatoanbo.php",
                    data: {_mahs: $('#mahs').val()},
                    success: function (result) {	//jAlert(result);
                        if (result.trim() == "") {
                            LayDanhSachKeDon();
                        } else {
                            jAlert(result);
                        }
                    },
                    error: function (jqXHR, exception) {
                        errorInfo(jqXHR, exception);
                    }
                });
            }
        });

    }

	function Inchidinh(){
			var path = './frames/In_chidinhdichvu.php?mahs=' + $("#mahs").val();
			window.open(path, 'mywindow', 'width=800,height=800');			
	}
    //Xóa Thuốc//
    function XoaHoSo(ngaykham, mahs) {
        jConfirm(" Xác nhận <b>" + ngaykham + "</b>", "Cảnh Báo", function (r) {
            if (r) {
                $.ajax({
                    type: "POST",
                    url: "./actions/pk_hoso_xoa.php",
                    data: {_mahs: mahs},
                    success: function (result) {
                        if (result.trim() == "") {
                            LayDanhSachLichSuBenh();
                            LayDanhSachKeDon()
                        } else {
                            jAlert(result);
                        }
                    },
                    error: function (jqXHR, exception) {
                        errorInfo(jqXHR, exception);
                    }
                });
                if ($('#mahs').val() == mahs) {
                    $('#mahs').val('');
                    clear_form();
                    anhien_form_button();
                    anhien_form_kedon();
                }
            }
        });

    }

    function kedonthuoc_tudonthuocmau(madt_mau) {

        $.ajax({
            type: "POST",
            url: "./actions/donthuoc_mau_chitiet_json.php",
            data: {
                _mahs: $("#mahs").val(),
                _madt_mau: madt_mau,
                _mabs: $("#mauser").val(),
            },
            success: function (data) {
                if (data.trim() == "ERROR") {
                    $('#text_loading_save_2018').html('Kê thuốc không thành công!');
                    $('#loading_save_2018').fadeIn(1);
                    $('#loading_save_2018').fadeOut(2000);
                } else if (data >= 0) {
                    $('#songaykedon').val(data);
                    LayDanhSachKeDon();
                } else {
                    jAlert(data);
                }
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }


    function kedonthuoc() {
        if ($("#tenthuoc").val().trim() == '') {
            jAlert('Chưa nhập tên thuốc !');
            return false;
        }
        if ($("#cachdungthuoc").val().trim() == '') {
            jAlert('Chưa nhập cách dùng thuốc !');
            return false;
        }
        if ($("#soluong").val().trim() == '') {
            jAlert('Chưa nhập số lượng thuốc !');
            return false;
        }
        //	console.log(DS_DA_CHON);
        $.ajax({
            type: "POST",
            url: "./actions/donthuoc_capnhat.php",
            data: {
                _mahs: $("#mahs").val(),
                _mathuoc: $("#mathuoc").val(),
                _tenthuoc: $("#tenthuoc_view").val(),
                _donvi: $("#dvt").val(),
                _cachdung: $("#cachdungthuoc").val(),
                _soluong: $("#soluong").val(),
                _dongia: $("#dongia").val().replace(",", ""),
                _mabs: $("#mauser").val(),
            },
            success: function (data) {
                if (data.trim() == "ERROR") {
                    $('#text_loading_save_2018').html('Kê thuốc không thành công!');
                    $('#loading_save_2018').fadeIn(1);
                    $('#loading_save_2018').fadeOut(2000);
                } else if (data.trim() == "TRUE") {
                    LayDanhSachKeDon();
                } else {
                    jAlert(data);
                }
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }


    function gotat_cachdungthuoc(kytu) {
        $.ajax({
            type: "GET",
            cache: false,
            url: "./actions/dmcachdungthuoc_json.php",
            data: {_kytu: kytu},
            dataType: "json",
            success: function (json) {
                if (json.kytu != '') {
                    $('#cachdungthuoc').val(json.cachdung);
                    if (json.quydoi == 1) {
                        var soluong = parseInt($('#songaykedon').val()) * parseInt(json.slquydoi);
                        $('#soluong').val(soluong);
                    } else $('#soluong').val(json.slquydoi);
                }
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }


    //Lấy danh sách Đơn Thuốc//
    function LayDonThuocMauKhambenh() {
        $.ajax({
            type: "POST",
            url: "./actions/donthuocmau_json.php",
            success: function (result) {
                $('#toathuocmau').html(result);
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }


    //Lấy danh sách Đơn Thuốc//
    function Indonthuoc(_mahs) {
        var path = './frames/In_donthuoc.php?mahs=' + _mahs;
        window.open(path, 'mywindow', 'width=800,height=800');
    }

    function kedonthuoc_laytulichsu(mahslichsu, ngayuong) {
        if ($("#mahs").val() == '') {
            jAlert('Vui lòng khởi tạo đơn thuốc trước khi lấy lại toa thuốc củ');
            $('#showlichsu').dialog('close');
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./actions/lichsu_laydonthuoc.php",
            data: {
                _mahs_lichsu: mahslichsu,
                _songayuong: ngayuong,
                _mahs: $("#mahs").val(),
                _mabs: $("#mauser").val(),
            },
            success: function (data) {
                if (data.trim() == "ERROR") {
                    $('#text_loading_save_2018').html('Kê thuốc không thành công!');
                    $('#loading_save_2018').fadeIn(1);
                    $('#loading_save_2018').fadeOut(2000);
                } else if (data >= 0) {
                    $('#songaykedon').val(data);
                    LayDanhSachKeDon();
                    $('#showlichsu').dialog('close');
                } else {
                    jAlert(data);
                }
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }

    //#region Vũ dev
    // Debounce function
    const DS_DICHVU = <?= $dsdata->toJson(JSON_NUMERIC_CHECK) ?>;

    let DS_DA_CHON = [];

    function debounce(func, wait) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    function dsHoSoThuTienFilter(strquery) {
        DS_DICHVU.forEach((x) => {
            const filter = strquery && x.tendichvu.toLowerCase().includes(strquery.toLowerCase());
            $(`#main-${x.id}`).toggle(filter || !strquery);
        });
    }

    $(document).ready(function () {
        $('#tim_dich_vu').on('input', debounce(function () {
            let inputValue = $(this).val();
            dsHoSoThuTienFilter(inputValue);
        }, 300));
    });

    //Xem chi tiết
    function Chinhsuadonthuoc(mahs) {

        $.ajax({
            type: "POST",
            url: "./actions/dichvu_json.php",
            dataType: "json",
            data: {
                mahs: mahs
            },
            success: function (data) {
                DS_DA_CHON = [...data];
                tai_danh_sach_dich_vu_da_chon();
            },
            error: function (jqXHR, exception) {
                console.error(jqXHR, exception);
            }
        });

        $.ajax({
            type: "POST",
            cache: false,
            url: "./actions/pk_hoso_json.php",
            data: {_mahs: mahs},
            dataType: "json",
            success: function (json) {
                $("#mahs").val(json.mahs);
                $("#ngaykham").val(json.ngaykham);
                $("#songayuong").val(json.songayuong);
                $("#loidan").val(json.loidan);
                $("#chandoan").val(json.chandoan);
                $("#ngaytaikham").val(json.ngaytaikham);
                LayDanhSachKeDon();
                anhien_form_button();
                anhien_form_kedon();
                $('#showlichsu').dialog('close');
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });

    }

    function moneyFormat(number) {
        if (!number)
            return new Intl.NumberFormat("vi-VN", {
                style: "currency",
                currency: "VND",
            }).format(0);
        return new Intl.NumberFormat("vi-VN", {
            style: "currency",
            currency: "VND",
        }).format(number);
    }

    function numberFormat(number) {
        return new Intl.NumberFormat("vi-VN", {
            style: "decimal",
        }).format(number);
    }

    function tai_danh_sach_dich_vu_da_chon() {
        $('#dsDichVu').html('');
        DS_DA_CHON.forEach(function (v, idx) {
            $('#dsDichVu').append(
                `
                    <tr class='tb_danhsach_tr'>
                        <td style="vertical-align:middle;text-align:center;width:3%;px">${idx + 1}</td>
                        <td style="vertical-align:middle;width:30%;padding-left:5px">${v.tendichvu}</td>
                        <td style="vertical-align:middle;text-align:center;;width:10%">${v.dvt}</td>
                        <td style="vertical-align:middle;text-align:center;;width:8%">${v.soluong}</td>
                        <td style="vertical-align:middle;text-align:center;;width:8%">${numberFormat(parseInt(v.dongia))}</td>
                        <td style="vertical-align:middle;text-align:center;;width:8%">${numberFormat(parseInt(v.soluong) * parseInt(v.dongia))}</td>
                        <td style="vertical-align:middle;text-align:center;width:3%">
                                <img
                                onclick="xoa_dich_vu_da_chon(${v.id},'${v.tendichvu}',${v.dv_id})"
                                style='vertical-align:middle;width:16px;cursor:pointer;'
                                src='./images/iconfinder_trash_100982.png' >
                        </td>
                    </tr>
                    `
            )
        });
        tinh_tong_tien_phat_sinh();
    }

    function hien_thi_chon_dich_vu() {
        if ($('#mahs').val() != '') {
            $('#showChonDichVu').dialog('open');
        } else {
            jAlert('Vui lòng tạo phiếu khám trước');
        }
    }

    function chon_dich_vu() {
        let checkedValues = $('.checkboxdichvu:checked').map(function () {
            let data = $(this).data('value');
            data.soluong = 1
            return data;
        }).get();
        $('.checkboxdichvu').prop('checked', false);
		
		
        checkedValues.forEach(function (v) {
			
            let check = DS_DA_CHON.find(x => x.id === v.id);
		//	console.log(check);
            if (!check) {
                DS_DA_CHON.push({...v, soluong: 1});
                check = {...v, soluong: 1};
            } else {
                check.soluong = (check.soluong || 0) + 1;
            }
            let dataForm = {
                tendichvu: check.tendichvu,
                dongia: check.dongia,
                dvt: check.dvt,
                dichvu_id: check.id,
                soluong: check.soluong,
                mahs: $("#mahs").val(),
                mabs: $("#mauser").val(),
                tongtien: parseInt(check.soluong) * parseInt(check.dongia)
            };
            if (check.dv_id) {
                dataForm.id = check.dv_id;
            }
			//console.log(dataForm);
			
            $.ajax({
                type: "POST",
                url: "./actions/dichvu_capnhat.php",
                dataType: "json",
                data: dataForm,
                success: function (data) {
                    if (typeof data === 'object') {
                        check.dv_id = data.id;
                    } else {
                        jAlert(data);
                    }
                },
                error: function (jqXHR, exception) {
                    console.error(jqXHR, exception);
                }
            });
        });

        tai_danh_sach_dich_vu_da_chon();
        $('#showChonDichVu').dialog('close');
    }

    function xoa_dich_vu_da_chon(_id, _name,_dv_id) {
        jConfirm(" Xác nhận xóa dịch vụ <b>" + _name + "</b>", "Cảnh Báo", function (r) {
            if (r) {
                $.ajax({
                    type: "POST",
                    url: "./actions/dichvu_xoa.php",
                    dataType: "json",
                    data: {
                        id: _dv_id
                    },
                    success: function (data) {
                        DS_DA_CHON = DS_DA_CHON.filter(x => x.id !== _id);
                        tai_danh_sach_dich_vu_da_chon();
                    },
                    error: function (jqXHR, exception) {
                        console.error(jqXHR, exception);
                    }
                });
            }
        });
    }

    function tinh_tong_tien_phat_sinh() {
        if (DS_DA_CHON.length > 0) {
            tongtien = DS_DA_CHON.map((el) => (Number.parseInt(el.soluong) * Number.parseInt(el.dongia))).reduce((prev, next) => prev + next) ?? 0;
        } else {
            tongtien = 0;
        }
        tongtien = tongtien + parseFloat($('#t_tienthuoc').val() ?? 0);
        $('#tong_tien_phat_sinh').html(moneyFormat(tongtien ?? 0));
    }

    //#endregion Vũ

    $(function () {
		
        $('#tabs_thongtinkham').click(function () {
            $(this).removeClass('sitetabs').addClass('sitebar');
            $('#tabs_sieuam').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_noisoi').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_xquang').removeClass('sitebar').addClass('sitetabs');
            $('#show_tabs_thongtinkham').show();
            $('#show_tabs_xquang').hide();
            $('#show_tabs_sieuam').hide();
            $('#show_tabs_noisoi').hide();
        });


        $('#tabs_sieuam').click(function () {
            $(this).removeClass('sitetabs').addClass('sitebar');
            $('#tabs_thongtinkham').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_noisoi').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_xquang').removeClass('sitebar').addClass('sitetabs');
            $('#show_tabs_sieuam').show();
            $('#show_tabs_thongtinkham').hide();
            $('#show_tabs_xquang').hide();
            $('#show_tabs_noisoi').hide();
        });

        $('#tabs_noisoi').click(function () {
            $(this).removeClass('sitetabs').addClass('sitebar');
            $('#tabs_thongtinkham').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_sieuam').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_xquang').removeClass('sitebar').addClass('sitetabs');
            $('#show_tabs_noisoi').show();
            $('#show_tabs_xquang').hide();
            $('#show_tabs_sieuam').hide();
            $('#show_tabs_thongtinkham').hide();
        });

        $('#tabs_xquang').click(function () {
            $(this).removeClass('sitetabs').addClass('sitebar');
            $('#tabs_thongtinkham').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_sieuam').removeClass('sitebar').addClass('sitetabs');
            $('#tabs_noisoi').removeClass('sitebar').addClass('sitetabs');
            $('#show_tabs_xquang').show();
            $('#show_tabs_sieuam').hide();
            $('#show_tabs_thongtinkham').hide();
            $('#show_tabs_noisoi').hide();
        });


        $(".ngaytim").datepicker({lang: 'vi', format: 'd/m/Y'});
        $(".ngaytim").datepicker({yearRange: '1950:<?php echo date("Y") + 10; ?>'});
        $('#hotenbn').val("<?php echo $dataBN[0]['hotenbn'] ?>");
        $('#ngaysinh').val("<?php echo $dataBN[0]['ngaysinh'] ?>");
        $('#gioitinh').val("<?php echo $dataBN[0]['gioitinh'] ?>");
        $('#sodienthoai').val("<?php echo $dataBN[0]['sodienthoai'] ?>");
        $('#diachi').val("<?php echo $dataBN[0]['diachi'] ?>");
        $('#mabn').val("<?php echo $id ?>");
        $('#ngaykham').val("<?php echo date('d/m/Y') ?>");
        $('#ngaytaikham').val("<?php echo date('d/m/Y', strtotime('+7 day ', strtotime(date('Y-m-d')))); ?>");
        $('#tiensubenh').keyup(function (e) {
            GoTat_duymoi('#tiensubenh', e);
        });
        $('#tiensugiadinh').keyup(function (e) {
            GoTat_duymoi('#tiensugiadinh', e);
        });	
        $('#tiensubanthan').keyup(function (e) {
            GoTat_duymoi('#tiensubanthan', e);
        });				
        $('#diungvoithuoc').keyup(function (e) {
            GoTat_duymoi('#diungvoithuoc', e);
        });
        $('#loidan').keyup(function (e) {
            GoTat_duymoi('#loidan', e);
        });
        $('#chandoan').keyup(function (e) {
            GoTat_duymoi('#chandoan', e);
        });
        $('#lydokham').keyup(function (e) {
            GoTat_duymoi('#lydokham', e);
        });		
        $('#benhsu').keyup(function (e) {
            GoTat_duymoi('#benhsu', e);
        });		
        $('#mach').keyup(function (e) {
            GoTat_duymoi('#mach', e);
        });		
        $('#huyetap').keyup(function (e) {
            GoTat_duymoi('#huyetap', e);
        });	
        $('#nhietdo').keyup(function (e) {
            GoTat_duymoi('#nhietdo', e);
        });
        $('#cannang').keyup(function (e) {
            GoTat_duymoi('#cannang', e);
        });
        $('#chieucao').keyup(function (e) {
            GoTat_duymoi('#chieucao', e);
        });		
        $('#bmi').keyup(function (e) {
            GoTat_duymoi('#bmi', e);
        });		
        $('#tongtrang').keyup(function (e) {
            GoTat_duymoi('#tongtrang', e);
        });		
        $('#tim').keyup(function (e) {
            GoTat_duymoi('#tim', e);
        });	
        $('#phoi').keyup(function (e) {
            GoTat_duymoi('#phoi', e);
        });	
        $('#bung').keyup(function (e) {
            GoTat_duymoi('#bung', e);
        });		
        $('#becaotucung').keyup(function (e) {
            GoTat_duymoi('#becaotucung', e);
        });			
        $('#timthai').keyup(function (e) {
            GoTat_duymoi('#timthai', e);
        });			
        $('#cogo').keyup(function (e) {
            GoTat_duymoi('#cogo', e);
        });	
        $('#amho_thai').keyup(function (e) {
            GoTat_duymoi('#amho_thai', e);
        });	
        $('#amdao_thai').keyup(function (e) {
            GoTat_duymoi('#amdao_thai', e);
        });	
        $('#cotucung').keyup(function (e) {
            GoTat_duymoi('#cotucung', e);
        });			
		 $('#ngoithai').keyup(function (e) {
            GoTat_duymoi('#ngoithai', e);
        });		
		 $('#nuocoi').keyup(function (e) {
            GoTat_duymoi('#nuocoi', e);
        });		
		 $('#khungchau').keyup(function (e) {
            GoTat_duymoi('#khungchau', e);
        });	
		 $('#yeutonguyco').keyup(function (e) {
            GoTat_duymoi('#yeutonguyco', e);
        });	
		 $('#toathuoc_thai').keyup(function (e) {
            GoTat_duymoi('#toathuoc_thai', e);
        });	
		
		 $('#hentaikhamthai').keyup(function (e) {
            GoTat_duymoi('#hentaikhamthai', e);
        });	
		 $('#dando').keyup(function (e) {
            GoTat_duymoi('#dando', e);
        });			
        anhien_form_kedon();
        anhien_form_button();
		toggeTabKe('khamthai');
        LayDanhSachLichSuBenh();
        LayDonThuocMauKhambenh();
        $("#tenthuoc").autocomplete({
            source: function (request, response) {
                $.ajax({
                    dataType: "json",
                    type: "GET",
                    url: "./actions/dmthuoc_auto.php",
                    data: {
                        term: request.term,
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            minLength: 3,
            select: function (event, ui) {
                $('#mathuoc').val(ui.item.id);
                $('#tenthuoc').val(ui.item.view);
                $('#tenthuoc_view').val(ui.item.value_tenbietduoc);
                var donvithuoc = ui.item.donvi.toLowerCase();
                $('#dvt').val(ui.item.donvi);
                $('#dongia').val(ui.item.dongia ?? 0);
                event.preventDefault();
                if (event.keyCode == '13') {
                    setTimeout(function () {
                        $('#cachdungthuoc').focus();
                    }, 300);

                }
                if (event.keyCode == '9') {
                    $('#cachdungthuoc').focus();
                }
            }
        }).data("ui-autocomplete")._renderItem = function (ul, item) {
            var highlighted_tbd = String(item.value_tenbietduoc).replace(new RegExp(this.term, "gi"), "<strong style='color:#009AFD'>$&</strong>");
            var highlighted_tg = String(item.value_tengoc + " | " + (item.dongia ?? 0) + " VND").replace(new RegExp(this.term, "gi"), "<strong style='color:#009AFD'>$&</strong>");
            return $("<li></li>")
                .data("item.autocomplete", item)
                .append("<a style='font-family:NotoSans;width:500px'>" + highlighted_tbd + " (" + item.donvi + ")"
                    + "<br><label style='font-size:9pt'>"
                    + highlighted_tg + "</label>" + "</a>")
                .appendTo(ul);
        };

        $('#cachdungthuoc').keyup(function (e) {
            if (e.keyCode == '13') {
                gotat_cachdungthuoc($(this).val());
                $('#soluong').focus();
            }
        })
        $('#soluong').change(function () {
            var thanhtien = $(this).val() * $('#dongia').val().replace(",", "");
            $('#tongtien').val(thanhtien.toLocaleString("en-US", {
                style: "currency",
                currency: "USD",
                minimumFractionDigits: 0
            }).replace("$", ""));
        })

        $('#soluong').keyup(function (e) {
            if (e.keyCode == '13') {
                // $('#btKethuoc').focus();
                kedonthuoc();
                setTimeout(function () {
                    $("#tenthuoc").val(''), $("#tenthuoc").focus();
                    $("#tenthuoc_view").val('');
                    $("#mathuoc").val('');
                    $("#cachdungthuoc").val('');
                }, 300);
            }
        })


        $('#cachdungthuoc').autocomplete({
            source: "./actions/dmcachdungthuoc_auto.php",
            autoFocus: true,
            minLength: 0,
            select: function (event, ui) {
                $('#cachdungthuoc').val(ui.item.value);
                if (ui.item.quydoi == 1) {
                    var soluong = parseInt($('#songaykedon').val()) * parseInt(ui.item.id);
                    $('#soluong').val(soluong).trigger('change');

                } else $('#soluong').val(ui.item.id);
            }
        });

        $('#btTaoHoSoMoi').click(function () {
            $('#loidan').text('Uống thuốc theo toa.');
            ThemMoiHoSoMoi();
            DS_DA_CHON = [];
            tai_danh_sach_dich_vu_da_chon();
            tinh_tong_tien_phat_sinh();
        })

        $('#btHuyHoSoMoi').click(function () {
            XoaHoSo($('#ngaykham').val(), $('#mahs').val());
            DS_DA_CHON = [];
            tai_danh_sach_dich_vu_da_chon();
            tinh_tong_tien_phat_sinh();
        })

        $('#btChinhSua').click(function () {
            anhien_form_button();
            anhien_form_kedon();
        })

        $('#btQuayLai').click(function () {
            $('#mahs').val('');
            anhien_form_button();
            anhien_form_kedon();
            LayDanhSachLichSuBenh();
            LayDanhSachKeDon();
            clear_form();
            ShowF('./frames/fr_timkiembenhnhan', 0, 'Khám bệnh');
        })

        $('#btSaveDonThuocMoi').click(function () {
            SaveHoSoMoi('0');
        });

        $('#btSaveVaInDonThuocMoi').click(function () {
            SaveHoSoMoi('1');
        })

        $('#toathuocmau').change(function () {
            kedonthuoc_tudonthuocmau($(this).val());
        })

       function toggeTabKe(item) {
			var loaiMauCu = loaiphieukham;
			var tabs = {
				thuoc: 'tab_donthuoc', dichvu: 'tab_dichvu',
				khamthai: 'tab_phieukhamthai', khamphu: 'tab_phieukhamphu',
				khamhiemmuon: 'tab_phieukhamhiemmuon', khamnamkhoa: 'tab_phieukhamnamkhoa'
			};
			$.each(tabs, function(loai, tab){
				$('#' + tab).toggleClass('sitebar', item == loai).toggleClass('sitetabs', item != loai);
			});
			var laphieukham = item == 'khamthai' || item == 'khamphu' || item == 'khamhiemmuon';
			if (laphieukham) loaiphieukham = item;
			if (item === 'khamnamkhoa') loaiphieukham = item;
			$('#phieukhamnamkhoa').toggle(item === 'khamnamkhoa');
			$('.nhomluuphieukhamnamkhoa').toggle(item === 'khamnamkhoa');
			if ((loaiMauCu === 'khamnamkhoa') !== (loaiphieukham === 'khamnamkhoa')) loaddsmau();
			if (item === 'khamnamkhoa') namKhoaTai();
			$('#tb_ds_thuoc, #dsDonThuoc, #kedon_thuoc, .nhomluuthuoc').toggle(item == 'thuoc');
			$('#tb_ds_dichvu, #dsDichVu').toggle(item == 'dichvu');
			$('#phieukhamthai').toggle(laphieukham);
			$('.nhomluuphieukhamthai').toggle(item == 'khamthai');
			$('.nhomluuphieukhamphu').toggle(item == 'khamphu');
			$('.nhomluuphieukhamhiemmuon').toggle(item == 'khamhiemmuon');
			if (laphieukham) {
				$('.classthai').toggle(item == 'khamthai');
				$('.classphu').toggle(item != 'khamthai');
			}
        }

        $('#tab_dichvu').click(function () {
            toggeTabKe('dichvu');
        });
        $('#tab_donthuoc').click(function () {
            toggeTabKe('thuoc');
        });
		$('#tab_phieukhamthai').click(function () {
            toggeTabKe('khamthai');
        });	
		$('#tab_phieukhamphu').click(function () {
            toggeTabKe('khamphu');
        });
		$('#tab_phieukhamhiemmuon').click(function () {
            toggeTabKe('khamhiemmuon');
        });
		$('#tab_phieukhamnamkhoa').click(function () {
            toggeTabKe('khamnamkhoa');
        });
		
			
    })
</script>

<div style='width;99%;margin-left:5px;'>
    <table border='0' style='width:100%;'>
        <tr>
            <td class='sitebar' style='width:200px;text-align:center'>Thông tin bệnh nhân</td>
            <td style='border-bottom:3px #15a3db solid'></td>
        </tr>
    </table>
    <table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
        <tr>
            <td style='width:80px;text-align:right; margin-right:10px'>Họ tên:</td>
            <td style='width:300px'><input readonly='readonly' id='hotenbn' type='text'
                                           style='width:100%;background-color:#F1F3F0;font-weight:bold;padding-left:10px'
                                           Value=''></td>
            <td style='text-align:right; margin-right:10px;width:80px'>Năm sinh:</td>
            <td style='width:120px'><input readonly='readonly' id='ngaysinh' type='text'
                                           style='width:100%;text-align:center;background-color:#F1F3F0;padding-left:10px'
                                           Value=''></td>
            <td style='text-align:right; margin-right:10px;width:80px'>Giới tính:</td>
            <td style='width:100px'><select id='gioitinh' style='width:100%;background-color:#F1F3F0'>
                    <option value=''></option>
                    <option value='1'>Nam</option>
                    <option value='2'>Nữ</option>
                </select></td>
            <td style='text-align:right; margin-right:10px;width:120px'>Số điện thoại:</td>
            <td colspan='2'><input id='sodienthoai' readonly='readonly' type='text'
                                   style='width:100%;background-color:#F1F3F0;padding-left:10px'></td>
        </tr>
        <tr>
            <td style='text-align:right; margin-right:10px'>Địa chỉ:</td>
            <td colspan='7'><input id='diachi' readonly='readonly' type='text'
                                   style='width:100%;background-color:#F1F3F0;padding-left:10px'></td>
            <td style='width:100px'><input readonly='readonly' id='mabn' type='text'
                                           style='width:100%;background-color:#F1F3F0;color:red;padding-left:10px'></td>
        </tr>
        </td>
        </tr>
    </table>
    <table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
        <tr>
            <td style='width:150px;text-align:right; margin-right:10px;vertical-align: text-top;'>Tiền sử bệnh:</td>
            <td>
				<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
					<tr>
						<td>Gia đình:</td>
						<td><textarea id='tiensugiadinh'  style='width:100%;height:50px;none'></textarea></td>
					</tr>
					<tr>
						<td>Bản thân:</td>
						<td><textarea id='tiensubanthan'  style='width:100%;height:90px;none'></textarea></td>
					</tr>	
					<tr>
						<td>Khác:</td>
						<td><textarea id='tiensubenh'  style='width:100%;height:50px;none'></textarea></td>
					</tr>						
				</table>
            </td>
            <td style='width:150px;text-align:right; margin-right:10px;vertical-align: text-top;'>Dị ứng thuốc:</td>
            <td>
                <textarea id='diungvoithuoc'  rows='5' style='width:100%;height:150px'></textarea>
            </td>
            </td>
    </table>
    <table border='0' style='width:100%;'>
        <tr>
            <td class='sitebar' id='tabs_thongtinkham' value='1' style='width:200px;text-align:center'>Thông tin Khám
                bệnh
            </td>
            <td class='sitetabs' id='tabs_sieuam' value='0'
                style='width:200px;text-align:center;border-left:2px #37B6E8 solid;'>Siêu âm
            </td>
            <td class='sitetabs' id='tabs_noisoi' value='0'
                style='width:200px;text-align:center;border-left:2px #37B6E8 solid;'>Nội soi
            </td>
            <td class='sitetabs' id='tabs_xquang' value='0'
                style='width:200px;text-align:center;border-left:2px #37B6E8 solid;'>X Quang
            </td>
            <td style='border-bottom:3px #15a3db solid;text-align:right;display:none'>
                MAHS:<input type='text' id='mahs'
                            readonly='readonly'
                            style='width:150px;border:none;background-color:#F1F3F0;'
                            value=''>
            </td>
            <td class='sitebar' style='border-bottom:3px #15a3db solid;width:20%'>Lịch sử</td>
        </tr>
    </table>
</div>
<div id='show_tabs_thongtinkham' style='width;99%;margin-left:5px;'>
	<?php require_once('./fr_kedonthuoc.php'); ?>
</div>
<div id='show_tabs_sieuam' style='width;99%;margin-left:5px;display :none'>
	<?php require_once('./fr_sieuam.php'); ?>
</div>
<div id='show_tabs_noisoi' style='width;99%;margin-left:5px;display :none'>
	<?php require_once('./fr_noisoi.php'); ?>
</div>
<div id='show_tabs_xquang' style='width;99%;margin-left:5px;display :none'>
	<?php require_once('./fr_xquang.php'); ?>
</div>
<div id='showlichsu'></div>
<div id='showChonDichVu' title='CHỌN DỊCH VỤ'>
	<?php require_once('./dsDichVuChon.php'); ?>
</div>


