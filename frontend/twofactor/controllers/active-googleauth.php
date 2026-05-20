<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    
    use PragmaRX\Google2FA\Google2FA;
 
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $secret = xss($_POST['secret']);
        $check2fa = xss($_POST['check2fa']);
        $token = xss($_POST['token']);
        if(empty($secret) || empty($check2fa))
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
        if($getUser['twofactor'] != null )
        {
              use_msg_error("Vui lòng tắt phương thức xác thực cũ để tạo mới");
        }
        $google2fa = new Google2FA();
        if($google2fa->verifyKey($secret, $check2fa) != true) 
        {   
              use_msg_error("Mã xác thực không chính xác");
        }
        $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Kích hoạt thành công googleauth',
            ]);
        $IULA->update("users", [
            'twofactor_secret' => $secret,
            'twofactor' => '2FA',
        ], " `id` = '".$getUser['id']."' ");
         use_msg_success_link('Cài bảo mật googleauth thành công', BASE_URL('security/list'), 500);
        }
          die('The Request Not Found');
    

 