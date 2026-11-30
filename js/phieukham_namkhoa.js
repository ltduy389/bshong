var namKhoa = { mahs: '', saved: '', loading: false, busy: false, conflict: false };
var namKhoaFields = ['tinhhoan_trai_kichthuoc', 'tinhhoan_trai_matdo', 'ongdantinh_trai', 'maotinh_trai',
    'tinhhoan_phai_kichthuoc', 'tinhhoan_phai_matdo', 'ongdantinh_phai', 'maotinh_phai',
    'namkhoa_batthuongkhac', 'tinhdichdo', 'xetnghiem_khac', 'maicd'];

function namKhoaNut() {
    var disabled = !$('#mahs').val() || namKhoa.busy || namKhoa.loading || namKhoa.conflict;
    $('#btSavephieukhamnamkhoa, #btSaveVaInphieukhamnamkhoa').prop('disabled', disabled)
        .toggleClass('btDis', disabled).toggleClass('btAction', !disabled);
    $('#phieukhamnamkhoa input, #phieukhamnamkhoa textarea').prop('readonly', disabled)
        .css('background-color', disabled ? '#A4A4A4' : '#FFFFFF');
    $('#btInphieukhamnamkhoa').toggle(!!$('#mahs').val() && namKhoa.saved === $('#mahs').val())
        .prop('disabled', namKhoa.busy || namKhoa.loading);
}

function namKhoaMoi() {
    namKhoa.mahs = ''; namKhoa.saved = ''; namKhoa.conflict = false;
    $.each(namKhoaFields, function(index, field) { $('#' + field).val(''); });
    $('#namkhoa_huongxutri').val('');
    $('#namkhoa_thongbao').text('');
    namKhoaNut();
}

function namKhoaNgay(value) {
    if (!value || value.substr(0, 10) === '0000-00-00') return '';
    return /^\d{4}-\d{2}-\d{2}/.test(value) ? value.substr(8, 2) + '/' + value.substr(5, 2) + '/' + value.substr(0, 4) : value;
}

function namKhoaDienNoiDung(data) {
    $.each(namKhoaFields, function(index, field) { $('#' + field).val(data[field] || ''); });
    $('#namkhoa_huongxutri').val(data.huongxutri || '');
    $('#benhsu').val(data.benhsu_namkhoa || '');
    $.each(['lydokham', 'chandoan', 'loidan', 'mach', 'huyetap', 'nhietdo', 'cannang', 'chieucao', 'bmi', 'nhiptho'], function(index, field) {
        $('#' + field).val(data[field] || '');
    });
}

function namKhoaNap(data) {
    namKhoa.mahs = data.mahs; namKhoa.saved = data.mahs; namKhoa.conflict = false;
    namKhoaDienNoiDung(data);
    $('#ngaykham').val(namKhoaNgay(data.ngaykham));
    $('#ngaytaikham').val(namKhoaNgay(data.ngaytaikham));
    if (data.tenbacsi_hoso) $('#tenuser b').text(data.tenbacsi_hoso);
    $('#namkhoa_thongbao').text('Đã nạp phiếu nam khoa theo mã hồ sơ ' + data.mahs + '.');
    namKhoaNut();
}

function namKhoaApDungMau(data) {
    namKhoaDienNoiDung(data);
    if (!namKhoa.conflict) $('#namkhoa_thongbao').text('Đã lấy mẫu "' + data.tenmau + '". Bấm Lưu để lưu vào hồ sơ khám.');
    namKhoaNut();
}

function namKhoaNoiDung() {
    var data = {_loai: 'khamnamkhoa', _benhsu_namkhoa: $('#benhsu').val(), _huongxutri: $('#namkhoa_huongxutri').val()};
    $.each(namKhoaFields, function(index, field) { data['_' + field] = $('#' + field).val(); });
    $.each(['lydokham', 'chandoan', 'loidan', 'mach', 'huyetap', 'nhietdo', 'cannang', 'chieucao', 'bmi', 'nhiptho'], function(index, field) {
        data['_' + field] = $('#' + field).val();
    });
    return data;
}

function namKhoaLuuMau() {
    if (!$.trim($('#tenmau').val())) { jAlert('Tên mẫu không được bỏ trống'); return; }
    var data = namKhoaNoiDung();
    data._tenmau = $('#tenmau').val();
    $('#btluumau').prop('disabled', true);
    $.ajax({type: 'POST', url: './actions/hoso_capnhat_phieukham_mau.php', dataType: 'json', data: data,
        success: function(result) {
            if (!result.ok) { jAlert(result.message || 'Lưu mẫu không thành công.'); return; }
            $('#formmau_f').dialog('close');
            loaddsmau(result.mahs);
        },
        error: function() { jAlert('Không thể lưu phiếu mẫu nam khoa.'); },
        complete: function() { $('#btluumau').prop('disabled', false); }
    });
}

function namKhoaTai() {
    var mahs = $('#mahs').val();
    if (!mahs) { namKhoaMoi(); return; }
    if (namKhoa.mahs === mahs) { namKhoaNut(); return; }
    namKhoaMoi(); namKhoa.loading = true; namKhoaNut();
    $('#namkhoa_thongbao').text('Đang kiểm tra phiếu của hồ sơ...');
    $.ajax({type: 'POST', url: './actions/loaphieukham_chitiet.php', dataType: 'json', cache: false,
        data: {_mahs: mahs, _loai: 'khamnamkhoa'},
        success: function(result) {
            if ($('#mahs').val() !== mahs) return;
            namKhoa.mahs = mahs;
            if (!result.ok) {
                namKhoa.conflict = true;
                $('#namkhoa_thongbao').text(result.message || 'Không thể nạp phiếu nam khoa.');
                return;
            }
            if (result.data) namKhoaNap(result.data);
            else $('#namkhoa_thongbao').text('Chưa có phiếu nam khoa. Nhập nội dung và bấm Lưu.');
        },
        error: function() {
            if ($('#mahs').val() === mahs) {
                namKhoa.conflict = true;
                $('#namkhoa_thongbao').text('Không thể kiểm tra hồ sơ. Chọn lại tab để thử lại.');
            }
        },
        complete: function() { namKhoa.loading = false; namKhoaNut(); }
    });
}

function namKhoaIn(mahs) {
    mahs = mahs || $('#mahs').val();
    if (!mahs || (mahs === $('#mahs').val() && namKhoa.saved !== mahs)) return;
    window.open('./frames/phieukhamnamkhoa_Inketqua_leo.php?mahs=' + encodeURIComponent(mahs), 'phieunamkhoa', 'width=900,height=900');
}

function luuNamKhoa(inh) {
    var mahs = $('#mahs').val();
    if (!mahs) { jAlert('Vui lòng tạo hồ sơ khám trước!'); return; }
    if (namKhoa.loading || namKhoa.busy || namKhoa.conflict) {
        jAlert($('#namkhoa_thongbao').text() || 'Vui lòng chờ kiểm tra hồ sơ.'); return;
    }
    var data = namKhoaNoiDung();
    data._mahs = mahs;
    $.each(['ngaykham', 'ngaytaikham'], function(index, field) {
        data['_' + field] = $('#' + field).val();
    });
    // Mở cửa sổ trong click của người dùng; chỉ tải bản in khi lưu thành công.
    var popup = inh ? window.open('', 'phieunamkhoa', 'width=900,height=900') : null;
    namKhoa.busy = true; namKhoaNut();
    $.ajax({type: 'POST', url: './actions/hoso_capnhat_phieukham.php', dataType: 'json', data: data,
        success: function(result) {
            if (!result.ok) {
                if (popup) popup.close();
                if ($('#mahs').val() === mahs) {
                    namKhoa.conflict = result.code === 'CONFLICT';
                    $('#namkhoa_thongbao').text(result.message || 'Lưu không thành công.');
                }
                jAlert(result.message || 'Lưu không thành công.'); return;
            }
            if ($('#mahs').val() === mahs) {
                namKhoa.mahs = mahs; namKhoa.saved = mahs;
                $('#namkhoa_thongbao').text('Đã lưu phiếu khám nam khoa.');
            }
            LayDanhSachLichSuBenh();
            if (popup) popup.location.href = './frames/phieukhamnamkhoa_Inketqua_leo.php?mahs=' + encodeURIComponent(mahs);
        },
        error: function() { if (popup) popup.close(); jAlert('Không thể lưu phiếu nam khoa. Vui lòng thử lại.'); },
        complete: function() { namKhoa.busy = false; namKhoaNut(); }
    });
}
