<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");

    $IULA= new IULA();
    $teleHelp = new TelegramHelper($IULA);
     if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $number_wallets = xss($_POST['number_wallets']);
        $module = xss($_POST['module']);
        $callback_type = xss($_POST['callback_type']);
        $ips = xss($_POST['ips']);
        $callback= xss($_POST['callback']);
         if(empty($token)) 
         {
        use_msg_error("Bạn chưa đăng nhập");
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
        use_msg_error("Bạn chưa đăng nhập");
        }
        if(empty($number_wallets) || empty($module) || empty($callback_type))
        {
            msg_cute_error("Vui lòng điền đầy đủ thông tin !");
        }
      
            
        if($IULA->num_rows(" SELECT * FROM `merchants` WHERE `user_id` = '". $getUser['id']."' ") > 30)
        {
            msg_cute_error('Spam tạo api');
        }  
        if ($module == 'Charging') {
         $status = '1';
        } else {
         $status = '0';
        }
        $partner_key  =  md5(time(). $getUser['number_wallets']) ;
                 $IULA->insert("merchants", [
                'user_id'          => $getUser['id'],
                'name'      => 'API',
                'status'      => $status,
                'partner_id'      => rand(10000000000, 0),
                'partner_key'        => $partner_key,
                'wallet_num'    => $number_wallets, 
                'ips'   => $ips,
                'callback'      => $callback, 
                'callback_type'      => $callback_type,
                'callback_post_type'     => 'Json',
                'checksign'        => '1',
                'module'        => $module
            ]);
          
          
                     //GỬI THÔNG BÁO ĐẾN ADMIN
         
                     $content  = "Có Api Mới Cần Active\n";
                     $content .= "Mã khách hàng: ".$getUser['id']."\n";
                     $content .= "Url callback ".($callback ?? '')." \n";
                     $content .= "Module: ".$module." \n";
                     $content .= "Api đổi thẻ hệ thống tự động bật cho khách, api mua thẻ sẽ cần Active thủ công \n";
                     $content .= "Api mua thẻ admin nên xác nhận với khách trước khi active \n";

                     $teleHelp->sendMessage($content);
                     
                     
         link_msg_nencer_scr('Tạo thành công api mới, báo admin để kích hoạt nếu cần', BASE_URL('merchant/view/'.base64_encode(base64_encode($partner_key))), 200);
     }