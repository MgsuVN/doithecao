<?php
    define("IN_SITE", true);
    require_once(__DIR__ . "/../../../config/config.php");
    require_once(__DIR__ . "/../../../config/function.php");
    $IULA = new IULA();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $token = xss($_POST['token']);
        $id_items = xss($_POST['itemId']);

        if (empty($_SESSION['login'])) {
            $response = array(
                'messenger' => '<script type="text/javascript">cuteToast({
                type:  "success" ,
                message: "Chưa đăng nhập" ,
                timer: 5000
                }); </script>'
            );
            die(json_encode($response));
        }

        if (empty($token)) {
            $response = array(
                'messenger' => '<script type="text/javascript">cuteToast({
                type:  "success" ,
                message: "Chưa đăng nhập" ,
                timer: 5000
                }); </script>'
            );
            die(json_encode($response));
        }

        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if (!$getUser) {
            $response = array(
                'messenger' => '<script type="text/javascript">cuteToast({
                type:  "success" ,
                message: "Chưa đăng nhập" ,
                timer: 5000
                }); </script>'
            );
            die(json_encode($response));
        }

        if (empty($id_items)) {
            $response = array(
                'messenger' => '<script type="text/javascript">cuteToast({
                type:  "success" ,
                message: "Loại thẻ cần có thông tin" ,
                timer: 5000
                }); </script>'
            );
            die(json_encode($response));
        }

        // Lấy thông tin loại thẻ
        $row_the = $IULA->get_row("SELECT * FROM `softcards_orders` WHERE `id_items` = '$id_items'");

        if (!$row_the) {
            $response = array(
                'messenger' => '<script type="text/javascript">cuteToast({
                type:  "error" ,
                message: "Không tìm được đơn thẻ" ,
                timer: 5000
                }); </script>'
            );
            die(json_encode($response));
        }

        // Xóa thẻ
        $user_id = $getUser['id'];
        $IULA->remove("softcards_orders", " `id_items` = '$id_items' ");
        $list_mua = $IULA->get_list("SELECT * FROM `softcards_orders` WHERE `user_id` = '$user_id' AND `status` = 'none' ORDER BY id_items DESC");
        $tongtien_mua = $IULA->get_row("SELECT SUM(`total_price`) FROM `softcards_orders` WHERE `user_id` = '$user_id' AND `status` = 'none' ")['SUM(`total_price`)'];

        if ($list_mua) {
            // Đoạn HTML đầu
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
                $cart .= '
                    <div class="item">
                        <div class="row row5 rowmb3 align-items-center">
                            <div class="col-md-6 col-6">
                                <div class="cart-name d-flex align-items-center">
                                    <div class="cart-price text-left">
                                        ' . $list_order['name'] . '
                                    </div>
                                </div>
                                <div class="cart-percent text-muted">
                                    Chiết Khấu: ' . $list_order['discount'] . '%
                                </div>
                                <div class="cart-percent text-muted">
                                    <b>SL:' . $list_order['qty'] . '</b>
                                </div>
                            </div>
                            <div class="col-md-6 col-6">
                                <div class="d-flex align-items-center justify-content-end">
                                    <div class="cart-price ml-4">
                                        ' . format_cash($list_order['total_price']) . 'đ 
                                    </div>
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
                                <div class="cart-total">
                                    Tổng:
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card-total-value">
                                    ' . format_cash($tongtien_mua) . 'đ
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="info">
                        <div class="info-item">
                            <label for="" class="col-form-label font-weight-bold">
                                Email
                            </label>
                            <input type="email" class="form-control" name="email" placeholder="Email" value="' . $getUser['email'] . '">
                        </div>
                        <div class="info-item">
                        <div class="clearfix" style="margin-bottom: 15px"></div>
                        <div class="text-left">
                            <label class="template-1-label text-dark font-weight-bold">Phương thức thanh toán:</label>
                            <div class="row">
                                <div class="col-md-12">
                                    <select name="paygate_code" class="form-control">
                                        <option value="' . $_ENV['LINK_WEB_MINH'] . '">Ví ' . $_ENV['LINK_WEB_MINH'] . '</option>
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
                        <button type="submit" id="thanhtoan" class="btn btn-large btn-theme_secondary w-100">
                            Thanh toán
                        </button>
                    </div>
                </div>
            </div>
        </div>';
        } else {
            $cart = '<div class="overflow-hidden" id="shopping-cart-wrapper">
                        <div class="card card-cart overflow-hidden">
                            <div class="card-header py-2 px-3">
                                <div class="card-title mb-0 d-flex align-items-center justify-content-between">
                                    Giỏ hàng
                                    <span><i class="fas fa-shopping-basket"></i></span>
                                </div>
                            </div>
                            <div class="card-body p-3 bg-white">
                                <div class="text-danger py-2 h6 text-center mb-0">
                                    Giỏ hàng đang trống
                                </div>
                            </div>
                        </div>
                    </div>';
        }

        // Cập nhật thời gian yêu cầu
        $IULA->update("users", ['time_request' => time()], " `id` = '$user_id' ");

        $response = array(
            'messenger' => '<script type="text/javascript">cuteToast({
            type:  "success" ,
            message: "Đã xóa thành công",
            timer: 5000
            }); </script>',
            'cart' => $cart
        );
        die(json_encode($response));
    }

    die('The Request Not Found');
?>
