<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 26/2/2017 8:31:49 PM
	 */
	
	class oppinc {
		
		private $tableName = "";
		private $tableNameKey = "";
		private $tableKey = "";
		private $nameStoredProcedure = "";
		private $simple = false;
		private $arrayField = array();
		private $arrayColumnKey = array();
		private $start = "";
		private $num = "";
		
		public function Set_tableName($tableName){ $this->tableName = $tableName; }
		public function Get_tableName(){ return $this->tableName; }
		
		public function Set_tableNameKey($tableNameKey){ $this->tableNameKey = $tableNameKey; }
		public function Get_tableNameKey(){ return $this->tableNameKey; }
		
		public function Set_tableKey($tableKey){ $this->tableKey = $tableKey; }
		public function Get_tableKey(){ return $this->tableKey; }
		
		public function Set_nameStoredProcedure($nameStoredProcedure){ $this->nameStoredProcedure = $nameStoredProcedure; }
		public function Get_nameStoredProcedure(){ return $this->nameStoredProcedure; }
		
		public function Set_simple($simple){ $this->simple = $simple; }
		public function Get_simple(){ return $this->simple; }
		
		public function Set_Field($name, $value){ $this->arrayField[$name] = $value; }
		public function Get_Field($name){ return $this->arrayField[$name]; }
		public function Get_FieldALL(){ return $this->arrayField; }
		
		public function Set_ColumnKey($name, $value){ $this->arrayColumnKey[$name] = $value; }
		public function Get_ColumnKey($name){ return $this->arrayColumnKey[$name]; }
		public function Get_ColumnKeyALL(){ return $this->arrayColumnKey; }
		
		public function Set_start($start){ $this->start = $start; }
		public function Get_start(){ return $this->start; }
		
		public function Set_num($num){ $this->num = $num; }
		public function Get_num(){ return $this->num; }
		
		public function Add() {
			if($this->arrayField != false && $this->tableNameKey != "" && $this->tableName != ""){
				if($this->arrayField[$this->tableNameKey] == ""){
					$id = new LayID();
					if($this->tableKey == "") $this->tableKey = "AUTO";
					$temp = $id->LayID($this->tableKey);
					$this->arrayField[$this->tableNameKey] = $temp;
				}
				$header = array_keys($this->arrayField);
				$temp_key = "`" . implode("`, `", $header) . "`";
				$temp_val = '"' . implode('", "', $this->arrayField) . '"';
				$sql = "INSERT INTO `" . $this->tableName . "`(" . $temp_key . ") VALUES(" . $temp_val . ")";
				//echo $sql;
				
				$service = new dataservice();//echo $sql;
				return $service->ExecuteNonQuery($sql);
			}
			else{
				if($this->arrayField != false ) $this->Exception("Data array is not null!");
				else if($this->tableNameKey != "") $this->Exception("TableName is not null!");
				else if($this->tableName != "") $this->Exception("TableName is not null!");
				else $this->Exception("Call > Add > Wrong syntax!");
				return false;
			}
		}
		
		public function Add_Show() {
			if($this->arrayField != false && $this->tableNameKey != "" && $this->tableName != ""){
				if($this->arrayField[$this->tableNameKey] == ""){
					$id = new LayID();
					if($this->tableKey == "") $this->tableKey = "AUTO";
					$temp = $id->LayID($this->tableKey);
					$this->arrayField[$this->tableNameKey] = $temp;
				}
				$header = array_keys($this->arrayField);
				$temp_key = "`" . implode("`, `", $header) . "`";
				$temp_val = '"' . implode('", "', $this->arrayField) . '"';
				$sql = "INSERT INTO `" . $this->tableName . "`(" . $temp_key . ") VALUES(" . $temp_val . ")";
				echo $sql;
				
				//$service = new dataservice();//echo $sql;
				//return $service->ExecuteNonQuery($sql);
			}
			else{
				if($this->arrayField != false ) $this->Exception("Data array is not null!");
				else if($this->tableNameKey != "") $this->Exception("TableName is not null!");
				else if($this->tableName != "") $this->Exception("TableName is not null!");
				else $this->Exception("Call > Add > Wrong syntax!");
				return false;
			}
		}
		public function Del() {
			if($this->arrayField != false && $this->tableNameKey != "" && $this->tableName != ""){
				$sql = "DELETE FROM `" . $this->tableName . "` WHERE " . $this->tableNameKey . " = '" . $this->arrayField[$this->tableNameKey] . "'";
				$header = array_keys($this->arrayField);
				
				foreach ($header as $key => $rowsName){
					if($rowsName == $this->tableNameKey) continue;
					if($this->arrayField[$rowsName] != "") $sql .= " AND " . $rowsName . " = '" . $this->arrayField[$rowsName] . "'";
				}
				//echo $sql;
				$service = new dataservice();
				return $service->ExecuteNonQuery($sql);
			}
			else{
				if($this->arrayField != false ) $this->Exception("Data array is not null!");
				else if($this->tableNameKey != "") $this->Exception("TableName is not null!");
				else if($this->tableName != "") $this->Exception("TableName is not null!");
				else $this->Exception("Call > Del > Wrong syntax!");
				return false;
			}
		}
		public function Update() {
			//cũ
			if($this->arrayField != false && $this->tableNameKey != "" && $this->tableName != ""){
				$sql = "UPDATE `" . $this->tableName . "` SET `" . $this->tableNameKey . "` = '" . $this->arrayField[$this->tableNameKey] . "'";
				$header = array_keys($this->arrayField);
				
				foreach ($header as $key => $rowsName){
					if($rowsName == $this->tableNameKey) continue;
					if($this->arrayField[$rowsName] != "") $sql .= ', `' . $rowsName . '` = "' . $this->arrayField[$rowsName] . '"';
				}
				$sql .= " WHERE " . $this->tableNameKey . " = '" . $this->arrayField[$this->tableNameKey] . "'";
				//echo $sql;
				$service = new dataservice();
				return $service->ExecuteNonQuery($sql);
			}
			//mới
			if($this->arrayField != false && $this->tableNameKey == "" && $this->tableName != ""){
				$sql = "UPDATE `" . $this->tableName . "` SET ";
				$sql_temp1 = '';
				$sql_temp2 = '';
				$header = array_keys($this->arrayField);
				
				foreach ($header as $key => $rowsName){
					if($rowsName == $this->tableNameKey) continue;
					if($this->arrayField[$rowsName] != "") $sql_temp1 .= ", " . $rowsName . " = '" . $this->arrayField[$rowsName] . "'";
				}
				
				$sql_temp1 = trim($sql_temp1,',');	
				$sql .= $sql_temp1;	
				
				//SET WHERE
				$sql .= " WHERE ";
				$header_where = array_keys($this->arrayColumnKey);
				foreach ($header_where as $key => $clsName){
					if($this->arrayColumnKey[$clsName] != "") $sql_temp2 .= " AND " . $clsName . " = '" . $this->arrayColumnKey[$clsName] . "'";
				}
				
				$sql_temp2 = trim($sql_temp2,' AND');
				$sql .= $sql_temp2;
				echo $sql;
				$service = new dataservice();
				return $service->ExecuteNonQuery($sql);
			}
			else{
				if($this->arrayField != false ) $this->Exception("Data array is not null!");
				else if($this->tableNameKey != "") $this->Exception("TableName is not null!");
				else if($this->tableName != "") $this->Exception("TableName is not null!");
				else $this->Exception("Call > Update > Wrong syntax!");
				return false;
			}
		}
		
		public function Update_Show() {
			//cũ
			if($this->arrayField != false && $this->tableNameKey != "" && $this->tableName != ""){
				$sql = "UPDATE `" . $this->tableName . "` SET `" . $this->tableNameKey . "` = '" . $this->arrayField[$this->tableNameKey] . "'";
				$header = array_keys($this->arrayField);
				
				foreach ($header as $key => $rowsName){
					if($rowsName == $this->tableNameKey) continue;
					if($this->arrayField[$rowsName] != "") $sql .= ", `" . $rowsName . "` = '" . $this->arrayField[$rowsName] . "'";
				}
				$sql .= " WHERE " . $this->tableNameKey . " = '" . $this->arrayField[$this->tableNameKey] . "'";
					echo $sql;
				$service = new dataservice();
				return $service->ExecuteNonQuery($sql);
			}
			//mới
			if($this->arrayField != false && $this->tableNameKey == "" && $this->tableName != ""){
				$sql = "UPDATE `" . $this->tableName . "` SET ";
				$sql_temp1 = '';
				$sql_temp2 = '';
				$header = array_keys($this->arrayField);
				
				foreach ($header as $key => $rowsName){
					if($rowsName == $this->tableNameKey) continue;
					if($this->arrayField[$rowsName] != "") $sql_temp1 .= ", " . $rowsName . " = '" . $this->arrayField[$rowsName] . "'";
				}
				
				$sql_temp1 = trim($sql_temp1,',');	
				$sql .= $sql_temp1;	
				
				//SET WHERE
				$sql .= " WHERE ";
				$header_where = array_keys($this->arrayColumnKey);
				foreach ($header_where as $key => $clsName){
					if($this->arrayColumnKey[$clsName] != "") $sql_temp2 .= " AND " . $clsName . " = '" . $this->arrayColumnKey[$clsName] . "'";
				}
				
				$sql_temp2 = trim($sql_temp2,' AND');
				$sql .= $sql_temp2;
				echo $sql;
				//$service = new dataservice();
				//return $service->ExecuteNonQuery($sql);
			}
			else{
				if($this->arrayField != false ) $this->Exception("Data array is not null!");
				else if($this->tableNameKey != "") $this->Exception("TableName is not null!");
				else if($this->tableName != "") $this->Exception("TableName is not null!");
				else $this->Exception("Call > Update > Wrong syntax!");
				return false;
			}
		}
		public function LoadList() {
			if($this->tableName != ""){
				$sql = "SELECT * FROM `" . $this->tableName . "` WHERE 1";
				if($this->arrayField != false){
					$header = array_keys($this->arrayField);
					foreach ($header as $key => $rowsName){
						//if($rowsName == $this->tableNameKey) continue;
						if($this->arrayField[$rowsName] != "") $sql .= " AND " . $rowsName . " = '" . $this->arrayField[$rowsName] . "'";
					}
				}
				$sql .= " order by id asc";//echo $sql;
				$service = new dataservice();
				return $service->ExecuteQuery($sql);
			}
			else{
				if($this->tableName != "") $this->Exception("TableName is not null!");
				else $this->Exception("Call > LoadList > Wrong syntax!");
				return false;
			}
		}
		public function LoadListLimit() {
			if($this->tableName != ""){
				$header = array_keys($this->arrayField);
				$sql = "SELECT * FROM `" . $this->tableName . "` WHERE 1";
				if($this->arrayField != false){
					$header = array_keys($this->arrayField);
					foreach ($header as $key => $rowsName){
						//if($rowsName == $this->tableNameKey) continue;
						if($this->arrayField[$rowsName] != "") $sql .= " AND " . $rowsName . " = '" . $this->arrayField[$rowsName] . "'";
					}
				}
				if($this->start != "" && $this->num != "") $sql .= " LIMIT " . $this->start . ", " . $this->num;
				echo $sql;
				$service = new dataservice();
				return $service->ExecuteQuery($sql);
			}
			else{
				if($this->tableName != "") $this->Exception("TableName is not null!");
				else $this->Exception("Call > LoadListLimit > Wrong syntax!");
				return false;
			}
		}
		public function CallStoredProcedure(){
			if($this->nameStoredProcedure != ""){
				if($this->arrayField == false) $sql = "call `" . $this->nameStoredProcedure . "`();";
				else{
					$temp_val = "'" . implode("', '", $this->arrayField) . "'";
					$sql = "call `" . $this->nameStoredProcedure . "`(" . $temp_val . ");";
				}
				$service = new dataservice();
				
				if($this->simple) return $service->ExecuteQueryFull($sql);
				else return $service->ExecuteQuery($sql);
			}
			else return false;
		}
		public function getStoredProcedure(){
			if($this->nameStoredProcedure != ""){
				if($this->arrayField == false) $sql = "call `" . $this->nameStoredProcedure . "`();";
				else{
					$temp_val = "'" . implode("', '", $this->arrayField) . "'";
					$sql = "call `" . $this->nameStoredProcedure . "`(" . $temp_val . ")";
				}
				return $sql;
			}
			else return "";
		}
		private function Exception($mgr){
			date_default_timezone_set('Asia/Ho_Chi_Minh');
			if(!isset($_SESSION)) { session_start(); }
			//Đường dẫn lưu trữ
			$path = "../log/error/leo_error.txt";
			//if(!file_exists($path)) $path = "../../log/error/leo_error.txt";
			//Người dùng
			$manguoidung = $_SESSION["MaNguoiDung_TYT8051913"];
			$tennguoidung = $_SESSION["TenNguoiDung_TYT8051913"];
			//Ghi log
			$myfile = fopen($path, "a");
			$string = "- Date: " . date('Y-m-d H:i:s') . "; MDN: " . $manguoidung . "; TND:" . $tennguoidung . "; Error: " . $mgr . "\n";
			fwrite($myfile, $string);
			fclose($myfile);
		}
	}
?>
