<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    
 if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
         $matkhaucapcu = xss($_POST['mk']);
         $matkhaumoi = xss($_POST['mk_new']);
         $matkhaumoi2 = xss($_POST['mk_renew']);
         $token = xss($_POST['token']);
        if (empty($token))
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if (!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if(empty($matkhaucapcu) || empty($matkhaumoi) || empty($matkhaumoi2))
        {
            msg_cute_error("Vui lòng điền đủ thông tin vào form");
        }
        if($getUser['password']  != md5($matkhaucapcu))
        {
         msg_cute_error("Mật khẩu  cũ không chính xác");
        }
        if($matkhaumoi  != $matkhaumoi2)
        {
         msg_cute_error(" Nhập lại mật khẩu mới không trùng khớp");
        }
         if(strlen($matkhaumoi) < 5 )
        {
            msg_cute_error('Mật khẩu phải từ 5 ký tự');
        }
        if(strlen($matkhaumoi) > 50 )
        {
            msg_cute_error('Mật khẩu quá dài');
        }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Đổi mật khẩu',
            ]);
        $IULA->update("users", [
            'password' =>  md5($matkhaumoi),
        ], " `id` = '".$getUser['id']."' ");
        
        msg_cute_success('Cập nhật thành công mật khẩu');
        }
          die('The Request Not Found');

 