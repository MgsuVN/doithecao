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
    $items = $_POST['items'];

    $row = $IULA->get_row("SELECT * FROM `rechargews_items` WHERE `id` = '$id'");
    $old_items = json_decode($row['items'], true);
    $updated_items = [];

    foreach ($old_items as $item) {
        $value = $item['value'];

        if (isset($items[$value])) {
            $item['name'] = $items[$value]['name'];
            $item['nhom_ck_1'] = $items[$value]['nhom_ck_1'];
            $item['nhom_ck_2'] = $items[$value]['nhom_ck_2'];
            $item['nhom_ck_3'] = $items[$value]['nhom_ck_3'];
            $item['nhom_ck_4'] = $items[$value]['nhom_ck_4'];
        }

        $updated_items[] = $item;
    }

    $json = json_encode($updated_items, JSON_UNESCAPED_UNICODE);

    $isInsert = $IULA->update("rechargews_items", [
        'items' => $json
    ], "id = '$id'");

    if ($isInsert) {
        use_msg_success_link("Cập nhật thành công!", BASE_URL('admin/recharge/product-item/' . $id), 1000);
    } else {
        use_msg_error_link("Cập nhật thất bại!", BASE_URL('admin/recharge/product-item/' . $id), 1000);
    }
}

?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Chỉnh sửa vật phẩm của | <?= $row['name']; ?> </div>
                        <div class="heading-button">
                        <a href="<?= BASE_URL('admin/recharge/item-create/' . $row['id'] . ''); ?>" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm item mới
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
        <div class="row row5 mt-0">
            <div class="col-12 col-md-12 col-lg-12">
                <div class="form-m1">
                    <div class="row row5">
                        <div class="col-12">
                            <label for="" class="col-form-label py-0 font-weight-bold">
                                THÔNG SỐ DỊCH VỤ
                            </label>
                        </div>
                        <div class="col-12">
                            <form method="POST" action="<?= BASE_URL('admin/recharge/product-item/' . $row['id']); ?>"
                                accept-charset="UTF-8">             
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Mệnh giá</th>
                                                <th class="text-center">Tên</th>
                                                <th class="text-center">Cấu hình</th>
                                                <th class="text-center">Trạng thái</th>
                                                <th class="text-center">Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach (json_decode($row['items'], true) as $items) { ?>
                                            <tr>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="basic-addon1">Mã kết
                                                                nối</span>
                                                        </div>
                                                        <input disabled="" name="" type="text" value="<?= $row['service_code']; ?>"
                                                            class="form-control">
                                                    </div>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"
                                                                id="basic-addon1">Value</span>
                                                        </div>
                                                        <input disabled="" name="price" type="number" value="<?= $items['price']; ?>"
                                                            class="form-control" placeholder="%">
                                                    </div>
                                                </td>
                                                <td>
                                                        <input value="<?= $items['name']; ?>" type="text" class="form-control" style="min-width: 100px" name="items[<?= $items['value']; ?>][name]">
                                                    </td>
                                                <td>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label for="discount">Chiết khấu:</label>

                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"
                                                                        id="basic-addon1"><?= $IULA->site('ten_nhom_ck_1') ?></span>
                                                                </div>
                                                                <input name="items[<?= $items['value']; ?>][nhom_ck_1]" type="text"
                                                                    value="<?= $items['nhom_ck_1']; ?>" class="form-control" placeholder="%"
                                                                    step="0.01">
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" id="basic-addon1"><?= $IULA->site('ten_nhom_ck_2') ?></span>
                                                                </div>
                                                                <input name="items[<?= $items['value']; ?>][nhom_ck_2]" type="text"
                                                                    value="<?= $items['nhom_ck_2']; ?>" class="form-control" placeholder="%"
                                                                    step="0.01">
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" id="basic-addon1"><?= $IULA->site('ten_nhom_ck_3') ?></span>
                                                                </div>
                                                                <input name="items[<?= $items['value']; ?>][nhom_ck_3]" type="text"
                                                                    value="<?= $items['nhom_ck_3']; ?>" class="form-control" placeholder="%"
                                                                    step="0.01">
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" id="basic-addon1"><?= $IULA->site('ten_nhom_ck_4') ?></span>
                                                                </div>
                                                                <input name="items[<?= $items['value']; ?>][nhom_ck_4]" type="text"
                                                                    value="<?= $items['nhom_ck_4']; ?>" class="form-control" placeholder="%"
                                                                    step="0.01">
                                                        </div>
                                                    </div>

                                                </td>
                                                <td class="text-center" >
                                                    <div class="custom-control custom-switch switch-module">
                                                    <input type="checkbox" class="custom-control-input Switch"
                                                     id="items[<?= $items['value']; ?>][status]"
                                                             <?= $items['status'] == '1' ? 'checked' : ''; ?>
                                                          onchange="updateForm('<?= $row['id']; ?>', '<?= $items['value']; ?>')">
                                                        <label class="custom-control-label"
                                                            for="items[<?= $items['value']; ?>][status]"></label>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <a type="button"
                                                        onclick="RemoveRow('<?= $row['id']; ?>','<?= $items['name']; ?>','<?= $items['value']; ?>')"><span
                                                            class="my-1 my-lg-0 btn btn-sm_table btn-danger"><i
                                                                class="fas fa-trash-alt"></i></span></a>
                                                </td>
                                            </tr> 
                                            <?php } ?>           
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-4 text-center">
                                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                                    <button type="submit" class="btn btn-success" name="submit" value="close">Cập nhật
                                        và đóng</button>
                                    <a href="<?= BASE_URL('admin/recharge-product'); ?>"
                                        class="btn btn-danger "><i class="fas fa-arrow-left"></i> Quay lại list sản phẩm
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<script type="text/javascript">
function RemoveRow(id, name, value) {
    cuteAlert({
        type: "question",
        title: "CẢNH BÁO",
        message: "Bạn có chắc chắn muốn xóa " + name + " không ?",
        confirmText: "Đồng Ý",
        cancelText: "Hủy"
    }).then((e) => {
        if (e) {
            postRemove(id, name, value);
        }
    })
}
function postRemove(id, name, value) {
    $.ajax({
        url: "<?=BASE_URL('backend/recharge/controllers/product.php');?>",
        type: 'POST',
        dataType: "JSON",
        data: {
            action: 'remove_item',
            id: id,
            value: value
        },
        success: function(response) {
            if (response.status == 'success') {
                cuteToast({
                    type: "success",
                    message: "Đã xóa thành công item " + name,
                    timer: 3000
                });
            } else {
                cuteToast({
                    type: "error",
                    message: "Đã xảy ra lỗi khi xoá item " + name,
                    timer: 5000
                });
            }
        }
    });
}

</script>
<script type="text/javascript">
    function updateForm(id, value) {
        $.ajax({
            url: "<?= BASE_URL("backend/recharge/controllers/updateForm.php"); ?>",
            method: "POST",
            dataType: "JSON",
            data: {
                table: 'items',
                action: 'update_item',
                id: id,
                value: value,
                status: $(`#items\\[${value}\\]\\[status\\]`).prop("checked") ? 1 : 0,
            },
            success: function (respone) {
                if (respone.status == 'success') {
                    cuteToast({
                        type: "success",
                        message: respone.msg,
                        timer: 1000
                    });
                } else {
                    cuteAlert({
                        type: "error",
                        title: "Error",
                        message: respone.msg,
                        buttonText: "Okay"
                    });
                }
            },
            error: function () {
                alert(html(response));
                location.reload();
            }
        });
    }
</script>
<?php
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>