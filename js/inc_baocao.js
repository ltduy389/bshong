function LayDanhSach(){ 
	$("#showList").html(html_loading);
	$.ajax({
		type: "POST",
		cache: false,
		url: "./review_baocao_danhsach.php",
		data: $('#formSearch').serialize(),
		success: function(data){ 
			$("#showList").html(data);
		},
		error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
	});
}
function GetExcelExport(){ 
	$(".loading").fadeIn(1);
	$.ajax({
		type: "POST",
		cache: false,
		url: "./review_baocao_excel.php",
		data: $('#formSearch').serialize(),
		success: function(re){
			$(".loading").fadeOut(1);
			window.location.href = re;
		},
		error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
	});
}

$(function(){
	document.title += " | Báo cáo";
	$(document).tooltip();
	var d = new Date();
	$(".idate").datepicker({ yearRange: "2000:" + (d.getFullYear() + 20)});
	$(".idatetime").datetimepicker({ lang: "vi",step: 5,format: "d/m/Y H:i"});
	$(".frmdialog_close").click(function(){ $(".dialogInfo").dialog("close"); });
	$(".Enter").keypress(function( event ) { if ( event.which == 13 ) { LayDanhSach(); } });
	$(".dialogInfo").dialog({ autoOpen: false, modal : true, minWidth: 800, show: { effect: "blind", duration: 1 }, hide: { effect: "blind", duration: 1 } });
	$(".ClickPage").livequery("click", function() { var page = $(this).attr("val"); $("#tranghientai").val(page); LayDanhSach(); });
});