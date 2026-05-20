<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

$IULA = new IULA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = xss($_POST['token']);
    $partner_key = xss($_POST['partner_key']);
    $callback = xss($_POST['callback']);
    $callback_type = xss($_POST['callback_type']);

    // Kiểm tra đăng nhập
    if (empty($token)) {
        use_msg_error("Bạn chưa đăng nhập");
    }
    $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
    if (!$getUser) {
        use_msg_error("Bạn chưa đăng nhập");
    }

    if (empty($partner_key) || empty($callback_type)) {
        msg_cute_error("Vui lòng điền đầy đủ thông tin!");
    }

    $merchant = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_key` = '$partner_key' AND `user_id` = '" . $getUser['id'] . "'");
    if (!$merchant) {
        msg_cute_error("API không tồn tại hoặc bạn không có quyền chỉnh sửa!");
    }

    $IULA->update("merchants", [
        'callback' => $callback,
        'callback_type' => $callback_type
    ], "partner_key = '$partner_key'");

    // Thông báo thành công
    link_msg_nencer_scr("Cập nhật thành công thông tin callback!", BASE_URL('merchant/edit/' . base64_encode(base64_encode($partner_key))), 200);
}
