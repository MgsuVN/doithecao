
<?php
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
   if(empty($_GET['id']))
   {  
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
   }
    $id_naptien  = xss($_GET['id']);
    
    $naptien = $IULA->get_row(" SELECT * FROM `wallet_orders_naptien` WHERE `id` = '$id_naptien'  ");
    
    if(!$naptien)
    {
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
    }

 ?>
<script>
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

<form method="POST" action="<?=BASE_URL('admin/wallets/orderdeposit');?>" accept-charset="UTF-8">
    <input name="id_deposit" type="hidden" value="<?=$naptien['id'];?>">    
<div class="modal-header">
    <h5 class="modal-title" id="ModalTitle">Xử lý nạp tiền</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div id="modalContent" class="modal-body">
    <div class="table-responsive">
                    <div class="alert-custom alert alert-danger">
                Lưu ý: Nếu đơn này khách đã bank nhưng web không tự xử lý vui lòng check Lịch sử ở bên api và xử lý cho khách
            </div>
        
        <table class="table table-bordered table-striped dataTable table-module">
            <tbody>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Số tiền nạp</th>
                <th> Phí nạp</th>
                <th>Cần TT</th>
                <th>Ngày lập</th>
                <th>Nội dung</th>
                <th>TK nhận</th>
                <th>Ngân hàng</th>
                <th>Trạng thái</th>
            </tr>
            <tr>
                <td><?=$naptien['order_code'];?></td>
                 <td><?=getUserInfoShort($naptien['user_id'],$IULA);?></td>
                <td><?=format_cash($naptien['net_amount']);?>đ</td>
                  <td><?=format_cash($naptien['fees']);?>đ</td>
                   <td><?=format_cash($naptien['pay_amount']);?>đ</td>
                <td><?=$naptien['created_at'];?></td>
                <td><?=$naptien['description'];?></td>
                <td><?=$naptien['account_num'];?></td>
                 <td><?=$naptien['paygate_code'];?></td>
                 <td><?=status_order($naptien['status']);?></td>
            </tr>
            </tbody>
        </table>
        <label>Ghi chú:</label>
        <textarea name="admin_note" placeholder="Ghi chú cho đơn hàng" class="form-control"><?=$naptien['admin_note'];?></textarea>

    </div>
</div>
<div class="modal-footer1" style="padding: 0 15px; padding-bottom: 50px;">

    <div class="float-left">
        <button type="submit" name="submit" value="DELETE" class="btn btn-danger" data-toggle="tooltip"
                title="Xóa đơn hàng nạp tiền">Xóa đơn hàng
        </button>
        <button type="submit" name="submit" value="CANCEL" class="btn btn-outline-danger" data-toggle="tooltip"
                title="Hủy đơn hàng nạp tiền">Hủy đơn hàng
        </button>
    </div>
    <div class="float-right">
        <button type="submit" name="submit" value="COMPLETE" class="btn btn-success" data-toggle="tooltip"
                title="Bạn phải chắc đã nhận được tiền của khách gửi. Khách sẽ được cộng tiền vào ví trên web.">Hoàn
            thành đơn hàng
        </button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
    </div>

</div>
</form>
