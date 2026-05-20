<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA  =  new IULA();
     use PragmaRX\Google2FA\Google2FA;
       if ($_SERVER['REQUEST_METHOD'] == 'POST') 
       {
        $token = xss($_POST['token']);
        if(empty($_SESSION['login']))
        {
        use_msg_error("Đăng nhập đi bạn");
        }
         if ($IULA->site('status_muathe') != 'ON')
         {
          use_msg_error("Admin đang bảo trì mua thẻ cào");    
         }
         if(empty($IULA->site('partner_key_muathe')) || empty($IULA->site('partner_id_muathe')) || empty($IULA->site('sovi_webme')) )
         {
             use_msg_error("Admin chưa điền api key mua thẻ!");
         }
         if (empty($token)) 
         {
          use_msg_error("Vui lòng đăng nhập");    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          use_msg_error("Vui lòng đăng nhập");    
        }
        //CHECK USE STATUS 
        if($getUser['status'] != 0) 
        {
          use_msg_error("Tài khoản bị khóa");    
        }
       // CHECK WALLET STATUS 
        if($getUser['status_wallets'] != 0) 
        {
          use_msg_error("Địa chỉ ví bị khóa");    
        }
         // CHECK 2FA
         if($getUser['twofactor'] == '2FA')
        {
          $code_2fa_mkc2 = xss($_POST['code']);
         if(empty($code_2fa_mkc2))
        {
            use_msg_error("Thiếu mã xác thực 2FA !");
        }
         $google2fa = new Google2FA();
        if ($google2fa->verifyKey($getUser['twofactor_secret'], $code_2fa_mkc2) != true)
        {  
          msg_cute_error(" Mã Google2FA Không Chính Xác");    
        }
        }
        // CHECK MKC2 
       if($getUser['twofactor'] == 'MKC2') 
        {
         $code_2fa_mkc2 = xss($_POST['code']);    
        if(empty($code_2fa_mkc2))
        {
            use_msg_error("Vui lòng điền MKC2 !");
        }
         if($getUser['mkc2'] !=  md5($code_2fa_mkc2))   
        {
          msg_cute_error("Mật khẩu cấp 2 không đúng");    
        }
        }

        // lấy thông tin đơn hàng CỦA USE NÀY ĐANG XỬ LÝ
         $softcard_order = $IULA->get_row("SELECT * FROM `softcards_orders` WHERE  `status` = 'none' AND `user_id` =  ".$getUser['id']." LIMIT 1");
         if(!$softcard_order) 
        {
          use_msg_error("Đơn mua thẻ không tồn tại hoặc đã hoàn thành");    
        } 
         //TÍNH TỔNG CẦN TRẢ CỦA ĐƠN HÀNG 
          $sotien = $IULA->get_row("SELECT SUM(`total_price` * `qty`) FROM `softcards_orders` WHERE `status` = 'none' AND `user_id` = " . $getUser['id'])['SUM(`total_price` * `qty`)'];
       // kiểm tra tiền trong tài khoản use 
        if (getRowRealtime("users", $getUser['id'], "money") < $sotien) 
         {
        use_msg_error("Số tiền trong tài khoản không đủ");
         }
       //check limit mua thẻ 
        $soluong = $IULA->get_row("SELECT SUM(`qty`) FROM `softcards_orders` WHERE `user_id` =  ".$getUser['id']." AND `status` = 'none' ")['SUM(`qty`)'];
       if($soluong > $IULA->site('limit_muathe'))
       {
         use_msg_error("Tối đa ".$IULA->site('limit_muathe')." thẻ 1 đơn");                
       }
       require_once(__DIR__."/../../../frontend/softcard/providers/providers.php");
       $providers = new softcard($IULA);
        //kiểm tra số dư tại web mẹ
       if($sotien > $providers->getbalance())
       {
       use_msg_error("Số dư nguồn thẻ không đủ, vui lòng báo admin nạp thêm");
       }
    
        if(time() - $getUser['time_request'] < 10) 
        {
          use_msg_error("Thao tác quá nhanh chờ 10 giây để tiếp tục mua!");    
        }
        $IULA->update("users", [
            'time_request' => time(),
        ], " `id` = '".$getUser['id']."' ");    
         
        // TIẾN HÀNH TRỪ TIỀN 
        require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($IULA);
        $isMoney = $w_helper->RemoveCredits($getUser['id'], abs($sotien), "Mua thẻ: ".$softcard_order['order_code'] ."", $softcard_order['order_code'] ,0,  "softcard", 0);
        if($isMoney)
        {
            if (getRowRealtime("users", $getUser['id'], "money") < 0) 
            {
                $IULA->update("users", [
                    'status'    => 1,
                    'failed_reason'    => 'Tài khoản âm tiền, có dấu hiện gian lận hệ thống tự động khóa'
                ], " `id` = '".$getUser['id']."' ");
                use_msg_error("Phát hiện hành vi gian lận.");
           }
      //ghi lại log   
       $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Mua thẻ cào '.$softcard_order['order_code'],
            ]);  
          //UPDATE TRẠNG THÁI THÀNH PENDING 
            $IULA->update("softcards_orders", [
                    'status'    => 'pending',
                ], " `id` = '".$softcard_order['id']."' ");
      //TIẾN HÀNH MUA THẺ   
        $result = $providers->buycard($softcard_order);
        
      // TRUE THÀNH CÔNG
        if($result)
       {
        use_msg_success_link('Mua thẻ thành công', BASE_URL('order/'.$softcard_order['order_code']), 500);
       }
       else{
        use_msg_success_link('Thanh toán thành công nhưng mua thẻ thất bại, báo admin để xử lý', BASE_URL('card'),'1500');
       }
    }
      
    
        use_msg_success_link('Thanh toán thẻ thất bại, báo admin để xử lý', BASE_URL('card'),'1500');

       }
        die('The Request Not Found');