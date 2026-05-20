<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
      $IULA= new IULA();
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $order_code = xss($_POST['order_code']);
         if (empty($token)) 
         {
          use_msg_error("Vui lòng đăng nhập");    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          use_msg_error("Vui lòng đăng nhập");    
        }
        if(empty($order_code))
        {
            use_msg_error("Mã giao dịch không hợp lệ !");
        }
        $donnap = $IULA->get_row("SELECT * FROM `wallet_orders_naptien` WHERE `order_code` = '$order_code'  AND  `user_id` = '".$getUser['id']."'");
        if(!$donnap)
        {
          use_msg_error("Đơn hàng không tồn tại");    
        }
        if($donnap['status']  !=  'pending')
        {
          use_msg_error("Không thể thay đổi trạng thái đơn hàng");    
        }
        $IULA->update("wallet_orders_naptien", [
        'status' => 'canceled',
      ], " `id` = ".$donnap['id']." ");
      
      use_msg_success_link('Hủy đơn thành công', BASE_URL('wallet/deposit/vnd'), '1000');     

     }
    
     die('The Request Not Found');
