<?php

  $id_chargings = xss($_POST['id_chargings']);
  //xử lý thẻ đúng
  if($_POST['submit'] == 'THEDUNG')
  {
  $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings' AND   `status` = '99'  ");
  if(!$get_chargings)
  {
   use_msg_error_link("Thẻ không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_chargings['status'] !=  99)  
  {
  use_msg_error_link("Cần reset lại thẻ để tiếp tục!", $_SERVER['HTTP_REFERER'], 1500);
  }
  
            $provider_result = [];
            $provider_result["value"] = $get_chargings['post_value'];
           // $provider_result["provider_amount"] = 0;
            $provider_result["reset_allow"] = ($_POST['restore']);
    if (isset($get_chargings['post_value']) && $get_chargings['post_value'] == 0)
    {
     if (!isset($_POST['real']) || $_POST['real'] == "" || $_POST['real'] == NULL) 
     {
     use_msg_error_link("Thẻ này không có mệnh giá vui lòng chọn mệnh giá cho thẻ!", $_SERVER['HTTP_REFERER'], 1500);    
     }
    $provider_result["value"] =  xss($_POST['real']);
    }
    require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
    $chelper = new ChargingHelper($IULA);
    $result = $chelper->ACTION_THEDUNG($get_chargings, $provider_result);
    if ($result === 1)
    {
      use_msg_success_link("Đã cộng tiền cho khách!", $_SERVER['HTTP_REFERER'], 1500);    
    }
    if ($result ==  false)
    {
      use_msg_error_link("Thẻ này đã tồn tại lịch sử cộng tiền, vui lòng chọn cộng tiền bất chấp để thanh toán!" , $_SERVER['HTTP_REFERER'], 1500);    
    }
     use_msg_error_link("Lỗi không xác định, admin kiểm tra thủ công và cộng số dư cho khách nếu cần", $_SERVER['HTTP_REFERER'], 1500);    
  }


//xử lý thẻ sai
  if($_POST['submit'] == 'THELOI')
  {
  $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings' AND   `status` = '99'  ");
  if(!$get_chargings)
  {
   use_msg_error_link("Thẻ không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_chargings['status'] !=  99)  
  {
  use_msg_error_link("Cần reset lại thẻ để tiếp tục!", $_SERVER['HTTP_REFERER'], 1500);
  }
    $provider_result = [];
    require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
    $chelper = new ChargingHelper($IULA);
    $result = $chelper->ACTION_THELOI($get_chargings, $provider_result);
    if ($result === 3)
    {
     use_msg_success_link("Thẻ lỗi, khách hàng không được cộng tiền !", $_SERVER['HTTP_REFERER'], 1500);    
    }
    use_msg_error_link("Lỗi không xác định, admin kiểm tra thủ công và cộng số dư cho khách nếu cần", $_SERVER['HTTP_REFERER'], 1500);    
  }
  
  
  //xử lý thẻ sai mệnh giá
  if($_POST['submit'] == 'SAIMENHGIA')
  {
  $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings' AND   `status` = '99'  ");
  if(!$get_chargings)
  {
   use_msg_error_link("Thẻ không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_chargings['status'] !=  99)  
  {
  use_msg_error_link("Cần reset lại thẻ để tiếp tục!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if ($_POST['real'] <= 0)
  {
  use_msg_error_link("Cần chọn mệnh giá thực!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if ($_POST['real'] == $get_chargings['post_value']) 
  {
  use_msg_error_link("mệnh giá thực phải khác mệnh giá khai báo!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if ($get_chargings['post_value'] ==   0) 
  {
  use_msg_error_link("Khách hàng không khai báo mệnh giá thẻ này, không thể xử lý!", $_SERVER['HTTP_REFERER'], 1500);
  }
    $provider_result = [];
    $provider_result["reset_allow"] = xss($_POST['restore']);
    $provider_result["value"] = xss($_POST['real']);
    require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
    $chelper = new ChargingHelper($IULA);
    $result = $chelper->ACTION_SAIMENHGIA($get_chargings, $provider_result);
    if ($result === 2)
    {
     use_msg_success_link("Nạp thành công nhưng sai mệnh giá, khách bị phạt tiền !", $_SERVER['HTTP_REFERER'], 1500);    
    }
    use_msg_error_link("Lỗi không xác định, admin kiểm tra thủ công và cộng số dư cho khách nếu cần", $_SERVER['HTTP_REFERER'], 150000);    
  }
  
  
  
  //xử lý thẻ bỏ qua
  if($_POST['submit'] == 'BOQUA')
  {
  $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings' AND   `status` = '99'  ");
  if(!$get_chargings)
  {
   use_msg_error_link("Thẻ không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_chargings['status'] !=  99)  
  {
  use_msg_error_link("Cần reset lại thẻ để tiếp tục!", $_SERVER['HTTP_REFERER'], 1500);
  }
    $provider_result = [];
    require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
    $chelper = new ChargingHelper($IULA);
    $result = $chelper->ACTION_BOQUA($get_chargings, $provider_result);
    if ($result === 4)
    {
     use_msg_success_link("Thẻ được bỏ qua, khách hàng không được cộng tiền !", $_SERVER['HTTP_REFERER'], 1500);    
    }
    use_msg_error_link("Lỗi không xác định, admin kiểm tra thủ công và cộng số dư cho khách nếu cần", $_SERVER['HTTP_REFERER'], 1500);    
  }    
  
  //xử lý thẻ phục hồi
  if($_POST['submit'] == 'RESET')
  {
  $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings' AND   `status` != '99'  ");
  if(!$get_chargings)
  {
   use_msg_error_link("Thẻ không tồn tại hoặc đã được phục hồi!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_chargings['status'] ==  99)  
  {
  use_msg_error_link("Thẻ đã được phục hồi trước đó!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if($get_chargings['status'] ==  3 || $get_chargings['status'] ==  4)  
  {
       $IULA->update('chargings', [
        'status'            => 99,
        'updated_at'    => gettime()
    ], " `id` = '$id_chargings' ");    
     use_msg_success_link("Đã phục hồi thẻ về trạng thái chờ, số dư khách không thay đổi !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($get_chargings['status'] ==  1 || $get_chargings['status'] ==  2)  
   {  
    // TIẾN HÀNH TRỪ TIỀN 
      require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
      $w_helper = new WalletHelper($IULA);
      $response = $w_helper->RemoveCredits($get_chargings['user_id'], abs($get_chargings['amount']), "Restore:" .$get_chargings['code'] ,$get_chargings['code'] . "|" . $get_chargings['serial'], 0,  "withdraw");
      if($response)
        {
       require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
        $chelper = new ChargingHelper($IULA);
        $user =  $IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$get_chargings['user_id']."' ");
        $info_card = $IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '". $get_chargings['telco']."' AND `value` = '".$get_chargings['post_value']."'  ");
        $fees = $chelper->getFees($info_card, $user);
         $IULA->update('chargings', [
        'status'            => 99,
        'real_value'            => 0,
        'penalty'            => 0,
        'amount'            =>  $get_chargings['post_value'] * (100 - $fees) / 100,
        'fees'            => $fees,
        'updated_at'    => gettime()
      ], " `id` = '$id_chargings' ");    
     use_msg_success_link("Phục hồi thẻ thành công khách hàng bị trừ tiền ". format_cash($get_chargings['amount'])." !", $_SERVER['HTTP_REFERER'], 1500);    
        }
        else {
     use_msg_success_link("Phục hồi thẻ không thành công do không trừ được tiền từ ví khách!", $_SERVER['HTTP_REFERER'], 1500);    
    }
   }
    use_msg_error_link("Lỗi không xác định! ", $_SERVER['HTTP_REFERER'], 1500);    
  }    
  
  
    //XÓA THẺ
  if($_POST['submit'] == 'XOATHE')
  {
  $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings'  ");
  if(!$get_chargings)
  {
   use_msg_error_link("Thẻ không tồn tại !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   $IULA->remove("chargings", " `id` = '$id_chargings' ");
   use_msg_success_link("Đã xóa thẻ thành công !", $_SERVER['HTTP_REFERER'], 1500);    
   }
   
   if($_POST['submit'] == 'GUILAITHE')
   {
   $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings'  ");
   if(!$get_chargings)
   {
   use_msg_error_link("Thẻ không tồn tại !", $_SERVER['HTTP_REFERER'], 1500);    
   }
    require_once(__DIR__."/../../../frontend/chargings/providers/providers.php");
    $charging = new charging($IULA);
    $result = $charging->postcard($get_chargings);
   if($result['admin_note'])
   {
   use_msg_success_link($result['admin_note'], $_SERVER['HTTP_REFERER'], 1500);    
   }
   use_msg_error_link("Lỗi xử lý !", $_SERVER['HTTP_REFERER'], 1500);    
   }
   
   
  if($_POST['submit'] == 'LAYTRANGTHAI')
  {
  $get_chargings = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings'  ");
  if(!$get_chargings)
  {
   use_msg_error_link("Thẻ không tồn tại !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($get_chargings['status'] !=  99)  
  {
  use_msg_error_link("Thẻ đã được xử lý rồi!", $_SERVER['HTTP_REFERER'], 1500);
  }
    require_once(__DIR__."/../../../frontend/chargings/providers/providers.php");
    $doithe = new charging($IULA);
    
    $result = $doithe->getStatus($get_chargings);
    
    if($result && isset($result["id"]) && isset($result["status"]))
    {
        $charging = $IULA->get_row("SELECT * FROM `chargings` WHERE `id` = '".$result["id"]."' AND  `status` = '99'  ");
        require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
        $chelper = new ChargingHelper($IULA);
        $chelper->xulytheAPI($charging, $result);
       use_msg_success_link("Lấy trạng thái thẻ thành công !", $_SERVER['HTTP_REFERER'], 1500);    
    }
  
   use_msg_success_link("Lấy trạng thái thất bại, có thể thẻ vẫn đang xử lý!", $_SERVER['HTTP_REFERER'], 1500);    
   }
   
  
  
  
  