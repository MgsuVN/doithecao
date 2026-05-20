<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../config/sendEmail.php");
    $IULA= new IULA();

    if($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $otp = xss($_POST['otp']);
        $password = xss($_POST['password']);
        if(empty($otp) || empty($password))
        {
         msg_cute_error("Bạn chưa nhập otp và mật khẩu mới");
        }
        if(!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `otp_email` = '$otp' ")) 
        {
          msg_cute_error("Otp không chính xác");
        }
         if(strlen($password) < 5 )
        {
            msg_cute_error('Mật khẩu phải từ 5 ký tự');
        }
        if(strlen($password) > 50 )
        {
            msg_cute_error('Mật khẩu quá dài, bạn có thể sẽ quên nó');
        }
       
         $IULA->update("users", [
            'time_request' => time(),
            'password' => md5($password),
            'otp_email' => '',
            'failed_reason' => '',
            'failed' => 0,
            'status' => 0,
        ], " `id` = '".$getUser['id']."' ");    
        
        $chu_de = $IULA->site('title');
        $bcc = $IULA->site('title');
        $noi_dung = '
        <p>Xin Chào '.$getUser['name'].'!</p>
        <p>Cảm ơn bạn đã tin tưởng sử dụng dịch vụ của '.$_ENV['LINK_WEB_MINH'].'. Tài khoản của bạn vừa đổi mật khẩu thành công.</p>
       ';
        sendCSM($getUser['email'], $getUser['name'], $chu_de, $noi_dung, $bcc);

         $IULA->insert("logs", [
         'user_id'      => $getUser['id'],
         'ip'        => myip(),
         'device'        => $_SERVER['HTTP_USER_AGENT'],
         'action'      => 'Đặt lại mật khẩu thành công qua email',
            ]);
         link_msg_nencer_scr('Đổi mật khẩu thành công', BASE_URL('account/login'), 1000);

    }
  die('The Request Not Found');
 
