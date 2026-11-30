<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/29/2019 10:48:18 PM
	 */
	class baocaothongke {
		/* All field of class */

		/* Field: mahs - mahs */
		private $mahs = "";
		public function Set_mahs($mahs){ $this->mahs = $mahs; }
		public function Get_mahs(){ return $this->mahs; }

		/* Field: mabn - mabn */
		private $mabn = "";
		public function Set_mabn($mabn){ $this->mabn = $mabn; }
		public function Get_mabn(){ return $this->mabn; }

		/* Field: ngaykham - ngaykham */
		private $ngaykham = "";
		public function Set_ngaykham($ngaykham){ $this->ngaykham = $ngaykham; }
		public function Get_ngaykham(){ return $this->ngaykham; }

		/* Field: mabs - mabs */
		private $mabs = "";
		public function Set_mabs($mabs){ $this->mabs = $mabs; }
		public function Get_mabs(){ return $this->mabs; }

		/* Field: songayuong - songayuong */
		private $songayuong = "";
		public function Set_songayuong($songayuong){ $this->songayuong = $songayuong; }
		public function Get_songayuong(){ return $this->songayuong; }

		/* Field: tinhtrang - tinhtrang */
		private $tinhtrang = 0;
		public function Set_tinhtrang($tinhtrang){ $this->tinhtrang = $tinhtrang; }
		public function Get_tinhtrang(){ return $this->tinhtrang; }

		/* Field: tinhtrang - tinhtrang */
		private $ngaytu = '';
		public function Set_ngaytu($ngaytu){ $this->ngaytu = $ngaytu; }
		public function Get_ngaytu(){ return $this->ngaytu; }

		/* Field: tinhtrang - tinhtrang */
		private $ngayden = '';
		public function Set_ngayden($ngayden){ $this->ngayden = $ngayden; }
		public function Get_ngayden(){ return $this->ngayden; }

		/* Field: start */
		private $start = 0;
		public function Set_start($start){ $this->start = $start; }
		public function Get_start(){ return $this->start; }

		/* Field: num */
		private $num = 0;
		public function Set_num($num){ $this->num = $num; }
		public function Get_num(){ return $this->num; }

		/**
		 * Function load in database
		 */
		public function LayDanhSach(){

			$sql = "SELECT * FROM pk_hoso WHERE 1";

			if($this->mahs != "") $sql .= " AND mahs = '" . $this->mahs . "'";
			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->ngaykham != "") $sql .= " AND ngaykham = '" . $this->ngaykham . "'";
			if($this->mabs != "") $sql .= " AND mabs = '" . $this->mabs . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";
			if($this->tinhtrang != "") $sql .= " AND tinhtrang = '" . $this->tinhtrang . "'";
			$sql .= " ORDER BY ngaykham DESC";
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_hoso WHERE 1";

			if($this->mahs != "") $sql .= " AND mahs = '" . $this->mahs . "'";
			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->ngaykham != "") $sql .= " AND ngaykham = '" . $this->ngaykham . "'";
			if($this->mabs != "") $sql .= " AND mabs = '" . $this->mabs . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";
			if($this->tinhtrang != "") $sql .= " AND tinhtrang = '" . $this->tinhtrang . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
		
		
		public function LayThongTinDonThuoc(){

			$sql = "SELECT hs.*,bn.* FROM pk_hoso hs INNER JOIN pk_benhnhan bn ON  bn.id = hs.mabn WHERE  hs.mahs = '" . $this->mahs . "'";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}		

		public function Baocaokhambenh(){

			$sql = "SELECT pk.ngaykham,pk.chandoan,bn.* FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 AND ";
			$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaykham DESC";
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function Baocaokhambenh_demsoluong(){

			$sql = "SELECT count(pk.mahs) as sl FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 AND ";
			$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaykham DESC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}


		public function thongkekhambenh(){

			$sql = "SELECT DATE(pk.ngaykham) as ngaykham,COUNT(pk.mahs) as sl FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 AND ";
			$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " GROUP BY DATE(pk.ngaykham) ";
			$sql .= " ORDER BY ngaykham ASC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}


		public function Baocaokhambenh_phantrang(){

			$sql = "SELECT pk.ngaykham,pk.chandoan,bn.* FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 AND ";
			$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaykham DESC";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;
			
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}


		public function thongkesudungthuoc_demsoluong(){
			$service = new dataservice();

					$list_table = '';
					//xu ly tim list table pacs can join trong chỉ định xquang từ ngày đến ngày //
					
						// Xu Ly Tim cac khoan thoi gian insert cua cac dong chi dịnh từ ngày đến ngay //	
					$sql_tim_list_thoigian = "SELECT * FROM (SELECT year(pk.ngaykham) as nam,Month(pk.ngaykham) as thang  FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 ";
								
						if($this->ngaytu != "" && $this->ngayden != "")
							{
								$sql_tim_list_thoigian = $sql_tim_list_thoigian." AND pk.ngaykham BETWEEN ('". $this->ngaytu ." 00:00:00') AND ('". $this->ngayden ." 23:59:59')";
							}
						else {$sql_tim_list_thoigian = $sql_tim_list_thoigian." AND  pk.ngaykham BETWEEN '".DATE('Y-m-d 00:00:00')."' AND '".DATE('Y-m-d 23:59:59')."'";}
					
					$sql_tim_list_thoigian .= ") as temp WHERE 1 GROUP BY temp.nam,temp.thang ";	
//echo 		$sql_tim_list_thoigian;			
					$data_list_table_pacs =	$service->ExecuteQuery($sql_tim_list_thoigian);
					$n_data_list_table_pacs = $data_list_table_pacs == false ? 0:count($data_list_table_pacs);
					if($n_data_list_table_pacs > 0){
						// duyet qua cac khoan thoi gian để nối dữ liệu các bảng mà có tồn tại chỉ định từ ngày đến ngày //
						for($i=0;$i<$n_data_list_table_pacs;$i++){
							$thang = $data_list_table_pacs[$i]['thang'];
							$nam =$data_list_table_pacs[$i]['nam'];
							if(strlen($thang) < 2 ) $thang = '0'.$thang;
							$table = 'pk_donthuoc'.$thang.$nam;	
							// check tồn tại của bảng, nếu bảng không tồn tại mà nối chuỗi vào sẽ lỗi toàn bộ câu sql tìm kiếm //
							$sql_checktontaibang = "SHOW TABLES LIKE '".$table."' ";
							$data_checktontaibang= $service->ExecuteQuery($sql_checktontaibang);
							if($data_checktontaibang != false){	
								// nếu bảng tồn tại thì nối các bảng lại bằng UNION //
								if($list_table == '') $list_table = " SELECT mahs,mathuoc,tenthuoc,donvi,soluong FROM  `".$table."` ";
								else  $list_table .= " UNION ALL SELECT mahs,mathuoc,tenthuoc,donvi,soluong FROM  `".$table."` ";
							}						
						}
					}

			if($list_table != ''){
				$sql = "SELECT count(pk.mahs) as sl,dt.mathuoc,dt.tenthuoc FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn INNER JOIN (".$list_table.") dt ON dt.mahs = pk.mahs WHERE tinhtrang= 1 AND ";
				$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";
				$sql .= " GROUP BY dt.mathuoc ORDER BY `sl` DESC LIMIT 0 , 10 ";
			}else{
				$sql = "SELECT count(pk.mahs) as sl,'' as mathuoc,'' as tenthuoc FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn  WHERE bn.id<0 AND ";
				$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			}
			//echo $sql;

			return $service->ExecuteQuery($sql);
		}
	
	
		public function thongkesudungthuoc_Tongsoluong(){
			$service = new dataservice();

					$list_table = '';
					//xu ly tim list table pacs can join trong chỉ định xquang từ ngày đến ngày //
					
						// Xu Ly Tim cac khoan thoi gian insert cua cac dong chi dịnh từ ngày đến ngay //	
					$sql_tim_list_thoigian = "SELECT * FROM (SELECT year(pk.ngaykham) as nam,Month(pk.ngaykham) as thang  FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 ";
								
						if($this->ngaytu != "" && $this->ngayden != "")
							{
								$sql_tim_list_thoigian = $sql_tim_list_thoigian." AND pk.ngaykham BETWEEN ('". $this->ngaytu ." 00:00:00') AND ('". $this->ngayden ." 23:59:59')";
							}
						else {$sql_tim_list_thoigian = $sql_tim_list_thoigian." AND  pk.ngaykham BETWEEN '".DATE('Y-m-d 00:00:00')."' AND '".DATE('Y-m-d 23:59:59')."'";}
					
					$sql_tim_list_thoigian .= ") as temp WHERE 1 GROUP BY temp.nam,temp.thang ";	
		
					$data_list_table_pacs =	$service->ExecuteQuery($sql_tim_list_thoigian);
					$n_data_list_table_pacs = $data_list_table_pacs == false ? 0:count($data_list_table_pacs);
					if($n_data_list_table_pacs > 0){
						// duyet qua cac khoan thoi gian để nối dữ liệu các bảng mà có tồn tại chỉ định từ ngày đến ngày //
						for($i=0;$i<$n_data_list_table_pacs;$i++){
							$thang = $data_list_table_pacs[$i]['thang'];
							$nam =$data_list_table_pacs[$i]['nam'];
							if(strlen($thang) < 2 ) $thang = '0'.$thang;
							$table = 'pk_donthuoc'.$thang.$nam;	
							// check tồn tại của bảng, nếu bảng không tồn tại mà nối chuỗi vào sẽ lỗi toàn bộ câu sql tìm kiếm //
							$sql_checktontaibang = "SHOW TABLES LIKE '".$table."' ";
							$data_checktontaibang= $service->ExecuteQuery($sql_checktontaibang);
							if($data_checktontaibang != false){	
								// nếu bảng tồn tại thì nối các bảng lại bằng UNION //
								if($list_table == '') $list_table = " SELECT mahs,mathuoc,tenthuoc,donvi,soluong FROM  `".$table."` ";
								else  $list_table .= " UNION ALL SELECT mahs,mathuoc,tenthuoc,donvi,soluong FROM  `".$table."` ";
							}						
						}
					}

			if($list_table != ''){
				$sql = "SELECT count(pk.mahs) as sl,dt.mathuoc,dt.tenthuoc FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn INNER JOIN (".$list_table.") dt ON dt.mahs = pk.mahs WHERE tinhtrang= 1 AND ";
				$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";
			}else{
				$sql = "SELECT count(pk.mahs) as sl,'' as mathuoc,'' as tenthuoc FROM pk_hoso pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn  WHERE bn.id<0 AND ";
				$sql .= " pk.ngaykham BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";
			}
			//echo $sql;

			return $service->ExecuteQuery($sql);
		}	

		public function Baocaosieuam_demsoluong(){

			$sql = "SELECT count(pk.maphieusa) as sl FROM pk_sieuam pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE pk.tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaysa DESC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function Baocaosieuam_phantrang(){

			$sql = "SELECT pk.ngaysa,pk.tenvungkhaosat,bn.* FROM pk_sieuam pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE pk.tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaysa DESC";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;
			
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}


		public function thongkesieuam(){

			$sql = "SELECT DATE(pk.ngaysa) as ngaykham,COUNT(pk.maphieusa) as sl FROM pk_sieuam pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " GROUP BY DATE(pk.ngaysa) ";
			$sql .= " ORDER BY ngaysa ASC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function Baocaonoisoi_demsoluong(){

			$sql = "SELECT count(pk.maphieuns) as sl FROM pk_noisoi pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE pk.tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaysa DESC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function Baocaonoisoi_phantrang(){

			$sql = "SELECT pk.ngaysa,pk.tenvungkhaosat,bn.* FROM pk_noisoi pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE pk.tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaysa DESC";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;
			
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}	

		public function Baocaoxquang_demsoluong(){

			$sql = "SELECT count(pk.maphieuxq) as sl FROM pk_xquang pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE pk.tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaysa DESC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function Baocaoxquang_phantrang(){

			$sql = "SELECT pk.ngaysa,pk.tenvungkhaosat,bn.* FROM pk_xquang pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE pk.tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " ORDER BY ngaysa DESC";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;
			
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}	
		
		public function thongkenoisoi(){

			$sql = "SELECT DATE(pk.ngaysa) as ngaykham,COUNT(pk.maphieuns) as sl FROM pk_noisoi pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " GROUP BY DATE(pk.ngaysa) ";
			$sql .= " ORDER BY ngaysa ASC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}	
		
		
		public function thongkexquang(){

			$sql = "SELECT DATE(pk.ngaysa) as ngaykham,COUNT(pk.maphieuns) as sl FROM pk_xquang pk INNER JOIN pk_benhnhan bn ON bn.id = pk.mabn WHERE tinhtrang= 1 AND ";
			$sql .= " pk.ngaysa BETWEEN '".$this->ngaytu." 00:00:00' AND '".$this->ngayden." 23:59:59' ";

			$sql .= " GROUP BY DATE(pk.ngaysa) ";
			$sql .= " ORDER BY ngaysa ASC";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}			
	}
?>
