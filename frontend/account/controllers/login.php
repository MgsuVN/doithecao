<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $username = xss($_POST['username']);
        $exampleCheck = xss($_POST['exampleCheck']);
        $password = md5(xss($_POST['password']));
        if(empty($username) || empty($password))
        {
            die_msg_nencer_err("Vui Lòng Điền Đầy Đủ Thông Tin!");
        }
        if($IULA->site('recaptcha_key') != null && $IULA->site('recaptcha_secret') != null)
       {
         $captcha_response = xss($_POST['captcha_response']);
        if(empty($captcha_response))
        {
            die_msg_nencer_err("Google Recaptcha Không Được Để Trống.
");
        }   
        $secret = $IULA->site('recaptcha_secret'); 
        $verify_response = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$captcha_response);
        $response_data = json_decode($verify_response);
        if($response_data->success != true)
        {
            die_msg_nencer_err("Google Recaptcha Không Được Để Trống.");
        } 
        }
        $checkuse = is_phone_or_email($username);
        // định dạng sdt 
        if($checkuse == '1')
        {
        $row = $IULA->get_row(" SELECT * FROM `users` WHERE `phone` = '$username'");
        $IULA->cong("users", "failed", 1, " `phone` = '$username' ");
        }
        else if($checkuse == '2')
        {
        $row = $IULA->get_row(" SELECT * FROM `users` WHERE `email` = '$username'");
        $IULA->cong("users", "failed", 1, " `email` = '$username' ");
        }
        elseif($checkuse == false)
        {
        $row = $IULA->get_row(" SELECT * FROM `users` WHERE `username` = '$username' ");
        $IULA->cong("users", "failed", 1, " `username` = '$username' ");
        }
        if(!$row)
        {
            die_msg_nencer_err('Tài Khoản Không Tồn Tại!');
        }
         if($row['failed']  >  $IULA->site('login_failed')  && $row['admin'] !=  1)
        {
            $IULA->update("users", [
            'failed_reason' => 'Tài Khoản Bị Khoá Do Sai Pass Quá 5 Lần, Vui Lòng Liên Hệ ADMIN Để Mở Khoá Tài Khoản',
            'status' => 1,
        ], " `id` = '".$row['id']."' ");  
        }
        if($row['status'] != 0)
        {
            die_msg_nencer_err('Tài Khoản Đã Bị Khoá Bởi Hệ Thống '. $row['failed_reason']);
        }
        if($row['password']  !=  $password)
        {
            die_msg_nencer_err('Thông Tin Đăng Nhập Không Chính Xác');
        }
         $IULA->insert("logs", [
         'user_id'      => $row['id'],
         'ip'        => myip(),
         'device'        => $_SERVER['HTTP_USER_AGENT'],
         'action'      => 'Đăng Nhập Tài Khoản',
            ]);
        $new_token = md5($username.random('0123456789qwertyuiopasdgjklzxcvbnm', 6).time());
        if($exampleCheck == 1 && !empty($exampleCheck) )
         {
         setcookie("token", $new_token, time() + $IULA->site('time_session_login'), "/");
         }
         else 
        {
        setcookie("token", $new_token, time() + 7200, "/");
        }
         $_SESSION['login'] = $new_token;
        $create =    $IULA->update("users", [
            'otp_email' => '',
            'failed_reason' => '',
            'time_session' => time(),
            'token' => $new_token,
            'failed' => 0,
            'device' => $_SERVER['HTTP_USER_AGENT'],
            'last_login_ip'  => myip()
        ], " `id` = '".$row['id']."' ");
        
        if($create)
    {  
     
         link_msg_nencer_scr('Đăng Nhập Thành Công, Chúc Bạn Một Ngày Tốt Lành!', BASE_URL(''), 200);
    }
    else
    {
        die_msg_nencer_err('Thao Tác Quá Nhanh! Vui Lòng Thao Tác Lại Sau Vài Giây Xử Lý');
    }
}

 
