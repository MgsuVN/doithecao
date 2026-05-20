<?php 
define("IN_SITE", true);
require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");
$IULA = new IULA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = xss($_POST['name']);
    $username = xss($_POST['username']);
    $password = xss($_POST['password']);
    $contact = xss($_POST['sdtemail']);

    if (empty($name) || empty($username) || empty($password) || empty($contact)) {
        die_msg_nencer_err("Vui Lòng Điền Đầy Đủ Thông Tin!");
    }

    if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
        $email = $contact;
        $phone = "";
    } elseif (preg_match('/^\d{10,11}$/', $contact)) {
        $phone = $contact;
        $email = "";
    } else {
        die_msg_nencer_err("Số Điện Thoại Hoặc Email Không Hợp Lệ!");
    }

    if ($IULA->site('recaptcha_key') != null && $IULA->site('recaptcha_secret') != null) {
        $captcha_response = xss($_POST['captcha_response']);
        if (empty($captcha_response)) {
            die_msg_nencer_err("Vui Lòng Xác Thực Ecaptcha!");
        }
        $secret = $IULA->site('recaptcha_secret');
        $verify_response = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secret . '&response=' . $captcha_response);
        $response_data = json_decode($verify_response);
        if (!$response_data->success) {
            link_msg_nencer_err('Xác Thực Ecaptcha Thất Bại!', BASE_URL('account/register'), 500);
        }
    }

    if (!empty($phone) && $IULA->get_row("SELECT * FROM `users` WHERE `phone` = '$phone'")) {
        die_msg_nencer_err('Số Điện Thoại Đăng Nhập Đã Tồn Tại Trong Hệ Thống!');
    }
    if (!empty($email) && $IULA->get_row("SELECT * FROM `users` WHERE `email` = '$email'")) {
        die_msg_nencer_err('Email Đăng Nhập Đã Tồn Tại Trong Hệ Thống!');
    }
    if (!isValidUsername($username)) {
        die_msg_nencer_err('Định Dạng Không Hợp Lệ!');
    }
    if ($IULA->get_row("SELECT * FROM `users` WHERE `username` = '$username'")) {
        die_msg_nencer_err('Tên Đăng Nhập Đã Tồn Tại!');
    }
    if (strlen($password) < 6) {
        die_msg_nencer_err('Mật Khẩu Tối Thiểu 5 Kí Tự!');
    }
    if ($IULA->num_rows("SELECT * FROM `users` WHERE `ip` = '" . myip() . "'") > 3) {
        die_msg_nencer_err('Bạn Đã Có 3 Tài Khoản Trong Hệ Thống');
    }

    $new_token = md5($username . random('0123456789qwertyuiopasdgjklzxcvbnm', 6) . time());
    $new_number_wallets = rand(59999, 99999) . substr(time(), -5);
    $new_api_token = md5($username . time());

    $create = $IULA->insert("users", [
        'username' => $username,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'number_wallets' => $new_number_wallets,
        'token' => $new_token,
        'password' => md5($password),
        'api_token' => $new_api_token,
        'money' => 0,
        'total_money' => 0,
        'nhom_ck' => $IULA->site('rank_mac_dinh'),
        'ref_id' => !empty($_SESSION['ref']) ? $_SESSION['ref'] : '',
        'ip' => myip(),
        'device' => $_SERVER['HTTP_USER_AGENT'],
    ]);

    if ($create) {
        if ($IULA->num_rows("SELECT * FROM `users` ") < 2) {
            $IULA->update("users", ['admin' => '1'], " `token` = '$new_token' ");
        }
        $IULA->insert("logs", [
            'user_id' => $IULA->get_row("SELECT * FROM `users` WHERE `username` = '$username'")['id'],
            'ip' => myip(),
            'device' => $_SERVER['HTTP_USER_AGENT'],
            'action' => 'Đăng Ký Thành Công',
        ]);
        setcookie("token", $new_token, time() + 7200, "/");
        $_SESSION['login'] = $new_token;
        link_msg_nencer_scr('Đăng Ký Thành Công', BASE_URL(''), 200);
    } else {
        die_msg_nencer_err('Lỗi Xử Lý!');
    }
}
