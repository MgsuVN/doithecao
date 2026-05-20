<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    if($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $otp = xss($_POST['otp']);
         if(empty($_SESSION['login']))
        {
        use_msg_error("Đăng nhập đi bạn");
        }
        if(empty($token))
        {
         msg_cute_error("Đăng nhập đi bạn");
        }
        if(empty($otp))
        {
         msg_cute_error(" Điền otp đi bạn");
        }
        if(!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
          msg_cute_error("Đăng nhập đi bạn");
        }
        if(time() - $getUser['time_request'] < 3) 
        {
          use_msg_error("Chậm thôi bạn!");    
        }
        
         if($otp != $getUser['otp_email'] )
        {
          use_msg_error("Otp không khớp với otp chúng tôi gửi tới email của bạn");    
        }
         $IULA->update("users", [
            'time_request' => time(),
            'otp_email' =>'',
            'verify_email' =>'1'
        ], " `id` = '".$getUser['id']."' ");  
        
         $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Xác thực email tài khoản thành công',
            ]);
        use_msg_success_link('Bạn đã xác thực email thành công', BASE_URL('account/profile'), 200);   
    }

    die('The Request Not Found');