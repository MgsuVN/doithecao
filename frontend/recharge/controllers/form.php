<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

$IULA = new IULA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $headers = getallheaders();

    $csrf_token = $headers['X-CSRF-TOKEN'] ?? ($_COOKIE['token'] ?? '');
    $cat_id = $_POST['cat_id'] ?? '';
    $key = $_POST['key'] ?? '';

    $getUser = null;
    if (!empty($csrf_token)) {
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$csrf_token' ");
    }

    $nhom_ck = $getUser['nhom_ck'] ?? 'nhom_ck_1';

    if (empty($key)) {
        msg_cute_error("Vui lòng điền đầy đủ thông tin !");
    }

    $item_first = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `service_code` = '$key' AND `cat_id` = '$cat_id' ");
    if (empty($item_first)) {
        msg_cute_error("Chúng tôi không thể tìm thấy sản phẩm này!");
    }

    $items = $IULA->get_list("SELECT * FROM `rechargews_items` WHERE `cat_id` = '$cat_id' ORDER BY `sort` DESC");


    include 'recharge_form.php';
    exit();
}
