<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $matkhaucap2 = xss($_POST['matkhaucap2']);
        $token = xss($_POST['token']);
        if (empty($token))
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if (!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
         use_msg_error("Vui lòng đăng nhập");
        }
         if(empty($matkhaucap2))
        {
            use_msg_error("Vui lòng điền mật khẩu cấp 2 của bạn");
        }
        if($getUser['mkc2']  == NULL)
        {
         use_msg_error("Bạn chưa cài mật khẩu cấp 2, vui lòng cài trong mục tài khoản");
        }
        if($getUser['mkc2']  != md5($matkhaucap2))
        {
         use_msg_error("Mật khẩu cấp 2 bạn điền không giống với mật khẩu cấp 2 bạn cài trước đó");
        }
        if($getUser['twofactor']  != 'MKC2')
        {
         use_msg_error("Bạn đã tắt mật khẩu cấp 2 trước đó");
        }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Tắt bảo mật mật khẩu cấp 2',
            ]);
        $IULA->update("users", [
            'twofactor' =>  '',
        ], " `id` = '".$getUser['id']."' ");
        
        msg_cute_success('Tắt thành công phương thức bảo mật MKC2');
        }
          die('The Request Not Found');
    

 