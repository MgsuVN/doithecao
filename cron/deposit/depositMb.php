<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../config/config.php");
    require_once(__DIR__."/../../config/function.php");
    $IULA= new IULA();
   if (isset($_GET['pass_cron'])) {
    // Tiếp tục xử lý nếu 'pass_cron' tồn tại trong mảng $_GET
    if ($IULA->site('pass_cron') != $_GET['pass_cron']) {
        die('Mật khẩu cron không đúng');
    }
   } else {
    die('Đéo cho cron');
  }
     if (time() - $IULA->site('limit_cron_depositMb') < 15)
     {
     die('Limit');
     }
     $IULA->update("options", ['value' => time()], " `name` = 'limit_cron_depositMb' ");
    //KIỂM TRA XEM VIETCOMBANK ĐƯỢC CHO NẠP TIỀN KHÔNG
     $Wallet_VND = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ");
     $allowDeposit = json_decode($Wallet_VND['deposit_paygate']);
     if (!is_array($allowDeposit) || !in_array('Localbank_MB', $allowDeposit))
     {
      die('Localbank_MB chưa được Allow cho phép nạp tiền');
     }
     //LẤY THÔNG TIN NGÂN HÀNG VIETCOMBANK
     $infoPaygates = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Localbank_MB' ");
     $configsJson = json_decode($infoPaygates['configs'], true);
     $PasswordMbbank = $configsJson['account_password'];  //pass 
     $AccountNumberMbbank = $configsJson['account_num']; //stk
     if(!$configsJson || empty($configsJson['account_num']) ||  empty($configsJson['account_name']))
     {
     die('Admin cần điền thông tin số tài khoản cho ngân hàng Localbank_MB');  
     }     
     
     
    //WEB2M CHECK 
    if($infoPaygates['deposit_vendor'] == 'ApiWeb2m'){
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiWeb2m.php");
    $Api_help = new ApiWeb2m($IULA);
    //LẤY TOKEN
    $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = 'ApiWeb2m' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token_deposit_mbbank'];
    if(!$Token || empty($Token))
    {
    die('Admin cần điền token cho NCC ApiWeb2m tại cấu hình auto nạp rút');  
    }    
    if(empty($PasswordMbbank))
    {
    die('Admin cần điền mật khẩu cho Localbank_MB Tại Mục cổng thanh toán để sử dụng ApiWeb2m');  
    }  
    $result = $Api_help->historyMb($PasswordMbbank, $AccountNumberMbbank, $Token);
    
    if ($result && $result['status'] == true) {
        foreach ($result['transactions'] as $data) {
            $payment_trans_id = xss(preg_replace('/[^a-zA-Z0-9]/', '', $data['transactionID']));
            $description = xss($data['description']);
            $amount = xss($data['amount']);
            $type = xss($data['type']);
            
            // CHECK XEM TỒN TẠI MGD CHƯA
            $numRows = $IULA->num_rows("SELECT * FROM `paygates_logs` WHERE `payment_trans_id` = '$payment_trans_id'");
            
            if ($numRows == 0) {
                // THÊM VÀO
                $IULA->insert("paygates_logs", array(
                    'type' => $type,
                    'pay_amount' => $amount,
                    'bank_code' => 'Localbank_MB',
                    'account_num' => $AccountNumberMbbank,
                    'description' => $description,
                    'payment_trans_id' => $payment_trans_id,
                    'created_at' => gettime(),
                    'updated_at' => gettime(),
                ));
                
                // NẾU LÀ NHẬN TIỀN KIỂM TRA XEM CÓ TRÙNG VỚI GIAO DỊCH HỆ THỐNG HAY KHÔNG
                if ($type == 'IN') {
                    $deposits = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE `status` = 'pending' AND `paygate_code` = 'Localbank_MB'");
                    
                    foreach ($deposits as $deposit) {
                        if ($deposit['status'] != 'pending') {
                            continue;
                        }
                        
                        if ($deposit['payment_trans_id'] == $payment_trans_id) {
                            continue;
                        }
                        
                        $description1 = str_replace(' ', '', strtolower($description));
                        $description2 = str_replace(' ', '', strtolower($deposit['description']));
                        
                        if (strpos($description1, $description2) !== false && $deposit['pay_amount'] == $amount) {
                            $isUpdate = $IULA->update("wallet_orders_naptien", [
                                'status' => 'completed',
                                'payment_trans_id' => $payment_trans_id,
                                'updated_at' => gettime(),
                                'update_time' => time()
                            ], "`id` = '".$deposit['id']."'");
                            
                            if ($isUpdate) {
                                require_once(__DIR__ . "/../../frontend/wallet/helpers/wallethelper.php");
                                $w_helper = new WalletHelper($IULA);
                                $result = $w_helper->AddCredits($deposit['user_id'], abs($deposit['net_amount']), 'Deposit_'.$deposit['order_code'], $deposit['order_code'], 0, "deposit");
                            }
                            
                            continue;
                        }
                    }
                }
            }
        }
    }
}




    if($infoPaygates['deposit_vendor'] == 'Thueapi'){
    require_once(__DIR__ . "/../../frontend/paygate/providers/Thueapi.php");
    $Api_help = new Thueapi($IULA);
    //LẤY TOKEN
    $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = 'Thueapi' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token_deposit_mbbank'];
    if(!$Token || empty($Token))
    {
    die('Admin cần điền token cho NCC Thueapi tại cấu hình auto nạp rút');  
    }  
    $result = $Api_help->historyMb($Token);
    
    if ($result && $result['status'] == 'success') {
        foreach ($result['TranList'] as $data) {
            $payment_trans_id = xss(preg_replace('/[^a-zA-Z0-9]/', '', $data['tranId']));
            $description = xss($data['description']);
            $amount = xss($data['creditAmount']);
            $type = 'OUT';
            if($amount > 0)
            {
            $type = 'IN';
            }
            
            // CHECK XEM TỒN TẠI MGD CHƯA
            $numRows = $IULA->num_rows("SELECT * FROM `paygates_logs` WHERE `payment_trans_id` = '$payment_trans_id'");
            
            if ($numRows == 0) {
                // THÊM VÀO
                $IULA->insert("paygates_logs", array(
                    'type' => $type,
                    'pay_amount' => $amount,
                    'bank_code' => 'Localbank_MB',
                    'account_num' => $AccountNumberMbbank,
                    'description' => $description,
                    'payment_trans_id' => $payment_trans_id,
                    'created_at' => gettime(),
                    'updated_at' => gettime(),
                ));
                
                // NẾU LÀ NHẬN TIỀN KIỂM TRA XEM CÓ TRÙNG VỚI GIAO DỊCH HỆ THỐNG HAY KHÔNG
                if ($type == 'IN') {
                    $deposits = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE `status` = 'pending' AND `paygate_code` = 'Localbank_MB'");
                    
                    foreach ($deposits as $deposit) {
                        if ($deposit['status'] != 'pending') {
                            continue;
                        }
                        
                        if ($deposit['payment_trans_id'] == $payment_trans_id) {
                            continue;
                        }
                        
                        $description1 = str_replace(' ', '', strtolower($description));
                        $description2 = str_replace(' ', '', strtolower($deposit['description']));
                        
                        if (strpos($description1, $description2) !== false && $deposit['pay_amount'] == $amount) {
                            $isUpdate = $IULA->update("wallet_orders_naptien", [
                                'status' => 'completed',
                                'payment_trans_id' => $payment_trans_id,
                                'updated_at' => gettime(),
                                'update_time' => time()
                            ], "`id` = '".$deposit['id']."'");
                            
                            if ($isUpdate) {
                                require_once(__DIR__ . "/../../frontend/wallet/helpers/wallethelper.php");
                                $w_helper = new WalletHelper($IULA);
                                $result = $w_helper->AddCredits($deposit['user_id'], abs($deposit['net_amount']), 'Deposit_'.$deposit['order_code'], $deposit['order_code'], 0, "deposit");
                            }
                            
                            continue;
                        }
                    }
                }
            }
        }
    }
}

//API DICHVUDACK 



    if($infoPaygates['deposit_vendor'] == 'ApiDichvudark'){
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiDichvudark.php");
    $Api_help = new ApiDichvudark($IULA);
    $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = 'ApiDichvudark' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token_deposit_mbbank'];
    if(!$Token || empty($Token))
    {
    die('Admin cần điền token cho NCC ApiDichvudark tại cấu hình auto nạp rút');  
    }  
    $result = $Api_help->historyMb($Token, $AccountNumberMbbank);
    
    if ($result) {
        foreach ($result['transactionHistoryList'] as $data) {
            $payment_trans_id = xss(preg_replace('/[^a-zA-Z0-9]/', '', $data['refNo']));
            $description = xss($data['description']);
            $amount = xss($data['creditAmount']);
            $sodu = xss($data['availableBalance'] ??  0);
            $type = 'OUT';
            if($amount > 0)
            {
            $type = 'IN';
            }
            
            // CHECK XEM TỒN TẠI MGD CHƯA
            $numRows = $IULA->num_rows("SELECT * FROM `paygates_logs` WHERE `payment_trans_id` = '$payment_trans_id'");
            
            if ($numRows == 0) {
                // THÊM VÀO
                $IULA->insert("paygates_logs", array(
                    'type' => $type,
                    'pay_amount' => $amount,
                    'bank_code' => 'Localbank_MB',
                    'account_num' => $AccountNumberMbbank,
                    'description' => $description,
                    'payment_trans_id' => $payment_trans_id,
                    'created_at' => gettime(),
                    'updated_at' => gettime(),
                ));
                  $IULA->update("paygates", ['balance' =>$sodu], "`code` = 'Localbank_MB'");
                // NẾU LÀ NHẬN TIỀN KIỂM TRA XEM CÓ TRÙNG VỚI GIAO DỊCH HỆ THỐNG HAY KHÔNG
                if ($type == 'IN') {
                    $deposits = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE `status` = 'pending' AND `paygate_code` = 'Localbank_MB'");
                    
                    foreach ($deposits as $deposit) {
                        if ($deposit['status'] != 'pending') {
                            continue;
                        }
                        
                        if ($deposit['payment_trans_id'] == $payment_trans_id) {
                            continue;
                        }
                        
                        $description1 = str_replace(' ', '', strtolower($description));
                        $description2 = str_replace(' ', '', strtolower($deposit['description']));
                        
                        if (strpos($description1, $description2) !== false && $deposit['pay_amount'] == $amount) {
                            $isUpdate = $IULA->update("wallet_orders_naptien", [
                                'status' => 'completed',
                                'payment_trans_id' => $payment_trans_id,
                                'updated_at' => gettime(),
                                'update_time' => time()
                            ], "`id` = '".$deposit['id']."'");
                            
                            if ($isUpdate) {
                                require_once(__DIR__ . "/../../frontend/wallet/helpers/wallethelper.php");
                                $w_helper = new WalletHelper($IULA);
                                $result = $w_helper->AddCredits($deposit['user_id'], abs($deposit['net_amount']), 'Deposit_'.$deposit['order_code'], $deposit['order_code'], 0, "deposit");
                            }
                            
                            continue;
                        }
                    }
                }
            }
        }
    }
}

     
     echo 'hệ thống tự động kiểm tra  lịch sử nạp tiền MB BANK';
    
    
    