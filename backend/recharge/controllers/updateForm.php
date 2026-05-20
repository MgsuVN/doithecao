<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");
require_once(__DIR__ . "/../../../models/is_admin.php");

$IULA = new IULA();


if ($_POST['table'] == 'rechargews_items') {
    $isUpdate = $IULA->update("rechargews_items", [
        'sort' => xss($_POST['sort']),
        'status' => xss($_POST['status_items']),
    ], " `id` = '" . xss($_POST['id']) . "' ");
    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật thành công']));
    }
    die(json_encode(['status' => 'error', 'msg' => 'Cập nhật thất bại']));
} elseif ($_POST['table'] == 'items' && $_POST['action'] == 'update_item') {
    $id = xss($_POST['id']);  
    $value = xss($_POST['value']); 
    $status = xss($_POST['status']);

    $row = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = '$id'");
    if (!$row) {
        die(json_encode(['status' => 'error', 'msg' => 'Không tìm thấy dữ liệu']));
    }
    $items = json_decode($row['items'], true);
    $updated = false;

    foreach ($items as &$item) {
        if ($item['value'] == $value) {
            $item['status'] = $status;
            $updated = true;
            break;
        }
    }
    if (!$updated) {
        die(json_encode(['status' => 'error', 'msg' => 'Không tìm thấy item với value tương ứng']));
    }
    $items_json = json_encode($items, JSON_UNESCAPED_UNICODE);
    $isUpdate = $IULA->update("rechargews_items", [
        'items' => $items_json
    ], "id = '$id'");

    if ($isUpdate) {
        die(json_encode(['status' => 'success', 'msg' => 'Cập nhật trạng thái thành công']));
    } else {
        die(json_encode(['status' => 'error', 'msg' => 'Không thể cập nhật dữ liệu']));
    }
}

