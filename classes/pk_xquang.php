<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 12/30/2019 10:41:15 AM
	 */
	class pk_xquang {
		/* All field of class */

		/* Field: maphieusa - maphieusa */
		private $maphieuxq = "";
		public function Set_maphieuxq($maphieuxq){ $this->maphieuxq = $maphieuxq; }
		public function Get_maphieuxq(){ return $this->maphieuxq; }

		/* Field: ngaysa - ngaysa */
		private $ngaysa = "";
		public function Set_ngaysa($ngaysa){ $this->ngaysa = $ngaysa; }
		public function Get_ngaysa(){ return $this->ngaysa; }

		/* Field: mabn - mabn */
		private $mabn = "";
		public function Set_mabn($mabn){ $this->mabn = $mabn; }
		public function Get_mabn(){ return $this->mabn; }

		/* Field: vungmota - vungmota */
		private $vungmota = "";
		public function Set_vungmota($vungmota){ $this->vungmota = $vungmota; }
		public function Get_vungmota(){ return $this->vungmota; }

		/* Field: ketluan - ketluan */
		private $ketluan = "";
		public function Set_ketluan($ketluan){ $this->ketluan = $ketluan; }
		public function Get_ketluan(){ return $this->ketluan; }

		/* Field: nguoithuchien - nguoithuchien */
		private $nguoithuchien = "";
		public function Set_nguoithuchien($nguoithuchien){ $this->nguoithuchien = $nguoithuchien; }
		public function Get_nguoithuchien(){ return $this->nguoithuchien; }

		/* Field: manguoithuchien - manguoithuchien */
		private $manguoithuchien = "";
		public function Set_manguoithuchien($manguoithuchien){ $this->manguoithuchien = $manguoithuchien; }
		public function Get_manguoithuchien(){ return $this->manguoithuchien; }

		/* Field: tenvungkhaosat - tenvungkhaosat */
		private $tenvungkhaosat = "";
		public function Set_tenvungkhaosat($tenvungkhaosat){ $this->tenvungkhaosat = $tenvungkhaosat; }
		public function Get_tenvungkhaosat(){ return $this->tenvungkhaosat; }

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

			$sql = "SELECT * FROM pk_xquang WHERE 1";

			if($this->maphieuxq != "") $sql .= " AND maphieuxq = '" . $this->maphieuxq . "'";
			if($this->ngaysa != "") $sql .= " AND ngaysa = '" . $this->ngaysa . "'";
			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->vungmota != "") $sql .= " AND vungmota = '" . $this->vungmota . "'";
			if($this->ketluan != "") $sql .= " AND ketluan = '" . $this->ketluan . "'";
			if($this->nguoithuchien != "") $sql .= " AND nguoithuchien = '" . $this->nguoithuchien . "'";
			if($this->manguoithuchien != "") $sql .= " AND manguoithuchien = '" . $this->manguoithuchien . "'";
			if($this->tenvungkhaosat != "") $sql .= " AND tenvungkhaosat = '" . $this->tenvungkhaosat . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang(){

			$sql = "SELECT * FROM pk_xquang WHERE 1";

			if($this->maphieuxq != "") $sql .= " AND maphieuxq = '" . $this->maphieuxq . "'";
			if($this->ngaysa != "") $sql .= " AND ngaysa = '" . $this->ngaysa . "'";
			if($this->mabn != "") $sql .= " AND mabn = '" . $this->mabn . "'";
			if($this->vungmota != "") $sql .= " AND vungmota = '" . $this->vungmota . "'";
			if($this->ketluan != "") $sql .= " AND ketluan = '" . $this->ketluan . "'";
			if($this->nguoithuchien != "") $sql .= " AND nguoithuchien = '" . $this->nguoithuchien . "'";
			if($this->manguoithuchien != "") $sql .= " AND manguoithuchien = '" . $this->manguoithuchien . "'";
			if($this->tenvungkhaosat != "") $sql .= " AND tenvungkhaosat = '" . $this->tenvungkhaosat . "'";
			$sql .= " LIMIT " . $this->start . ", " . $this->num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
		

		public function LayDaTa(){

			$sql = "SELECT sa.*,bn.*,bn.id as idbn,sa.id as idcode,vks.tenvks  FROM pk_xquang sa LEFT JOIN pk_vungkhaosatxquang vks ON vks.mavks = sa.mavks  INNER JOIN pk_benhnhan bn ON bn.id = sa.mabn WHERE maphieuxq = '" . $this->maphieuxq . "'";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}		

		public function LayDanhSachLichSu(){

			$sql = "SELECT sa.* FROM pk_xquang sa WHERE tinhtrang=1 ";

			if($this->maphieuxq != "") $sql .= " AND sa.maphieuxq = '" . $this->maphieuxq . "'";
			if($this->ngaysa != "") $sql .= " AND sa.ngaysa = '" . $this->ngaysa . "'";
			if($this->mabn != "") $sql .= " AND sa.mabn = '" . $this->mabn . "'";
			if($this->vungmota != "") $sql .= " AND sa.vungmota = '" . $this->vungmota . "'";
			if($this->ketluan != "") $sql .= " AND sa.ketluan = '" . $this->ketluan . "'";
			if($this->nguoithuchien != "") $sql .= " AND sa.nguoithuchien = '" . $this->nguoithuchien . "'";
			if($this->manguoithuchien != "") $sql .= " AND sa.manguoithuchien = '" . $this->manguoithuchien . "'";
			if($this->tenvungkhaosat != "") $sql .= " AND sa.tenvungkhaosat = '" . $this->tenvungkhaosat . "'";
			$sql .= " ORDER BY sa.ngaysa DESC ";
			//echo $sql;
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		public function XoaphieuSpam(){
			$sql = "DELETE FROM `pk_xquang` WHERE tinhtrang=0 AND DATE(ngayinsert) < '". date('Y-m-d') ."' ";
			$service = new dataservice();
			return $service->ExecuteNonQuery($sql);
		}
		
	}
?>
