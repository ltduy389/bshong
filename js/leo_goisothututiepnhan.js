//Load
function Leo_Load_GoiTenSTT(){
	$.ajax({
		type: "POST",
		cache: false,
		url: "../includes/leo_goisothutu_json.php",
		dataType: "json",
		success: function(json){//jAlert("123");
			$("#leo_call_masothutu").val(json.masothutu);
			$("#leo_call_caudan").val(json.caudan);
			$("#leo_call_sohientai").val(json.sohientai);
			$("#leo_call_sodem").val(json.sodem);
			var sotu = parseInt(json.sohientai);
			var soden = parseInt(sotu) + parseInt(json.sodem) - 1;
			$("#leo_call_denso").val(soden);
		}
	});
	setTimeout(Leo_Load_GoiTenSTT, 5000);
}
//Save
function Leo_Luu_GoiTenSTT(){
	$("#leo_call_message").html("Đang lưu...");
	$.ajax({
		type: "POST",
		url: "../includes/leo_goisothutu_capnhat.php",
		data: {
			_masothutu:$("#leo_call_masothutu").val(),
			_caudan:$("#leo_call_caudan").val(),
			_sohientai:$("#leo_call_sohientai").val(),
			_sodem:$("#leo_call_sodem").val()
		},
		success: function(data){
			$("#leo_call_message").html("Đã lưu xong!");
		}
	});
}
//Call
function Leo_Call_GoiTen(){
	var sotu = parseInt($("#leo_call_sohientai").val());
	var soden = parseInt(sotu) + parseInt($("#leo_call_sodem").val()) - 1;
	var text_call = $("#leo_call_caudan").val() + ". Từ, " + sotu + ", đến, " + soden + ". Từ, " + sotu + ", đến, " + soden;//jAlert(text_call);
	var tencua = $("#call_macua option:selected").text();
	//text_call += ". Vào " + tencua;
	$("#leo_call_denso").val(soden);
	$.ajax({
		type: "POST",
		url: "../includes/goisothutu.php",  
		data: {
			key:"GOISTT",
			filename:"DocSTT",
			text:text_call
		},
		beforeSend:function(){
			//$("#leo_call_message").html("Đang đọc dữ liệu...");
			$("#leo_call_message").html("Đang gọi số thứ tự...");
		},
		success: function(result){ 
			//$('#Leo_Call_GoiSoThuTu').html(result);
			$("#leo_call_message").html("Đang gọi số thứ tự...");
		}
	});
	$("#leo_call_message").html("");
}
//
function Leo_GoiTenSTT(key){
	switch(key) {
		case "previous":
			var sotu = parseInt($("#leo_call_sohientai").val());
			var soden = parseInt(sotu) - parseInt($("#leo_call_sodem").val());
			if(soden < 0){
				jAlert("Số thứ tự hiện tại không thể nhỏ hơn 0!");
			}
			else{
				$("#leo_call_sohientai").val(soden);
			}
			break;
		case "play":
			
			break;
		case "next":
			var sotu = parseInt($("#leo_call_sohientai").val());
			var soden = parseInt(sotu) + parseInt($("#leo_call_sodem").val());
			$("#leo_call_sohientai").val(soden);
			Leo_Luu_GoiTenSTT();
			break;
		default:
			//code block
	}
	Leo_Call_GoiTen();
}
function Leo_Config(){
    $("#dialogConfig").dialog({
        autoOpen: false,
        modal : true,
        minWidth: 400,
        show: { effect: "blind", duration: 1 },
        hide: { effect: "blind", duration: 1 }
    });
    $("#dialogConfig").dialog("open");
}

function LeoLoad_CuaTiepNhan(){
	$.ajax({
		type: "POST",
		cache: false,
		url: "./cauhinh_tiepnhan_json.php",
		data: {_manguoidung_tiepnhan:$("#call_manguoidung_tiepnhan").val()},
		dataType: "json",
		success: function(json){
			$("#call_macauhinh").val(json.macauhinh);
			$("#call_macua").val(json.macua);
			if(json.manguoidung_tiepnhan != $("#call_manguoidung_tiepnhan").val()){
				$("#call_macauhinh").val("");
				//document.getElementById("goisothutu_tiepnhan").style.display= "none";//Cau hinh an hien goi ten
			}
		}
	});
}
function LeoUpdate_CuaTiepNhan(){
	$.ajax({
		type: "POST",
		url: "./cauhinh_tiepnhan_capnhat.php",
		data: {
			_macauhinh:$("#call_macauhinh").val(),
			_macua:$("#call_macua").val(),
			_tencua:$("#call_macua option:selected").text(),
			_manguoidung_tiepnhan:$("#call_manguoidung_tiepnhan").val(),
			_tennguoidung_tiepnhan:$("#call_tennguoidung_tiepnhan").val()
		},
		success: function(data){
			if(data == "ERROR_ADD"){ jAlert("Thêm mới thông tin không thành công!<br/><br/>Vui lòng thao tác lại hoặc tải lại hệ thống!"); }
			else if(data == "ERROR_UPDATE"){ jAlert("Cập nhật thông tin không thành công!<br/><br/>Vui lòng thao tác lại hoặc tải lại hệ thống!"); }
			else if(data == "ERROR"){ jAlert("Thao tác không đúng!<br/><br/>Vui lòng kiểm tra lại hoặc tải lại hệ thống!"); }
			else{ $("#dialogConfig").dialog("close"); }
		}
	});
}
function LeoClose_Dialog(id){
	$(id).dialog("close");
}
$(function(){
	Leo_Load_GoiTenSTT();
	LeoLoad_CuaTiepNhan();
	$("#goisothutu_tiepnhan").draggable();
	$( "#goisothutu_tiepnhap_header" ).mousedown(function() {
	  //$( "#goisothutu_tiepnhap" ).mousemove();
		//jAlert("123");
		//$( "#goisothutu_tiepnhap" ).mousemove(function( event ) {
			//$( "#goisothutu_tiepnhap" ).position({
			//	my: "left-170 bottom+140",
			//	of: event,
			//	collision: "fit"
			//});
		//});
		
		
	});
	$( "#goisothutu_tiepnhap_header" ).mouseup(function() {
	});
});