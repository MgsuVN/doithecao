<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
     $IULA  =  new IULA();
     if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $id = xss($_POST['id']);
        
        if (empty($token)) 
         {
          msg_cute_error("Vui lòng đăng nhập");    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
           msg_cute_error("Vui lòng đăng nhập");    
        }
        if(empty($id))
        {
          msg_napthe_err("Thẻ không tồn tại");
        }
       $row_the = $IULA->get_row("SELECT * FROM `chargings` WHERE `id` = '$id'");
       if ($row_the['status']  == '99')
       {
        msg_napthe_err("Thẻ đang chờ xử lý");
       }
       if(isset($row_the['partner_id']))
       {
        require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
        $chelper = new ChargingHelper($IULA);
        $chelper->recallback($row_the);
        msg_cute_success(" Callback thành công" );
      }
      msg_cute_success("Không thể callback thẻ này");
      }
