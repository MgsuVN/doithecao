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
?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        DS Option Cho SP | <?= $row['name']; ?> </div>
                        <div class="heading-button">
                        <a href="<?= BASE_URL('admin/recharge/option-create/' . $row['id']); ?>" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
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

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Khóa</th>
                        <th>Sản phẩm</th>
                        <th>Loại</th>
                        <th>Định dạng</th>
                        <th>Min</th>
                        <th>Max</th>
                        <th>Bội</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (json_decode($row['options'], true) as $option) { ?>
                    <tr>
                        <td><?= $option['name']; ?></td>
                        <td><?= $option['key']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $option['type']; ?> </td>
                        <td><?= $option['format_input']; ?> </td>
                        <td><?= $option['min_value'] ?? '' ?>  </td>
                        <td><?= $option['max_value'] ?? '' ?> </td>
                        <td><?= $option['multiple_value'] ?? '' ?> </td>
                        <td>
                            <a href="<?= BASE_URL('admin/recharge/option-edit/' . $row['id'] . '/' . $option['id']); ?>"><span
                                    class="my-1 my-lg-0 btn btn-sm_table btn-info">
                                    <i class="fas fa-edit"></i> Sửa
                                </span>
                            </a>
                            <a type="button" onclick="RemoveRow('<?= $row['id']; ?>','<?= $option['name']; ?>','<?= $option['id']; ?>')"><span
                                    class="my-1 my-lg-0 btn btn-sm_table btn-danger"><i
                                        class="fas fa-trash-alt"></i></span></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script type="text/javascript">
function RemoveRow(id, name, id_option) {
    cuteAlert({
        type: "question",
        title: "CẢNH BÁO",
        message: "Bạn có chắc chắn muốn xóa " + name + " không ?",
        confirmText: "Đồng Ý",
        cancelText: "Hủy"
    }).then((e) => {
        if (e) {
            postRemove(id, name, id_option);
        }
    })
}
function postRemove(id, name, id_option) {
    $.ajax({
        url: "<?=BASE_URL('backend/recharge/controllers/product.php');?>",
        type: 'POST',
        dataType: "JSON",
        data: {
            action: 'remove_option',
            id: id,
            id_option: id_option
        },
        success: function(response) {
            if (response.status == 'success') {
                cuteToast({
                    type: "success",
                    message: "Đã xóa thành công option " + name,
                    timer: 3000
                });
            } else {
                cuteToast({
                    type: "error",
                    message: "Đã xảy ra lỗi khi xoá option " + name,
                    timer: 5000
                });
            }
        }
    });
}

</script>
<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>