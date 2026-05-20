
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
    //hủy hóa đơn hết hạn
   $IULA->update("wallet_orders_naptien", [
        'status'    => 'canceled'
    ], " `status` = 'pending' AND ".time()." - `created_time` > ".$IULA->site('deposit_expiration')." ");
    
echo 'hệ thống tự động hủy hóa đơn nạp tiền quá hạn';