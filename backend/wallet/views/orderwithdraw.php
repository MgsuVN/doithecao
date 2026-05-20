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

 if(isset($_POST['submit']) && is_numeric($_POST['id_withdraw']))
  {  
   require_once(__DIR__."/../../../backend/wallet/controllers/wallet_withdraw.php");    
  }

  $wallet_orders_ruttien= "SELECT * FROM `wallet_orders_ruttien` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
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
    <div class="modal fade" id="WithdrawModal" tabindex="-1" role="dialog" aria-labelledby="WithdrawModal"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div id="WithdrawAjaxContent"></div>
            </div>
        </div>
    </div>
    <div class="cpanel-wrap">
                <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL('admin/wallets/orderwithdraw');?>" name="formSearch" method="GET">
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

                                                <option <?=$status ==  'pending' ? 'selected' : '';?>  value="pending"
                            >Chờ xử lý</option>
                                    <option <?=$status ==  'canceled' ? 'selected' : '';?>  value="canceled"
                            >Đã hủy</option>
                                    <option <?=$status ==  'completed' ? 'selected' : '';?>  value="completed"
                            >Hoàn thành</option>
                                    <option <?=$status ==  'failed' ? 'selected' : '';?>  value="failed"
                            >Lỗi</option>
                                    <option <?=$status ==  'hold' ? 'selected' : '';?>  value="hold"
                            >Tạm giữ</option>
                                    <option <?=$status ==  'processing' ? 'selected' : '';?>  value="processing"
                            >Đang thao tác</option>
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
                                        <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/wallets/orderwithdraw');?>">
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
                    <th>Hóa đơn</th>
                    <th>Khách hàng</th>
                    <th>Mã KH</th>
                    <th>Lịch sử ví</th>
                    <th>Số tiền rút</th>
                    <th>Cổng TT</th>
                    <th>Tên TK nhận</th>
                    <th>Trạng thái</th>
                    <th>Log</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                             <?php foreach($IULA->get_list($wallet_orders_ruttien) as $wallet) { ?>
                                    <tr class="irow" data-id="<?=$wallet['id'];?>">
                        <td><?=$wallet['order_code'];?></td>
                         <td><?=getUserInfoShort($wallet['user_id'],$IULA);?></td>
                        <td><?=$wallet['user_id'];?></td>
                        <td>
                            <a class="wallethis" data-toggle="modal"
                               data-target="#ViewWalletHis" data-id="<?=$wallet['user_id'];?>"
                               href="#">Xem</a>
                        </td>
                        <td><?=format_cash($wallet['pay_amount']);?></td>
                        <td><?=$wallet['paygate_code'];?></td>
                        <td><?=$wallet['account_name'];?>  <br><?=$wallet['account_num'];?>  <br><?=$wallet['description'];?> </td>
                        <td><?=status_order($wallet['status']);?></td>
                        <td><i class="text-danger"><?=$wallet['message'];?></i></td>
                        <td> <?=$wallet['created_at'];?> <br><?=$wallet['updated_at'];?></td>
                        <td>
                                <span class=" btn btn-success edit-withdraw-btn btn-sm"
                                      data-id="<?=$wallet['id'];?>"><i class="fa fa-eye"></i> Xử lý
                                </span>
                                  <?php  if(($wallet['status'] == 'hold' || $wallet['status'] == 'failed') && $wallet['vendor'] != '' && $wallet['vendor'] != 'ApiWebMe' && $wallet['paygate_code'] == 'Momo' ){ ?>
                       <form method="POST" action="" accept-charset="UTF-8">
                                 <input name="id_withdraw" type="hidden" value="<?=$wallet['id'];?>">   
                                 <button type="submit" name="submit" value="CHUYENLAI"  class="btn btn-danger btn-sm" data-toggle="tooltip" title="Đơn hàng sẽ chuyển sang trạng thái chờ duyệt"> 
                                <i class="fa fa-sync-alt"></i>Chuyển lại
                                 </button> 
                        </form>     
                           <?php }?>

                                                                                </td>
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
                                $total = $IULA->num_rows(" SELECT * FROM `wallet_orders_ruttien` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/wallets/orderwithdraw?order_code=$order_code&user_id=$user_id&status=$status&account_num=$account_num&description=$description&from_date=$from_date&to_date=$to_date&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
      
            </ul>

                </div>
            </div>
        </div>

    <div class="modal fade" id="ViewWalletHis" tabindex="-1" role="dialog" aria-labelledby="ViewWalletHisLable"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ViewWalletHisLable">10 giao dịch gần nhất</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="walletlisthistory">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $(".wallethis").click(function () {
                var id = $(this).attr('data-id');
                $.get("<?=BASE_URL("admin/wallets/ajax_wallethistory");?>/" + id, function (data) {
                    $("#walletlisthistory").html(data);
                });
            });
        });
    </script>
     <script>
        $(document).ready(function () {
            $(".edit-withdraw-btn").click(function () {
                var id = $(this).attr('data-id');
                $.get("<?=BASE_URL("admin/wallets/ajax_withdraw");?>/" + id, function (data) {
                    $("#WithdrawAjaxContent").html(data);
                });
                $("#WithdrawModal").modal();
                return false;
            });
        });
    </script>
        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>