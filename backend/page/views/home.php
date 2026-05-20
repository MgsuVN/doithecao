<?php
    require_once(__DIR__."/../../../models/is_admin.php");
    $title = $IULA->site('title');
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Bảng quản trị        </div>
            </div>
    </div>                </div>
            </div>
                <div class="row row5">
        <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-6 col-12">
            <div class="cpanel-statistical_m1 card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card-title">Mua thẻ hôm nay</div>
                        </div>
                    </div>
                    <div class="card-text text-primary"> <?=format_cash($IULA->get_row("SELECT SUM(`total_price`) FROM `softcards_orders` WHERE `status` = 'completed' AND `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY  ")['SUM(`total_price`)']);?> </div>
                </div>
                <div class="card-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
            </div>
        </div>
 <!--       <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
            <div class="cpanel-statistical_m1 card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card-title">Lãi MT</div>
                        </div>
                    </div>
                    <div class="card-text text-primary"> <?=format_cash($IULA->get_row("SELECT SUM(`profit`) FROM `softcards_orders` WHERE `status` = 'completed' AND `profit` > 0  AND YEAR(created_at) = ".date('Y')." AND MONTH(created_at) = ".date('m')." ")['SUM(`profit`)']);?>đ </div>
                </div>
                <div class="card-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
            </div>
        </div>-->
        <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
            <div class="cpanel-statistical_m1 card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card-title">Đổi thẻ hôm nay</div>
                        </div>
                    </div>
                    <div class="card-text text-primary"> <?=format_cash($IULA->get_row("SELECT SUM(`real_value`) FROM `chargings` WHERE `status` != '3' AND `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY  ")['SUM(`real_value`)']);?>  </div>
                </div>
                <div class="card-icon">
                    <i class="fas fa-sync-alt"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
            <div class="cpanel-statistical_m1 card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card-title">Số dư KH</div>
                        </div>
                    </div>
                    <div class="card-text text-primary"><?=format_cash($IULA->get_row("SELECT SUM(`money`) FROM `users` WHERE `money` > 0 ")['SUM(`money`)']);?></div>
                </div>
                <div class="card-icon">
                    <i class="fas fa-money-bill-alt"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
            <div class="cpanel-statistical_m1 card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card-title">Nạp hôm nay</div>
                        </div>
                    </div>
                    <div class="card-text text-primary"><?=format_cash($IULA->get_row("SELECT SUM(`pay_amount`) FROM `wallet_orders_naptien` WHERE `status` = 'completed' AND `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY  ")['SUM(`pay_amount`)']);?> </div>
                </div>
                <div class="card-icon">
                    <i class="fas fa-download"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
            <div class="cpanel-statistical_m1 card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card-title">Rút hôm nay</div>
                        </div>
                    </div>
                    <div class="card-text text-primary"><?=format_cash($IULA->get_row("SELECT SUM(`pay_amount`) FROM `wallet_orders_ruttien` WHERE `status` = 'completed' AND `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY  ")['SUM(`pay_amount`)']);?> </div>
                </div>
                <div class="card-icon">
                    <i class="fas fa-upload"></i>
                </div>
            </div>
        </div>
                    <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
                <div class="cpanel-statistical_m1 card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="card-title">Lãi tháng</div>
                            </div>
                        </div>
                        <div class="card-text text-primary"><?=format_cash($IULA->get_row("SELECT SUM(`profit`) FROM `chargings` WHERE `status` != '3' and `status` != '99'  AND YEAR(created_at) = ".date('Y')." AND MONTH(created_at) = ".date('m')." ")['SUM(`profit`)'] );?></div>
                    </div>
                    <div class="card-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
       <!--         <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
                <div class="cpanel-statistical_m1 card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="card-title">Lãi ngày</div>
                            </div>
                        </div>
                        <div class="card-text text-primary"><?=format_cash($IULA->get_row("SELECT SUM(`profit`) FROM `chargings` WHERE`status` != '3' and `status` != '99'  AND `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY")['SUM(`profit`)']);?>đ  </div>
                    </div>
                    <div class="card-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
                <div class="cpanel-statistical_m1 card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="card-title">Thẻ Tuần</div>
                            </div>
                        </div>
                    <div class="card-text text-primary"><?= format_cash($IULA->get_row("SELECT SUM(`real_value`) FROM `chargings` WHERE `status` != '3' AND WEEK(`created_at`) = WEEK(NOW())")['SUM(`real_value`)']); ?>đ   </div>
                    </div>
                    <div class="card-icon">
                          <i class="fas fa-sync-alt"></i>
                    </div>
                </div>
            </div>
             <div class="col-xl-1--7 col-lg-3 col-md-3 col-sm-3 col-6">
                <div class="cpanel-statistical_m1 card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="card-title">Tổng thẻ</div>
                            </div>
                        </div>
                    <div class="card-text text-primary"><?= format_cash($IULA->get_row("SELECT SUM(`real_value`) FROM `chargings` WHERE `status` != '3' ")['SUM(`real_value`)']); ?>đ   </div>
                    </div>
                    <div class="card-icon">
                         <i class="fas fa-sync-alt"></i>
                    </div>
                </div>
            </div>-->
            </div>
    <div class="row row5 mt-0">
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="cpanel-card card">
                <div class="card-header">
                    <div class="card-title">
                        Đơn nạp tiền
                    </div>
                    <div class="ml-auto d-flex align-items-center">
                        <div class="card-button ml-1">
                            <button type="button" class="card-button_icon" data-toggle="collapse"
                                    aria-expanded="true"
                                    data-target="#card-deposit">
                                <i class="fal fa-angle-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="collapse show" id="card-deposit">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module mb-0">
                                <thead>
                                <tr>
                                    <th>Đơn hàng</th>
                                    <th>Khách hàng</th>
                                    <th>Trạng thái</th>
                                </tr>
                                </thead>
                                <tbody>
                                     <?php
$wallet_orders_naptien_results = $IULA->get_list("SELECT * FROM `wallet_orders_naptien` ORDER BY id DESC LIMIT 10 ");
?>

<?php if (count($wallet_orders_naptien_results) > 0) { ?>
    <?php foreach ($wallet_orders_naptien_results as $wallet_orders_naptien) { ?>
        <tr>
            <td><?=$wallet_orders_naptien['order_code'];?> <br>
                <small class="text-muted"><?=$wallet_orders_naptien['created_at'];?> </small>
                <br>
                <strong class="text-success"><?=format_cash($wallet_orders_naptien['net_amount']);?>đ</strong>
            </td>
            <td><?=getUserInfoShort($wallet_orders_naptien['user_id'], $IULA);?></td>
            <td class="text-center">
                <?=status_order($wallet_orders_naptien['status']);?> 
            </td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="3">
            <p class="alert text-center">Không có dữ liệu!</p>
        </td>
    </tr>
<?php } ?>

                                                                                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?=BASE_URL('admin/wallets/orderdeposit');?>">Xem thêm</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="cpanel-card card">
                <div class="card-header">
                    <div class="card-title">
                        Đơn rút tiền
                    </div>
                    <div class="ml-auto d-flex align-items-center">
                        <div class="card-button ml-1">
                            <button type="button" class="card-button_icon" data-toggle="collapse"
                                    aria-expanded="true"
                                    data-target="#card-withdraw">
                                <i class="fal fa-angle-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="collapse show" id="card-withdraw">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module mb-0">
                                <thead>
                                <tr>
                                    <th>Đơn hàng</th>
                                    <th>Khách hàng</th>
                                    <th>Trạng thái</th>
                                </tr>
                                </thead>
                                <tbody>
                                    
                                   <?php
$i = 0;
$dataExists = false; // Flag to check if there is any data

foreach ($IULA->get_list("SELECT * FROM `wallet_orders_ruttien` WHERE (`status` = 'pending' OR `status` = 'hold' OR `status` = 'processing') ORDER BY id DESC LIMIT 10") as $wallet_orders_ruttien) {
    $dataExists = true; // Set the flag to true since there is at least one record
    ?>
    <tr>
        <td>
            <?=$wallet_orders_ruttien['order_code'];?> <br>
            <small class="text-muted"><?=$wallet_orders_ruttien['created_at'];?></small>
            <br>
            <strong class="text-success"><?=format_cash($wallet_orders_ruttien['pay_amount']);?>đ</strong>
        </td>
        <td><?=getUserInfoShort($wallet_orders_ruttien['user_id'], $IULA);?></td>
        <td class="text-center">
            <?=status_order($wallet_orders_ruttien['status']);?>
        </td>
    </tr>
<?php }?>

<?php
// Check if there is no data
if (!$dataExists) {
    ?>
    <tr>
        <td colspan="3">
            <p class="alert text-center">Không có dữ liệu!</p>
        </td>
    </tr>
<?php }?>

                                                                                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?=BASE_URL('admin/wallets/orderwithdraw');?>">Xem thêm</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="cpanel-card card">
                <div class="card-header">
                    <div class="card-title">
                        Chuyển số dư
                    </div>
                    <div class="ml-auto d-flex align-items-center">
                        <div class="card-button ml-1">
                            <button type="button" class="card-button_icon" data-toggle="collapse"
                                    aria-expanded="true"
                                    data-target="#card-transfer">
                                <i class="fal fa-angle-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="collapse show" id="card-transfer">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module mb-0">
                                <thead>
                                <tr>
                                    <th>Đơn hàng</th>
                                    <th>Khách hàng</th>
                                    <th>Số tiền</th>
                                </tr>
                                </thead>
                                <tbody>
                                     <?php
$wallet_history_transfer_results = $IULA->get_list("SELECT * FROM `wallet_history` WHERE `type` = 'transfer' ORDER BY id DESC LIMIT 10 ");
?>

<?php if (count($wallet_history_transfer_results) > 0) { ?>
    <?php foreach ($wallet_history_transfer_results as $wallet_orders_transfer) {
        if ($wallet_orders_transfer['user_id_nhan'] == null) {
            continue;
        }
        ?>
        <tr>
            <td><?=$wallet_orders_transfer['order_code'];?> <br>
                <small class="text-success"> (PAY_SUCCESS)</small>
                <br>
                <small class="text-muted"><?=$wallet_orders_transfer['created_at'];?>
                    | <?=$wallet_orders_transfer['ip'];?></small>
                <br>
                <small class="text-success"><?=$wallet_orders_transfer['message'];?></small>
            </td>
            <td class="text-center">
                <?=getUserInfoShort($wallet_orders_transfer['user_id'], $IULA);?>
                <br><strong class="text-danger"><i class="fa fa-arrow-down"></i></strong><br><?=getUserInfoShort($wallet_orders_transfer['user_id_nhan'], $IULA);?>
            </td>
            <td class="text-center">
                <label class="badge badge-module badge-success"><?=format_cash($wallet_orders_transfer['sotienthaydoi']);?> VND</label>
            </td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="3">
            <p class="alert text-center">Không có dữ liệu!</p>
        </td>
    </tr>
<?php } ?>

                                                                                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?=BASE_URL('admin/wallets/transaction');?>">Xem thêm</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="cpanel-card card">
                <div class="card-header">
                    <div class="card-title">
                        Người dùng
                    </div>
                    <div class="ml-auto d-flex align-items-center">
                                <span class="badge badge-module_sm badge-success ml-1">
                                    Hôm nay
                                    <span class="badge badge-light"> <?=$IULA->num_rows("SELECT * FROM `users`  WHERE `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY ") ?: 0;?></span>
                                </span>
                        <span class="badge badge-module_sm badge-primary ml-1">
                                    Tổng
                                    <span class="badge badge-light"><?=$IULA->num_rows("SELECT * FROM `users` ");?></span>
                                </span>
                        <div class="card-button ml-1">
                            <button type="button" class="card-button_icon" data-toggle="collapse"
                                    aria-expanded="true"
                                    data-target="#card-users">
                                <i class="fal fa-angle-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="collapse show" id="card-users">
                    <div class="card-body">
                        <table class="table table-bordered table-striped table-module mb-0">
                            <thead>
                            <tr>
                                <th>Tên</th>
                                <th>Email</th>
                                <th>2FA</th>
                            </tr>
                            </thead>
                            <tbody>
                              <?php
$users_results = $IULA->get_list("SELECT * FROM `users` ORDER BY id DESC LIMIT 10 ");
?>

<?php if (count($users_results) > 0) { ?>
    <?php foreach ($users_results as $row_users) { ?>
        <tr>
            <td><?=getUserInfoShort($row_users['id'], $IULA);?></td>
            <td>
                <p class="text-13px"><i class="fas fa-envelope text-danger"></i> <?=$row_users['email'];?>
                </p>
            </td>
            <td>
                <?=$row_users['twofactor'];?> 
            </td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="3">
            <p class="alert text-center">Không có dữ liệu!</p>
        </td>
    </tr>
<?php } ?>

                                       </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?=BASE_URL('admin/users/list');?>">Xem thêm</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-12 col-lg-3">
            <div class="cpanel-card card">
                <div class="card-header">
                    <div class="card-title">
                        Đổi thẻ cào
                    </div>
                    <div class="ml-auto d-flex align-items-center">
                        <div class="card-button ml-1">
                            <button type="button" class="card-button_icon" data-toggle="collapse"
                                    aria-expanded="true"
                                    data-target="#card-charging">
                                <i class="fal fa-angle-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="collapse show" id="card-charging">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module mb-0">
                                <thead>
                                <tr>
                                    <th>Loại thẻ</th>
                                    <th>Thông tin thẻ</th>
                                    <th>Trạng thái</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
$chargings_results = $IULA->get_list("SELECT * FROM `chargings` WHERE `status` = '99' ORDER BY id DESC LIMIT 10 ");
?>

<?php if (count($chargings_results) > 0) { ?>
    <?php foreach ($chargings_results as $row_chargings) { ?>
        <tr>
            <td><?=$row_chargings['telco'];?> <br>
                <small class="text-muted"><?=$row_chargings['created_at'];?></small>
            </td>
            <td><?=$row_chargings['code'];?> <br> <strong><?=$row_chargings['serial'];?></strong></td>
            <td class="text-center">
                <?=status_chargings($row_chargings['status']);?>
            </td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="3">
            <p class="alert text-center">Không có dữ liệu!</p>
        </td>
    </tr>
<?php } ?>

                                                                                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?=BASE_URL('admin/chargings/doithecao');?>">Xem thêm</a>
                </div>
            </div>
        </div>


        <div class="col-12 col-md-12 col-lg-5">
            <div class="cpanel-card card">
                <div class="card-header">
                    <div class="card-title">
                        Mã thẻ cào
                    </div>
                    <div class="ml-auto d-flex align-items-center">
                        <div class="card-button ml-1">
                            <button type="button" class="card-button_icon" data-toggle="collapse"
                                    aria-expanded="true"
                                    data-target="#card-softcard">
                                <i class="fal fa-angle-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="collapse show" id="card-softcard">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module mb-0">
                                <thead>
                                <tr>
                                    <th>Khách hàng</th>
                                    <th>Số tiền</th>
                                    <th>Sản phẩm</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày tạo</th>
                                </tr>
                                </thead>
                                <tbody>
                               <?php
$softcards_orders_results = $IULA->get_list("SELECT * FROM `softcards_orders` WHERE `status` != 'none' ORDER BY id DESC LIMIT 10 ");
?>

<?php if (count($softcards_orders_results) > 0) { ?>
    <?php foreach ($softcards_orders_results as $row_softcards_orders) { ?>
        <tr>
            <td><?=getUserInfoShort($row_softcards_orders['user_id'], $IULA);?></td>
            <td><?=format_cash($row_softcards_orders['total_price']);?>đ</td>
            <td><?=$row_softcards_orders['qty'];?> x <?=$row_softcards_orders['name'];?></td>
            <td class="text-center">
                <?=status_order($row_softcards_orders['status']);?>
            </td>
            <td><?=$row_softcards_orders['created_at'];?></td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="5">
            <p class="alert text-center">Không có dữ liệu!</p>
        </td>
    </tr>
<?php } ?>

                                                                                                    </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                    <a href="<?=BASE_URL('admin/softcard/orders');?>">Xem thêm</a>
                    </div>
                </div>
            </div>
        </div>

 

    </div>
        </div>
        
        
 <script type="text/javascript">
$.ajax({
    url: "<?=BASE_URL('backend/system/controllers/check-update.php');?>",
    type: "GET",
    dataType: "text",
    data: {},
    success: function(result) {
        var response = JSON.parse(result);
        if (response.status === "success") {
            cuteAlert({
                type: "question",
                title: "Hi <?=$getUser['name'];?> ",
                message: response.msg,
                confirmText: "Đồng Ý",
                cancelText: "Hủy",
            }).then((e) => {
                if (e) {
                window.location.href = "<?=BASE_URL('admin/system/update');?>";
                }
            });
        }
    }
});


</script>
       
        
        
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>