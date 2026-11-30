// QRCODE reader Copyright 2011 Lazar Laszlo
// http://www.webqr.com

var gCtx = null;
var gCanvas = null;
var c=0;
var stype=0;
var gUM=false;
var webkit=false;
var moz=false;
var v=null;
var arr_set_info = [];

var imghtml='<div id="qrfile"><canvas id="out-canvas" width="500" height="240"></canvas>'+
                '<div id="imghelp">'+ 
	            '<input type="file" onchange="handleFiles(this.files)" class="loadFile">'+
	            '</div>'+
            '</div>';

var vidhtml = '<video id="v" autoplay></video>';

function dragenter(e) {
  e.stopPropagation();
  e.preventDefault();
}

function dragover(e) {
  e.stopPropagation();
  e.preventDefault();
}
function drop(e) {
  e.stopPropagation();
  e.preventDefault();

  var dt = e.dataTransfer;
  var files = dt.files;
  if(files.length>0)
  {
	handleFiles(files);
  }
  else
  if(dt.getData('URL'))
  {
	qrcode.decode(dt.getData('URL'));
  }
}

function handleFiles(f) {
	var o=[];	
	for(var i =0;i<f.length;i++)
	{
        var reader = new FileReader();
        reader.onload = (function(theFile) {
        return function(e) {
            gCtx.clearRect(0, 0, gCanvas.width, gCanvas.height);

			qrcode.decode(e.target.result);
        };
        })(f[i]);
        reader.readAsDataURL(f[i]);	
    }
} 

function initCanvas(w,h) {
    gCanvas = document.getElementById("qr-canvas");
    gCanvas.style.width = w + "px";
    gCanvas.style.height = h + "px";
    gCanvas.width = w;
    gCanvas.height = h;
    gCtx = gCanvas.getContext("2d");
    gCtx.clearRect(0, 0, w, h);
}


function captureToCanvas() {
    if(stype!=1)
        return;
    if(gUM)
    {
        try{
            gCtx.drawImage(v,0,0);
            try{
                qrcode.decode();
            }
            catch(e){       
                console.log(e);
                setTimeout(captureToCanvas, 500);
            };
        }
        catch(e){       
                console.log(e);
                setTimeout(captureToCanvas, 500);
        };
    }
}

function htmlEntities(str) {
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function read(a){
    var html="";
    if(a.indexOf("http://") === 0 || a.indexOf("https://") === 0)
        html+="<a target='_blank' href='"+a+"'>"+a+"</a><br>"; 
        
    html+='<input style="display: none;" id="data_the" value="' + htmlEntities(a) + '">';
    html+=getInformationCard(htmlEntities(a));
    
    document.getElementById("result").innerHTML=html;
}	

function isCanvasSupported(){
    var elem = document.createElement('canvas');
    return !!(elem.getContext && elem.getContext('2d'));
}

function success(stream) {
    if(webkit)
        v.src = window.webkitURL.createObjectURL(stream);
    else
    if(moz)
    {
        v.mozSrcObject = stream;
        v.play();
    }
    else
        v.src = stream;
    gUM=true;
    setTimeout(captureToCanvas, 500);
}
		
function error(error) {
    gUM=false;
    return;
}

function load() {
	if(isCanvasSupported() && window.File && window.FileReader){
		initCanvas(800, 600);
		qrcode.callback = read;
		document.getElementById("main_body_qrcode").style.display="inline";
        setimg();
	}
	else
	{
		document.getElementById("main_body_qrcode").style.display="inline";
		document.getElementById("main_body_qrcode").innerHTML='<p id="mp1"><b>Trình duyệt không hỗ trợ!</b></p>' +
        '<p id="mp1">Bạn có thể sử dụng <a href="http://www.mozilla.com/firefox">Firefox</a> hoặc <a href="http://chrome.google.com">Google Chrome</a> hoặc <a href="http://www.opera.com">Opera</a></p>';
	}
}

function setwebcam(){
	document.getElementById("result").innerHTML="- scanning -";
    if(stype==1)
    {
        setTimeout(captureToCanvas, 500);    
        return;
    }
    var n=navigator;
    document.getElementById("outdiv").innerHTML = vidhtml;
    v=document.getElementById("v");

    if(n.getUserMedia)
        n.getUserMedia({video: true, audio: false}, success, error);
    else
    if(n.webkitGetUserMedia)
    {
        webkit=true;
        n.webkitGetUserMedia({video: true, audio: false}, success, error);
    }
    else
    if(n.mozGetUserMedia)
    {
        moz=true;
        n.mozGetUserMedia({video: true, audio: false}, success, error);
    }

    //document.getElementById("qrimg").src="qrimg2.png";
    //document.getElementById("webcamimg").src="webcam.png";
    document.getElementById("qrimg").style.opacity=0.2;
    document.getElementById("webcamimg").style.opacity=1.0;

    stype=1;
    setTimeout(captureToCanvas, 500);
}

function setimg(){
	document.getElementById("result").innerHTML="";
    if(stype==2)
        return;
    document.getElementById("outdiv").innerHTML = imghtml;
    //document.getElementById("qrimg").src="qrimg.png";
    //document.getElementById("webcamimg").src="webcam2.png";
    document.getElementById("qrimg").style.opacity=1.0;
    document.getElementById("webcamimg").style.opacity=0.2;
    var qrfile = document.getElementById("qrfile");
    qrfile.addEventListener("dragenter", dragenter, false);  
    qrfile.addEventListener("dragover", dragover, false);  
    qrfile.addEventListener("drop", drop, false);
    stype=2;
}

 
function getInformationCard(chuoi){
    var resuft = "";
    
    var arr_info = chuoi.split("|");
    if(arr_info.length < 12){
        resuft = "Mã QR Code không đúng định dạng thẻ bảo hiểm!";
    }
    else{
        arr_set_info['sothe']          =  arr_info[0];
        arr_set_info['hoten']          =  ConvertHexToString(arr_info[1]);
        arr_set_info['ngaysinh']       =  arr_info[2];
        arr_set_info['gioitinh']       =  arr_info[3];
        arr_set_info['diachi']         =  ConvertHexToString(arr_info[4]);
        arr_set_info['manoidk']        =  arr_info[5];
        arr_set_info['ngaybd']         =  arr_info[6];
        arr_set_info['ngaykt']         =  arr_info[7];
        arr_set_info['thongtinkhac'] =  arr_info[8]     + "|" + 
                                        arr_info[9]     + "|" + 
                                        arr_info[10]    + "|" +
                                        arr_info[11]    + "|" + 
                                        arr_info[12]    + "|" + 
                                        arr_info[13];
    
        var gt = "";
        if(arr_info[3] == 1)
            gt   =  "Nam";
        else gt  =  "Nữ";
        //resuft += "Thông tin khác: "   + arr_set_info['thongtinkhac']    + "<br>";
        resuft = '<table class="qr_thongtin">' +
            '<tr><th colspan="2"><label>THÔNG TIN THẺ BẢO HIỂM</label></th></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Số thẻ:</label></td><td class="qr_thongtin_r"><label>'        + arr_set_info['sothe'] + '</label></td></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Họ tên:</label></td><td class="qr_thongtin_r"><label>'        + arr_set_info['hoten'] + '</label></td></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Ngày sinh:</label></td><td class="qr_thongtin_r"><label>'     + arr_set_info['ngaysinh'] + '</label></td></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Giới tính:</label></td><td class="qr_thongtin_r"><label>'     + gt + '</label></td></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Địa chỉ:</label></td><td class="qr_thongtin_r"><label>'       + arr_set_info['diachi'] + '</label></td></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Mã ĐK KCB:</label></td><td class="qr_thongtin_r"><label>'     + arr_set_info['manoidk'] + '</label></td></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Ngày bất đầu:</label></td><td class="qr_thongtin_r"><label>'  + arr_set_info['ngaybd'] + '</label></td></tr>' +
            '<tr><td class="qr_thongtin_l"><label>Ngày kết thúc:</label></td><td class="qr_thongtin_r"><label>' + arr_set_info['ngaykt'] + '</label></td></tr>' +
         '</table> <audio src="../data/sound/beep.wav" controls autoplay style="display: none;"></audio>';
    }
    return resuft;
}

function ConvertHexToString(str){ 
    var arr_dec = [];
    var resuft = "";
    for(var i = 0; i < str.length - 1; i += 2){ 
        var dec = parseInt((str[i]+str[i+1]), 16);
        arr_dec.push(dec); 
    }
    return decodeUtf8(arr_dec);
}

function decodeUtf8(arr_dec) {
    var result = "";
    var i = 0;
    var c = 0;
    var c1 = 0;
    var c2 = 0;

    var data = new Uint8Array(arr_dec);

    // If we have a BOM skip it
    if (data.length >= 3 && data[0] === 0xef && data[1] === 0xbb && data[2] === 0xbf) {
    i = 3;
    }

    while (i < data.length) {
        c = data[i];

        if (c < 128) {
            result += String.fromCharCode(c);
            i++;
        } else if (c > 191 && c < 224) {
            if( i+1 >= data.length ) {
                throw "UTF-8 Decode failed. Two byte character was truncated.";
            }
            c2 = data[i+1];
            result += String.fromCharCode( ((c&31)<<6) | (c2&63) );
            i += 2;
        } else {
            if (i+2 >= data.length) {
                throw "UTF-8 Decode failed. Multi byte character was truncated.";
            }
            c2 = data[i+1];
            c3 = data[i+2];
            result += String.fromCharCode( ((c&15)<<12) | ((c2&63)<<6) | (c3&63) );
            i += 3;
        }
    }
    return result;
} 

function getInfor_resuft(c_kt12, c_kt3, c_kt45, c_kt67, c_kt890, c_kt5ktc, c_2kt_bv, c_3kt_bv, i_ngaybd, i_ngaykt,
                        i_hoten, i_gioitinh, i_ngay, i_thang, i_nam, i_diachi){
    /* Số thẻ bảo hiểm y tế GD7792002517690 */
    var sothe = arr_set_info['sothe'];
    $('.' + c_kt12).val(sothe[0] + sothe[1]);
    $('.' + c_kt3).val(sothe[2]);
    $('.' + c_kt45).val(sothe[3] + sothe[4]);
    $('.' + c_kt67).val(sothe[5] + sothe[6]);
    $('.' + c_kt890).val(sothe[7] + sothe[8] + sothe[9]);
    $('.' + c_kt5ktc).val(sothe[10] + sothe[11] + sothe[12] + sothe[13] + sothe[14]);
    /* Mã bệnh viện đăng ký thẻ  79 - 040 */
    var mabv = arr_set_info['manoidk'];
    $('.' + c_2kt_bv).val(mabv[0] + mabv[1]);
    $('.' + c_3kt_bv).val(mabv[5] + mabv[6] + mabv[7]);
    
    $('#' + i_hoten).val(arr_set_info['hoten']);
    $('#' + i_gioitinh).val(arr_set_info['gioitinh']);
    
    var ngaysinh = arr_set_info['ngaysinh'].split("/");
    $('#' + i_ngay).val(ngaysinh[0]);
    $('#' + i_thang).val(ngaysinh[1]);
    $('#' + i_nam).val(ngaysinh[2]);
    
    $('#' + i_diachi).val(arr_set_info['diachi']);
    
    $('#' + i_ngaybd).val(arr_set_info['ngaybd']);
    $('#' + i_ngaykt).val(arr_set_info['ngaykt']);  
}