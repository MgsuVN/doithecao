<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $id = xss($_POST['id']);
       if(empty($_SESSION['login']))
        {
        use_msg_error("Bạn chưa đăng nhập");
        }
         if (empty($token)) 
         {
        use_msg_error("Bạn chưa đăng nhập");
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
        use_msg_error("Bạn chưa đăng nhập");
        }
        if(empty($id))
        {
            msg_cute_error("Vui lòng chọn api cần xóa!");
        }
         $IULA->remove("merchants", " `id` = '$id' ");
         
         link_msg_nencer_scr('Xóa thành công, chúc bạn một ngày tốt lành', BASE_URL('merchant/list'), 200);
     }
    
      die('The Request Not Found');
 
