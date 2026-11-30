<script>
	function Laydulieuluotsieuam(){
		$.ajax({
			type: "POST",
			url: "./frames/dsbaocaothongke_luotsieuam.php",
			data: {
				_ngaytu:$('#ngaytu').val(),
				_ngayden:$('#ngayden').val(),
				_page:$('#tranghientai').val(),
			},
			success: function(data){
				$('#showdatabaocao_luotsieuam').html(data);
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}		
	$(function()
	{ 	
		$(".ngaytim").datepicker({lang:'vi',format:'d/m/Y'});
		$(".ngaytim").datepicker({yearRange: '1950:<?php echo date("Y") + 10; ?>'});


         /* GO TO PAGE */
        $('.ClickPage').livequery('click',function() {
                var page = $(this).attr('val');
                $('#tranghientai').attr('value',page);
                Laydulieuluotsieuam();
        });			
		
	})

</script>
<input type='text' style='display:none' id='tranghientai' value='1' >
<table style='width:100%'>
	<tr>
		<td colspan='2' class='sitebar' style='width:200px;text-align:center'>Báo cáo lượt siêu âm</td>
		<td colspan='6' ></td>
	</tr>
	<tr><td colspan='8' style='border-top:3px #15a3db solid;height:5px'></td></tr>
	<tr>
		<td>Ngày từ</td>
		<td style='width:120px;'><input style='width:100%;text-align:center' id='ngaytu' type='text' value='<?php echo date("d/m/Y") ?>' class='ngaytim' ></td>
		<td style='width:50px;text-align:center'>đến</td>
		<td style='width:120px;'><input style='width:100%;text-align:center' id='ngayden' type='text' value='<?php echo date("d/m/Y") ?>' class='ngaytim' ></td>
		<td style='width:50px;'></td>
		<td style='width:15%'><button  style='width:90%;' class='btAction' onclick='Laydulieuluotsieuam()' ><img  style='vertical-align:middle' src='./images/iconfinder_lightning_go_5461.png' > Lây dữ liệu</button></td>
		<td style='width:12%'><button  style='width:90%;' onclick='' class='btTimkiem' id='' ><img  style='vertical-align:middle' src='./images/iconfinder_drive-download_26248.png' > Xuất lưu trữ</button></td>
		<td style='width:40%;'></td>
	</tr>
	<tr><td colspan='8' style='border-bottom:3px #15a3db solid;height:5px'></td></tr>
</table>
<div id='showdatabaocao_luotsieuam' style='width:100%;height:90%;background-color: #F2F2F2'><div>