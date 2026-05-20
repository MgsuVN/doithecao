<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
    $IULA= new IULA();
    $teleHelp = new TelegramHelper($IULA);

      use PragmaRX\Google2FA\Google2FA;
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $sotien = xss(floatval(str_replace([',', '.'], '', $_POST['sotienrut'])));
        $id_bank = xss($_POST['paygate_id']);
        if ($IULA->site('status') != 'ON')
         {
          use_msg_error("Hệ thống bảo trì");    
        }
         if(empty($token)) 
         {
          use_msg_error("Vui lòng đăng nhập");    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          use_msg_error("Vui lòng đăng nhập");    
        }
        if(empty($sotien) || empty($id_bank))
        {
          use_msg_error("Vui lòng điền đẩy đủ thông tin");    
        }
         if(time() - $getUser['time_request'] < 20) 
        {
          use_msg_error("Chờ 20 giây để tạo đơn rút tiếp theo!");    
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
          if (empty($code_2fa_mkc2)) 
         {
          use_msg_error("Vui lòng nhập mã xác thực");    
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
         if (empty($code_2fa_mkc2)) 
         {
          use_msg_error("Vui lòng nhập mã xác thực");    
         }   
         if($getUser['mkc2'] !=  md5($code_2fa_mkc2))   
        {
          msg_cute_error("Mật khẩu cấp 2 không đúng");    
        }
        }
        // CHECK ĐỊNH DẠNG SỐ TIỀN 
        if(is_numeric($sotien) == FALSE || $sotien <= 0)
        {
        use_msg_error("Bạn cần điền số tiền hợp lệ");
        }
        
       // LẤY NGÂN HÀNG KHÁCH RÚT 
         $nganhanguse = $IULA->get_row("SELECT * FROM `localbanks_user` WHERE `id` = '$id_bank'");
         if(!$nganhanguse) 
        {
          use_msg_error("Không tìm thấy tài khoản ngân hàng của bạn trong cơ sở dữ liệu");    
        } 
       // check ngân hàng này có bật cho rút hay không 
        $local_paygate =  $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$nganhanguse['paygate_code']."'  AND `status` = '1' AND `code` != 'Wallet_VND' ");
        if(!$local_paygate) 
        {
          use_msg_error("Ngân hàng bạn rút không tồn tại hoặc đã tắt");    
        }
        $paygate  = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ");
        //KIỂM TRA XEM CÓ CHO RÚT BẰNG NGÂN HÀNG NÀY KHÔNG QUA Wallet_VND
        if($paygate && $paygate['withdraw_paygate'])
        {
        if (!in_array($local_paygate['code'], json_decode($paygate['withdraw_paygate']), true)) 
        {
        use_msg_error("Ngân hàng của bạn không hỗ trợ rút tiền");
        } 
        
        //KIỂM TRA PHÍ RÚT TIỀN QUA CODE BANK KHÁCH HÀNG
         require_once(__DIR__."/../../../frontend/paygate/helpers/helperspaygate.php");
         $p_helper = new InvoiceHelper($IULA);
         $order_fees =   $p_helper->paygateFees($sotien, $local_paygate, $getUser, "w");
        // xem số dư khách có đủ không 
        if (getRowRealtime("users", $getUser['id'], "money") < $order_fees + $sotien) 
        {
        use_msg_error("Số tiền trong tài khoản không đủ số tiền rút: ".format_cash($sotien)."đ - Phí: ".format_cash($order_fees)."đ");
        }
        //XỬ LÝ HẠN MỨC MOMO CHO SANG WEB MẸ 
        if($paygate['code'] == 'Momo' && $paygate['withdraw_vendor'] == 'ApiWebme' && $sotien > $IULA->site('max_rut_auto_momo'))
        {
         use_msg_error("Vui lòng rút về ngân hàng cho đơn trên ".$IULA->site('max_rut_auto_momo')."đ");
        }
        //KIỂM TRA MIN MAX QUA Wallet_VND
        $validate =  $p_helper->validateInvoice($sotien, $paygate, $getUser, "w");
        if ($validate !== "validated") {
         switch ($validate) {
        case 'amount_w_minimum':
            use_msg_error("Vui lòng kiểm tra min rút tiền");
            break;
        case 'amount_w_maximum':
            use_msg_error("Số tiền vượt quá giới hạn rút");
            break;
        case 'amount_w_above_daily_total':
            use_msg_error("Số tiền rút vượt quá giới hạn ngày");
            break;
        case 'fail_w_allow_groups':
            use_msg_error("Nhóm khách hàng này chưa được quyền sử dụng Wallet_VND");
            break;
        case 'status_w_off':
            use_msg_error("Admin đã tắt thanh toán Wallet_VND");
            break;
        default:
            break;
    }
   }
      //KIỂM TRA NGÂN HÀNG MÀ USER RÚT ĐÃ ALLOW HAY CHƯA 
       $validate_local_paygate =  $p_helper->validateAllow_groups($local_paygate, $getUser, "w");
       if($validate_local_paygate !== "validated")
      {
        switch ($validate_local_paygate) {
        case 'fail_w_allow_groups':
            use_msg_error("Nhóm khách hàng của bạn chưa được quyền sử dụng ".$nganhanguse['paygate_code']."");
            break;
        case 'status_w_off':
            use_msg_error("Admin đã tắt cổng thanh toán ".$nganhanguse['paygate_code']."");
            break;
        default:
            break;
    }
  }
  //KIỂM TRA XEM API NÀO XỬ LÝ, NGÂN HÀNG ADMIN CÓ BẬT THANH TOÁN AUTO KHÔNG 
    $vendor = 'none';
    
   if($local_paygate['status'] == 1) //BẬT TT TỰ ĐỘNG
   {
   if(isset($local_paygate['withdraw_vendor']) && $local_paygate['withdraw_vendor'] != '') //có tồn tại cổng thanh toán tự động
   {
    $vendor = $local_paygate['withdraw_vendor'];       
   }
   }
        $IULA->update("users", [
            'time_request' => time(),
        ], " `id` = '".$getUser['id']."' ");  

       //THÊM ĐƠN RÚT VÀO HỆ THỐNG 
        $order_code = "W" . strtoupper(uniqid());
        $lastInsertedId =  $IULA->insert_id("wallet_orders_ruttien", [
                'order_code'          => $order_code,
                'user_id'        => $getUser['id'] ,
                'net_amount'    => $sotien, // số tiền bank cho khách
                'fees'   => $order_fees,
                'pay_amount'      => $sotien + $order_fees,  // tổng tiền trừ
                'description'      => '',
                'paygate_code'     => $local_paygate['code'],
                'paygate'     => $local_paygate['paygate'],
                'account_num'        => $nganhanguse['account_num'],
                'account_name'        => $nganhanguse['account_name'],
                'status'     => 'none', 
                'method'     => 'WEB', 
                'failed_pay'     => '0', 
                'vendor'     => $vendor, // cổng xử lý đơn này 
                'client_note'     => 'Tạo đơn hàng thành công, vui lòng chờ duyệt', 
                'log'     => 'Đơn hàng đang chờ duyệt', 
                'message'     => 'Đơn hàng đang chờ duyệt', 
                'created_time'     => time(),
                'created_at'     => gettime() 
                 
            ]);
            if($lastInsertedId)
            {
           //CẬP NHẬT NỘI DUNG
           $order_description = $IULA->site('noi_dung_rut_tien').' '.$lastInsertedId; 
           $IULA->update("wallet_orders_ruttien", [
          'description' => $order_description,
           ], " `id` = '$lastInsertedId' ");
            }
            else 
            {
             use_msg_error("Lỗi tạo đơn rút vui lòng thực hiện lại đơn rút mới");        
            }
         
       // TIẾN HÀNH TRỪ TIỀN 
        require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($IULA);
        $response = $w_helper->RemoveCredits($getUser['id'], $sotien + $order_fees, "Rút tiền: ".$order_description ."", $order_code ,$order_fees,  "withdraw");
        if($response)
        {
            if (getRowRealtime("users", $getUser['id'], "money") < 0) 
            {
                $IULA->update("users", [
                    'status'    => 1,
                    'failed_reason' => 'Tài khoản có dấu hiệu gian lận rút tiền hoặc âm tiền',
                ], " `id` = '".$getUser['id']."' ");
                use_msg_error("Phát hiện hành vi gian lận.");
             }
              $IULA->update("wallet_orders_ruttien", [
             'status' => 'pending',
             ], " `id` = '$lastInsertedId' ");
                $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Tạo đơn rút tiền thành công: ' .$order_description,
            ]);
            
            
    $wallet_orders_ruttien	 = $IULA->get_row("SELECT * FROM `wallet_orders_ruttien` WHERE `id` = '$lastInsertedId' ");
try {
    $vendorCodes = [
        'ApiWebme',
        'ApiWeb2m',
        'ApiV3Web2m',
        'ApiSieuthicode',
        'ApiDichvudark'
    ];

    if (in_array($vendor, $vendorCodes)) {
        $paygateStatus = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$wallet_orders_ruttien['paygate_code']."' ")['status'];

        if ($paygateStatus == 1) {
            // Lấy thông tin của nhà cung cấp từ bảng `paygate_vendors`
            $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = '$vendor' ");
            $Token = json_decode($infoProviders['configs'], true)['token'] ?? '';

            // Lấy thông tin của cổng thanh toán từ bảng `paygates`
            $infoPaygates = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$wallet_orders_ruttien['paygate_code']."' ");
            $passwordMomo = json_decode($infoPaygates['configs'], true)['account_password'] ?? '';

            if (!$Token || $Token == '') {
                // Nếu token không tồn tại hoặc rỗng, cập nhật trạng thái đơn hàng và thông báo lỗi
                $IULA->update("wallet_orders_ruttien", [
                    'status'     => 'hold',
                    'message'    => $vendor.' chưa điền token rút tiền không thể đẩy đơn sang web mẹ',
                    'updated_at' => gettime(),
                ], " `id` = '".$wallet_orders_ruttien['id']."' ");
            } else {
                // Kiểm tra số tiền rút tiền và giới hạn rút tự động
                $maxAutoWithdraw = ($vendor == 'ApiWebme') ? floatval($IULA->site('max_rut_auto_atm')) : floatval($IULA->site('max_rut_auto_momo'));

                if ($wallet_orders_ruttien['net_amount'] <= $maxAutoWithdraw) {
                    // Nếu số tiền rút nhỏ hơn hoặc bằng giới hạn rút tự động, tiến hành chuyển đơn hàng
                    $providerClass = "Api" . str_replace('Api', '', $vendor);
                    require_once(__DIR__."/../../../frontend/paygate/providers/$providerClass.php");
                    $W_NCC_help = new $providerClass($IULA);
                    $IULA->update("wallet_orders_ruttien", [
                        'status'      => 'processing',
                        'message'     => 'Đang tiến hành gọi đến nhà cung cấp xử lý rút tiền: '.$vendor,
                        'updated_at'  => gettime(),
                    ], " `id` = '".$wallet_orders_ruttien['id']."' ");

                    if ($vendor == 'ApiWebme') {
                      $result =  $W_NCC_help->transferWebme($wallet_orders_ruttien, $Token);
                    } else {
                      $result =  $W_NCC_help->transferMomo($wallet_orders_ruttien, $Token, $passwordMomo);
                    }
                    if(isset($result) && $result !=  1)
                     {
                      $content = $order_code. " \n";
                      $content .= "Có đơn rút tiền lỗi \n";
                      $content .= "Nguyên nhân".$result." \n";
                      $teleHelp->sendMessage($content);   
                     }
                } else {
                    // Nếu số tiền rút vượt quá giới hạn rút tự động, cập nhật trạng thái đơn hàng và thông báo lỗi
                    $IULA->update("wallet_orders_ruttien", [
                        'status'     => 'hold',
                        'message'    => 'Số tiền rút vượt quá giới hạn rút tự động',
                        'updated_at' => gettime(),
                    ], " `id` = '".$wallet_orders_ruttien['id']."' ");
                    
                     $content = $order_code. " \n";
                     $content .= "Có đơn rút tiền mới trên hệ thống \n";
                     $content .= "Số tiền cần chuyển cho khách".format_cash($sotien)." đ\n";
                     $content .= "Phí ".format_cash($order_fees)."đ \n";
                     $content .= "Hình thức: WEB \n";
                     $content .= "Đơn rút không đẩy qua api do quá số tiền cho phép rút tự động \n";
                     $teleHelp->sendMessage($content);
                }
            }
        } else {
            $IULA->update("wallet_orders_ruttien", [
                'status'       => 'hold',
                'message'      => $wallet_orders_ruttien['paygate_code'].' Đã bị tắt status - đơn tạm giữ',
                'client_note'  => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'  => gettime(),
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
        }
    } else {
        // Nếu vendor không thuộc danh sách nhà cung cấp được hỗ trợ, gửi thông báo qua Telegram
        $content = $order_code. " \n";
        $content .= "Có đơn rút tiền mới trên hệ thống \n";
        $content .= "Số tiền cần chuyển cho khách".format_cash($sotien)." đ\n";
        $content .= "Phí ".format_cash($order_fees)."đ \n";
        $content .= "Hình thức: WEB \n";
        $content .= "Đơn rút không có sever thanh toán tự động, admin cần xử lý thủ công đơn hàng \n";
        $teleHelp->sendMessage($content);
            $IULA->update("wallet_orders_ruttien", [
                'status'       => 'hold',
                'message'      => 'Ngân hàng chưa được cài cổng thanh toán auto, admin cần xử lý thủ công',
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
    }
} catch (Exception $e) {
    // Nếu xảy ra lỗi, cập nhật trạng thái đơn hàng và ghi nhận thông báo lỗi
    $IULA->update("wallet_orders_ruttien", [
        'status'      => 'hold',
        'message'     => $e->getMessage().'Check kỹ trước khi chuyển lại',
        'updated_at'  => gettime(),
    ], " `id` = '".$wallet_orders_ruttien['id']."' ");
}

            
         use_msg_success_link('Tạo đơn rút thành công, hệ thống đang xử lý', BASE_URL('order/'.$order_code), '1000');     
     }
    use_msg_error("Lỗi Wallet_VND");    
   }
    use_msg_success_link('Lỗi không xác định, vui lòng thử lại sau ',  BASE_URL('wallet/withdraw/vnd'), 1000);
    }

 
