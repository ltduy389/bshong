//READ ME
//<canvas id="myCanvas_Print" width="950" height="1250" style="border: 1px solid #f00; background: #fff;"></canvas>
//Create_View_Phieu(info, "myCanvas_Print", bieudo, false, true);
//Create_View_Phieu(info, "myCanvas_Print", bieudo, false, true);
	
	//VẼ PHIẾU CHỨC NĂNG SỐNG
	function Create_View_Phieu(v4, v5, info, myCanvas, bieudo, isDraw, isPrint){
		var canvas = document.getElementById(myCanvas);
		var context = canvas.getContext('2d');
		context.strokeStyle = '#000000';
		context.lineWidth = 1;
		context.translate(0.5, 0.5); 
		context.font="13pt Times New Roman";		
		var x = 50;
		var y = 50;
		context.strokeStyle = '#000000';
		context.fillText(info.soyte.toUpperCase(), x, y); 
		context.fillText("MS: 10/BV-01", x + 745, y); 
		y += 25;
		context.font="bold 13pt Times New Roman";
		context.fillText(info.bv.toUpperCase(), x, y);
		context.font="13pt Times New Roman";
		context.fillText("Số vào viện:", x + 750, y);
		context.font="20pt Times New Roman";
		context.fillText("PHIẾU THEO DÕI CHỨC NĂNG SỐNG", x+240, y);
		y += 25;
		context.font="13pt Times New Roman";
		context.fillText(info.khoa.toUpperCase(), x, y);
		context.font="bold 13pt Times New Roman";
		context.fillText(info.sonamvien, x + 725, y, 140); 
		y += 40;
		context.font="13pt Times New Roman";
		context.fillText("- Họ tên người bệnh: " + info.tenbn.toUpperCase(), x, y); 
		drawLineDotted([x + 148, y+3], [x + 552, y+3], context);
		context.fillText("Tuổi: " + info.tuoi, x + 552, y);
		drawLineDotted([x + 590, y+3], [x + 698, y+3], context);
		context.fillText("Giới tính: " + info.gioitinh, x+700, y);
		drawLineDotted([x + 770, y+3], [x + 850, y+3], context);
		y += 25;
		context.fillText("- Số giường: " + info.soguong, x, y);
		drawLineDotted([x + 90, y+3], [x + 500, y+3], context);
		context.fillText("Buồng: " + info.buong, x+505, y);
		drawLineDotted([x + 560, y+3], [x + 850, y+3], context);
		y += 25;
		context.fillText("- Chẩn đoán: " + info.chandoan, x, y);
		drawLineDotted([x + 90, y+3], [x + 850, y+3], context);
		//VẼ BẢNG
		y += 15;
		drawLine([x, y], [x + 860, y], context);
		context.fillText("Ngày tháng", x+10, y+20);
		context.fillText("Mạch", x+5, y+50);//alert(y+50);
		context.fillText("L/ph", x+8, y+70);
		context.fillText("Nhiệt", x+55, y+50);
		context.fillText("độ C", x+58, y+70);
		drawLine([x+100, y], [x + 100, 1160], context);
		drawLine([x, y], [x, 1160], context);	
		y += 30;
		var line_mach = [];
		var line_nhiet = [];
		var n = 0, k = 0, is_value = true;
		drawLine([x+50, y], [x + 50, 740], context);
		drawLine([x, y], [x + 860, y], context);
		
		for(var i = 1; i < 20; i++){
			X = i * 40;
			drawLine([x + 100 + X, y], [x + 100 + X, 1160], context);
			if(is_value == true){
				var time = bieudo[n].value[k].time;
				var mach = bieudo[n].value[k].mach;
				var nhietdo = bieudo[n].value[k].nhietdo;
				//tinh doa do
				var toado_nhiet = [x + 80 + X, 740 - ((nhietdo - 35)*70)];				
				var toado_mach = [x + 80 + X, 740 - ((mach - 40)*3.5)];
				
				line_mach.push(toado_mach);
				line_nhiet.push(toado_nhiet);				
				//drawLine([x + 80 + X, 285], [x + 80 + X, 740], context);
				var gio = time[0] + time[1] + "h";
				var phut = time[3] + time[4] + "p";
				context.fillText(gio, x+68+X, 255);
				context.fillText(phut, x+68+X, 275);
				var huyetap = setHuyetAp(bieudo[n].value[k].GT1);
				context.fillText(huyetap[0], x+68+X, 772, 30);
				context.fillText("___", x+68+X, 774, 30);
				context.fillText(huyetap[1], x+68+X, 795, 30);
				context.fillText(bieudo[n].value[k].GT2, x+67+X, 850, 30);
				context.fillText(bieudo[n].value[k].GT3, x+68+X, 920);
				setValueText(bieudo[n].value[k].GT4, x+60+X, 968, context);
				setValueText(bieudo[n].value[k].GT5, x+60+X, 1038, context);
				//context.fillText(bieudo[n].value[k].GT5, x+60+X, 1038);
				k++;
			}else {
				context.fillText("", x+68+X, 255);
				context.fillText("", x+68+X, 275);
				is_value = false;
			}
			if(is_value == true){
				if(k == bieudo[n].value.length){
					k = 0;
					var date = bieudo[n].date;
					var solando = bieudo[n].value.length;
					var x_date = x+68+X - solando-2;//*40*0.4;
					context.fillText(date, x_date, 225, 30);
					drawLine([x + 100 + X, y], [x + 100 + X, y-30], context);
					n++;
					if(n == bieudo.length){ 
						is_value = false;
					}	
				}
			}
			if(i == 19){//alert(100 + X);
				drawLine([x + 100 + X, y], [x + 100 + X, y-30], context);
			}
		}
		
		y += 50;
		drawLine([x, y], [x + 860, y], context);
		
		for(var i = 1; i <= 65; i++){
			X = i * 7;
			drawLineDotted([x+100, y+X], [x+860, y+X], context);
			//if(i==65) alert(y+X);
		}
		var X=0;
		context.fillText("160", x+10, y+20);
		context.fillText("41", x+65, y+20);
		var manh = 140;
		var nhetdo = 40;
		y1=0;
		for(var i = 1; i < 8; i++){
			if(i == 1) X += 35;
			else X += 70;			
			drawLine([x, y+X], [x+860, y+X], context);
			if(i < 7){
				context.fillText(manh, x+10, y+X+20);
				context.fillText(nhetdo, x+65, y+X+20);
				manh = manh- 20;
				nhetdo -= 1;
			}
		}
		var tieude1 = ["1. Huyết áp", "2. Cân nặng", "3. Nhịp thở", "4. "+v4, "5. "+v5, "Y tá - ĐD"];
		var tieude2 = ["   (mm Hg) ", "     (kg)   ", "  (lần/phút) ", "", "", "ký và ghi tên"];
		for(var i = 1; i < 7; i++){
			X += 70;
			context.fillText(tieude1[i-1], x+5, y+X-45, 90);			
			context.fillText(tieude2[i-1], x+5, y+X-15);			
			drawLine([x, y+X], [x+860, y+X], context);y1=y+X;
		}
		context.strokeStyle = '#000000';
		context.font="bold 13pt Times New Roman";
		context.fillText("Ghi chú:", x, 1180);
		context.font="13pt Times New Roman";
		context.fillText("ô số 1, 2, 3, 4, 5 để ghi các chỉ số theo dõi chỉ định của Bác Sĩ.", x + 70, 1180); 
		
		context.fillText("Nhiệt độ", x + 240, 1210); 
		context.fillText("Mạch", x + 110, 1210); 
		drawLineMach([[x+70,1210], [x + 100, 1200]], context, isDraw, isPrint);
		drawLineNhiet([[x+200,1210], [x + 230, 1200]], context, isDraw, isPrint);		
		//VẼ BIỂU ĐỒ
		drawLineNhiet(line_nhiet, context, isDraw, isPrint);
		drawLineMach(line_mach, context, isDraw, isPrint);
	}
	//VẼ ĐƯỜNG GẠCH ĐỨT
	function drawLineDotted(locationA, locationB, context){
		context.strokeStyle = '#000000';
		context.setLineDash([2,2]);
		context.beginPath(); context.moveTo(locationA[0], locationA[1]); context.lineTo(locationB[0], locationB[1]); context.stroke();
	}
	//VẼ ĐƯỜNG THẲNG
	function drawLine(locationA, locationB, context){
		context.strokeStyle = '#000000';
		context.setLineDash([0]);
		context.beginPath(); context.moveTo(locationA[0], locationA[1]); context.lineTo(locationB[0], locationB[1]); context.stroke();
	}
	//VẼ ĐƯỜNG NHIỆT ĐỘ
	function drawLineNhiet(toado, context, isDraw, isPrint){
		context.setLineDash([0]);
		context.lineWidth = 2;
		if(isPrint){
			context.fillStyle = "#000000";
			context.strokeStyle = '#000000';
		}	
		else {
			context.strokeStyle = '#ff0000';
			context.fillStyle = "#ff0000";
		}
		if(!isDraw){
			context.lineWidth = 2;
			context.rect(toado[0][0] - 4, toado[0][1] - 4, 8, 8);
			context.lineWidth = 2;
		}
		else {context.fillRect(toado[0][0] - 4, toado[0][1] - 4, 8, 8);}
		for(var i = 0; i < toado.length - 1; i++){
			if(isDraw){
				context.beginPath(); 
				context.moveTo(toado[i][0], toado[i][1]); 
				context.lineTo(toado[i + 1][0], toado[i + 1][1]); 
				context.stroke();
			}
			if(!isDraw){
				context.lineWidth = 2;
				context.rect(toado[i][0] - 4, toado[i][1] - 4, 8, 8);
				context.rect(toado[i+1][0] - 4, toado[i+1][1] - 4, 8, 8);
				context.stroke();
				context.lineWidth = 2;
			}else{
				context.fillRect(toado[i][0] - 4, toado[i][1] - 4, 8, 8);
				context.fillRect(toado[i+1][0] - 4, toado[i+1][1] - 4, 8, 8);
				context.stroke();
			}
			
		}
		context.fillStyle = "#000000";
		context.strokeStyle = '#000000';		
	}
	//VẼ ĐƯỜNG MẠNG
	function drawLineMach(toado, context, isDraw, isPrint){
		context.setLineDash([0]);
		context.lineWidth = 2;
		if(isPrint){
			context.fillStyle = "#000000";
			context.strokeStyle = '#000000';
		}	
		else {
			context.strokeStyle = '#000CFF';
			context.fillStyle = "#000CFF";
		}
		context.beginPath(); 
		context.arc(toado[0][0] - 0.5, toado[0][1] - 0.5, 4, 0, 2 * Math.PI, false);
		//context.fill();
		context.stroke();
		for(var i = 0; i < toado.length - 1; i++){
			if(isDraw){
				context.beginPath(); 
				context.moveTo(toado[i][0], toado[i][1]); 
				context.lineTo(toado[i + 1][0], toado[i + 1][1]); 
				context.stroke();
			}			
			context.beginPath(); 
			context.arc(toado[i][0] - 0.5, toado[i][1] - 0.5, 4, 0, 2 * Math.PI, false);
			if(isDraw){context.fill();}
			context.stroke();
			
			context.beginPath(); 
			context.arc(toado[i+1][0] - 0.5, toado[i+1][1] - 0.5, 4, 0, 2 * Math.PI, false);
			if(isDraw){context.fill();}
			context.stroke();
		}
		context.fillStyle = "#000000";
		context.strokeStyle = '#000000';
	}
	//
	function setHuyetAp(huyetap){
		var arr = huyetap.split('/');
		if (arr.length == 1) arr = huyetap.split('-');
		if (arr.length == 1) arr = huyetap.split('_');
		if (arr.length == 1) arr = huyetap.split(' ');
		if (arr.length == 1){
			arr[0] = setValueHuyetAp(arr[0]);
			arr[1] = "";
			return arr;
		}
		else{
			arr[0] = setValueHuyetAp(arr[0]);
			arr[1] = setValueHuyetAp(arr[1]);
			return arr;
		}
	}
	//
	function setValueText(chuoi, x1, y1, context){
		var arr = chuoi.split(' ');
		//alert(str);
		if(arr.length > 4){
			for(var i = 0; i < 4; i++){
				context.fillText(arr[i], x1, y1, 39);
				y1 += 15;
			}		
		}else{
			for(var i = 0; i < arr.length; i++){
				context.fillText(arr[i], x1, y1, 39);
				y1 += 15;
			}
		}
	}
	//
	function setValueHuyetAp(str){
		if(str.length == 1) return "  " + str;
		else if(str.length == 2) return " " + str;
		else return str;
	}
	//IN DỮ LIÊU THẺ CANVAS
	function printCanvas(id) {  
		var dataUrl = document.getElementById(id).toDataURL();
		var windowContent = '<!DOCTYPE html>';
		windowContent += '<html>'
		windowContent += '<head><title>Phiếu theo dõi chức năng sống</title></head>';
		windowContent += '<body>'
		windowContent += '<img src="' + dataUrl + '">';
		windowContent += '</body>';
		windowContent += '</html>';
		var printWin = window.open('','','width=980,height=780');
		printWin.document.open();
		printWin.document.write(windowContent);
		printWin.document.close();
		printWin.focus();
		printWin.print();
		printWin.close();
	}
	
	function printCNS(n) {	
		var windowContent = '<!DOCTYPE html>';
		windowContent += '<html>'
		windowContent += '<head><title>Phiếu theo dõi chức năng sống</title></head>';
		windowContent += '<body>'
		for(var t = 0; t < n; t++){
			var dataUrl = document.getElementById("CNS_" + t).toDataURL();
			//windowContent += '<p style="page-break-after:always;">';
			windowContent += '<img src="' + dataUrl + '">';
			//windowContent += '</p>';
		}
		windowContent += '</body>';
		windowContent += '</html>';
		var printWin = window.open('','','width=980,height=780');
		printWin.document.open();
		printWin.document.write(windowContent);
		printWin.document.close();
		printWin.focus();
		printWin.print();
		printWin.close();
	}
	//
	function Create_DuLieu_Mau(){
		var info = [];
		
		var info_dulieumau = [];
		info_dulieumau["soyte"] = "SỞ Y TẾ TỈNH ĐẮK NÔNG"
		info_dulieumau["bv"] = "BIỆN VIỆN ĐK H.TUY ĐỨC";
		info_dulieumau["khoa"] = "KHOA CẤP CỨU";
		info_dulieumau["sonamvien"] = "NV200515001100";
		info_dulieumau["tenbn"] = "Tran Van A";
		info_dulieumau["tuoi"] = "50";
		info_dulieumau["gioitinh"] = "Nam";
		info_dulieumau["soguong"] = "11B";
		info_dulieumau["buong"] = "11B";
		info_dulieumau["chandoan"] = "J20 - ai ma biet";
		myCanvas = "myCanvas";
		
		var bieudo = [];
		
		var ngaythang = [];
		var vl = [], value = [];	
		ngaythang["date"] = "19/05";
		vl["time"] = "08,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = "20.4"; vl["GT3"] = 100; vl["GT4"] = "Nước tiểu vàng"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "11,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "18,00"; vl["mach"] = 130; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);
		//alert(value.length);
		ngaythang["value"] = value;
		bieudo.push(ngaythang);
		
		ngaythang = [];
		vl = [], value = [];	
		ngaythang["date"] = "20/05";
		vl["time"] = "08,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "11,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		ngaythang["value"] = value;
		bieudo.push(ngaythang);
		
		ngaythang = [];
		vl = [], value = [];	
		ngaythang["date"] = "21/05";
		vl["time"] = "08,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "10,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "13,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "18,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		ngaythang["value"] = value;
		bieudo.push(ngaythang);
		
		ngaythang = [];
		vl = [], value = [];	
		ngaythang["date"] = "22/05";
		vl["time"] = "08,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "10,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "13,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "18,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "21,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		ngaythang["value"] = value;
		bieudo.push(ngaythang);
		
		ngaythang = [];
		vl = [], value = [];	
		ngaythang["date"] = "23/05";
		vl["time"] = "08,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "10,20"; vl["mach"] = 120; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "13,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		ngaythang["value"] = value;
		bieudo.push(ngaythang);
		
		ngaythang = [];
		vl = [], value = [];	
		ngaythang["date"] = "24/05";
		vl["time"] = "08,20"; vl["mach"] = 100; vl["nhietdo"] = 36; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		vl["time"] = "10,20"; vl["mach"] = 40; vl["nhietdo"] = 37; vl["GT1"] = "100/20"; vl["GT2"] = 100; vl["GT3"] = 100; vl["GT4"] = "100"; vl["GT5"] = "100"; value.push(vl);vl = [];
		ngaythang["value"] = value;
		bieudo.push(ngaythang);
		
		info["info"] = info_dulieumau;
		info["bieudo"] = bieudo;
		return info;
	}
	
	