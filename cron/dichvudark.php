<?php 
define("IN_SITE", true);
require_once(__DIR__."/../config/config.php");
require_once(__DIR__."/../config/function.php");

$IULA = new IULA();
if (time() - $IULA->site('time_cron') < 1) {
    die('Đã cron ' . timeAgo($IULA->site('time_cron')) . ' Cron quá nhanh sẽ gây quá tải cho hệ thống [LIMIT 1S]');
}
$pass_cron = $IULA->site('pass_cron');
$endpoints = [
    '/topup/auto_ck' . $pass_cron,
    '/callback/topup' . $pass_cron,
    '/cron/withdraw/withdrawMomoFaid.php?pass_cron=' . $pass_cron,
    '/cron/withdraw/withdrawCheck.php?pass_cron=' . $pass_cron,
    '/cron/deposit/depositVcb.php?pass_cron=' . $pass_cron,
    '/cron/deposit/depositMb.php?pass_cron=' . $pass_cron,
    '/cron/deposit/depositAcb.php?pass_cron=' . $pass_cron,
    '/cron/deposit/canceled.php?pass_cron=' . $pass_cron,
    '/cron/charging/cron_viettel.php?pass_cron=' . $pass_cron,      // Thay bằng cron Viettel
    '/cron/charging/cron_vinaphone.php?pass_cron=' . $pass_cron,   // Thay bằng cron Vinaphone
    '/cron/charging/cron_mobifone.php?pass_cron=' . $pass_cron,    // Thay bằng cron Mobifone
    '/cron/charging/cron_vietnammobile.php?pass_cron=' . $pass_cron, // Thay bằng cron Vietnamobile
    '/cron/charging/cron_zing.php?pass_cron=' . $pass_cron,        // Thay bằng cron Zing
    '/cron/charging/cron_gate.php?pass_cron=' . $pass_cron,        // Thay bằng cron Gate
    '/cron/charging/cron_garena.php?pass_cron=' . $pass_cron,      // Thay bằng cron Garena
    '/cron/charging/cron_vcoin.php?pass_cron=' . $pass_cron,       // Thay bằng cron Vcoin
    '/cron/charging/getstatus.php?pass_cron=' . $pass_cron,
];

$ch = curl_init();
foreach ($endpoints as $endpoint) {
    curl_setopt($ch, CURLOPT_URL, $base_url . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Disable SSL certificate verification
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);

    if ($response === false) {
        echo 'Lỗi cURL: ' . curl_error($ch) . '<br>';
    } else {
        echo 'Kết quả: ' . $response . '<br>';
    }
    $randomSleepTime = rand(1000000, 2000000); 
    usleep(0); // Có thể thay bằng usleep($randomSleepTime) nếu muốn thêm độ trễ
}

curl_close($ch);

$IULA->update("options", ['value' => time()], " `name` = 'time_cron' ");
?>