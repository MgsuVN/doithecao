<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../config/config.php");
    require_once(__DIR__."/../../config/function.php");

    $IULA= new IULA();
    /*
    if (isset($_GET['pass_cron'])) {
    // Tiếp tục xử lý nếu 'pass_cron' tồn tại trong mảng $_GET
    if ($IULA->site('pass_cron') != $_GET['pass_cron']) {
        die('Mật khẩu cron không đúng');
    }
   } else {
    die('Đéo cho cron');
  }
  */
  
    foreach($IULA->get_list("SELECT * FROM `wallet_orders_ruttien` WHERE `status` = 'processing' AND `vendor` = 'ApiWebme' limit 10") as $withdraw)
     {
    if($withdraw['status'] != 'processing')
    {
    continue;
    }
    
    ///GET NCC ĐỂ LẤY TOKEN RÚT TIỀN ATM
     $infoProviders = $IULA->get_row("SELECT * FROM `paygate_vendors` WHERE `code` = '".$withdraw['vendor']."' ");
     $Token = json_decode($infoProviders['configs'] ?? '', true);
     $Token = $Token['token'];
     require_once(__DIR__."/../../frontend/paygate/providers/ApiWebme.php");
     $ApiWebme_help = new ApiWebme($IULA);
     $result =  $ApiWebme_help->historyWebme($Token, $withdraw['payment_trans_id']) ;
     
      if($result['status'] == 1)
       {
       if($result['data']['status'] == 'completed')
        {   
               $IULA->update("wallet_orders_ruttien", [
              'status' => 'completed',
              'message' => 'Chuyển tiền thành công',
              'client_note' => 'Chuyển tiền thành công',
              'updated_at' => gettime(),
          ], "`id` = '".$withdraw['id']."' ");
           continue;
       }
         else if( $result['data']['status'] == 'canceled' )
        {
          $isupdate =   $IULA->update("wallet_orders_ruttien", [
              'status' => 'canceled',
              'message' => 'Hủy hoàn tự động do web mẹ đã hủy, có thể do sai stk hoặc ngân hàng nhận bảo trì, hoặc do hạn mức nếu là momo',
              'client_note' => 'Đơn rút bị hủy, có thể do sai stk, ngân hàng nhận bảo trì, hoặc do hạn mức(nếu là momo)... vui lòng báo admin hoặc kiểm tra thông tin và rút lại sau',
              'updated_at' => gettime(),
          ], "`id` = '".$withdraw['id']."' ");
          if($isupdate)
         {
          // tiến hành refun 
        require_once(__DIR__."/../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($IULA);
        $order_code = $withdraw['order_code'];
        $response = $w_helper->RefundCredits($withdraw['user_id'], abs($withdraw['pay_amount']), "Hoàn tiền đơn rút: ".$order_code, $order_code, "0",  "deposit");
         }
          exit();
        }
        }
        }
         
     echo 'hệ thống tự động check trạng thái đơn';
     
     
     
     
     
     
     
     
     