<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");


$IULA = new IULA();
use PragmaRX\Google2FA\Google2FA;

try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $token = xss($_POST['token']);
        $order_code = xss($_POST['order_code']);

        if (empty($_SESSION['login'])) {
            use_msg_error("Đăng nhập đi bạn");
        }

        if ($IULA->site('status_muathe') != 'ON') {
            use_msg_error("Admin đang bảo trì");
        }

        if (empty($IULA->site('partner_key_rechargews')) || empty($IULA->site('partner_id_rechargews'))) {
            use_msg_error("Admin chưa điền api key Topup");
        }


        if (empty($token)) {
            use_msg_error("Vui lòng đăng nhập");
        }

        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");

        if (!$getUser) {
            use_msg_error("Vui lòng đăng nhập");
        }

        // CHECK USER STATUS 
        if ($getUser['status'] != 0) {
            use_msg_error("Tài khoản bị khóa");
        }

        // CHECK WALLET STATUS 
        if ($getUser['status_wallets'] != 0) {
            use_msg_error("Địa chỉ ví bị khóa");
        }

        // CHECK 2FA
        if ($getUser['twofactor'] == '2FA') {
            $code_2fa_mkc2 = xss($_POST['code']);
            if (empty($code_2fa_mkc2)) {
                use_msg_error("Thiếu mã xác thực 2FA !");
            }

            $google2fa = new Google2FA();
            if ($google2fa->verifyKey($getUser['twofactor_secret'], $code_2fa_mkc2) != true) {
                use_msg_error("Mã Google2FA Không Chính Xác");
            }
        }

        // CHECK MKC2 
        if ($getUser['twofactor'] == 'MKC2') {
            $code_2fa_mkc2 = xss($_POST['code']);
            if (empty($code_2fa_mkc2)) {
                use_msg_error("Vui lòng điền MKC2 !");
            }

            if ($getUser['mkc2'] != md5($code_2fa_mkc2)) {
                use_msg_error("Mật khẩu cấp 2 không đúng");
            }
        }

        // Lấy thông tin đơn hàng của user này đang xử lý
        $rechargews_order = $IULA->get_row("SELECT * FROM `rechargews_order` WHERE `status` = 'pendings' AND `user_id` = " . $getUser['id'] . " AND `order_code` = '$order_code' LIMIT 1");

        if (!$rechargews_order) {
            use_msg_error("Đơn topup không tồn tại hoặc đã hoàn thành");
        }

        // Tính tổng cần trả của đơn hàng 
        $sotien = $IULA->get_row("SELECT SUM(`price_after` * `qty`) FROM `rechargews_order` WHERE `status` = 'pendings' AND `order_code` = '$order_code' AND `user_id` = " . $getUser['id'])['SUM(`price_after` * `qty`)'];

        // Kiểm tra tiền trong tài khoản user 
        if (getRowRealtime("users", $getUser['id'], "money") < $sotien) {
            use_msg_error("Số tiền trong tài khoản không đủ");
        }
        $rechargews_item = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = " . $rechargews_order['item_id'] . " LIMIT 1");
        if (!$rechargews_item) {
            use_msg_error("Sản phẩm ko tồn tại trong hệ thống của chúng tôi");
        }
        $cat = $IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `id` = '" . $rechargews_item['cat_id'] . "'");
        if (!$cat) {
            use_msg_error("Danh mục sản phẩm không tồn tại");
        }
        if ($rechargews_item['provider'] == 'api') {
            // Check limit topup 
            $soluong = $IULA->get_row("SELECT SUM(`qty`) FROM `rechargews_order` WHERE `user_id` = " . $getUser['id'] . " AND `order_code` = '$order_code' AND `status` = 'none' ")['SUM(`qty`)'];

            require_once(__DIR__ . "/../../../frontend/recharge/providers/providers.php");
            $providers = new rechargews($IULA);

            // Kiểm tra số dư tại web mẹ
            $balance_result = $providers->getBalance();

            // Thêm đoạn log ở đây
            if ($balance_result['status'] !== 'success') {
                use_msg_error('Lấy số dư thất bại');
            }

            if ($sotien > $balance_result['data']['balance']) {
                use_msg_error("Số dư nguồn thẻ không đủ, vui lòng báo admin nạp thêm");
            }
        }

        // Thêm đoạn log ở đây
        if (time() - $getUser['time_request'] < 10) {
            use_msg_error("Thao tác quá nhanh chờ 10 giây để tiếp tục mua!");
        }

        $IULA->update("users", [
            'time_request' => time(),
        ], " `id` = '" . $getUser['id'] . "' ");

        // Tiến hành trừ tiền 
        require_once(__DIR__ . "/../../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($IULA);
        $isMoney = $w_helper->RemoveCredits($getUser['id'], abs($sotien), "topup: " . $rechargews_order['order_code'] . "", $rechargews_order['order_code'], 0, "rechargews", 0);


        if ($isMoney) {

            if (getRowRealtime("users", $getUser['id'], "money") < 0) {
                $IULA->update("users", [
                    'status' => 1,
                    'failed_reason' => 'Tài khoản âm tiền, có dấu hiện gian lận hệ thống tự động khóa'
                ], " `id` = '" . $getUser['id'] . "' ");
                use_msg_error("Phát hiện hành vi gian lận.");
            }

            // Ghi lại log   
            $IULA->insert("logs", [
                'user_id' => $getUser['id'],
                'createdate' => gettime(),
                'device' => $_SERVER['HTTP_USER_AGENT'],
                'ip' => myip(),
                'action' => 'Nạp Topup ' . $rechargews_order['order_code'],
            ]);


            // Update trạng thái thành pending 
            $IULA->update("rechargews_order", [
                'status' => 'pending',
            ], " `id` = '" . $rechargews_order['id'] . "' ");

            if ($rechargews_item['provider'] == 'api') {
                // Tiến hành topup   
                $result = $providers->rechargews($rechargews_order);

                // True thành công
                if ($result['status'] === 'success') {
                    use_msg_success_link('Nạp Topup thành công', BASE_URL('recharge/' . $cat['slug']), 500);
                } else {
                    use_msg_success_link('Thanh toán thành công nhưng mua thẻ thất bại, báo admin để xử lý', BASE_URL('recharge/nap-tien-dien-thoai'), '1500');
                }

            } else {
                require_once(__DIR__ . "/../../../frontend/telegram/helpers/telegramhelper.php");
                $teleHelp = new TelegramHelper($IULA);
                $content = "CÓ ĐƠN HÀNH NẠP TOPUP \n";
                $content .= "MÃ ĐƠN HÀNG: " . $rechargews_order['order_code'] . "\n";
                $content .= "USERNAME: " . $getUser['username'] . "\n";
                $content .= "SỐ TIỀN: " . $sotien . "\n";
                $teleHelp->sendMessage($content);
                use_msg_success_link('Nạp Topup thành công', BASE_URL('recharge/' . $cat['slug']), 500);
            }
        }
        use_msg_success_link('Thanh toán thẻ thất bại, báo admin để xử lý', BASE_URL('recharge/' . $cat['slug']), '1500');
    } else {
        die('The Request Not Found');
    }
} catch (Exception $e) {
    error_log('Caught exception: ' . $e->getMessage());
    use_msg_error('Caught exception: ' . $e->getMessage());
}
