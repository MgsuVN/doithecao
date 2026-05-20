<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define("IN_SITE", true);

require_once(__DIR__ . "/../../../config/config.php");
require_once(__DIR__ . "/../../../config/function.php");

$IULA = new IULA();

try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
         $dichvuright = xss($_POST['dichvuright']);
         if ($dichvuright != 'dichvuright') {
            die_msg_nencer_err("Thiếu Bản Quyền Rồi");
        }
         
        require_once(__DIR__ . "/../../../backend/recharge/providers/providers.php");

        $providers = new rechargews($IULA);

        $balance_result = $providers->getBalance();

        if ($balance_result['status'] !== 'success') {
            die_msg_nencer_err('Lấy số dư thất bại');
            error_log('Lấy số dư thất bại: ' . json_encode($balance_result));
        } else {
            $IULA->update("options", array(
                'value' => $balance_result['data']['balance']
            ), " `name` = 'sodu_topup' ");
            
            link_msg_nencer_scr('Lấy Số Dư Thành Công', BASE_URL('admin/recharge-product'), 1000);
        }
    } else {
        die('The Request Not Found');
    }
} catch (Exception $e) {
    error_log('Caught exception: ' . $e->getMessage());
    die_msg_nencer_err('Caught exception: ' . $e->getMessage());
}
?>
