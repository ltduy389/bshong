var today  = new Date();
var day    = today.getDate();
var month  = today.getMonth() + 1;
var year   = today.getYear();

var date;
var numday = today.getDay();

if (numday == 0) date = "Chủ Nhật";
if (numday == 1) date = "Thứ Hai";
if (numday == 2) date = "Thứ Ba";
if (numday == 3) date = "Thứ Tư";
if (numday == 4) date = "Thứ Năm";
if (numday == 5) date = "Thứ Sáu";
if (numday == 6) date = "Thứ Bảy";

year    = (year >= 2000) ? year : (year + 1900);
day     = (day >= 10) ? day : "0" + day;
month   = (month >= 10) ? month : "0" + month;

document.write(date + ", " + day + "/" + month + "/" + year);