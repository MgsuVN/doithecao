<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");


if (isset($_POST['partner_key'])) {
    $IULA->update("options", array(
        'value' => xss($_POST['partner_key'])
    ), " `name` = 'partner_key_rechargews' ");

}
if (isset($_POST['partner_id'])) {
    $IULA->update("options", array(
        'value' => xss($_POST['partner_id'])
    ), " `name` = 'partner_id_rechargews' ");

}

if (isset($_POST['title_recharge'])) {
    $IULA->update("options", array(
        'value' => xss($_POST['title_recharge'])
    ), " `name` = 'title_recharge' ");
}
if (isset($_POST['description'])) {
    $IULA->update("options", array(
        'value' => base64_encode($_POST['description'])
    ), " `name` = 'notice_recharge' ");

}
if (isset($_POST['SaveSettings_recharge'])) {
    foreach ($_POST as $key => $value) {
        $IULA->update("options", array(
            'value' => $value
        ), " `name` = '$key' ");
    }
    use_msg_success_link("Thành công!",    BASE_URL('admin/recharge/provider'), 1000);
}
?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Nhà Cung Cấp </div>
                    <div class="heading-button">
                        <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
                        </a>
                    </div>
                </div>
                <div class="cpanel-heading_links">
                    <?php
                    require_once(__DIR__ . "/../../../backend/recharge/views/heading_links.php");
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="cpanel-wrap">
        <div class="row row5">
            <div class="col-12 col-md-6">
                <div class="form-m1">
                    <form method="POST" action="<?= BASE_URL("admin/recharge/provider"); ?>" accept-charset="UTF-8">
                        <div class="position-relative mt-1">
                            <label for="name" class="col-form-label font-weight-bold">Tên nhà cung cấp:</label>
                            <input name="name" type="text" class="form-control" id="name" placeholder="Tên nhà cung cấp"
                                value="NCC tẩy thẻ <?= $_ENV['LINK_WEB_ME']; ?>">
                        </div>
                        <div class="position-relative mt-1">
                            <label for="provider" class="col-form-label font-weight-bold">Link Api nhà cung cấp:</label>
                            <input name="provider" type="text" class="form-control" id="name" placeholder="provider"
                                value="<?= $_ENV['LINK_WEB_TOPUP']; ?>" readonly="readonly">
                        </div>

                        <div class="position-relative mt-1">
                            <label for="callback" class="col-form-label font-weight-bold">Link Cron [GET STATUS]:</label>
                            <input name="callback" type="text" class="form-control" id="name"
                                value="https://<?= $_ENV['LINK_WEB_MINH']; ?>/callback/topup"
                                readonly="readonly">
                        </div>
                        <div class="position-relative mt-1">
                            <label for="callback" class="col-form-label font-weight-bold">Link Cron [GET CHIẾT KHẤU]:</label>
                            <input name="callback" type="text" class="form-control" id="name"
                                value="https://<?= $_ENV['LINK_WEB_MINH']; ?>/topup/auto_ck"
                                readonly="readonly">
                        </div>
                        <div class="position-relative mt-1">
                            <label for="partner_id" class="col-form-label font-weight-bold">partner_id (Tạo ở web
                                mẹ):</label>
                            <input name="partner_id" type="text" class="form-control" id="partner_id"
                                value="<?= $IULA->site('partner_id_rechargews'); ?>">
                        </div>
                        <div class="position-relative mt-1">
                            <label for="partner_key" class="col-form-label font-weight-bold">partner_key(Tạo ở web
                                mẹ):</label>
                            <input name="partner_key" type="text" class="form-control" id="partner_key"
                                value="<?= $IULA->site('partner_key_rechargews'); ?>">
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-warning btn-default"><i class="fas fa-save"></i> Cập
                                nhật
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="cpanel-card card">
                    <div class="card-body">
                        <div class="form-m1">
                            <div class="row row5">
                                <div class="col-12">
                                    <h6>Cấu hình khác</h6>
                                </div>
                                <div class="col-12">
                                    <div class="alert-custom alert alert-warning">
                                        <p>
                                            <strong>Lưu ý:</strong>
                                            <br>
                                            - lãi ở đây sẽ tính theo ví dụ bên web mẹ là 5% thì bên mình set là 1% thì mình sẽ nhận là 4%
                                        </p>
                                    </div>
                                    <form method="POST" action="<?= BASE_URL("admin/recharge/provider"); ?>"
                                        accept-charset="UTF-8">
                                        <input name="name" type="hidden" class="form-control" value="system">
                                        <div class="position-relative mt-1">
                                            <label for="key" class="col-form-label font-weight-bold">Chiết khấu tự động
                                                (<?=$IULA->site('ten_nhom_ck_1');?>): </label>
                                            <input class="form-control" type="text" name="rechargews_ck_1"
                                                value="<?= $IULA->site('rechargews_ck_1'); ?>" placeholder="nên để 50">
                                        </div>
                                        <div class="position-relative mt-1">
                                            <label for="key" class="col-form-label font-weight-bold">Chiết khấu tự động
                                                (<?=$IULA->site('ten_nhom_ck_2');?>): </label>
                                            <input class="form-control" type="text" name="rechargews_ck_2"
                                                value="<?= $IULA->site('rechargews_ck_2'); ?>" placeholder="nên để 50">
                                        </div>
                                        <div class="position-relative mt-1">
                                            <label for="key" class="col-form-label font-weight-bold">Chiết khấu tự động
                                                (<?=$IULA->site('ten_nhom_ck_3');?>): </label>
                                            <input class="form-control" type="text" name="rechargews_ck_3"
                                                value="<?= $IULA->site('rechargews_ck_3'); ?>" placeholder="nên để 50">
                                        </div>
                                        <div class="position-relative mt-1">
                                            <label for="key" class="col-form-label font-weight-bold">Chiết khấu tự động
                                                (<?=$IULA->site('ten_nhom_ck_4');?>): </label>
                                            <input class="form-control" type="text" name="rechargews_ck_4"
                                                value="<?= $IULA->site('rechargews_ck_4'); ?>" placeholder="nên để 50">
                                        </div>
                                        <div class="mt-3">
                                            <button type="submit" name="SaveSettings_recharge" class="btn btn-warning btn-lg">Lưu cấu hình</button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12">
                <div class="tabs-m1">
                    <div class="tab-content">
                        <div class="tab tab-pane fade active  show" id="vi">
                            <form method="POST" action="<?= BASE_URL("admin/recharge/provider"); ?>"
                                accept-charset="UTF-8">

                                <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Meta Title:</label>
                                    <input name="title_recharge" type="text" class="form-control"
                                        value="<?= $IULA->site('title_recharge'); ?>">
                                </div>

                                <div class="position-relative mt-1">
                                    <label for="value" class="col-form-label font-weight-bold">Mô tả về dịch vụ:</label>
                                    <textarea name="description" id="description"
                                        class="form-control description"><?= base64_decode($IULA->site('notice_recharge')); ?></textarea>
                                </div>
                                <input name="name" type="hidden" class="form-control" value="notice_recharge">
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script>
    CKEDITOR.replace("description");
</script>
<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>