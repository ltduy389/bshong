<?php
    class SystemConfig
    {
        private $server      = "127.0.0.1";     /* Máy ch? co s? d? li?u        */
        private $username    = "DB_USERNAME";          /* Tài kho?n c?a co s? d? li?u  */
        private $password    = "DB_PASSWORD";        /* M?t kh?u c?a tài kho?n       */
        private $database    = "DB_NAME";    /* Tên co s? d? li?u            */
		private $title    = "PHÃ’NG KHÃM ÄA KHOA";    /* Tên co s? d? li?u            */	


        public function Set_server($server)             { $this->server = $server;      }
        public function Get_server()                    { return $this->server;         }

        public function Set_username($username)         { $this->username = $username;  }
        public function Get_username()                  { return $this->username;       }

        public function Set_password($password)         { $this->password = $password;  }
        public function Get_password()                  { return $this->password;       }

        public function Set_database($database)         { $this->database = $database;  }
        public function Get_database()                  { return $this->database;       }
        
        public function Set_title($title)               { $this->title = $title;        }
        public function Get_title()                     { return $this->title;          }
    }
?>