<table border='1' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
    <tr>
        <td style='height:400px;vertical-align:text-top'>
            <table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
				<tr class="phieukham_formmau">
					 <td style='width:100px;text-align:right; margin-right:10px'>Form Mẫu :</td>
					 <td colspan='3' >
						<select style='width:90%' id='formmau' onchange='Laymauchitiet()' onclick='checktontaiphieukham()' ></select>
						<img src="./images/plus.png" style='vertical-align:middle;width:25px;cursor:pointer' onclick="moformmau()" title='Lưu mẫu'  alt="Thêm mẫu">
						<img src="./images/edit.png" style='vertical-align:middle;width:25px;cursor:pointer' onclick="molisformmau()" title='Quản lý mẫu'  alt="Quản lý mẫu">
					 </td>
				</tr>
                <tr>
                    <td style='width:100px;text-align:right; margin-right:10px'>Ngày khám:</td>
                    <td style='width:120px'><input id='ngaykham' class='ngaytim' type='text'
                                                   style='width:100%;padding-left:10px' Value=''></td>
                    <td style='width:100px;text-align:right; margin-right:10px'>Lời dặn:</td>
                    <td rowspan='2'><textarea id='loidan' style='width:100%'></textarea></td>
                </tr>
                <tr>
                    <td style='width:100px;text-align:right; margin-right:10px'>Ngày tái khám:</td>
                    <td style='width:120px'><input id='ngaytaikham' class='ngaytim' type='text'
                                                   style='width:100%;padding-left:10px' Value=''></td>

                </tr>
                <tr>
                    <td style='width:80px;text-align:right; margin-right:10px'>Lý do khám:</td>
                    <td colspan='3'><input id='lydokham' type='text' style='width:100%;padding-left:10px' Value=''></td>
                </tr>	
                <tr>
                    <td style='width:80px;text-align:right; margin-right:10px'>Bệnh sử:</td>
                    <td colspan='3'><textarea id='benhsu' style='width:100%'></textarea></td>
                </tr>				
                <tr>
                    <td style='width:80px;text-align:right; margin-right:10px'>Chẩn đoán:</td>
                    <td colspan='3'><input id='chandoan' type='text' style='width:100%;padding-left:10px' Value=''></td>
                </tr>
                <tr>       
                    <td colspan='4'>
						<p>
							Mạch: <input id='mach' type='text' placeholder='l/p' style='width:8%;padding-left:10px'  Value=''>
							Huyết áp: <input id='huyetap' type='text'  placeholder='mmHg' style='width:8%;padding-left:10px' Value=''>
							Nhiệt độ: <input id='nhietdo' type='text' placeholder='ºC' style='width:8%;padding-left:10px' Value=''>
							Cân nặng: <input id='cannang' type='text' placeholder='Kg' style='width:8%;padding-left:10px' Value=''>
							Chiều cao: <input id='chieucao' type='text' placeholder='cm' style='width:8%;padding-left:10px' Value=''>
							Bmi: <input id='bmi' type='text' style='width:8%;padding-left:10px' Value=''>
						</p>
					</td>
                </tr>
                <tr>       
                    <td colspan='4'>
						<p>
							Nhịp thở: <input id='nhiptho' type='text' placeholder='l/p' style='width:8%;padding-left:10px'  Value=''>
						</p>
					</td>
                </tr>				
                <tr>
                    <td style='width:80px;text-align:right; margin-right:10px'>Bác sĩ:</td>
                    <td colspan='3'><label id='tenuser' type='text'><b><?php echo $tenbacsi ?></b></label></td>
                </tr>
                <tr>
                    <td colspan='4'>
						<table border='0' style='width:100%;'>
							<tr>
								<td class='sitebar' id="tab_phieukhamthai" style='width:130px;text-align:center'>Phiếu khám thai</td>
								<td class='sitetabs' id="tab_phieukhamphu" style='width:130px;text-align:center'>Phiếu khám Phụ</td>
								<td class='sitetabs' id="tab_phieukhamhiemmuon" style='width:170px;text-align:center'>Phiếu khám hiếm muộn</td>
								<td class='sitetabs' id="tab_phieukhamnamkhoa" style='width:150px;text-align:center'>Phiếu khám Nam khoa</td>
								<td class='sitetabs' id="tab_donthuoc" style='width:100px;text-align:center'>Đơn thuốc</td>
								<td class='sitetabs' id="tab_dichvu" style='width:100px;text-align:center'>Dịch vụ</td>
								<td style='border-bottom:1px #15a3db solid'>
									<span style="font-weight: bold; margin-left: 5px; color:#65A414;">Tổng tiền phát sinh: </span> <span style="font-weight: bold; margin-left: 5px; color:#B7181F;" id="tong_tien_phat_sinh"></span>
								</td>
							</tr>
						</table>
						<table id='phieukhamthai' class='tb_phieukhamthai' style='width:100%; border-spacing: 5px;border-collapse: separate;' >
									<?php require_once('./fr_phieukhamthai.php'); ?>
						</table>						
                        <?php require_once('./fr_phieukhamnamkhoa.php'); ?>
                        <table border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;' id="kedon_thuoc">
                            <tr>
                                <td style='width:120px'>Số ngày kê đơn:</td>
                                <td style='width:50px'><input id='songaykedon' type='text'
                                                              style='width:100%;padding-left:10px' Value='7'></td>
                                <td style='width:130px'>&nbsp; Toa thuốc mẫu:</td>
                                <td><select id='toathuocmau' style='width:100%'>
                                        <option value=''></option>
                                    </select></td>
                            </tr>
                            <tr>
                                <td colspan='4' style='border-bottom:2px #15a3db solid;height:5px;'></td>
                            </tr>
                        </table>
                        <table class='tb_danhsach' id="tb_ds_thuoc">
                            <tr style='background-color:#41c0f2'>
                                <td style="vertical-align:middle;text-align:center;width:3%">STT</td>
                                <td style="vertical-align:middle;text-align:center;width:30%">Tên thuốc</td>
                                <td style="vertical-align:middle;text-align:center;;width:10%">ĐVT</td>
                                <td style="vertical-align:middle;text-align:center;">Cách dùng thuốc</td>
                                <td style="vertical-align:middle;text-align:center;width:8%">Số lượng</td>
                                <td style="vertical-align:middle;text-align:center;width:8%">Đơn giá</td>
                                <td style="vertical-align:middle;text-align:center;width:8%">Thành tiền</td>
                                <td style="vertical-align:middle;text-align:center;width:3%"></td>
                            </tr>
                            <tr style='display:none'>
                                <td cols='6'><input type='text' id='mathuoc' value=''>
                                    <input type='text'
                                           id='tenthuoc_view'
                                           value=''>
                                </td>
                            </tr>
                            <tr>
                                <td colspan='2' style="vertical-align:middle;">
                                    <input placeholder="Gõ tên thuốc vào đây"
                                           id='tenthuoc' type='text'
                                           style='width:100%;padding-left:10px'
                                           Value=''>
                                </td>
                                <td style="vertical-align:middle;text-align:center;;width:5%">
                                    <input id='dvt'
                                           type='text'
                                           style='width:100%;padding-left:10px;text-align:center'
                                           Value=''>
                                </td>
                                <td style="vertical-align:middle;text-align:center;">
                                    <input id='cachdungthuoc'
                                           type='text'
                                           style='width:100%;padding-left:10px'
                                           Value=''>
                                </td>
                                <td style="vertical-align:middle;text-align:center;;width:8%">
                                    <input id='soluong'
                                           type='number'
                                           style='width:100%;padding-left:10px;text-align:center'
                                           Value=''>
                                </td>
                                <td style="vertical-align:middle;text-align:center;;width:8%">
                                    <input id='dongia'
                                           type='text' readonly
                                           style='width:100%;padding-left:10px;text-align:center'
                                           Value=''>
                                </td>
                                <td style="vertical-align:middle;text-align:center;;width:8%">
                                    <input id='tongtien'
                                           type='text' readonly
                                           style='width:100%;padding-left:10px;text-align:center'
                                           Value=''>
                                </td>
                                <td style="vertical-align:middle;text-align:center;;width:3%">
                                    <button id='btKethuoc' class='btAction_kedon' onclick='kedonthuoc()'
                                            style='width:100%;'>&#8595;
                                    </button>
                                </td>
                            </tr>
                        </table>
                        <table id='dsDonThuoc' class='tb_danhsach'></table>
                        <table class='tb_danhsach' id="tb_ds_dichvu" style="display: none">
                            <tr style='background-color:#41c0f2'>
                                <td style="vertical-align:middle;text-align:center;width:3%">STT</td>
                                <td style="vertical-align:middle;text-align:center;width:30%">Tên dịch vụ</td>
                                <td style="vertical-align:middle;text-align:center;;width:10%">ĐVT</td>
                                <td style="vertical-align:middle;text-align:center;;width:8%">Số lượng</td>
                                <td style="vertical-align:middle;text-align:center;;width:8%">Đơn giá</td>
                                <td style="vertical-align:middle;text-align:center;;width:8%">Thành tiền</td>
                                <td style="vertical-align:middle;text-align:center;;width:3%">
                                    <img style="vertical-align:middle" src="./images/add.png" onclick="hien_thi_chon_dich_vu()" title='Thêm chi phí'>					
								</td>
                            </tr>
                        </table>
                        <table id='dsDichVu' class='tb_danhsach'></table>

                    </td>
                </tr>
            </table>
        </td>
        <td style='width:20%;vertical-align:top'>
            <table class='table_lichsu' style='width:100%; border-spacing: 1px;border-collapse: separate;'></table>
        </td>
    </tr>
</table>

<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
    <tr>
        <td style='width:15%'>
            <button style='width:100%;' class='btAction' id='btTaoHoSoMoi'><img style='vertical-align:middle'
                                                                                src='./images/iconfinder_application_form_add_35648.png'>
                Tạo đơn mới
            </button>
        </td>
        <td style='width:10%' hidden class='nhomluuthuoc'>
            <button style='width:100%;' class='btAction' id='btSaveDonThuocMoi'><img style='vertical-align:middle'
                                                                                     src='./images/iconfinder_save_101253.png'>
                Lưu
            </button>
        </td>
        <td style='width:15%' hidden class='nhomluuthuoc'>
            <button style='width:100%;' class='btAction' id='btSaveVaInDonThuocMoi'><img style='vertical-align:middle'
                                                                                         src='./images/printer.png'> Lưu
                và in
            </button>
        </td>
        <td style='width:10%' class='nhomluuphieukhamthai' >
            <button style='width:100%;' onclick="luukhamthai('khamthai',0)" class='btAction' id='btSavephieukhamthai'><img style='vertical-align:middle'
                                                                                     src='./images/iconfinder_save_101253.png'>
                Lưu
            </button>
        </td>
        <td style='width:15%' class='nhomluuphieukhamthai'>
            <button style='width:100%;'  onclick="luukhamthai('khamthai',1)"  class='btAction' id='btSaveVaInphieukhamthai'><img style='vertical-align:middle'
                                                                                         src='./images/printer.png'> Lưu
                và in
            </button>
        </td>
        <td style='width:15%' class='nhomluuphieukhamthai'>
            <button style='width:100%;' class='btTimkiem' onclick='lammoi()' id='btlammoiphieukhamthai'><img style='vertical-align:middle'
                                                                                         src='./images/icons8-repeat-16.png'>làm mới phiếu
            </button>
        </td>		
        <td style='width:10%' hidden class='nhomluuphieukhamphu' >
            <button style='width:100%;' class='btAction'  onclick="luukhamthai('khamphu',0)" id='btSavephieukhamphu'><img style='vertical-align:middle'
                                                                                     src='./images/iconfinder_save_101253.png'>
                Lưu
            </button>
        </td>
        <td style='width:15%' hidden  class='nhomluuphieukhamphu'>
            <button style='width:100%;' class='btAction' onclick="luukhamthai('khamphu',1)" id='btSaveVaInphieukhamphu'><img style='vertical-align:middle'
                                                                                         src='./images/printer.png'> Lưu
                và in
            </button>
        </td>
        <td style='width:15%' class='nhomluuphieukhamphu'>
            <button style='width:100%;' class='btTimkiem'  onclick='lammoi()' id='btlammoiphieukhamphu'><img style='vertical-align:middle'
                                                                                         src='./images/icons8-repeat-16.png'>làm mới phiếu
            </button>
        </td>
        <td style='width:10%;display:none' class='nhomluuphieukhamhiemmuon'>
            <button style='width:100%;' class='btAction' onclick="luukhamthai('khamhiemmuon',0)" id='btSavephieukhamhiemmuon'><img style='vertical-align:middle'
                                                                                     src='./images/iconfinder_save_101253.png'>
                Lưu
            </button>
        </td>
        <td style='width:15%;display:none' class='nhomluuphieukhamhiemmuon'>
            <button style='width:100%;' class='btAction' onclick="luukhamthai('khamhiemmuon',1)" id='btSaveVaInphieukhamhiemmuon'><img style='vertical-align:middle'
                                                                                         src='./images/printer.png'> Lưu
                và in
            </button>
        </td>
        <td style='width:15%;display:none' class='nhomluuphieukhamhiemmuon'>
            <button style='width:100%;' class='btTimkiem' onclick='lammoi()' id='btlammoiphieukhamhiemmuon'><img style='vertical-align:middle'
                                                                                         src='./images/icons8-repeat-16.png'>làm mới phiếu
            </button>
        </td>
        <td style='width:10%;display:none' class='nhomluuphieukhamnamkhoa'>
            <button class='btAction' id='btSavephieukhamnamkhoa' onclick='luuNamKhoa(0)' style='width:100%'>Lưu</button>
        </td>
        <td style='width:15%;display:none' class='nhomluuphieukhamnamkhoa'>
            <button class='btAction' id='btSaveVaInphieukhamnamkhoa' onclick='luuNamKhoa(1)' style='width:100%'>Lưu và in</button>
        </td>
        <td style='width:15%;display:none' class='nhomluuphieukhamnamkhoa'>
            <button class='btAction' id='btInphieukhamnamkhoa' onclick='namKhoaIn()' style='width:100%;display:none'>In phiếu nam khoa</button>
        </td>
        <td style='width:15%'>
            <button style='width:100%;'  onclick="Inchidinh()"  class='btAction' id='btinchidinh'><img style='vertical-align:middle'
                                                                                         src='./images/printer.png'>In chỉ định
            </button>
        </td>	
        <td style='width:12%'>
            <button style='width:100%;' onclick='Clear_donthuoc()' class='btTimkiem' id='btHuyDonThuocMoi'><img
                        style='vertical-align:middle' src='./images/iconfinder_edit-clear_15273.png'> Xóa đơn
            </button>
        </td>
        <td style='width:12%'>
            <button style='width:100%;' class='btTimkiem' id='btQuayLai'><img style='vertical-align:middle'
                                                            src='./images/iconfinder_42_62699.png'>
                Quay lại
            </button>
        </td>
        <td style='width:12%' hidden class='nhomluuthuoc'>
            <button style='width:100%;' class='btHuy' id='btHuyHoSoMoi'><img style='vertical-align:middle'
                                                                             src='./images/iconfinder_edit-delete_43783.png'>
                Hủy khám
            </button>
        </td>
        <td></td>
    </tr>
    <tr>
        <td colspan='8' style='vertical-align:middle'></td>
    </tr>
</table>
<div id='formmau_f' >
	<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
		<tr>
			<td style='width:120px'>Nhập tên mẫu:</td>
			<td><input id='tenmau' type='text' style='width:100%;padding-left:10px' Value=''></td>
			<td style='width:120px'>
				<button style='width:100%;' class='btAction' onclick='Luumau()' id='btluumau'><img style='vertical-align:middle'
																						 src='./images/iconfinder_save_101253.png'>
					Lưu
				</button>			
			</td>
		</tr>
		<tr>
			<td></td>
			<td colspan='2' style='color:blue'>Nhập tên mẫu vào ô và bấm lưu lại</td>
		</tr>
	</table>
</div>
<div id='s_formmau_f' >
	<table border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
		<tr>
			<td style='width:120px'>Tìm tên mẫu:</td>
			<td><input id='s_tenmau' type='text' style='width:100%;padding-left:10px' Value=''></td>
			<td style='width:120px'>
				<button style='width:100%;' class='btTimkiem' onclick='molisformmau()' ><img style='vertical-align:middle'
																						 src='./images/iconfinder_find_18655.png'>
					Tìm 
				</button>			
			</td>
		</tr>
	</table>
	<table border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;' >
		<tr>
			<td colspan='4' style='vertical-align:top;' >
				<br>
				<table border='0' style='width:100%;' >
					<tr>
						<td class='sitebar' style='width:200px;text-align:center'>DANH SÁCH </td>
						<td style='border-bottom:3px #15a3db solid'></td>
					</tr>
				</table>
				<div id='fr_dmformmau' style='width:100%'></div>
			</td>
		</tr>
	</table>
</div>
