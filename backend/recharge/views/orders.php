<?php
$title = $base_url.$_SERVER['REQUEST_URI'];
require_once(__DIR__."/../../../models/is_admin.php");
require_once(__DIR__."/../../../backend/page/views/header.php");
require_once(__DIR__."/../../../backend/page/views/nav.php");
require_once(__DIR__."/../../../config/userhelpers.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checks = isset($_POST['check']) ? $_POST['check'] : array();
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'delete') {
        foreach ($checks as $check) {
            $id = xss($check);
            $isRemove = $IULA->remove("rechargews_order", " `id` = '$id' ");
        }
    }
}

$sotin1trang = 20;
$page = !empty($_GET['page']) ? xss(intval($_GET['page'])) : 1;
$from = ($page - 1) * $sotin1trang;

$where = " `id` > 1 ";
$status = '';
$user_id = '';
$service_code = '';
$value = '';
$order_code = '';
$to_date = '';
$from_date = '';

if (!empty($_GET['user_id'])) {
    $user_id = xss($_GET['user_id']);
    $where .= " AND `user_id` = '$user_id'";
}

if (!empty($_GET['service_code'])) {
    $service_code = xss($_GET['service_code']);
    $where .= " AND `service_code` = '$service_code'";
}

if (!empty($_GET['order_code'])) {
    $order_code = xss($_GET['order_code']);
    $where .= " AND `order_code` = '$order_code'";
}

if (!empty($_GET['status'])) {
    $status = xss($_GET['status']);
    $where .= " AND `status` = '$status'";
}

if (!empty($_GET['value'])) {
    $value = xss($_GET['value']);
    $where .= " AND `value` = '$value'";
}

if (!empty($_GET['from_date'])) {
    $from_date = xss($_GET['from_date']);
    $where .= " AND `created_at` >= '$from_date'";
}

if (!empty($_GET['to_date'])) {
    $to_date = xss($_GET['to_date']);
    $where .= " AND `created_at` <= '$to_date'";
}

if (isset($_POST['submit']) && is_numeric($_POST['id_recharge'])) {
    require_once(__DIR__."/../../../backend/recharge/controllers/recharge.php");
}

$list_rechargews_order = "SELECT * FROM `rechargews_order` WHERE $where ORDER BY id DESC LIMIT $from, $sotin1trang";
$menhgia = $IULA->get_row("SELECT SUM(`value`) FROM `rechargews_order` WHERE $where")['SUM(`value`)'];
$soluong = $IULA->get_row("SELECT SUM(`qty`) FROM `rechargews_order` WHERE $where AND (`status` = 'pending' OR `status` = 'completed')")['SUM(`qty`)'];
$thanhtien = $IULA->get_row("SELECT SUM(`total_price`) FROM `rechargews_order` WHERE $where AND (`status` = 'pending' OR `status` = 'completed')")['SUM(`total_price`)'];
?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">Đơn bán thẻ</div>
                </div>
                <div class="cpanel-heading_links"></div>
            </div>
        </div>
    </div>

    <div class="modal fade modal-module" id="rechargeModal">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div id="rechargeAjaxContent"></div>
            </div>
        </div>
    </div>

    <div class="cpanel-wrap">
        <div class="row">
            <div class="col-md-10">
                <div class="mb-2">
                    <div class="form-m1 form-m1_filter">
                        <form action="<?= BASE_URL('admin/recharge/orders'); ?>" name="formSearch" method="GET">
                            <div class="row row5 rowmb3">
                                <div class="col-lg col-md-3 col-6">
                                    <input class="form-control" value="<?= $order_code; ?>" name="order_code" placeholder="Hóa đơn">
                                </div>
                                <div class="col-lg col-md-3 col-6">
                                    <input class="form-control" value="<?= $user_id; ?>" name="user_id" placeholder="Mã khách hàng">
                                </div>
                                <div class="col-lg col-md-3 col-6">
                                    <select name="service_code" class="form-control">
                                        <option value="" selected="selected">-- Mã dịch vụ --</option>
                                        <option <?= $service_code == 'vietteltt' ? 'selected' : ''; ?> value="vietteltt">Viettel Trả Trước</option>
                                        <option <?= $service_code == 'viettelts' ? 'selected' : ''; ?> value="viettelts">Viettel Trả Sau</option>
                                        <option <?= $service_code == 'vinatt' ? 'selected' : ''; ?> value="vinatt">Vina Trả Trước</option>
                                        <option <?= $service_code == 'mobitt' ? 'selected' : ''; ?> value="mobitt"> Mobifone trả trước</option>
                                    </select>
                                </div>
                                <div class="col-lg col-md-3 col-6">
                                    <select name="value" class="form-control">
                                        <option value="" selected="selected">-- Mệnh giá --</option>
                                        <option <?= $value == '10000' ? 'selected' : ''; ?> value="10000">10.000đ</option>
                                        <option <?= $value == '20000' ? 'selected' : ''; ?> value="20000">20.000đ</option>
                                        <option <?= $value == '30000' ? 'selected' : ''; ?> value="30000">30.000đ</option>
                                        <option <?= $value == '50000' ? 'selected' : ''; ?> value="50000">50.000đ</option>
                                        <option <?= $value == '100000' ? 'selected' : ''; ?> value="100000">100.000đ</option>
                                        <option <?= $value == '200000' ? 'selected' : ''; ?> value="200000">200.000đ</option>
                                        <option <?= $value == '300000' ? 'selected' : ''; ?> value="300000">300.000đ</option>
                                        <option <?= $value == '500000' ? 'selected' : ''; ?> value="500000">500.000đ</option>
                                        <option <?= $value == '1000000' ? 'selected' : ''; ?> value="1000000">1.000.000đ</option>
                                        <option <?= $value == '2000000' ? 'selected' : ''; ?> value="2000000">2.000.000đ</option>
                                        <option <?= $value == '3000000' ? 'selected' : ''; ?> value="3000000">3.000.000đ</option>
                                        <option <?= $value == '5000000' ? 'selected' : ''; ?> value="5000000">5.000.000đ</option>
                                    </select>
                                </div>
                                <div class="col-lg col-md-3 col-6">
                                    <select name="provider" class="form-control">
                                        <option value="" selected="selected">-- Nhà cung cấp --</option>
                                        <option value=""><?= $_ENV['LINK_WEB_TOPUP']; ?></option>
                                    </select>
                                </div>
                                <div class="col-lg col-md-3 col-6">
                                    <select name="status" class="form-control">
                                        <option value="" selected="selected">-- Trạng thái --</option>
                                        <option <?= $status == 'completed' ? 'selected' : ''; ?> value="completed">Hoàn thành</option>
                                        <option <?= $status == 'pending' ? 'selected' : ''; ?> value="pending">Chờ xử lý</option>
                                        <option <?= $status == 'canceled' ? 'selected' : ''; ?> value="canceled">Đã hủy</option>
                                        <option <?= $status == 'none' ? 'selected' : ''; ?> value="none">Đang tạo</option>
                                    </select>
                                </div>
                                <div class="col-lg col-md-3 col-6">
                                    <div class="position-relative z-index-2">
                                        <input class="form-control" value="<?= $from_date; ?>" name="from_date" type="date">
                                        <div class="icon-ios"></div>
                                    </div>
                                </div>
                                <div class="col-lg col-md-3 col-6">
                                    <div class="position-relative z-index-2">
                                        <input class="form-control" value="<?= $to_date; ?>" name="to_date" type="date">
                                        <div class="icon-ios"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                                        <span class="fal fa-search"></span> Tìm kiếm
                                    </button>
                                    <a class="btn btn-danger btn-small m-1 my-md-0" href="<?= BASE_URL('admin/recharge/orders'); ?>">
                                        <i class="fa fa-trash"></i> Bỏ lọc
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <form action="<?= BASE_URL('admin/recharge/orders'); ?>" method="POST">
            <div class="table-responsive">
                <table class="table table-bordered table-module-white" id="table-rowspan">
                    <thead>
                        <tr>
                            <th class="text-center">
                                <input type="checkbox" class="mt-1 check-all" value="">
                            </th>
                            <th class="text-center">Stt</th>
                            <th class="text-center">Mã Đơn</th>
                            <th class="text-center">Thuê bao</th>
                            <th class="text-center">Mã dịch vụ</th>
                            <th class="text-center">Sản phẩm</th>
                            <th class="text-center">Số tiền nạp</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-center">Thực</th>
                            <th class="text-center">Đã nạp</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">NCC</th>
                            <th class="text-center">Chiết khấu</th>
                            <th class="text-center">Khách hàng</th>
                            <th class="text-center">Ngày Tạo</th>
                            <th class="text-center">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($IULA->get_list($list_rechargews_order) as $recharge) { ?>
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="mt-1 check-only" name="check[]" value="<?= $recharge['id']; ?>">
                            </td>
                            <td><?= $recharge['id']; ?></td>
                            <td class="dong"><?= $recharge['order_code']; ?></td>
                            <td><?= $recharge['phone']; ?></td>
                            <td><?= $recharge['service_code']; ?></td>
                            <td style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= $recharge['name']; ?></td>
                            <td><?= format_cash($recharge['value']); ?></td>
                            <td><?= $recharge['qty']; ?></td>
                            <td><?= format_cash($recharge['total_price']); ?>đ</td>
                            <td><?= format_cash($recharge['value']); ?></td>
                            <td><?= status_order($recharge['status']); ?></td>
                            <td><?= $_ENV['LINK_WEB_TOPUP']; ?></td>
                            <td><?= $recharge['discount']; ?></td>
                            <td><?= getUserInfoShort($recharge['user_id'], $IULA); ?></td>
                            <td><?= $recharge['created_at']; ?></td>
                            <td>
                                <div class="action-buttons text-center">
                                    <span class="btn btn-info edit-recharge-btn btn-sm" data-id="<?= $recharge['id']; ?>">
                                        <span><i class="fas fa-cogs"></i> Chi tiết</span>
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6">
                                <div class="float-right">
                                    Thành tiền:
                                    <strong><th><?= format_cash($menhgia) ?> đ</th></strong>
                                    <strong><th><?= format_cash($soluong) ?> Thẻ</th></strong>
                                    <strong><th><?= format_cash($thanhtien) ?> đ</th></strong>
                                    <th colspan="7"></th>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="row align-items-center justify-content-between mt-3">
                <div class="col-sm-6 mb-2 mb-sm-0">
                    <div class="form-m1">
                        <div class="form">
                            <div class="row row5 rowmb3 justify-content-center justify-content-sm-start">
                                <div class="col-5 col-sm-6 col-md-5 col-lg-4 col-xl-3">
                                    <select name="action" class="form-control" required>
                                        <option value="">-- Chọn thao tác --</option>
                                        <option value="delete">Xóa</option>
                                    </select>
                                </div>
                                <div class="col-4 col">
                                    <input name="module" value="rechargeorder" type="hidden">
                                    <button class="btn btn-primary btn-small" type="submit">
                                        <i class="fas fa-check-circle mr-1"></i> Thực hiện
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
                            $total = $IULA->num_rows("SELECT * FROM `rechargews_order` WHERE $where ORDER BY id DESC");
                            if ($total > $sotin1trang) {
                                echo '<center>' . pagination(BASE_URL("admin/recharge/orders?order_code=$order_code&user_id=$user_id&service_code=$service_code&value=$value&provider=&status=$status&from_date=$from_date&to_date=$to_date&submit=filter&"), $from, $total, $sotin1trang) . '</center>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
const handleRowspan = function () {
    let prevCell;
    let prevCellVal = '';
    let prevCellButton = '';
    let rowSpan = 1;

    $("#table-rowspan tbody tr").each(function () {
        let row = $(this);
        let firstCell = row.find('td.dong');
        let firstCellButton = row.find('td.dong-button');
        let firstCellVal = firstCell.text();

        if (firstCellVal === prevCellVal) {
            rowSpan++;
            if (prevCell) {
                prevCell.attr("rowspan", rowSpan);
                firstCell.remove();
                prevCellButton.attr("rowspan", rowSpan);
                firstCellButton.remove();
            }
        } else {
            prevCell = firstCell;
            prevCellVal = firstCellVal;
            prevCellButton = firstCellButton;
            rowSpan = 1;
        }
    });
}

$(function () {
    handleRowspan();
});

$(document).ready(function () {
    $(".edit-recharge-btn").click(function () {
        var id = $(this).attr('data-id');
        $.get("<?= BASE_URL('admin/recharges/ajax'); ?>/" + id, function (data) {
            $("#rechargeAjaxContent").html(data);
        });
        $("#rechargeModal").modal();
        return false;
    });
});
</script>

<?php
require_once(__DIR__."/../../../backend/page/views/footer.php");
?>
