<?php
session_start();
if (!isset($_SESSION['login'])) {
    if (isset($_COOKIE["token"])) {
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '" . xss($_COOKIE['token']) . "' ");
        if (!$getUser) {
            setcookie('token', null, 0, '/');
            session_destroy();
            header('location: /');
            exit();
        }
        if ($getUser) {
            $_SESSION['login'] = $getUser['token'];
        }
    }
}

if (isset($_SESSION['login'])) {
    require_once(__DIR__ . "/../../../models/is_user.php");
}

$slug = xss($_GET['slug']);
$cat = $IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `slug` = '$slug'");
if (!$cat) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}
$items = $IULA->get_list("SELECT * FROM `rechargews_items` WHERE `cat_id` = '" . $cat['id'] . "' ORDER BY `sort` DESC");

$item_first = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `cat_id` = '" . $cat['id'] . "' ORDER BY `sort` DESC LIMIT 1");


$title = $IULA->site('title');
require_once(__DIR__ . "/../../../frontend/page/views/header.php");
require_once(__DIR__ . "/../../../frontend/page/views/nav.php");
?>
<div id="main" class="main">
    <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
                <li class="breadcrumb-item"><a
                        href="<?= BASE_URL(""); ?>recharge/<?= $cat['slug']; ?>"><?= $cat['name']; ?></a></li>
            </ol>
        </div>
    </div>

    <div class="section-gap">
        <div class="container">
            <div id="thongbao"></div>
            <div class="description mb-3">
                <div class="title"><?= $cat['name']; ?></div>
                <div class="alert-custom alert alert-warning">
                    <?= base64_decode($cat['description']); ?>
                </div>
            </div>
            <div class="row" id="form-expandCard_TopUp">
                <div class="col-md-6 ">
                    <div class="form-m1 rounded-lg">
                        <form id="form-recharge" method="POST">
                            <input type="hidden" name="token"
                                value="<?= isset($_SESSION['login']) ? $getUser['token'] : ''; ?>">
                            <input type="hidden" name="cat_id" value="<?= $cat['id']; ?>">
                            <div class="row row10">
                                <div class="col-5 col-sm-4">
                                    <label for="" class="col-form-label font-weight-bold">Sản phẩm</label>
                                </div>
                                <div class="col-7 col-sm-8">
                                    <select class="form-control select-recharge" id="nhamang" name="key" id="key"
                                        data-id="form-recharge-0">
                                        <?php foreach ($items as $item) { ?>
                                            <option value="<?= $item['service_code']; ?>"
                                                <?= $item['service_code'] == $item_first['service_code'] ? 'selected' : ''; ?>>
                                                <?= $item['name']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <?php if ($item_first['type'] == 'game') { ?>
                                <?php foreach (json_decode($item_first['options'], true) as $option) { ?>
                                    <?php if ($option['key'] == 'amount') { ?>
                                        <div class="row row10">
                                            <div class="col-5 col-sm-4">
                                                <label for="" class="col-form-label font-weight-bold">
                                                    <?= $option['name']; ?>
                                                </label>
                                            </div>
                                            <div class="col-7 col-sm-8">
                                                <input type="text" class="form-control" id="amount" required=""
                                                    placeholder="<?= $option['name']; ?>" min="<?= $option['min_value']; ?>"
                                                    name="amount">
                                                <small class="text-danger">Số tiền tối thiểu
                                                    : <?= $option['min_value']; ?></small> <small class="text-danger">| Số tiền tối
                                                    đa
                                                    : <?= $option['max_value']; ?></small> <small class="text-danger">| Bội
                                                    : <?= $option['multiple_value']; ?></small>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="row row10">
                                            <div class="col-5 col-sm-4">
                                                <label for="" class="col-form-label font-weight-bold">
                                                    <?= $option['name']; ?>
                                                </label>
                                            </div>
                                            <div class="col-7 col-sm-8">
                                                <input type="text" class="form-control" id="<?= $option['key']; ?>" required=""
                                                    placeholder="<?= $option['name']; ?>" name="account[<?= $option['key']; ?>]">
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            <?php } else { ?>
                                <div class="row row10">
                                    <div class="col-5 col-sm-4">
                                        <label for="" class="col-form-label font-weight-bold">Số tiền nạp</label>
                                    </div>
                                    <div class="col-7 col-sm-8">
                                        <select class="form-control recharge-price" id="price_<?= $item_first['id']; ?>"
                                            name="item" id="item">
                                            <option value="">--- Số tiền nạp---</option>
                                            <?php
                                            $items = json_decode($item_first['items'], true);
                                            $chietkhau_all = get_chietkhau_recharge_mobile($item_first['items'], $getUser['nhom_ck']);

                                            foreach ($items as $index => $item) {
                                                $chietkhau = $chietkhau_all[$index] ?? 0;
                                                ?>
                                                <option value="<?= $item['value']; ?>" discount="<?= $chietkhau; ?>"
                                                    price="<?= $item['value']; ?>"><?= $item['name']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <?php foreach (json_decode($item_first['options'], true) as $option) { ?>
                                    <div class="row row10">
                                        <div class="col-5 col-sm-4">
                                            <label for="" class="col-form-label font-weight-bold">
                                                <?= $option['name']; ?>
                                            </label>
                                        </div>
                                        <div class="col-7 col-sm-8">
                                            <?php if ($option['type'] == 'email') { ?>
                                                <input type="email" class="form-control" id="<?= $option['key']; ?>" required=""
                                                    placeholder="<?= $option['name']; ?>" name="account[<?= $option['key']; ?>]">
                                            <?php } elseif ($option['type'] == 'phone') { ?>
                                                <input type="number" class="form-control" id="<?= $option['key']; ?>" required=""
                                                    placeholder="<?= $option['name']; ?>" name="account[<?= $option['key']; ?>]">
                                            <?php } else { ?>
                                                <input type="text" class="form-control" id="<?= $option['key']; ?>" required=""
                                                    placeholder="<?= $option['name']; ?>" name="account[<?= $option['key']; ?>]">
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="row row10">
                                    <div class="col-5 col-sm-4">
                                        <label for="chietkhau" class="col-form-label font-weight-bold">Chiết khấu</label>
                                    </div>
                                    <div class="col-7 col-sm-8">
                                        <input type="text" class="form-control" id="chietkhau" placeholder="Chiết khấu"
                                            readonly="">
                                    </div>
                                </div>
                                <div class="row row10">
                                    <div class="col-5 col-sm-4">
                                        <label for="price" class="col-form-label font-weight-bold">Giá</label>
                                    </div>
                                    <div class="col-7 col-sm-8">
                                        <input type="text" class="form-control" id="price" readonly="">
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="row row10">
                                <div class="col-5 col-sm-4">
                                    <label for="" class="col-form-label font-weight-bold">Cổng thanh toán</label>
                                </div>
                                <div class="col-7 col-sm-8">
                                    <select class="form-control" name="paygate_code">
                                        <option value="Wallet_VND">
                                            <?= $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ")['name']; ?>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row10">
                                <div class="col-sm-8 offset-sm-4 text-center">
                                    <button type="button" id="Pay" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-upload"></i> Thanh toán
                                    </button>
                                </div>
                            </div>
                            <script>
                                $("#Pay").on("click", function () {
                                    const form = document.getElementById('form-recharge');
                                    if (!form.checkValidity()) {
                                    form.reportValidity();
                                     return;
                                    }
                                    $('#Pay').html('<i class="fa fa-sync-alt fa-spin"></i> ĐANG XỬ LÝ').prop('disabled', true);
                                    $("#thongbao").html('<div  class="alert alert-warning col-md-12">Đang xử lý!</div >');
                                    $.ajax({
                                        url: "<?= BASE_URL('frontend/recharge/controllers/checkout.php'); ?>",
                                        method: "POST",
                                        data: $("#form-recharge").serialize(),
                                        success: function (response) {
                                            $("#thongbao").html(response);
                                            $('#Pay').html('<i class="fas fa-upload"></i> Thanh toán').prop('disabled', false);
                                        }
                                    });
                                });
                            </script>
                        </form>
                    </div>
                </div>
                <?php if ($item_first['type'] == 'game') { ?>
                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <?php if ($item_first['description'] != null) { ?>
                            <div class="border p-3 rounded-lg mb-4">
                                <?= base64_decode($item_first['description']); ?>
                            </div>
                        <?php } ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th class="text-center">Chiết khấu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item) {
                                        if ($item['type'] === 'game') {
                                            $decodedItems = is_string($item['items']) ? json_decode($item['items'], true) : $item['items'];
                                            $chietkhau = get_chietkhau_recharge_game($decodedItems, $getUser['nhom_ck']);
                                            ?>
                                            <tr>
                                                <td><?= $item['name']; ?></td>
                                                <td class="text-center">
                                                    <?= $chietkhau['ck']; ?>%
                                                </td>
                                            </tr>
                                        <?php }
                                    } ?>


                                </tbody>
                            </table>
                        </div>

                    </div>
                <?php } else { ?>
                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <?php if ($item_first['description'] != null) { ?>
                            <div class="border p-3 rounded-lg mb-4">
                                <?= base64_decode($item_first['description']); ?>
                            </div>
                        <?php } ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module">
                                <thead>
                                    <tr>
                                        <th><?= $item_first['name']; ?></th>
                                        <th class="text-center">Chiết khấu</th>
                                        <th class="text-center">Số tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $items = json_decode($item_first['items'], true);
                                    $chietkhau_all = get_chietkhau_recharge_mobile($item_first['items'], $getUser['nhom_ck']);

                                    foreach ($items as $index => $item) {
                                        $chietkhau = $chietkhau_all[$index] ?? 0;
                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['name']); ?></td>
                                            <td class="text-center"><?= $chietkhau; ?>%</td>
                                            <td class="text-center">
                                                <?php if ($chietkhau > 0) { ?>
                                                    <span
                                                        style="text-decoration:line-through; color: red"><?= number_format($item['value'], 0, ',', '.'); ?></span>
                                                    <strong><?= number_format($item['value'] - ($item['value'] * $chietkhau / 100), 0, ',', '.'); ?>đ</strong>
                                                <?php } else { ?>
                                                    <strong><?= number_format($item['value'], 0, ',', '.'); ?>đ</strong>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="description mb-3 mt-4">
                <div class="sub-title">Lịch sử thanh toán</div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-module">
                    <thead>
                        <tr>
                            <th>Hóa đơn</th>
                            <th>Loại dịch vụ</th>
                            <th>Số tiền nạp</th>
                            <th>Số lượng</th>
                            <th>Thanh toán</th>
                            <th>Tài khoản nhận</th>
                            <th class="text-center">Chiết khấu</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rechargews_order = $IULA->get_list("SELECT * FROM `rechargews_order` WHERE `user_id` = '" . $getUser['id'] . "' AND `cat_id` = '" . $cat['id'] . "'");
                        foreach ($rechargews_order as $dichvuright) { ?>
                            <tr>
                                <td><?= $dichvuright['order_code']; ?></td>
                                <td><?= $dichvuright['name']; ?></td>
                                <td><?= format_cash($dichvuright['price']); ?>đ</td>
                                <td><?= $dichvuright['qty']; ?></td>
                                <td> <?= format_cash($dichvuright['price_after']); ?> đ</td>
                                <td><?php
                                $data = json_decode($dichvuright['account_info'], true);
                                if (is_array($data)) {
                                    $values = array_values($data);
                                    echo implode('<br>', $values);
                                }
                                ?>
                                </td>
                                <td class="text-center"><?= $dichvuright['discount']; ?>%</td>
                                <td class="text-left"><?= $dichvuright['created_at']; ?></td>
                                <td class="text-center"><?= status_order($dichvuright['status']); ?></td>
                                <?php if ($dichvuright['status'] != 'completed' && $dichvuright['status'] != 'canceled') { ?>
                                <td class="text-center" style="display: flex">
                                    <a href="<?= BASE_URL('orders/' . $dichvuright['order_code']); ?>">
                                        <button type="submit" class="btn btn-info btn-sm_table">Xem <i
                                                class="fal fa-external-link-alt ml-1"></i>
                                        </button>
                                    </a>
                                </td>
                                <?php } else { ?>
                                    <td class="text-center">
                                        
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(function () {
        $("#datepicker").datepicker({
            dateFormat: 'dd-mm-yy',
            showButtonPanel: true
        });
        $("#datepicker2").datepicker({
            dateFormat: 'dd-mm-yy',
            showButtonPanel: true
        });
    });
</script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '<?= isset($_SESSION['login']) ? $getUser['token'] : ''; ?>'
        }
    });
    $('body').on('change', '.select-recharge', function () {
        var key = $(this).val();
        if (key) {
            $.ajax({
                url: '/ajax/recharge/form',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?= isset($_SESSION['login']) ? $getUser['token'] : ''; ?>'
                },
                data: { key: key, cat_id: '<?= $cat['id']; ?>' },
                beforeSend: function () {
                    // $('.overlay').show();
                },
                success: function (data) {
                    $('#form-expandCard_TopUp').html(data);
                }
            });
        }
    })
    $("body").on('click', '.sc-btn-recharge', function () {
        var id = $(this).attr("data-id");
        $.ajax({
            url: '/ajax/recharge/view',
            method: 'POST',
            data: { id: id },
            headers: {
                'X-CSRF-TOKEN': '<?= isset($_SESSION['login']) ? $getUser['token'] : ''; ?>'
            },
            beforeSend: function () {
            },
            success: function (data) {
                $("#RechargeAjaxContent").html(data);
            }
        });

    })
    $("body").on("click", ".btn-send-otp", function () {
        var id = $("#product_id").val();
        $('.btn-send-otp').attr('disabled', true);
        $('.btn-send-otp').addClass('disabled');
        $("#alert-recharge").html("<div  class='alert alert-warning col-md-12'>Đang xử lý!</div >")
        $.ajax({
            url: '/recharge-account/login/' + id,
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': '<?= isset($_SESSION['login']) ? $getUser['token'] : ''; ?>'
            },
            beforeSend: function () {
            },
            success: function (data) {
                if (data == "success") {
                    $("#otp").attr("disabled", false);
                    var html = "<div  class='alert alert-warning col-md-12'>Vui lòng kiểm tra điện thoại và nhập mã otp để hoàn tất đăng nhập!</div >"
                    $("#alert-recharge").html(html);
                } else {
                    var html = "<div  class='alert alert-warning'>" + data + "</div >"
                    $("#alert-recharge").html(html);
                }
            }
        });
        setTimeout(function () {
            $(".btn-send-otp").prop("disabled", false);
            $(".btn-send-otp").removeClass("disabled", false);
        }, 50000);
    })
    $("body").on('click', '.sc-btn-login', function () {
        var id = $(this).attr("data-id");
        $("#username").val($(this).attr("data-username"));
        $("#product_id").val(id);
    })
</script>
<script>
    $('body').on('change', '.recharge-price', function () {
        var element = $(this).find('option:selected');
        var discount = element.attr("discount");
        var price = element.attr("price");
        if (price > 0) {
            var amount = price * (100 - discount) * 0.01;
            $('#price').val(addCommas(amount))
        }
        $('#chietkhau').val(discount + " %");
    })
    $('body').on('change', '#qty', function () {
        var element = $(".recharge-price option:selected");
        var discount = element.attr("discount");
        var price = element.attr("price");
        var qty = $(this).val();
        if (price > 0) {
            var amount = (price * (100 - discount) * 0.01) * qty;
            $('#price').val(addCommas(amount))
        }

    })

    function addCommas(nStr) {
        nStr += '';
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        return x1 + x2;
    }
</script>
<script>
    function updateTextView(_obj) {
        var num = getNumber(_obj.val());
        if (num == 0) {
            _obj.val('');
        } else {
            _obj.val(num.toLocaleString());
        }
    }
    function getNumber(_str) {
        var arr = _str.split('');
        var out = new Array();
        for (var cnt = 0; cnt < arr.length; cnt++) {
            if (isNaN(arr[cnt]) == false) {
                out.push(arr[cnt]);
            }
        }
        return Number(out.join(''));
    }
    $(document).ready(function () {
        $("body").on('keyup', '#amount', function () {
            updateTextView($(this));
        });
    });
</script>
<?php
require_once(__DIR__ . "/../../../frontend/page/views/footer.php");
?>