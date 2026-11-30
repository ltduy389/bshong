<?php

date_default_timezone_set('Asia/Ho_Chi_Minh');
spl_autoload_register(function ($TenLop) {
	$autoload = true;
	$index = 1;
	$rootPath = dirname(__DIR__);
	while ($autoload) {
		$filePath = $rootPath . "/classes/$TenLop.php";
		if (file_exists($filePath)) {
			require_once $filePath;
			$autoload = false;
		} else {
			$index++;
		}
		$rootPath .= '/..';
		if ($index == 10) $autoload = false;
	}
});
?>
<script>

    //Lấy danh sách//
    function lay_danh_sach_data() {
        $.ajax({
            type: "POST",
            url: "./frames/dsDichvu.php",
            data: {_page: $('#tranghientai').val(), _tendichvu: $('#tendichvu').val()},
            success: function (result) {
                $('#fr_dmdiachi_danhsach').html(result);
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }

    // xóa dữ liệu
    function xoa_data(id, tendiachi) {
        jConfirm(" Xác nhận xóa thuốc: <b>" + tendiachi + "</b>", "Cảnh Báo", function (r) {
            if (r) {
                $.ajax({
                    type: "POST",
                    url: "./actions/dmdichvu_xoa.php",
                    data: {_id: id},
                    success: function (result) {
                        if (result.trim() == "") {
                            lay_danh_sach_data()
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

    // thêm mới hoặc cập nhật
    function cap_nhat_data(isThemMoi = true) {
        if (isThemMoi)
            $("#id").val('');

        if ($("#tendichvu").val() === '') {
            jAlert('Chưa nhập tên dịch vụ ! <br>Vui lòng kiểm tra lại !');
            return false;
        }
        const dataJson = $("#frm_data").serializeArray();
        let sendData = {};
        Promise.all(
            dataJson.map(v => {
                if(v.value)
                sendData[v.name] = v.value;
            })
        ).then(() => {
            $.ajax({
                type: "POST",
                url: "./actions/dmdichvu_capnhat.php",
                data: sendData,
                success: function (data) {
                    if (data == "ERROR") {
                        jAlert("Thêm mới không thành công!");
                    } else if (data == "TRUE") {
                        $("#frm_data").trigger('reset');
                        $('#text_loading_save_2018').html('Cập nhật thành công!');
                        $('#loading_save_2018').fadeIn(1);
                        $('#loading_save_2018').fadeOut(2000);
                        lay_danh_sach_data();
                    } else jAlert(data);
                },
                error: function (jqXHR, exception) {
                    errorInfo(jqXHR, exception);
                }
            })
        });
    }

    function lam_moi() {
        $("#frm_data").trigger('reset');
    }

    function xem_chi_tiet(id) {
        $.ajax({
            type: "POST",
            cache: false,
            url: "./actions/dmdichvu_json.php",
            data: {_id: id},
            dataType: "json",
            success: function (json) {
                const keyData = Object.keys(json);
                keyData.map(v => {
                    const id = `#fr_update_${v}`;
                    $(id).val(json[v]).trigger('change');
                    return v;
                });
            },
            error: function (jqXHR, exception) {
                errorInfo(jqXHR, exception);
            }
        });
    }

    $(function () {
        lay_danh_sach_data();
        /* GO TO PAGE */
        $('.ClickPage').livequery('click', function () {
            var page = $(this).attr('val');
            $('#tranghientai').attr('value', page);
            lay_danh_sach_data();
        });

        $('#tendichvu').keyup(function (e) {
            if (e.keyCode == 13) {
                $('#tranghientai').attr('value', 1);
                lay_danh_sach_data();
            }
        });
    })
</script>

<input type='text' style='display:none' id='tranghientai' value='1' >
<table style='width:100%; border-spacing: 5px; border-collapse: separate; border: 0'>
    <tr>
        <td colspan='4'>
            <form id="frm_data">
                <table style="width:100%; border-spacing: 5px; border-collapse: separate; border: 0">
                    <tr style='display:none'>
                        <td style='width:100px'></td>
                        <td colspan='3'><input id='fr_update_id' type='text' name="id" style='width:100%'></td>
                    </tr>
                    <tr>
                        <td style='width:100px'>Tên dịch:</td>
                        <td style='' colspan='3'><input id='fr_update_tendichvu' name="tendichvu" type='text' style='width:100%'></td>
                    </tr>
                    <tr>
                        <td style='width:100px'>Đơn vị:</td>
                        <td style='' colspan='3'><input id='fr_update_dvt' name="dvt" type='text' style='width:100%'></td>
                    </tr>
                    <tr>
                        <td style='width:100px'>Đơn giá:</td>
                        <td style='' colspan='3'><input id='fr_update_dongia' name="dongia" type='text' style='width:100%'></td>
                    </tr>
                </table>
            </form>
        </td>
    </tr>
    <tr>
        <td colspan='4' style='text-align:right'>

            <button style='width:120px;' onclick="lam_moi()" type="button"><img
                        style='vertical-align:middle;width:16px;height:16pt'
                        src='./images/iconfinder_edit-clear_15273.png'> làm mới
            </button>
            &nbsp
            <button style='width:120px;' onclick="lay_danh_sach_data()" type="button"><img
                        style='vertical-align:middle;width:16px;height:16pt'
                        src='./images/iconfinder_find_18655.png'>
                Tìm kiếm
            </button>
            &nbsp
            <button style='width:120px;' Onclick="cap_nhat_data()" type="button"><img
                        style='vertical-align:middle'
                        src='./images/iconfinder_save_101253.png'>
                Lưu mới
            </button>
            &nbsp
            <button style='width:120px;' Onclick="cap_nhat_data(false)"><img
                        style='vertical-align:middle'
                        src='./images/iconfinder_gtk-refresh_48111.png'>
                Cập nhật
            </button>
        </td>
    </tr>
    <tr>
        <td colspan='4' style='vertical-align:top;'>
            <br>
            <table border='0' style='width:100%;'>
                <tr>
                    <td class='sitebar' style='width:200px;text-align:center'>DANH SÁCH</td>
                    <td style='border-bottom:3px #15a3db solid'></td>
                </tr>
            </table>
            <div id='fr_dmdiachi_danhsach' style='width:100%'></div>
        </td>
    </tr>
</table>