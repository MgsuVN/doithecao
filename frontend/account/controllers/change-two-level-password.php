<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
         $matkhaucapcu = xss($_POST['mkc2']);
         $matkhaucap2moi = xss($_POST['mkc2_new_1']);
         $matkhaucap2moi2 = xss($_POST['mkc2_new_2']);
         $token = xss($_POST['token']);
        if (empty($token))
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if (!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if(empty($matkhaucapcu) || empty($matkhaucap2moi) || empty($matkhaucap2moi2))
        {
            msg_cute_error("Vui lòng điền đủ thông tin vào form");
        }
        if($getUser['mkc2']  != md5($matkhaucapcu))
        {
         msg_cute_error("Mật khẩu cấp 2 cũ không chính xác");
        }
        if($matkhaucap2moi  != $matkhaucap2moi2)
        {
         msg_cute_error(" Nhập lại mật khẩu cấp 2 mới không trùng khớp");
        }
         if(strlen($matkhaucap2moi) < 5 )
        {
            msg_cute_error('Mật khẩu cấp 2 phải từ 5 ký tự');
        }
        if(strlen($matkhaucap2moi) > 30 )
        {
            msg_cute_error('Mật khẩu quá dài');
        }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Đổi mật khẩu cấp 2',
            ]);
        $IULA->update("users", [
            'mkc2' =>  md5($matkhaucap2moi),
        ], " `id` = '".$getUser['id']."' ");
        
        msg_cute_success('Cập nhật thành công ');
        }
          die('The Request Not Found');

 