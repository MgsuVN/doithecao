<?php
require_once(__DIR__ . "/../../../models/is_user.php");

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$service_code = isset($_GET['service_code']) ? $_GET['service_code'] : '';

$query = "SELECT * FROM `rechargews_items` WHERE `service_code` = '" . xss($service_code) . "'";
$result = $IULA->query($query);

$items = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'id' => $row['id'],
            'value' => $row['value'],
            'discount' => $row['discount']
        ];
    }
}

echo json_encode(['status' => 'success', 'data' => $items]);
?>
