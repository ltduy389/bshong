<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/19/2019 2:32:38 PM
	 */
	class benhnhan {
		/* All field of class */

		/* Field: mabn -  */
		private $mabn = "";
		public function Set_mabn($mabn){ $this->mabn = $mabn; }
		public function Get_mabn(){ return $this->mabn; }

		/* Field: hotenbn -  */
		private $hotenbn = "";
		public function Set_hotenbn($hotenbn){ $this->hotenbn = $hotenbn; }
		public function Get_hotenbn(){ return $this->hotenbn; }

		/* Field: diachi -  */
		private $diachi = "";
		public function Set_diachi($diachi){ $this->diachi = $diachi; }
		public function Get_diachi(){ return $this->diachi; }

		/* Field: gioitinh -  */
		private $gioitinh = 0;
		public function Set_gioitinh($gioitinh){ $this->gioitinh = $gioitinh; }
		public function Get_gioitinh(){ return $this->gioitinh; }

		/* Field: ngaysinh -  */
		private $ngaysinh = "";
		public function Set_ngaysinh($ngaysinh){ $this->ngaysinh = $ngaysinh; }
		public function Get_ngaysinh(){ return $this->ngaysinh; }

		/* Field: mahsgannhat -  */
		private $mahsgannhat = "";
		public function Set_mahsgannhat($mahsgannhat){ $this->mahsgannhat = $mahsgannhat; }
		public function Get_mahsgannhat(){ return $this->mahsgannhat; }

		/* Field: tiensubenh -  */
		private $tiensubenh = "";
		public function Set_tiensubenh($tiensubenh){ $this->tiensubenh = $tiensubenh; }
		public function Get_tiensubenh(){ return $this->tiensubenh; }

		/* Field: diungvoithuoc -  */
		private $diungvoithuoc = "";
		public function Set_diungvoithuoc($diungvoithuoc){ $this->diungvoithuoc = $diungvoithuoc; }
		public function Get_diungvoithuoc(){ return $this->diungvoithuoc; }

		/* Field: diungvoithuoc -  */
		private $cccd = "";
		public function Set_cccd($cccd){ $this->cccd = $cccd; }
		public function Get_cccd(){ return $this->cccd; }
		/* Field: diungvoithuoc -  */
		private $id = "";
		public function Set_id($id){ $this->id = $id; }
		public function Get_id(){ return $this->id; }

		/* Field: diungvoithuoc -  */
		private $sodienthoai = "";
		public function Set_sodienthoai($sodienthoai){ $this->sodienthoai = $sodienthoai; }
		public function Get_sodienthoai(){ return $this->sodienthoai; }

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

			$sql = "SELECT * FROM pk_benhnhan WHERE 1";

			if($this->id != "") $sql .= " AND id = " . $this->id ;
			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->hotenbn != "") $sql .= " AND hotenbn = '" . $this->hotenbn . "'";
			if($this->diachi != "") $sql .= " AND diachi = '" . $this->diachi . "'";
			if($this->gioitinh != "") $sql .= " AND gioitinh = '" . $this->gioitinh . "'";
			if($this->ngaysinh != "") $sql .= " AND ngaysinh = '" . $this->ngaysinh . "'";
			if($this->mahsgannhat != "") $sql .= " AND mahsgannhat = '" . $this->mahsgannhat . "'";
			if($this->tiensubenh != "") $sql .= " AND tiensubenh = '" . $this->tiensubenh . "'";
			if($this->diungvoithuoc != "") $sql .= " AND diungvoithuoc = '" . $this->diungvoithuoc . "'";
			if($this->cccd != "") $sql .= " AND cccd = '" . $this->cccd . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_benhnhan WHERE 1";

			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->hotenbn != "") $sql .= " AND hotenbn LIKE '%" . $this->hotenbn . "%'";
			if($this->diachi != "") $sql .= " AND diachi = '" . $this->diachi . "'";
			if($this->gioitinh != "") $sql .= " AND gioitinh = '" . $this->gioitinh . "'";
			if($this->ngaysinh != "") $sql .= " AND ngaysinh = '" . $this->ngaysinh . "'";
			if($this->mahsgannhat != "") $sql .= " AND mahsgannhat = '" . $this->mahsgannhat . "'";
			if($this->tiensubenh != "") $sql .= " AND tiensubenh = '" . $this->tiensubenh . "'";
			if($this->diungvoithuoc != "") $sql .= " AND diungvoithuoc = '" . $this->diungvoithuoc . "'";
			if($this->cccd != "") $sql .= " AND cccd = '" . $this->cccd . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
		
		
		public function LayDanhSach_Timkiem(){

			$sql = "SELECT * FROM pk_benhnhan bn WHERE 1";

			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->hotenbn != "") $sql .= " AND hotenbn LIKE '%" . $this->hotenbn . "%'";
			if($this->diachi != "") $sql .= " AND diachi = '" . $this->diachi . "'";
			if($this->gioitinh != "") $sql .= " AND gioitinh = '" . $this->gioitinh . "'";
			if($this->ngaysinh != "") $sql .= " AND ngaysinh = '" . $this->ngaysinh . "'";
			if($this->mahsgannhat != "") $sql .= " AND mahsgannhat = '" . $this->mahsgannhat . "'";
			if($this->tiensubenh != "") $sql .= " AND tiensubenh = '" . $this->tiensubenh . "'";
			if($this->diungvoithuoc != "") $sql .= " AND diungvoithuoc = '" . $this->diungvoithuoc . "'";
			if($this->sodienthoai != "") $sql .= " AND sodienthoai = '" . $this->sodienthoai."'" ;
			if($this->cccd != "") $sql .= " AND cccd = '" . $this->cccd . "'";
			if($this->id != "") $sql .= " AND id = " . $this->id ;
			$sql .= " ORDER BY ngaykhamgannhat  DESC ";			
			$sql .= " LIMIT 0,50 " ;

			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang_Timkiem(){

			$sql = "SELECT * FROM pk_benhnhan WHERE 1";

			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->hotenbn != "") $sql .= " AND hotenbn LIKE '%" . $this->hotenbn . "%'";
			if($this->diachi != "") $sql .= " AND diachi = '" . $this->diachi . "'";
			if($this->gioitinh != "") $sql .= " AND gioitinh = '" . $this->gioitinh . "'";
			if($this->ngaysinh != "") $sql .= " AND ngaysinh = '" . $this->ngaysinh . "'";
			if($this->mahsgannhat != "") $sql .= " AND mahsgannhat = '" . $this->mahsgannhat . "'";
			if($this->tiensubenh != "") $sql .= " AND tiensubenh = '" . $this->tiensubenh . "'";
			if($this->diungvoithuoc != "") $sql .= " AND diungvoithuoc = '" . $this->diungvoithuoc . "'";
			if($this->id != "") $sql .= " AND id = " . $this->id ;
			if($this->sodienthoai != "") $sql .= " AND sodienthoai = '" . $this->sodienthoai."'" ;
			if($this->cccd != "") $sql .= " AND cccd = '" . $this->cccd . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}	


		public function LayThongTinBenhNhanTheoIDBN(){

			$sql = "SELECT * FROM pk_benhnhan WHERE id=". $this->mabn ;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}			

		public function LayThongTinBenhNhanTheoMaBN(){

			$sql = "SELECT * FROM pk_benhnhan WHERE mabn='". $this->mabn ."' " ;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}	
		
	}
?>
