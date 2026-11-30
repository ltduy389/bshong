<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/24/2019 9:44:49 AM
	 */
	class donthuoc {
		/* All field of class */

		/* Field: madt -  */
		private $madt = "";
		public function Set_madt($madt){ $this->madt = $madt; }
		public function Get_madt(){ return $this->madt; }

		/* Field: mahs -  */
		private $mahs = "";
		public function Set_mahs($mahs){ $this->mahs = $mahs; }
		public function Get_mahs(){ return $this->mahs; }

		/* Field: mathuoc -  */
		private $mathuoc = "";
		public function Set_mathuoc($mathuoc){ $this->mathuoc = $mathuoc; }
		public function Get_mathuoc(){ return $this->mathuoc; }

		/* Field: tenthuoc -  */
		private $tenthuoc = "";
		public function Set_tenthuoc($tenthuoc){ $this->tenthuoc = $tenthuoc; }
		public function Get_tenthuoc(){ return $this->tenthuoc; }

		/* Field: donvi -  */
		private $donvi = "";
		public function Set_donvi($donvi){ $this->donvi = $donvi; }
		public function Get_donvi(){ return $this->donvi; }

		/* Field: cachdung -  */
		private $cachdung = "";
		public function Set_cachdung($cachdung){ $this->cachdung = $cachdung; }
		public function Get_cachdung(){ return $this->cachdung; }

		/* Field: soluong -  */
		private $soluong = 0;
		public function Set_soluong($soluong){ $this->soluong = $soluong; }
		public function Get_soluong(){ return $this->soluong; }

		/* Field: start */
		private $start = 0;
		public function Set_start($start){ $this->start = $start; }
		public function Get_start(){ return $this->start; }

		/* Field: num */
		private $num = 0;
		public function Set_num($num){ $this->num = $num; }
		public function Get_num(){ return $this->num; }


		/* Field: cachdung -  */
		private $table = "";
		public function Set_table($table){ $this->table = $table; }
		public function Get_table(){ return $this->table; }

		/**
		 * Function load in database
		 */
		public function LayDanhSach(){

			$sql = "SELECT * FROM pk_donthuoc WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->mahs != "") $sql .= " AND mahs = '" . $this->mahs . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_donthuoc WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->mahs != "") $sql .= " AND mahs = '" . $this->mahs . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
		
		public function LayDanhSachKeDon(){
			$service = new dataservice();	
			if($this->mahs != ""){
				$table = "`pk_donthuoc".substr($this->mahs,2,2).'20'.substr($this->mahs,4,2)."`";
				$sql_checktontaibang = "SHOW TABLES LIKE '".$table."'";
				$data_checktontaibang= $service->ExecuteQuery($sql_checktontaibang);
				if($data_checktontaibang == false){
					$taobang = "CREATE TABLE ".$table." LIKE pk_donthuoc";
					$service->ExecuteNonQuery($taobang);				
				}			
			}else $table = "`pk_donthuoc`";
			$sql = "SELECT * FROM ".$table." WHERE ";
			
			if($this->mahs != "") $sql .= " mahs = '" . $this->mahs . "' ORDER BY id ";
			else $sql .= " id < 0 ";
			//echo $sql;
			return $service->ExecuteQuery($sql);
		}

		public function TaoBangDonThuoc(){
			$service = new dataservice();	
			$table = "`pk_donthuoc".substr($this->mahs,2,2).'20'.substr($this->mahs,4,2)."`";
			$sql_checktontaibang = "SHOW TABLES LIKE '".$table."'";
			$data_checktontaibang= $service->ExecuteQuery($sql_checktontaibang);
			if($data_checktontaibang == false){
				$taobang = "CREATE TABLE ".$table." LIKE pk_donthuoc";
				//echo $taobang;
				$service->ExecuteNonQuery($taobang);				
			}			
		}		


		public function KiemTraThuocTonTaiTrongToa(){
			$service = new dataservice();	
			$sql = " SELECT * FROM `".($this->table)."` WHERE mathuoc='". $this->mathuoc ."' AND mahs='". $this->mahs ."' ";
		//	echo $sql;
			return $service->ExecuteQuery($sql);
		}
	
		public function LayDanhSach_Danhmuc(){

			$sql = "SELECT * FROM pk_donthuoc WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->mahs != "") $sql .= " AND mahs = '" . $this->mahs . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSach_DanhmucPhanTrang(){

			$sql = "SELECT * FROM pk_donthuoc WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->mahs != "") $sql .= " AND mahs = '" . $this->mahs . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;
		//	echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function LayDanhSachDichVu(){

			$sql = "SELECT * FROM pk_dichvu WHERE mahs = '" . $this->mahs . "' ORDER BY id";
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}	
	
	}
?>
