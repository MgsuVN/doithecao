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
    $id = xss($_POST['id']);
    $name = xss($_POST['name']);
    $key = xss($_POST['key']);
    $type = xss($_POST['type']);
    $format_input = xss($_POST['format_input']);
    $min_value = xss($_POST['min_value']);
    $max_value = xss($_POST['max_value']);
    $multiple_value = xss($_POST['multiple_value']);
    $sort = xss($_POST['sort']);

    $options = json_decode($row['options'], true);

    if (!is_array($options)) {
        $options = [];
    }
    foreach ($options as $opt) {
        if (isset($opt['key']) && $opt['key'] == $key) {
            use_msg_error_link("Key đã tồn tại, vui lòng chọn key khác!", BASE_URL('admin/recharge/product-option/' . $row['id'] . ''), 2000);
            exit;
        }
    }
    $maxId = 0;
    foreach ($options as $opt) {
        if (isset($opt['id']) && is_numeric($opt['id'])) {
            $maxId = max($maxId, intval($opt['id']));
        }
    }
    $new_options = [
        'key' => $key,
        'name' => $name,
        'type' => $type,
        'format_input' => $format_input,
        'sort' => $sort,
        'id' => $maxId + 1,
        'min_value' => $min_value ?? null,
        'max_value' => $max_value ?? null,
        'multiple_value' => $multiple_value ?? null,
        'option_value' => [],
    ];
    $options[] = $new_options;

    $json_options = json_encode($options, JSON_UNESCAPED_UNICODE);

    $isInsert = $IULA->update("rechargews_items", ['options' => $json_options], "id = '$id'");
    if ($isInsert) {
        use_msg_success_link("Thêm vật phẩm thành công!", BASE_URL('admin/recharge/product-option/' . $row['id'] . ''), 1000);
    } else {
        use_msg_error_link("Thêm vật phẩm thất bại!", BASE_URL('admin/recharge/product-option/' . $row['id'] . ''), 1000);
    }
}


?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                    Thêm option | <?= $row['name']; ?> </div>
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
                - khóa amount là khóa đặc biệt, nó sẽ được tách riêng khi sản phẩm của bạn thuộc loại [game]
            </p>
        </div>
        <div class="form-m1">
            <form method="POST" action="<?= BASE_URL('admin/recharge/option-create/' . $row['id']); ?>" accept-charset="UTF-8">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <div class="row row5">
                    <div class="col-lg-5">
                        <div class="row row5 row-mb_nospacing">
                            <div class="col-lg-12">
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Khóa (Lưu ý: amount là khóa
                                        đặc biệt):</label>
                                    <input name="key" type="text" class="form-control" id="key"
                                        placeholder="Trường dữ liệu để nạp tiền, ví dụ: phone" value="">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Mô tả khóa:</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">vi</span>
                                        </div>
                                        <input name="name" type="text" class="form-control" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                </div>                               
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Loại đầu vào:</label>
                                    <select name="type" class="form-control">
                                        <option value="input">Input</option>
                                        <option value="select">Select</option>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Kiểu dữ liệu (phần này sẽ yêu
                                        cầu dữ liệu đầu vào khi khách
                                        nhập):</label>
                                    <select name="format_input" class="form-control">
                                        <option value="text">Text</option>
                                        <option value="phone">Số điện thoại</option>
                                        <option value="email">Email</option>
                                        <option value="float">Số thực (Hỗ trợ lọc min, max, bội) </option>
                                        <option value="int">Số nguyên</option>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Giá trị tối thiểu: (Chỉ áp dụng khi khóa là amount):</label>
                                    <input name="min_value" type="number" class="form-control" id="min_value">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Giá trị tối đa: (Chỉ áp dụng khi khóa là amount):</label>
                                    <input name="max_value" type="number" class="form-control" id="max_value">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Yêu cầu bội: (Chỉ áp dụng khi khóa là amount):</label>
                                    <input name="multiple_value" type="number" class="form-control" id="multiple_value"
                                        placeholder="10000">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Sắp xếp:</label>
                                    <input name="sort" type="text" class="form-control" id="sort" placeholder="Sort">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-default">
                        Thêm mới
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>