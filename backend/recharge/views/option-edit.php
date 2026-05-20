<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");

if (!isset($_GET['id']) && !isset($_GET['id_options'])) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}
$id = xss($_GET['id']);
$id_options = xss($_GET['id_options']);
$row = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = '$id'");
if (!$row) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}

if ($id_options) {
    $options = json_decode($row['options'], true);

    if (is_array($options)) {
        $filtered = array_filter($options, function ($item) use ($id_options) {
            return isset($item['id']) && $item['id'] == $id_options;
        });
        $item = reset($filtered);
        if (!$item) {
            require_once(__DIR__ . "/../../../frontend/page/views/404.php");
            die();
        }
    } else {
        require_once(__DIR__ . "/../../../frontend/page/views/404.php");
        die();
    }
}
if (!$item) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = xss($_POST['id']);
    $id_options = (int)xss($_GET['id_options']);
    $name = xss($_POST['name']);
    $key = xss($_POST['key']);
    $type = xss($_POST['type']);
    $format_input = xss($_POST['format_input']);
    $min_value = xss($_POST['min_value']);
    $max_value = xss($_POST['max_value']);
    $multiple_value = xss($_POST['multiple_value']);

    $row = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = '$id'");
    $old_items = json_decode($row['options'], true);
    if (!is_array($old_items)) $old_items = [];

    $updated_items = [];

    foreach ($old_items as $item) {
        if ((int)$item['id'] === $id_options) {
            $item['name'] = $name;
            $item['key'] = $key;
            $item['type'] = $type;
            $item['format_input'] = $format_input;
            $item['min_value'] = $min_value;
            $item['max_value'] = $max_value;
            $item['multiple_value'] = is_numeric($multiple_value) ? (int)$multiple_value : null;
        }
        $updated_items[] = $item;
    }

    $json = json_encode($updated_items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $isInsert = $IULA->update("rechargews_items", [
        'options' => $json
    ], "id = '$id'");

    if ($isInsert) {
        use_msg_success_link("Cập nhật thành công!", BASE_URL('admin/recharge/option-edit/' . $id . '/' . $id_options), 1000);
    } else {
        use_msg_error_link("Cập nhật thất bại!", BASE_URL('admin/recharge/option-edit/' . $id . '/' . $id_options), 1000);
    }
}


?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Chỉnh sửa option | <?= $row['name']; ?> </div>                   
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
        <div class="form-m1">
            <div class="row row10">
                <div class="col-lg-6">
                    <form method="POST" action="<?= BASE_URL('admin/recharge/option-edit/' . $id . '/' . $id_options); ?>"
                        accept-charset="UTF-8">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <div class="row row5 row-mb_nospacing">
                            <div class="col-lg-12">
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Khóa:</label>
                                    <input name="key" type="text" class="form-control" id="key"
                                        placeholder="Trường dữ liệu để nạp tiền, ví dụ: phone" value="<?= $item['key']; ?>">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Mô tả khóa:</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">vi</span>
                                        </div>
                                        <input name="name" type="text" class="form-control" value="<?= $item['name']; ?>">
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Loại đầu vào:</label>
                                    <select name="type" class="form-control">
                                        <option value="input" <?= $item['type'] == 'input' ? 'selected' : ''; ?>>Input
                                        </option>
                                        <option value="select" <?= $item['type'] == 'select' ? 'selected' : ''; ?>>Select
                                        </option>
                                        <option value="checkbox" <?= $item['type'] == 'checkbox' ? 'selected' : ''; ?>>Checkbox
                                        </option>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Kiểu dữ liệu (phần này sẽ yêu
                                        cầu
                                        dữ liệu đầu vào khi khách
                                        nhập):</label>
                                    <select name="format_input" class="form-control">
                                        <option value="text" <?= $item['format_input'] == 'text' ? 'selected' : ''; ?>>Text
                                        </option>
                                        <option value="phone" <?= $item['format_input'] == 'phone' ? 'selected' : ''; ?>>Số
                                            điện thoại
                                        </option>
                                        <option value="email" <?= $item['format_input'] == 'email' ? 'selected' : ''; ?>>
                                            Email
                                        </option>
                                        <option value="float" <?= $item['format_input'] == 'float' ? 'selected' : ''; ?>>Số
                                            thực
                                        </option>
                                        <option value="int" <?= $item['format_input'] == 'int' ? 'selected' : ''; ?>>Số
                                            nguyên
                                        </option>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Giá trị tối thiểu:</label>
                                    <input name="min_value" type="number" class="form-control" id="min_value"
                                        value="<?= $item['min_value']; ?>">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Giá trị tối đa:</label>
                                    <input name="max_value" type="number" class="form-control" id="max_value"
                                        value="<?= $item['max_value']; ?>">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Yêu cầu bội:</label>
                                    <input name="multiple_value" type="number" class="form-control" id="multiple_value"
                                        placeholder="10000" value="<?= $item['multiple_value']; ?>">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Sắp xếp:</label>
                                    <input name="sort" type="text" class="form-control" id="sort" placeholder="Sort"
                                        value="<?= $item['sort']; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-default">
                                Cập nhật
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6">
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>