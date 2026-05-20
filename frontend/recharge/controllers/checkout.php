<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

$IULA = new IULA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = xss($_POST['token']);
    $key = xss($_POST['key']);
    $paygate_code = xss($_POST['paygate_code']);
    $cat_id = xss($_POST['cat_id']);

    if (empty($token)) {
        die_msg_nencer_err("Bạn chưa đăng nhập");
        exit();
    }

    $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");

    if (!$getUser) {
        die_msg_nencer_err("Bạn chưa đăng nhập");
        exit();
    }
    $items = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `service_code` = '$key'");
    if (!$items) {
        die_msg_nencer_err("Chúng tôi không tìm thấy sản phẩm này");
    }
    $discount = 0;
    $price = 0;
    $price1 = 0;
    if ($items['type'] == 'game') {
        $qty = 1;
        $options = json_decode($items['options'], true);
        $account_info = [];
        if (is_array($options)) {
            foreach ($options as $option) {
                $key1 = $option['key'];
                if ($key1 === 'amount') {
                    continue;
                }
                if (isset($_POST['account'][$key1])) {
                    $account_info[$key1] = xss($_POST['account'][$key1]);
                }
            }
        }
        $json_account_info = json_encode($account_info, JSON_UNESCAPED_UNICODE);
        $amount = format_amount(xss($_POST['amount']));
        $price1 = $amount;
        if (!empty($amount)) {
            $amountOption = null;

            foreach ($options as $option) {
                if ($option['key'] === 'amount') {
                    $amountOption = $option;
                    break;
                }
            }

            if ($amountOption) {
                $min = isset($amountOption['min_value']) ? (int) $amountOption['min_value'] : 0;
                $max = isset($amountOption['max_value']) ? (int) $amountOption['max_value'] : PHP_INT_MAX;
                $step = isset($amountOption['multiple_value']) ? (int) $amountOption['multiple_value'] : 1;

                $check = isValidAmount($amount, $min, $max, $step);
                if (!$check) {
                    return $check;
                }
            } else {
                die_msg_nencer_err("Không tìm thấy cấu hình số tiền");
            }
            $decodedItems = is_string($items['items']) ? json_decode($items['items'], true) : $items['items'];
            $chietkhau = get_chietkhau_recharge_game($decodedItems, $getUser['nhom_ck']);
            $discount = $chietkhau['ck'];
            $price = ($amount - ($amount * $discount / 100)) * $qty;

        }
    } else {
        $qty = 1;
        $item = format_amount(xss($_POST['item']));
        $price1 = $item;
        $chietkhau = get_chietkhau_recharge_mobile_value($items['items'], $item, $getUser['nhom_ck']);
        $discount = $chietkhau;
        $price = ($item - ($item * $discount / 100)) * $qty;

        $options = json_decode($items['options'], true);
        $account_info = [];
        if (is_array($options)) {
            foreach ($options as $option) {
                $key1 = $option['key'];
                if ($key1 === 'amount') {
                    continue;
                }
                if (isset($_POST['account'][$key1])) {
                    $account_info[$key1] = xss($_POST['account'][$key1]);
                }
            }
        }
        $json_account_info = json_encode($account_info, JSON_UNESCAPED_UNICODE);
    }

    $time = gettime();
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = substr(str_shuffle($characters), 0, 13);

    $request_id = time() + rand(11, 99);

    $IULA->insert("rechargews_order", [
        'user_id' => $getUser['id'],
        'item_id' => $items['id'],
        'cat_id' => $cat_id,
        'request_id' => $request_id,
        'order_code' => $code,
        'account_info' => $json_account_info,
        'service_code' => $key,
        'name' => $items['name'],
        'qty' => '1',
        'discount' => $discount,
        'price' => $price1,
        'price_after' => $price,
        'status' => 'pendings',
        'created_at' => $time,
        'paygate_code' => $paygate_code,
        'type' => $items['provider'],
    ]);

    link_msg_nencer_scr('Tạo hóa đơn thành công', BASE_URL('orders/' . $code), 200);
} else {
    use_msg_error("Yêu cầu không hợp lệ");
    exit();
}
?>