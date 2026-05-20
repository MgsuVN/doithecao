<body>
<header id="header-m1" class="header-m1">
    <div class="container d-flex align-items-center flex-lg-wrap">
        <div class="header-hamburger" id="call-navigation">
            <span></span>
        </div>
        <a class="header-logo" href="<?=$base_url;?>">
            <img src="<?=BASE_URL($IULA->site('logo'));?>" height="40px"
                 alt="">
        </a>
        <div class="header-navigation">
            <ul class="list-unstyled mb-0">
                <li class="d-lg-none d-inline-block navigation-logo text-center">
        <a href="<?=BASE_URL('');?>">
            <img src="<?=BASE_URL($IULA->site('logo'));?>" height="40px"
                 class="img-fluid" alt="">
        </a>
    </li>
          <?php

foreach($IULA->get_list("SELECT * FROM `menu` WHERE `trangthai` = 'ON' AND `menu_type` = 'header' ORDER BY stt") as $row )
{ 
?>
<?php if($row['level'] == 'cha'){
?>
<li class="d-inline-block  hasSub ">
<a  href="<?=strpos($row['url'], 'http') ? $row['url'] : BASE_URL('') . $row['url'];?>"><?=$row['ten'];?> <i class="fas fa-caret-down"></i></a> 
<ul class="list-unstyled mb-0">

<?php
foreach($IULA->get_list("SELECT * FROM `menu` WHERE `trangthai` = 'ON' AND `level` = '".$row['id']."' AND `menu_type` = 'header' ORDER BY stt") as $row2 )
{ 
?>
<li class="d-block">
<a  href="<?=strpos($row2['url'], 'http') ? $row2['url'] : BASE_URL('') . $row2['url'];?>"  ><?=$row2['ten'];?></a>
</li>
 
<?php } ?>
  </ul>
                <span class="sub-icon">+</span>
                    </li>
<?php }elseif($row['level'] == 'con'){
?>
<li class="d-inline-block">
<a  href="<?=strpos($row['url'], 'http') ? $row['url'] : BASE_URL('') . $row['url'];?>"><?=$row['ten'];?></a>               
</li>
<?php }?> 
<?php }?> 


            </ul>
        </div>
         <?php if (!isset($getUser)) {?>
                <div class="header-user">
                  <div class="header-nologin">
                <a href="<?=BASE_URL('account/register');?>" class="btn btn-small btn-register">
                    <i class="fas fa-user"></i> Đăng ký tài khoản
                </a>
                <a href="<?=BASE_URL('account/login');?>" class="btn btn-small btn-login">
                    <i class="fas fa-lock"></i> Đăng nhập
                </a>
            </div>
                    </div>
        <div class="header-usermb">
            <button type="button" class="btn" id="call-userMB">
                <i class="fas fa-user"></i>
                 Tài khoản            </button>
            <div class="header-usermb_list">
                <ul class="list-unstyled mb-0">
                    <li class="d-inline-block text-center header-usermb_list__logo">
                        <a href="<?=$base_url;?>">
                            <img src="<?=BASE_URL($IULA->site('logo'));?>"
                                 height="40px" alt="<?=$IULA->site('mota');?>">
                        </a>
                    </li>
                                            <li class="d-inline-block">
                            <a href="<?=BASE_URL('account/register');?>">
                                <i class="fa fa-angle-right"></i> <strong>Đăng ký tài khoản</strong>
                            </a>
                        </li>
                        <li class="d-inline-block">
                            <a href="<?=BASE_URL('account/login');?>">
                                <i class="fa fa-angle-right"></i> <strong>Đăng nhập</strong>
                            </a>
                        </li>
                                        </ul>
            </div>
        </div>
        
        
          <?php } else { ?>
        
        
        <div class="header-user">
                        <div class="header-login">
                <ul class="list-unstyled mb-0">
                    <li class="d-inline-block">
                        <i class="fas fa-wallet mr-1"></i>
                        Số dư: <b><?=format_cash($getUser['money']);?>đ</b>
                    </li>
                    <li class="d-inline-block">
                        <a href="#">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <?=$getUser['name'];?>
                        </a>
                        <ul class="list-unstyled mb-0">
   <?php if($getUser['admin'] == '1') { ?>
<li class="d-block"><a href="<?=BASE_URL('admin');?>"> <i class="fa fa-angle-right"></i><strong> Quản Trị Website</strong></a></li>
 <?php }?>   
<li class="d-block"><a href="<?=BASE_URL('account/profile');?>"> <i class="fa fa-angle-right"></i><strong> Thông tin tài khoản</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('wallet/list');?>"> <i class="fas fa-angle-right"></i> <strong> Số dư tài khoản</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('merchant/list');?>"> <i class="fas fa-angle-right"></i> <strong> Kết nối API</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('wallet/deposit/vnd');?>"><i class="fa fa-angle-right"></i> <strong> Nạp tiền</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('wallet/withdraw/vnd');?>"><i class="fa fa-angle-right"></i> <strong> Rút tiền</strong></a></li>
    <li class="d-block"><a href="<?=BASE_URL('wallet/transfer');?>"><i class="fa fa-angle-right"></i> <strong> Chuyển tiền</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('security/list');?>"><i class="fa fa-angle-right"></i> <strong> Bảo mật</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('localbank/list');?>"><i class="fa fa-angle-right"></i> <strong> Tài khoản ngân hàng</strong></a></li>
    <li class="d-block"><a href="<?=BASE_URL('affiliate/list');?>"><i class="fa fa-angle-right"></i> <strong> Hoa hồng</strong></a></li>
        <li class="d-block"><a href="<?=BASE_URL('news');?>"><i class="fa fa-angle-right"></i> <strong> Tin Tức</strong></a></li>
<li class="d-block"><a  href="<?=BASE_URL('account/logout');?>" ><i class="fa fa-angle-right"></i> <strong> Đăng xuất</strong></a></li>



                        </ul>
                    </li>
                </ul>
            </div>
                        </div>
        <div class="header-usermb">
            <button type="button" class="btn" id="call-userMB">
                <i class="fas fa-user"></i>
                <?=$getUser['name'];?>         </button>
            <div class="header-usermb_list">
                <ul class="list-unstyled mb-0">
                    <li class="d-inline-block text-center header-usermb_list__logo">
                        <a href="<?=BASE_URL('');?>">
                            <img src="<?=BASE_URL($IULA->site('logo'));?>"
                                 height="40px" alt="<?=$IULA->site('tile');?>">
                        </a>
                    </li>
                                        <li class="d-inline-block header-usermb_list__title">
                        <i class="fas fa-wallet mr-1"></i>
                        Số dư: <b><?=format_cash($getUser['money']);?>đ</b>
                    </li>
    <?php if($getUser['admin'] == '1') { ?>
<li class="d-block"><a href="<?=BASE_URL('admin');?>"> <i class="fa fa-angle-right"></i><strong> Quản Trị Website</strong></a></li>
 <?php }?>                      
 <li class="d-block"><a href="<?=BASE_URL('account/profile');?>"> <i class="fa fa-angle-right"></i><strong> Thông tin tài khoản</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('wallet/list');?>"> <i class="fas fa-angle-right"></i> <strong> Số dư tài khoản</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('merchant/list');?>"> <i class="fas fa-angle-right"></i> <strong> Kết nối API</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('wallet/deposit/vnd');?>"><i class="fa fa-angle-right"></i> <strong> Nạp tiền</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('wallet/withdraw/vnd');?>"><i class="fa fa-angle-right"></i> <strong> Rút tiền</strong></a></li>
    <li class="d-block"><a href="<?=BASE_URL('wallet/transfer');?>"><i class="fa fa-angle-right"></i> <strong> Chuyển tiền</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('security/list');?>"><i class="fa fa-angle-right"></i> <strong> Bảo mật</strong></a></li>
<li class="d-block"><a href="<?=BASE_URL('localbank/list');?>"><i class="fa fa-angle-right"></i> <strong> Tài khoản ngân hàng</strong></a></li>
    <li class="d-block"><a href="<?=BASE_URL('affiliate/list');?>"><i class="fa fa-angle-right"></i> <strong> Hoa hồng</strong></a></li>
            <li class="d-block"><a href="<?=BASE_URL('news');?>"><i class="fa fa-angle-right"></i> <strong> Tin Tức</strong></a></li>

<li class="d-block"><a  href="<?=BASE_URL('account/logout');?>"><i class="fa fa-angle-right"></i> <strong> Đăng xuất</strong></a></li>


                                        </ul>
            </div>
        </div>
        
        <?php }?> 
        
    </div>
    <div class="header-overlay" id="header-overlay"></div>
</header>
