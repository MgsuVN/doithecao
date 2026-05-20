<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    
     if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $id = xss($_POST['id']); // id localbanks_user
        if (empty($token)) 
        {
          use_msg_error("Vui lòng đăng nhập" );    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          use_msg_error("Vui lòng đăng nhập" );    
        }
        if(empty($id))
        {
            use_msg_error("Vui lòng điền đẩy đủ thông tin");
        }
        //CHECK USE STATUS 
        if($getUser['status'] != 0) 
        {
          use_msg_error("Tài khoản bị khóa");    
        }
        $check =  $IULA->remove("localbanks_user", " `id` = '$id' ");
        if ($check)
        {
         use_msg_success_link('Thêm thành công ',BASE_URL('localbank/list'), 500);
      }
      else 
      {
       use_msg_success_link('Xóa thất bại, thử lại sau nhé ',BASE_URL('localbank/list'), 500);

      }
      }
       die('The Request Not Found');
     
     
 
