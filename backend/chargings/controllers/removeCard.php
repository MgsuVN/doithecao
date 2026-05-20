<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    $IULA = new IULA();
if (isset($_POST['id'])) {
    $id = xss($_POST['id']);
    $row = $IULA->get_row("SELECT * FROM `chargings` WHERE `id` = '$id' ");
    if (!$row) {
        $data = json_encode([
            'status'    => 'error',
            'msg'       => 'Thẻ không tồn tại trong hệ thống'
        ]);
        die($data);
    }
    $isRemove = $IULA->remove("chargings", " `id` = '$id' ");
    if ($isRemove) {
        $data = json_encode([
            'status'    => 'success',
            'msg'       => 'Xóa thẻ thành công'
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
