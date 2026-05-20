<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../config/config.php");
    require_once(__DIR__."/../../config/function.php");
     function check_status_ApiWebme($status, $mess)
   {
    $messages = [
        '1' => 'Thành công đẩy đơn rút qua webme',
        '2' => 'Không tìm thấy người dùng',
        '3' => 'Dữ liệu không hợp lệ',
        '4' => 'Số tiền không hợp lệ',
        '5' => 'Web mẹ không hỗ trợ ngân hàng này, Hoặc bị sai mã ngân hàng, vui lòng báo súp pót nhé',
        '6' => 'Không tìm thấy vi',
        '7' => 'Số dư tại web mẹ không đủ',
        '8' => 'Hạn mức rút tiền không hợp lệ tại webme',
        '9' => 'Rút tiền không thành công, Loi không xác định, admin vui lòng kiểm tra',
        '10' => 'Lỗi khi tạo đơn hàng rút tiền',
        '11' => 'Ngân hàng này bị tắt tại web mẹ',
        '12' => 'Không hỗ trợ loại tiền này',
        '404' => $mess,
    ];
    if (array_key_exists($status, $messages)) {
        return $messages[$status] .$mess;
    } else {
        return 'Không rõ';
    }
   }

    $IULA= new IULA();
    //LẤY DANH SÁCH ĐƠN RÚT TIỀN CẦN CHECK XỬ LÝ VỀ ATM
    //LẤY SỐ ĐƠN CHO PHÉP XỬ LÝ QUA API Localbank
    $limit_pending = $IULA->site('limit_withdraw') ??  1;
    $limit_allow = $IULA->site('max_rut_auto_momo') ?? 2000000;
    $query = "SELECT * FROM `wallet_orders_ruttien` WHERE  `status` = 'pending' AND `net_amount` <= '$limit_allow' AND `paygate_code` LIKE '%Momo%' ORDER BY ID ASC LIMIT $limit_pending";
    foreach ($IULA->get_list($query) as $withdraw) 
    {
    if($withdraw['status'] != 'pending')
    {
    continue;
    }
    if($IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$withdraw['paygate_code']."' ")['status']  != 1)
    {
             $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => $withdraw['paygate_code'].' Đã bị tắt status - đơn tạm giữ',  
                'client_note'   => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'   => gettime(),
            ], " `id` = '".$withdraw['id']."' ");
    }
     $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = '".$withdraw['vendor']."' ");
     $Token = json_decode($infoProviders['configs'] ?? '', true);
     $Token = $Token['token'] ?? '';
     
     //BÁO THIẾU TOKEN 
     if( empty($Token))
     {
      $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => 'NCC '.$withdraw['vendor'].' thiếu token, đơn không thể chuyển',  
                'client_note'   => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'   => gettime(),
            ], " `id` = '".$withdraw['id']."' ");
             continue;    
     }
     
     
     
     $infoPaygates = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$withdraw['paygate_code']."' ");
     $passwordMomo = json_decode($infoPaygates['configs']  ?? '', true);
     $passwordMomo = $passwordMomo['account_password'] ?? '';
     
     
     
     

    if ($withdraw['vendor'] === 'ApiWeb2m') 
    {
        
    //BÁO THIẾU TOKEN 
     if( empty($passwordMomo))
     {
      $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => 'Vui lòng điền password vào cổng tt momo',  
                'client_note'   => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'   => gettime(),
            ], " `id` = '".$withdraw['id']."' ");
             continue;    
     }    
        
        
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiWeb2m.php");
    $ApiWeb2m_help = new ApiWeb2m($IULA);
    $result = $ApiWeb2m_help->transferMomo($Token, $withdraw['account_num'], floatval($withdraw['net_amount']), $withdraw['description'], $passwordMomo);
    
    $status = 'hold';
    $message = $result['msg'] ?? 'Tạm giữ tiền do chuyển thất bại';
    $client_note = 'Tạm giữ';
    $payment_trans_id = '';
    if ($result['status'] == 200) {
        $status = 'completed';
        $message = $result['msg'] ?? 'Chuyển tiền thành công';
        $client_note = 'Chuyển tiền thành công';
        $payment_trans_id   = $result['transId'] ?? '';
        $IULA->update("paygates", ['balance' => $result['balance'] ?? $infoPaygates['balance']], "`id` = '" . $infoPaygates['id'] . "'");
    }
    
    $IULA->update("wallet_orders_ruttien", [
        'status' => $status,
        'message' => $message,
        'client_note' => $client_note,
        'payment_trans_id'   => $payment_trans_id,
        'updated_at' => gettime(),
        'log' => json_encode($result) ?? $withdraw['log'],
    ], "`id` = '".$withdraw['id']."' ");
  } 
  // ApiV3Web2m
  elseif ($withdraw['vendor'] === 'ApiV3Web2m')
  {
   //BÁO THIẾU TOKEN 
     if( empty($passwordMomo))
     {
      $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => 'Vui lòng điền password vào cổng tt momo',  
                'client_note'   => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'   => gettime(),
            ], " `id` = '".$withdraw['id']."' ");
             continue;    
     }    
     
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiV3Web2m.php");
    $ApiV3Web2m_help = new ApiV3Web2m($IULA);
    $result = $ApiV3Web2m_help->transferMomo($Token, $withdraw['account_num'], floatval($withdraw['net_amount']), $withdraw['description'], $passwordMomo);
    
    $status = 'hold';
    $message = $result['msg'] ?? 'Tạm giữ tiền do chuyển thất bại';
    $client_note = 'Tạm giữ';
    $payment_trans_id = '';
    if ($result['status'] == 200) {
        $status = 'completed';
        $message = $result['msg'] ?? 'Chuyển tiền thành công';
        $client_note = 'Chuyển tiền thành công';
        $IULA->update("paygates", ['balance' => $result['balance'] ?? $infoPaygates['balance']], "`id` = '" . $infoPaygates['id'] . "'");
    }
    
    $IULA->update("wallet_orders_ruttien", [
        'status' => $status,
        'message' => $message,
        'client_note' => $client_note,
        'updated_at' => gettime(),
        'log' => json_encode($result) ?? $withdraw['log'],
        'payment_trans_id'   => $payment_trans_id,
    ], "`id` = '".$withdraw['id']."' ");
  }
  // ApiSieuthicode
  elseif ($withdraw['vendor'] === 'ApiSieuthicode') 
  {
   //BÁO THIẾU TOKEN 
     if( empty($passwordMomo))
     {
      $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => 'Vui lòng điền password vào cổng tt momo',  
                'client_note'   => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'   => gettime(),
            ], " `id` = '".$withdraw['id']."' ");
             continue;    
     }       
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiSieuthicode.php");
    $ApiSieuthicode_help = new ApiSieuthicode($IULA);
    $result = $ApiSieuthicode_help->transferMomo($Token, $withdraw['account_num'], floatval($withdraw['net_amount']), $withdraw['description'], $passwordMomo);
    
    $status = 'hold';
    $message = $result['msg'] ?? 'Tạm giữ tiền do chuyển thất bại';
    $client_note = 'Tạm giữ';
    $payment_trans_id = '';
    if ($result['status'] == 2) {
        $status = 'completed';
        $message = $result['msg'] ?? 'Chuyển tiền thành công';
        $client_note = 'Chuyển tiền thành công';
        $IULA->update("paygates", ['balance' => $result['balance'] ?? $infoPaygates['balance']], "`id` = '" . $infoPaygates['id'] . "'");
    }
    
    $IULA->update("wallet_orders_ruttien", [
        'status' => $status,
        'message' => $message,
        'client_note' => $client_note,
        'updated_at' => gettime(),
        'payment_trans_id'   => $payment_trans_id,
        'log' => json_encode($result) ?? $withdraw['log'],
    ], "`id` = '".$withdraw['id']."' ");
 } 
 //ApiDichvudark
 elseif ($withdraw['vendor'] === 'ApiDichvudark')
 {
     //BÁO THIẾU TOKEN 
     if( empty($passwordMomo))
     {
      $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => 'Vui lòng điền password vào cổng tt momo',  
                'client_note'   => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'   => gettime(),
            ], " `id` = '".$withdraw['id']."' ");
             continue;    
     }    
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiDichvudark.php");
    $ApiDichvudark_help = new ApiDichvudark($IULA);
    $result = $ApiDichvudark_help->transferMomo($Token, $withdraw['account_num'], floatval($withdraw['net_amount']), $withdraw['description'], $passwordMomo);
    
    $status = 'hold';
    $message = $result['msg'] ?? 'Tạm giữ tiền do chuyển thất bại';
    $client_note = 'Tạm giữ';
    $payment_trans_id = '';
    if ($result['status'] == 200) {
        $status = 'completed';
        $message = $result['msg'] ?? 'Chuyển tiền thành công';
        $client_note = 'Chuyển tiền thành công';
        $IULA->update("paygates", ['balance' => $result['balance'] ?? $infoPaygates['balance']], "`id` = '" . $infoPaygates['id'] . "'");
    }
    
    $IULA->update("wallet_orders_ruttien", [
        'status' => $status,
        'message' => $message,
        'client_note' => $client_note,
        'updated_at' => gettime(),
        'payment_trans_id'   => $payment_trans_id,
        'log' => json_encode($result) ?? $withdraw['log'],
    ], "`id` = '".$withdraw['id']."' ");
 }


//Apiweb mẹ
 elseif ($withdraw['vendor'] === 'ApiWebme')
 {
    require_once(__DIR__ . "/../../frontend/paygate/providers/ApiWebme.php");
    $ApiWebme_help = new ApiWebme($IULA);
     $result = $ApiWebme_help->transferWebme($Token, $withdraw['paygate_code'], $withdraw['account_num'], $withdraw['account_name'], floatval($withdraw['net_amount']), $withdraw['description']);
    
    $status = 'hold';
    $message = 'Lỗi';
    $client_note = check_status_ApiWebme($result['status'], $result['message'] ??  'Lỗi không xác định');
    $payment_trans_id = '';
    if ($result['status'] == 1) {
        $status = 'processing';
        $message   = check_status_ApiWebme($result['status'], $result['message'] ??  'Lỗi không xác định');
        $client_note = 'Đang xử lý đơn hàng';
        $payment_trans_id = $result['data']['order_code'] ;
    }
    
    $IULA->update("wallet_orders_ruttien", [
        'status' => $status,
        'message' => $message,
        'client_note' => $client_note,
        'updated_at' => gettime(),
        'payment_trans_id'   => $payment_trans_id,
        'log' => json_encode($result) ?? $withdraw['log'],
    ], "`id` = '".$withdraw['id']."' ");
 }
 
 else 
  {
   $IULA->update("wallet_orders_ruttien", [
        'status' => 'hold',
        'message' => 'Ngân hàng rút không có cổng thanh toán, hệ thống tạm giữ tiền',
        'client_note' => 'Vui lòng chờ admin xử lý  đơn hàng',
        'updated_at' => gettime(),
        'payment_trans_id'   => '',
    ], "`id` = '".$withdraw['id']."' ");  
  }

    
    
    
    
    

    }
    
    
    