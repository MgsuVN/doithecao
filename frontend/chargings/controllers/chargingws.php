<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();
    if(empty($IULA->site('partner_key_doithe')) || empty($IULA->site('partner_id_doithe')))
         {
           die ( msg_napthe_err("Admin chưa điền thông tin kết nối api") );    
         }
     if($IULA->site('status_doithe')  !=  'ON' )
         {
           die ( msg_napthe_err("Admin đã bảo trì đổi thẻ") );    
         }     
     if($IULA->site('status') == 'OFF')
       {
        die ( msg_napthe_err("Hệ thống bảo trì") );    
       }  
   $token = xss($_POST['token']);
   $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
   if(!$getUser) 
   {
        die ( msg_napthe_err("Bạn cần đăng nhập để sử dụng dịch vụ!") );    

   }
   $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
   if($getUser['status'] != 0) 
    {
      die( msg_napthe_err("Tài khoản của bạn đang bị khóa, liên hệ quản trị viên"));    
    }
    // check spam
        $time =  time() ;
        $timeketthuc = date('Y-m-d H:i:s', $time) ;
        $time2  = time() - $IULA->site('time_check_spam_card');  
        $timebatdau  =  date('Y-m-d H:i:s', $time2) ;    
        $cardthatbai = $IULA->num_rows("SELECT * FROM `chargings` WHERE `status` = '3' AND `user_id` = ".$getUser['id']." AND `created_at` >= '".$timebatdau."'  AND `created_at` <=  '".$timeketthuc."' " ) ??  0 ;
        $cardxuly =    $IULA->num_rows("SELECT * FROM `chargings` WHERE `status` = '99' AND `user_id` = ".$getUser['id']." AND `created_at` >= '".$timebatdau."'  AND `created_at` <=  '".$timeketthuc."' " ) ?? 0 ;
        if($cardthatbai >= $IULA->site('anti_card_web_thatbai'))
        {
          die ( msg_napthe_err("Bạn có quá nhiều thẻ thất bại, vui lòng chờ vài phút sau đó thử lại"));
        }
        if($cardxuly >= $IULA->site('anti_card_web_xuly'))
        {
          die ( msg_napthe_err("Bạn có quá nhiều thẻ xử lý, vui lòng chờ vài phút sau đó thử lại"));
        }  
        
        
        
         require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
         $chelper = new ChargingHelper($IULA);
         //GỌI ĐẾN SAVE CARD 
         $i = 1;
         foreach($_POST['data'] as $data)
         {
        $telco = ($data['telco']);
        $post_value = ($data['amount']);
        $serial = ($data['serial']);
        $code = ($data['code']);
        if(empty($telco))
        {
             echo msg_napthe_err("Thẻ Số <b>".$i++."</b> Vui lòng chọn loại thẻ");
               continue;
            
        }
        if(empty($code))
        {
             echo msg_napthe_err("Thẻ Số <b>".$i++."</b> Vui lòng nhập mã thẻ");
               continue;
            
        }
        if(empty($serial))
        {
             echo msg_napthe_err("Thẻ Số <b>".$i++."</b> Vui lòng nhập seri thẻ");
               continue;
            
        }
        if(empty($post_value))
        {
             echo msg_napthe_err("Thẻ Số <b>".$i++."</b> Vui lòng chọn mệnh giá");
               continue;
        }
      
         
         $result = $chelper->insertCharging($data, $getUser, "WEB");
         if (isset($result["status"]))
         {
                    $text_result = NULL;
                    if ($result["status"] == 1) {
                        $text_result = "Thẻ đúng";
                    }
                        if ($result["status"] == 2) {
                            $text_result = "Thẻ sai mệnh giá";
                        }
                            if ($result["status"] == 3) {
                                $text_result = "Thẻ sai hoặc đã sử dụng";
                            }
                                if ($result["status"] == 4) {
                                    $text_result = "Hệ thống tạm bảo trì";
                                }
                                 if ($result["status"] == 99) {
                                    $text_result = "Chờ xử lý";
                                }
           echo  msg_napthe_scr("Thẻ Số <b>".$i++.": $serial</b>  $text_result");
           continue;                     
           } else{
           echo  msg_napthe_err("Thẻ Số <b>".$i++.": $serial</b>  $result");
             continue;      
           }
     
        echo msg_napthe_err("Có lỗi không xác định, vui lòng báo admin !");
        
    }
