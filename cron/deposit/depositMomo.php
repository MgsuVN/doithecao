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
     if (time() - $IULA->site('limit_cron_depositMomo') < 15)
     {
     die('Limit');
     }
     $IULA->update("options", ['value' => time()], " `name` = 'limit_cron_depositMomo' ");
     
     
    //KIỂM TRA XEM VIETCOMBANK ĐƯỢC CHO NẠP TIỀN KHÔNG
     $Wallet_VND = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ");
     $allowDeposit = json_decode($Wallet_VND['deposit_paygate']);
     if (!is_array($allowDeposit) || !in_array('Momo', $allowDeposit))
     {
      die('Momo chưa được Allow cho phép nạp tiền qua momo');
     }
     //LẤY THÔNG TIN NGÂN HÀNG MOMO
     $infoPaygates = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Momo' ");
     $configsJson = json_decode($infoPaygates['configs']?? '', true);
     $PasswordVietcombank = $configsJson['account_password'] ?? '';  //pass 
     $AccountNumberMomo = $configsJson['account_num'] ?? ''; //stk
     if ($AccountNumberMomo == '')
     {
      die('Momo chưa được cập nhật số tài khoản');
     }
    //WEB2M CHECK 
    if($infoPaygates['deposit_vendor'] == 'ApiWeb2m'){
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiWeb2m.php");
    $Api_help = new ApiWeb2m($IULA);
    //LẤY TOKEN
    $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = 'ApiWeb2m' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token_deposit_momo'];
    $result = $Api_help->getHistoryMomo($Token);
    
    if ($result) {
        foreach ($result['momoMsg']['tranList']  as $data) {
            $payment_trans_id = xss($data['tranId']);
            $description = xss($data['comment']);
            $amount = xss($data['amount']);
            $type = 'OUT';
            if(xss($data['io']) =='-1' ) 
              {
             $type  = 'OUT';
             }
            if(xss($data['io']) =='1' ) 
             {
            $type  = 'IN';
            }
            // CHECK XEM TỒN TẠI MGD CHƯA
            $numRows = $IULA->num_rows("SELECT * FROM `paygates_logs` WHERE `payment_trans_id` = '$payment_trans_id'");
            
            if ($numRows == 0) {
                // THÊM VÀO
                $IULA->insert("paygates_logs", array(
                    'type' => $type,
                    'pay_amount' => $amount,
                    'bank_code' => 'Momo',
                    'account_num' => $AccountNumberMomo,
                    'description' => $description,
                    'payment_trans_id' => $payment_trans_id,
                    'created_at' => gettime(),
                    'updated_at' => gettime(),
                ));
                
                // NẾU LÀ NHẬN TIỀN KIỂM TRA XEM CÓ TRÙNG VỚI GIAO DỊCH HỆ THỐNG HAY KHÔNG
                if ($type == 'IN') {
                    $deposits = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE `status` = 'pending' AND `paygate_code` = 'Momo'");
                    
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



    //WEB2M CHECK 
    if($infoPaygates['deposit_vendor'] == 'ApiV3Web2m'){
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiV3Web2m.php");
    $Api_help = new ApiV3Web2m($IULA);
    //LẤY TOKEN
    $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = 'ApiV3Web2m' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token_deposit_momo'];
    $result = $Api_help->getHistoryMomo($Token);
    
    if ($result) {
        foreach ($result['momoMsg']['tranList']  as $data) {
            $payment_trans_id = xss($data['tranId']);
            $description = xss($data['comment']);
            $amount = xss($data['amount']);
             $type = 'OUT';
             if(xss($data['io']) =='-1' ) 
              {
             $type  = 'OUT';
             }
            if(xss($data['io']) =='1' ) 
             {
            $type  = 'IN';
            }
            // CHECK XEM TỒN TẠI MGD CHƯA
            $numRows = $IULA->num_rows("SELECT * FROM `paygates_logs` WHERE `payment_trans_id` = '$payment_trans_id'");
            
            if ($numRows == 0) {
                // THÊM VÀO
                $IULA->insert("paygates_logs", array(
                    'type' => $type,
                    'pay_amount' => $amount,
                    'bank_code' => 'Momo',
                    'account_num' => $AccountNumberMomo,
                    'description' => $description,
                    'payment_trans_id' => $payment_trans_id,
                    'created_at' => gettime(),
                    'updated_at' => gettime(),
                ));
                
                // NẾU LÀ NHẬN TIỀN KIỂM TRA XEM CÓ TRÙNG VỚI GIAO DỊCH HỆ THỐNG HAY KHÔNG
                if ($type == 'IN') {
                    $deposits = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE `status` = 'pending' AND `paygate_code` = 'Momo'");
                    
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


    if($infoPaygates['deposit_vendor'] == 'ApiSieuthicode'){
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiSieuthicode.php");
    $Api_help = new ApiSieuthicode($IULA);
    //LẤY TOKEN
    $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = 'ApiSieuthicode' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token_deposit_momo'];
    $result = $Api_help->getHistoryMomo($Token);
    
    if ($result && $result['status'] == true) {
        foreach ($result['momoMsg']['tranList'] as $data) {
            $payment_trans_id = xss($data['tranId']); //thay thế mgd
            $description = xss($data['comment']);
            $amount = xss(floatval($data['amount']));
            $type = '0';
            
            // CHECK XEM TỒN TẠI MGD CHƯA
            $numRows = $IULA->num_rows("SELECT * FROM `paygates_logs` WHERE `payment_trans_id` = '$payment_trans_id'");
            
            if ($numRows == 0) {
                // THÊM VÀO
                $IULA->insert("paygates_logs", array(
                    'type' => $type,
                    'pay_amount' => $amount,
                    'bank_code' => 'Momo',
                    'account_num' => $AccountNumberMomo,
                    'description' => $description,
                    'payment_trans_id' => $payment_trans_id,
                    'created_at' => gettime(),
                    'updated_at' => gettime(),
                ));
                
                // NẾU LÀ NHẬN TIỀN KIỂM TRA XEM CÓ TRÙNG VỚI GIAO DỊCH HỆ THỐNG HAY KHÔNG
                if ($type == '') {
                    $deposits = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE `status` = 'pending' AND `paygate_code` = 'Momo'");
                    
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
     //LẤY TOKEN
    $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = 'ApiDichvudark' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token_deposit_momo'];
    $result = $Api_help->getHistoryMomo($Token);
    if ($result) {
        foreach ($result['tranList'] as $data) {
            $payment_trans_id = xss($data['tranId']);
            $description = xss($data['comment']);
            $amount = xss(floatval($data['amount']));
            $type = xss($data['io']);
            // CHECK XEM TỒN TẠI MGD CHƯA
            $numRows = $IULA->num_rows("SELECT * FROM `paygates_logs` WHERE `payment_trans_id` = '$payment_trans_id'");
            
            if ($numRows == 0) {
                // THÊM VÀO
                $IULA->insert("paygates_logs", array(
                    'type' => $type,
                    'pay_amount' => $amount,
                    'bank_code' => 'Momo',
                    'account_num' => $AccountNumberMomo,
                    'description' => $description,
                    'payment_trans_id' => $payment_trans_id,
                    'created_at' => gettime(),
                    'updated_at' => gettime(),
                ));
                
                // NẾU LÀ NHẬN TIỀN KIỂM TRA XEM CÓ TRÙNG VỚI GIAO DỊCH HỆ THỐNG HAY KHÔNG
                if ($type == '1') {
                    $deposits = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE `status` = 'pending' AND `paygate_code` = 'Momo'");
                    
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

     echo 'hệ thống tự động kiểm tra  lịch sử nạp tiền momo';
    
    
    
    