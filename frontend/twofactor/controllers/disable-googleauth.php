<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    
    use PragmaRX\Google2FA\Google2FA;
 
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $secret = xss($_POST['secret']);
        $token = xss($_POST['token']);
        if(empty($secret))
        {
            use_msg_error("Bạn cần nhập thông tin");
        }
        if (empty($token))
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if (!$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token' ")) 
        {
         use_msg_error("Vui lòng đăng nhập");
        }
        if($getUser['twofactor'] != '2FA' )
        {
              use_msg_error("Bạn đã tắt Google2FA rồi");
        }
        if($getUser['twofactor_secret'] == '' )
        {
              use_msg_error("KEy 2fa không tồn tại");
        }
        $google2fa = new Google2FA();
        if($google2fa->verifyKey($getUser['twofactor_secret'], $secret) != true) 
        {   
              use_msg_error("Mã xác thực không chính xác");
        }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Tắt 2FA thành công',
            ]);
        $IULA->update("users", [
            'twofactor_secret' => '',
            'twofactor' => '',
        ], " `id` = '".$getUser['id']."' ");
         use_msg_success_link('Thành công tắt Google2FA', BASE_URL('security/list'), 500);
        }
       
      die('The Request Not Found');

 