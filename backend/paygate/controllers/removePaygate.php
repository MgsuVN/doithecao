<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
     $IULA = new IULA;
if (isset($_POST['id'])) {
    
     $data = json_encode([
            'status'    => 'error',
            'msg'       => 'Hiện tại chỉ kỹ thuật mới có quyền xóa, không dùng có thể tắt!'
        ]);
        die($data);
    
    
    $id = xss($_POST['id']);
    $row = $IULA->get_row("SELECT * FROM `paygates` WHERE `id` = '$id' ");
      if ($row['code'] == 'Wallet_VND') {
        $data = json_encode([
            'status'    => 'error',
            'msg'       => 'Không thể xóa mã ví này của hệ thống Wallet_VND'
        ]);
        die($data);
    }
    if ($row['code'] == 'Momo') {
        $data = json_encode([
            'status'    => 'error',
            'msg'       => 'Không thể xóa ngân hàng này vì nó dùng nạp tiền'
        ]);
        die($data);
    }
    if ($row['code'] == 'Localbank_VIETCOMBANK') {
        $data = json_encode([
            'status'    => 'error',
            'msg'       => 'Không thể xóa ngân hàng này vì nó dùng nạp tiền'
        ]);
        die($data);
    }
    if ($row['code'] == 'Localbank_MB') {
        $data = json_encode([
            'status'    => 'error',
            'msg'       => 'Không thể xóa ngân hàng này vì nó dùng nạp tiền'
        ]);
        die($data);
    }
    $isRemove = $IULA->remove("paygates", " `id` = '$id' ");
    if ($isRemove) {
        $data = json_encode([
            'status'    => 'success',
            'msg'       => 'Xóa  thành công'
        ]);
        die($data);
    }
} else {
    $data = json_encode([
        'status'    => 'error',
        'msg'       => 'Dữ liệu không hợp lệ'
    ]);
    die($data);
}
