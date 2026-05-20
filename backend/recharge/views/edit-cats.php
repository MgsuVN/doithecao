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
$row = $IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `id` = '$id'");
if (!$row) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}


if (isset($_POST['title'])) {
    if ($_POST['title'] == '') {
        use_msg_error_link("Cần có tiêu đề!", BASE_URL('admin/recharge-cats/edit/' . $row['id']), 1000);
    }

    if ($IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `slug` = '" . create_slug(xss($_POST['title'])) . "'  AND  `id`!= '" . $row['id'] . "'")) {
        use_msg_error_link(" Tiêu đề đã tồn tại rồi!", BASE_URL('admin/recharge-cats/edit/' . $row['id']), 1000);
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
        use_msg_error_link("Ảnh bìa để trống sẽ rất xấu!", BASE_URL('admin/recharge-cats/edit/' . $row['id']), 100000);
    }

    $isInsert = $IULA->update("rechargews_cat", [
        'name' => xss($_POST['title']),
        'image' => $url_image,
        'slug' => create_slug(xss($_POST['title'])),
        'type' => xss($_POST['type']),
        'description' => base64_encode($_POST['description']),
        'sort' => xss($_POST['sort']),
        'updated_at' => gettime()
    ], " `id` = '" . $row['id'] . "' ");
    if ($isInsert) {
        use_msg_success_link("Cập nhật thành công!", BASE_URL('admin/recharge-cats/edit/' . $row['id']), 1000);
    } else {
        use_msg_error_link("Cập nhật thất bại!", BASE_URL('admin/recharge-cats/edit/' . $row['id']), 1000);
    }
}

?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                    Chỉnh sửa | <?=$row['name'];?> </div>
                </div>
                <div class="cpanel-heading_links">
                    <?php
                    require_once(__DIR__ . "/../../../backend/recharge/views/heading_links.php");
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Main content -->
    <div class="cpanel-wrap">
        <div class="form-m1">
            <form method="POST" action="<?= BASE_URL('admin/recharge-cats/edit'); ?>/<?= $row['id']; ?>" accept-charset="UTF-8"
                enctype="multipart/form-data">
                <div class="row row5">
                    <div class="col-lg-5">
                        <div class="row row5 row-mb_nospacing">
                            <div class="col-lg-12">
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Tên:</label>
                                    <div class="input-group mb-3">

                                        <input name="title" id="title" type="text" class="form-control" placeholder="Title" value="<?=$row['name'];?>">
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Slug:</label>
                                    <input name="slug" type="text" class="form-control" id="slug" value="<?=$row['slug'];?>">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Hình ảnh:</label>
                                    <div class="custom-file">
                                        <input type="file" name="image" class="custom-file-input">
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Kiểu:</label>
                                    <select class="form-control" name="type">
                                        <option value="mobile" <?= $row['type'] == 'mobile' ? 'selected' : ''; ?>>Mạng di động</option>
                                        <option value="carrot" <?= $row['type'] == 'carrot' ? 'selected' : ''; ?>>Nạp Cà rốt</option>
                                        <option value="game" <?= $row['type'] == 'game' ? 'selected' : ''; ?>>Game</option>
                                    </select>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Mô tả:</label>
                                    <textarea name="description" id="description" class="form-control description"><?= base64_decode($row['description']); ?></textarea>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Sắp xếp:</label>
                                    <input name="sort" type="text" class="form-control" id="sort" placeholder="Sort" value="<?=$row['sort'];?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-1">
                    <button type="submit" class="btn btn-success btn-default">
                        <i class="fas fa-plus"></i> Lưu lại
                    </button>
                </div>
            </form>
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
                    url: '<?= BASE_URL("backend/news/controllers/ajaxslug.php"); ?>',
                    method: "post",
                    data: {
                        title: pname,
                    },
                    success: function (data) {
                        if (data) {
                            $("#news_slug").attr('value', data);
                            $("#seo_title").attr('value', pname);
                        }
                    }

                });

            });
        });

    </script>
</div>
<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>