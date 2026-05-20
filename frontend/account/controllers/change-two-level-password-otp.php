<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../config/sendEmail.php");
    
    
      $IULA= new IULA();
      if($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        if(empty($token))
        {
         msg_cute_error("Vui lòng đăng nhập");
        }
        if(!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
          msg_cute_error("Vui lòng đăng nhập");
        }
        if(time() - $getUser['time_request'] < 120) 
        {
          msg_cute_error("Chờ 2 phút để gửi lại email mới!");    
        }
        
       $mkc2_new = random('0123456789ABCDEHK', 6);
         $IULA->update("users", [
            'time_request' => time(),
            'mkc2' =>  md5($mkc2_new)
        ], " `id` = '".$getUser['id']."' ");    
        
        $chu_de = $IULA->site('title');
        $bcc = $IULA->site('title');
        $noi_dung = '
        <p>Xin Chào '.$getUser['name'].'!</p>
        <p>Cảm ơn bạn đã tin tưởng sử dụng dịch vụ của '.$_ENV['LINK_WEB_MINH'].'. Đây là mật khẩu cấp 2 mới của bạn.</p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Mật khẩu cấp 2 mới:  <b style="color:red;">'.$mkc2_new.'</b></span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Ip: '.myip().'</span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Lúc: '.gettime().'</span></p>
        <p><strong><span style="color:#27ae60">►</span></strong><span style="color:#000000">Thiết Bị: '.$_SERVER['HTTP_USER_AGENT'].'</span></p>
       ';
        sendCSM($getUser['email'], $getUser['name'], $chu_de, $noi_dung, $bcc);
         $IULA->insert("logs", [
         'user_id'      => $getUser['id'],
         'ip'        => myip(),
         'device'        => $_SERVER['HTTP_USER_AGENT'],
         'action'      => 'Yêu cầu cấp lại mật khẩu cấp 2',
            ]);
     
         msg_cute_success('Đã gửi mới mật khẩu cấp 2 về email: '.$getUser['email']);
    }
  die('The Request Not Found');
 
