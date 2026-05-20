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
    

      if (time() - $IULA->site('limit_cron_withdrawMomoFaid') < 15)
     {
     die('Limit');
     }
     $IULA->update("options", ['value' => time()], " `name` = 'limit_cron_withdrawMomoFaid' ");
     
     
     //chỉ xư ly lại 1 lan
    $wallet_orders_ruttien	 = $IULA->get_row("SELECT * FROM `wallet_orders_ruttien` WHERE   `status` = 'failed' AND `failed_pay` <= '1'  AND `paygate_code` LIKE '%Momo%' ORDER BY ID ASC LIMIT 1");
    
    $IULA->update("wallet_orders_ruttien", [
     'failed_pay'   => $wallet_orders_ruttien['failed_pay'] + 1,  
       ], " `id` = '".$wallet_orders_ruttien['id']."' ");
     $vendor =  $wallet_orders_ruttien['vendor'] ;
     
try {
    $vendorCodes = [
        'ApiWebme',
        'ApiWeb2m',
        'ApiV3Web2m',
        'ApiSieuthicode',
        'ApiDichvudark'
    ];

    if (in_array($vendor, $vendorCodes)) {
        $paygateStatus = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$wallet_orders_ruttien['paygate_code']."' ")['status'];

        if ($paygateStatus == 1) {
            // Lấy thông tin của nhà cung cấp từ bảng `paygate_vendors`
            $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = '$vendor' ");
            $Token = json_decode($infoProviders['configs'], true)['token'] ?? '';

            // Lấy thông tin của cổng thanh toán từ bảng `paygates`
            $infoPaygates = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$wallet_orders_ruttien['paygate_code']."' ");
            $passwordMomo = json_decode($infoPaygates['configs'], true)['account_password'] ?? '';

            if (!$Token || $Token == '') {
                // Nếu token không tồn tại hoặc rỗng, cập nhật trạng thái đơn hàng và thông báo lỗi
                $IULA->update("wallet_orders_ruttien", [
                    'status'     => 'hold',
                    'message'    => $vendor.' chưa điền token rút tiền không thể đẩy đơn sang web mẹ',
                    'updated_at' => gettime(),
                ], " `id` = '".$wallet_orders_ruttien['id']."' ");
            } else {
                // Kiểm tra số tiền rút tiền và giới hạn rút tự động
                $maxAutoWithdraw = ($vendor == 'ApiWebme') ? $IULA->site('max_rut_auto_atm') : $IULA->site('max_rut_auto_momo');

                if ($wallet_orders_ruttien['net_amount'] <= $maxAutoWithdraw) {
                    // Nếu số tiền rút nhỏ hơn hoặc bằng giới hạn rút tự động, tiến hành chuyển đơn hàng
                    $providerClass = "Api" . str_replace('Api', '', $vendor);
                    require_once(__DIR__."/../../frontend/paygate/providers/$providerClass.php");
                    $W_NCC_help = new $providerClass($IULA);
                    $IULA->update("wallet_orders_ruttien", [
                        'status'      => 'processing',
                        'message'     => 'Đang tiến hành gọi đến nhà cung cấp xử lý rút tiền: '.$vendor,
                        'updated_at'  => gettime(),
                    ], " `id` = '".$wallet_orders_ruttien['id']."' ");

                    if ($vendor == 'ApiWebme') {
                        $W_NCC_help->transferWebme($wallet_orders_ruttien, $Token);
                    } else {
                        $W_NCC_help->transferMomo($wallet_orders_ruttien, $Token, $passwordMomo);
                    }
                } else {
                    // Nếu số tiền rút vượt quá giới hạn rút tự động, cập nhật trạng thái đơn hàng và thông báo lỗi
                    $IULA->update("wallet_orders_ruttien", [
                        'status'     => 'hold',
                        'message'    => 'Số tiền rút vượt quá giới hạn rút tự động',
                        'updated_at' => gettime(),
                    ], " `id` = '".$wallet_orders_ruttien['id']."' ");
                }
            }
        } else {
            $IULA->update("wallet_orders_ruttien", [
                'status'       => 'hold',
                'message'      => $wallet_orders_ruttien['paygate_code'].' Đã bị tắt status - đơn tạm giữ',
                'client_note'  => 'Tạm giữ, vui lòng chờ xử lý lại',
                'updated_at'  => gettime(),
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
        }
    } else {
            $IULA->update("wallet_orders_ruttien", [
                'status'       => 'hold',
                'message'      => 'Ngân hàng chưa được cài cổng thanh toán auto, admin cần xử lý thủ công',
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
    }
} catch (Exception $e) {
    // Nếu xảy ra lỗi, cập nhật trạng thái đơn hàng và ghi nhận thông báo lỗi
    $IULA->update("wallet_orders_ruttien", [
        'status'      => 'hold',
        'message'     => $e->getMessage().'Check kỹ trước khi chuyển lại',
        'updated_at'  => gettime(),
    ], " `id` = '".$wallet_orders_ruttien['id']."' ");
}

    
     echo 'hệ thống tự động xử lý đơn rút momo lỗi';
    
    