<script>

	function ShowF(path,div,tenmenu){
		   $.ajax({
					url:path+'.php',
					type: 'POST',
					dateType:'text',
					success: function(html){
							if(div==0){
								$('#noidung').html(html);
							}else {
								$('#show_danhmuc').html(html);
								$('#show_danhmuc').dialog('open');
							}
						}
				});
	}

	function dangxuat(){
				$.ajax({
					url:'./dangxuat_xuly.php',
					type: 'POST',
					dateType:'text',
					success: function(html){ 
							location.reload();									
						}
				});	
	}

	function fr_doimatkhau(){
				$.ajax({
					url:'./frames/fr_doimatkhau.php',
					type: 'POST',
					dateType:'text',
					success: function(html){ 
								$('#show_doithongtin').html(html);
								$('#show_doithongtin').dialog('open');								
						}
				});	
	}


	function caret(node) {
		 if(node.selectionStart) return node.selectionStart;
		 else if(!document.selection) return 0;
		 var c		= "\001";
		 var sel	= document.selection.createRange();
		 var dul	= sel.duplicate();
		 var len	= 0;
		 dul.moveToElementText(node);
		 sel.text	= c;
		 len		= (dul.text.indexOf(c));
		 sel.moveStart('character',-1);
		 sel.text	= "";
		 return len;
	}
	
	function setSelectionRange(input, selectionStart, selectionEnd) {
	  if (input.setSelectionRange) {
		input.focus();
		input.setSelectionRange(selectionStart, selectionEnd);
	  } else if (input.createTextRange) {
		var range = input.createTextRange();
		range.collapse(true);
		range.moveEnd('character', selectionEnd);
		range.moveStart('character', selectionStart);
		range.select();
	  }
	}

	function setCaretToPos(input, pos) {
	  setSelectionRange(input, pos, pos);
	}

	function GoTat_duymoi(selector,e)
	{
			var textarea	= $(selector)[0]
			var index = caret(textarea);
			 if(e.keyCode == 32){
				var data = $(selector).val().substr(0,index).trim();
				var terms = data.split(' ');		        
				$.ajax({
					type: 'GET',
					url: "./actions/gotat_auto.php",
					cache: false,
					data: {term: terms[terms.length-1]},
					success : function(html){                    	
						if(html!=false)
						{
							var value = $(selector).val();
							 $(selector).val(value.replace(terms[terms.length-1],html.trim()));
							 setCaretToPos($(selector)[0],(parseInt(index)+html.trim().length-2));
						}
				}
			});		        
			}
	}	

		
	function remove_array_value(array, value) {
		var index = array.indexOf(value);
		if (index >= 0) {
			array.splice(index, 1);
			reindex_array(array);
		}
	}

	function reindex_array(array) {
	   var result = [];
		for (var key in array) {
			result.push(array[key]);
		}
		return result;
	}

	function print_r(array){
		var ncount = array.length;
		var sa2017_str_hinh ='';
		for(var i=0;i<ncount;i++){
			sa2017_str_hinh = sa2017_str_hinh + "<img src='"+array[i]+"'><br>";             
		}
		jAlert(ncount);
	}

	function xml(xuly,tenfile,code){
			$.ajax({
				url:'./frames/ghifile.php',
				type: 'POST',
				dateType:'text',
				data:{xuly:xuly,tenfile:tenfile,code:code}
			});	
	};

	$(function()
	{ 	
		$('#show_danhmuc').dialog({
          autoOpen: false,
          modal: true,
           width: '800'
        });	

		$('#show_doithongtin').dialog({
          autoOpen: false,
          modal: true,
           width: '500'
        });	
		
		$('.text_ff').click(function(){
			var path = $(this).attr('value');
		   $.ajax({
					url:path+'.php',
					type: 'POST',
					dateType:'text',
					data:{_color:$('#PID').val()},
					success: function(html){

								$('#show_danhmuc').html(html);
								$('#show_danhmuc').dialog('open');
							
						}
				});				
		})
		
		$('.caidat').hide();
		$('#Menu_caidat').click(function(){
			var giatri = $(this).attr('value');
			if(giatri == 0) { $('.caidat').fadeIn(100); $(this).attr('value','1'); }
			else  {$('.caidat').fadeOut(100); $(this).attr('value','0');}
		})
	})
	

</script>
<?php
	$thongtincoso = new thongtinphongkham();
	$datacoso = $thongtincoso->LayDanhSach();
	$tencoso = $datacoso[0]['tenphongkham'];
	$diachicoso = $datacoso[0]['diachiphongkham'];
	$tell = $datacoso[0]['tell'];
	$icon = $datacoso[0]['icon'];
	$tenbacsi = $datacoso[0]['tenbacsi'];

?>
<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
	<tr>
		<td style='vertical-align:middle'><img  style='' src='./images/iconfinder_hospital-building-emergency-place-medical_5374348.png' ></td>
		<td><lable id='fr_menutencoso' style='color:blue' type='text'><b><?php echo $tencoso ?></b></lable></td>
		<td><input type='text' id='mauser' style='display:none' value='MABS1'></td>
	</tr>

</table>
<input type='text' id='mauser' style='display:none' value='MABS1'>
<div class='menu' style='width:100%;height:100%'>

	<?php $d_menu = new menu(); $d_menu->Set_menu_cha('0');$d_data = $d_menu->LayDanhSach(); for($i=0;$i<count($d_data);$i++){ 
	 echo "<a href='#' id='Menu_".$d_data[$i]['mamenu']."' value='0' class='active'> <img style='vertical-align:middle' src='".$d_data[$i]['icon']."'> ".$d_data[$i]['tenmenu']."</a>";
	 $d_menu->Set_menu_cha($d_data[$i]['mamenu']);
	 $d_laydanhsach_menu_cap1 = $d_menu->LayDanhSach();
	 $n_data_menu_cap1 = $d_laydanhsach_menu_cap1 == false ? 0:count($d_laydanhsach_menu_cap1);
	 if($n_data_menu_cap1>0){
		 for($j=0;$j<$n_data_menu_cap1;$j++){
			echo "<a Onclick='ShowF(\"".$d_laydanhsach_menu_cap1[$j]['link']."\",\"".$d_laydanhsach_menu_cap1[$j]['danhmuc']."\",\"".$d_laydanhsach_menu_cap1[$j]['tenmenu']."\")'  class='".$d_laydanhsach_menu_cap1[$j]['menu_cha']."' > <img style='vertical-align:middle' src='".$d_laydanhsach_menu_cap1[$j]['icon']."'>&nbsp;".$d_laydanhsach_menu_cap1[$j]['tenmenu']."</a>";
		 }
	 }
	 } ?> 
<div>
	<table  border='0' style='width:100%; border-spacing: 1px;border-collapse: separate;'>
		<tr>
			<td colspan=2 style="vertical-align:middle;height:30px"><img style="vertical-align:middle" src="./images/user.png"> <label style='color:blue;font-weight:bold'>USER:</label> <?php echo $_SESSION["tennguoidung_pkdk"] ?></td>
		</tr>
		<tr>
			<td style='width:50%'><button style='width:100%;height:23px' onclick='fr_doimatkhau()' ><label class='link_laylaimatkhau' style='color:blue' > Đổi mật khẫu</label></button></td>
			<td ><button style='width:100%;height:23px' onclick='dangxuat()'  ><label class='link_laylaimatkhau' style='color:#E09927'> Đăng xuất</lable></button></td>
		</tr>
	</table>
</div>
</div>

<div id='show_danhmuc' style='display:none;font-family: NotoSans;' title='DANH MỤC'  ></div>
<div id='show_doithongtin' style='display:none;font-family: NotoSans;' title='ĐỔI THÔNG TIN'  ></div>
