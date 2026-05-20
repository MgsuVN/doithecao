<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    $IULA = new IULA();
    
       //MENU 
     if($_POST['table'] == 'menu')
     {
     if(xss($_POST['trangthai']) == 1)
    {
      $STTnap = 'ON';  
    }
    else
    {
      $STTnap = 'OFF';  
    }
        $isUpdate = $IULA->update("menu", [
            'trangthai'      => $STTnap,
            'ten'      => xss($_POST['ten']),
            'url'      => xss($_POST['url']),
            'stt'      => xss($_POST['stt']),
             'menu_type'      => xss($_POST['menu_type']),
              'level'      => xss($_POST['level']),
        ], " `id` = '".xss($_POST['id'])."' ");
        
        if($isUpdate){
            die(json_encode(['status' => 'success', 'msg' => 'Cập nhật thành công, reload trang để lấy dữ liệu mới nhất']));
        }
        die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
    }