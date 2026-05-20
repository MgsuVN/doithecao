<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
     $IULA = new IULA;
if (isset($_POST['id'])) {
    $id = xss($_POST['id']);
    $row = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ");
    if (!$row) {
        $data = json_encode([
            'status'    => 'error',
            'msg'       => 'ID user không tồn tại trong hệ thống'
        ]);
        die($data);
    }
    $user =  $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ");
     if($user['admin'] !=  0)
     {
           $data = json_encode([
            'status'    => 'success',
            'msg'       => 'Không thể xóa tài khoản admin'
        ]);
        die($data);
     }
    $isRemove = $IULA->remove("users", " `id` = '$id' ");
    if ($isRemove) {
        $data = json_encode([
            'status'    => 'success',
            'msg'       => 'Xóa người dùng thành công'
        ]);
        die($data);
    }
} else {
    $data = json_encode([
        'status'    => 'error',
        'msg'       => 'Dữ liệu không hợp lệ'
    ]);
    die($data);
}
