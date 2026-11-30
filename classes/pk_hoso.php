<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/29/2019 10:48:18 PM
	 */
	class pk_hoso {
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

			$sql = "SELECT hs.*,bn.*,hs.id as idhs FROM pk_hoso hs INNER JOIN pk_benhnhan bn ON  bn.id = hs.mabn WHERE  hs.mahs = '" . $this->mahs . "'";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}		
	
		public function ThongTinNguoiDung($manguoidung){

			$sql = "SELECT * FROM pk_nguoidung WHERE mabs='". $manguoidung ."'";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
	
	}
?>
