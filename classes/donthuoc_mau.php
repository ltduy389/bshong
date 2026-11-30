<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 11/19/2019 3:14:56 PM
	 */
	class donthuoc_mau {
		/* All field of class */

		/* Field: madt -  */
		private $madt = "";
		public function Set_madt($madt){ $this->madt = $madt; }
		public function Get_madt(){ return $this->madt; }

		/* Field: tendonmau -  */
		private $tendonmau = "";
		public function Set_tendonmau($tendonmau){ $this->tendonmau = $tendonmau; }
		public function Get_tendonmau(){ return $this->tendonmau; }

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

			$sql = "SELECT * FROM pk_donthuoc_mau WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->tendonmau != "") $sql .= " AND tendonmau = '" . $this->tendonmau . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_donthuoc_mau WHERE 1";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->tendonmau != "") $sql .= " AND tendonmau = '" . $this->tendonmau . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
		
		public function DMDonMau(){

			$sql = "SELECT * FROM pk_donthuoc_mau WHERE tinhtrang=1 ";

			if($this->madt != "") $sql .= " AND madt = '" . $this->madt . "'";
			if($this->tendonmau != "") $sql .= " AND tendonmau = '" . $this->tendonmau . "'";
			if($this->songayuong != "") $sql .= " AND songayuong = '" . $this->songayuong . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}		
	}
?>
