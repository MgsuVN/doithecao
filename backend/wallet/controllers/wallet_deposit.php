<?php

  $id_deposit = xss($_POST['id_deposit']);
  //xử lý hoàn thành đơn hàng
  if($_POST['submit'] == 'COMPLETE')
  {
  $get_wallet = $IULA->get_row(" SELECT * FROM `wallet_orders_naptien` WHERE `id` = '$id_deposit' AND   `status` = 'pending'  ");
  if(!$get_wallet)
  {
   use_msg_error_link("Đơn hàng không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_wallet['status'] !=  'pending')  
  {
  use_msg_error_link("Đơn hàng đã hủy hoặc hoàn thành!", $_SERVER['HTTP_REFERER'], 1500);
  }
  //KIỂM TRA LỊCH SỬ XEM CỘNG TIỀN CHƯA 
   if($IULA->get_row(" SELECT * FROM `wallet_history` WHERE `order_code` = '".$get_wallet['order_code']." '   "))
   {
  use_msg_error_link("Mã đơn hàng đã tồn tại ở lịch sử cộng tiền!", $_SERVER['HTTP_REFERER'], 1500);
   }
    $IULA->update('wallet_orders_naptien', [
        'status'            => 'completed',
        'updated_at'    => gettime()
    ], " `id` = '$id_deposit' ");    
    
    require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");   
    $w_helper = new WalletHelper($IULA);
    $result =  $w_helper->AddCredits($get_wallet['user_id'], abs($get_wallet['net_amount']), $get_wallet['description'] ,$get_wallet['order_code'], $get_wallet['fees'],  "deposit");
    if ($result)
    {
     use_msg_success_link("Đã cộng tiền cho khách số tiền". format_cash($get_wallet['net_amount'])."!", $_SERVER['HTTP_REFERER'], 1500);    
    }
    use_msg_error_link("Lỗi không xác định, admin kiểm tra thủ công và cộng số dư cho khách nếu cần", $_SERVER['HTTP_REFERER'], 1500);    
  }


//xử lý hủy đơn
  if($_POST['submit'] == 'CANCEL')
  {
  $get_wallet = $IULA->get_row(" SELECT * FROM `wallet_orders_naptien` WHERE `id` = '$id_deposit' AND   `status` = 'pending'  ");
  if(!$get_wallet)
  {
   use_msg_error_link("Đơn hàng không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_wallet['status'] !=  'pending')  
  {
  use_msg_error_link("Đơn hàng đã hủy hoặc hoàn thành!", $_SERVER['HTTP_REFERER'], 1500);
  }
   $IULA->update('wallet_orders_naptien', [
        'status'            => 'canceled',
        'updated_at'    => gettime()
    ], " `id` = '$id_deposit' ");  
    use_msg_success_link("Đã hủy đơn hàng, khách không được cộng tiền!", $_SERVER['HTTP_REFERER'], 1500);    
  }
    //XÓA THẺ
  if($_POST['submit'] == 'DELETE')
  {
  $get_wallet = $IULA->get_row(" SELECT * FROM `wallet_orders_naptien` WHERE `id` = '$id_deposit' ");
  if(!$get_wallet)
  {
   use_msg_error_link("Đơn không tồn tại !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   $IULA->remove("wallet_orders_naptien", " `id` = '$id_deposit' ");
   use_msg_success_link("Đã xóa thành công !", $_SERVER['HTTP_REFERER'], 1500);    
   }
   
  
  
  
  