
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
    $id_ruttien  = xss($_GET['id']);
    $ruttien = $IULA->get_row(" SELECT * FROM `wallet_orders_ruttien` WHERE `id` = '$id_ruttien'  ");
    if(!$ruttien)
    {
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
    }
    $bank_id = $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` = '".$ruttien['paygate_code']."'")['mid_bank'];


 ?>
<script>
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
<style>
  .container {
    display: flex;
    align-items: center;
  }

  .container textarea {
    margin-right: 10px;
  }
</style>

<form method="POST" action="<?=BASE_URL('admin/wallets/orderwithdraw');?>" accept-charset="UTF-8">
    <input name="id_withdraw" type="hidden" value="<?=$ruttien['id'];?>">   
    
<div class="modal-header">
    <h5 class="modal-title" id="ModalTitle">Xử lý rút tiền</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div id="modalContent" class="modal-body table-responsive">
    <table class="table table-bordered table-striped dataTable table-module">
        <tbody>
        <tr>
            <th>Mã đơn web/ncc</th>
            <th>Khách hàng</th>
            <th>Số tiền rút</th>
            <th>Ngày lập</th>
            <th>TK nhận</th>
            <th>Trạng thái</th>
        </tr>
        <tr>
            <td><?=$ruttien['order_code'];?><br><?=$ruttien['payment_trans_id'];?></td>
            <td><?=getUserInfoShort($ruttien['user_id'],$IULA);?></td>
            <td><?=format_cash($ruttien['net_amount']);?>  VND</td>
             <td><?=$ruttien['created_at'];?></td>
            <td>             <?=$ruttien['account_name'];?> <br>         <?=$ruttien['account_num'];?> <br>  <?=$ruttien['paygate_code'];?><br>            </td>
            <td><?=status_order($ruttien['status']);?></td>
        </tr>
        </tbody>
    </table>

    <label>Ghi chú gửi khách hàng:</label>
    <textarea name="client_note" placeholder="Ghi chú cho khách hàng nhìn thấy"
              class="form-control"></textarea>
  <img src="https://img.vietqr.io/image/<?=$bank_id;?>-<?=$ruttien['account_num'];?>-qr_only.jpg?amount=<?=$ruttien['net_amount'];?>&addInfo=<?=$ruttien['description'];?>&accountName=<?=$ruttien['account_name'];?>" width="100px">
    <br><span>Nội dung rút:</span>
    <span class="form-control"> <?=$ruttien['description'];?></span>
    <br>
    <span>NCC Rút tiền:</span>
    <span class="form-control"> <?=$ruttien['vendor'];?></span>
    <br>
     <textarea name="" placeholder="Log đơn chi tiết" class="form-control"><?=$ruttien['log'];?></textarea>

            <br>
            </div>
<div class="modal-footer1" style="padding: 0 15px; padding-bottom: 50px;">

    <div class="float-left">
        <button type="submit" name="submit" value="CANCEL" class="btn btn-danger" data-toggle="tooltip"
                title="Hủy đơn hàng và KHÔNG HOÀN TIỀN vào ví">Hủy không hoàn tiền
        </button>
        <button type="submit" name="submit" value="CANCELREFUND" class="btn btn-warning" data-toggle="tooltip"
                title="Hủy đơn hàng và hoàn tiền vào ví">Hủy và hoàn tiền
        </button>

    </div>
    <div class="float-right">
        <button type="submit" name="submit" value="COMPLETE" class="btn btn-success" data-toggle="tooltip"
                title="Bạn đã chắc chắn chuyển tiền cho khách hàng chưa?. Nhấn vào đây là hoàn thành đơn hàng này.">Hoàn
            thành đơn hàng
        </button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
    </div>

</div>
</form>