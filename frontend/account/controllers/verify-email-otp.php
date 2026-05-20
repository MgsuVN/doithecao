<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../config/sendEmail.php");

     $IULA= new IULA();
     if($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
         if(empty($_SESSION['login']))
        {
        use_msg_error("Đăng nhập đi bạn");
        }
        if(empty($token))
        {
         msg_cute_error("Đăng nhập đi bạn");
        }
        if(!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
          msg_cute_error("Đăng nhập đi bạn");
        }
        if(time() - $getUser['time_request'] < 60) 
        {
          msg_cute_error("Chờ 60s để gửi lại!");    
        }
        
       $otp_mail = random('0123456789ABCDEHK', 10);
         $IULA->update("users", [
            'time_request' => time(),
            'otp_email' =>$otp_mail
        ], " `id` = '".$getUser['id']."' ");    
        
        $chu_de = $IULA->site('title');
        $bcc = $IULA->site('title');
        $noi_dung = '
        <p>Xin Chào '.$getUser['name'].'!</p>
        <p>Cảm ơn bạn đã tin tưởng sử dụng dịch vụ của '.$_ENV['LINK_WEB_MINH'].'. Đây là OTP xác minh email của bạn.</p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Mã Xác Minh:  <b style="color:red;">'.$otp_mail.'</b></span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Ip: '.myip().'</span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Lúc: '.gettime().'</span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Thiết Bị: '.$_SERVER['HTTP_USER_AGENT'].'</span></p>
       ';
        sendCSM($getUser['email'], $getUser['name'], $chu_de, $noi_dung, $bcc);
         $IULA->insert("logs", [
         'user_id'      => $getUser['id'],
         'ip'        => myip(),
         'device'        => $_SERVER['HTTP_USER_AGENT'],
         'action'      => 'Yêu cầu gửi otp xác thực email',
            ]);
         msg_cute_success('Gửi mail thành công');
    }
  die('The Request Not Found');
 
