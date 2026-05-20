<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    $IULA = new IULA();
if ($_POST['action'] == 'updateToggle' && $_POST['table'] == 'merchants' && $_POST['col'] == 'status' && is_numeric($_POST['status']) && is_numeric($_POST['id'])) 
{
     $id =  xss($_POST['id']);
    $isUpdate = $IULA->update("merchants", [
        "status" => xss($_POST['status']),
    ], "`id` = " . xss($_POST['id']));
    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật thành công']));
    }
    die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
}

    
    