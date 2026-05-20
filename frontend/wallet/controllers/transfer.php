<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
    
    $IULA= new IULA();
      use PragmaRX\Google2FA\Google2FA;
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $taikhoannhan = xss($_POST['taikhoannhan']);
        $description = xss($_POST['description']);
        $sotien = xss(abs(floatval($_POST['sotien'])));
         if (empty($token)) 
         {
          use_msg_error("Vui lòng đăng nhập!");    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          use_msg_error("Vui lòng đăng nhập!");    
        }
        if(empty($taikhoannhan) || empty($description)  || empty($sotien))
        {
          use_msg_error("Vui lòng điền đủ thông tin!");    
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
       // CHECK WALLET STATUS 
        if($IULA->site('status_chuyentien')  !=  'ON' )
        {
          use_msg_error("Hệ thống bảo trì chuyển tiền");    
        }
        // kiểm tra xem dữ liệu người nhận là gì 
         $checkusenhan = is_phone_or_email($taikhoannhan);
        if($checkusenhan == '1')
        {
        $rownhan = $IULA->get_row(" SELECT * FROM `users` WHERE `phone` = '$taikhoannhan' ");
        }
        else if($checkusenhan == '2')
        {
        $rownhan = $IULA->get_row(" SELECT * FROM `users` WHERE `email` = '$taikhoannhan'  ");
        }
        else 
        {
        $rownhan = $IULA->get_row(" SELECT * FROM `users` WHERE `username` = '$taikhoannhan'  ");
        }
        if(!$rownhan)
        {
            use_msg_error('Tài khoản nhận không tồn tại');
        }
         if($rownhan['status_wallets'] != 0) 
        {
          use_msg_error("Địa chỉ ví người nhận bị khóa");    
        }
        if($rownhan['status'] != 0) 
        {
          use_msg_error("Tài khoản người nhận bị khóa");    
        }
        if($rownhan['id'] == $getUser['id']) 
        {
          use_msg_error("Không thể chuyển cho bản thân");    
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
         if($getUser['twofactor'] !=  md5($code_2fa_mkc2))   
        {
          msg_cute_error("Mật khẩu cấp 2 không đúng");    
        }
        }
      // CHECK ĐỊNH DẠNG SỐ TIỀN 
       if(is_numeric($sotien) == FALSE || $sotien <= 0)
        {
        use_msg_error("Bạn cần điền số tiền hợp lệ");
        }
        
        //KIỂM TRA PHÍ
         $paygate  = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ");
         require_once(__DIR__."/../../../frontend/paygate/helpers/helperspaygate.php");
         $p_helper = new InvoiceHelper($IULA);
         $order_fees =   $p_helper->paygateFees($sotien, $paygate, $getUser, "t");
          // xem số dư khách có đủ không 
         if (getRowRealtime("users", $getUser['id'], "money") < $sotien + $order_fees) 
         {
          use_msg_error("Số tiền trong tài khoản không đủ");
         }
        //KIỂM TRA MIN MAX QUA Wallet_VND
        $validate =  $p_helper->validateInvoice($sotien, $paygate, $getUser, "t");
        if ($validate !== "validated") {
         switch ($validate) {
        case 'amount_t_minimum':
            use_msg_error("Vui lòng kiểm tra min chuyển tiền");
            break;
        case 'amount_t_maximum':
            use_msg_error("Số tiền vượt quá giới hạn chuyển");
            break;
        case 'amount_t_above_daily_total':
            use_msg_error("Số tiền chuyển vượt quá giới hạn ngày");
            break;
        case 'fail_t_allow_groups':
            use_msg_error("Nhóm khách hàng này chưa được quyền sử dụng Wallet_VND");
            break;
        case 'status_t_off':
            use_msg_error("Admin đã tắt thanh toán Wallet_VND");
            break;
        default:
            break;
    }
}

      if (time() - $getUser['time_request'] < 10) 
         {
            use_msg_error(" Thao tác quá nhanh vui lòng chờ vài giây!");
        }
         $IULA->update("users", [
            'time_request' => time()
        ], " `id` = '".$getUser['id']."' ");  
        
        
       // TIẾN HÀNH GỌI ĐẾN TransferCredits
      require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
      $order_code = "T" . strtoupper(uniqid());
      $w_helper = new WalletHelper($IULA);
      $response = $w_helper->TransferCredits($getUser['id'], $rownhan['id'], $sotien, $description ,$order_code, $order_fees,  "transfer");
        if($response)
        {
            if (getRowRealtime("users", $getUser['id'], "money") < 0) 
            {
                $IULA->update("users", [
                    'status'    => 1,
                    'failed_reason'    => 'Tài khoản âm tiền, có dấu hiện gian lận hệ thống tự động khóa'
                ], " `id` = '".$getUser['id']."' ");
                use_msg_error("Phát hiện hành vi gian lận.");
           }
            $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        => $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Chuyển tiền tới tài khoản: '.$taikhoannhan ,
            ]);
        use_msg_success_link('Chuyển tiền thành công tới: '.$taikhoannhan , BASE_URL('transfer/result/'.$order_code), '1000');     
        }
        use_msg_success_link('Lỗi chuyển tiền vui lòng thử lại sau', BASE_URL('wallet/transfer'), '1000');     
        }
    
      die('The Request Not Found');
 
