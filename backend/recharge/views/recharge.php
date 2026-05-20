<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");
require_once(__DIR__ . "/../../../config/userhelpers.php");

$sotin1trang = 50;
if (!empty($_GET['page'])) {
    $page = xss(intval($_GET['page']));
} else {
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;


$where = ' `id` > 0 ';
$username = '';
$email = '';
$service_code = '';
$status = '';
$user_id = '';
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
if (!empty($_GET['status'])) {
    $status = xss($_GET['status']);
    $where .= " AND `status` = '$status'";
}
if (!empty($_GET['from_date'])) {
    $from_date = xss($_GET['from_date']);

    $where .= " AND `created_at` >= '$from_date'";
}
if (!empty($_GET['to_date'])) {
    $to_date = xss($_GET['to_date']);

    $where .= " AND `created_at` <= '$to_date'";
}

if (isset($_POST['submit']) && is_numeric($_POST['id_chargings'])) {
    require_once(__DIR__ . "/../../../backend/chargings/controllers/chargings.php");
}




$order = " SELECT * FROM `rechargews_order` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";

?>
<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">
                        Đổi thẻ cào </div>
                </div>
                <div class="cpanel-heading_links">
                    <?php
                    require_once(__DIR__ . "/../../../backend/chargings/views/heading_links.php");
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade modal-module" id="ChargingModal">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div id="CharigngAjaxContent"></div>
            </div>
        </div>
    </div>

    <div class="cpanel-wrap">
        <div class="mb-2">
            <div class="form-m1 form-m1_filter">
                <form action="<?= BASE_URL('admin/recharge'); ?>" name="formSearch" method="GET">
                    <div class="row row5 rowmb3">
                        <div class="col-lg col-md-3 col-6">
                            <select name="service_code" class="form-control">
                                <option value="">-- Mã dịch vụ --</option>
                                <?php foreach ($IULA->get_list("SELECT * FROM `rechargews_items` WHERE `status` = '1'") as $item) { ?>
                                    <option value="<?= $item['service_code']; ?>"><?= $item['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-lg col-md-3 col-6">
                            <select name="status" class="form-control">
                                <option value="">-- Trạng thái --</option>
                                <option value="completed">Hoàn thành</option>
                                <option value="pending">Chờ nạp</option>
                                <option value="processing">Đang nạp</option>
                                <option value="none">Nháp</option>
                                <option value="failed">Thất bại</option>
                                <option value="canceled">Đã hủy</option>
                            </select>
                        </div>

                        <div class="col-lg col-md-3 col-6">
                            <input class="form-control" value="" name="order_code" placeholder="Mã đơn">
                        </div>

                        <div class="col-lg col-md-3 col-6">
                            <input class="form-control" value="<?= $user_id; ?>" name="user_id"
                                placeholder="Mã khách hàng">
                        </div>
                        <div class="col-lg col-md-3 col-6">
                            <div class="position-relative z-index-2">
                                <input class="form-control" value="" name="from_date" type="date">
                                <div class="icon-ios"></div>
                            </div>
                        </div>
                        <div class="col-lg col-md-3 col-6">
                            <div class="position-relative z-index-2">
                                <input class="form-control" value="" name="to_date" type="date">
                                <div class="icon-ios"></div>
                            </div>
                        </div>
                        <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                            <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit"
                                value="filter">
                                <span class="fal fa-search"></span>
                                Tìm kiếm
                            </button>
                            <a class="btn btn-danger btn-small m-1 my-md-0" href="<?= BASE_URL('admin/recharge'); ?>">
                                <i class="fa fa-trash"></i>
                                Bỏ lọc
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                    <tr>
                        <th width="5px;"><input type="checkbox" name="check_all" id="check_all" value="option1"></th>
                        <th class="text-center">Mã đơn</th>
                        <th class="text-center">Xử lý</th>
                        <th class="text-center">Thuê bao</th>
                        <th class="text-center">Mã dịch vụ</th>
                        <th class="text-center">Sản phẩm</th>
                        <th class="text-center">Ncc</th>
                        <th class="text-center">Yêu cầu</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-center">Chiết khấu</th>
                        <th class="text-center">Thành tiền</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Khách hàng</th>
                        <th class="text-center">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($IULA->get_list($order))) { ?>
                        <tr>
                            <td colspan="17" class="text-center alert alert-info">Không có dữ liệu!</td>
                        </tr>
                    <?php } else { ?>
                        <?php foreach ($IULA->get_list($order) as $card) { ?>
                            <tr class="irow" data-id="<?= $card['id']; ?>">
                                <td><input type="checkbox" data-id="<?= $card['id']; ?>" name="checkbox" class="checkbox"
                                        value="<?= $card['id']; ?>" /></td>
                                <td class="text-center"><?= $card['order_code']; ?></td>
                                <td class="text-center"><span class=" btn btn-success edit-charging-btn btn-sm" data-id="<?=$card['id'];?>"><i class="fas fa-cogs"></i> Chi tiết</span> </td>
                                <td class="text-center" style="white-space: nowrap;"><?php
                                $data = json_decode($card['account_info'], true);
                                if (is_array($data)) {
                                    foreach ($data as $key => $value) {
                                        echo htmlspecialchars($key) . ': <strong>' . htmlspecialchars($value) . '</strong>';
                                    }
                                }
                                ?></td>
                                <td><?= $card['service_code']; ?></td>
                                <td><?= $card['name']; ?></td>
                                <td> <?php if ($card['type'] == 'api') { ?>
                                        <?= $_ENV['LINK_WEB_ME']; ?>
                                    <?php } else { ?>
                                        Local
                                    <?php } ?>
                                </td>
                                <td><span class="text-success"
                                        style="font-size: 13px"><?= number_format($card['price']); ?></span>
                                </td>
                                <td><?= $card['qty']; ?></td>
                                <td><?= $card['discount']; ?>%</td>
                                <td><?= format_cash($card['price_after'] ?? 0); ?></td>
                                <td><?= status_order($card['status']); ?></td>
                                <td><?= getUserInfoShort($card['user_id'], $IULA); ?></td>
                                <td><?= $card['created_at']; ?> <br> <span class="text-success"
                                        style="font-size: 13px"><?= $card['updated_at']; ?></span></td>

                            </tr>
                        <?php } ?>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="17">
                            <button class="btn btn-danger btn-sm" type="button" onclick="deleteConfirm()"
                                name="btn_delete"><i class="fas fa-trash mr-1"></i>Delete</button>
                            <div class="float-right">
                                Yêu cầu nạp:
                                <strong>
                                    <?php

                                    $sumPostValue = $IULA->get_row("SELECT SUM(`price`) FROM `rechargews_order` WHERE  $where")['SUM(`price`)'];
                                    echo format_cash($sumPostValue) . 'đ';

                                    ?>
                                </strong> | Tổng trả:
                                <strong>
                                    <?php

                                    $sumPostValue = $IULA->get_row("SELECT SUM(`price_after`) FROM `rechargews_order` WHERE  $where")['SUM(`price_after`)'];
                                    echo format_cash($sumPostValue) . 'đ';

                                    ?>
                                </strong>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="row align-items-center justify-content-between mt-3">
            <div class="col-sm-6">
                <div class="section-pagination">
                    <ul class="pagination" role="navigation">

                        <?php
                        $total = $IULA->num_rows(" SELECT * FROM `rechargews_order` WHERE $where ORDER BY id DESC ");
                        if ($total > $sotin1trang) {
                            echo '<center>' . pagination(BASE_URL("admin/recharge?service_code=$service_code&status=$status&user_id$user_id&from_date=$from_date&to_date=$to_date&submit=filter&"), $from, $total, $sotin1trang) . '</center>';
                        } ?>
                    </ul>

                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function () {
            $(".edit-charging-btn").click(function () {
                var id = $(this).attr('data-id');
                $("#CharigngAjaxContent").html('');
                $.get("<?= BASE_URL("admin/recharge/ajax"); ?>/" + id, function (data) {
                    $("#CharigngAjaxContent").html(data);
                });
                $("#ChargingModal").modal();
            });
        });

        $(document).ready(function () {
            $('#check_all').on('click', function () {
                if (this.checked) {
                    $('.checkbox').each(function () {
                        this.checked = true;
                    });
                } else {
                    $('.checkbox').each(function () {
                        this.checked = false;
                    });
                }
            });
            $('.checkbox').on('click', function () {
                if ($('.checkbox:checked').length == $('.checkbox').length) {
                    $('#check_all').prop('checked', true);
                } else {
                    $('#check_all').prop('checked', false);
                }
            });
        });
        function deleteConfirm() {
            var result = confirm("Bạn có thực sự muốn xóa các bản ghi đã chọn?");
            if (result) {
                var checkbox = document.getElementsByName('checkbox');
                for (var i = 0; i < checkbox.length; i++) {
                    if (checkbox[i].checked === true) {
                        postRemove(checkbox[i].value);
                    }
                }
                location.reload();
            }
        }



        function postRemove(id) {
            $.ajax({
                url: "<?= BASE_URL('backend/recharge/controllers/product.php'); ?>",
                type: 'POST',
                dataType: "JSON",
                data: {
                    action: 'remove_order',
                    id: id
                },
                success: function (response) {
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



    <script type="text/javascript">
        var clipboard = new ClipboardJS('.copycode');
        clipboard.on('success', function (e) {
            console.log(e);

        });
        clipboard.on('error', function (e) {
            console.log(e);
        });
    </script>
    <?php
    require_once(__DIR__ . "/../../../backend/page/views/footer.php");
    ?>