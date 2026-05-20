<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

$IULA = new IULA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && isset($_POST['id'])) {
        $action = $_POST['action'];
        $id = xss($_POST['id']);

        $row = $IULA->get_row("SELECT * FROM `softcards_orders` WHERE `id` = '".$id."'");
        if ($row) {
            if ($action === 'increase' && $row['qty'] < $IULA->site('limit_muathe')) {
                $newQuantity = $row['qty'] + 1;
                $IULA->update("softcards_orders", ['qty' => $newQuantity], "id = '" . $row['id'] . "'");
                echo json_encode([
                    'status' => 'success', 
                    'newQty' => $newQuantity,
                    'messenger' => '<script type="text/javascript">cuteToast({
                        type: "success",
                        message: "Số Lượng Đã Tăng Thêm 1",
                        timer: 5000
                    });</script>'
                ]);
            } elseif ($action === 'decrease' && $row['qty'] > 1) {
                $newQuantity = $row['qty'] - 1;
                $IULA->update("softcards_orders", ['qty' => $newQuantity], "id = '" . $row['id'] . "'");
                echo json_encode([
                    'status' => 'success', 
                    'newQty' => $newQuantity,
                    'messenger' => '<script type="text/javascript">cuteToast({
                        type: "success",
                        message: "Số Lượng Đã Giảm 1",
                        timer: 5000
                    });</script>'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error', 
                    'messenger' => '<script type="text/javascript">cuteToast({
                        type: "error",
                        message: "Đạt giới Hạn Rồi Bé",
                        timer: 5000
                    });</script>'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error', 
                'messenger' => '<script type="text/javascript">cuteToast({
                    type: "error",
                    message: "Đơn hàng không tồn tại",
                    timer: 5000
                });</script>'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error', 
            'messenger' => '<script type="text/javascript">cuteToast({
                type: "error",
                message: "Yêu cầu không hợp lệ",
                timer: 5000
            });</script>'
        ]);
    }
    exit;
}

die('The Request Not Found');
?>
