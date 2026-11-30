    
    var timer_check_logout = 0;
    var timer_check = 90000;
    
    function set_interval() {
       auto_logout();/*Kiểm tra tình trạng đăng nhập*/
       timer_check_logout = setInterval("auto_logout()", timer_check);/* Cài đặt thời gian kiểm tra */ 
    }

    function reset_interval() {
      /*Bất các sự kiện
      1. mousemove   2. mouseclick   3. key press 4. scroliing
      first step: clear the existing timer_check_logout*/
      
      if (timer_check_logout != 0) {
        clearInterval(timer_check_logout);
        timer_check_logout = 0;
        auto_logout();/*Kiểm tra tình trạng đăng nhập*/   
        timer_check_logout = setInterval("auto_logout()", timer_check);
      }
    }

    function auto_logout() {  
        $.ajax({
            type: "POST",
            //url: "./dangnhap_duytri.php",
            data: {_timer_check_logout:timer_check_logout},
            success: function(resuft1){ 
                if(resuft1 == 3){/*Đăng xuất*/                     
                    window.location.reload();
                }
                
                if(resuft1 == 4){/*Đăng nhập trùng*/
                    jConfirm("Có ai đó đang đăng nhập vào hệ thống bằng tài khoản của bạn!<br>Tài khoản của bạn đã thoát khỏi hệ thống!<br>Để đảm bảo an toàn, bạn vui lòng đăng nhập lại hệ thống và đổi mật khẩu!","Cảnh báo",function (r){ 
                        
                        if(r){
                            window.location.reload();
                        }
                        /*else{
                            window.location.reload();
                        }*/
                    });
                }
                if(resuft1 == 5){/* Tự dộng đăng xuất*/   
                    window.location.reload();
                }
            }
        });
    }

    window.onload       = function (e) { set_interval(); }
    window.onclick      = function (e) { reset_interval(); }
    /*window.onmousemove  = function (e) { reset_interval(); }
    window.onkeypress   = function (e) { reset_interval(); }
    window.onscroll     = function (e) { reset_interval(); }*/
                                                               