<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

require_once(__DIR__ . "/../../../frontend/recharge/providers/providers.php");

$IULA = new IULA();

try {
    $providers = new rechargews($IULA);
    $products_result = $providers->getProducts();
    if ($products_result['status'] !== 'success') {       
        die('Lấy chiết khấu thất bại');
    } else {
        $not_found_codes = [];

        foreach ($products_result['data'] as $product) {
            $is_exist = $IULA->get_row("SELECT * FROM rechargews_items WHERE service_code = '" . $product['service_code'] . "'");

            if ($is_exist) {
                foreach ($product['items'] as &$item) {
                    $discount = $item['discount'];
                    $item['nhom_ck_1'] = $discount - $IULA->site('rechargews_ck_1');
                    $item['nhom_ck_2'] = $discount - $IULA->site('rechargews_ck_2');
                    $item['nhom_ck_3'] = $discount - $IULA->site('rechargews_ck_3');
                    $item['nhom_ck_4'] = $discount - $IULA->site('rechargews_ck_4');
                    unset($item['discount']);
                    $item['status'] = 1;
                }
                unset($item);

                $IULA->update("rechargews_items", [
                    'items' => json_encode($product['items'], JSON_UNESCAPED_UNICODE),
                    'updated_at' => date('Y-m-d H:i:s')
                ], "service_code = '" . $product['service_code'] . "'");
            } else {
                $not_found_codes[] = $product['service_code'];
            }
        }

        if (!empty($not_found_codes)) {
            die('Các service_code sau không tồn tại trong DB nên không được cập nhật: <br>' . implode('<br>', $not_found_codes));
        }

        die('Cập nhật chiết khấu thành công');
    }
} catch (Exception $e) {
    error_log('Caught exception: ' . $e->getMessage());
    die('Caught exception: ' . $e->getMessage());
}
