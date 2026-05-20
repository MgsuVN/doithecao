<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
    $IULA= new IULA();
    $teleHelp = new TelegramHelper($IULA);
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $email = xss($_POST['email']);
        $password = md5(xss($_POST['password']));
        if(empty($email) || empty($password))
        {
             die(json_encode([
            'status'    => 'error',
            'msg'       => 'Email và pass cần điền đầy đủ'
        ]));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
             die(json_encode([
            'status'    => 'error',
            'msg'       => 'Dùng Email Để Đăng Nhập Admin'
        ]));
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `email` = '$email'");
        if (!$getUser) 
        {
            $content =  $email. ". \n";
            $content .= "Hành động: Email lạ đăng nhập admin, hệ thống đã từ chối đăng nhập";
            $content .= "IP: ".myip();
            $teleHelp->sendMessage($content);   
        die(json_encode([
            'status'    => 'error',
            'msg'       => 'Thông tin đăng nhập không chính xác'
        ]));    
        }
        if($getUser['status'] != 0)
        {
            $content =  $email. ". \n";
            $content .= "Hành động: Đã chặn do tài khoản bị khóa yêu cầu đăng nhập admin \n";;
            $content .= "Thực hiện khôi phục pass qua email để mở tài khoản";
            $content .= "IP: ".myip();
            $teleHelp->sendMessage($content); 
            die(json_encode([
            'status'    => 'error',
            'msg'       => 'Tài khoản này đang bị khóa!'
        ]));       
        }
        if($getUser['admin'] != 1)
        {
         $IULA->update("users", [
            'failed_reason' => 'Cố tình Vào trang admin để đăng nhập hệ thống tự khóa',
            'status' => 1,
        ], " `id` = '".$getUser['id']."' "); 
        
            $content =  $email. ". \n";
            $content .= "Hành động: Cố tình đăng nhập admin nhưng không phải admin admin hệ thống đã khóa email này";
            $content .= "IP: ".myip();
            $teleHelp->sendMessage($content); 
            die(json_encode([
            'status'    => 'error',
            'msg'       => 'Bạn không có quyền đăng nhập trang này'
        ]));       
        }
        if($getUser['password'] != $password)
        {
        $IULA->cong("users", "failed", 1, " `email` = '$email' ");    
        if($getUser['failed']  >  10)
        {
        $IULA->update("users", [
            'failed_reason' => 'Tài khoản bị khóa do login sai mật khẩu quá 10 lần vào trang admin, vui lòng thực hiện khôi phục mật khẩu qua email để mở khóa tài khoản',
            'status' => 1,
        ], " `id` = '".$getUser['id']."' ");    
            $content =  $email. '. \n';
            $content .= "Hành động: Bị khóa do login vào admin sai pass quá nhiều lần.[ANTI CHECK PASS ADMIN] \n";
            $content .= "Thực hiện khôi phục mật khẩu qua mail để mở khóa tài khoản admin này";
            $content .= "IP: ".myip();
            $teleHelp->sendMessage($content); 
        }
         die(json_encode([
            'status'    => 'error',
            'msg'       => 'Sai pass, tiếp tục nhập sai quá nhiều lần hệ thống sẽ khóa để tránh check pass'
        ]));   
        }
        if($getUser['twofactor'] == '2FA') 
        {
        $tokenmahoa  = base64_encode($getUser['token']);
        $tokenmahoa  = base64_encode($tokenmahoa);
        die(json_encode([
            'status'    => 'verify',
            'url'       => BASE_URL('admin/account/verify/'.$tokenmahoa),
            'msg'       => 'Vui lòng xác minh 2FA để hoàn thành đăng nhập'
        ]));
        }  
         $IULA->insert("logs", [
        'user_id'       => $getUser['id'],
        'ip'            => myip(),
        'device'        => $_SERVER['HTTP_USER_AGENT'],
        'createdate'    => gettime(),
        'action'        => 'Thực hiện login vào admin web'
       ]);
       $new_token = md5(random('QWERTYUIOPASDGHJKLZXCVBNMqwertyuiopasdfghjklzxcvbnm0123456789', 6).time());
       //UPDATE DỮ LIỆU
         $IULA->update("users", [
        'last_login_ip'        => myip(),
        'time_request' => time(),
        'time_session' => time(),
        'failed' => 0,
        'device'    => $_SERVER['HTTP_USER_AGENT'],
        'token'     => $new_token
    ], " `id` = '".$getUser['id']."' ");
    
    //LƯU SS
     setcookie("token", $new_token, time() + 100000 , "/");
     $_SESSION['login_admin'] = $new_token; 
     $_SESSION['login'] = $new_token;
     
     
            $content =  $email. ". \n";
            $content .= "Hành động: Login thành công vào trang quản trị \n";
            $content .= "IP: ".myip();
            $teleHelp->sendMessage($content); 
     die(json_encode(['status' => 'success','msg' => 'Đăng nhập thành công!']));
        }
            
            
   