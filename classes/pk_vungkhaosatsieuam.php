<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 */
	class pk_vungkhaosatsieuam {

		/**
		 * Function insert to database
		 */
		public function Them($mavks, $tenvks, $motavks, $ketluan){
			if($mavks == ""){
				$id = new LayID();
				$mavks = $id->LayID('VKS');
			}

			$sql = "INSERT INTO `pk_vungkhaosatsieuam`( `mavks`, `tenvks`, `motavks`, `ketluan`,`stt`) VALUES('" . $mavks . "', '" . $tenvks . "', '" . $motavks . "', '". $ketluan ."',20)";

			$service = new dataservice();
			return $service->ExecuteNonQuery($sql);
		}

		/**
		 * Function delete in database
		 */
		public function Xoa($mavks, $tenvks, $motavks, $madv){

			$sql = "DELETE FROM `pk_vungkhaosatsieuam` WHERE  `mavks` = '" . $mavks . "'";

			$service = new dataservice();
			return $service->ExecuteNonQuery($sql);
		}

		/**
		 * Function update in database
		 */
		public function CapNhat($mavks, $tenvks, $motavks, $ketluan){

			$sql = "UPDATE `pk_vungkhaosatsieuam` SET `mavks` = '" . $mavks . "'";

			if($tenvks != "")
				$sql .= ", `tenvks` = '" . $tenvks . "'";

			if($motavks != "")
				$sql .= ", `motavks` = '" . $motavks . "'";

            if($ketluan != "")
                $sql .= ", `ketluan` = '" . $ketluan . "'";                        
			$sql .= " WHERE `mavks` = '" . $mavks . "'";
                        
			$service = new dataservice();
			return $service->ExecuteNonQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSach($mavks, $tenvks, $motavks){

			$sql = "SELECT * FROM `pk_vungkhaosatsieuam` WHERE 1";

			if($mavks != "")
				$sql .= " AND `mavks` = '" . $mavks . "'";

			if($tenvks != "")
				$sql .= " AND `tenvks` LIKE '%" . $tenvks . "%'";

			if($motavks != "")
				$sql .= " AND `motavks` LIKE '%" . $motavks . "%'";

				 $sql .= " ORDER BY stt ASC ";
			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load json in database
		 */
		public function LayDanhSachJson($mavks, $tenvks){

			$sql = "SELECT * FROM `pk_vungkhaosatsieuam` WHERE 1";


			if($mavks != "")
				$sql .= " AND `mavks` = '" . $mavks . "'";

			if($tenvks != "")
				$sql .= " AND `tenvks` = '" . $tenvks . "'";

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}

		/**
		 * Function load in database
		 */
		public function LayDanhSachPhanTrang($mavks, $tenvks, $motavks, $madv, $start, $num){

			$sql = "SELECT * FROM `pk_vungkhaosatsieuam` WHERE 1";

			if($mavks != "")
				$sql .= " AND `mavks` = '" . $mavks . "'";

			if($tenvks != "")
				$sql .= " AND `tenvks` LIKE '%" . $tenvks . "%'";

			if($motavks != "")
				$sql .= " AND `motavks` LIKE '%" . $motavks . "%'";

			if($madv != "")
				$sql .= " AND `madv` LIKE '%" . $madv . "%'";
                        
                        $sql .= " ORDER BY id ASC ";
			$sql .= " LIMIT " . $start . ", " . $num;

			$service = new dataservice();
			return $service->ExecuteQuery($sql);
		}
                
		
         public function vitriupdate($id,$mavks)
          {    
              if($mavks != "")
              {
              $sql = "UPDATE `pk_vungkhaosatsieuam` SET id=".$id." WHERE  mavks='".$mavks."'";
              }
              $service = new dataservice();
              return $service->ExecuteNonQuery($sql);
              
          }   
	}
?>
