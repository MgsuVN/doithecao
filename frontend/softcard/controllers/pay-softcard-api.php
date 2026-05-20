<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
         $IULA  =  new IULA();
         if($IULA->site('status_muathe') != 'ON')
         {
          use_msg_error("Admin đang bảo trì mua thẻ cào");    
         }
         if(empty($IULA->site('partner_key_muathe')) || empty($IULA->site('partner_id_muathe')) || empty($IULA->site('sovi_webme')) )
         {
             use_msg_error("Admin chưa điền api key mua thẻ!");
         }
         
         
 $postData = json_decode(file_get_contents('php://input'), true);
if(isset($postData['partner_id']) && isset($postData['command']) && isset($postData['request_id']) && isset($postData['service_code']) && isset($postData['wallet_number']) && isset($postData['value']) && isset($postData['qty']) && isset($postData['sign']))
   {
        $partner_id = xss($postData['partner_id']); 
        $command = xss($postData['command']);
        $request_id = xss($postData['request_id']);  
        $service_code = xss($postData['service_code']); 
        $wallet_number = xss($postData['wallet_number']);
        $value = xss($postData['value']);  
        $qty = xss($postData['qty']); 
        $sign = xss($postData['sign']);
        $command = xss($postData['command']);  
       if($command == 'buycard')
       {
         if(empty($IULA->site('partner_key_muathe')) || empty($IULA->site('partner_id_muathe'))  || $IULA->site('status_muathe') != 'ON' || $IULA->site('status') == 'OFF')
         {
            $data =  [];
            $data['status'] = '118';
            $data['message'] = 'Website đang bảo trì';
            die(json_encode($data, JSON_PRETTY_PRINT));
         }
         
        $merchants = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id'  AND   `module` = 'Softcard' ");
        if(!$merchants)
        {
            $data =  [];
            $data['status'] = '108';
            $data['message'] = 'Api key không hợp lệ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        if($merchants['status'] !=  '1')
        {
            $data =  [];
            $data['status'] = '115';
            $data['message'] = 'Api key chưa được bật';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       

        if($merchants['checksign'] == '1')
        {
         $checksign = md5($merchants['partner_key'].$merchants['partner_id'].$command.$request_id);
          if($checksign  !=  $sign)
        {
            $data =  [];
            $data['status'] = '116';
            $data['message'] = 'Chữ ký không hợp lệ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       }
     
         // check use còn hoạt động không 
         $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$merchants['user_id']."' ");
         if($getUser['status'] != 0)
         {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Tài khoản bị khóa';
            die(json_encode($data, JSON_PRETTY_PRINT));
         }
         if($getUser['status_wallets'] != 0)
         {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Địa chỉ ví bị khóa';
            die(json_encode($data, JSON_PRETTY_PRINT));
         }
         // CHECK SỐ LUỌNG 
          if($qty > $IULA->site('limit_muathe'))
         {
            $data =  [];
            $data['status'] = '125';
            $data['message'] = 'Don hang that bai vi bi gioi han';
            die(json_encode($data, JSON_PRETTY_PRINT));   
         }
       $row_the = $IULA->get_row("SELECT * FROM `softcard_items` WHERE `service_code` = '$service_code' AND  `value` = '$value'");
       if(!$row_the)
      {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Sản phầm không tồn tại';
            die(json_encode($data, JSON_PRETTY_PRINT));
      }
       if($row_the['status'] != 1)
      {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Sản phầm không tồn tại hoặc bị tắt';
            die(json_encode($data, JSON_PRETTY_PRINT));
      }
    
      // lấy thông tin cần thiết
      $user_id = $getUser['id'];
      $discount = $row_the['discount'];
      $namethe = $row_the['name'];
      $id_items = $row_the['id'];
      
     // TÍNH TIỀN VÀ CHECK SỐ DƯ 
     $price = $value -  $value * $discount / 100;
     $total_price = $price * $qty;
     $total_value = $value * $qty;
     if($total_price > getRowRealtime("users", $user_id, "money")) 
     {
            $data =  [];
            $data['status'] = '121';
            $data['message'] = 'Số dư không đủ';
            die(json_encode($data, JSON_PRETTY_PRINT));   
     }
    
      require_once(__DIR__."/../../../frontend/softcard/providers/providers.php");
       $providers = new softcard($IULA);
        //kiểm tra số dư tại web mẹ
       if($sotien > $providers->getbalance())
       {
            $data =  [];
            $data['status'] = '118';
            $data['message'] = 'Hết hàng';
            die(json_encode($data, JSON_PRETTY_PRINT));   
       }

      // chưa có giỏ thì tạo mới giỏ hàng

         $order_code = "S" . strtoupper(uniqid());
         $id_don_hang  =     $IULA->insert_id("softcards_orders", [
            'user_id'      => $user_id,
            'service_code'      => $service_code,
            'value'         =>  $value,
            'total_value'         =>  $total_value,
            'name'         =>  $namethe,
            'discount'         =>  $discount,
            'qty'         => $qty,
            'status'         => 'none',
            'price'         => $price,
            'method' => 'API',
            'total_price'         => $total_price,
            'id_items'         => $id_items,
            'order_code'         => $order_code
        ]); 
      
         $softcard_order = $IULA->get_row("SELECT * FROM `softcards_orders` WHERE  `status` = 'none' AND `user_id` =  ".$user_id." AND `id` =  ".$id_don_hang."");   
        if(!$softcard_order) 
        {
            $data =  [];
            $data['status'] = '107';
            $data['message'] = 'Lỗi tạo đơn hàng vui lòng báo kỹ thuật';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       
        // TIẾN HÀNH TRỪ TIỀN 
        require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($IULA);
        $isMoney = $w_helper->RemoveCredits($getUser['id'], abs($total_price), "Mua thẻ: ".$softcard_order['order_code'] ."", $softcard_order['order_code'] ,0,  "softcard", 0);
        if($isMoney)
        {
            if (getRowRealtime("users", $getUser['id'], "money") < 0) 
            {
            $data =  [];
            $data['status'] = '121';
            $data['message'] = 'Lỗi tạo đơn hàng, SỐ DƯ KHÔNG ĐỦ ';
            die(json_encode($data, JSON_PRETTY_PRINT));
           }
           
            $IULA->insert("logs", [
                'user_id'       => $getUser['id'],
                'createdate'    => gettime(),
                'device'        =>  $_SERVER['HTTP_USER_AGENT'],
                'ip'            => myip(),
                'action'        => 'Mua thẻ cào qua API '.$softcard_order['order_code'],
            ]);
        //TIẾN HÀNH MUA THẺ   
        $result = $providers->buycard($softcard_order);  
         // TRUE THÀNH CÔNG
        if($result)
        {
        //GET THẺ 
       $query = "SELECT name, serial, code, expire FROM softcard_purchased WHERE order_code = '".$softcard_order['order_code']."' ";
       $result = $IULA->query($query);
       $datacards = array();
       if ($result->num_rows > 0) {
       while ($row = $result->fetch_assoc()) {
        $datacards[] = $row;
        }
        }
            //trả thẻ cho api
            $data =  [];
            $data['status'] = '1';
            $data['message'] = 'Mua the thanh cong';
            $data['data']['cards'] = $datacards;
            $data['data']['time'] = gettime() ;
            $data['data']['request_id'] =$request_id;
            $data['data']['order_code'] =$order_code;
            $data['data']['total_price'] =$total_price;
            die(json_encode($data, JSON_PRETTY_PRINT));       
        }else{
         $data =  [];
            $data['status'] = '2';
            $data['message'] = 'Thanh toan thanh cong. Lay the that bai, vui long redownload sau it phut';
            $data['data']['cards'] = $result['data']['cards'] ?? false;
            $data['data']['time'] = gettime() ;
            $data['data']['request_id'] = $request_id;
            $data['data']['order_code'] = $order_code ??  false;
            $data['data']['total_price'] =$total_price ??  false;
            die(json_encode($data, JSON_PRETTY_PRINT));       
        }
            $data =  [];
            $data['status'] = '120';
            $data['message'] = 'Loi Exception';
            die(json_encode($data, JSON_PRETTY_PRINT));   
        }
       }
   }
   
   
   
   
   
   
   
   
   //  GET SỐ DƯ
   if(isset($postData['partner_id']) && isset($postData['command']) && isset($postData['wallet_number']) && isset($postData['sign']))
   {
        $partner_id = xss($postData['partner_id']); 
        $wallet_number = xss($postData['wallet_number']);
        $sign = xss($postData['sign']);
        $command = xss($postData['command']);  
        
     if($command == 'getbalance')
   {
        $merchants = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' ");
        if(!$merchants)
        {
            $data =  [];
            $data['status'] = '108';
            $data['message'] = 'Api key không hợp lệ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        if($merchants['status'] !=  '1')
        {
            $data =  [];
            $data['status'] = '115';
            $data['message'] = 'Api key chưa được bật';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       

        if($merchants['checksign'] == '1')
        {
         $checksign = md5($merchants['partner_key'].$merchants['partner_id'].$command);
          if($checksign  !=  $sign)
        {
            $data =  [];
            $data['status'] = '116';
            $data['message'] = 'Chữ ký không hợp lệ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       }
         // check use còn hoạt động không 
         $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$merchants['user_id']."' ");
         if($getUser['status'] != 0)
         {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Tài khoản bị khóa';
            die(json_encode($data, JSON_PRETTY_PRINT));
         }
         if($getUser['status_wallets'] != 0)
         {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Địa chỉ ví bị khóa';
            die(json_encode($data, JSON_PRETTY_PRINT));
         }
         //TRẢ SỐ DƯ:
            $data =  [];
            $data['balance'] = getRowRealtime("users", $getUser['id'], "money");
            $data['message'] = 'Thành công';
            die(json_encode($data, JSON_PRETTY_PRINT));
   }  
            $data =  [];
            $data['balance'] = 0;
            $data['message'] = 'Thành công';
            die(json_encode($data, JSON_PRETTY_PRINT));
   }