<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../config/config.php");
    require_once(__DIR__."/../../config/function.php");
    function check_status_ApiWebme($status, $mess)
   {
    $messages = [
        '1' => 'Thành công đẩy đơn rút qua NCC ApiWebme',
        '2' => 'Không tìm thấy người dùng',
        '3' => 'Dữ liệu không hợp lệ',
        '4' => 'Số tiền không hợp lệ',
        '5' => 'Web mẹ không hỗ trợ ngân hàng này, Hoặc bị sai mã ngân hàng, vui lòng báo súp pót nhé',
        '6' => 'Không tìm thấy vi',
        '7' => 'Số dư tại web mẹ không đủ',
        '8' => 'Hạn mức rút tiền không hợp lệ tại ApiWebme',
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
    $limit_pending = $IULA->site('limit_withdraw') ??  1;
    $limit_allow = $IULA->site('max_rut_auto_atm') ??   5000000;
    $query = "SELECT * FROM `wallet_orders_ruttien` WHERE  `status` = 'pending' AND `net_amount` <= '$limit_allow' AND `paygate_code` LIKE '%Localbank%' ORDER BY ID ASC LIMIT $limit_pending";
    foreach ($IULA->get_list($query) as $withdraw) 
    {
    if($withdraw['status'] != 'pending')
    {
    continue;
    }
    $vendor = $withdraw['vendor'];  
    if($IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$withdraw['paygate_code']."' ")['status']  !=  '1')
    {
             $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => $withdraw['paygate_code'].' Đã bị tắt status - đơn tạm giữ' ,  
                'client_note'   => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'   => gettime(),
            ], " `id` = '".$withdraw['id']."' ");
             continue;
    }

    if($withdraw['vendor']  ==  'ApiWebme')
    {
     $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = '".$withdraw['vendor']."' ");
    $Token = json_decode($infoProviders['configs'], true);
    $Token = $Token['token'] ?? '';

    // XỬ LÝ THIẾU TOKEN
    if (empty($Token))
    {
    $IULA->update("wallet_orders_ruttien", [
        'status'      => 'hold',
        'message'     => $Token,
        'client_note' => 'Tạm giữ, vui lòng chờ xử lý lại',
        'updated_at'  => gettime(),
    ], " `id` = '".$withdraw['id']."' ");
    continue;
    }

     
     
     require_once(__DIR__."/../../frontend/paygate/providers/ApiWebme.php");
     $ApiWebme_help = new ApiWebme($IULA);
     $result = $ApiWebme_help->transferWebme($Token, $withdraw['paygate_code'], $withdraw['account_num'], $withdraw['account_name'], floatval($withdraw['net_amount']), $withdraw['description']);
     if($result['status'] == 1)
     { 
             //UPDATE processing
              $IULA->update("wallet_orders_ruttien", [
                'status'  => 'processing', 
                'message'   => check_status_ApiWebme($result['status'], $result['message'] ??  'Lỗi không xác định'), 
                'client_note'   => 'Đang chuyển tiền',
                'payment_trans_id'   => $result['data']['order_code'] ?? '',
                'updated_at'   => gettime(),
                'log'   => json_encode($result ?? '')
            ], " `id` = '".$withdraw['id']."' ");   
              continue;
     }else {
           $IULA->update("wallet_orders_ruttien", [
                'status'  => 'hold', 
                'message'   => check_status_ApiWebme($result['status'], $result['message'] ??  'Lỗi không xác định'), 
                'client_note'   => 'Chuyển tiền thất bại, vui lòng chờ duyệt lại',
                'payment_trans_id'   => $result['data']['order_code'] ?? '',
                'updated_at'   => gettime(),
                'log'   => json_encode($result ?? '')
            ], " `id` = '".$withdraw['id']."' ");   
           continue;
        }
    }
    
    }
    
    
    