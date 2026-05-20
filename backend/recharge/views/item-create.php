<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");

if (!isset($_GET['id'])) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}
$id = xss($_GET['id']);
$row = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = '$id'");
if (!$row) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = xss($_POST['name']);
    $value = intval($_POST['value']);
    $nhom_ck_1 = floatval($_POST['nhom_ck_1']);
    $nhom_ck_2 = floatval($_POST['nhom_ck_2']);
    $nhom_ck_3 = floatval($_POST['nhom_ck_3']);
    $nhom_ck_4 = floatval($_POST['nhom_ck_4']);
    
    $items = json_decode($row['items'], true);
 
    $new_item = [
        'name' => $name,
        'value' => $value,
        'price' => $value,  
        'currency_code' => 'VND',
        'nhom_ck_1' => $nhom_ck_1,
        'nhom_ck_2' => $nhom_ck_2,
        'nhom_ck_3' => $nhom_ck_3,
        'nhom_ck_4' => $nhom_ck_4,
        'status' => 1
    ];

    $items[] = $new_item;

    $json_items = json_encode($items, JSON_UNESCAPED_UNICODE);

    $isInsert = $IULA->update("rechargews_items", ['items' => $json_items], "id = '$id'");
    if ($isInsert) {
        use_msg_success_link("Thêm vật phẩm thành công!", BASE_URL('admin/recharge/product-item/' . $row['id'] . ''), 1000);
    } else {
        use_msg_error_link("Thêm vật phẩm thất bại!", BASE_URL('admin/recharge/product-item/' . $row['id'] . ''), 1000);
    }
}

?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Thêm item | <?= $row['name']; ?> </div>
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
        <div class="alert-custom alert alert-warning">
            <p>
                <strong>Lưu ý:</strong>
                <br>
                - chỉ thêm mới khi sản phẩm của bạn thuộc loại Nạp cà rốt, Mạng di động (nếu là game thì vui lòng không thêm tránh lỗi)
                <br>
                - Vui lòng không nhập trùng mệnh giá vật phẩm đã có để tránh lỗi
            </p>
        </div>
        <div class="form-m1">
            <form method="POST" action="<?= BASE_URL('admin/recharge/item-create/' . $row['id'] . ''); ?>"
                accept-charset="UTF-8">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <div class="row row5">
                    <div class="col-lg-5">
                        <div class="row row5 row-mb_nospacing">
                            <div class="col-lg-12">
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Khóa (Key kết nối):</label>
                                    <input name="service_code" type="text" class="form-control" id="key"
                                        placeholder="Mã sản phẩm viết liền, ví dụ: vietteltt, mobitt, mobits, có thể liên hệ site mẹ để lấy"
                                        value="<?= $row['service_code']; ?>" disabled="">
                                </div>

                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Tên vật phẩm:</label>
                                    <input name="name" type="text" class="form-control" id="name"
                                        placeholder="Tên hiển thị của vật phẩm, ví dụ 10.000d, 20.000d" value="">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Mệnh giá vật phẩm:</label>
                                    <input name="value" type="number" class="form-control" id="value"
                                        placeholder="Mệnh giá của vật phẩm, ví dụ 10000, 20000, số nguyên dương"
                                        value="">
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="discount">Chiết khấu:</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><?= $IULA->site('ten_nhom_ck_1') ?></span>
                                            </div>
                                            <input name="nhom_ck_1" type="number" value="" class="form-control"
                                                placeholder="%" step="0.01">
                                        </div>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><?= $IULA->site('ten_nhom_ck_2') ?></span>
                                            </div>
                                            <input name="nhom_ck_2" type="number" value="" class="form-control"
                                                placeholder="%" step="0.01">
                                        </div>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><?= $IULA->site('ten_nhom_ck_3') ?></span>
                                            </div>
                                            <input name="nhom_ck_3" type="number" value="" class="form-control"
                                                placeholder="%" step="0.01">
                                        </div>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><?= $IULA->site('ten_nhom_ck_4') ?></span>
                                            </div>
                                            <input name="nhom_ck_4" type="number" value="" class="form-control"
                                                placeholder="%" step="0.01">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-default">
                        Thêm mới
                    </button>
                    <button type="submit" value="close" class="btn btn-success btn-default">
                        Thêm và đóng
                    </button>
                    <a href="<?= BASE_URL('admin/recharge/product-item/' . $row['id'] . ''); ?>"
                        class="btn btn-danger btn-default"><i class="fas fa-arrow-left"></i> Quay lại list vật phẩm
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>