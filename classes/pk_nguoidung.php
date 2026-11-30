<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 12/13/2019 9:02:28 AM
	 */
	class pk_nguoidung {
		/* All field of class */

		/* Field: manguoidung - manguoidung */
		private $manguoidung = "";
		public function Set_manguoidung($manguoidung){ $this->manguoidung = $manguoidung; }
		public function Get_manguoidung(){ return $this->manguoidung; }

		/* Field: matkhau - matkhau */
		private $matkhau = "";
		public function Set_matkhau($matkhau){ $this->matkhau = $matkhau; }
		public function Get_matkhau(){ return $this->matkhau; }

		/* Field: tennguoidung - tennguoidung */
		private $tennguoidung = "";
		public function Set_tennguoidung($tennguoidung){ $this->tennguoidung = $tennguoidung; }
		public function Get_tennguoidung(){ return $this->tennguoidung; }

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

			$sql = "SELECT * FROM pk_nguoidung WHERE 1";

			if($this->manguoidung != "") $sql .= " AND manguoidung = '" . $this->manguoidung . "'";
			if($this->matkhau != "") $sql .= " AND matkhau = '" . $this->matkhau . "'";
			if($this->tennguoidung != "") $sql .= " AND tennguoidung = '" . $this->tennguoidung . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_nguoidung WHERE 1";

			if($this->manguoidung != "") $sql .= " AND manguoidung = '" . $this->manguoidung . "'";
			if($this->matkhau != "") $sql .= " AND matkhau = '" . $this->matkhau . "'";
			if($this->tennguoidung != "") $sql .= " AND tennguoidung = '" . $this->tennguoidung . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
	}
?>
