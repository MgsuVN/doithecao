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

if (isset($_POST['name'])) {
    if ($_POST['name'] == '') {
        use_msg_error_link("Cần có tên sản phẩm!", BASE_URL('admin/recharge/product-edit/' . $row['id']), 1000);
    }
    $url_image = $row['image'];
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
        use_msg_error_link("Ảnh bìa để trống sẽ rất xấu!", BASE_URL('admin/recharge/product-edit/' . $row['id']), 100000);
    }

    $isInsert = $IULA->update("rechargews_items", [
        'name' => xss($_POST['name']),
        'image' => $url_image,
        'cat_id' => xss($_POST['cat_id']),
        'type' => xss($_POST['type']),
        'description' => base64_encode($_POST['description']),
        'sort' => xss($_POST['sort']),
        'quantity_max' => xss($_POST['quantity_max']),
        'updated_at' => gettime()
    ], " `id` = '" . $row['id'] . "' ");
    if ($isInsert) {
        use_msg_success_link("Cập nhật thành công!", BASE_URL('admin/recharge-product'), 1000);
    } else {
        use_msg_error_link("Cập nhật thất bại!", BASE_URL('admin/recharge-product'), 1000);
    }
}

?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Chỉnh sửa | <?= $row['name']; ?> </div>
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
        <div class="row row5 mt-0">
            <div class="col-12 col-md-12 col-lg-8">
                <div class="form-m1">
                    <form method="POST" action="<?= BASE_URL('admin/recharge/product-edit/' . $row['id']); ?>"
                        accept-charset="UTF-8" enctype="multipart/form-data">
                        <div class="position-relative mt-1">
                            <label for="name" class="col-form-label font-weight-bold">Tên sản phẩm:</label>
                            <input name="name" type="text" class="form-control" id="name" placeholder="Name"
                                value="<?= $row['name']; ?>">
                        </div>
                        <div class="position-relative mt-1">
                            <label for="" class="col-form-label font-weight-bold">Khóa (Key kết nối):</label>
                            <input name="service_code" type="text" class="form-control" id="key"
                                placeholder="Mã sản phẩm viết liền, ví dụ: vietteltt, mobitt, mobits, có thể liên hệ site mẹ để lấy"
                                value="<?= $row['service_code']; ?>" disabled="">
                        </div>

                        <div class="position-relative mt-1">
                            <label for="" class="col-form-label font-weight-bold">Loại hiển thị (Bắt buộc):</label>
                            <select name="type" class="form-control">
                                <option value="mobile" <?= $row['type'] == 'mobile' ? 'selected' : ''; ?>>Mạng di động
                                </option>
                                <option value="carrot" <?= $row['type'] == 'carrot' ? 'selected' : ''; ?>>Nạp Cà rốt
                                </option>
                                <option value="game" <?= $row['type'] == 'game' ? 'selected' : ''; ?>>Game</option>
                            </select>
                        </div>
                        <div class="position-relative mt-1">
                            <label for="cat_id" class="col-form-label font-weight-bold">Danh mục:</label>
                            <select class="form-control" name="cat_id">
                                <option value="">Trống</option>
                                <?php foreach ($IULA->get_list("SELECT * FROM `rechargews_cat` WHERE `status` = 1 ORDER BY id DESC") as $row1) { ?>
                                    <option value="<?= $row1['id']; ?>" <?= $row1['id'] == $row['cat_id'] ? 'selected' : ''; ?>>
                                        <?= $row1['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="position-relative mt-1">
                            <label for="" class="col-form-label font-weight-bold">Mô tả:</label>
                            <textarea name="description" id="description" class="form-control description"><?= base64_decode($row['description']); ?></textarea>
                        </div>
                        <div class="position-relative mt-1">
                            <label for="" class="col-form-label font-weight-bold">Hình ảnh:</label>
                            <div class="custom-file">
                                <input type="file" name="image" class="custom-file-input">
                                <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                        </div>
                        <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Số lượng tối đa
                                    :</label>
                                <input name="quantity_max" class="form-control" value="<?= $row['quantity_max']; ?>" type="number">
                            </div>
                        <div class="position-relative mt-1">
                            <label for="sort" class="col-form-label font-weight-bold">Sắp xếp:</label>
                            <input name="sort" type="number" class="form-control" id="sort" value="<?= $row['sort']; ?>">
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-default" name="submit" value="">Cập
                                nhật</button>
                            <a href="<?= BASE_URL('admin/recharge-product'); ?>" class="btn btn-danger btn-default"><i
                                    class="fas fa-arrow-left"></i> Quay lại list sản
                                phẩm
                            </a>
                            <a href="<?= BASE_URL('admin/recharge/product-item/' . $row['id']); ?>"
                                class="btn btn-success btn-default"><i class="fas fa-arrow-right"></i> Xem list vật phẩm
                            </a>
                        </div>

                    </form>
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