//Gọi hàm load đồng hồ động
    var int=self.setInterval(function(){clock()},1000);
    //Mảng lượng dùng thuốc
     var arr_luongdungthuoc = [
                                "1",
                                "1/2",
                                "1/3",
                                "2/3"
                                ];
    //Thời gian đo sinh hiệu
    function clock()
    {
        var d=new Date();
        var t= d.getDate()+ "/" + (d.getMonth()+1) + "/" + d.getFullYear() + " - " +  d.toLocaleTimeString();
        $(".clock").html(t);
    }
    var showDetail2 = 0;
    //Lưu toa
    function KetThucPhienKham(intoa)
    {
        if($('#icdchandoanchinh').val().trim() == '' || $('#chandoanchinh').val().trim() == '')
        {
            jAlert('Chưa có <strong>chẩn đoán</strong> bệnh');
        }
        else
        {
            //kiểm tra còn chỉ định dịch vụ chưa đi thực hiện
            $.ajax({
                    type: 'POST',
                    url: "phieukham_kiemtra_chidinhdichvu.php",
                    cache: false,
                    data: {_mapk: '<?php echo $mapk ?>',_mahs: '<?php echo $mahs ?>'},
                    success : function(data){
                        if(data)
                        {
                            var url = "benh-nhan-kham-xu-ly-<?php echo $_GET['mapk']; ?>-<?php echo $_GET['mahs'] ?>-khong-in-toa";
                            if(intoa=='in') url = "benh-nhan-kham-xu-ly-<?php echo $_GET['mapk']; ?>-<?php echo $_GET['mahs'] ?>-in-toa";
                            document.location.replace(url);
                        }
                        else
                        {
                            jAlert(data);
                        }
                }
            });
        }
    }
    //Load kho thuốc theo đối tượng
    function setTenKhoThuoc()
    {
        switch('<?php echo $data_hso["0"]["maloaihs"]; ?>')
        {
            case 'BH':
                return 'BHYT';
                break;
            case 'DV':
                return 'NHATHUOC';
                break;
            case 'TE':
                return 'BHYT';
                break;
            case 'BV':
                return 'BVSK';
                break;
        }
    }
    //Load tên thuốc
    function setKieuTenThuoc()
    {
        if($("#typeAuto1").is(':checked')){
            var tenbietduoc = true; //Tìm tên thuốc theo tên gốc
        }
        if($("#typeAuto2").is(':checked')){
            var tenbietduoc = false; //Tìm tên thuốc theo tên gốc
        }
        return tenbietduoc;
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
                        }
                }
            });
        }
    }
    //fix textarea
    function auto_grow(element) 
    {
        element.style.height = "5px";
        element.style.height = (element.scrollHeight)+"px";
    }
    //fix textarea
    function FitToContent(id, maxHeight)
    {
        var text = id && id.style ? id : document.getElementById(id);
        if ( !text )
        return;

        var adjustedHeight = text.clientHeight;
        if ( !maxHeight || maxHeight > adjustedHeight )
        {
              adjustedHeight = Math.max(text.scrollHeight, adjustedHeight);
              if ( maxHeight )
                 adjustedHeight = Math.min(maxHeight, adjustedHeight);
              if ( adjustedHeight > text.clientHeight )
                 text.style.height = adjustedHeight + "px";
                 }
    }
    //Danh sách sinh hiệu mới nhất
    function loadDauHieuSinhTon()
    {//Hàm load danh sach vào thẻ div.GiaTriSinhTon  
        $.ajax({
            type: 'POST',
            url: '../lp-dau-hieu-sinh-ton/dsDauHieuSinhTon.php',
            cache: false,
            data: {_mabn:'<?php echo $mabn; ?>',_mapk:'<?php echo $mapk; ?>'},
            success : function(data){
                $('.GiaTriSinhTon').html(data);
            }
        });
    }
    //Tương tác thuốc
    function KiemTraTuongTacThuoc()
    {//Kiểm tra tuong7tac1 thuốc
        $.ajax({
            type: 'POST',
            url: 'donthuoctemp_tuongtac.php',
            cache: false,
            data: {_mapk:'<?php echo $mapk; ?>'},
            success : function(data){
                if(data!=000){
                    $('#fr-canhbao').fadeIn(500);   
                    $('#noidung-canhbao').html(data);   
                }
                else{
                    $('#fr-canhbao').fadeOut(500);   
                    $('#noidung-canhbao').html('');
                }
            }
        });
    }
    //Danh sách thuốc trong toa
    function loadDonThuoc()
    {//Hàm load danh sach chi tiết toa thuốc vào thẻ div.DonThuoc
        $.ajax({
            type: 'POST',
            url: 'dsChiTietDonThuoc.php',
            cache: false,
            data: {_mapk:'<?php echo $mapk; ?>'},
            success : function(data){
                $('.DonThuoc').html(data);
                KiemTraTuongTacThuoc();
            }
        });
    }
    //autu SAVE phiếu khám
    function savePhieuKham()
    {          
        $.ajax({
            type: 'POST',
            url:  'phieukham_save_ajax.php', // Save 
            data: 
            {
                    _mapk:             '<?php echo $mapk; ?>',
                    _trieuchung:       $('#trieuchung').val(),
                    _chandoansobo:     $('#chandoansobo').val(),
                    _chandoan:         $('#chandoanchinh').val(),
                    _icdchandoan:      $('#icdchandoanchinh').val(),
                    _chandoankem1:     $('#chandoankem1').val(),
                    _icdchandoankem1:  $('#icdchandoankem1').val(),
                    _chandoankem2:     $('#chandoankem2').val(),
                    _icdchandoankem2:  $('#icdchandoankem2').val(),
                    _loidanbs:          $('#loidanbs').val(),
                    _chidinhdieutri:    $('#chidinhdieutri').val(),
                    _thongtintaikham:   $('#tttaikham').val(),
                    _ngaytaikham:       $('#txtCalendar').val() 
            }
        }); 
    }
    //kiểm tra trước khi kê toa
    function KiemTraSoLuongThuoc(dv1,dv2,solan,soluong,soluongdung)
    {
        if(soluong == soluongdung && solan>1 && dv1==dv2)
        {
            jAlert('Số lần dùng không hợp lý!');
            $('#solan').focus();
            return false;
        }
        if( dv1==dv2 && soluong<soluongdung)
        {
            jAlert('Lượng thuốc dùng <b>lớn hơn</b> lượng thuốc ra toa!');
            $('#soluongdung').focus();
            return false;
        }
        if( dv1==dv2 && soluong<soluongdung*solan)
        {
            jAlert('Lượng thuốc dùng <b>lớn hơn</b> lượng thuốc ra toa!'); 
            return false;
        }
    }
    //Reset lại các input form nhập thuốc
    function clearInputThuoc()
    {
        $('#thuoc :input[type=text],#thuoc :input[type=number]').each(function(){
            $(this).val('');
            $(this).removeClass('error');
            //$('.huongdan1').val('ngày');
            $('.huongdan2').val('lần, mỗi lần');  
        });    
    }
    //
    function ShowDialog(modal)
    {
      $('#overlay').show();
      $('#dialog').fadeIn(300);

      if (modal)
      {
         $('#overlay').unbind('click');
      }
      else
      {
         $('#overlay').click(function (e)
         {
            HideDialog();
         });
      }
    }
    //
    function HideDialog()
    {
      $('#overlay').hide();
      $('#dialog').fadeOut(300);
    }
    //
    $(function()
    {
        jAlert('<?php echo $alert_ngaygannhat; ?>');
        
        //kiểm tra form
        $.validator.messages.required = "";
        $.validator.messages.number = "";
        //
        $('.TuDien_ICD10').validate();
        //
        $('#ChuyenTuyen_BHYT').validate();
        //
        $('#thuoc').validate();
        //
        loadDauHieuSinhTon();
        //
        loadDonThuoc();
        //
        $(document).tooltip();
        //
        $('#tabs').tabs();
        //
        $('#tabs').hide('');
        //
        $("#chkNgay_TheTrang").click(function(){$('input.NgayDo').val('');  if($(this).is(':checked')){$('#NgayDoTheTrang').hide(1);}else{$('#NgayDoTheTrang').fadeIn(1);}});
        $("#chkNgay_ThiLuc").click(function(){$('input.NgayDo').val('');if($(this).is(':checked')){$('#NgayDoThiLuc').hide(1);}else{$('#NgayDoThiLuc').fadeIn(1);}});
        $("#chkNgay_SinhHieu").click(function(){$('input.NgayDo').val('');  if($(this).is(':checked')){$('#NgayDoSinhHieu').hide(1); }else{$('#NgayDoSinhHieu').fadeIn(1);}});
        $('.NgayDo').datetimepicker({lang:'vi',step:5,format:'d/m/Y H:i'});
        //Sự kiện onchange cho từng input (auto Save Phiếu Khám)
            $('#trieuchung').change(function(){ savePhieuKham();});
            $('#chandoansobo').change(function(){ savePhieuKham();});$('#chandoansobo').blur(function(){ savePhieuKham();});
            $('#chandoanchinh').change(function(){ savePhieuKham();});$('#chandoanchinh').blur(function(){ savePhieuKham();});
            $('#icdchandoanchinh').change(function(){ savePhieuKham();});$('#icdchandoanchinh').blur(function(){ savePhieuKham();});
            $('#chandoankem1').change(function(){ savePhieuKham();});$('#chandoankem1').blur(function(){ savePhieuKham();});
            $('#icdchandoankem1').change(function(){ savePhieuKham();});$('#icdchandoankem1').blur(function(){ savePhieuKham();});
            $('#chandoankem2').change(function(){ savePhieuKham();});$('#chandoankem2').blur(function(){ savePhieuKham();});
            $('#icdchandoankem2').change(function(){ savePhieuKham();});$('#icdchandoankem2').blur(function(){ savePhieuKham();});
            $('#loidanbs').change(function(){ savePhieuKham();});$('#loidanbs').blur(function(){ savePhieuKham();});
            $('#chidinhdieutri').change(function(){ savePhieuKham();});$('#chidinhdieutri').blur(function(){ savePhieuKham();});
            $('#tttaikham').change(function(){ savePhieuKham();});$('#tttaikham').blur(function(){ savePhieuKham();});
            $('#txtCalendar').change(function(){ savePhieuKham();});$('#txtCalendar').blur(function(){ savePhieuKham();});
        //
        $('#Detail').addClass('classDetail');
        //
        $('#Detail').click(function(){ if(showDetail2 == 0){ $('#tabs').fadeIn(500); showDetail2 = 1; $('#Detail').removeClass('classDetail'); } else { $('#tabs').fadeOut(500);
                showDetail2 = 0;
                $('#Detail').addClass('classDetail');
            }
        });
        //
        $('#tab-container').easytabs();
        //
        $('.ngaytaikham').datepicker({yearRange: '<?php echo date("Y"); ?>:<?php echo date("Y") + 1; ?>'});
        //
        $('#loidanbs').keyup(function(e){ GoTat('#loidanbs',e);FitToContent(this,300);auto_grow(this);});
        //
        $('#trieuchung').keyup(function(e){ GoTat('#trieuchung',e);FitToContent(this,300);auto_grow(this);});
        //
        $('#trieuchung').change(function(){ $('#chuyentuyen_lamsang').val($(this).val())});
        //
        $('#trieuchung').blur(function(){ $('#chuyentuyen_lamsang').val($(this).val())});
        //
        $('#tttaikham').keyup(function(e){ GoTat('#tttaikham',e);FitToContent(this,300);auto_grow(this);});
        //
        $('#chuyentuyen_lamsang').keyup(function(e){ GoTat('#chuyentuyen_lamsang',e);});
        //
        $('#chuyentuyen_lamsang').change(function(){ $('#trieuchung').val($(this).val())});
        $('#chuyentuyen_lamsang').blur(function(){ $('#trieuchung').val($(this).val())});
        //
        $('#chuyentuyen_canlamsang').keyup(function(e){ GoTat('#chuyentuyen_canlamsang',e);});
        //
        $('#chuyentuyen_thuocdung').keyup(function(e){ GoTat('#chuyentuyen_thuocdung',e);});
        //
        $('#chuyentuyen_tinhtrangbn').keyup(function(e){ GoTat('#chuyentuyen_tinhtrangbn',e);});
        //
        $('#chuyenvien_huongdieutri').keyup(function(e){ GoTat('#chuyenvien_huongdieutri',e);});
        //
        $('#chuyentuyen_phuongtien').keyup(function(e){ GoTat('#chuyentuyen_phuongtien',e);});
        //
        $('#chuyentuyen_nguoithan').keyup(function(e){ GoTat('#chuyentuyen_nguoithan',e);});
        //
        //Xóa các chẩn đoán
        $(".xoaICD10_1").click(function(){$('#icdchandoanchinh').val('');$('#chandoanchinh').val('');});
        $(".xoaICD10_2").click(function(){ $('#icdchandoankem1').val('');$('#chandoankem1').val('');});
        $(".xoaICD10_3").click(function(){ $('#icdchandoankem2').val(''); $('#chandoankem2').val('');});
        //
        $( '#LichSuKhamBenh' ).dialog({
            autoOpen: false,
            modal: true,
            minWidth: 800,
            minHeight: 500
        });
        //
        //Click xem hồ sơ cũ --> hiện lịch sử khám bệnh
        $('#xemhosocu').click(function() {
            $( '#LichSuKhamBenh' ).dialog('open');
        });
        //
        $("input.showICD10").click(function()
        {
            $('#vitritim').val($(this).attr('val'));
            $('#chitiet_icd10').html('');
            $('#ma_icd10').val('');
            $('#ten_icd10').val('');
            ShowDialog(false);   // Có/không cho click chuột ra bên ngoài 
        });
        //
        $('#btnClose').click(function(){ HideDialog(); });
        //
        $('#ChonICD10').click(function()
        {
        if($('.TuDien_ICD10').valid())
        {
              jConfirm("Bạn có muốn lưu icd bệnh này vào sổ tay không ?",'Thông báo',function(r){
                 if(r)
                 {
                     $.ajax({
                        type: "POST",
                        url: "sotaychandoan_them_ajax.php",
                        data: {
                                tenchandoan:$('#ten_icd10').val(),
                                icd10:$('#ma_icd10').val()
                        },
                        beforeSend:function(){
                            $(".loading").fadeIn(1);  
                        },
                        success: function(data){
                            if(!data)
                            {
                                 jAlert('Đã thêm vào sổ tay chẩn đoán của bạn!','Thông báo');
                                 if($('#vitritim').val()==1){$('#icdchandoanchinh').val($('#ma_icd10').val());$('#chandoanchinh').val($('#ten_icd10').val());}
                                 if($('#vitritim').val()==2){$('#icdchandoankem1').val($('#ma_icd10').val());$('#chandoankem1').val($('#ten_icd10').val());}
                                 if($('#vitritim').val()==3){$('#icdchandoankem2').val($('#ma_icd10').val());$('#chandoankem2').val($('#ten_icd10').val());}
                                 $('#vitritim').val('');
                                 $('#ma_icd10').val('');
                                 $('#ten_icd10').val('');
                                 HideDialog();
                            }
                            if(data)
                            {
                                jAlert('Chẩn đoán này đã có trong sổ tay!');
                                if($('#vitritim').val()==1){$('#icdchandoanchinh').val($('#ma_icd10').val());$('#chandoanchinh').val($('#ten_icd10').val());}
                                if($('#vitritim').val()==2){$('#icdchandoankem1').val($('#ma_icd10').val());$('#chandoankem1').val($('#ten_icd10').val());}
                                if($('#vitritim').val()==3){$('#icdchandoankem2').val($('#ma_icd10').val());$('#chandoankem2').val($('#ten_icd10').val());}
                                $('#vitritim').val('');
                                $('#ma_icd10').val('');
                                $('#ten_icd10').val('');
                                HideDialog();
                            }
                            savePhieuKham();
                        }
                    }); 
                  }
                  else
                  {
                     if($('#vitritim').val()==1){$('#icdchandoanchinh').val($('#ma_icd10').val());$('#chandoanchinh').val($('#ten_icd10').val());}
                     if($('#vitritim').val()==2){$('#icdchandoankem1').val($('#ma_icd10').val());$('#chandoankem1').val($('#ten_icd10').val());}
                     if($('#vitritim').val()==3){$('#icdchandoankem2').val($('#ma_icd10').val());$('#chandoankem2').val($('#ten_icd10').val());}
                     $('#vitritim').val('');
                     $('#ma_icd10').val('');
                     $('#ten_icd10').val('');
                     HideDialog();
                     savePhieuKham();
                  } 
              });
          }
        });
        //
        $("#chuyentuyen_tenbv").autocomplete({
            source: "../lp-tiep-nhan-kham/dmbenhvien_auto.php",
            minLength: 0,
            select: function(event, ui){
                $('#chuyentuyen_mabv').val(ui.item.id); 
            }
        });
        //autocompete theo tên bệnh icd10
        $("#soluongdung").autocomplete({
            source: arr_luongdungthuoc,
            minLength: 0
        });
        //autocompete theo tên bệnh icd10
        $("#ten_icd10").autocomplete({
                source: 'icd10_ten.php',
                minLength: 0,
                focus: function(event, ui) {
                    return false;
                },
                select: function(event, ui) {
                    $('#ma_icd10').val(ui.item.id);
                    $('#chitiet_icd10').html(ui.item.chitiet);
                },
                appendTo: "#dialog"
        });
        //autocompete theo tên mã icd10
        $("#ma_icd10").autocomplete({
                source: "icd10_ma.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#ten_icd10').val(ui.item.id); 
                    $('#chitiet_icd10').html(ui.item.chitiet);
                },
                appendTo: "#dialog"
        });    
        //autocompete theo tên bệnh icd10
        $("#chandoansobo").autocomplete({
                source: "icd10_ten_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    savePhieuKham();
                }
        });
        //
        $("#chuyentuyen_chandoan").autocomplete({
                source: "icd10_ten_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#icdchandoanchinh').val(ui.item.id);
                    $('#chandoanchinh').val(ui.item.value);
                    savePhieuKham();
                }
        });
        //
        $("#chandoanchinh").autocomplete({
                source: "icd10_ten_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#icdchandoanchinh').val(ui.item.id);
                    $('#chuyentuyen_chandoan').val(ui.item.value);
                    savePhieuKham();
                }
        });
        //
        $("#chandoankem1").autocomplete({
                source: "icd10_ten_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#icdchandoankem1').val(ui.item.id);
                    savePhieuKham();
                }
        });
        //
        $("#chandoankem2").autocomplete({
                source: "icd10_ten_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#icdchandoankem2').val(ui.item.id);
                    savePhieuKham();
                }
        });
        //autocompele theo mã bệnh icd10
        $("#icdchandoanchinh").autocomplete({
                source: "icd10_ma_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#chandoanchinh').val(ui.item.id);
                    savePhieuKham();
                }
        });
        //
        $("#icdchandoankem1").autocomplete({
                source: "icd10_ma_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#chandoankem1').val(ui.item.id);
                    savePhieuKham();
                }
        });
        //
        $("#icdchandoankem2").autocomplete({
                source: "icd10_ma_sotay.php",
                minLength: 0,
                select: function(event, ui) {
                    $('#chandoankem2').val(ui.item.id);
                    savePhieuKham();
                }
        });
        //
        $("#donvidung").autocomplete({
                source: "donvithuoc_auto.php",
                minLength: 0
        });
        //
        $("#cachdung").autocomplete({
                source: "cachdungthuoc_auto.php",
                minLength: 0/*,
                select: function(event, ui){
                    $(this).val('ngày ' + ui.item.value); 
                }*/
        });
        //
        $("#ghichu").autocomplete({
                source: "ghichuketoa_auto.php",
                minLength: 0
        });
        //
        $(".tabs-chuyentuyen").click(function(){
                $("#khambenhngoaitru").hide();
        });
        //
        $(".tabs-canlamsang, .tabs-kedonthuoc").click(function(){
                $("#khambenhngoaitru").show();
        });
        //
        $("#tenthuoc").autocomplete({
                source: function(request, response){
                    $.ajax({
                        dataType: "json",
                        type: "GET",
                       //receives json array answer from the url
                        url: "thuocketoa_auto.php",
                        data: {
                            term: request.term,
                            kieu: setKieuTenThuoc(),
                            makho: setTenKhoThuoc()
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                },
                minLength: 0,
                select: function(event, ui) {
                    $('#tenthuoc').val(ui.item.view);
                    $('#mathuoc').val(ui.item.id);
                    $('#donvi').val(ui.item.donvi);
                    $('#makho').val(ui.item.makho);
                    $('#cachdung').val('uống');
                    $('#donvidung').val('viên');
                    $('#soluong').focus();
                    event.preventDefault();
                    if(event.keyCode=='9'){
                        $('#soluong').focus();
                    } 
                    $.ajax({
                        type: "POST",
                        url: "donthuoctemp_kiemtrathuoc_ajax.php",
                        data:{ 
                            mathuoc: ui.item.id,
                            mapk:'<?php echo $mapk; ?>'
                        }, 
                        success: function(data){   
                            if(data=='tontai') jAlert("Thuốc <b>" + $("#tenthuoc").val() + "</b> hoặc thành phần hoạt chất đã có trong toa!");
                        }
                    });
                }
            });
        //
        // click vào btn thêm thuốc vào toa
        $("#ThemThuoc").click(function(){//Xử lý khi click thêm thuốc 
            if($("#thuoc").valid())// Kiểm tra trước khi xử lý
            {              
                var dv1 = $('#donvi').val();
                var dv2 = $('#donvidung').val();
                var solan = $('#solan').val();
                var soluong = $('#soluong').val();
                var soluongdung; 
                switch($('#soluongdung').val()){
                    case '1/2':  
                        soluongdung = 1/2;
                        break;
                    case '1/3':  
                        soluongdung = 1/3;
                        break;
                    case '1/4':  
                        soluongdung = 1/4;
                        break;
                    case '1/5':  
                        soluongdung = 1/5;
                        break;
                    case '1/6':  
                        soluongdung = 1/6;
                        break;
                    case '1/7':  
                        soluongdung = 1/7;
                        break;
                    case '1/8':  
                        soluongdung = 1/8;
                        break;
                    case '1/9':  
                        soluongdung = 1/9;
                        break;
                    case '1/10':  
                        soluongdung = 1/10;
                        break;
                    case '2/3':  
                        soluongdung = 2/3;
                        break;
                    case '3/4':  
                        soluongdung = 3/4;
                        break;
                    case '4/5':  
                        soluongdung = 4/5;
                        break;
                    default:
                        if(isNaN($('#soluongdung').val())==true || $('#soluongdung').val()=="" || $('#soluongdung').val()==0){
                            $('#soluongdung').addClass('error');return false;
                        }else{soluongdung=$('#soluongdung').val();$('#soluongdung').removeClass('error');}
                        break;
                }  
                                
                if(KiemTraSoLuongThuoc(dv1,dv2,solan,soluong,soluongdung)==false) return false;
                
                $.ajax({
                    type: "POST",
                    url: "donthuoctemp_them_ajax.php",
                    data:{ 
                        data:$("#thuoc :input").serialize(),
                        mapk:'<?php echo $mapk; ?>'
                    },
                    beforeSend:function(){
                            $(".loading").fadeIn(1);  
                        }, 
                    success: function(data){ //jAlert(data); 
                        switch(data){
                            case 'ok':
                                 loadDonThuoc();//Load lại danh sách
                                 clearInputThuoc();//Xoa trắng input để nhập liệu tiếp
                                 $('#tenthuoc').focus();//Trỏ chuột vào input bắt đầu nhập tiếp
                                 break;
                            case'tontai':
                                jAlert("Thuốc <b>" + $("#tenthuoc").val() + "</b> hoặc thành phần hoạt chất đã có trong toa!");
                                break;
                            case false:
                                jAlert("Số lượng thuốc <b>" + $("#tenthuoc").val() + "</b> trong kho còn <b>"+ data +"</b> " + $('#donvi').val() + " không đủ đáp ứng. Vui lòng kiểm tra lại...");
                                break;
                        }          
                    }
                });
            } 
        });
        //
        //Click vào btn xóa 1 thuốc dưới toa thuốc
        $('img.xoachitiet').livequery('click',function(){
            $.ajax({
                type: "POST",
                url: "donthuoctemp_xoa_ajax.php",
                data: {_id:$(this).attr("val")},
                success : function(data){
                    loadDonThuoc();
                }
            }); 
        });
        //
        //Cập nhật lại số lượng trên toa
        $("input.UpdateSoLuong").livequery('change',function(){
            if(isNaN($(this).val())==true || $(this).val()=="" || $(this).val()<=0){$(this).addClass('error');return false;}else{$(this).removeClass('error');}

                $.ajax({
                    type: "POST",
                    url: "donthuoctemp_soluong_ajax.php", // Save vào bảng temp
                    data: {
                         _id:$(this).attr('val'),
                         _soluong:$(this).val() 
                    },
                    success: function(data){ //jAlert(data); 
                        if(isNaN(data)==false){ 
                            jAlert("Số lượng thuốc <b>" + $("#tenthuoc").val() + "</b> trong kho còn <b>"+ data +"</b> " + $('#donvi').val() + " không đủ đáp ứng! Vui lòng kiểm tra lại..."); 
                        }
                        loadDonThuoc();  
                    }
                });
        });
        //
        //Cập nhật số lần uống
        $("input.UpdateSoLan").livequery('change',function(){
            
            if(isNaN($(this).val())==true || $(this).val()=="" || $(this).val()<=0){$(this).addClass('error');return false;}else{$(this).removeClass('error');}
            var dv1 = $(this).attr('dvi');
            var dv2 = $(this).attr('dvd');
            var solan = $(this).val();
            var soluong = $(this).attr('sl');
            var soluongdung = $(this).attr('sld');
             
            if(KiemTraSoLuongThuoc(dv1,dv2,solan,soluong,soluongdung)==false) {loadDonThuoc();return false;}

            $.ajax({
                type: "POST",
                url: "donthuoctemp_solan_ajax.php", // Save vào bảng temp
                data: {
                     _id:$(this).attr('val'),
                     _solan:$(this).val() 
                },
                success: function(data){
                    loadDonThuoc();  
                }
            });
        });
        //
        //Cập nhật số lượng thuốc để uống
        $("input.UpdateSoLuongDung").livequery('change',function(){
            var dv1 = $(this).attr('dvi');
            var dv2 = $(this).attr('dvd');
            var solan = $(this).attr('slan');
            var soluong = $(this).attr('sl');
            var soluongdung;              
            switch($(this).val()){
                case '1/2':  
                    soluongdung = 1/2;
                    break;
                case '1/3':  
                    soluongdung = 1/3;
                    break;
                case '1/4':  
                    soluongdung = 1/4;
                    break;
                case '1/5':  
                    soluongdung = 1/5;
                    break;
                case '1/6':  
                    soluongdung = 1/6;
                    break;
                case '1/7':  
                    soluongdung = 1/7;
                    break;
                case '1/8':  
                    soluongdung = 1/8;
                    break;
                case '1/9':  
                    soluongdung = 1/9;
                    break;
                case '1/10':  
                    soluongdung = 1/10;
                    break;
                case '2/3':  
                    soluongdung = 2/3;
                    break;
                case '3/4':  
                    soluongdung = 3/4;
                    break;
                case '4/5':  
                    soluongdung = 4/5;
                    break;
                default:
                    if(isNaN($(this).val())==true || $(this).val()=="" || $(this).val()==0){
                        $(this).addClass('error');loadDonThuoc();return false;
                    }else{soluongdung=$(this).val();$(this).removeClass('error');}
                    break;
            }
             
            if(KiemTraSoLuongThuoc(dv1,dv2,solan,soluong,soluongdung)==false) {loadDonThuoc();return false;}
 
            $.ajax({
                type: "POST",
                url: "donthuoctemp_soluongdung_ajax.php", // Save vào bảng temp
                data: {
                     _id:$(this).attr('val'),
                     _soluongdung:$(this).val() 
                },
                success: function(data){
                    loadDonThuoc();  
                }
            });
        });
        //
        $('#tenthuoc').change(function(){
              $('#soluong').focus();        
        });
        //
        $('.huongdan2').keyup(function(e){
            if(e.keyCode == 9){
              $('#soluongdung').focus();
            }        
        });
        //
        //chọn toa thuốc mẫu
        $("select.toathuocmau").change(function(){
              if($(this).val()!="")// có chọn toa thuốc mẫu
              {
                    
                    $.ajax({
                        type: "POST",
                        url: "donthuoctemp_phacdo_ajax.php", // Save vào bảng temp
                        data: {mapd:$(this).val(),mapk:'<?php echo $mapk ?>'},
                        beforeSend:function(){
                            $(".loading").fadeIn('1');  
                        },
                        success: function(data){ 
                            loadDonThuoc();
                            $('input.tim_toathuoc').val('');
                        }
                    });
                    $.ajax({
                        type: "POST",
                        url: "donthuoctemp_phacdo_thongtin_ajax.php",
                        data: {mapd:$(this).val()}, 
                        success : function(data){ //jAlert(data)
                            var getData = $.parseJSON(data); 
                            $('#trieuchung').val(getData.trieuchung); 
                            $('#chandoansobo').val(getData.chandoansobo);
                            $('#chandoanchinh').val(getData.chandoanchinh);
                            $('#icdchandoanchinh').val(getData.icdchandoanchinh);
                            $('#loidanbs').val(getData.loidanbs);
                            $('#chidinhdieutri').val(getData.chidinhdieutri);     
                        }
                    });
                    //save thong tin phieu kham
                    savePhieuKham();
              }
              if($(this).val()=="")// chọn lại mặc định, xóa đơn thuốc temp, trả lại thuốc ---> tạo lại toa thuốc
              { 
                    /*$.ajax({
                        type: "POST",
                        url: "dsChiTietDonThuoc_new.php",
                        data: {_mapk:$('#mapk').val()}, 
                        success : function(html){
                            $(".DonThuoc").html(html);
                            $('input.tim_toathuoc').val('');
                        }
                    });*/    
              }
        });
    });