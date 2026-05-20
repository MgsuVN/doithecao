<?php

session_start(); 

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}

$IULA = new IULA();

// Kiểm tra nếu $_SESSION không tồn tại thì kiểm tra $_COOKIE
if (!isset($_SESSION['login'])) {
    if (isset($_COOKIE["token"])) {
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '".xss($_COOKIE['token'])."' ");
        
        // TOKEN KHÔNG HỢP LỆ ==> XÓA
        if (!$getUser) {
            setcookie('token', null, time() - 3600, '/'); // Xóa cookie
            session_destroy(); // Hủy session
            header('location: /');
            exit();
        }
        
        // Nếu $_COOKIE hợp lệ thì lưu vào $_SESSION
        if ($getUser) {
            $_SESSION['login'] = $getUser['token'];
            session_regenerate_id(true); // Tạo ID session mới để bảo mật
            // Cập nhật cookie với token mới (có thể đặt thời gian hết hạn tùy ý)
            setcookie('token', $getUser['token'], time() + 7 * 24 * 60 * 60, '/', 'yourdomain.com', true, true);
        }
    }
}

// Kiểm tra $_SESSION nếu $_SESSION tồn tại
if (isset($_SESSION['login'])) {
    $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '".xss($_SESSION['login'])."' ");
    
    // TOKEN KHÔNG KHỚP VỚI TÀI KHOẢN NÀO XÓA $_SESSION VÀ CHUYỂN HƯỚNG
    if (!$getUser) {
        setcookie('token', null, time() - 3600, '/'); // Xóa cookie
        session_destroy(); // Hủy session
        header('location: /');
        die('Vui lòng đăng nhập lại');
    }
    
    // Trạng thái tài khoản bị khóa
    if ($getUser['status'] != 0) {
        require_once(__DIR__.'/../frontend/page/views/banned.php');
        exit();
    }
    
    // Số dư bị âm, khóa tài khoản
    if ($getUser['money'] < 0 && $getUser['admin'] != 1) {
        $IULA->update("users", array(
            'status' => 1,
            'failed_reason' => 'Tài khoản có dấu hiệu gian lận âm tiền',
        ), "token = '".$getUser['token']."' ");
        redirect(BASE_URL('account/logout'));
        die('Tài khoản bị khóa');
    }

    // Cập nhật thời gian online
    $IULA->update("users", [
        'time_session' => time()
    ], " `id` = '".$getUser['id']."' ");
    
} else {
    redirect(BASE_URL('account/login'));    
}

?>
