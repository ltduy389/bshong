/* Thông số chung */
var ctx;
var chart;
var canvas;
var padding = 10;
var canle = 30;
var width;
var height;
var dvX;
/* Cấu hình các loại biểu đồ */
function congfigChart(typeChart){
    //Cấu hình biểu đồ
    var resuft = [];
    var arrValue = [];
    if(typeChart == 'WBC'){
        arrValue[0] = 0;
        arrValue[1] = 50;
        arrValue[2] = 100;
        arrValue[3] = 150;
        arrValue[4] = 200;
        arrValue[5] = 250;
        arrValue[6] = 300;
        
        resuft['name'] = 'WBC';    
        resuft['maxValue'] = 385;
        resuft['arrValue'] = arrValue;    
        resuft['color'] = 'rgb(255, 255, 255)';
    }
    else if(typeChart == 'RBC'){
        arrValue[0] = 0;
        arrValue[1] = 50;
        arrValue[2] = 100;
        arrValue[3] = 150;
        arrValue[4] = 200;
        
        resuft['name'] = 'RBC';    
        resuft['maxValue'] = 255;
        resuft['arrValue'] = arrValue;
        resuft['color'] = 'rgb(255, 0, 0)';/*rgb(237, 125, 49)*/
    }
    else if(typeChart == 'PLT'){
        arrValue[0] = 0;
        arrValue[1] = 5;
        arrValue[2] = 10;
        arrValue[3] = 15;
        arrValue[4] = 20;
        arrValue[5] = 25;
        
        resuft['name'] = 'PLT';    
        resuft['maxValue'] = 31;
        resuft['arrValue'] = arrValue;
        resuft['color'] = 'rgb(29, 250, 0)';//'rgb(0, 128, 0)';
    }
    return resuft; 
}
/* Tìm giá trị lớn nhất trong mảng */
function MaxValue(arr){
    var n = arr.length;
    var resuft = 0;
    for(var i = 0; i < n; i++){
     if(resuft < arr[i]) resuft = arr[i];
    }
    return resuft;
}
/* Chuyển chuỗi thàng mảng dữ liệu */
function ConvertToArray(str){
    var arr = [];
    var n = str.length;
    for(var i = 0; i < n; i+=3){
        arr.push(parseInt(str.substr(i,3)));
    }
    return arr;
}
/* Hàm vẽ chart(id vẽ, dữ liệu vẽ, loại biễu đồ, vẽ màu hay trắng den) */ 
function DrawChart(idCanvas, dataChart, typeChart, typeDraw){    
    if(dataChart.length > 0){
        RefreshDraw(idCanvas);
        chart = congfigChart(typeChart);
        canvas = document.getElementById(idCanvas);
        width = canvas.width;
        height = canvas.height;
        ctx = canvas.getContext("2d");
        dvX =  (width -  (canle * 2)) / chart['maxValue'];
        ctx.translate(0.5, 0.5); 
        
        if(typeDraw == 0){
            /* Biễu diễn dữ liệu parseInt()*/
            var data = [];
            data = dataChart.split("-");
            
            var data_Chart = [];
            var data_Line = [];
            data_Chart = ConvertToArray(data[0]);
            data_Line = ConvertToArray(data[1]);
            
            var n = data_Chart.length; 
            var kcX = (width - (canle*2))/n;
            var kcY = (height - (canle*2))/MaxValue(data_Chart); 
            /* Vẽ biễu đồ */
            ctx.strokeStyle = "#fff";
            ctx.beginPath();
            ctx.moveTo(canle , height - canle); 
            for(var i = 0; i < n; i++){ 
                var x = canle + (i * kcX);
                var y = (height - canle - (data_Chart[i]*kcY));
                ctx.lineTo(x, y);
            }
            ctx.lineTo(canle + ((i-1) * kcX), height - canle );
            ctx.lineTo(canle , height - canle);
            ctx.stroke(); 
            ctx.closePath();/* Đóng Context */ 
            /* Vẽ đường đứt */
            var nLine = data_Line.length;
            ctx.strokeStyle = "#fff";
            ctx.translate(0.5, 0.5); 
            ctx.setLineDash([5,5]);
            for(var i = 0; i < nLine; ++i){
                ctx.beginPath();
                ctx.moveTo(canle + ((data_Line[i]) * kcX) , height - canle);
                ctx.lineTo(canle + ((data_Line[i]) * kcX) , canle); 
                ctx.stroke();
            }
            ctx.closePath();
            /* Màu đường biểu đồ */
            ctx.strokeStyle = "#fff";
            /* Vẽ trục tạo độ Oxy */
            ctx.setLineDash([0,0]);
            ctx.beginPath(); ctx.moveTo(canle, canle);        ctx.lineTo(canle, height - canle);           ctx.stroke();
            ctx.beginPath(); ctx.moveTo(canle, height - canle); ctx.lineTo(width - canle, height - canle); ctx.stroke();
            /* Vẽ đường móc */
            var arrValue = []; arrValue = chart['arrValue'];
            var n = arrValue.length;
            for(var i = 0; i < n; ++i){
                ctx.setLineDash([0,0]);
                ctx.beginPath(); ctx.moveTo(canle + (arrValue[i] * dvX) , height - canle + 2); ctx.lineTo(canle + (arrValue[i] * dvX), height - canle); ctx.stroke();    
            }                
            /* Màu vẽ móc */
            ctx.fillStyle = "#fff";
            /* Vẽ tham số móc */
            ctx.fillText('fL', width - canle , height - canle + 10);
            ctx.fillText(chart['name'], canle + 5, canle + 5);
            for(var i = 0; i < n; ++i){
                var c = 0;
                if(arrValue[i] < 10) c = 3;
                if(arrValue[i] >= 10) c = 5;
                if(arrValue[i] >= 100) c = 8;
                
                ctx.fillText(arrValue[i].toString() , canle + (arrValue[i] * dvX) - c , height - canle + 10);
            }
            /* Đóng Context */
            ctx.closePath(); 
            
        }else{
            /* Màu nền */
            ctx.fillStyle = "rgb(0, 0, 255)";
            /* Vẽ nền */
            ctx.beginPath(); ctx.moveTo(padding, height - padding); ctx.lineTo(padding, padding); ctx.lineTo(width - padding, padding); ctx.lineTo(width - padding, height - padding); ctx.fill();  
            
            
            /* Biễu diễn dữ liệu parseInt()*/
            var data = [];
            data = dataChart.split("-");
            
            var data_Chart = [];
            var data_Line = [];
            data_Chart = ConvertToArray(data[0]);
            data_Line = ConvertToArray(data[1]);
            
            var n = data_Chart.length; 
            var kcX = (width - (canle*2))/n;
            var kcY = (height - (canle*2))/MaxValue(data_Chart); 
            /* Vẽ biễu đồ */
            ctx.beginPath();
            ctx.moveTo(canle , height - canle); 
            for(var i = 0; i < n; i++){ 
                var x = canle + (i * kcX);
                var y = (height - canle - (data_Chart[i]*kcY));
                ctx.lineTo(x, y);
            }
            ctx.lineTo(canle + ((i-1) * kcX), height - canle );
            ctx.lineTo(canle , height - canle); 
            ctx.fillStyle = chart['color'];
            ctx.fill(); 
            ctx.closePath();/* Đóng Context */ 
            /* Vẽ đường đứt */
            var nLine = data_Line.length;
            ctx.strokeStyle = "#ffffff";
            ctx.translate(0.5, 0.5); 
            ctx.setLineDash([5,5]);
            for(var i = 0; i < nLine; ++i){
                ctx.beginPath();
                ctx.moveTo(canle + ((data_Line[i]) * kcX) , height - canle);
                ctx.lineTo(canle + ((data_Line[i]) * kcX) , canle); 
                ctx.stroke();
            }
            ctx.closePath();        
            /* Màu đường biểu đồ */
            ctx.strokeStyle = "#ffffff"; 
            /* Vẽ trục tạo độ cột X - Y */
            ctx.setLineDash([0,0]);
            ctx.beginPath(); ctx.moveTo(canle, canle);        ctx.lineTo(canle, height - canle);           ctx.stroke();
            ctx.beginPath(); ctx.moveTo(canle, height - canle); ctx.lineTo(width - canle, height - canle); ctx.stroke();
            /* Vẽ đường móc */
            var arrValue = []; arrValue = chart['arrValue'];
            var n = arrValue.length;
            for(var i = 0; i < n; ++i){
                ctx.setLineDash([0,0]);
                ctx.beginPath(); ctx.moveTo(canle + (arrValue[i] * dvX) , height - canle + 2); ctx.lineTo(canle + (arrValue[i] * dvX), height - canle); ctx.stroke();    
            }                
            /* Màu vẽ móc */
            ctx.fillStyle = "#ffffff";
            /* Vẽ tham số móc */
            ctx.fillText('fL', width - canle , height - canle + 10);
            ctx.fillText(chart['name'], canle + 5, canle + 5);
            for(var i = 0; i < n; ++i){
                var c = 0;
                if(arrValue[i] < 10) c = 3;
                if(arrValue[i] >= 10) c = 5;
                if(arrValue[i] >= 100) c = 8;             
                ctx.fillText(arrValue[i].toString() , canle + (arrValue[i] * dvX) - c , height - canle + 10);
            }
            /* Đóng Context */
            ctx.closePath(); 
        }
    }else  RefreshDraw(idCanvas);
}
/* Xóa dữ liệu trong canvans */
function RefreshDraw(idCavans){ 
   canvas = document.getElementById(idCavans);
   ctx = canvas.getContext('2d'); 
   ctx.clearRect(padding/2, padding/2, canvas.width - padding/2, canvas.height - padding/2);
}