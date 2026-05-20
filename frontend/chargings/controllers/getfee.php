<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
    
    
    $IULA= new IULA();
  if(isset($_GET['partner_id']))
  {
     $partner_id = xss($_GET['partner_id']);  // id 
     
        $layapi = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' ");
        if(!$layapi)
        {
            $data= array('status' => "100", 'message' => "API KEY KHÔNG ĐÚNG");
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        if($layapi['status'] ==  '0')
        {
            $data= array('status' => "100", 'message' => "Api key đang bị tắt, vui lòng báo cho quản trị viên");
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
        
        
        
     // Lấy thông tin người dùng
// Lấy thông tin người dùng
$getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$layapi['user_id']."' ");

// Lấy nhóm chiết khấu của người dùng
$nhom = $getUser['nhom_ck'];

// Lấy thông tin chiết khấu phù hợp với nhóm của người dùng
$info_card = $IULA->get_list("SELECT telco, value, $nhom FROM `chiet_khau`");

// Đổi tên cột nhomck1 thành fees
foreach ($info_card as &$row) {
  if (isset($row['nhom_ck_1'])) {
    $fees = $row['nhom_ck_1'];
    unset($row['nhom_ck_1']);
    $row['fees'] = $fees;
  }
  if (isset($row['nhom_ck_2'])) {
    $fees = $row['nhom_ck_2'];
    unset($row['nhom_ck_2']);
    $row['fees'] = $fees;
  }
  if (isset($row['nhom_ck_3'])) {
    $fees = $row['nhom_ck_3'];
    unset($row['nhom_ck_3']);
    $row['fees'] = $fees;
  }
   if (isset($row['nhom_ck_4'])) {
    $fees = $row['nhom_ck_4'];
    unset($row['nhom_ck_4']);
    $row['fees'] = $fees;
  }
}

// In thông tin chiết khấu dưới dạng chuỗi JSON
die(json_encode($info_card, JSON_PRETTY_PRINT));
}
         $data= array('status' => "100", 'message' => "Thiếu dữ liệu");
            die(json_encode($data, JSON_PRETTY_PRINT));

