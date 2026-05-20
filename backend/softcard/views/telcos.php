<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");

if (isset($_POST['partner_key'])) {
    $IULA->update("options", array(
        'value' => xss($_POST['partner_key'])
    ), " `name` = 'partner_key_muathe' ");
}

if (isset($_POST['partner_id'])) {
    $IULA->update("options", array(
        'value' => xss($_POST['partner_id'])
    ), " `name` = 'partner_id_muathe' ");
}

if (isset($_POST['sovi_webme'])) {
    $IULA->update("options", array(
        'value' => xss($_POST['sovi_webme'])
    ), " `name` = 'sovi_webme' ");
}

// Xử lý tìm kiếm
$search = isset($_GET['search']) ? xss($_GET['search']) : '';
$where_clause = $search ? " WHERE `name` LIKE '%$search%'" : '';

// Phân trang
$items_per_page = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Tổng số bản ghi
$total_items = $IULA->get_row("SELECT COUNT(*) as total FROM `softcard_items`$where_clause")['total'];
$total_pages = ceil($total_items / $items_per_page);

// Lấy dữ liệu theo trang và tìm kiếm
$query = "SELECT * FROM `softcard_items`$where_clause ORDER BY service_code ASC LIMIT $offset, $items_per_page";
$items = $IULA->get_list($query);
?>

<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Các loại thẻ
                    </div>
                    <div class="heading-button">
                        <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới</a>
                    </div>
                </div>
                <div class="cpanel-heading_links">
                    <?php require_once(__DIR__ . "/../../../backend/softcard/views/heading_links.php"); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="cpanel-wrap">
        <div class="row row5">
            <div class="card-body p-3">
                <div class="alert alert-info">
                    Sau khi chỉnh chiết khấu, các user đang có thẻ đó trong giỏ hàng sẽ bị gỡ ra khỏi giỏ để tính lại tiền<br>
                    Mẹo: Nên dùng máy tính Ctrl + V để set chiết khấu nhanh nhất có thể
                </div>

                <!-- Form tìm kiếm -->
                <div class="mb-3">
                    <form method="GET" action="">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Tìm kiếm theo tên loại thẻ" value="<?=htmlspecialchars($search);?>">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Tìm</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Code/value</th>
                                <th>Tên</th>
                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                <th>Trạng thái</th>
                                <th>Set CK Nhanh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($items as $row) { ?>
                                <tr onchange="updateForm(`<?=$row['id'];?>`)">
                                    <td><b style="color:blue;"><?=$row['service_code'];?></b> | <b style="color: red;"><?=format_cash($row['value']);?></b></td>
                                    <td><b><input style="color: green;" type="text" name="<?=$row['id'];?>" id="name<?=$row['id'];?>" value="<?=$row['name'];?>" class="form-control" ></b></td>
                                    <td><b><input style="color: green;" type="text" name="<?=$row['id'];?>" id="ck_giam_nhom1<?=$row['id'];?>" value="<?=$row['ck_giam_nhom1'];?>" class="form-control" ></b></td>
                                    <td><b><input style="color: green;" type="text" name="<?=$row['id'];?>" id="ck_giam_nhom2<?=$row['id'];?>" value="<?=$row['ck_giam_nhom2'];?>" class="form-control" ></b></td>
                                    <td><b><input style="color: green;" type="text" name="<?=$row['id'];?>" id="ck_giam_nhom3<?=$row['id'];?>" value="<?=$row['ck_giam_nhom3'];?>" class="form-control" ></b></td>
                                    <td><b><input style="color: green;" type="text" name="<?=$row['id'];?>" id="ck_giam_nhom4<?=$row['id'];?>" value="<?=$row['ck_giam_nhom4'];?>" class="form-control" ></b></td>
                                    <td>
                                        <div class="custom-control custom-switch custom-switch-off-light custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" id="status_muathe<?=$row['id'];?>" name="<?=$row['id'];?>" <?php if ($row['status'] == '1') { echo 'checked'; } ?>>
                                            <label class="custom-control-label" for="status_muathe<?=$row['id'];?>"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="setQuickDiscount('<?=$row['service_code'];?>')">Set Nhanh</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Phân trang -->
                <?php if ($total_pages > 1) { ?>
                    <div class="col-sm-6">
                        <div class="section-pagination">
                            <ul class="pagination" role="navigation">
                                <center>
                                    <div class="paging_simple_numbers">
                                        <ul class="pagination">
                                            <?php if ($page > 1) { ?>
                                                <li class="paginate_button page-item previous">
                                                    <a class="page-link" href="<?=BASE_URL("admin/softcard/telcos?page=" . ($page - 1) . ($search ? "&search=" . urlencode($search) : ""));?>">Previous</a>
                                                </li>
                                            <?php } ?>

                                            <?php 
                                            $range = 2;
                                            $start = max(1, $page - $range);
                                            $end = min($total_pages, $page + $range);

                                            for ($i = $start; $i <= $end; $i++) { ?>
                                                <li class="paginate_button page-item <?php if ($i == $page) echo 'active'; ?>">
                                                    <a class="page-link" href="<?=BASE_URL("admin/softcard/telcos?page=$i" . ($search ? "&search=" . urlencode($search) : ""));?>"><?=$i;?></a>
                                                </li>
                                            <?php } ?>

                                            <?php if ($page < $total_pages) { ?>
                                                <li class="paginate_button page-item">
                                                    <a class="page-link" href="<?=BASE_URL("admin/softcard/telcos?page=" . ($page + 1) . ($search ? "&search=" . urlencode($search) : ""));?>">Next</a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </center>
                            </ul>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        function updateForm(id) {
            $.ajax({
                url: "<?=BASE_URL("backend/softcard/controllers/updateForm.php");?>",
                method: "POST",
                dataType: "JSON",
                data: {
                    table: 'chiet_khau_ban_the',
                    id: id,
                    name: $("#name" + id).val(),
                    ck_giam_nhom1: $("#ck_giam_nhom1" + id).val(),
                    ck_giam_nhom2: $("#ck_giam_nhom2" + id).val(),
                    ck_giam_nhom3: $("#ck_giam_nhom3" + id).val(),
                    ck_giam_nhom4: $("#ck_giam_nhom4" + id).val(),
                    status_muathe: $("#status_muathe" + id).prop("checked") ? 1 : 0,
                },
                success: function(response) {
                    if (response.status == 'success') {
                        cuteToast({
                            type: "success",
                            message: response.msg,
                            timer: 1000
                        });
                    } else {
                        cuteAlert({
                            type: "error",
                            title: "Error",
                            message: response.msg,
                            buttonText: "Okay"
                        });
                    }
                },
                error: function() {
                    alert("Có lỗi xảy ra, vui lòng thử lại!");
                    location.reload();
                }
            });
        }

        function setQuickDiscount(service_code) {
            var ck1 = prompt("Nhập chiết khấu cho <?=$IULA->site('ten_nhom_ck_1');?> (VD: 1):", "1");
            var ck2 = prompt("Nhập chiết khấu cho <?=$IULA->site('ten_nhom_ck_2');?> (VD: 2):", "2");
            var ck3 = prompt("Nhập chiết khấu cho <?=$IULA->site('ten_nhom_ck_3');?> (VD: 3):", "3");
            var ck4 = prompt("Nhập chiết khấu cho <?=$IULA->site('ten_nhom_ck_4');?> (VD: 4):", "4");

            if (ck1 !== null && ck2 !== null && ck3 !== null && ck4 !== null) {
                $.ajax({
                    url: "<?=BASE_URL("backend/softcard/controllers/updateForm.php");?>",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        table: 'chiet_khau_ban_the_quick',
                        service_code: service_code,
                        ck_giam_nhom1: ck1,
                        ck_giam_nhom2: ck2,
                        ck_giam_nhom3: ck3,
                        ck_giam_nhom4: ck4
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            cuteToast({
                                type: "success",
                                message: response.msg,
                                timer: 1000
                            });
                            location.reload(); // Tải lại trang để cập nhật dữ liệu
                        } else {
                            cuteAlert({
                                type: "error",
                                title: "Error",
                                message: response.msg,
                                buttonText: "Okay"
                            });
                        }
                    },
                    error: function() {
                        alert("Có lỗi xảy ra, vui lòng thử lại!");
                    }
                });
            }
        }
    </script>

<?php 
require_once(__DIR__ . "/../../../backend/page/views/footer.php");
?>