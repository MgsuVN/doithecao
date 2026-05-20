<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $gender = xss($_POST['gender']);
        $email = xss($_POST['email']);
              $phone = xss($_POST['phone']);
        $name = xss($_POST['name']);
        if(empty($token))
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if(empty($gender) || empty($name))
        {
           msg_cute_error("Thiếu thông tin");    
        }
        // khách cập nhật giới tính
        if($email != $getUser['email'])
        {
         if(checkEmailFormat($email) != true)
        {
         msg_cute_error("Email không hợp lệ");
       }
        if($IULA->get_row(" SELECT * FROM `users` WHERE `email` = '$email' "))
        {
            msg_cute_error('Email đăng nhập đã tồn tại!');
        }
        $emailnew = $email;
        }
        else 
       {
        $emailnew = $getUser['email'];
       }
       if($name != $getUser['name'])
        {
         if(strlen($name) < 2 )
        {
            msg_cute_error('Tên Quá Ngắn Hãy Dùng Tên Phù Hợp');
        }
        if(strlen($name) > 27 )
        {
            msg_cute_error('Tên Hiển Thị Quá Dài');
        }
       $namenew = $name;
        }
       else 
      {
          $namenew = $getUser['name'];
      }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Cập nhật thông tin tài khoản',
            ]);
             $IULA->update("users", [
            'gender' => $gender,
             'email' => $emailnew,
               'phone' => $phone,
              'name' => $namenew,
            ], " `id` = '".$getUser['id']."' ");  
        msg_cute_success('Cập nhật thành công ');

        }
    
  die('The Request Not Found');