<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
    
      $IULA= new IULA();
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $sotien = xss(floatval(str_replace([',', '.'], '', $_POST['net_amount'])));
        $paygate_code = xss($_POST['paygate_code']);
        if (empty($token)) 
        {
          use_msg_error("Vui lòng đăng nhập");    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          use_msg_error("Vui lòng đăng nhập");    
        }
        if(empty($sotien) || empty($paygate_code))
        {
            use_msg_error("Vui lòng chọn số tiền và cổng thanh toán!");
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
        
       // check ngân hàng này có bật cho nạp hay không 
        $local_paygate = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '$paygate_code'  AND `status` = '1'");
        if(!$local_paygate) 
        {
          use_msg_error("Ngân hàng bạn nạp không tồn tại hoặc đã tắt");    
        }
      // CHECK ĐỊNH DẠNG SỐ TIỀN 
       if(is_numeric($sotien) == FALSE || $sotien <= 0)
        {
        use_msg_error("Bạn cần điền số tiền hợp lệ");
        }
        if ($IULA->num_rows("SELECT * FROM `wallet_orders_naptien` WHERE `user_id` = '".$getUser['id']."' AND `status` = 'pending' ") >= 1)
        {
        use_msg_error("Bạn đang có hóa đơn chưa thanh toán vui lòng hủy trước khi thực hiện thêm giao dịch");
        }
        
        
        $paygate  = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ");
        
        //KIỂM TRA XEM CÓ CHO RÚT BẰNG NGÂN HÀNG NÀY KHÔNG QUA Wallet_VND
        if($paygate['deposit_paygate'])
        {
        if (!in_array($paygate_code, json_decode($paygate['deposit_paygate']), true)) 
        {
        use_msg_error("Ngân hàng của bạn không hỗ trợ nạp tiền");
        }  
        
        
        
        
         require_once(__DIR__."/../../../frontend/paygate/helpers/helperspaygate.php");
         $p_helper = new InvoiceHelper($IULA);
       //KIỂM TRA MIN MAX QUA Wallet_VND
        $validate =  $p_helper->validateInvoice($sotien, $paygate, $getUser, "d");
        if ($validate !== "validated") {
         switch ($validate) {
        case 'amount_d_minimum':
            use_msg_error("Vui lòng kiểm tra min nạp tiền");
            break;
        case 'amount_d_maximum':
            use_msg_error("Số tiền vượt quá giới hạn nạp");
            break;
        case 'amount_d_above_daily_total':
            use_msg_error("Số tiền nạp vượt quá giới hạn ngày");
            break;
        case 'fail_d_allow_groups':
            use_msg_error("Nhóm khách hàng của bạn chưa được quyền sử dụng Wallet_VND");
            break;
        case 'status_d_off':
            use_msg_error("Admin đã tắt thanh toán Wallet_VND, hiện không thể chuyển");
            break;
        default:
            break;
    }
   }
    //KIỂM TRA NGÂN HÀNG MÀ USER NẠP ĐÃ ALLOW HAY CHƯA 
       $validate_local_paygate =  $p_helper->validateAllow_groups($local_paygate, $getUser, "d");
       if($validate_local_paygate !== "validated")
      {
        switch ($validate_local_paygate) {
        case 'fail_d_allow_groups':
            use_msg_error("Nhóm khách hàng của bạn chưa được quyền sử dụng ".$local_paygate['name']."");
            break;
        case 'status_d_off':
            use_msg_error("Admin đã tắt cổng thanh toán ".$local_paygate['name']."");
            break;
        default:
            break;
    }
  }
       $order_fees =   $p_helper->paygateFees($sotien, $paygate, $getUser, "d");
       
       
       //KIỂM TRA XEM API NÀO XỬ LÝ, NGÂN HÀNG ADMIN CÓ BẬT THANH TOÁN AUTO KHÔNG 
    $vendor = 'none';
   if(isset($local_paygate['deposit_vendor']) && $local_paygate['deposit_vendor'] != '') //có tồn tại cổng thanh toán tự động
   {
    $vendor = $local_paygate['deposit_vendor'];       
   }
   //LẤY THÔNG TIN NGÂN HÀNG ADMIN 
   $thongtin_config = json_decode($local_paygate['configs'], true);
   if(!$thongtin_config || empty($thongtin_config['account_num']) ||  empty($thongtin_config['account_name']))
   {
   use_msg_error("Admin chưa điền thông tin ngân hàng cho ".$local_paygate['name']);    
   }     
   
            // thực hiện add đơn rút 
       $order_code = "D" . strtoupper(uniqid());
       $checkinsert =  $IULA->insert_id("wallet_orders_naptien", [
                'order_code'          => $order_code,
                'user_id'        => $getUser['id'] ,
                'net_amount'    =>$sotien, 
                'fees'   => $order_fees,
                'pay_amount'      => $sotien + $order_fees,  
                'description'      => '',
                'paygate_code'     => $paygate_code,
                'account_num'        => $thongtin_config['account_num'],
                'account_name'        => $thongtin_config['account_name'],
                'status'     => 'none', 
                'method'     => 'WEB', 
                'vendor'     => $vendor, 
                'created_time'     => time(), 
                'created_at'     => gettime(), 
            ]);

              if($checkinsert)  
           {
           $order_description = $IULA->site('noi_dung_nap_tien').''.$checkinsert; 
           $IULA->update("wallet_orders_naptien", [
           'description' => $order_description,
           'status'     => 'pending', 
           ], " `id` = '$checkinsert' ");
           
           require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
           $teleHelp = new TelegramHelper($IULA);
           $content =  $order_code. " \n";
           $content .= "Có đơn nạp tiền mới trên hệ thống \n";
           $content .= "Số tiền cả phí ".format_cash($sotien + $order_fees)."đ\n";
           $content .= "Hình thức: WEB \n";
           $content .= "Thông báo này để tránh trường hợp user rửa tiền \n";
           $teleHelp->sendMessage($content); 
        use_msg_success_link('Thành công tạo đơn nạp tiền, vui lòng thanh toán để hoàn thành đơn nạp', BASE_URL('order/'.$order_code), '1000');     
        }
        else 
       {
      use_msg_error("Lỗi tạo giao dịch, vui lòng thử lại sau");    
       }
      use_msg_error("Lỗi tạo giao dịch, vui lòng thử lại sau");    
     }
      use_msg_error("Ngân hàng bạn nạp chưa được hỗ trợ, vui lòng báo admin ");    
    }
    
     die('The Request Not Found');
 
