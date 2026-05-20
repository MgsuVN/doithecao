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
$order_code = '';
$status = '';
$user_id = '';
$account_num = '';
$description = '';
$to_date = '';
$from_date = '';
if(!empty($_GET['id']))
{
    $user_id = xss($_GET['user_id']);
   $where .= " AND `user_id` = '$user_id'";
}
if(!empty($_GET['description'])){
    $description = xss($_GET['description']);
    $where .= ' AND `description` LIKE "%'.$message.'%" ';
}
if(!empty($_GET['ip']))
{
    $ip = xss($_GET['ip']);
   $where .= " AND `ip` = '$ip'";
}
if(!empty($_GET['account_num']))
{
    $account_num = xss($_GET['account_num']);
   $where .= " AND `account_num` = '$account_num'";
}
if(!empty($_GET['status']))
{
    $status = xss($_GET['status']);
   $where .= " AND `status` = '$status'";
}  
if(!empty($_GET['order_code']))
{
    $order_code = xss($_GET['order_code']);
   $where .= " AND `order_code` = '$order_code' ";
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

 if(isset($_POST['submit']) && is_numeric($_POST['id_deposit']))
  {  
   require_once(__DIR__."/../../../backend/wallet/controllers/wallet_deposit.php");    
  }

  $wallet_orders_naptien= "SELECT * FROM `wallet_orders_naptien` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  $wallet_orders_naptien_20= "SELECT * FROM `wallet_history` WHERE  `type` = 'deposit' AND `type_money` = '+'  ORDER BY id DESC LIMIT 20 ";
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Đổi thẻ cào        </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/wallet/views/heading_links.php");
                ?>
           </div>
    </div>                </div>
            </div>
                <style>
        .modal-dialog {
            max-width: 1000px;
            margin: 1.75rem auto;
        }
    </style>
    <div class="modal fade" id="DepositModal" tabindex="-1" role="dialog" aria-labelledby="DepositModal"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div id="DepositAjaxContent"></div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="cpanel-wrap">
                <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL('admin/wallets/orderdeposit');?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$order_code;?>" name="order_code" placeholder="Hóa đơn">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <select name="status" class="form-control">
                    <option value=""
                     selected="selected" >-- Trạng thái --</option>

                                                <option  <?=$status ==  'completed' ? 'selected' : '';?> value="completed"
                            >Hoàn thành</option>
                                    <option  <?=$status ==  'pending' ? 'selected' : '';?>  value="pending"
                            >Chờ xử lý</option>
                                    <option  <?=$status ==  'canceled' ? 'selected' : '';?>  value="canceled"
                            >Đã hủy</option>
                                    <option  <?=$status ==  'none' ? 'selected' : '';?>  value="none"
                            >Chờ</option>
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$account_num;?>" name="account_num" placeholder="Số tài khoản">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$description;?>" name="description" placeholder="Nội dung">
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
                                          
                                        <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/wallets/orderdeposit');?>">
                        <i class="fa fa-trash"></i>
                        Bỏ lọc
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

        <div class="row">
            <div class="col-lg-7 mb-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                        <thead>
                        <tr>
                            <th class="text-center">Hành động</th>
                            <th class="text-center">Hóa đơn</th>
                            <th class="text-center">Khách hàng</th>
                            <th class="text-center">Số tiền</th>
                            <th class="text-center">Ngân hàng</th>
                            <th class="text-center">Số TK admin</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Ngày tạo</th>
                        </tr>
                        </thead>
                        <tbody>
                             <?php foreach($IULA->get_list($wallet_orders_naptien) as $wallet) { ?>
                                                    <tr class="irow" data-id="<?=$wallet['id'];?>">
                                <td>
                                    <div class="action-buttons">
                                                    <span class=" btn btn-success edit-deposit-btn btn-sm"
                                                          data-id="<?=$wallet['id'];?>"><span>Xử lý</span></span>

                                    </div>
                                </td>
                                <td class="text-center"><?=$wallet['order_code'];?>
                                </td>
                                 <td><?=getUserInfoShort($wallet['user_id'],$IULA);?></td>
                                <td class="text-center"><strong><span
                                            class="text-success"><?=format_cash($wallet['pay_amount']);?> VND</span></strong>
                                </td>
                                <td>
                                    <strong><?=$wallet['paygate_code'];?></strong>
                                </td>                                <td>
                                    <strong><?=$wallet['paygate_code'];?></strong> <br>
                                    <strong class="text-danger"><?=$wallet['description'];?></strong>
                                </td>
                                <td class="text-center">
                                  <?=status_order($wallet['status']);?>
                                </td>
                                <td class="text-center"><?=$wallet['created_at'];?></td>
                            </tr>
                               <?php }?>
                        
                        </tbody>
                    </table>
                </div>
                <div class="row align-items-center justify-content-between mt-3">
                    <div class="col-sm-6 mb-2 mb-sm-0">
                    </div>
                    <div class="col-sm-6">
                        <div class="section-pagination float-right">
                            <ul class="pagination" role="navigation">
           <?php
                                $total = $IULA->num_rows(" SELECT * FROM `wallet_orders_naptien` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/wallets/orderdeposit?order_code=$order_code&user_id=$user_id&status=$status&account_num=$account_num&description=$description&from_date=$from_date&to_date=$to_date&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
      
            </ul>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="table-responsive">
                <table id="tablez" class="table table-bordered table-striped table-module">
                    <thead>
                    <tr>
                        <th>Hóa đơn</th>
                        <th>Khách hàng</th>
                        <th>Số tiền</th>
                        <th>Nội dung / IP</th>
                        <th>Ngày tạo</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php foreach($IULA->get_list($wallet_orders_naptien_20) as $wallet_his) { ?>
                                            <tr class="irow" data-id="<?=$wallet_his['id'];?>">
                            <td>
                                <strong class="text-success"><?=$wallet_his['order_code'];?> </strong><br> PAY_SUCCESS
                            </td>
                             <td><?=getUserInfoShort($wallet_his['user_id'],$IULA);?></td>
                            <td>
                                <strong><span
                                        class="text-success">+ <?=format_cash($wallet_his['sotienthaydoi']);?> VND</span></strong>
                            </td>
                            <td><?=$wallet_his['message'];?>  <br> <?=$wallet_his['ip'];?> </td>
                            <td><?=$wallet_his['created_at'];?></td>
                        </tr>
                             <?php }?>

                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
        </div>
        
         <script>
        $(document).ready(function () {
            $(".edit-deposit-btn").click(function () {
                var id = $(this).attr('data-id');
                $.get("<?=BASE_URL("admin/wallets/ajax_deposit");?>/" + id, function (data) {
                    $("#DepositAjaxContent").html(data);
                });
                $("#DepositModal").modal();
                return false;
            });
        });
    </script>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>