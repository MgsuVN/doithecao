<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    
    $IULA = new IULA();
if ($_POST['action'] == 'updateToggle' && $_POST['table'] == 'rechargews_cat' && $_POST['col'] == 'status' && is_numeric($_POST['status']) && is_numeric($_POST['id'])) 
{
     $id =  xss($_POST['id']);
    
    
    $isUpdate = $IULA->update("rechargews_cat", [
        "status" => xss($_POST['status']),
    ], "`id` = " . xss($_POST['id']));
    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật Trạng Thái thành công']));
        
    }
    die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
}

    
    