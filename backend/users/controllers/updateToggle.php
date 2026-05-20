<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    $IULA = new IULA();
if ($_POST['action'] == 'updateToggle' && $_POST['table'] == 'users' && $_POST['col'] == 'status' && is_numeric($_POST['status']) && is_numeric($_POST['id'])) 
{
     $id =  xss($_POST['id']);
     $user =  $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ");
     if($user['admin'] ==  1)
     {
     die(json_encode(['status' => 'error', 'msg' => 'Bạn khóa tài khoản admin bạn sẽ mất quyền truy cập ngay lúc này']));
     }
    
    
    $isUpdate = $IULA->update("users", [
        "status" => xss($_POST['status']),
    ], "`id` = " . xss($_POST['id']));
    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật user thành công']));
    }
    die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
}

    
    