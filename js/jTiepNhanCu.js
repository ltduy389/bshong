    //
    var s_dichvu = null;
    //
    var trangthai_dangky_dichvu = 0;
    function BHYT(inthe)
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
        /*else if($("#PhuongXa_CMND").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>địa chỉ</strong> của bệnh nhân');
        }*/
        else if($("#Nam").val().trim() == '' || $('.tinhtuoi').text().trim() == 'lỗi ngày sinh' || $('.tinhtuoi').text().trim() == 'ngày tháng sai')
        {
            jAlert('Kiểm tra lại <strong>ngày sinh</strong> của bệnh nhân');
        }
        else if($(".the1_bhyt_kytu_12").val().trim() == '' || $(".the1_bhyt_kytu_3").val().trim() == '' || $(".the1_bhyt_kytu_45").val().trim() == '' || $(".the1_bhyt_kytu_67").val().trim() == '' || $(".the1_bhyt_kytu_890").val().trim() == '' || $(".the1_bhyt_5_kytu_cuoi").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ <strong>Mã thẻ BHYT</strong> (15 ký tự)');
        }
        else if($(".the1_bhyt_2_kytu_bv").val().trim() == '' || $(".the1_bhyt_3_kytu_bv").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ <strong>Mã đăng ký KCB ban đầu</strong> (5 ký tự)');
        }
        else if($("#PhuongXa_BHYT").val() == '' || $("#PhuongXa_BHYT").val() == '00000' && $("#CoQuan_BHYT").val().trim() == '')
        {
            jAlert('Chưa nhập địa chỉ đăng ký thẻ BHYT');
        }
        else if($("#the1_NgayThamGia").val() == '' || $("#the1_HanSuDung").val().trim() == '')
        {
            jAlert('Chưa nhập đầy đủ hạn sử dụng thẻ BHYT');
        }
        else
        {
            var url = 'tiep-nhan-benh-nhan-bhyt-3';
            if(inthe=='yes') url = 'tiep-nhan-benh-nhan-bhyt-4';
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }
    }
    //
    function DichVu(inthe)
    {
        if($("#hoten").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>họ tên</strong> của bệnh nhân');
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
        else if($("#DangKyDichVu").val()=='lamdichvu' && s_dichvu == null)
        {
            jAlert('Chưa đăng ký dịch vụ cho bệnh nhân');    
        } 
        else
        {
            var url = 'tiep-nhan-benh-nhan-dv-3';
            if(inthe=='yes' && $("#DangKyDichVu").val().trim() != 'lamdichvu') url = 'tiep-nhan-benh-nhan-dv-4';
            else if(inthe=='no' && $("#DangKyDichVu").val() == 'lamdichvu') url = 'tiep-nhan-benh-nhan-dv-5-' + s_dichvu;
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }
    }
    //
    function Treem(inthe)
    {
        if($("#hoten").val().trim() == '')
        {
            jAlert('Chưa nhập <strong>họ tên</strong> của trẻ em');
            $("#hoten").focus();
        }
        else if($("#GioiTinh").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>giới tính</strong> của trẻ em');
            $("#GioiTinh").focus();
        }
        else if($("#DanToc").val().trim() == '')
        {
            jAlert('Chưa chọn <strong>dân tộc</strong> của trẻ em');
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
            jAlert('Chưa nhập địa chỉ đăng ký thẻ BHYT');
        }
        else if($("#treem_NgayThamGia").val() == '' || $("#treem_HanSuDung").val() == '')
        {
            jAlert('Chưa nhập đầy đủ thời hạn sử dụng thẻ');
        }
        else
        {
            var url = 'tiep-nhan-benh-nhan-tre-em-3';
            if(inthe=='yes') url = 'tiep-nhan-benh-nhan-tre-em-4';
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }
    }
    //
    function BVSK(inthe)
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
            var url = 'tiep-nhan-benh-nhan-bvsk-3';
            if(inthe=='yes') url = 'tiep-nhan-benh-nhan-bvsk-4';
            document.forms["TiepNhanBenhNhan"].action = url;
            document.forms["TiepNhanBenhNhan"].submit();
        }
    }
    //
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
    //
    function loadAvatar()
    {
        $.ajax({
            type: 'POST',
            url: "benhnhan_load_avatar_ajax.php",
            cache: false,
            data: {mabn: '<?php echo $mabn; ?>'},
            success: function(html){ 
                $('.avatar_benhnhan').html(html);
            }
        });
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
                            $(selector).val(terms.join(''));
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
    //
    function loadDanhSachPhongTheoDichVu(madv,selector){
        $.ajax({
            type: "POST",
            url: "dsPhongTheoDichVu.php",
            data: {_madv:madv},
            success: function(html){//jAlert(html);
                $(selector).html(html);
            }
        });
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
                        'plugins' : ['search', 'html_data', 'checkbox', 'types'],
                        'checkbox' : {
                          'two_state' : true // Nessesary to disable default checking childrens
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
                        loadDSDV(s_dichvu);
                        }
                    });
                
                $(".loading").hide();
            }
        });  
    }
    //
    $(function()
    {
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
        });
        $("#voucher").change(function(){ 
            if($(this).val() != '')
                loadDSDV(s_dichvu); 
        });
        //
        document.title = 'TIẾP NHẬN | Tiếp nhận cũ';
        /* Tìm kiếm */
        $('#txtTimDV').keyup(function () { 
            var v = $('#txtTimDV').val();
            $('#jsTree_ChiDinhDichVu').jstree(true).search(v); 
        });
        //
        loadAvatar();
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
        $("a.tabs-2, a.tabs-3, a.tabs-4").click(function(){ 
            $('table.ThongTinDiaChiTheBHYT').hide();
        });
        $("a.tabs-1").click(function(){ 
            $('table.ThongTinDiaChiTheBHYT').fadeIn(1);
        });
        //
        $(".add_the_bhyt").click(function(){ 
            $('#The_BHYT_2').fadeIn('1');
        });
        //
        $(".delete_the_bhyt").click(function(){ 
            $('#The_BHYT_2').hide();
        });
        //
        //$("input.the1_NgayThamGia").datepicker({yearRange: '1950:<?php echo date("Y") + 20; ?>'});
        //$("input.the1_HanSuDung").datepicker({yearRange: '1950:<?php echo date("Y") + 20; ?>'});
        $("input.the1_NgayThamGia").mask("99/99/9999",{placeholder:" "});
        $("input.the1_HanSuDung").mask("99/99/9999",{placeholder:" "});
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
                        if(time_HT_HSD > 0)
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
                        if(time_HT_HSD > 0)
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
        //Xử lý chọn khoa phòng theo madv
        $("#DangKyDichVu_BHYT").chosen({no_results_text:'Không tìm thấy!'}).change(function(){
            loadDanhSachPhongTheoDichVu($(this).val(),'#phong_BHYT');
        });
        $("#DangKyDV_Treem").change(function(){
            loadDanhSachPhongTheoDichVu($(this).val(),'#phongBHYT_Treem');
        });
        $("#DangKyDV_BVSK").change(function(){//jAlert($(this).val())
            loadDanhSachPhongTheoDichVu($(this).val(),'#phongBHYT_BVSK');
        });
        //Chọn Tỉnh --> Load ds các huyện CMND
        $("#TinhThanh_CMND").chosen({no_results_text:'Không tìm thấy!'}).change(function(){//jAlert($(this).val());
            $("span.CMND_TinhThanh").html(this.options[this.selectedIndex].innerHTML);
            $.ajax({
              type: "POST",
              url: 'LayDanhSachQuan.php',
              data: {id: $(this).val(),pos:'CMND'},
              success: function(result){
                  $("#Quan_CMND").html(result);
                  $("#Quan_CMND").trigger("chosen:updated");  
              } 
            });
        });
        //Chọn Tỉnh --> Load ds các huyện BHYT
        $("#TinhThanh_BHYT").chosen({no_results_text:'Không tìm thấy!'}).change(function(){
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
            if($(this).val() != '')
                $("span.CMND_PhuongXa").html(this.options[this.selectedIndex].innerHTML); 
        });
        //Chọn Huyện --> Load ds các phường xã
        $("#PhuongXa_BHYT").chosen({no_results_text:'Không tìm thấy!'}).change(function(){
            if($(this).val() != '' && $("#PhuongXa_BHYT").val() != '00000' && $('#Quan_BHYT').val() != '' && $('#TinhThanh_BHYT').val() != '' && $('#CoQuan_BHYT').val().trim() == '')
            {   
                $('label.BHYT_DiaChi').html(this.options[this.selectedIndex].innerHTML + ' - ' + $('#Quan_BHYT option:selected').text() + ' - ' + $('#TinhThanh_BHYT option:selected').text());
            }
            else
            {
                $('label.BHYT_DiaChi').html($("#CoQuan_BHYT").val());
            }
        });
        //Địa chỉ đăng ký BHYT là cơ quan
        $("#lbCoQuan_BHYT").click(function(){   
            $("#CoQuan_BHYT").val('');$('label.BHYT_DiaChi').html('');$(this).css('text-decoration','line-through');
            if($('#PhuongXa_BHYT').val() != '' && $("#PhuongXa_BHYT").val().trim() != '00000' && $('#Quan_BHYT').val() != '' && $('#TinhThanh_BHYT').val() != '')
            {
                $('label.BHYT_DiaChi').html($('#PhuongXa_BHYT option:selected').text() + ' - ' + $('#Quan_BHYT option:selected').text() + ' - ' + $('#TinhThanh_BHYT option:selected').text());
            }
            if($("#CoQuan_BHYT").val().trim() != '')
            {
                $("#lbCoQuan_BHYT").css('text-decoration','none');
            }
        });
        $("#CoQuan_BHYT").keyup(function(){   
            if($(this).val().trim() != '')
            {
                $("#lbCoQuan_BHYT").css('text-decoration','none');
                $('label.BHYT_DiaChi').html( $(this).val());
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
                success: function(data){
                  $(".treem_5_kytu_cuoi").val(data);    
                } 
            });
        });
        //load dmnghenghiep autocomplete
        $("#NgheNghiep").autocomplete({
            source: "dmnghenghiep_auto.php",
            minLength: 0
        });
        //load dmbenhvien autocomplete KCBBD_BVSK
        $(".KCBBD_BVSK").autocomplete({
            source: "dmbenhvien_auto.php",
            minLength: 0
        });
        //load dmbenhvien autocomplete 
        $("#NoiGioiThieu_BHYT").autocomplete({
            source: "dmbenhvien_auto.php",
            minLength: 0,
            select: function(event, ui) {
                $("input.TraiTuyen_BHYT").prop('checked', false);

                if(event.keyCode=='9'){
                    $('#select.DangKyDV').focus();
                } 
            }
        });
        //load dmbenhvien autocomplete NoiGioiThieu_BHYT_BVSK
        $("#NoiGioiThieu_BHYT_BVSK").autocomplete({
            source: "dmbenhvien_auto.php",
            minLength: 0,
            select: function(event, ui) {
                $("input.TraiTuyen_BHYT").prop('checked', false); 
            }
        });
        //auto-complete-email
        $("#Email").completer({
            separator: "@",
            source: ["gmail.com", "yahoo.com", "hotmail.com", "outlook.com", "live.com", "aol.com", "mail.com"]
        });
        // đổ chức năng gõ tắt vào các input cần thiết
        $('#ThonPho_CMND').keyup(function(e){ GoTat('#ThonPho_CMND',e);});        
        $('#SoNha_CMND').keyup(function(e){ GoTat('#SoNha_CMND',e);});        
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
                namsinh = d.getFullYear() - $(this).val() + 1;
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
        // đổ tên giới tính xuống thề BHYT
        $("#GioiTinh").change(function(){ 
            switch($(this).val())
            {
                case '1':
                    $('span.the_gioitinh').html('Giới tính: Nam');
                    break;
                case '2':
                    $('span.the_gioitinh').html('Giới tính: Nữ');
                    break;
                case '3':
                    $('span.the_gioitinh').html('Giới tính: Khác');
                    break;
                default:
                    $('span.the_gioitinh').html('');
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
        
        //     
        $(document).tooltip();// title check nhập tháng tuổi
        $('#check_traituyen').tooltip();// title check ca tiếp nhận trái tuyến
        //Cấp cứu thì đúng tuyến (bỏ check trái tuyến)
        $('input.CapCuu_BHYT').click(function(){ 
            if($(this).is(':checked')){ 
                $("input.TraiTuyen_BHYT").prop('checked', false);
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
        $('.the1_bhyt_kytu_12').keyup(function(){
            if(!isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$(this).val($(this).val().toUpperCase());$('.the1_bhyt_kytu_3').focus();}
        });
        //thẻ 2
        $('.the2_bhyt_kytu_12').keyup(function(){
            if(!isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$(this).val($(this).val().toUpperCase());$('.the2_bhyt_kytu_3').focus();}
        });
        //
        //Nhấn phím ký tự thứ 3 của thẻ BHYT (ô thứ 2)
        //thẻ 1
        $('.the1_bhyt_kytu_3').keyup(function(){
            //if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 1){
                $.ajax({
                      type: "POST",
                      url: 'bhyt_kiemtra_kytu_3.php',
                      data: {kytu: $(this).val()},
                      success: function(data){
                          if(data == 1)
                          {
                            $('.the1_bhyt_kytu_45').focus();        
                          }
                          else
                          {
                              jAlert('Vui lòng kiểm tra lại <strong>ký tự thứ 3</strong> thẻ BHYT của bệnh nhân!');
                          }    
                      } 
                });
            }
        });
        //thẻ 2
        $('.the2_bhyt_kytu_3').keyup(function(){
            //if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 1){$('.the2_bhyt_kytu_45').focus();}
        });
        
        //Nhấn phím ký tự thứ 4 và 5 của thẻ BHYT (ô thứ 3)
        //thẻ 1
        $('.the1_bhyt_kytu_45').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the1_bhyt_kytu_67').focus();}
        });
        //thẻ 2
        $('.the2_bhyt_kytu_45').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the2_bhyt_kytu_67').focus();}
        });
        
        //Nhấn phím ký tự thứ 6 và 7 của thẻ BHYT (ô thứ 4)
        //thẻ 1
        $('.the1_bhyt_kytu_67').keyup(function(){
            //if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the1_bhyt_kytu_890').focus();}
        });
        //thẻ 2
        $('.the2_bhyt_kytu_67').keyup(function(){
            //if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the2_bhyt_kytu_890').focus();}
        });
        
        //Nhấn phím ký tự thứ 8, 9 và 10 của thẻ BHYT (ô thứ 5)
        //thẻ 1
        $('.the1_bhyt_kytu_890').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 3){$('.the1_bhyt_5_kytu_cuoi').focus();}
        });
        //the 2
        $('.the2_bhyt_kytu_890').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 3){$('.the2_bhyt_5_kytu_cuoi').focus();}
        });
        
        //Nhấn phím 5 ký tự cuối cùng của thẻ BHYT (ô thứ 6)
        //thẻ 2
        $('.the1_bhyt_5_kytu_cuoi').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 5){$('.the1_bhyt_2_kytu_bv').focus();}
        });
        //thẻ 2
        $('.the2_bhyt_5_kytu_cuoi').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 5){$('.the2_bhyt_2_kytu_bv').focus();}
        });
        
        //Nhấn phím 2 ký tự đầu tiên của mã BV trên thẻ BHYT
        //thẻ 1
        $('.the1_bhyt_2_kytu_bv').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the1_bhyt_3_kytu_bv').val('');$('.the1_bhyt_3_kytu_bv').focus();}
        });
        //thẻ 2
        $('.the2_bhyt_2_kytu_bv').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 2){$('.the2_bhyt_3_kytu_bv').val('');$('.the2_bhyt_3_kytu_bv').focus();}
        });
        
        //Nhấn phím 3 ký tự cuối cùng của mã BV trên thẻ BHYT
        //thẻ 1
        $('input.the1_bhyt_3_kytu_bv').keyup(function(){
            if(isNaN($(this).val())){$(this).val('');}
            if($(this).val().length == 3){
               $.ajax({ // lấy tên nơi đăng ký ban đầu
                  type: "POST",
                  url: 'laythongtinbenhvien_ajax.php',
                  data: {id1: $('.the1_bhyt_2_kytu_bv').val(), id2:$(this).val()},
                  success: function(data){
                      $("span.the1_KCBBD").html(data);    
                      $("input.the1_KCBBD").val(data);    
                  } 
               });
               $.ajax({// kiểm tra đúng tuyến, trái tuyến
                  type: "POST",
                  url: 'laythongtinbenhvien_traituyen_ajax.php',
                  data: {id1: $('.the1_bhyt_2_kytu_bv').val(), id2:$(this).val()},
                  success: function(data){
                        $("input.TraiTuyen_BHYT").prop('checked', data);
                        if(!data){$("#NoiGioiThieu_BHYT").val('')}
                  } 
               }); 
            }
        });
        //thẻ 2       
        $('input.the2_bhyt_3_kytu_bv').keyup(function(){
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
                  data: {id1: $('.the2_bhyt_2_kytu_bv').val(), id2:$(this).val()},
                  success: function(data){
                        $("input.TraiTuyen_BHYT").prop('checked', data);
                        if(!data){$("#NoiGioiThieu_BHYT").val('')}
                  } 
               }); 
            }
        });
        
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
            $.ajax({
              type: "POST",
              url: "benhnhan_avatar_camera_xuly.php",
              data: { 
                 imgBase64: dataUrl,
                 mabn: "<?php echo $mabn; ?>"
              },
              success: function(data){jAlert(data);
                  /*if(data == 'ok')
                  {
                      $( '.frmdialog_camera' ).dialog('close');
                      $('#video').fadeIn('slow');
                      $('#canvas').fadeOut('slow');
                      $('#snap').show();
                      $('#new').hide();
                      $('#upload').fadeOut(1);
                      $('#ThumbResult').fadeOut(1);
                  } */
                  //loadAvatar();
              }
            });
        });
    }, false);