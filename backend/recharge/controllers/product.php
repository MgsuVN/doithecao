<?php


define("IN_SITE", true);

require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

$IULA = new IULA();

try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $action = xss($_POST['action']);
        require_once(__DIR__ . "/../../../backend/recharge/providers/providers.php");
        $providers = new rechargews($IULA);

        if ($action == 'getsodu') {
            $balance_result = $providers->getBalance();
            if ($balance_result['status'] !== 'success') {
                die_msg_nencer_err('Lấy số dư thất bại');
            } else {
                $IULA->update("options", array(
                    'value' => $balance_result['data']['balance']
                ), " `name` = 'sodu_topup' ");

                link_msg_nencer_scr('Lấy Số Dư Thành Công', BASE_URL('admin/recharge-product'), 1000);
            }
        } elseif ($action == 'getproducts') {
    $products_result = $providers->getProducts();
    if ($products_result['status'] !== 'success') {
        die_msg_nencer_err('Lấy sản phẩm thất bại');
    } else {
        $duplicate_codes = [];

        foreach ($products_result['data'] as $product) {
            $is_exist = $IULA->get_row("SELECT * FROM rechargews_items WHERE service_code = '" . $product['service_code'] . "'");

            if (!$is_exist) {
                foreach ($product['items'] as &$item) {
                    $discount = $item['discount'];
                    $item['nhom_ck_1'] = $discount;
                    $item['nhom_ck_2'] = $discount;
                    $item['nhom_ck_3'] = $discount;
                    $item['nhom_ck_4'] = $discount;
                    unset($item['discount']);
                    $item['status'] = 1;
                }
                unset($item);
                $option_id_counter = 1;
                foreach ($product['options'] as &$option) {
                    if (!isset($option['id']) || !is_numeric($option['id'])) {
                        $option['id'] = $option_id_counter++;
                    }
                }
                unset($option);

                $IULA->insert("rechargews_items", array(
                    'name' => $product['name'],
                    'service_code' => $product['service_code'],
                    'image' => $product['image'],
                    'items' => json_encode($product['items'], JSON_UNESCAPED_UNICODE),
                    'options' => json_encode($product['options'], JSON_UNESCAPED_UNICODE),
                    'type' => $product['type'],
                    'sort' => 0,
                    'status' => 1,
                    'provider' => 'api',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ));
            } else {
                $duplicate_codes[] = $product['service_code'];
            }
        }

        if (!empty($duplicate_codes)) {
            die_msg_nencer_err('Các service_code bị trùng và không được thêm vào: <br>' . implode('<br>', $duplicate_codes));
        }

        link_msg_nencer_scr('Lấy Sản Phẩm Thành Công', BASE_URL('admin/recharge-product'), 3000);
    }
} elseif ($action == 'update_ck') {
            $products_result = $providers->getProducts();
            if ($products_result['status'] !== 'success') {
                die_msg_nencer_err('Lấy chiết khấu thất bại');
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
                    die_msg_nencer_err('Các service_code sau không tồn tại trong DB nên không được cập nhật: <br>' . implode('<br>', $not_found_codes));
                }

                link_msg_nencer_scr('Cập nhật chiết khấu thành công', BASE_URL('admin/recharge-product'), 3000);
            }

        } elseif ($action == 'remove') {
            if (isset($_POST['id'])) {
                $id = xss($_POST['id']);
                $isRemove = $IULA->remove("rechargews_items", " `id` = '$id' ");
                if ($isRemove) {
                    $data = json_encode([
                        'status' => 'success',
                        'msg' => 'Xóa thành công'
                    ]);
                    die($data);
                }
            } else {
                $data = json_encode([
                    'status' => 'error',
                    'msg' => 'Dữ liệu không hợp lệ'
                ]);
                die($data);
            }
        } elseif ($action == 'remove_item') {
            if (isset($_POST['id'])) {
                $id = xss($_POST['id']);
                $valueToDelete = $_POST['value'] ?? '';

                $row = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = '$id'");
                $items = json_decode($row['items'], true);
                $updated_items = array_filter($items, function ($item) use ($valueToDelete) {
                    return $item['value'] != $valueToDelete;
                });

                $json = json_encode(array_values($updated_items), JSON_UNESCAPED_UNICODE);

                $isUpdate = $IULA->update("rechargews_items", [
                    'items' => $json
                ], "id = '$id'");

                if ($isUpdate) {
                    $data = json_encode([
                        'status' => 'success',
                        'msg' => 'Xóa thành công'
                    ]);
                    die($data);
                } else {
                    $data = json_encode([
                        'status' => 'error',
                        'msg' => 'Xóa thất bại'
                    ]);
                    die($data);
                }
            }
        } elseif ($action == 'remove_option') {
            if (isset($_POST['id'])) {
                if (isset($_POST['id'])) {
                    $id = xss($_POST['id']);
                    $id_option = xss($_POST['id_option']);

                    $row = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = '$id'");
                    $options = json_decode($row['options'], true);
                    $updated_options = array_filter($options, function ($item) use ($id_option) {
                        return $item['id'] != $id_option;
                    });

                    $json = json_encode(array_values($updated_options), JSON_UNESCAPED_UNICODE);

                    $isUpdate = $IULA->update("rechargews_items", [
                        'options' => $json
                    ], "id = '$id'");

                    if ($isUpdate) {
                        $data = json_encode([
                            'status' => 'success',
                            'msg' => 'Xóa thành công'
                        ]);
                        die($data);
                    } else {
                        $data = json_encode([
                            'status' => 'error',
                            'msg' => 'Xóa thất bại'
                        ]);
                        die($data);
                    }
                }

            }
        } elseif ($action == 'remove_order') {
            if (isset($_POST['id'])) {
                $id = xss($_POST['id']);
                $isRemove = $IULA->remove("rechargews_order", " `id` = '$id' ");
                if ($isRemove) {
                    $data = json_encode([
                        'status' => 'success',
                        'msg' => 'Xóa thành công'
                    ]);
                    die($data);
                } else {
                    $data = json_encode([
                        'status' => 'error',
                        'msg' => 'Xóa thất bại'
                    ]);
                    die($data);
                }
            }
        } else {
            die_msg_nencer_err('Hành động không hợp lệ!');
        }
    } else {
        die('The Request Not Found');
    }
} catch (Exception $e) {
    error_log('Caught exception: ' . $e->getMessage());
    die_msg_nencer_err('Caught exception: ' . $e->getMessage());
}
?>