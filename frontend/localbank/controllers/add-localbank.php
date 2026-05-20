<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $account_num = xss($_POST['account_num']);
        $account_name = xss($_POST['account_name']);
        $code = xss($_POST['code']); // id localbanks_user
        if (empty($token)) 
        {
          use_msg_error("Vui lòng đăng nhập" );    
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          use_msg_error("Vui lòng đăng nhập" );    
        }
        if(empty($account_num) || empty($account_name) || empty($code))
        {
            use_msg_error("Vui lòng điền đẩy đủ thông tin");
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
     
       // check ngân hàng này có bật cho rút hay không 
        $bank = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '$code' ");
        if(!$bank) 
        {
          use_msg_error("Ngân hàng bạn thêm không tồn tại ");    
        }
          $paygates_vnd = $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND'  ");

         if (!in_array($bank['code'], json_decode($paygates_vnd['withdraw_paygate'], true))) 
        {
          use_msg_error("Ngân hàng bạn thêm không hỗ trợ rút tiền");    
        }
         // check ngân hàng này đã tồn tại chưa
         $bank = $IULA->get_row("SELECT * FROM `localbanks_user` WHERE `account_num` = '$account_num'  AND `paygate_code` = '$code'  ");
        if($bank) 
        {
          use_msg_error("Ngân hàng đã tồn tại trên hệ thống");    
        }
      // 
       $checkinsert =  $IULA->insert("localbanks_user", [
                'paygate_code'          => $code,
                'account_num'      => $account_num,
                'user_id'        => $getUser['id'] ,
                'account_name'    => $account_name, 
                'created_at'     => gettime(), 
            ]);
         
         use_msg_success_link('Thêm thành công ',BASE_URL('localbank/list'), 200);
      }
       die('The Request Not Found');
     
     
 
