<?php 
define("IN_SITE", true);
require_once(__DIR__."/../../config/config.php");
require_once(__DIR__."/../../config/function.php");
require_once(__DIR__."/../../frontend/chargings/providers/providers.php");

$IULA = new IULA();

if (isset($_GET['pass_cron'])) {
    if ($IULA->site('pass_cron') != $_GET['pass_cron']) {
        die('Mật khẩu cron không đúng');
    }
} else {
    die('Pass cron không đúng');
}

if (time() - $IULA->site('limit_cron_laitudong') < 0) {
    die('Limit cron');
}
$IULA->update("options", ['value' => time()], " `name` = 'limit_cron_laitudong' ");

$charging = new charging($IULA);
$result = $charging->getfee('VIETNAMOBILE');

if ($result && is_array($result) && !empty($result)) {
    foreach ($result as $getcard) {
        foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETNAMOBILE'") as $listcard) {
            if ($listcard['telco'] == 'VIETNAMOBILE' && $listcard['value'] == $getcard['value']) {
                $laitudong1 = floatval($listcard['lai_nhom_ck_1'] ?? 0);
                $laitudong2 = floatval($listcard['lai_nhom_ck_2'] ?? 0);
                $laitudong3 = floatval($listcard['lai_nhom_ck_3'] ?? 0);
                $laitudong4 = floatval($listcard['lai_nhom_ck_4'] ?? 0);
                $ckwebme = floatval(xss($getcard['fees']));

                if ($IULA->site('status_cron_ck_nhom_1') == 'ON') {
                    $IULA->update("chiet_khau", [
                        'nhom_ck_1' => $ckwebme + $laitudong1,
                    ], " `telco` = 'VIETNAMOBILE' AND `value` = '" . xss($getcard['value']) . "'");
                }
                if ($IULA->site('status_cron_ck_nhom_2') == 'ON') {
                    $IULA->update("chiet_khau", [
                        'nhom_ck_2' => $ckwebme + $laitudong2,
                    ], " `telco` = 'VIETNAMOBILE' AND `value` = '" . xss($getcard['value']) . "'");
                }
                if ($IULA->site('status_cron_ck_nhom_3') == 'ON') {
                    $IULA->update("chiet_khau", [
                        'nhom_ck_3' => $ckwebme + $laitudong3,
                    ], " `telco` = 'VIETNAMOBILE' AND `value` = '" . xss($getcard['value']) . "'");
                }
                if ($IULA->site('status_cron_ck_nhom_4') == 'ON') {
                    $IULA->update("chiet_khau", [
                        'nhom_ck_4' => $ckwebme + $laitudong4,
                    ], " `telco` = 'VIETNAMOBILE' AND `value` = '" . xss($getcard['value']) . "'");
                }
            }
        }
    }
    echo 'Hệ thống đã cập nhật chiết khấu Vietnamobile từ web mẹ';
} else {
    echo 'Không lấy được chiết khấu Vietnamobile từ web mẹ';
}
?>