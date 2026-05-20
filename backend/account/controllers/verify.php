<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
    $IULA= new IULA();
    $teleHelp = new TelegramHelper($IULA);
     use PragmaRX\Google2FAQRCode\Google2FA;
     if ($_SERVER['REQUEST_METHOD'] == 'POST') {
     if (isset($_POST['action']) && $_POST['action'] == 'VerifyGoogle2FA') {
        if (empty($_POST['token'])) {
            die(json_encode(['status' => 'error', 'msg' => 'Vui lòng đăng nhập lại']));
        }
        if (!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '".xss($_POST['token'])."' AND `admin` = 1 ")) 
        {
            die(json_encode(['status' => 'error', 'msg' => 'Vui lòng đăng nhập lại']));
        }
        if (empty($_POST['code'])) {
            die(json_encode(['status' => 'error', 'msg' => 'Vui lòng nhập mã xác minh']));
        }
        $google2fa = new Google2FA();
        if ($google2fa->verifyKey($getUser['twofactor_secret'], xss($_POST['code'])) != true) 
        {
            $content =  $getUser['email']. ". \n";
            $content .= "Hành động: Nhập sai Google2FA, hệ thống đã từ chối đăng nhập";
            $content .= "IP: ".myip();
            $teleHelp->sendMessage($content);   
            die(json_encode(['status' => 'error', 'msg' => 'Mã xác minh không chính xác']));
        }
       $IULA->insert("logs", [
        'user_id'       => $getUser['id'],
        'ip'            => myip(),
        'device'        => $_SERVER['HTTP_USER_AGENT'],
        'createdate'    => gettime(),
        'action'        => 'Thực hiện login vào admin web thành công'
       ]);
         $new_token = md5(random('QWERTYUIOPASDGHJKLZXCVBNMqwertyuiopasdfghjklzxcvbnm0123456789', 6).time());
         $IULA->update("users", [
        'last_login_ip'        => myip(),
        'time_request' => time(),
        'time_session' => time(),
        'failed' => 0,
        'device'    => $_SERVER['HTTP_USER_AGENT'],
        'token'     => $new_token
    ], " `id` = '".$getUser['id']."' ");
        setcookie("token", $new_token, time() + $IULA->site('time_session_login'), "/");
        $_SESSION['login_admin'] = $new_token; 
        $_SESSION['login'] = $new_token;
        $content =  $getUser['email']. ". \n";
        $content .= "Hành động: Login thành công vào trang quản trị \n";
        $teleHelp->sendMessage($content); 
        die(json_encode(['status' => 'success','msg' => 'Đăng nhập thành công!']));
       
       
    }
}
