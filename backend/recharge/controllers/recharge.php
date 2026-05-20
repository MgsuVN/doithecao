<?php

  $id_recharge = xss($_POST['id_recharge']);
  if($_POST['submit'] == 'LUUTHE')
  {
  $get_order = $IULA->get_row(" SELECT * FROM `rechargews_order` WHERE `id` = '$id_recharge'  ");
   if(!$get_order)
   {  
   use_msg_error_link("Không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);   
 
   }
   if($get_order['status'] == 'none')
  {  
   use_msg_error_link("Đơn nháp không thể chỉnh !", $_SERVER['HTTP_REFERER'], 1500);    
  }
  
   $IULA->update('rechargews_order', [
        'client_note'            => xss($_POST['client_note']),
        'updated_at'    => gettime()
    ], " `id` = '$id_recharge' ");
 
   use_msg_success_link("Lưu ghi chú thành công !", $_SERVER['HTTP_REFERER'], 1500);    
  }
  
  
   if($_POST['submit'] == 'EPHOANTHANH')
  {
  $get_order = $IULA->get_row(" SELECT * FROM `rechargews_order` WHERE `id` = '$id_recharge'  ");
   if(!$get_order)
  {  
   use_msg_error_link("Không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($get_order['status'] == 'none')
  {  
   use_msg_error_link("Đơn nháp không thể chỉnh !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($get_order['status'] == 'completed' )
  {  
   use_msg_error_link("Đơn hàng không thể chỉnh vì đã hoàn thành!", $_SERVER['HTTP_REFERER'], 1500);    
  }
   $IULA->update('rechargews_order', [
        'status'            => 'completed',
        'updated_at'    => gettime()
    ], " `id` = '$id_recharge' ");
   use_msg_success_link("Lưu thành công !", $_SERVER['HTTP_REFERER'], 1500);    
  }
  
  
   if($_POST['submit'] == 'huyvakhonghoan')
  {
  $get_order = $IULA->get_row(" SELECT * FROM `rechargews_order` WHERE `id` = '$id_recharge'  ");
   if(!$get_order)
  {  
   use_msg_error_link("Không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($get_order['status'] == 'none')
  {  
   use_msg_error_link("Đơn nháp không thể chỉnh !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($get_order['status'] == 'canceled' )
  {  
   use_msg_error_link("Đơn hàng không thể chỉnh vì đã hủy!", $_SERVER['HTTP_REFERER'], 1500);    
  }
   $IULA->update('rechargews_order', [
        'status'            => 'canceled',
        'updated_at'    => gettime()
    ], " `id` = '$id_recharge' ");
   use_msg_success_link("Lưu thành công !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($_POST['submit'] == 'huyvahoantien')
  {
  $get_order = $IULA->get_row(" SELECT * FROM `rechargews_order` WHERE `id` = '$id_recharge'  ");
   if(!$get_order)
  {  
   use_msg_error_link("Không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
   if($get_order['status'] == 'none')
  {  
   use_msg_error_link("Đơn nháp không thể chỉnh !", $_SERVER['HTTP_REFERER'], 1500);    
  }
  
   $IULA->update('rechargews_order', [
        'status'            => 'canceled',
        'updated_at'    => gettime()
    ], " `id` = '$id_recharge' ");
  
      require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
      $w_helper = new WalletHelper($IULA);
      $response = $w_helper->RefundCredits($get_order['user_id'], abs($get_order['price_after']), "Restore:" .$get_order['order_code'] , $get_order['order_code'], 0,  "deposit", 0);
      if($response)
        {
      use_msg_success_link("Hoàn tiền thành công !", $_SERVER['HTTP_REFERER'], 1500);    
        }
         if($response ==  false)
        {
      use_msg_error_link(" Hoàn tiền thất bại, có thể đã tồn tại  !", $_SERVER['HTTP_REFERER'], 1500);    
        }
  }
   if($_POST['submit'] == 'xoadon')
  {
    $IULA->remove("rechargews_order", " `id` = '$id_recharge' ");
    use_msg_error_link("Đã xóa đơn hàng này!", $_SERVER['HTTP_REFERER'], 1500);    

  }
  if($_POST['submit'] == 'LAYLAITHE')
  {
    use_msg_error_link("Chưa hỗ trợ tính năng này!", $_SERVER['HTTP_REFERER'], 1500);    

  }
   if($_POST['submit'] == 'taomoivahoanthanh')
  {
     $IULA->update('rechargews_order', [
        'status'            => 'completed',
        'updated_at'    => gettime()
    ], " `id` = '$id_recharge' ");
   use_msg_success_link("Đã hoàn thành đơn hàng !", $_SERVER['HTTP_REFERER'], 1500);  

  }
  
  
  
  