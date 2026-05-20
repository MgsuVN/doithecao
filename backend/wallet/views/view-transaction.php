
<?php
   define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
   if(empty($_GET['id']))
   {  
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
   }
    $id_wallet_his  = xss($_GET['id']);
    
    $wallet_his = $IULA->get_row(" SELECT * FROM `wallet_history` WHERE `id` = '$id_wallet_his'  ");
    
    if(!$wallet_his)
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

    <div class="modal-header">

        <h4 class="modal-title">XEM ĐƠN <?=$wallet_his['order_code'];?>
            <label class="badge badge-success">HOÀN THÀNH</label>
        </h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>
    <div class="modal-body">
        <div class="row">
            <?php
if ($wallet_his['type_money'] == '+') {
?>
            <div class="col-md-6">
                <label>Người chuyển</label>
                <div class="table-responsive">
                <table class="table table-hover table-module">
                    <tbody>
                    <tr>
                        <td>Thông tin</td>
                        <td><?php
$userInfo = getUserInfoShort($wallet_his['user_id_nhan'], $IULA);
if (empty($userInfo)) {
    $userInfo = 'Admin';
}
echo $userInfo;
?></td>
                    </tr>
                    <tr>
                        <td>Địa chỉ ví</td>
                        <td><?php
$userInfo = getUserInfoWallet($wallet_his['user_id_nhan'], $IULA);
if (empty($userInfo)) {
    $userInfo = 'Admin';
}
echo $userInfo;
?></td>
                    </tr>
                    <tr>
                        <td>Số tiền</td>
                        <td>
                            <span class="text-danger">
        - <?=format_cash($wallet_his['sotienthaydoi']);?>  VND
   </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Phí </td>
                        <td>
                            <span class="text-danger">
                                - <?=format_cash($wallet_his['fees']);?>  VND
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Ngày:</td>
                        <td><?=$wallet_his['created_at'];?>
                        </td>
                    </tr>
                    </tbody>
                </table>
                </div>
            </div>
            
             <div class="col-md-6">
                <label>Người nhận</label>
                <div class="table-responsive">
                <table class="table table-hover table-module">
                    <tbody>
                    <tr>
                        <td>Thông tin</td>
                        <td><?= getUserInfoShort($wallet_his['user_id'], $IULA); ?></td>
                    </tr>
                    <tr>
                        <td>Địa chỉ ví:</td>
                        <td><?= getUserInfoWallet($wallet_his['user_id'], $IULA); ?></td>
                    </tr>
                    <tr>
                        <td>Số dư trước giao dịch</td>
                        <td>  <?=format_cash($wallet_his['sotientruoc']);?>  VND</td>
                    </tr>
                    <tr>
                        <td>Số dư sau giao dịch</td>
                        <td> <?=format_cash($wallet_his['sotiensau']);?>  VND</td>
                    </tr>
                    <tr>
                        <td>Số tiền</td>
                        <td>
                            <span class="text-success">
                               <?=$wallet_his['type_money'];?> <?=format_cash($wallet_his['sotienthaydoi']);?>   VND
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Phí</td>
                        <td>
                            <span class="text-success"><?=format_cash($wallet_his['fees']);?> VND</span>
                        </td>
                    </tr>
                    <tr>
                        <td>Ghi chú</td>
                        <td> <?=$wallet_his['message'];?></td>
                    </tr>
                    <tr>
                        <td>IP người gửi</td>
                        <td><?=$wallet_his['ip'];?></td>
                    </tr>
                    </tbody>
                </table>
                </div>
            </div>
            
            <?php };?>
            
            
            
             <?php
if ($wallet_his['type_money'] == '-') {
?>
            <div class="col-md-6">
                <label>Người chuyển</label>
                <div class="table-responsive">
                <table class="table table-hover table-module">
                    <tbody>
                    <tr>
                        <td>Thông tin</td>
                        <td><?php
$userInfo = getUserInfoShort($wallet_his['user_id'], $IULA);
echo $userInfo;
?></td>
                    </tr>
                    <tr>
                        <td>Địa chỉ ví</td>
                        <td><?php
$userInfo = getUserInfoWallet($wallet_his['user_id_nhan'], $IULA);
echo $userInfo;
?></td>
                    </tr>
                    <tr>
                        <td>Số tiền</td>
                        <td>
                            <span class="text-danger">
        - <?=format_cash($wallet_his['sotienthaydoi']);?>  VND
   </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Phí </td>
                        <td>
                            <span class="text-danger">
                                 <?=format_cash($wallet_his['fees']);?>  VND
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Ngày:</td>
                        <td><?=$wallet_his['created_at'];?>
                        </td>
                    </tr>
                    </tbody>
                </table>
                </div>
            </div>
          
             <div class="col-md-6">
                <label>Người nhận</label>
                <div class="table-responsive">
                <table class="table table-hover table-module">
                    <tbody>
                    <tr>
                        <td>Thông tin</td>
                        <td>Admin</td>
                    </tr>
                    <tr>
                        <td>Địa chỉ ví:</td>
                        <td>Admin</td>
                    </tr>
                    <tr>
                        <td>Số dư trước giao dịch</td>
                        <td>  VND</td>
                    </tr>
                    <tr>
                        <td>Số dư sau giao dịch</td>
                        <td>  VND</td>
                    </tr>
                    <tr>
                        <td>Số tiền</td>
                        <td>
                            <span class="text-success">
                              + <?=format_cash($wallet_his['sotienthaydoi']);?>   VND
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Phí</td>
                        <td>
                            <span class="text-success"><?=format_cash($wallet_his['fees']);?> VND</span>
                        </td>
                    </tr>
                    <tr>
                        <td>Ghi chú</td>
                        <td> <?=$wallet_his['message'];?></td>
                    </tr>
                    <tr>
                        <td>IP người gửi</td>
                        <td><?=$wallet_his['ip'];?></td>
                    </tr>
                    </tbody>
                </table>
                </div>
            </div>
             <?php };?>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    </div>

