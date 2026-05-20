<?php
if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
if (!isset($_SESSION['login_admin'])) {
    redirect(BASE_URL('Cpanel/account/login'));
} else {
     $IULA = new IULA;
    $getUser = $IULA->get_row(" SELECT * FROM `users` WHERE `admin` = '1' AND `token` = '".xss($_SESSION['login_admin'])."'  ");
    // chuyển hướng đăng nhập khi thông tin login không tồn tại
    if (!$getUser) {
        redirect(BASE_URL('Cpanel/account/login'));
    }
    // chuyển hướng khi bị khoá tài khoản
    if ($getUser['status'] != 0) {
        redirect(BASE_URL('Cpanel/account/login'));
    }
    if ($getUser['admin'] != 1) {
        redirect(BASE_URL('Cpanel/account/login'));
    }
    // kiểm tra ip có trong whitelist
    // if($IULA->site('status_security') == 1){
    //     if(!$IULA->get_row("SELECT * FROM `ip_white` WHERE `ip` = '".myip()."' ")){
   //          redirect(base_url('common/block'));
    //     }
    // }
    /* cập nhật thời gian online */
}
