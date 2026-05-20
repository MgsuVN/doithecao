<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$IULA = new IULA();

function sendError($status, $message)
{
    $data = array('status' => $status, 'message' => $message);
    error_log("Error Response: " . json_encode($data));
    die(json_encode($data, JSON_PRETTY_PRINT));
}

function verifySignature($partner_id, $command, $request_id, $partner_key, $provided_sign)
{
    $expected_sign = md5($partner_key . $partner_id . $command . $request_id);
    return $provided_sign === $expected_sign;
}

$method = $_SERVER['REQUEST_METHOD'];
$params = json_decode(file_get_contents('php://input'), true);

if (isset($params['command'])) {
    $command = xss($params['command']);

    switch ($command) {
        case 'topup':
            if (isset($params['partner_id']) && isset($params['request_id']) && isset($params['service_code']) && isset($params['amount']) && isset($params['account_info'])  && isset($params['qty']) && isset($params['sign'])) {
                $partner_id = xss($params['partner_id']);
                $request_id = xss($params['request_id']);
                $service_code = xss($params['service_code']);
                $amount = xss($params['amount']);
                $json_account_info = json_encode($params['account_info'], JSON_UNESCAPED_UNICODE);
                $qty = xss($params['qty']);
                $sign = xss($params['sign']);

                $items = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `service_code` = '$service_code'");

                if (!$items) {
                    sendError("105", "ITEM KHONG TON TAI");
                }

                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                $order_code = substr(str_shuffle($characters), 0, 13);


                if (empty($partner_id) || empty($command) || empty($request_id) || empty($service_code) || empty($amount) || empty($qty) || empty($json_account_info) || empty($sign)) {
                    sendError("104", "merchant_not_existed_or_off");
                }

                $layapi = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' AND `status` = '1' AND `module` = 'Recharge'");
                if (!$layapi) {
                    sendError("100", "API KEY KHONG DUNG");
                }
                $user_id = $layapi['user_id'];
                $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$user_id'");
                if ($getUser['status'] != 0) {
                    sendError('100', 'Tài khoản bị khóa');
                }
                if ($getUser['status_wallets'] != 0) {
                    sendError('100', 'Địa chỉ ví bị khóa');
                }

                $partner_key = $layapi['partner_key'];
                if (!verifySignature($partner_id, $command, $request_id, $partner_key, $sign)) {
                    sendError("101", "CHU KY KHONG HOP LE");
                }
                $check_request_id = $IULA->get_row("SELECT * FROM `rechargews_order` WHERE `request_id` = '$request_id'");
                if ($check_request_id) {
                    sendError("102", "REQUEST ID DA TON TAI");
                }
                $discount = 0;
                $price = 0;
                $price1 = 0;
                if ($items['type'] == 'game') {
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
                                sendError("102", "LOI MENH GIA TIEN");
                            }
                        } else {
                            sendError("102", "LOI MENH GIA TIEN");
                        }
                        $decodedItems = is_string($items['items']) ? json_decode($items['items'], true) : $items['items'];
                        $chietkhau = get_chietkhau_recharge_game($decodedItems, $getUser['nhom_ck']);
                        $discount = $chietkhau['ck'];
                        $price = ($amount - ($amount * $discount / 100)) * $qty;
            
                    }
                } else {                  
                    $price1 = $amount;
                    $chietkhau = get_chietkhau_recharge_mobile_value($items['items'], $amount, $getUser['nhom_ck']);
                    $discount = $chietkhau;
                    $price = ($amount - ($amount * $discount / 100)) * $qty;
                }
            
                $time = gettime();
                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';            
                $code = substr(str_shuffle($characters), 0, 13);
                if ($items['provider'] == 'api') {
                    require_once(__DIR__ . "/../../../frontend/recharge/providers/providers.php");
                    $providers = new rechargews($IULA);

                   $balance_result = $providers->getBalance();

                    if ($balance_result['status'] !== 'success') {
                        sendError("102", "Lấy số dư thất bại");
                    }

                    if ($price > $balance_result['data']['balance']) {
                     sendError("102", "Số dư nguồn thẻ không đủ, vui lòng báo admin nạp thêm");
                    }
                    $rechargews_order = [
                        'user_id' => $getUser['id'],
                        'item_id' => $items['id'],
                        'cat_id' => $items['cat_id'],
                        'request_id' => $request_id,
                        'order_code' => $code,
                        'account_info' => $json_account_info,
                        'service_code' => $service_code,
                        'name' => $items['name'],
                        'qty' => '1',
                        'discount' => $discount,
                        'price' => $price1,
                        'price_after' => $price,
                        'status' => 'pendings',
                        'created_at' => $time,
                        'type' => $items['provider'],
                    ];
                    $result = $providers->rechargews($rechargews_order);
                    if ($result['status'] != 'success') {
                        sendError("102", "Lỗi hệ thống, vui lòng thử lại sau");
                    }
                    $api_request_id = $result['data']['request_id'];
                    $api_order_code = $result['data']['order_code'];
                    $api_status = $result['data']['status'];

                } else {
                    $api_request_id = $request_id;
                    $api_order_code = $order_code;
                    $api_status = 'pending';
                } 
              $ok = $IULA->insert("rechargews_order", [
                    'user_id' => $getUser['id'],
                    'item_id' => $items['id'],
                    'cat_id' => $items['cat_id'],
                    'request_id' => $api_request_id,
                    'order_code' => $api_order_code,
                    'account_info' => $json_account_info,
                    'service_code' => $service_code,
                    'name' => $items['name'],
                    'qty' => '1',
                    'discount' => $discount,
                    'price' => $price1,
                    'price_after' => $price,
                    'status' => $api_status,
                    'created_at' => $time,             
                    'type' => $items['provider'],
                ]);
               
                if ($ok) {
                    $data = array(
                        'status' => "success",
                        'data' => array(
                            'time' => date('Y-m-d H:i:s'),
                            'request_id' => $request_id,                        
                            'order_code' => $order_code,
                            'pay_amount' => $price,
                            'discount' => $discount,
                            'service_code' => $service_code,
                            'amount' => $amount,
                            'status' => 'pending'
                        )
                    );                 
                } else {
                    sendError("102", "LOI HE THONG, VUI LONG THU LAI SAU");
                }
                die(json_encode($data, JSON_PRETTY_PRINT));
            } else {
                sendError("104", "merchant_not_existed_or_off");
            }
            break;

        case 'getstatus':
            if (isset($params['partner_id']) && isset($params['request_id']) && isset($params['order_code']) && isset($params['sign'])) {
                $partner_id = xss($params['partner_id']);
                $request_id = xss($params['request_id']);
                $order_code = xss($params['order_code']);
                $sign = xss($params['sign']);

                if (empty($partner_id) || empty($command) || empty($request_id) || empty($order_code) || empty($sign)) {
                    sendError("104", "merchant_not_existed_or_off");
                }

                $layapi = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' AND `status` = '1' AND `module` = 'Recharge'");
                if (!$layapi) {
                    sendError("100", "API KEY KHONG DUNG");
                }

                $partner_key = $layapi['partner_key'];           
                if (!verifySignature($partner_id, $command, $request_id, $partner_key, $sign)) {
                    sendError("101", "CHU KY KHONG HOP LE");
                }

                $sql = "SELECT * FROM rechargews_order WHERE request_id = '$request_id' AND order_code = '$order_code'";
                $result = $IULA->query($sql);
                if ($result->num_rows > 0) {
                    $transaction = $result->fetch_assoc();
                    $data = array(
                        'status' => "success",
                        'data' => array(
                            'account' => json_decode($transaction['account_info'], true),
                            'request_value' => $transaction['price'],
                            'amount' => $transaction['price'],
                            'request_id' => $transaction['request_id'],
                            'order_code' => $transaction['order_code'],
                            'status' => $transaction['status']
                        )
                    );
                } else {
                    sendError("103", "Khong Tin Thay GD");
                }
                die(json_encode($data, JSON_PRETTY_PRINT));
            } else {
                sendError("104", "merchant_not_existed_or_off");
            }
            break;

        case 'getbalance':
            if (isset($params['partner_id']) && isset($params['sign'])) {
                $partner_id = xss($params['partner_id']);
                $sign = xss($params['sign']);

                if (empty($partner_id) || empty($command) || empty($sign)) {
                    sendError("104", "merchant_not_existed_or_off");
                }

                $layapi = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' AND `status` = '1'");
                if (!$layapi) {
                    sendError("100", "API KEY KHÔNG ĐÚNG");
                }

                if (empty($layapi['partner_key'])) {
                    sendError("101", "PARTNER KEY KHÔNG HỢP LỆ");
                }

                $partner_key = $layapi['partner_key'];
                if (!verifySignature($partner_id, $command, '', $partner_key, $sign)) {
                    sendError("101", "CHỮ KÝ KHÔNG HỢP LỆ");
                }

                $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '" . $layapi['user_id'] . "' ");
                if ($getUser['status'] != 0) {
                    sendError('100', 'Tài khoản bị khóa');
                }
                if ($getUser['status_wallets'] != 0) {
                    sendError('100', 'Địa chỉ ví bị khóa');
                }

                // Trả số dư
                $balance = getRowRealtime("users", $getUser['id'], "money");
                $data = array(
                    'status' => "success",
                    'data' => array(
                        'balance' => $balance,
                        'currency' => "VND",
                        'message' => 'Thành công'
                    )
                );
                error_log("Success Response: " . json_encode($data));
                die(json_encode($data, JSON_PRETTY_PRINT));
            } else {
                sendError("104", "merchant_not_existed_or_off");
            }
            break;
        case 'productlist':
            if (isset($params['partner_id']) && isset($params['sign'])) {
                $partner_id = xss($params['partner_id']);
                $sign = xss($params['sign']);

                if (empty($partner_id) || empty($command) || empty($sign)) {
                    sendError("104", "merchant_not_existed_or_off");
                }

                $layapi = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' AND `status` = '1' AND `module` = 'Recharge'");
                if (!$layapi) {
                    sendError("100", "API KEY KHONG DUNG");
                }

                if (empty($layapi['partner_key'])) {
                    sendError("101", "PARTNER KEY KHONG HOP LE");
                }

                $partner_key = $layapi['partner_key'];
                if (!verifySignature($partner_id, $command, '', $partner_key, $sign)) {
                    sendError("101", "CHU KY KHONG HOP LE");
                }

                $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '" . $layapi['user_id'] . "' ");
                if ($getUser['status'] != 0) {
                    sendError('100', 'TAI KHOAN BI KHOA');
                }
                if ($getUser['status_wallets'] != 0) {
                    sendError('100', 'DIA CHI VI BI KHOA');
                }
                $nhom_ck = $getUser['nhom_ck'];

                $getProduct = $IULA->get_list("SELECT * FROM rechargews_items WHERE status = '1' ORDER BY sort ASC");

                foreach ($getProduct as &$product) {
                    $product['items'] = json_decode($product['items'], true);
                    $product['options'] = json_decode($product['options'], true);
                    foreach ($product['items'] as &$item) {
                        $field_discount = $nhom_ck;
                        if (isset($item[$field_discount])) {
                            $item['discount'] = $item[$field_discount];
                        } else {
                            $item['discount'] = 0;
                        }
                        foreach ($item as $key => $value) {
                            if (preg_match('/^nhom_ck_\d+$/', $key) || $key === 'status') {
                                unset($item[$key]);
                            }
                        }
                    }
                }


                $data = array(
                    'status' => "success",
                    'data' => $getProduct
                );

                die(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            } else {
                sendError("104", "merchant_not_existed_or_off");
            }
            break;

        default:
            sendError("104", "COMMAND KHÔNG HỢP LỆ");
            break;
    }
} else {
    sendError("104", "merchant_not_existed_or_off");
}
?>