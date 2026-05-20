<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");

if (isset($_POST['name'])) {
    if ($_POST['name'] == '') {
        use_msg_error_link("Cần có tên sản phẩm!", BASE_URL('admin/recharge/product-create'), 1000);
    }

    $url_image = '';
    if (check_img('image') == true) {
        $rand = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 5);
        $uploads_dir = 'assets/storage/images/image_' . $rand . '.png';
        $tmp_name = $_FILES['image']['tmp_name'];
        $addlogo = move_uploaded_file($tmp_name, $uploads_dir);
        if ($addlogo) {
            $url_image = '/assets/storage/images/image_' . $rand . '.png';
        }
    }

    if (empty($url_image)) {
        use_msg_error_link("Ảnh bìa để trống sẽ rất xấu!", BASE_URL('admin/recharge/product-create'), 1000);
    }

    $type = isset($_POST['type']) && $_POST['type'] != '' ? xss($_POST['type']) : null;

    $cat = $IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `id` = '" . xss($_POST['cat_id']) . "'");

    if (!$type && isset($cat['type'])) {
        $type = $cat['type'];
    }

    $items = [];

    if ($type == 'game') {
        $items[] = [
            "name" => "1 đ",
            "value" => 1,
            "price" => "1",
            "currency_code" => "VND",
            "nhom_ck_1" => "0",
            "nhom_ck_2" => "0",
            "nhom_ck_3" => "0",
            "nhom_ck_4" => "0"
        ];
    } else {
        $topup_raw = isset($_POST['topup_value']) ? $_POST['topup_value'] : '';
        $topup_raw = rtrim($topup_raw, ',');

        $topup_values = explode(',', $topup_raw);

        foreach ($topup_values as $val) {
            $val = (int) trim($val);
            if ($val > 0) {
                $items[] = [
                    "name" => number_format($val, 0, ',', '.') . " đ",
                    "value" => $val,
                    "price" => (string) $val,
                    "currency_code" => "VND",
                    "nhom_ck_1" => "0",
                    "nhom_ck_2" => "0",
                    "nhom_ck_3" => "0",
                    "nhom_ck_4" => "0",
                    "status" => 1
                ];
            }
        }
    }
    $json_items = json_encode($items, JSON_UNESCAPED_UNICODE);

    $isInsert = $IULA->insert("rechargews_items", [
        'name' => xss($_POST['name']),
        'description' => base64_encode($_POST['description']),
        'service_code' => xss($_POST['service_code']),
        'cat_id' => $cat['id'],
        'image' => $url_image,
        'items' => $json_items,
        'options' => json_encode([], JSON_UNESCAPED_UNICODE),
        'type' => xss($_POST['type']),
        'sort' => xss($_POST['sort']),
        'status' => 1,
        'provider' => xss($_POST['provider']),
        'quantity_max' => xss($_POST['quantity_max']),
        'created_at' => gettime()

    ]);
    if ($isInsert) {
        use_msg_success_link("Thêm sản phẩm thành công!", BASE_URL('admin/recharge-product'), 1000);
    } else {
        use_msg_error_link("Thêm sản phẩm thất bại!", BASE_URL('admin/recharge-product'), 1000);
    }
}
?>

<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Nạp topup
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cpanel-wrap">
        <div class="form-m1">
            <form method="POST" action="<?= BASE_URL('admin/recharge/product-create'); ?>" accept-charset="UTF-8"
                enctype="multipart/form-data">
                <div class="row row5">
                    <div class="col-lg-6">
                        <div class="row row5 row-mb_nospacing">
                            <div class="col-lg-12">
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Tên:</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">vi</span>
                                        </div>
                                        <input name="name" type="text" class="form-control" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Khóa mã:</label>
                                    <input name="service_code" type="text" class="form-control" id="service_code"
                                        value="">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Danh mục:</label>
                                    <select name="cat_id" class="form-control">
                                        <option value="">--- Chọn ---</option>
                                        <?php foreach ($IULA->get_list("SELECT * FROM `rechargews_cat` WHERE `id` > 0 AND `status` = 1 ORDER BY id DESC") as $row) { ?>
                                            <option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Loại
                                        (Không bắt buộc):</label>
                                    <select name="type" class="form-control">
                                        <option value="">Vui lòng chọn</option>
                                        <option value="mobile">Mạng di động</option>
                                        <option value="carrot">Nạp Cà rốt</option>
                                        <option value="game">Game</option>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Nhà cung cấp:</label>
                                    <select name="provider" class="form-control">
                                        <option value="Local">Local</option>
                                        <option value="api">API WEB MẸ</option>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">lang.topup_value
                                        :</label>
                                    <input name="topup_value" class="form-control"
                                        value="10000,20000,30000,50000,100000,200000,300000,500000,1000000">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Hình ảnh:</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="customFile" name="image">
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Số lượng tối đa
                                        :</label>
                                    <input name="quantity_max" class="form-control" value="" type="number" step="1">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="value" class="col-form-label font-weight-bold">Mô tả:</label>
                                    <textarea name="description" id="description"
                                        class="form-control description"></textarea>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Sắp xếp:</label>
                                    <input name="sort" type="text" class="form-control" id="sort" placeholder="Sắp xếp">
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-default">
                                Thêm mới
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    CKEDITOR.replace("description");
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#title').focusout(function () {
            var pname = $(this).val();
            $.ajax({
                url: '<?= BASE_URL("backend/recharge/controllers/slugtopup.php"); ?>',
                method: "post",
                data: {
                    title: pname,
                },
                success: function (data) {
                    if (data) {
                        $("#slug").attr('value', data);
                    }
                }
            });
        });
    });
</script>

<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>