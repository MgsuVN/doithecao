<?php
$title = $base_url.$_SERVER['REQUEST_URI'];
require_once(__DIR__."/../../../models/is_admin.php");
require_once(__DIR__."/../../../backend/page/views/header.php");
require_once(__DIR__."/../../../backend/page/views/nav.php");

// Xử lý update cho từng loại thẻ
$card_types = ['viettel', 'vina', 'mobi', 'vietnammobile', 'zing', 'gate', 'garena', 'vcoin'];

/**
 * Lý do "không lưu được" thường gặp ở trang này:
 * - Code cũ chỉ update khi input != rỗng => admin muốn xoá/để trống thì sẽ KHÔNG update (nhìn giống không lưu).
 * - Nếu option chưa tồn tại trong DB (`options.name` chưa có) thì update sẽ không có tác dụng.
 *
 * Fix:
 * - Nếu field được submit (isset) thì update kể cả rỗng (cho phép xoá).
 * - Tự insert option nếu chưa tồn tại.
 * - Hiển thị thông báo và redirect để tránh submit lại form khi F5.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($card_types as $type) {
        // partner_id
        $namePartnerId = "partner_id_doithe_$type";
        insert_options($namePartnerId, '');
        if (isset($_POST["partner_id_$type"])) {
            $IULA->update("options", [
                'value' => xss($_POST["partner_id_$type"])
            ], " `name` = '$namePartnerId' ");
        }

        // partner_key
        $namePartnerKey = "partner_key_doithe_$type";
        insert_options($namePartnerKey, '');
        if (isset($_POST["partner_key_$type"])) {
            $IULA->update("options", [
                'value' => xss($_POST["partner_key_$type"])
            ], " `name` = '$namePartnerKey' ");
        }

        // api_link
        $nameApiLink = "api_link_doithe_$type";
        insert_options($nameApiLink, '');
        if (isset($_POST["api_link_$type"])) {
            $IULA->update("options", [
                'value' => xss($_POST["api_link_$type"])
            ], " `name` = '$nameApiLink' ");
        }
    }

    // Thông báo thành công + redirect tránh submit lại
    use_msg_success_link('Đã lưu cấu hình NCC thành công', BASE_URL("admin/chargings/provider"), 800);
}
?>

<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">Các loại thẻ</div>
                    <div class="heading-button">
                        <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới</a>
                    </div>
                </div>
                <div class="cpanel-heading_links">
                    <?php require_once(__DIR__."/../../../backend/chargings/views/heading_links.php"); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="cpanel-wrap">
        <div class="row row5">
            <div class="col-12 col-md-6">
                <div class="form-m1">
                    <form method="POST" action="<?=BASE_URL("admin/chargings/provider");?>" accept-charset="UTF-8">
                        <div class="position-relative mt-1">
                            <label for="callback" class="col-form-label font-weight-bold">Callback Url kiểu [GET]:</label>
                            <input name="callback" type="text" class="form-control" id="callback"
                                   value="https://<?= $_ENV['LINK_WEB_MINH'];?>/callback.php"
                                   readonly="readonly">
                        </div>

                        <!-- Các input cho từng loại thẻ -->
                        <?php foreach ($card_types as $type): ?>
                            <div class="position-relative mt-1">
                                <label for="partner_id_<?=$type?>" class="col-form-label font-weight-bold">partner_id <?=ucfirst($type)?>:</label>
                                <input name="partner_id_<?=$type?>" type="text" class="form-control"
                                       id="partner_id_<?=$type?>" value="<?=$IULA->site("partner_id_doithe_$type");?>">
                            </div>
                            <div class="position-relative mt-1">
                                <label for="partner_key_<?=$type?>" class="col-form-label font-weight-bold">partner_key <?=ucfirst($type)?>:</label>
                                <input name="partner_key_<?=$type?>" type="text" class="form-control"
                                       id="partner_key_<?=$type?>" value="<?=$IULA->site("partner_key_doithe_$type");?>">
                            </div>
                            <div class="position-relative mt-1">
                                <label for="api_link_<?=$type?>" class="col-form-label font-weight-bold">Link API <?=ucfirst($type)?>:</label>
                                <input name="api_link_<?=$type?>" type="text" class="form-control"
                                       id="api_link_<?=$type?>" value="<?=$IULA->site("api_link_doithe_$type");?>"
                                       placeholder="API link cho <?=ucfirst($type)?>">
                            </div>
                        <?php endforeach; ?>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-warning btn-default">
                                <i class="fas fa-save"></i> Cập nhật
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
require_once(__DIR__."/../../../backend/page/views/footer.php");
?>