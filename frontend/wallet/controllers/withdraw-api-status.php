<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
   $IULA= new IULA();
   $postData = json_decode(file_get_contents('php://input'), true);
        
if(isset($postData['api_key']) && isset($postData['order_code']) )
   {
        $api_key = xss($postData['api_key']); //api key
        $order_code = xss($postData['order_code']); // đơn vị tiền
        if ($IULA->site('status') != 'ON' )
         {
            $data =  [];
            $data['status'] = '3';
            $data['message'] = 'Bảo trì';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       // check api key xem nó là tk nào
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `api_token` = '$api_key'");
        if(!$getUser) 
        {
            $data =  [];
            $data['status'] = '3';
            $data['message'] = 'Không tìm được người dùng';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        
        //get đơn 
        $wallet_orders_ruttien = $IULA->get_row("SELECT * FROM `wallet_orders_ruttien` WHERE `order_code` = '$order_code'  ");
       if(!$wallet_orders_ruttien) 
        {
            $data =  [];
            $data['status'] = '3';
            $data['message'] = 'Không tìm được đơn hàng';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        // nếu thành công
        if($wallet_orders_ruttien['status'] =='completed')
        {
            $data =  [];
            $data['status'] = '1';
            $data['message'] = 'Đã chuyển tiền thành công';
            $data['data']['type']  = 'Withdraw';
            $data['data']['order_code']  = $wallet_orders_ruttien['order_code'];
            $data['data']['net_amount']  = $wallet_orders_ruttien['net_amount'];
            $data['data']['fees']  = $wallet_orders_ruttien['fees'];
            $data['data']['pay_amount']  = $wallet_orders_ruttien['pay_amount'];
            $data['data']['currency_code']  = 'VND';
            $data['data']['paygate']  = $wallet_orders_ruttien['paygate'];
            $data['data']['paygate_code']  = $wallet_orders_ruttien['paygate_code'];
            $data['data']['account_num']  = $wallet_orders_ruttien['account_num'];
            $data['data']['account_name']  = $wallet_orders_ruttien['account_name'];
            $data['data']['account_tag']  = null;
            $data['data']['status']  = 'completed';
            $data['data']['updated_at']  = $wallet_orders_ruttien['updated_at'];
            $data['data']['created_at']  = $wallet_orders_ruttien['created_at'];
            die(json_encode($data, JSON_PRETTY_PRINT)); 
       }
       if($wallet_orders_ruttien['status'] =='canceled')
        {
            $data =  [];
            $data['status'] = '1';
            $data['message'] = 'Đơn hàng đã hủy và hoàn tiền';
            $data['data']['type']  = 'Withdraw';
            $data['data']['order_code']  = $wallet_orders_ruttien['order_code'];
            $data['data']['net_amount']  = $wallet_orders_ruttien['net_amount'];
            $data['data']['fees']  = $wallet_orders_ruttien['fees'];
            $data['data']['pay_amount']  = $wallet_orders_ruttien['pay_amount'];
            $data['data']['currency_code']  = 'VND';
            $data['data']['paygate']  = $wallet_orders_ruttien['paygate'];
            $data['data']['paygate_code']  = $wallet_orders_ruttien['paygate_code'];
            $data['data']['account_num']  = $wallet_orders_ruttien['account_num'];
            $data['data']['account_name']  = $wallet_orders_ruttien['account_name'];
            $data['data']['account_tag']  = null;
            $data['data']['status']  = 'canceled';
            $data['data']['updated_at']  = $wallet_orders_ruttien['updated_at'];
            $data['data']['created_at']  = $wallet_orders_ruttien['created_at'];
            die(json_encode($data, JSON_PRETTY_PRINT)); 
       }
       else
        {
            $data =  [];
            $data['status'] = '1';
            $data['message'] = 'Đơn hàng đang xử lý';
            $data['data']['type']  = 'Withdraw';
            $data['data']['order_code']  = $wallet_orders_ruttien['order_code'];
            $data['data']['net_amount']  = $wallet_orders_ruttien['net_amount'];
            $data['data']['fees']  = $wallet_orders_ruttien['fees'];
            $data['data']['pay_amount']  = $wallet_orders_ruttien['pay_amount'];
            $data['data']['currency_code']  = 'VND';
            $data['data']['paygate']  = $wallet_orders_ruttien['paygate'];
            $data['data']['paygate_code']  = $wallet_orders_ruttien['paygate_code'];
            $data['data']['account_num']  = $wallet_orders_ruttien['account_num'];
            $data['data']['account_name']  = $wallet_orders_ruttien['account_name'];
            $data['data']['account_tag']  = null;
            $data['data']['status']  = 'pending';
            $data['data']['updated_at']  = $wallet_orders_ruttien['updated_at'];
            $data['data']['created_at']  = $wallet_orders_ruttien['created_at'];
            die(json_encode($data, JSON_PRETTY_PRINT)); 
       }
}


 
