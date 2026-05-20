<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $matkhaucap2 = xss($_POST['matkhaucap2']);
        $token = xss($_POST['token']);
        if(empty($matkhaucap2))
        {
            use_msg_error("Vui lòng nhập mật khẩu cấp 2");
        }
        if (empty($token))
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if (!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
              use_msg_error("Vui lòng đăng nhập");
        }
        if($getUser['mkc2']  != NULL)
       {
         use_msg_error("Bạn đã cài đặt mật khẩu cấp 2  trước đó");
       }
         if(strlen($matkhaucap2) < 5 )
        {
            msg_cute_error('Mật khẩu cấp 2 phải từ 5 ký tự');
        }
        if(strlen($matkhaucap2) > 30 )
        {
            msg_cute_error('Mật khẩu quá dài');
        }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Cập nhật mkc2',
            ]);
        $IULA->update("users", [
            'mkc2' =>  md5($matkhaucap2),
        ], " `id` = '".$getUser['id']."' ");
        
        msg_cute_success('Cập nhật thành công ');
        }
       

   die('The Request Not Found');