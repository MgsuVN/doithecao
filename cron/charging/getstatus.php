<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../config/config.php");
    require_once(__DIR__."/../../config/function.php");
    require_once(__DIR__."/../../frontend/chargings/providers/providers.php");
    require_once(__DIR__."/../../frontend/chargings/helpers/charginghelper.php");
    $IULA = new IULA();
 
    if (isset($_GET['pass_cron'])) {
    if ($IULA->site('pass_cron') != $_GET['pass_cron']) {
        die('Mật khẩu cron không đúng');
    }
   } else {
    die('Mật khẩu cron không chính xác');
  }
    
    
    //LẤY CK THẺ TREO 5P
    $chelper = new ChargingHelper($IULA);
    $charging_providers = new charging($IULA);
    $time = time();
    $time2 = $time - 200; // 5 phút
    $timebatdau = date('Y-m-d H:i:s', $time2);
    $_listcharging = $IULA->get_list("SELECT * FROM `chargings` WHERE `status` = '99' AND `created_at` < '".$timebatdau."' order by id asc LIMIT 2");
    foreach ($_listcharging as $charging)
     { 
     if($charging["status"]  != '99')
     {
     continue;
     }
      $result = $charging_providers->getStatus($charging);   
       if($result && isset($result["id"]) && isset($result["status"]))
       {   
        $chelper->xulytheAPI($charging, $result);
       }
     }



     echo 'Hệ thống tự động xử lý thẻ treo quá 5 phút thành công';

?>