<div class="col-md-6 ">
    <div class="form-m1 rounded-lg">
        <form id="form-recharge" method="POST">
           <input type="hidden" name="token" value="<?= $getUser['token'] ?? ''; ?>">
            <input type="hidden" name="cat_id" value="<?= $cat_id; ?>">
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
                                    placeholder="<?= $option['name']; ?>" min="<?= $option['min_value']; ?>" name="amount">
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
                        <select class="form-control recharge-price" id="price_<?= $item_first['id']; ?>" name="item"
                            id="item">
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
                        <input type="text" class="form-control" id="chietkhau" placeholder="Chiết khấu" readonly="">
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