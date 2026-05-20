<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../config/config.php");
    require_once(__DIR__."/../../config/function.php");
    require_once(__DIR__."/../../frontend/chargings/providers/providers.php");
      $IULA = new IULA();
      
        
    if (isset($_GET['pass_cron'])) {
    // Tiếp tục xử lý nếu 'pass_cron' tồn tại trong mảng $_GET
    if ($IULA->site('pass_cron') != $_GET['pass_cron']) {
        die('Mật khẩu cron không đúng');
    }
   } else {
    die('Pass cron không đúng');
  }
    if (time() - $IULA->site('limit_cron_laitudong') < 1)
     {
     die('Limit cron');
     }
     $IULA->update("options", ['value' => time()], " `name` = 'limit_cron_laitudong' ");
     
     
      $charging = new charging($IULA);
      $result = $charging->getfee();
      if($result)
     {
    foreach ($result as $getcard) {
      foreach ($IULA->get_list("SELECT * FROM `chiet_khau`") as $listcard) 
         {
             
             //con vớt thẻ vnmb
             $getcardtelco = $getcard['telco'];
            if($getcard['telco']  =='VNMOBI')
            {
            $getcardtelco = 'VIETNAMOBILE';
           }
           
           
          if($listcard['telco'] ==   $getcardtelco && $listcard['value'] == $getcard['value'])
              {
          $laitudong1 = 0;
          $laitudong2 = 0;
          $laitudong3 = 0;
          $laitudong4 = 0;
          $ckwebme  = xss($getcard['fees']);
        if($IULA->site('status_cron_ck_nhom_1') == 'ON')
         {
          $laitudong1 =   floatval($listcard['lai_nhom_ck_1']);
         $IULA->update("chiet_khau", [
            'nhom_ck_1'      => $ckwebme + $laitudong1,
        ], " `telco` = '".xss($getcardtelco)."'  AND `value` = '".xss($getcard['value'])."' ");     
        }
        
        
        
        if($IULA->site('status_cron_ck_nhom_2') == 'ON')
         {
        $laitudong2 =   floatval($listcard['lai_nhom_ck_2']);
        
         $IULA->update("chiet_khau", [
            'nhom_ck_2'      => $ckwebme + $laitudong2,
        ], " `telco` = '".xss($getcardtelco)."'  AND `value` = '".xss($getcard['value'])."' ");     
        }
        
        if($IULA->site('status_cron_ck_nhom_3') == 'ON')
         {
         $laitudong3 =   floatval($listcard['lai_nhom_ck_3']);    
         $IULA->update("chiet_khau", [
            'nhom_ck_3'    => $ckwebme + $laitudong3,
        ], " `telco` = '".xss($getcardtelco)."'  AND `value` = '".xss($getcard['value'])."' ");     
        }
         if($IULA->site('status_cron_ck_nhom_4') == 'ON')
         {
         $laitudong4 =   floatval($listcard['lai_nhom_ck_4']);    
         $IULA->update("chiet_khau", [
            'nhom_ck_4'    => $ckwebme + $laitudong4,
        ], " `telco` = '".xss($getcardtelco)."'  AND `value` = '".xss($getcard['value'])."' ");     
        }
        }  
       }
    }
}

echo 'hệ thống đã cập nhật chiết khấu mới từ web mẹ';


?>