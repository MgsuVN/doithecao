<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/config/config.php");
    require_once(__DIR__."/config/function.php");


$tin_nhan_bot = json_decode(file_get_contents('php://input'), true);

$file = @fopen('log_all/messenge_bot.txt', 'a');
if ($file) {
    $data = json_encode($tin_nhan_bot).PHP_EOL;
    fwrite($file, $data);
}
$state = json_decode(file_get_contents('log_all/state.json'), true);

if (isset($tin_nhan_bot['message']))
{
    $message = $tin_nhan_bot['message'];
    $chatId = check_string($message['chat']['id']);
    $noidung = check_string($message['text']);
    $command = check_string($message['entities']['type']); 
    $username_telegram = check_string($message['chat']['username']);
    $type= check_string($message['chat']['type']);
    $mem_new= ($message['new_chat_participant']);
    $bot = new \TelegramBot\Api\BotApi($IULA->site('token_telegram'));
 //   $bot_id = $bot->getMe()->getId();  ID của bot
     
      
     //có use mới tham gia
   if(!empty($mem_new))
    {
        $messageText = ' Chào mừng '.$mem_new['first_name'].' Đã Tham Gia   '; 
       try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
    }
  // CHECK NẾU TIN NHẮN TỪ GROUP GƯI
     if($type != 'private')
    {
     die()  ;
    }
     
   
// CHECK XEM PHẢI BOT CỦA MÌNH GỬI LÊN KHÔNG
      //  try{die($bot->sendMessage($chatId, $bot_id));} catch(\TelegramBot\Api\Exception $e){}

    //RESET    
  if($noidung == '/help' || $noidung == '/start' || $noidung == '/reset') 
  {
        $messageText = "┣➤Hướng dẫn  : Ấn chọn các lệnh dưới đây ⬇️\n ";
        $messageText .= "/start : Bắt đầu \n ";
        $messageText .= "/lien_ket_tai_khoan: Liên kết telegram của bạn với website\n ";
        $messageText .= "/thong_tin_tai_khoan: Xem thông tin tài khoản \n ";
        $messageText .= "/cap_lai_mat_khau_cap_2: Cấp lại mật khẩu cấp 2 \n ";
        $messageText .= "/help: Trợ giúp \n ";
        $messageText .= "/reset : Làm lại \n ";
        $state[$chatId]['request'] = ''; 
        file_put_contents('log_all/state.json', json_encode($state));
        try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
     }
     
     
    if($noidung == '/thong_tin_tai_khoan')
    {
     $row = $IULA->get_row(" SELECT * FROM `users` WHERE `chat_id_telegram` = '$chatId'");
     if(!$row)
     {
        $messageText = "Tài khoản chưa liên kết telegram vui lòng gõ /lien_ket_tai_khoan";
         try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
     }
     if($row['status'] !=  0)
     {
         $messageText = "Tài khoản đang bị khóa";
         try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
     }
         $messageText = "Tài khoản: ".$row['username']."  \n "; 
         $messageText .= "Số ví: ".$row['number_wallets']."  \n "; 
         $messageText .= "Số dư: ".format_cash($row['money'])."  \n "; 
         try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
      }
    
    if($noidung == '/lien_ket_tai_khoan')
    {
        $messageText = "Vui lòng gửi cho tôi token tại mục ".$base_url."lien-ket-telegram";
        $row = $IULA->get_row(" SELECT * FROM `users` WHERE `chat_id_telegram` = '$chatId'");
        if($row)
        {
        $messageText = "Tài khoản của bạn đã liên kết telegram, nếu bạn cần gỡ liên kết, hoặc đổi liên kết vui lòng báo admin";
        try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
        }
        $state[$chatId]['request'] = 'lien_ket_tai_khoan';
        file_put_contents('log_all/state.json', json_encode($state));
        $messageText = "Vui lòng gửi cho tôi token liên kết tele của bạn tại: ".$base_url."lien-ket-telegram";
        try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
    }
    if($noidung == '/cap_lai_mat_khau_cap_2')
    {
        $row = $IULA->get_row(" SELECT * FROM `users` WHERE `chat_id_telegram` = '$chatId'");
        if(!$row)
        {
         $messageText = "Tài khoản chưa liên kết telegram vui lòng gõ /lien_ket_tai_khoan";
         try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
        }
        if($row['status'] !=  0)
        {
         $messageText = "Tài khoản đang bị khóa";
         try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
        }
        $state[$chatId]['request'] = 'cho_xac_nhan_cap_lai_mat_khau_cap_2';
        file_put_contents('log_all/state.json', json_encode($state));
        $messageText = "Vui lòng bấm /xac_nhan_cap_lai_mat_khau_cap_2 để xác nhận";
        try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}

    }

   if(!empty($state[$chatId]['request'])) 
    {
    //XÁC NHẬN CẤP MKC2
    if($state[$chatId]['request'] == 'cho_xac_nhan_cap_lai_mat_khau_cap_2' && $noidung == '/xac_nhan_cap_lai_mat_khau_cap_2' )
    {
        $state[$chatId]['request'] = '';
        file_put_contents('log_all/state.json', json_encode($state));   
    $row = $IULA->get_row(" SELECT * FROM `users` WHERE `chat_id_telegram` = '$chatId'");
    if(!$row)
    {
     $messageText = "Tài khoản chưa liên kết telegram vui lòng gõ /lien_ket_tai_khoan";
     try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
    }
    if($row['status'] !=  0)
       {
     $messageText = "Tài khoản đang bị khóa";
     try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
       } 
        //TẠO MỚI MKC2
        $mkc2_new = random('0123456789ABCDEHK', 6);
        $messageText = "Mật khẩu cấp 2 mới của bạn là:".$mkc2_new ;
        $IULA->update("users", [
            'mkc2' =>  md5($mkc2_new)
        ], " `id` = '".$row['id']."' ");  
        try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){} 
    }
    if($state[$chatId]['request'] == 'lien_ket_tai_khoan')
    {
    $row = $IULA->get_row(" SELECT * FROM `users` WHERE `telegram_token` = '$noidung'");
       if(!$row)
       {
       $messageText = "Api Token không khớp với bất kì tài khoản nào!";
       try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){} 
       }
       if($row['admin'] == 1)
       {
       $messageText = "Tài khoản này không thể liên kết telegarm!";
       try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){} 
       }
       if($row['status'] !=  0)
        {
         $messageText = "Tài khoản đang bị khóa";
        try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}
        }
        
        $state[$chatId]['request'] = '';
        file_put_contents('log_all/state.json', json_encode($state));
        
          $IULA->update("users", [
            'chat_id_telegram' => $chatId,
            'username_telegram' => $username_telegram,
        ], " `id` = '".$row['id']."' ");
        $messageText = "Tài khoản của bạn đã được liên kết thành công \n ";
        $messageText .= "Từ nay các thông báo sẽ được gửi tới telegram của bạn! \n ";
       try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){} 
      }
     }
     
       $messageText = "┣➤ Gõ /help để hiển thị các chức năng  \n "; 
       try{die($bot->sendMessage($chatId, $messageText));} catch(\TelegramBot\Api\Exception $e){}

    
}
