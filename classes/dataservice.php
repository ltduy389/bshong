<?php
    if (!isset($_SESSION)) {
        if (!headers_sent()) {
            session_start();
        } elseif (isset($_COOKIE[session_name()])) {
            // Trang đã in HTML trước khi nạp class: vẫn đọc session từ cookie,
            // nhưng không gửi header cache để tránh cảnh báo "headers already sent".
            session_cache_limiter('');
            session_start();
        }
    }
	ini_set('MAX_EXECUTION_TIME', -1);
    class dataservice
    {
        private $server;
        private $username;
        private $password;
        private $database;
        private $magic_quotes_active; 
        private $real_escape_string_exists;
        private $m_link = false;

        private function CanExecuteAuthenticatedQuery() {
            return isset($_SESSION["manguoidung_pkdk"]) &&
                is_scalar($_SESSION["manguoidung_pkdk"]) &&
                (string) $_SESSION["manguoidung_pkdk"] !== '';
        }

        // A narrowly scoped pre-login query. No patient or clinical data is returned.
        public function GetUserForLogin($username) {
            if (!is_string($username) || $username === '') {
                return false;
            }
            if ($this->magic_quotes_active) {
                $username = stripslashes($username);
            }
            if (!mysql_set_charset('utf8', $this->m_link)) {
                error_log('BSHONG: unable to set database character set for login.');
                return false;
            }
            $username = mysql_real_escape_string($username, $this->m_link);
            if ($username === false) {
                return false;
            }
            $sql = "SELECT manguoidung, tennguoidung, matkhau FROM pk_nguoidung "
                . "WHERE manguoidung='" . $username . "' LIMIT 2";
            return $this->ExecuteQueryNguoiDung($sql);
        }

        /**
         * Hàm tạo, trong hàm tạo sẽ gọi hàm Connect() để thực thi kết nối
         */
        public function __construct() {
            /*Đọc các thông tin trong file cấu hình lp-config.php*/
			if(file_exists("../../lp-config.php"))
                require_once "../../lp-config.php";   /*Khi ở từng module*/
            if(file_exists("../lp-config.php"))
                require_once "../lp-config.php";   /*Khi ở từng module*/
            if(file_exists("lp-config.php"))
                require_once "lp-config.php";      /*Khi ở trang chính  */
            
            $sc = new SystemConfig(); /*Lớp này chứa trong file lp-config.php*/
            $this->server   = $sc->Get_server();
            $this->username = $sc->Get_username();
            $this->password = $sc->Get_password();
            $this->database = $sc->Get_database();
            /*Tự động mở kết nối CSDL khi gọi đến class*/
			
				if(@$this->Connect($this->server, $this->username, $this->password, $this->database))
				{
					$this->magic_quotes_active = get_magic_quotes_gpc(); 
					$this->real_escape_string_exists = function_exists( "mysql_real_escape_string" );
				}
				else
					die('Error: <br>#' . mysql_errno() . ' - ' . mysql_error());
	
        }
        
        /**
         * Hàm hủy, dùng để hủy kết nối 
         */ 
        public function __destruct(){ 
            if($this->m_link)
                @mysql_close();
        }
        
        /**
         * Thực thi kết nối đến CSDL
         * @param string
         * @param string
         * @param string
         * @param string
         * @return bool
         */
        function Connect($i_server, $i_username, $i_password, $i_dbname) {
            @$this->m_link = mysql_connect($i_server, $i_username, $i_password);
            
            if($this->m_link)
                return mysql_select_db($i_dbname, $this->m_link);
            
            return false;
        }
        
        /**
         * Phương thức chống SQL Injection 
         * @param string
         * @return value
         */ 
        public function sqlQuote( $value ){ 
            /*Kiểm tra xem version PHP bạn sử dụng có hiểu hàm mysql_real_escape_string() hay ko   */
            if ($this->real_escape_string_exists) { 
                /*Trường hợp sử dụng PHP v4.3.0 trở lên 
                PHP hiểu hàm mysql_real_escape_string()*/ 
                 
                if( $this->magic_quotes_active ) {  
                    /*Trong trường hợp PHP đã hỗ trợ hàm get_magic_quotes_gpc() 
                    Ta sử dụng hàm stripslashes để bỏ qua các dấu slashes*/ 
                    $value = stripslashes( $value );  
                } 
                $value = mysql_real_escape_string( $value ); 
            }  
            else { 
                /*Trường hợp dùng cho các version PHP dưới 4.3.0 
                PHP không hiểu hàm mysql_real_escape_string() */
                 
                if( !$this->magic_quotes_active ){  
                    /*Trong trường hợp PHP không hỗ trợ hàm get_magic_quotes_gpc() 
                    Ta sử dụng hàm addslashes để thêm các dấu slashes vào giá trị*/ 
                    $value = addslashes( $value );  
                } 
                /* Nếu hàm get_magic_quotes_gpc() đã active có nghĩa là các dấu slashes đã tồn tại rồi */
            } 
            return $value; 
        }
        
        /**
         * Xử lý chuỗi trước khi lưu vào CSDL (nếu chuỗi có ký tự đặc biệt)
         * @param string
         * @return i_value
         */ 
        public static function QuoteSmart($i_value) {
            /* Stripslashes*/
            if(get_magic_quotes_gpc())
                $i_value = stripslashes($i_value);
            
            /* Quote if not integer*/
            if(!is_numeric($i_value))
                $i_value =  "'" . htmlspecialchars($i_value) . "'" ;
            
            return $i_value;
        }
        
        /**
         * Hàm truy vấn dữ liệu với tham số đầu vào là chuỗi SQL
         * @param string
         * @return bool
         */
        private function Execute($i_sql) {
            mysql_query("SET NAMES 'utf8'");
            
            $resource = mysql_query($i_sql);
            
            return $resource;
        }
        
        /**
         * Thực thi truy vấn, không trả về dữ liệu
         * @param string
         * @return bool
         */ 
        public function ExecuteNonQuery($i_sql) {
			if($this->CanExecuteAuthenticatedQuery()){
				$resource = $this->Execute($i_sql);
				if($resource)
					return true;
				else {
					RunLogErrorSQL($i_sql);
					return false;
				}
			}else {
				die('Vui lòng đăng nhập lại!');
				return false;
			}
        }
        
        /**
         * Thực thi truy vấn, trả về dữ liệu (ở dạng mảng)
         * @param string
         * @return array
         */ 
        public function ExecuteQuery($i_sql) {
			if($this->CanExecuteAuthenticatedQuery()){
				$resource = $this->Execute($i_sql);
				$result_array = array();
				
				if($resource)
				{
					$num_rec = 0;
					
					while($row = mysql_fetch_array($resource))
					{
						$result_array[$num_rec] = $row;
						$num_rec++;
					}
					
					mysql_free_result($resource);
					
					if($num_rec > 0)
						return $result_array;
				}
				else {
					RunLogErrorSQL($i_sql);
					return false;
				}
			}else {
				die('Vui lòng đăng nhập lại!');
				return false;
			}
        }
		
		public function ExecuteQueryNguoiDung($i_sql) {
				$resource = $this->Execute($i_sql);
				$result_array = array();
				
				if($resource)
				{
					$num_rec = 0;
					
					while($row = mysql_fetch_array($resource))
					{
						$result_array[$num_rec] = $row;
						$num_rec++;
					}
					
					mysql_free_result($resource);
					
					if($num_rec > 0)
						return $result_array;
				}
				else {
					RunLogErrorSQL($i_sql);
					return false;
				}			
		}
		
		/**
         * Thực thi truy vấn, trả về dữ liệu chưa phân tích
         * @param string
         * @return array
         */ 
        public function ExecuteQueryFull($i_sql){
			if($this->CanExecuteAuthenticatedQuery()){
					try{
						return $this->Execute($i_sql);
					}catch (Exception $e) { 
						RunLogErrorSQL($i_sql);
						return false;
					}
			}else {
				die('Vui lòng đăng nhập lại!');
				return false;
			}
        }
          
        /**
         * Giống hàm ExecuteQuery, nhưng chỉ trả về 1 kết quả là dòng đầu tiên
         * @param string
         * @return bool
         */
        public function ExecuteScalar($i_sql) {
			if($this->CanExecuteAuthenticatedQuery()){
				$resource = $this->Execute($i_sql);
				
				if($resource)
				{
					$row = mysql_fetch_row($resource);
					
					mysql_free_result($resource);
					
					return $row['0'];
				}
				return false;
			}else {
				die('Vui lòng đăng nhập lại!');
				return false;
			}
        }
    }

    function RunLogErrorSQL($i_sql){
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        // Capture the database error before doing any filesystem operations.
        $mysql_error = '#' . mysql_errno() . ' - ' . mysql_error();
        $logDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'log' . DIRECTORY_SEPARATOR . 'error';
        $path = $logDir . DIRECTORY_SEPARATOR . 'show_sql_error_' . date('d_m_Y') . '.txt';

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }

        $manguoidung = isset($_SESSION["manguoidung_pkdk"]) ? $_SESSION["manguoidung_pkdk"] : '';
        $tennguoidung = isset($_SESSION["tennguoidung_pkdk"]) ? $_SESSION["tennguoidung_pkdk"] : '';
        $string = "----------------------------------------------------------------------------------------------------------------------------------------";
        $string .= "\n#Datetime: " . date('Y-m-d H:i:s') . "; TK: " . $manguoidung . "/" . $tennguoidung . "; \nSQL Query: " . $i_sql . "\nError: " . $mysql_error . "\n";

        // Do not expose filesystem warnings to users if the log folder is inaccessible.
        if (!is_dir($logDir) || @file_put_contents($path, $string, FILE_APPEND | LOCK_EX) === false) {
            error_log('BSHONG: unable to write SQL error log.');
            return false;
        }

        return true;
    }
?>