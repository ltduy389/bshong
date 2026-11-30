<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 11/19/2019 10:35:52 AM
	 */
	class donthuoc_mau_chitiet {
		/* All field of class */

		/* Field: madt_mau -  */
		private $madt_mau = "";
		public function Set_madt_mau($madt_mau){ $this->madt_mau = $madt_mau; }
		public function Get_madt_mau(){ return $this->madt_mau; }

		/* Field: tendonmau -  */
		private $tendonmau = "";
		public function Set_tendonmau($tendonmau){ $this->tendonmau = $tendonmau; }
		public function Get_tendonmau(){ return $this->tendonmau; }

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
		private $cachdung = 0;
		public function Set_cachdung($cachdung){ $this->cachdung = $cachdung; }
		public function Get_cachdung(){ return $this->cachdung; }

		/* Field: soluong -  */
		private $soluong = "";
		public function Set_soluong($soluong){ $this->soluong = $soluong; }
		public function Get_soluong(){ return $this->soluong; }

		/* Field: soluong -  */
		private $madt = "";
		public function Set_madt($madt){ $this->madt = $madt; }
		public function Get_madt(){ return $this->madt; }

		/* Field: songayuong -  */
		private $songayuong = 0;
		public function Set_songayuong($songayuong){ $this->songayuong = $songayuong; }
		public function Get_songayuong(){ return $this->songayuong; }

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

			$sql = "SELECT * FROM pk_donthuoc_mau_chitiet WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->madt_mau != "") $sql .= " AND madt_mau = '" . $this->madt_mau . "'";
			if($this->tendonmau != "") $sql .= " AND tendonmau = '" . $this->tendonmau . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";
			$sql .= " ORDER BY id DESC "; 
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_donthuoc_mau_chitiet WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->madt_mau != "") $sql .= " AND madt_mau = '" . $this->madt_mau . "'";
			if($this->tendonmau != "") $sql .= " AND tendonmau = '" . $this->tendonmau . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
		
		
		/**
		 * Function load in database
		 */
		public function LayDanhSachDonMau(){

			$sql = "SELECT * FROM pk_donthuoc_mau_chitiet WHERE  madt = '" . $this->madt . "'";
			if($this->madt_mau != "") $sql .= " AND madt_mau = '" . $this->madt_mau . "'";
			if($this->tendonmau != "") $sql .= " AND tendonmau = '" . $this->tendonmau . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";
			$sql .= " ORDER BY id DESC "; 
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}		
		
		
		/**
		 * Function load in database
		 */
		public function LayDanhSachDonMau_json(){

			$sql = "SELECT dtct.*,dt.songayuong,th.dongia FROM pk_donthuoc_mau_chitiet dtct INNER JOIN pk_dmthuoc th ON th.mathuoc = dtct.mathuoc INNER JOIN pk_donthuoc_mau dt ON dt.madt = dtct.madt WHERE  dt.madt = '" . $this->madt . "'";
			if($this->madt_mau != "") $sql .= " AND madt_mau = '" . $this->madt_mau . "'";
			if($this->tendonmau != "") $sql .= " AND tendonmau = '" . $this->tendonmau . "'";
			if($this->mathuoc != "") $sql .= " AND mathuoc = '" . $this->mathuoc . "'";
			if($this->tenthuoc != "") $sql .= " AND tenthuoc = '" . $this->tenthuoc . "'";
			if($this->donvi != "") $sql .= " AND donvi = '" . $this->donvi . "'";
			if($this->cachdung != "") $sql .= " AND cachdung = '" . $this->cachdung . "'";
			if($this->soluong != "") $sql .= " AND soluong = '" . $this->soluong . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";
			$sql .= " ORDER BY id DESC "; 
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}		
	}
?>
