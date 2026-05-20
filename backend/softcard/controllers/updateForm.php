<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");
require_once(__DIR__ . "/../../../models/is_admin.php");

$IULA = new IULA();

if ($_POST['table'] == 'chiet_khau_ban_the') {
    $isUpdate = $IULA->update("softcard_items", [
        'name'          => xss($_POST['name']),
        'ck_giam_nhom1' => xss($_POST['ck_giam_nhom1']),
        'ck_giam_nhom2' => xss($_POST['ck_giam_nhom2']),
        'ck_giam_nhom3' => xss($_POST['ck_giam_nhom3']),
        'ck_giam_nhom4' => xss($_POST['ck_giam_nhom4']),
        'status'        => xss($_POST['status_muathe']),
    ], " `id` = '" . xss($_POST['id']) . "' ");

    $IULA->remove("softcards_orders", " `id_items` = '" . xss($_POST['id']) . "' ");

    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật thành công']));
    }
    die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
}

if ($_POST['table'] == 'trang_thai_ban_the') {
    $isUpdate = $IULA->update("softcard_products", [
        'status' => xss($_POST['status']),
        'image'  => xss($_POST['image']),
        'name'   => xss($_POST['name']),
    ], " `id` = '" . xss($_POST['id']) . "' ");

    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật thành công']));
    }
    die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
}

if ($_POST['table'] == 'chiet_khau_ban_the_quick') {
    $service_code = xss($_POST['service_code']);
    $isUpdate = $IULA->update("softcard_items", [
        'ck_giam_nhom1' => xss($_POST['ck_giam_nhom1']),
        'ck_giam_nhom2' => xss($_POST['ck_giam_nhom2']),
        'ck_giam_nhom3' => xss($_POST['ck_giam_nhom3']),
        'ck_giam_nhom4' => xss($_POST['ck_giam_nhom4']),
    ], " `service_code` = '$service_code' ");

    // Xóa các mục trong giỏ hàng liên quan đến service_code này
    $IULA->remove("softcards_orders", " `id_items` IN (SELECT `id` FROM `softcard_items` WHERE `service_code` = '$service_code') ");

    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật chiết khấu nhanh cho ' . $service_code . ' thành công']));
    }
    die(json_encode(['status' => 'error', 'msg' => 'Cập nhật chiết khấu nhanh thất bại']));
}
?>
