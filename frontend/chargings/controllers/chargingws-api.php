<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
    
    function message($status)
    {
    if ($status == 1) {
        $err = "VALID_CARD";
    } elseif ($status == 2) {
        $err = "CARD_WRONG_VALUE";
    } elseif ($status == 3) {
        $err = "Thẻ Sai Hoặc Đã Sử Dụng, Hệ Thống Từ Chối Nạp";
    } elseif ($status == 4) {
        $err = "Hệ Thống Bảo Trì";
    } else {
        $err = "Gửi Thẻ Thành Công , Vui Lòng Chờ Duyệt";
        return $err;
    }
    return $err;
   }
   
    $IULA= new IULA();

    // check bảo trì web
  if(empty($IULA->site('partner_key_doithe')) || empty($IULA->site('partner_id_doithe')))
         {
             $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Website đang bảo trì';
            die(json_encode($data, JSON_PRETTY_PRINT)); 
         }
     if($IULA->site('status_doithe')  !=  'ON' )
         {
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Website đang bảo trì';
            die(json_encode($data, JSON_PRETTY_PRINT));
         }     
     if($IULA->site('status') == 'OFF')
       {
            $data =  [];
            $data['status'] = '4';
            $data['message'] = 'Website đang bảo trì';
            die(json_encode($data, JSON_PRETTY_PRINT));
       }  
         
         
         
    $postData = json_decode(file_get_contents('php://input'), true);
    // lấy du lieu the gui len
   if(isset($_GET['telco']) && isset($_GET['code']) && isset($_GET['serial']) && isset($_GET['amount']) && isset($_GET['request_id']) && isset($_GET['partner_id']) && isset($_GET['sign']) && isset($_GET['command']))
   {
        $telco = strtoupper(xss($_GET['telco']));  // loại thẻ
        $code = xss($_GET['code']);// mã the 
        $serial = xss($_GET['serial']);  // seri
        $post_value = xss($_GET['amount']);  // menh gia 
        $request_id = xss($_GET['request_id']);// mã đơn của khách đẩy lên 
        $partner_id = xss($_GET['partner_id']);  // id 
        $sign = xss($_GET['sign']);// chữ kí md5(partner_key + code + serial)
        $command = xss($_GET['command']);  // hành động
   }
   elseif(isset($_GET['loaithe']) && isset($_GET['mathe']) && isset($_GET['serithe']) && isset($_GET['menhgia']) && isset($_GET['request_id']) && isset($_GET['partner_id']) && isset($_GET['sign']) && isset($_GET['command']))
   {
        $telco = strtoupper(xss($_GET['loaithe']));  // loại thẻ
        $code = xss($_GET['mathe']);// mã the 
        $serial = xss($_GET['serithe']);  // seri
        $post_value = xss($_GET['menhgia']);  // menh gia 
        $request_id = xss($_GET['request_id']);// mã đơn của khách đẩy lên 
        $partner_id = xss($_GET['partner_id']);  // id 
        $sign = xss($_GET['sign']);// chữ kí md5(partner_key + code + serial)
        $command = xss($_GET['command']);  // hành động
   }
   elseif(isset($_POST['telco']) && isset($_POST['code']) && isset($_POST['serial']) && isset($_POST['amount']) && isset($_POST['request_id']) && isset($_POST['partner_id']) && isset($_POST['sign']) && isset($_POST['command']))
   {
        $telco = strtoupper(xss($_POST['telco']));  // loại thẻ
        $code = xss($_POST['code']);// mã the 
        $serial = xss($_POST['serial']);  // seri
        $post_value = xss($_POST['amount']);  // menh gia 
        $request_id = xss($_POST['request_id']);// mã đơn của khách đẩy lên 
        $partner_id = xss($_POST['partner_id']);  // id 
        $sign = xss($_POST['sign']);// chữ kí md5(partner_key + code + serial)
        $command = xss($_POST['command']);  // hành động
   }
   elseif(isset($postData['telco']) && isset($postData['code']) && isset($postData['serial']) && isset($postData['amount']) && isset($postData['request_id']) && isset($postData['partner_id']) && isset($postData['sign']) && isset($postData['command']))
   {
        $telco = strtoupper(xss($postData['telco']));  // loại thẻ
        $code = xss($postData['code']);// mã the 
        $serial = xss($postData['serial']);  // seri
        $post_value = xss($postData['amount']);  // menh gia 
        $request_id = xss($postData['request_id']);// mã đơn của khách đẩy lên 
        $partner_id = xss($postData['partner_id']);  // id 
        $sign = xss($postData['sign']);// chữ kí md5(partner_key + code + serial)
        $command = xss($postData['command']);  // hành động
   }
   else
   {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Dữ liệu không đủ, vui lòng đọc kỹ tài liệu api ';
            die(json_encode($data, JSON_PRETTY_PRINT));
   }
      if($command == 'charging')
     {

        $merchant = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' AND   `module` = 'Charging' ");
        if(!$merchant)
        {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Api key không hợp lệ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        if($merchant['status'] !=  '1')
        {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Api key chưa được bật';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
       
        if($merchant['checksign'] == 1 && !in_array($sign, [md5($merchant['partner_key'] . $code . $command . $partner_id . $request_id . $serial . $telco), md5($merchant['partner_key'] . $code . $serial), md5($merchant['partner_key'] . $code . $serial . $post_value)])) 
        {
           $data =  [];
           $data['status'] = '100';
           $data['message'] = 'Chữ ký không hợp lệ';
           die(json_encode($data, JSON_PRETTY_PRINT));    
        }
         $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$merchant['user_id']."' ");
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
        // check spam
        $time =  time() ;
        $timeketthuc = date('Y-m-d H:i:s', $time) ;
        $time2  = time() - $IULA->site('time_check_spam_card');  
        $timebatdau  =  date('Y-m-d H:i:s', $time2) ;    
        $cardthatbai = $IULA->num_rows("SELECT * FROM `chargings` WHERE `status` = '3' AND `user_id` = ".$getUser['id']." AND `created_at` >= '".$timebatdau."'  AND `created_at` <=  '".$timeketthuc."' " ) ??  0 ;
        $cardxuly =    $IULA->num_rows("SELECT * FROM `chargings` WHERE `status` = '99' AND `user_id` = ".$getUser['id']."" ) ?? 0 ;

        if($cardthatbai >= $IULA->site('anti_card_api_thatbai'))
        {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Bạn có quá nhiều thẻ thất bại, vui lòng chờ';
            
            //THẤT BẠI CHO TẮT LUÔN API
             $IULA->update("merchants", [
            'status' =>  0,
        ], " `partner_id` = '$partner_id' ");
        
            require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
            $teleHelp = new TelegramHelper($IULA);
            $content = "API KEY BỊ KHÓA DO SPAM THẺ SAI \n";
            $content .= "partner_id: ".$partner_id."\n";
            $teleHelp->sendMessage($content); 
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        if($cardxuly >= $IULA->site('anti_card_api_xuly'))
        {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'Bạn có quá nhiều thẻ xử lý, vui lòng chờ';
            die(json_encode($data, JSON_PRETTY_PRINT));
        }    
        
        require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
        $chelper = new ChargingHelper($IULA);
        $datacard["telco"] = $telco;
        $datacard["code"] = $code;
        $datacard["serial"] = $serial;
        $datacard["amount"] = abs($post_value);
        $datacard["request_id"] = $request_id;
        $datacard["partner_id"] = $partner_id;
        $datacard["sign"] = $sign;
        $datacard["ipaddress"] = myip();
        $response = $chelper->insertCharging($datacard, $getUser, "API");
        if ($response && is_array($response) && isset($response["status"])) 
        {
        $charging =  $IULA->get_row("SELECT * FROM `chargings` WHERE `id` = '".$response["id"]."' "); 
        $output["trans_id"] = $charging['id'];
        $output["request_id"] = $charging['request_id'];
        $output["amount"] = $charging['amount'];
        $output["value"] = $charging['real_value'];
        $output["declared_value"] = $charging['post_value'];
        $output["telco"] = $charging['telco'];
        $output["serial"] = $charging['serial'];
        $output["code"] = $charging['code'];
        $output["status"] = $charging['status']; 
        $output["message"] = message($charging['status']);  
        die(json_encode($output, JSON_PRETTY_PRINT));
        } 
        if (is_string($response)) 
        {
        $output["trans_id"] = NULL;
        $output["request_id"] = $datacard["request_id"];
        $output["amount"] = NULL;
        $output["value"] = NULL;
        $output["declared_value"] = $datacard["amount"];
        $output["telco"] = $datacard["telco"];
        $output["serial"] = $datacard["serial"];
        $output["code"] = $datacard['code'];
        $output["status"] = 3; 
        $output["message"] =  $response;  
        die(json_encode($output, JSON_PRETTY_PRINT));
        }
     }
    
     else if($command == 'check')
      {
      $charging =  $IULA->get_row("SELECT * FROM `chargings` WHERE `request_id` = '$request_id' ");      
      if(!$charging) 
      {
            $data =  [];
            $data['status'] = '100';
            $data['message'] = 'CARD_NOT_EXISTED';
            die(json_encode($data, JSON_PRETTY_PRINT));    
      }
        $output["trans_id"] = $charging['id'];
        $output["request_id"] = $charging['request_id'];
        $output["amount"] = $charging['amount'];
        $output["value"] = $charging['real_value'];
        $output["declared_value"] = $charging['post_value'];
        $output["telco"] = $charging['telco'];
        $output["serial"] = $charging['serial'];
        $output["code"] = $charging['code'];
        $output["status"] = $charging['status']; 
        $output["message"] = message($charging['status']);  
        die(json_encode($output, JSON_PRETTY_PRINT));
      }else{
           $data =  [];
            $data['status'] = '100';
            $data['message'] = 'command  không chính xác';
            die(json_encode($data, JSON_PRETTY_PRINT));       
      }
            
            
        echo 'Toy xin chao ban';
        
        
        