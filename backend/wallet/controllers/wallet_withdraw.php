<?php

  $id_withdraw = xss($_POST['id_withdraw']);
  //xử lý hoàn thành đơn hàng
  if($_POST['submit'] == 'COMPLETE')
  {
  $get_wallet = $IULA->get_row(" SELECT * FROM `wallet_orders_ruttien` WHERE `id` = '$id_withdraw'  ");
  if(!$get_wallet)
  {
   use_msg_error_link("Đơn hàng không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_wallet['status'] ==  'completed')  
  {
  use_msg_error_link("Đơn hàng đã hoàn thành!", $_SERVER['HTTP_REFERER'], 1500);
  }
    $IULA->update('wallet_orders_ruttien', [
        'status'            => 'completed',
        'updated_at'    => gettime()
    ], " `id` = '$id_withdraw' ");    
     use_msg_success_link("Đã hoàn thành đơn hàng !", $_SERVER['HTTP_REFERER'], 1500);    
  }
  
  
   if($_POST['submit'] == 'CHUYENLAI')
  {
  $get_wallet = $IULA->get_row(" SELECT * FROM `wallet_orders_ruttien` WHERE `id` = '$id_withdraw'  ");
  if(!$get_wallet)
  {
   use_msg_error_link("Đơn hàng không tồn tại hoặc không ở trạng thái chờ!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_wallet['status'] ==  'completed')  
  {
  use_msg_error_link("Đơn hàng đã hoàn thành!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if($get_wallet['status'] !=  'failed' &&  $get_wallet['status'] !=  'hold')  
  {
  use_msg_error_link("Đơn hàng không thể chuyển lại lúc này!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if($get_wallet['failed_pay'] ==  '0' &&  $get_wallet['status'] ==  'failed')  
  {
  use_msg_error_link("Đơn hàng này đang ở trạng thái chờ chuyển lại !", $_SERVER['HTTP_REFERER'], 1500);
  }
  if($get_wallet['vendor'] ==  '' ||  $get_wallet['vendor'] ==  null)  
  {
  use_msg_error_link("Đơn hàng này chưa được set cổng thanh toán api không thể chuyển lại!", $_SERVER['HTTP_REFERER'], 1500);
  }

    $IULA->update('wallet_orders_ruttien', [
        'status'            => 'failed',
        'failed_pay'            => '0',
        'message'            => 'Admin bấm chuyển lại đơn lỗi, vui lòng chờ hệ thống xử lý lại tự động',
        'updated_at'    => gettime()
    ], " `id` = '$id_withdraw' ");    
     use_msg_success_link("Đơn hàng được xếp lịch chờ xử lý lại !", $_SERVER['HTTP_REFERER'], 1500);    
  }


//xử lý hủy đơn và hoàn tiền
  if($_POST['submit'] == 'CANCELREFUND')
  {
  $get_wallet = $IULA->get_row(" SELECT * FROM `wallet_orders_ruttien` WHERE `id` = '$id_withdraw' AND   `status` != 'completed'  ");
  if(!$get_wallet)
  {
   use_msg_error_link("Đơn hàng không tồn tại hoặc không thể hoàn tiền!", $_SERVER['HTTP_REFERER'], 1500);    
  }
  if($get_wallet['status'] ==  'none')  
  {
  use_msg_error_link("Không thể hoàn tiền đơn hàng này!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if($get_wallet['status'] ==  'canceled')  
  {
  use_msg_error_link("Không thể hoàn tiền đơn hàng này!", $_SERVER['HTTP_REFERER'], 1500);
  }
  if($get_wallet['status'] ==  'processing')  
  {
  use_msg_error_link("Web mẹ xử lý không thể hoàn tiền!", $_SERVER['HTTP_REFERER'], 1500);
  }
   $IULA->update('wallet_orders_ruttien', [
        'status'            => 'canceled',
        'updated_at'    => gettime()
    ], " `id` = '$id_withdraw' ");  
    
    require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");   
    $w_helper = new WalletHelper($IULA);
    $result =  $w_helper->RefundCredits($get_wallet['user_id'], abs($get_wallet['pay_amount']), 'Refund_'.$get_wallet['order_code'] , $get_wallet['order_code'], 0,  "deposit");
    if($result)
    { 
    use_msg_success_link("Đã hủy đơn hàng, khách được hoàn tiền!", $_SERVER['HTTP_REFERER'], 1500);   
   }
  }
  
    //XÓA THẺ
  if($_POST['submit'] == 'CANCEL')
  {
  $get_wallet = $IULA->get_row(" SELECT * FROM `wallet_orders_ruttien` WHERE `id` = '$id_withdraw' ");
  if(!$get_wallet)
  {
   use_msg_error_link("Đơn không tồn tại !", $_SERVER['HTTP_REFERER'], 1500);    
  }
   $IULA->update('wallet_orders_ruttien', [
        'status'            => 'canceled',
        'updated_at'    => gettime()
    ], " `id` = '$id_withdraw' ");  
   use_msg_success_link("Đã hủy đơn hàng và không hoàn tiền !", $_SERVER['HTTP_REFERER'], 1500);    
   }
   
  
  
  
  