<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

require_once(__DIR__ . "/../../../frontend/recharge/providers/providers.php");

$IULA = new IULA();

try {
    $pendingOrders = $IULA->get_list("SELECT * FROM `rechargews_order` WHERE `status` = 'pending' AND `type` = 'api'");

    if (!$pendingOrders) {
        die('Không có đơn hàng nào đang chờ xử lý');
    }

    $providers = new rechargews($IULA);

    foreach ($pendingOrders as $order) {
        $rechargews_order = [
            'request_id' => $order['request_id'],
            'order_code' => $order['order_code']
        ];

        $status_result = $providers->getStatus($rechargews_order);
        if ($status_result['status'] === 'success') {
            $status = $status_result['data']['status'];
            if ($status == 'canceled') {
                $user_id = $order['user_id'];
                require_once(__DIR__ . "/../../../frontend/wallet/helpers/wallethelper.php");
                $w_helper = new WalletHelper($IULA);
                $w_helper->AddCredits(
                    $user_id,
                    abs($order['price_after']),
                    'Topup_' . $order['order_code']. ' Hoàn tiền',
                    $order['order_code'],
                    0,
                    "topup"
                );
            }
            $IULA->update("rechargews_order", [
                'status' => $status,
                'admin_note' => json_encode($status_result, JSON_UNESCAPED_UNICODE), 
            ], " `order_code` = '" . $order['order_code'] . "' ");

        } else {
            
        }
    }

    echo "Cập nhật trạng thái đơn hàng " . $order['order_code'] . " thành công";
} catch (Exception $e) {
    error_log('Caught exception: ' . $e->getMessage());
    die('Caught exception: ' . $e->getMessage());
}
