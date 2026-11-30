<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 11/1/2019 2:47:49 PM
	 */
	class thongtinphongkham {
		/* All field of class */

		/* Field: tenphongkham -  */
		private $tenphongkham = "";
		public function Set_tenphongkham($tenphongkham){ $this->tenphongkham = $tenphongkham; }
		public function Get_tenphongkham(){ return $this->tenphongkham; }

		/* Field: diachiphongkham -  */
		private $diachiphongkham = "";
		public function Set_diachiphongkham($diachiphongkham){ $this->diachiphongkham = $diachiphongkham; }
		public function Get_diachiphongkham(){ return $this->diachiphongkham; }

		/* Field: tell -  */
		private $tell = "";
		public function Set_tell($tell){ $this->tell = $tell; }
		public function Get_tell(){ return $this->tell; }

		/* Field: icon -  */
		private $icon = "";
		public function Set_icon($icon){ $this->icon = $icon; }
		public function Get_icon(){ return $this->icon; }

		/* Field: tenbacsi -  */
		private $tenbacsi = "";
		public function Set_tenbacsi($tenbacsi){ $this->tenbacsi = $tenbacsi; }
		public function Get_tenbacsi(){ return $this->tenbacsi; }

		/* Field: mabs - MABS1 */
		private $mabs = "";
		public function Set_mabs($mabs){ $this->mabs = $mabs; }
		public function Get_mabs(){ return $this->mabs; }

		/* Field: macoso -  */
		private $macoso = "";
		public function Set_macoso($macoso){ $this->macoso = $macoso; }
		public function Get_macoso(){ return $this->macoso; }

		/* Field: macoso -  */
		private $ip_wan = "";
		public function Set_ip_wan($ip_wan){ $this->ip_wan = $ip_wan; }
		public function Get_ip_wan(){ return $this->ip_wan; }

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

			$sql = "SELECT * FROM pk_thongtinphongkham WHERE 1";

			if($this->macoso != "") $sql .= " AND macoso = '" . $this->macoso . "'";
			if($this->tenphongkham != "") $sql .= " AND tenphongkham = '" . $this->tenphongkham . "'";
			if($this->diachiphongkham != "") $sql .= " AND diachiphongkham = '" . $this->diachiphongkham . "'";
			if($this->tell != "") $sql .= " AND tell = '" . $this->tell . "'";
			if($this->icon != "") $sql .= " AND icon = '" . $this->icon . "'";
			if($this->tenbacsi != "") $sql .= " AND tenbacsi = '" . $this->tenbacsi . "'";
			if($this->mabs != "") $sql .= " AND mabs = '" . $this->mabs . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_thongtinphongkham WHERE 1";

			if($this->macoso != "") $sql .= " AND macoso = '" . $this->macoso . "'";
			if($this->tenphongkham != "") $sql .= " AND tenphongkham = '" . $this->tenphongkham . "'";
			if($this->diachiphongkham != "") $sql .= " AND diachiphongkham = '" . $this->diachiphongkham . "'";
			if($this->tell != "") $sql .= " AND tell = '" . $this->tell . "'";
			if($this->icon != "") $sql .= " AND icon = '" . $this->icon . "'";
			if($this->tenbacsi != "") $sql .= " AND tenbacsi = '" . $this->tenbacsi . "'";
			if($this->mabs != "") $sql .= " AND mabs = '" . $this->mabs . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
		
		public function LayDanhSachDanToc(){

			$sql = "SELECT * FROM pk_ip_lienket WHERE ip_wan='". $this->ip_wan ."' ";
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function LayDanhSachDanToc2(){

			$sql = "SELECT * FROM pk_dmdantoc WHERE 1 ";
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		function get_client_ip() {
			$ipaddress = '';
			if (isset($_SERVER['HTTP_CLIENT_IP']))
				$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
			else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
				$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
			else if(isset($_SERVER['HTTP_X_FORWARDED']))
				$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
			else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
				$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
			else if(isset($_SERVER['HTTP_FORWARDED']))
				$ipaddress = $_SERVER['HTTP_FORWARDED'];
			else if(isset($_SERVER['REMOTE_ADDR']))
				$ipaddress = $_SERVER['REMOTE_ADDR'];
			else
				$ipaddress = 'UNKNOWN';
			return $ipaddress;
		}
		
		
		
		
	}
?>
