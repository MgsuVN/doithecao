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
            use_msg_error("Bạn cần nhập mật khẩu cấp 2 hiện tại để kích hoạt bảo mật");
        }
        if($getUser['mkc2']  == NULL)
        {
         use_msg_error("Bạn chưa cài mật khẩu cấp 2, vui lòng cài trong mục tài khoản");
        }
        if($getUser['mkc2']  != md5($matkhaucap2))
        {
         use_msg_error("Mật khẩu cấp 2 bạn điền không giống với mật khẩu cấp 2 bạn cài trước đó");
        }
        if($getUser['twofactor']  == 'MKC2')
        {
         use_msg_error("Bạn đã bật mật khẩu cấp 2 trước đó");
        }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Bật mật khẩu cấp 2 thành công',
            ]);
        $IULA->update("users", [
            'twofactor' =>  'MKC2',
        ], " `id` = '".$getUser['id']."' ");
        
         use_msg_success_link('Đã kích hoạt mật khẩu cấp 2', BASE_URL('security/list'), 500);
        }
      die('The Request Not Found');
        
    

 