<?php
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../config/userhelpers.php");

if (empty($_GET['id'])) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}
$id_recharge = xss($_GET['id']);

$recharge = $IULA->get_row(" SELECT * FROM `rechargews_order` WHERE `id` = '$id_recharge'  ");

if (!$recharge) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}

?>
<script>
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

<form method="POST" action="<?= BASE_URL("admin/recharge/orders"); ?>" accept-charset="UTF-8">
    <input name="id_recharge" type="hidden" value="<?= $recharge['id']; ?>">

    <div class="modal-header">
        <h5 class="modal-title" id="rechargeModal">
            Đơn hàng: <?= $recharge['order_code']; ?>
            <?php if ($recharge['status'] != 'none'): ?>
                <label class="badge badge-module badge-success">Đã thanh toán</label>
            <?php else: ?>
                <label class="badge badge-module badge-danger">Chưa thanh toán</label>
            <?php endif; ?>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div id="modalContent" class="modal-body">
        <div class="row">
            <div class="col-md-4">
                <label class="col-form-label font-weight-bold">ĐƠN HÀNG</label>
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <tbody>
                        <tr>
                            <td>Sản phẩm:</td>
                            <td><?= $recharge['name']; ?></td>
                        </tr>
                        <tr>
                            <td>Số lượng:</td>
                            <td><?= $recharge['name']; ?></td>
                        </tr>
                        <tr>
                            <td>NCC:</td>
                            <td><?= $_ENV['LINK_WEB_TOPUP']; ?></td>
                        </tr>
                        <tr>
                            <td>Khách hàng:</td>
                            <td>
                                <?= getUserInfoShort($recharge['user_id'], $IULA); ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Hình thức thanh toán:</td>
                            <td>Wallet_VND</td>
                        </tr>
                        <tr>
                            <td>Trạng thái:</td>
                            <td><?= status_order($recharge['status']); ?></td>
                        </tr>
                        <tr>
                            <td>Ngày mua/Cập nhật:</td>
                            <td><?= $recharge['created_at']; ?> <br> <?= $recharge['updated_at']; ?></td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="col-md-8 table-responsive">

                <label class="col-form-label font-weight-bold">THÔNG TIN THẺ</label><br>
                <table class="table table-bordered table-module mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên</th>
                            <th>Mã nạp</th>
                            <th>Số tiền nạp</th>
                            <th>Hạn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        foreach ($IULA->get_list("SELECT * FROM `rechargews_order` WHERE `id` =  '" . $recharge['id'] . "'ORDER BY id DESC") as $listcard) { ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $listcard['name']; ?></td>
                                <td>
                                    <?= $listcard['service_code']; ?>
                                </td>
                                <td>
                                    <?= number_format($listcard['price']); ?>
                                </td>
                                <td>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <br>
                <textarea name="" placeholder="Log đơn chi tiết"
                    class="form-control"><?= $recharge['admin_note']; ?></textarea>
                <br><label class="font-weight-bold">GHI CHÚ CHO KHÁCH HÀNG</label><br>
                <div class="row row5 rowmb3">
                    <div class="col-lg col-md-3 col-6">
                        <input class="form-control" name="client_note" value="<?= $recharge['client_note']; ?>">
                    </div>
                    <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                        <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="LUUTHE"
                            data-toggle="tooltip" title="Chỉ lưu chi chú cho đơn hàng">
                            <span class="fal fa-save"></span>
                            Lưu ghi chú
                        </button>
                        <button class="btn btn-outline-success btn-small m-1 my-md-0" type="submit" name="submit"
                            value="EPHOANTHANH" data-toggle="tooltip"
                            title="Lưu ghi chú và ép đơn hàng thành hoàn thành. KHÔNG tạo mua hàng từ API hoặc KHO!">
                            <span class="fal fa-save"></span>
                            Ép hoàn thành
                        </button>
                    </div>
                </div>
                <br>
            </div>

            <div class="col-md-12" style="margin-top: 20px">
                <div class="float-left">
                    <button type="submit" name="submit" value="huyvakhonghoan" class="btn btn-outline-danger"
                        data-toggle="tooltip" title="Chỉ hủy đơn hàng và không thực hiện hoàn tiền!"
                        onclick="return confirm('Bạn có chắc chắn muốn hủy không hoàn?')">Hủy KHÔNG hoàn tiền
                    </button>
                    <button type="submit" name="submit" value="xoadon" class="btn btn-danger" data-toggle="tooltip"
                        title="Xóa và không thực hiện hành động gì tiếp theo!"
                        onclick="return confirm('Bạn lưu ý, tất cả các đơn hàng con có cùng mã hóa đơn <?= $recharge['order_code']; ?> cũng sẽ bị xóa. Bạn có chắc chắn?')">
                        Xóa đơn
                    </button>
                    <button type="submit" name="submit" value="huyvahoantien" class="btn btn-danger"
                        data-toggle="tooltip"
                        title="Hủy và hoàn tiền cho đơn hàng con này. Lưu ý nếu có nhiều đơn cùng hóa đơn sẽ không được hoàn."
                        onclick="return confirm('Bạn có chắc chắn hủy và hoàn?')">Hủy & hoàn tiền
                    </button>

                    <button type="submit" name="submit" value="LAYLAITHE" class="btn btn-warning" data-toggle="tooltip"
                        title="Tải lại thẻ từ nhà cung cấp nếu lỗi do không lấy được thẻ, không phát sinh thanh toán">Lấy
                        lại đơn
                    </button>
                </div>
                <div class="float-right">
                    <button type="submit" name="submit" value="taomoivahoanthanh" class="btn btn-success"
                        data-toggle="tooltip"
                        title="Web sẽ tạo yêu cầu lấy THẺ MỚI từ kho và hoàn thành đơn hàng này.">Hoàn thành đơn hàng
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-toggle="tooltip"
                        title="Đóng cửa sổ!">
                        Đóng
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>