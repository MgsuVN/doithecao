<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    
    $IULA =  new IULA();
    
    
     if($_POST['table'] == 'name_chiet_khau'){
              
        if(xss($_POST['name']) == '')
    {
            die(json_encode(['status' => 'error', 'msg' => 'kHÔNG ĐƯỢC BỎ TRỐNG']));
    
    }
        $isUpdate = $IULA->update("chiet_khau", [
            'name'      => xss($_POST['name']),
        ], " `id` = '".xss($_POST['id'])."' ");
        
        if($isUpdate){
            die(json_encode(['status' => 'success', 'msg' => 'Cập nhật thành công tên thẻ'. xss($_POST['name'])] ));
        }
        die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
    }
    
    