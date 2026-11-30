<style>
.highcharts-figure, .highcharts-data-table table {
    min-width: 310px; 
    max-width: 800px;
    margin: 1em auto;
}

#container {
      height: 600px;
}

.highcharts-data-table table {
	font-family: Verdana, sans-serif;
	border-collapse: collapse;
	border: 1px solid #EBEBEB;
	margin: 10px auto;
	text-align: center;
	width: 100%;
	max-width: 500px;
}
.highcharts-data-table caption {
    padding: 1em 0;
    font-size: 1.2em;
    color: #555;
}
.highcharts-data-table th {
	font-weight: 600;
    padding: 0.5em;
}
.highcharts-data-table td, .highcharts-data-table th, .highcharts-data-table caption {
    padding: 0.5em;
}
.highcharts-data-table thead tr, .highcharts-data-table tr:nth-child(even) {
    background: #f8f8f8;
}
.highcharts-data-table tr:hover {
    background: #f1f7ff;
}
</style>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script src="https://code.highcharts.com/modules/drilldown.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>


<?php
	ob_start();
	session_start();

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
    require_once('../function.php');
	function doingaybang4($ngaydb){
		if($ngaydb != '' && $ngaydb != '0000-00-00 00:00:00'){
			 $arry1 = explode(' ',$ngaydb);
			 $arry2 =  explode('-',$arry1[0]);   
			 return $arry2[2]."/".$arry2[1]."/".$arry2[0];
		}else return '';
	} 

	function doingaydb($ngaydb){
			 $arry1 = explode('/',$ngaydb);
			 return $arry1[2]."-".$arry1[1]."-".$arry1[0];
	} 


	if(isset($_POST["_ngaytu"])) $ngaytu = doingaydb($_POST["_ngaytu"]); else $ngaytu = date('Y-m-d');
	if(isset($_POST["_ngayden"])) $ngayden = doingaydb($_POST["_ngayden"]); else $ngayden = date('Y-m-d');

	
	$pk_benhnhan = new baocaothongke();
	$pk_benhnhan->Set_ngaytu($ngaytu);
	$pk_benhnhan->Set_ngayden($ngayden);
	$data_benhnhan = $pk_benhnhan->thongkesudungthuoc_demsoluong();
	$Tong_benhnhan = $pk_benhnhan->thongkesudungthuoc_Tongsoluong();
	$ndata = $data_benhnhan == false ? 0:$data_benhnhan[0]['sl'];
	
?>
<?php if($ndata>1){
	$tong = $Tong_benhnhan[0]['sl'];
	//echo $tong;
?>
	<script>
	Highcharts.chart('container', {
		chart: {
			type: 'column'
		},
		title: {
			text: 'THỐNG KÊ 10 THUỐC SỬ DỤNG NHIỀU NHẤT'
		},
		subtitle: {
			text: 'Từ <?php echo $_POST["_ngaytu"] ?> đền <?php echo $_POST["_ngayden"] ?>'
		},
		accessibility: {
			announceNewData: {
				enabled: true
			}
		},
		xAxis: {
			type: 'category'
		},
		yAxis: {
			title: {
				text: 'Tỉ lệ sử dụng thuốc theo %'
			}

		},
		legend: {
			enabled: false
		},
		plotOptions: {
			series: {
				borderWidth: 0,
				dataLabels: {
					enabled: true,
					format: '{point.y:.1f}%'
				}
			}
		},

		tooltip: {
			headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
			pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> of total<br/>'
		},

		series: [
			{
				name: "Browsers",
				colorByPoint: true,
				data: [
				<?php 
					$khac = $tong;
					$phantramtong = 0;
					for($i=0;$i<$ndata;$i++){
						if(isset($data_benhnhan[$i]['tenthuoc'])){
						$tenthuoc = $data_benhnhan[$i]['tenthuoc'];
						$sl = $data_benhnhan[$i]['sl'];
						$phantram = round(($sl*100)/$tong);
						$phantramtong = $phantramtong + $phantram;
				?>
					{
						name: "<?php echo $tenthuoc ?>",
						y: <?php echo $phantram ?>,
						drilldown: null
					},
				<?php } 
				} ?>
					{
						name: "Khác",
						y: <?php echo (100-$phantramtong); ?>,
						drilldown: null
					},
				]
			}
		]

	});
	</script>
<?php }else {echo "<div>Không có dữ liệu</div>"; } ?>
<figure class="highcharts-figure">
    <div id="container"></div>
</figure>
