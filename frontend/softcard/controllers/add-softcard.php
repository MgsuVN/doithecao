<?php
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

$IULA = new IULA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = xss($_POST['token']);
    $id = xss($_POST['itemId']);
    if (empty($token)) {
        $response = array(
            'messenger' => '<script type="text/javascript">cuteToast({
                                type: "error",
                                message: "Vui lòng đăng nhập để mua thẻ",
                                timer: 5000
                            }); </script>'
        );
        die(json_encode($response));
    }

    $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
    if (!$getUser) {
        $response = array(
            'messenger' => '<script type="text/javascript">cuteToast({
                                type: "error",
                                message: "Vui lòng đăng nhập để mua thẻ",
                                timer: 5000
                            }); </script>'
        );
        die(json_encode($response));
    }

    if (empty($id)) {
        $response = array(
            'messenger' => '<script type="text/javascript">cuteToast({
                                type: "error",
                                message: "Id thẻ không tồn tại",
                                timer: 5000
                            }); </script>'
        );
        die(json_encode($response));
    }

    // Lấy thông tin loại thẻ
    $row_the = $IULA->get_row("SELECT * FROM `softcard_items` WHERE `id` = '$id'");
    if (!$row_the) {
        $response = array(
            'messenger' => '<script type="text/javascript">cuteToast({
                                type: "error",
                                message: "Id thẻ không tồn tại",
                                timer: 5000
                            }); </script>'
        );
        die(json_encode($response));
    }

    if ($row_the['status'] != 1) {
        $response = array(
            'messenger' => '<script type="text/javascript">cuteToast({
                                type: "error",
                                message: "Loại thẻ bảo trì",
                                timer: 5000
                            }); </script>'
        );
        die(json_encode($response));
    }

    // Lấy thông tin cần thiết
    $user_id = $getUser['id'];
    $service_code = $row_the['service_code'];
    $value = $row_the['value'];
    $namethe = $row_the['name'];
    $id_items = $row_the['id'];

    // Xác định chiết khấu dựa trên nhóm của user
    $discount = 0; // Giá trị mặc định
    switch ($getUser['nhom_ck']) {
        case 'nhom_ck_1':
            $discount = $row_the['ck_giam_nhom1'];
            break;
        case 'nhom_ck_2':
            $discount = $row_the['ck_giam_nhom2'];
            break;
        case 'nhom_ck_3':
            $discount = $row_the['ck_giam_nhom3'];
            break;
        case 'nhom_ck_4':
            $discount = $row_the['ck_giam_nhom4'];
            break;
        default:
            $discount = 0; // Không thuộc nhóm nào thì chiết khấu = 0
    }

    $row_order = $IULA->get_row("SELECT * FROM `softcards_orders` WHERE `user_id` = '$user_id' AND `status` = 'none'");

    // Nếu chưa có giỏ thì tạo mới giỏ hàng
    if (!$row_order) {
        $order_code = "S" . strtoupper(uniqid());
        $price = $value - $value * $discount / 100;
        $total_price = $price;
        $IULA->insert("softcards_orders", [
            'user_id' => $user_id,
            'service_code' => $service_code,
            'value' => $value,
            'total_value' => $value,
            'name' => $namethe,
            'discount' => $discount,
            'qty' => 1,
            'status' => 'none',
            'price' => $price,
            'method' => 'WEB',
            'total_price' => $total_price,
            'id_items' => $id_items,
            'order_code' => $order_code
        ]);
    } else {
        // Check limit mua thẻ
        $soluong = $IULA->get_row("SELECT SUM(`qty`) FROM `softcards_orders` WHERE `user_id` = '$user_id' AND `status` = 'none' AND `id_items` = '$id_items'")['SUM(`qty`)'];
        if ($soluong >= $IULA->site('limit_muathe')) { 
            $response = array(
                'messenger' => '<script type="text/javascript">cuteToast({
                                    type: "error",
                                    message: "Số thẻ vượt quá giới hạn mua 1 đơn",
                                    timer: 5000
                                }); </script>'
            );
            die(json_encode($response));
        }

        // Nếu cùng loại thẻ nhưng khác mệnh giá thì thêm mới vào giỏ hàng
        $price = $value - $value * $discount / 100;
        $total_price = $price;
        $IULA->insert("softcards_orders", [
            'user_id' => $user_id,
            'service_code' => $service_code,
            'value' => $value,
            'total_value' => $value,
            'name' => $namethe,
            'discount' => $discount,
            'qty' => 1,
            'status' => 'none',
            'price' => $price,
            'method' => 'WEB',
            'total_price' => $total_price,
            'id_items' => $id_items,
            'order_code' => $row_order['order_code']
        ]);
    }

    $list_mua = $IULA->get_list("SELECT * FROM `softcards_orders` WHERE `user_id` = '$user_id' AND `status` = 'none' ORDER BY id DESC");
    $tongtien_mua = $IULA->get_row("SELECT SUM(`total_price`) FROM `softcards_orders` WHERE `user_id` = '$user_id' AND `status` = 'none'")['SUM(`total_price`)'];

    // Đoạn html đầu
    $cart = '<div class="overflow-hidden" id="shopping-cart-wrapper">
                <div class="card card-cart overflow-hidden">
                    <div class="card-header py-2 px-3">
                        <div class="card-title mb-0 d-flex align-items-center justify-content-between">
                            Giỏ hàng
                            <span><i class="fas fa-shopping-basket"></i></span>
                        </div>
                    </div>
                    <div class="card-body p-3 bg-white">
                        <div class="form-m1">';

    foreach ($list_mua as $list_order) {
        $cart .= '<div class="item">
    <div class="row row5 rowmb3 align-items-center">
        <div class="col-md-6 col-6">
            <div class="cart-name d-flex align-items-center">
                <div class="cart-price text-left">' . $list_order['name'] . '</div>
            </div>
            <div class="cart-percent text-muted">
                Chiết Khấu: ' . $list_order['discount'] . '%
            </div>
        </div>
        <div class="col-md-6 col-6">
            <div class="d-flex align-items-center justify-content-end">
                <div class="cart-quantity">
                    <input type="text" class="input-quantity quantity shopping-cart-qty" name="quantity" id="' . $list_order['id'] . '" value="' . $list_order['qty'] . '">';

if ($list_order['qty'] < $IULA->site('limit_muathe')) {
    $cart .= '<a href="#" class="button-quantity button-quantity_up" data-sku="' . $list_order['id'] . '" data-field="' . $list_order['id'] . '">
                <i class="fa fa-angle-up"></i>
              </a>';
} else {
    $cart .= '<button class="button-quantity button-quantity_up btn-number" disabled data-type="plus" data-field="' . $list_order['id'] . '">
                <i class="fa fa-angle-up"></i>
              </button>';
}

if ($list_order['qty'] > 1) {
    $cart .= '<a href="#" class="button-quantity button-quantity_down" data-sku="' . $list_order['id'] . '" data-field="' . $list_order['id'] . '">
                <i class="fa fa-angle-down"></i>
              </a>';
} else {
    $cart .= '<button class="button-quantity button-quantity_down btn-number" disabled data-type="minus" data-field="' . $list_order['id'] . '">
                <i class="fa fa-angle-down"></i>
              </button>';
}

$cart .= '</div>
                <div class="cart-price ml-4">' . format_cash($list_order['total_price']) . 'đ</div>
                <a class="cart-delete flex-shrink-0 ml-2 delCart cell-delete-item" data-id="' . $list_order['id_items'] . '">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </div>
    </div>
</div>';
    }
    $cart .= '<div class="total">
                <div class="row row5 rowmb3 align-items-center">
                    <div class="col-6">
                        <div class="cart-total">Tổng:</div>
                    </div>
                    <div class="col-6">
                        <div class="card-total-value">' . format_cash($tongtien_mua) . 'đ</div>
                    </div>
                </div>
            </div>
            <div class="info">
                <div class="info-item">
                    <label for="" class="col-form-label font-weight-bold">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Email" value="' . $getUser['email'] . '">
                </div> 
                <div class="info-item">
                <div class="clearfix" style="margin-bottom: 15px"></div>
                <div class="text-left">
                    <label class="template-1-label text-dark font-weight-bold">Phương thức thanh toán:</label>
                    <div class="row">
                        <div class="col-md-12">
                            <select name="paygate_code" class="form-control">
                                <option value="">' . $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND'")['name'] . '</option>
                            </select>
                        </div>
                    </div>
                </div>
                <br>
            </div>
            <div class="info-item text-small">
                <span class="text-muted">Bằng việc chọn Thanh toán, bạn đồng ý với</span> chính sách cung cấp, hủy và hoàn trả dịch vụ
            </div>
            <div class="info-item">
                 <a href="'.BASE_URL('checkout').'/'.$list_order['order_code'].'" class="btn btn-large btn-theme_secondary w-100">
                            Thanh toán
                        </a>
            </div>
        </div>
    </form>
</div>
</div>';

    $response = array(
        'messenger' => '<script type="text/javascript">cuteToast({
                            type: "success",
                            message: "Đã thêm ' . $namethe . '",
                            timer: 5000
                        }); </script>',
        'cart' => $cart
    );
    die(json_encode($response));
}

die('The Request Not Found');
?>