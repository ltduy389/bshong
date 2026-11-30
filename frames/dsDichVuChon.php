<?php
///**
// * File được tạo bởi Đoàn Thanh Vũ - DEV
// * Email: dtvu.leopardsolutions@gmail.com
// * Công ty Cổ phần LeoPard
// * Website: leopardjsc.com
// * Date created: 22/06/2024 10:21:00 PM
// */
//
//spl_autoload_register(function ($TenLop) {
//	$file = '../classes/' . $TenLop . '.php';
//	if (is_readable($file)) {
//		require_once($file);
//	} else
//		trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
//});
//require_once '../classes/qvDataLaravels.php';
//$dsdata = pkDmdichvu::all();
//?>
<div style="width: 100%; margin-bottom: 20px">
    <input style="width: 100%; border-radius: 5px; padding-left: 5px; height: 30px" id="tim_dich_vu" name="tim_dich_vu"
           placeholder="Nhập tên dịch vụ cần tìm" onchange="dsHoSoThuTienFilter">
</div>
<?php
foreach ($dsdata as $key => $data):
	$json_data = htmlspecialchars(json_encode($data), ENT_QUOTES, 'UTF-8');
	?>
    <div style="width: 45%; padding: 5px; display: flex; justify-items: center; float: left"
         id="<?= 'main-' . $data->id ?>">
        <div class="checkbox-wrapper-28">
            <input class="checkboxdichvu promoted-input-checkbox" id="<?= 'dv-' . $key . '-' . $data->id ?>"
                   type="checkbox"
                   data-value="<?= $json_data ?>" value="false" title="<?= $data->tendichvu ?>"/>
            <svg>
                <use xlink:href="#checkmark-28"/>
            </svg>
            <label for="<?= 'dv-' . $key . '-' . $data->id ?>">
				<?= $data->tendichvu . ' (' . number_format($data->dongia) . 'đ)' ?>
            </label>
            <svg xmlns="http://www.w3.org/2000/svg" style="display: none">
                <symbol id="checkmark-28" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-miterlimit="10" fill="none" d="M22.9 3.7l-15.2 16.6-6.6-7.1">
                    </path>
                </symbol>
            </svg>
        </div>
    </div>
<?php endforeach; ?>
<div style="width: 97%;position: absolute; bottom: 15px; right: 5px;text-align: center;">
    <button style="width:50%;" onclick="chon_dich_vu()" class="btAction">
        <img style="vertical-align:middle" src="./images/ok.png"> Xác nhận
    </button>
</div>

