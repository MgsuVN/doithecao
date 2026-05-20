<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");

$sotin1trang = 20 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;


$where = ' `id` > 0 ';
$order_by = 'ORDER BY id DESC ';
$user_id = '';
$order_code = '';
$ip = '';
$message = '';
$from_date = '';
$to_date = '';
$type = '';

if(!empty($_GET['message'])){
    $message = xss($_GET['message']);
    $where .= ' AND `message` LIKE "%'.$message.'%" ';
}
if(!empty($_GET['ip']))
{
    $ip = xss($_GET['ip']);
   $where .= " AND `ip` = '$ip'";
}
if(!empty($_GET['user_id']))
{
    $user_id = xss($_GET['user_id']);
   $where .= " AND `user_id` = '$user_id'";
}
if(!empty($_GET['order_code']))
{
    $order_code = xss($_GET['order_code']);
   $where .= " AND `user_id` = '$order_code'";
}
if(!empty($_GET['type']))
{
    $type = xss($_GET['type']);
   $where .= " AND `type` = '$type'";
}  
if(!empty($_GET['from_date']))
{
    $from_date = xss($_GET['from_date']);
  
        $where .= " AND `created_at` >= '$from_date'";
}  
if(!empty($_GET['to_date']))
{
    $to_date = xss($_GET['to_date']);
  
        $where .= " AND `created_at` <= '$to_date'";
}  


$list_wallet_his = " SELECT * FROM `wallet_history` WHERE $where $order_by LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
              Quỹ | Danh sách
     </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/wallet/views/heading_links.php");
                ?>
    </div>
    </div>                </div>
            </div>
                <div class="modal fade" id="transferModal" tabindex="-1" role="dialog" aria-labelledby="transferModal"
         aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width: 70%">
            <div class="modal-content">
                <div id="transferAjaxContent"></div>
            </div>
        </div>
    </div>

    <div class="cpanel-wrap">
                <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL("admin/wallets/transaction");?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                           
                                            <div class="col-lg col-md-3 col-6">
    <select name="type" class="form-control">
                    <option value=""
                     selected="selected" >-- Loại --</option>

                                                <option <?=$type == 'softcard' ? 'selected' : '';?>  value="softcard"
                            >Mua Thẻ</option>
                                    <option  <?=$type == 'deposit' ? 'selected' : '';?> value="deposit"
                            >Nạp tiền</option>
                                    <option   <?=$type == 'withdraw' ? 'selected' : '';?> value="withdraw"
                            >Rút tiền</option>
                                    <option  <?=$type == 'transfer' ? 'selected' : '';?> value="transfer"
                            >Chuyển tiền</option>
                                    <option  <?=$type == 'charging' ? 'selected' : '';?> value="charging"
                            >Nạp thẻ</option>
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng">
</div>


                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$order_code;?>" name="order_code" placeholder="Hóa đơn">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$ip;?>" name="ip" placeholder="IP">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$message;?>" name="message" placeholder="Nội dung">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <div class="position-relative z-index-2">
        <input class="form-control" value="<?=$from_date;?>" name="from_date" type="date">
        <div class="icon-ios"></div>
    </div>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <div class="position-relative z-index-2">
        <input class="form-control" value="<?=$to_date;?>" name="to_date" type="date">
        <div class="icon-ios"></div>
    </div>
</div>
                                                    <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                        <span class="fal fa-search"></span>
                        Tìm kiếm
                    </button>
                                        <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL("admin/wallets/transaction");?>">
                        <i class="fa fa-trash"></i>
                        Bỏ lọc
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                    <th>TT</th>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Địa chỉ ví</th>
                    <th>Loại</th>
                    <th>Số dư trước</th>
                    <th>Số tiền + Phí</th>
                    <th>Số dư sau</th>
                    <th>Thời gian</th>
                    <th>Nội dung</th>
                    <th>IP</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                        <?php foreach($IULA->get_list($list_wallet_his) as $wallet_his) { ?>
                                    <tr class="irow" data-id="<?=$wallet_his['id'];?>">
                        <td><?=$wallet_his['id'];?></td>
                        <td><?=$wallet_his['order_code'];?></td>
                        <td><?=getUserInfoShort($wallet_his['user_id'], $IULA);?></td>
                        <td><?=getUserInfoWallet($wallet_his['user_id'], $IULA);?></td>
                        <td><?=$wallet_his['type'];?></td>
                       <td><?=format_cash($wallet_his['sotientruoc']);?></td>
                        <td><?php echo ($wallet_his['type_money'] == '+') ? '<b style="color: green;"> +'.format_cash($wallet_his['sotienthaydoi']).'</b>' : '<b style="color: red;"> - '.format_cash($wallet_his['sotienthaydoi']).'</b>'; ?></td>
                        <td><?=format_cash($wallet_his['sotiensau']);?></td>
                        <td><?=$wallet_his['created_at'];?></td>
                        <td><?=$wallet_his['message'];?></td>
                         <td><?=$wallet_his['ip'];?></td>
                        <td>
                            <button class="btn btn-sm_table btn-primary edit-transfer-btn"
                                    data-id="<?=$wallet_his['id'];?>">Chi tiết  <i class="fas fa-eye"></i>
                            </button>
                        </td>

                    </tr>
                        <?php }?>
                                </tbody>
                                    <tfoot>
                    <tr>
                        <td colspan="17">
                            <div class="float-right">
                                                                      Số tiền:
                                    <strong><?= format_cash( $IULA->get_row("SELECT SUM(`sotienthaydoi`) FROM `wallet_history` WHERE $where ")['SUM(`sotienthaydoi`)'])?> đ</strong>                                                                      |  Phí:
                                    <strong><?= format_cash( $IULA->get_row("SELECT SUM(`fees`) FROM `wallet_history` WHERE $where ")['SUM(`fees`)'])?> đ</strong>                                                            </div>
                        </td>
                    </tr>
                    </tfoot>
                            </table>
        </div>
        <div class="row align-items-center justify-content-between mt-3">
            <div class="col-sm-6 mb-2 mb-sm-0">
            </div>
            <div class="col-sm-6">
                <div class="section-pagination float-right">
                    <ul class="pagination" role="navigation">
          <?php
                                $total = $IULA->num_rows(" SELECT * FROM `wallet_history` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/wallets/transaction?type=$type&user_id=$user_id&order_code=$order_code&ip=$ip&message$message&from_date=$from_date&to_date=$to_date&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
 
            </ul>

                </div>
            </div>
        </div>
    </div>


        </div>
        
        
         <script>
        $(document).ready(function () {
            $(".edit-transfer-btn").click(function () {
                var id = $(this).attr('data-id');
                $("#transferAjaxContent").html('');
                $.get("<?=BASE_URL("backend/wallet/views/view-transaction.php?id=");?>" + id, function (data) {
                    $("#transferAjaxContent").html(data);
                });
                $("#transferModal").modal();
            });
        });
    </script>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>