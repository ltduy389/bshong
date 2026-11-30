/*Tỷ lệ khổ giấy đơn vị px*/
var pageA5_P = [9.3, 14];
var pageA5_L = [14, 9.3];

var pageA4_P = [830, 1200];  //21, 29.7 8.27-11.69  1:1.42
var pageA4_L = [1200, 820];  //21, 29.7 8.27-11.69

var pageA3_P = [1200, 1705];
var pageA3_L = [1705, 1200];

var pageA2_P = [1705, 2421];
var pageA2_L = [2421, 1705];

var pageA1_P = [2421, 3437];
var pageA1_L = [3437, 2421];

var pageA1_P = [3437, 4880];
var pageA1_L = [4880, 3437];

var pageA0_P = [4880, 6932];
var pageA0_L = [6932, 6932];

/* Set size page A5 */
function setPageA5(w, h, Portrait){
    if(Portrait) pageA5_P = [w, h];
    else pageA5_L = [w, h];
}
/* Set size page A4 */
function setPageA4(w, h, Portrait){
    if(Portrait) pageA4_P = [w, h];
    else pageA4_L = [w, h];
}
/* Set size page A3 */
function setPageA3(w, h, Portrait){
    if(Portrait) pageA3_P = [w, h];
    else pageA3_L = [w, h];
}
/* Set size page A2 */
function setPageA2(w, h, Portrait){
    if(Portrait) pageA2_P = [w, h];
    else pageA2_L = [w, h];
}
/* Set size page A1 */
function setPageA1(w, h, Portrait){
    if(Portrait) pageA1_P = [w, h];
    else pageA1_L = [w, h];
}
/* Set size page A0 */
function setPageA0(w, h, Portrait){
    if(Portrait) pageA0_P = [w, h];
    else pageA0_L = [w, h];
}
/*Set Layout*/
function setLayOut(type, Portrait){
    var w = 0, h = 0;
    if(Portrait){
        if(type == 'A5')     { w = pageA5_P[0]; h = pageA5_P[1]; }
        else if(type == 'A4'){ w = pageA4_P[0]; h = pageA4_P[1]; }
        else if(type == 'A3'){ w = pageA3_P[0]; h = pageA3_P[1]; }
        else if(type == 'A2'){ w = pageA2_P[0]; h = pageA2_P[1]; }
        else if(type == 'A1'){ w = pageA1_P[0]; h = pageA1_P[1]; }
        else if(type == 'A0'){ w = pageA0_P[0]; h = pageA0_P[1]; }
    }else{
        if(type == 'A5')     { w = pageA5_L[0]; h = pageA5_L[1]; }
        else if(type == 'A4'){ w = pageA4_L[0]; h = pageA4_L[1]; }
        else if(type == 'A3'){ w = pageA3_L[0]; h = pageA3_L[1]; }
        else if(type == 'A2'){ w = pageA2_L[0]; h = pageA2_L[1]; }
        else if(type == 'A1'){ w = pageA1_L[0]; h = pageA1_L[1]; }
        else if(type == 'A0'){ w = pageA0_L[0]; h = pageA0_L[1]; }
    }
    return [w, h];
}
/*  *In nhiều trang: 
    * arr_Containers: Mảng vùng in set theo ID
    * type: Loại giấy in
    * print_Containers: vùng chứa các loại in dislaye none
    * Portrait: true: in đứng, false in ngang 
    */
function printPage(arr_Containers, type, print_Containers, Portrait){
    var size = setLayOut(type, Portrait);/* size[0]: width, size[1]: height */ 
	var n_Containers = arr_Containers.length;  
	if(n_Containers != null){       
        var html_temp = "";
		for(var i = 0; i < n_Containers; i++){
            if(parseFloat($("#" + arr_Containers[i]).height()) > parseFloat(size[1])) size[1] = size[1] * (parseInt(parseFloat($("#" + arr_Containers[i]).height())/parseFloat(size[1])) +1);
            html_temp += '<div style="border: 1px transparent solid; width: ' + size[0] + 'px; height: ' + size[1] + 'px;">' + $("#" + arr_Containers[i]).html() + '</div>'; 
            size = setLayOut(type, Portrait);
        }
        $('#' + print_Containers).html(html_temp); 
        $('#' + print_Containers).print();
}
    else { jAlert("Chưa chọn vùng in! Vui lòng xem lại!", "Thông báo"); }
}
function printPage_Npage(arr_Containers, type, print_Containers, Portrait){
    var size = setLayOut(type, Portrait);/* size[0]: width, size[1]: height */ 
	var n_Containers = arr_Containers.length;  
	if(n_Containers != null){       
        var html_temp = "";
		if(n_Containers <=1){
			if(parseFloat($("#" + arr_Containers[0]).height()) > parseFloat(size[1])) size[1] = size[1] * (parseInt(parseFloat($("#" + arr_Containers[0]).height())/parseFloat(size[1])) +1);
				html_temp += '<div style="border: 1px transparent solid; width: ' + size[0] + 'px; height: ' + size[1] + 'px;">' + $("#" + arr_Containers[0]).html() + '</div>'; 
				size = setLayOut(type, Portrait);
		}else{
			for(var i = 0; i < n_Containers -1; i++){
				if(parseFloat($("#" + arr_Containers[i]).height()) > parseFloat(size[1])) size[1] = size[1] * (parseInt(parseFloat($("#" + arr_Containers[i]).height())/parseFloat(size[1])) +1);
				html_temp += '<div style="border: 1px transparent solid; width: ' + size[0] + 'px; height: ' + size[1] + 'px;">' + $("#" + arr_Containers[i]).html() + '</div><p style="page-break-after:always;"></p>'; 
				size = setLayOut(type, Portrait);
			}
			if(parseFloat($("#" + arr_Containers[i]).height()) > parseFloat(size[1])) size[1] = size[1] * (parseInt(parseFloat($("#" + arr_Containers[i]).height())/parseFloat(size[1])) +1);
			html_temp += '<div style="border: 1px transparent solid; width: ' + size[0] + 'px; height: ' + size[1] + 'px;">' + $("#" + arr_Containers[n_Containers -1]).html() + '</div>'; 
			size = setLayOut(type, Portrait);
		}
		
        $('#' + print_Containers).html(html_temp); 
        $('#' + print_Containers).print();
}
    else { jAlert("Chưa chọn vùng in! Vui lòng xem lại!", "Thông báo"); }
}
function printPage_Xoay90(arr_Containers, type, print_Containers, Portrait){
    var size = setLayOut(type, Portrait);/* size[0]: width, size[1]: height */ 
    var m_margin =10;
    var n_Containers = arr_Containers.length;  
    
    if(n_Containers != null){       
        var html_temp = "";
        
        for(var i = 0; i < n_Containers; i++){
            //if(parseFloat($("#" + arr_Containers[i]).width()) > parseFloat(size[1])) size[1] = size[1] * (parseInt(parseFloat($("#" + arr_Containers[i]).height())/parseFloat(size[1])) +1);
            html_temp += '<p style="page-break-after:always;"><div style="border: 1px transparent solid; width: ' + size[0] + 'px; height: ' + size[1] + 'px;">' + $("#" + arr_Containers[i]).html() + '</div></p>'; 
            //size = setLayOut(type, Portrait);
			
        }
		//alert(html_temp);
		//alert('n_container = ' + n_Containers + 'width = ' + parseFloat($("#" + arr_Containers[0]).width())  +'; ' +  size [0] + ' height = ' + parseFloat($("#" + arr_Containers[0]).height())  + '; ' + size[1]);
		//transparent
		//alert('width = ' + size[0]  +'; height = ' + size[1] );
        $('#' + print_Containers).html(html_temp); 
		//var m_height = $('#' + print_Containers).height();
		//var m_width = $('#' + print_Containers).width();
		//alert( 'n_container = ' + n_Containers + 'width = ' +  m_width +'; height = ' + m_height);
        $('#' + print_Containers).print();
}
    else { jAlert("Chưa chọn vùng in! Vui lòng xem lại!", "Thông báo"); }
}
function printPage_Xoay90_1page(arr_Containers, type, print_Containers, Portrait){
    var size = setLayOut(type, Portrait);/* size[0]: width, size[1]: height */ 
    var m_margin =10;
    var n_Containers = arr_Containers.length;  
    
    if(n_Containers != null){       
        var html_temp = "";
        
        for(var i = 0; i < n_Containers; i++){
            //if(parseFloat($("#" + arr_Containers[i]).width()) > parseFloat(size[1])) size[1] = size[1] * (parseInt(parseFloat($("#" + arr_Containers[i]).height())/parseFloat(size[1])) +1);
            html_temp += '<div style="border: 1px transparent solid; width: ' + size[0] + 'px; height: ' + size[1] + 'px;">' + $("#" + arr_Containers[i]).html() + '</div>'; 
            //size = setLayOut(type, Portrait);
			
        }
		//alert(html_temp);
		//alert('n_container = ' + n_Containers + 'width = ' + parseFloat($("#" + arr_Containers[0]).width())  +'; ' +  size [0] + ' height = ' + parseFloat($("#" + arr_Containers[0]).height())  + '; ' + size[1]);
		//transparent
		//alert('width = ' + size[0]  +'; height = ' + size[1] );
        $('#' + print_Containers).html(html_temp); 
		//var m_height = $('#' + print_Containers).height();
		//var m_width = $('#' + print_Containers).width();
		//alert( 'n_container = ' + n_Containers + 'width = ' +  m_width +'; height = ' + m_height);
        $('#' + print_Containers).print();
}
    else { jAlert("Chưa chọn vùng in! Vui lòng xem lại!", "Thông báo"); }
}
function printPage_cm(arr_Containers, type, print_Containers, Portrait){
    var size = setLayOut(type, Portrait);/* size[0]: width, size[1]: height */     
    var n_Containers = arr_Containers.length;  
    
    if(n_Containers != null){       
        //var html_thien = "";
		//html_thien = '<div id = "VungTam" style="border: 1px #FF0 solid; width: ' + size[0] + 'cm; height: ' + size[1] + 'cm;">' + $("#" + arr_Containers[0]).html() + '</div>';
		//var m_height = $("#vungin_0").height();
		//var m_width = $("#vungin_0").width();
		
		var html_temp = "";
        for(var i = 0; i < n_Containers; i++){
            if(parseFloat($("#" + arr_Containers[i]).height()) > parseFloat(size[1])) size[1] = size[1] * (parseInt(parseFloat($("#" + arr_Containers[i]).height())/parseFloat(size[1])) +1);
            html_temp += '<p style="page-break-after:always;"><div style="border: 1px #FF0 solid; width: ' + size[0] + 'px; height: ' + size[1] + 'px;">' + $("#" + arr_Containers[i]).html() + '</div></p>'; 
            size = setLayOut(type, Portrait);
        }
		
		//alert( 'n_container = ' + n_Containers + 'width = ' + parseFloat($("#" + arr_Containers[1]).width())  +'; height = ' + parseFloat($("#" + arr_Containers[1]).height()) );
		//alert(html_thien);
		
        $('#' + print_Containers).html(html_temp); 
		var m_height = $('#' + print_Containers).height();
		var m_width = $('#' + print_Containers).width();
		//alert( 'n_container = ' + n_Containers + 'width = ' +  m_width +'; height = ' + m_height);
        $('#' + print_Containers).print();
}
    else { jAlert("Chưa chọn vùng in! Vui lòng xem lại!", "Thông báo"); }
}
/*  *In nhiều trang: 
    * arr_Containers: Vùng in set theo ID
    * type: Loại giấy in
    * print_Containers: vùng chứa các loại in dislaye none
    * Portrait: true: in đứng, false in ngang
    * n: số trang in
    */
function printPageN(set_Containers, type, print_Containers, Portrait, n){
    var size = setLayOut(type, Portrait);/* size[0]: width, size[1]: height */
    
    if(n > 0){       
        var html_temp = "";
        for(var i = 0; i < n; i++){
            if(parseFloat($("#" + arr_Containers[i]).height()) > parseFloat(size[1])) size[1] = size[1] * 2;
            html_temp += '<div style="width: ' + size[0] + 'cm; height: ' + size[1] + 'cm;">' + $("#" + set_Containers).html() + '</div>'; 
            size = setLayOut(type, Portrait);
        }
        $('#' + print_Containers).html(html_temp); 
        $('#' + print_Containers).print();
}
    else { jAlert("Chưa chọn vùng in! Vui lòng xem lại!", "Thông báo"); }
}