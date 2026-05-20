<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    $IULA =  new IULA();
    
     if($_POST['key'] == 'profit' )
     {
      if($_POST['val'] > 50 )
     {
       die(json_encode(['status' => 'error', 'msg' => 'Lãi không hợp lệ']));  
     }
        $isUpdate = $IULA->update("chiet_khau", [
             xss($_POST['group'])      => xss(floatval($_POST['val'])),
        ], " `telco` = '".xss($_POST['telco'])."'  AND `value` = '".xss($_POST['value'])."'  ");
        
        if($isUpdate){
            die(json_encode(['status' => 'success', 'msg' => 'Cập nhật thành công lãi'] ));
        }
        die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
    }
    
    