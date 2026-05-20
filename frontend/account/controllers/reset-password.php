<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../config/sendEmail.php");

       $IULA= new IULA();
      if($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $email = xss($_POST['email']);
         if(empty($email))
        {
         msg_cute_error("Chưa điền mail ");
        }
        if(!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `email` = '$email' ")) 
        {
          msg_cute_error("Email không tồn tại");
        }
        if(time() - $getUser['time_request'] < 60) 
        {
          msg_cute_error("Chờ 60s để gửi lại!");    
        }
        
        $otp_mail = random('0123456789QWERTYUIOPASDFGHJKLZXCVBNM', time());
         $IULA->update("users", [
            'time_request' => time(),
            'otp_email' =>$otp_mail
        ], " `id` = '".$getUser['id']."' ");    
        
        $chu_de = $IULA->site('title');
        $bcc = $IULA->site('title');
        $noi_dung = '
        <p>Xin Chào '.$getUser['name'].'!</p>
        <p>Cảm ơn bạn đã tin tưởng sử dụng dịch vụ của '.$_ENV['LINK_WEB_MINH'].'. Đây là OTP lấy lại mật khẩu của bạn.</p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Mã OTP:  <b style="color:red;">'.$otp_mail.'</b></span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Ip: '.myip().'</span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Lúc: '.gettime().'</span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Thiết Bị: '.$_SERVER['HTTP_USER_AGENT'].'</span></p>
       ';
        sendCSM($getUser['email'], $getUser['name'], $chu_de, $noi_dung, $bcc);
         $IULA->insert("logs", [
         'user_id'      => $getUser['id'],
         'ip'        => myip(),
         'device'        => $_SERVER['HTTP_USER_AGENT'],
         'action'      => ' Lấy otp đặt lại mật khẩu qua email',
            ]);
     
          use_msg_success_link('Chúng tôi đã gửi otp vào địa chỉ Email của bạn!', BASE_URL('account/reset-password-config'), 1000);

    }

 
