<?php
  $sodonrut  =  $IULA->num_rows("SELECT * FROM `wallet_orders_ruttien`  WHERE  (`status` = 'pending' OR `status` = 'hold' OR `status` = 'processing') ") ?: 0;
  $sodonnap  =  $IULA->num_rows("SELECT * FROM `wallet_orders_naptien`  WHERE  (`status` = 'pending' OR `status` = 'hold' OR `status` = 'processing') ") ?: 0;
  $sothecho  =  $IULA->num_rows("SELECT * FROM `chargings` WHERE `status` = '99' ") ?: 0;
?>



<div class="modal fade modal-module" id="ModalAjax">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div id="ModalAjaxContent"></div>
        </div>
    </div>
</div>
<div class="template-cpanel" id="template-cpanel">
    <div class="cpanel-overlay" id="cpanel-overlay"></div>
    <div class="cpanel-sidebar">
        <div class="sidebar-header">
            <a href="<?=BASE_URL('admin');?>">
                <img src="<?=BASE_URL($IULA->site('logo'));?>" height="16" width="90" class="img-fluid">
            </a>
        </div>
        <div class="sidebar-body">
            <ul class="sidebar-body_menu" id="sidebar-menu">
    <li class="active">
        <a href="<?=BASE_URL('admin');?>">
            <span class="icon"><i class="fal fa-home-alt"></i></span>
            <span class="text">Bảng quản trị</span>
        </a>
    </li>

    <li>
        <a href="#collapse-softcard" data-toggle="collapse">
            <span class="icon"><i class="fa fa-credit-card"></i></span>
            <span class="text">Mã thẻ cào</span>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-softcard" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/softcard/orders');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Đơn hàng</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/softcard/telcos');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Sản phẩm</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/softcard/provider');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Nhà cung cấp</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/softcard/setting');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Cấu hình</span>
                </a>
            </li>
        </ul>
    </li>


    <li>
        <a href="#collapse-chargings" data-toggle="collapse">
            <span class="icon"><i class="fa fa-sync-alt"></i></span>
            <?php

// Xác định loại class badge dựa vào tổng
$badge_class = ($sothecho > 0) ? 'badge-danger' : 'badge-light';

// Hiển thị mã HTML
echo '<span class="text">Đổi thẻ cào <span class="badge ' . $badge_class . '">' . $sothecho . '</span></span>';
?>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-chargings" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/chargings/doithecao');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Danh sách thẻ&nbsp;</span> <span class="badge badge-light"><?= $sothecho;?></span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/chargings/telcos');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Loại thẻ</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/chargings/provider');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Nhà cung cấp</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/chargings/setting');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Cấu hình</span>
                </a>
            </li>
        </ul>
    </li>
    
     <li>
                    <a href="#collapse-recharge" data-toggle="collapse" aria-expanded="false" class="collapsed">
                        <span class="icon"><i class="fa fa-phone-square"></i></span>
                        <span class="text">Nạp topup</span>
                        <span class="arrow"><i class="fal fa-angle-down"></i></span>
                    </a>
                    <ul id="collapse-recharge" class="collapse" data-parent="#sidebar-menu" style="">
                        <li>
                            <a href="<?= BASE_URL('admin/recharge'); ?>">
                                <span class="icon"><i class="fal fa-angle-right"></i></span>
                                <span class="text">Đơn hàng</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL('admin/recharge-product'); ?>">
                                <span class="icon"><i class="fal fa-angle-right"></i></span>
                                <span class="text">Sản phẩm</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL('admin/recharge-cats'); ?>">
                                <span class="icon"><i class="fal fa-angle-right"></i></span>
                                <span class="text">Danh mục</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL('admin/recharge/provider'); ?>">
                                <span class="icon"><i class="fal fa-angle-right"></i></span>
                                <span class="text">Nhà cung cấp</span>
                            </a>
                        </li>
                    </ul>
                </li>

    <li>
        <a href="#collapse-stats" data-toggle="collapse">
            <span class="icon"><i class="fa fa-chart-bar"></i></span>
            <span class="text">Thống kê</span>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-stats" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/statistic/chargings');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Thống kê đổi thẻ</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/statistic/chargings-level');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Top nạp thẻ</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/softcard/orders');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Bán thẻ cào</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/wallets/orderdeposit');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Nạp tiền quỹ</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/wallets/orderwithdraw');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Rút tiền quỹ</span>
                </a>
            </li>
            
        </ul>
    </li>

    <li>
        <a href="<?=BASE_URL('admin/news/list');?>">
            <span class="icon"><i class="fal fa-newspaper"></i></span>
            <span class="text">Tin tức</span>
        </a>
    </li>

    <li>
        <a href="#collapse-users" data-toggle="collapse">
            <span class="icon"><i class="fa fa-users"></i></span>
            <span class="text">Tài khoản</span>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-users" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/users/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Người dùng</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/users/groups');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Nhóm</span>
                </a>
            </li>
                        <li>
                <a href="<?=BASE_URL('admin/users/admin');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Quản trị viên</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/users/login-logs');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Lịch sử đăng nhập</span>
                </a>
            </li>
                    </ul>
    </li>

    <li>
        <a href="#collapse-wallets" data-toggle="collapse">
            <span class="icon"><i class="fa fa-wallet"></i></span>
            <?php
// Tính tổng
$total = $sodonrut + $sodonnap;

// Xác định loại class badge dựa vào tổng
$badge_class = ($total > 0) ? 'badge-danger' : 'badge-light';

// Hiển thị mã HTML
echo '<span class="text">Quỹ <span class="badge ' . $badge_class . '">' . $total . '</span></span>';
?>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-wallets" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/wallets/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Danh sách</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/wallets/orderdeposit');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Đơn nạp tiền&nbsp;</span> <span class="badge badge-light"><?= $sodonnap;?></span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/wallets/orderwithdraw');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Đơn rút tiền&nbsp;</span> <span class="badge badge-light"><?= $sodonrut;?></span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/wallets/transaction');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Lịch sử quỹ</span>
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="#collapse-localbank" data-toggle="collapse">
            <span class="icon"><i class="fa fa-university"></i></span>
            <span class="text">Ngân hàng</span>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-localbank" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/localbank/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Danh sách tài khoản</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/paygate/history');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Lịch sử ngân hàng</span>
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="#collapse-tools" data-toggle="collapse">
            <span class="icon"><i class="fa fa-tools"></i></span>
            <span class="text">Công cụ</span>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-tools" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/whitelists/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">IP cho phép</span>
                </a>
            </li>
             <li>
                <a href="<?=BASE_URL('admin/news/images');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Ảnh hệ thống</span>
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="#collapse-modules" data-toggle="collapse">
            <span class="icon"><i class="fa fa-box-alt"></i></span>
            <span class="text">Các mô-đun</span>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-modules" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/menu/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Menu</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/sliders/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Trình diễn ảnh</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/affiliates/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Hoa hồng</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/merchants/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Kết nối API</span>
                </a>
            </li>
            <li>
        <a href="<?=BASE_URL('security/list');?>">
            <span class="icon"><i class="fal fa-angle-right"></i></span>
            <span class="text">2FA</span>
        </a>
    </li>
             <li>
                <a href="<?=BASE_URL('admin/twofactor/setting');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Thông báo khác</span>
                </a>
            </li>
        </ul>
    </li>

        <li>
        <a href="#collapse-settings" data-toggle="collapse">
            <span class="icon"><i class="fa fa-cog"></i></span>
            <span class="text">Cấu hình</span>
            <span class="arrow"><i class="fal fa-angle-down"></i></span>
        </a>
        <ul id="collapse-settings" class="collapse" data-parent="#sidebar-menu">
            <li>
                <a href="<?=BASE_URL('admin/system/settings');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Hệ thống</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/paygate/list');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Cổng thanh toán</span>
                </a>
            </li>
            <li>
                <a href="<?=BASE_URL('admin/paygate/vendors');?>">
                    <span class="icon"><i class="fal fa-angle-right"></i></span>
                    <span class="text">Api nạp rút</span>
                </a>
            </li>
           <li>
        <a href="<?=BASE_URL('admin/system/cron');?>">
          <span class="icon"><i class="fal fa-angle-right"></i></span>
            <span class="text">Link cron</span>
        </a>
    </li>
     
        </ul>
    </li>
    
    
    
    </ul>
        </div>
    </div>
    <div class="cpanel-main">
        <div class="cpanel-header">
            <div class="cpanel-header_hamburger" id="call-sidebar">
                <span></span>
            </div>
            <a class="cpanel-header_logo" href="<?=BASE_URL('admin');?>">
                <img src="<?=BASE_URL($IULA->site('logo'));?>" height="16" width="90" class="img-fluid" alt="">
            </a>
            <div class="cpanel-header_navigation">
                <ul class="list-unstyled mb-0">
                    <li>
                        <a href="<?=BASE_URL('');?>">Trang chủ</a>
                    </li>
                    <li>
                        <a href="<?=BASE_URL('admin/merchants/list');?>">Kết nối API</a>
                    </li>
                    <li>
                        <a href="#">IP: <?=myip();?></a>
                    </li>
                </ul>
            </div>

            <div class="cpanel-header_user d-flex align-items-center">
                <a href="#" class="header-user_button">
					<span>
						<i class="fas fa-user"></i>
					</span>
                    <?=$getUser['username'];?>
                </a>
                <a href="<?=BASE_URL('account/logout');?>" class="btn-link align-items-center d-flex ml-4">
                    <span class="d-none d-lg-block ml-2">
						 <i class="fal fa-sign-out"></i> Thoát
					</span>
                </a>
            </div>
        </div>