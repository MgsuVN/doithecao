<?php
if (!isset($_GET['id'])) {  
    redirect(BASE_URL('/'));
}

$title = 'Checkout ' . $_GET['id'];
require_once(__DIR__.'/../../../models/is_user.php');
require_once(__DIR__."/../../../frontend/page/views/header.php");
require_once(__DIR__."/../../../frontend/page/views/nav.php");

// Lấy thông tin đơn hàng
$order_code = xss($_GET['id']);
$order_recharge = $IULA->get_row("SELECT * FROM `rechargews_order` WHERE `order_code` = '$order_code' AND `user_id` = '".$getUser['id']."' ");
if (!$order_recharge) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}
$tongtientru = $IULA->get_row("SELECT SUM(`price_after` * `qty`) AS total FROM `rechargews_order` WHERE `order_code` = '$order_code' AND `user_id` = '".$getUser['id']."'")['total'];

$sodu_hientai = $getUser['money'];
$sodu_saugd = $sodu_hientai - $tongtientru;
?>

<title>Order Card</title>
<div id="main" class="main">
    <div class="section-gap">
        <div class="container">
            <div class="blockPage">
                <div class="heading-new template-1-heading"></div>
                <div class="blockContent">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="heading-m1">
                                <div class="title">
                                    Thông tin đơn hàng
                                </div>
                            </div>
                            <article class="card" style="margin-bottom: 15px">
                                <div class="card-body row">
                                    <div class="col"><strong>Mã đơn hàng #:</strong> <br><?=$order_code;?></div>
                                    <div class="col"><strong>Tổng số tiền:</strong> <br><?=number_format($tongtientru);?>đ</div>
                                    <div class="col"><strong>TT hóa đơn:</strong><br><?=status_order($order_recharge['status']);?></div>
                                    <div class="col"><strong>Ngày tạo:</strong> <br> <?=$order_recharge['created_at'];?></div>
                                </div>
                            </article>
                            <table class="table table-bordered table-striped table-module">
                                <thead>
                                    <tr>
                                        <th>Tên sản phẩm</th>
                                        <th>Số lượng</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $related_orders = $IULA->get_list("SELECT * FROM `rechargews_order` WHERE `order_code` = '$order_code' AND `user_id` = '".$getUser['id']."'");
                                    foreach ($related_orders as $order) {
                                    ?>
                                        <tr>
                                            <td><strong style="font-size: 16px"><?=$order['name'];?> <?=number_format($order['price_after']);?>đ</strong></td>
                                            <td><?=$order['qty'];?></td>
                                            <td><?=status_order($order_recharge['status']);?></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>

                            <div class="heading-m1">
                                <div class="title">
                                    Thông tin thanh toán
                                </div>
                            </div>
                            <table class="table table-bordered table-module">
                                <tbody>
                                    <tr>
                                        <td width="50%">Thanh toán bằng:</td>
                                        <td><strong>Số dư</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Số dư trước giao dịch:</td>
                                        <td><?=format_cash($getUser['money']);?></td>
                                    </tr>
                                    <tr>
                                        <td>Tổng số tiền:</td>
                                        <td><strong class="text-danger">-<?=number_format($tongtientru);?>đ</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Số dư sau giao dịch:</td>
                                        <td><?=format_cash($sodu_saugd);?></td>
                                    </tr>
                                </tbody>
                            </table>
                             <?php if ($getUser['twofactor'] == 'MKC2') { ?>
                     <div class="position-relative mb-2">
                     <label for="" class="col-form-label font-weight-bold">Mã xác thực:</label>
                    <input type="text" class="form-control" name="code" id="code" value="" placeholder="Mật khẩu cấp 2">
                     <span class="text-danger">Lưu ý: Nhập sai quá 3 lần sẽ bị khóa tài khoản tạm thời. Sử dụng cú pháp nhắn tin để lấy lại mkc2: <strong>BẢO TRÌ</strong></span>
                    </div>
                    <?php } ?>
                    <?php if ($getUser['twofactor'] == '2FA') { ?>
                         <div class="position-relative mb-2">
                            <label for="" class="col-form-label font-weight-bold"> Mã Google2FA </label>
                            <input type="email" class="form-control" name="code" id="code" value="" placeholder="Mã Google2FA">
                          </div>
                    <?php } ?>
                            <input type="hidden" id="token" value="<?=isset($_SESSION['login']) ? $getUser['token'] : '';?>">
                            <input type="hidden" id="order_code" value="<?=$order_code;?>">
                            <div id="thongbao"></div>
                            <div class="container">
                                <div class="row">
                                    <div class="col text-center">
                                        <button type="button" id="thanhtoan" class="btn btn-large btn-theme_secondary">
                                            <i class="fa fa-arrow-alt-circle-right"></i> Thanh toán ngay
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).on("click", ".btn-large", function() {
    $('#thanhtoan').html('<i class="fa fa-sync-alt fa-spin"></i> ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/recharge/controllers/pay.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            order_code: $("#order_code").val(),
            code: $("#code").val(),
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#thanhtoan').html(
                    ' THANH TOÁN')
                .prop('disabled', false);
        }
    });
});
</script>
<?php
require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>
