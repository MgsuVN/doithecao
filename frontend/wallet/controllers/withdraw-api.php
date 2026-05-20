<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
    $IULA= new IULA();
    $teleHelp = new TelegramHelper($IULA);

    
$postData = json_decode(file_get_contents('php://input'), true);
if(isset($postData['api_key']) && isset($postData['currency_code']) && isset($postData['bank_code']) && isset($postData['receive_account_number']) && isset($postData['receive_account_name']) && isset($postData['amount']) && isset($postData['description']))
   {
     //KIỂM TRA IP NÀY CÓ ĐƯỢC CHO PHÉP HAY KHÔNG 
  $whitelist = $IULA->get_list("SELECT * FROM `whitelist`");
    $whitelist  = json_encode($whitelist);
    if(!in_array(myip(), $whitelist)) 
    { 
           $data =  [];
           $data['status'] = '404';
         $data['message'] = 'Địa chỉ ip không  được phép, vui lòng gửi ip này cho admin: '. myip();
           die(json_encode($data, JSON_PRETTY_PRINT)); 
    }   
        $api_key = xss($postData['api_key']); //api key
        $currency_code = xss($postData['currency_code']); // đơn vị tiền
        $bank_code = xss($postData['bank_code']);  //mã bank
        $receive_account_number = xss($postData['receive_account_number']); //số tài khoản
        $receive_account_name = xss($postData['receive_account_name']); // tên tài khoản
        $sotien = xss(floatval(str_replace([',', '.'], '', $postData['amount'])));
        $description = xss($postData['description']); // nội dung
        if ($IULA->site('status') != 'ON' )
         {
         
            $data =  [];
            $data['status'] = '11';
            $data['message'] = 'Bảo trì';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        
       // check api key xem nó là tk nào
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `api_token` = '$api_key'");
        if(!$getUser) 
        {
            $data =  [];
            $data['status'] = '2';
            $data['message'] = 'Api token không hợp lệ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       // kiểm tra số tiền 
       if(is_numeric($sotien) == FALSE || $sotien <= 0)
        {
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Không đúng số tiền';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        
        $local_paygate =  $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$bank_code."'  AND `status` = '1' AND `code` != 'Wallet_VND' ");
        if(!$local_paygate) 
        {
            $data =  [];
            $data['status'] = '5';
            $data['message'] = 'Ngân hàng bị tắt hoặc không hỗ trợ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        
        
        
        $paygate  = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ");
        //KIỂM TRA XEM CÓ CHO RÚT BẰNG NGÂN HÀNG NÀY KHÔNG QUA Wallet_VND
        if($paygate && $paygate['withdraw_paygate'])
        {
        if (!in_array($local_paygate['code'], json_decode($paygate['withdraw_paygate']), true)) 
        {
            $data =  [];
            $data['status'] = '5';
            $data['message'] = 'Ngân hàng bị tắt hoặc không hỗ trợ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        } 
        
        //KIỂM TRA PHÍ RÚT TIỀN QUA CODE BANK KHÁCH HÀNG
         require_once(__DIR__."/../../../frontend/paygate/helpers/helperspaygate.php");
         $p_helper = new InvoiceHelper($IULA);
         $order_fees =   $p_helper->paygateFees($sotien, $local_paygate, $getUser, "w");
        // xem số dư khách có đủ không 
        if (getRowRealtime("users", $getUser['id'], "money") < $order_fees + $sotien) 
        {
            $data =  [];
            $data['status'] = '7';
            $data['message'] = 'Số dư không đủ thực hiện';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }  
        //XỬ LÝ HẠN MỨC MOMO CHO SANG WEB MẸ 
        if($paygate['code'] == 'Momo' && $paygate['withdraw_vendor'] == 'ApiWebme' && $sotien > $IULA->site('max_rut_auto_momo'))
        {
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Hiện chỉ hỗ trợ auto momo cho đơn dưới '.$IULA->site('max_rut_auto_momo');
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        
         //KIỂM TRA MIN MAX QUA Wallet_VND
        $validate =  $p_helper->validateInvoice($sotien, $paygate, $getUser, "w");
        if ($validate !== "validated") {
         switch ($validate) {
        case 'amount_w_minimum':
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Min rút không hợp lệ';
            die(json_encode($data, JSON_PRETTY_PRINT));
            break;
        case 'amount_w_maximum':
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Số tiền rút quá giới hạn';
            die(json_encode($data, JSON_PRETTY_PRINT));
            break;
        case 'amount_w_above_daily_total':
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Giới hạn rút  tiền ngày';
            die(json_encode($data, JSON_PRETTY_PRINT));
            break;
        case 'fail_w_allow_groups':
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Nhóm của bạn chưa được sử dụng ngân hàng này';
            die(json_encode($data, JSON_PRETTY_PRINT));
            break;
        case 'status_w_off':
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Ngân hàng này đang tắt';
            die(json_encode($data, JSON_PRETTY_PRINT));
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
            $data =  [];
            $data['status'] = '5';
            $data['message'] = 'Nhóm chưa được quyền sử dụng';
            die(json_encode($data, JSON_PRETTY_PRINT));
            break;
        case 'status_w_off':
            $data =  [];
            $data['status'] = '5';
            $data['message'] = 'Ngân hàng này đang bị tắt ';
            die(json_encode($data, JSON_PRETTY_PRINT));
            break;
        case 'amount_momo_w_maximum':
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Số tiền vượt quá giới hạn rút của MOMO';
            die(json_encode($data, JSON_PRETTY_PRINT));
            break;         
        default:
            break;
    }
  }
       
    //KIỂM TRA NỘI DUNG NÀY ĐÃ TỒN TẠI CHƯA 
     $check_noidung = $IULA->get_row("SELECT * FROM `wallet_orders_ruttien` WHERE `description` = '$description' ");
     if($check_noidung)
     {
            $data =  [];
            $data['status'] = '404';
            $data['message'] = 'Tạo đơn rút thất bại, nội dung đã tồn tại';
            die(json_encode($data, JSON_PRETTY_PRINT));   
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
   
    //THÊM ĐƠN RÚT VÀO HỆ THỐNG 
        $order_code = "W" . strtoupper(uniqid());
        $lastInsertedId =  $IULA->insert_id("wallet_orders_ruttien", [
                'order_code'          => $order_code,
                'user_id'        => $getUser['id'] ,
                'net_amount'    => $sotien, // số tiền bank cho khách
                'fees'   => $order_fees,
                'pay_amount'      => $sotien + $order_fees,  // tổng tiền trừ
                'description'      => $description,
                'paygate_code'     => $local_paygate['code'],
                'paygate'     => $local_paygate['paygate'],
                'account_num'        => $receive_account_number,
                'account_name'        => $receive_account_name,
                'status'     => 'none', 
                'method'     => 'API', 
                'vendor'     => $vendor, // cổng xử lý đơn này 
                'client_note'     => 'Tạo đơn hàng thành công, vui lòng chờ duyệt', 
                'log'     => 'Đơn hàng đang chờ duyệt', 
                'message'     => 'Đơn hàng đang chờ duyệt', 
                'created_time'     => time(),
                'created_at'     => gettime() 
                 
            ]);
            if(!$lastInsertedId)
            {
            $data =  [];
            $data['status'] = '10';
            $data['message'] = 'Tạo đơn rút thất bại';
            die(json_encode($data, JSON_PRETTY_PRINT));
            }
            
        // TIẾN HÀNH TRỪ TIỀN 
        require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($IULA);
        $response = $w_helper->RemoveCredits($getUser['id'], $sotien + $order_fees, "Rút tiền qua api: ".$description ."", $order_code ,$order_fees,  "withdraw");
        if($response)
        {
            if(getRowRealtime("users", $getUser['id'], "money") < 0) 
            {
                $data =  [];
               $data['status'] = '7';
               $data['message'] = 'Số dư không đủ';
               die(json_encode($data, JSON_PRETTY_PRINT));
             }  
             
         $IULA->update("wallet_orders_ruttien", [
             'status' => 'pending',
             ], " `id` = '$lastInsertedId' ");
             
                $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => 'API',
                'ip'            => myip(),
                'action'        => 'Tạo đơn rút tiền thành công: ' .$description,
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
                $maxAutoWithdraw = ($vendor == 'ApiWebme') ? $IULA->site('max_rut_auto_atm') : $IULA->site('max_rut_auto_momo');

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
                     $content .= "Hình thức: API \n";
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

            $data =  [];
            $data['status'] = '1';
            $data['message'] = 'Success';
            $data['data']['type']  = 'Withdraw';
            $data['data']['order_code']  = $order_code;
            $data['data']['net_amount']  = $sotien;
            $data['data']['fees']  = $order_fees;
            $data['data']['pay_amount']  = $order_fees+ $sotien;
            $data['data']['currency_code']  = 'VND';
            $data['data']['paygate']  = $local_paygate['paygate'];
            $data['data']['paygate_code']  = $local_paygate['code'];
            $data['data']['account_num']  = $receive_account_number;
            $data['data']['account_name']  = $receive_account_name;
            $data['data']['account_tag']  = null;
            $data['data']['status']  = 'pending';
            $data['data']['updated_at']  = gettime();
            $data['data']['created_at']  = gettime();
            die(json_encode($data, JSON_PRETTY_PRINT));    

          }
            $data =  [];
            $data['status'] = '5';
            $data['message'] = 'Lỗi xử lý đơn hàng';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
           $data =  [];
            $data['status'] = '10';
            $data['message'] = 'Lỗi không xác định';
            die(json_encode($data, JSON_PRETTY_PRINT));
   }
        
        
        
        
        