<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");
require_once(__DIR__ . "/../../../config/userhelpers.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $checks = isset($_POST['check']) ? $_POST['check'] : array();
    $cat_id = isset($_POST['cat_id']) ? $_POST['cat_id'] : '';

    if ($cat_id) {
        foreach ($checks as $check) {
            $id = xss($check);
            $result = $IULA->update("rechargews_items", ['cat_id' => $cat_id], "`id` = '$id'");
        }
    }

}
$sotin1trang = 20;
if (!empty($_GET['page'])) {
    $page = xss(intval($_GET['page']));
} else {
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;


$where = ' `id` > 0 ';
$danhsach = " SELECT * FROM `rechargews_items` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Cấu hình kho thẻ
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
    <div id="thongbao"></div>
    <div class="cpanel-wrap">
        <div class="row row5 mt-0">
            <div class="col-12 col-md-12 col-lg-8">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên</th>
                                <th>Nhà cung cấp</th>
                                <th>Số dư</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>   
                                <td>1</td>
                                <td>Local Topup</td>
                                <td><?= $_ENV['LINK_WEB_ME']; ?></td>
                                <td><?= format_cash($IULA->site('sodu_topup')); ?> đ</td>
                                <td>
                                    <button id="getsodu" class="my-1 my-lg-0 btn btn-sm_table btn-info"><i
                                            title="Lấy số dư" class="fas fa-money-bill"></i> Số dư
                                    </button>
                                    <button id="update_ck" class="my-1 my-lg-0 btn btn-sm_table btn-success"><i
                                            title="Cập nhật" class="fas fa-arrow-right"></i> Cập nhật chiết khấu
                                    </button>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <form action="<?= BASE_URL('admin/recharge-product'); ?>" method="POST">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <thead>
                        <tr>
                            <td colspan="15">
                                <div class="btn-list">
                                    <a href="<?= BASE_URL('admin/recharge/product-create'); ?>"
                                        class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Thêm mới
                                    </a>
                                    <button id="getproducts" class="my-1 my-lg-0 btn btn-sm btn-success"><i
                                            title="Lấy danh sách sản phẩm từ web mẹ" class="fas fa-arrow-right"></i> Lấy
                                        danh sách sản phẩm từ web mẹ
                                    </button>
                                </div>

                            </td>
                        </tr>
                        <tr>
                            <th class="text-center">
                                <input type="checkbox" class="mt-1 check-all">
                            </th>
                            <th>Tên sản phẩm</th>
                            <th>Ảnh</th>
                            <th>Khóa kết nối</th>
                            <th>Danh mục</th>
                            <th>Sắp xếp</th>
                            <th>Loại hiển thị</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $list = $IULA->get_list($danhsach);
                        if (empty($list)) { ?>
                            <tr>
                                <td colspan="17" class="text-center alert alert-info">Không có dữ liệu!</td>
                            </tr>
                        <?php } else {
                            $i = 1;
                            foreach ($list as $row) { 
                                $data = json_decode($row['options'], true);
                                $count = is_array($data) ? count($data) : 0;
                                $data1 = json_decode($row['items'], true);
                                $count_item = is_array($data) ? count($data1) : 0;

                                ?>
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" class="mt-1 check-only" name="check[]"
                                            value="<?= $row['id']; ?>">
                                    </td>

                                    <td><?= $row['name']; ?></td>
                                    <td><img src="<?= $row['image']; ?>" height="35px"></td>
                                    <td><?= $row['service_code']; ?></td>
                                    <td><?= getCat($row['cat_id'], 'name'); ?></td>

                                    <td onchange="updateForm(`<?=$row['id'];?>`)">
                                        <b>
                                            <input style="color: green;" type="text" id="sort<?=$row['id'];?>" value="<?=$row['sort'];?>" class="form-control">
                                        </b>
                                    </td>

                                    <td><?= $row['type']; ?></td>
                                    <td onchange="updateForm(`<?=$row['id'];?>`)">
                                        <div class="custom-control custom-switch switch-module">
                                            <input type="checkbox" class="custom-control-input"
                                                id="status_items<?= $row['id']; ?>" name="status[<?= $row['id']; ?>]"
                                                <?= $row['status'] == '1' ? 'checked' : ''; ?>>
                                            <label class="custom-control-label" for="status_items<?= $row['id']; ?>"></label>
                                        </div>
                                    </td>

                                    <td>
                                        <a href="<?= BASE_URL('admin/recharge/product-edit/' . $row['id']); ?>">
                                            <span class="my-1 my-lg-0 btn btn-sm_table btn-info">
                                                <i class="fas fa-edit"></i> Sửa
                                            </span>
                                        </a>
                               
                                        <a href="<?= BASE_URL('admin/recharge/product-option/' . $row['id']); ?>">
                                            <span class="my-1 my-lg-0 btn btn-sm_table btn-primary">
                                                <i class="fas fa-edit"></i> Tùy chọn (<?=$count;?>)
                                            </span>
                                        </a>
                                        <a href="<?=BASE_URL('admin/recharge/product-item/'.$row['id']);?>">
                                        <span class="my-1 my-lg-0 btn btn-sm_table btn-success"><i class="fas fa-file-alt"></i> Sản phẩm (<?=$count_item;?>)</span>
                                    </a>
                                      
                                        <span class="deleteClick" onclick="RemoveRow(<?=$row['id'];?>, '<?=$row['name'];?>')">
                                            <span class="my-1 my-lg-0 btn btn-sm_table btn-danger">
                                                <i class="fas fa-trash"></i> Xóa
                                            </span>
                                        </span>
                                    </td>
                                </tr>
                            <?php }
                        } ?>
                    </tbody>

                </table>
            </div>
            <div class="row align-items-center justify-content-between mt-3">
                <div class="col-sm-6 mb-2 mb-sm-0">
                    <div class="form-m1">
                        <div class="form">
                            <div class="row row5 rowmb3 justify-content-center justify-content-sm-start">
                                <div class="col-5 col-sm-6 col-md-5 col-lg-4 col-xl-3">
                                    <select name="cat_id" class="form-control">
                                        <option value="">Set danh mục hàng loạt</option>
                                        <?php foreach ($IULA->get_list("SELECT * FROM `rechargews_cat` WHERE `id` > 0 AND `status` = 1 ORDER BY id DESC") as $row) { ?>
                                            <option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
                                        <?php } ?>

                                    </select>
                                </div>
                                <div class="col-4 col">
                                    <button class="btn btn-primary btn-small" type="submit">
                                        <i class="fas fa-check-circle mr-1"></i>Thực hiện
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="section-pagination">
                        <ul class="pagination" role="navigation">

                            <?php
                            $total = $IULA->num_rows(" SELECT * FROM `rechargews_items` WHERE $where ORDER BY id DESC ");
                            if ($total > $sotin1trang) {
                                echo '<center>' . pagination(BASE_URL("admin/recharge-product?page=$page&submit=filter&"), $from, $total, $sotin1trang) . '</center>';
                            } ?>
                        </ul>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on("click", "#getsodu", function () {
            $('#getsodu').html('<i class="fa fa-sync-alt fa-spin"></i> Đang Lấy Số Dư').prop('disabled', true);
            $.ajax({
                url: "<?= BASE_URL('backend/recharge/controllers/product.php'); ?>",
                method: "POST",
                data: {
                    action: 'getsodu',
                },
                success: function (response) {
                    $("#thongbao").html(response);
                    $('#getsodu').html('<i title="Lấy số dư" class="fas fa-money-bill"></i> Số dư').prop('disabled', false);
                }
            });
        });
    });

</script>
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on("click", "#update_ck", function () {
            $('#update_ck').html('<i class="fa fa-sync-alt fa-spin"></i> Đang Cập Nhật Chiết Khấu').prop('disabled', true);
            $.ajax({
                url: "<?= BASE_URL('backend/recharge/controllers/product.php'); ?>",
                method: "POST",
                data: {
                    action: 'update_ck',
                },
                success: function (response) {
                    $("#thongbao").html(response);
                    $('#update_ck').html('<i title="Cập nhật" class="fas fa-arrow-right"></i> Cập nhật chiết khấu').prop('disabled', false);
                }
            });
        });
    });

</script>
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on("click", "#getproducts", function () {
            $('#getproducts').html('<i class="fa fa-sync-alt fa-spin"></i> Đang Lấy Danh Sách Sản Phẩm').prop('disabled', true);
            $.ajax({
                url: "<?= BASE_URL('backend/recharge/controllers/product.php'); ?>",
                method: "POST",
                data: {
                    action: 'getproducts',
                },
                success: function (response) {
                    $("#thongbao").html(response);
                    $('#getproducts').html('<i class="fa fa-arrow-right"></i> Lấy danh sách sản phẩm từ web mẹ').prop('disabled', false);
                }
            });
        });
    });

</script>
<script type="text/javascript">
    function updateForm(id) {
        $.ajax({
            url: "<?= BASE_URL("backend/recharge/controllers/updateForm.php"); ?>",
            method: "POST",
            dataType: "JSON",
            data: {
                table: 'rechargews_items',
                id: id,
                sort: $("#sort" + id).val(),
                status_items: $("#status_items" + id).prop("checked") ? 1 : 0, 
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
<script type="text/javascript">
function RemoveRow(id, name) {
    cuteAlert({
        type: "question",
        title: "CẢNH BÁO",
        message: "Bạn có chắc chắn muốn xóa " + name + " không ?",
        confirmText: "Đồng Ý",
        cancelText: "Hủy"
    }).then((e) => {
        if (e) {
            postRemove(id);
        }
    })
}
function postRemove(id) {
    $.ajax({
        url: "<?=BASE_URL('backend/recharge/controllers/product.php');?>",
        type: 'POST',
        dataType: "JSON",
        data: {
            action: 'remove',
            id: id
        },
        success: function(response) {
            if (response.status == 'success') {
                cuteToast({
                    type: "success",
                    message: "Đã xóa thành công item " + id,
                    timer: 3000
                });
            } else {
                cuteToast({
                    type: "error",
                    message: "Đã xảy ra lỗi khi xoá item " + id,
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