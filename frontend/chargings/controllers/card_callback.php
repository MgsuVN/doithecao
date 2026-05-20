<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
    
$IULA = new IULA();
//if (myip() != '14.225.198.180' && myip() != '103.82.24.231') {
 //   die('Ip không được phép callback nhé hyhy!');
//}

if ($_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['request_id']) && isset($_GET['callback_sign'])) {
    $data = $_GET;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['request_id']) && isset($_POST['callback_sign'])) {
    $data = $_POST;
} else {
    // Không có dữ liệu hợp lệ hoặc phương thức không được hỗ trợ
    // Xử lý hoặc trả về lỗi tùy theo tình huống
    // Ví dụ: return "Invalid request";
}

// Xử lý dữ liệu từ $data tương tự như trong mã bạn đã cung cấp
if (isset($data)) {
    $data_sanitized = [];
    foreach ($data as $key => $value) {
        $data_sanitized[$key] = xss($value);
    }
    
    require_once(__DIR__."/../../../frontend/chargings/providers/providers.php");
    $doithe = new charging($IULA);
    $result = $doithe->convertData($data_sanitized);
    
    if ($result && isset($result["id"]) && isset($result["status"])) {
        $charging = $IULA->get_row("SELECT * FROM `chargings` WHERE `id` = '".$result["id"]."' AND  `status` = '99'  ");
        require_once(__DIR__."/../../../frontend/chargings/helpers/charginghelper.php");
        $chelper = new ChargingHelper($IULA);
        $chelper->xulytheAPI($charging, $result);
        return "OK";
    }
}
