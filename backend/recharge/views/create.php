<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");

if (isset($_POST['title'])) {
    if ($_POST['title'] == '') {
        use_msg_error_link("Cần có tiêu đề!", BASE_URL('admin/recharge-cats/create'), 1000);
    }

    if ($IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `slug` = '" . create_slug(xss($_POST['title'])) . "' ")) {
        use_msg_error_link(" Tiêu đề đã tồn tại rồi!", BASE_URL('admin/recharge-cats/create'), 1000);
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
        use_msg_error_link("Ảnh bìa để trống sẽ rất xấu!", BASE_URL('admin/recharge-cats/create'), 1000);
    }

    $isInsert = $IULA->insert("rechargews_cat", [
        'name' => xss($_POST['title']),
        'status' => '1',
        'image' => $url_image,
        'slug' => create_slug(xss($_POST['title'])),
        'sort' => xss($_POST['sort']),
        'type' => xss($_POST['type']),
        'description' => base64_encode($_POST['description']),
        'created_at' => gettime()
    ]);
    if ($isInsert) {
        use_msg_success_link(" Thành công!", BASE_URL('admin/recharge-cats/create'), 1000);
    } else {
        use_msg_error_link("Thêm rechargews thất bại!", BASE_URL('admin/recharge-cats/create'), 1000);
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
            <form method="POST" action="<?= BASE_URL('admin/recharge-cats/create'); ?>" accept-charset="UTF-8"
                enctype="multipart/form-data">
                <div class="row row5">
                    <div class="col-lg-5">
                        <div class="row row5 row-mb_nospacing">
                            <div class="col-lg-12">
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Tên:</label>
                                    <div class="input-group mb-3">

                                        <input name="title" id="title" type="text" class="form-control" placeholder="Title"
                                            value="">
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="" class="col-form-label font-weight-bold">Slug:</label>
                                    <input name="slug" type="text" class="form-control" id="slug">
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
                                    <option value="mobile">Mạng di động</option>
                                    <option value="carrot">Nạp Cà rốt</option>
                                    <option value="game">Game</option>
                                 </select>
                               </div>
                               <div class="position-relative mt-1">
                                    <label for="value" class="col-form-label font-weight-bold">Mô tả:</label>
                                    <textarea name="description" id="description"
                                        class="form-control description"></textarea>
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