<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");

$sotin1trang = 40 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;


$where = ' `id` > 0 ';

    

$paygates= " SELECT * FROM `paygates` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Danh sách ngân hàng</div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/paygate/views/heading_links.php");
                ?>
        </div>
    </div>                </div>
            </div>
                <p>Chọn sever rút và bật trạng thái ngân hàng đơn rút mới được đẩy qua api</p>
                <p>Đơn MOMO đẩy qua web mẹ sẽ bị giới hạn, nếu muốn rút momo SLL vui lòng thuê api riêng(Web2m, DVD)</p>
              
 <div class="cpanel-wrap">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <thead>
                    <tr>
                        <th>Tên</th>
                    <th>Mã</th>
                    <th>Số dư</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Sever rút</th>
                    <th>Sever nạp</th>
                    <th>Hành động</th>
                    </tr>
                    </thead>
                    <tbody>
                          <?php foreach($IULA->get_list($paygates) as $list) { ?>  
                        
                                        <tr>
                        <td><?=$list['name'];?></td>
                        <td style="color: <?php echo in_array($list['code'], ['Wallet_VND', 'Momo', 'Localbank_VIETCOMBANK']) ? 'red' : 'black'; ?>; font-weight: <?php echo in_array($list['code'], ['Wallet_VND', 'Momo', 'Localbank_VIETCOMBANK']) ? 'bold' : 'normal'; ?>">
                       <?php echo $list['code']; ?>
                       </td>
                        <td><?=format_cash($list['balance']);?>đ</td>
                        <td> <div class="custom-control custom-switch switch-module ">
                                    <input type="checkbox" class="custom-control-input Switch" data-table="paygates"
                                           data-id="<?=$list['id'];?>" data-col="payment"
                                           id="payment<?=$list['id'];?>"  <?=$list['payment'] == '1' ? 'checked' : '';?> >
                                           >
                                    <label class="custom-control-label" for="payment<?=$list['id'];?>"></label>
                                </div>
                                                    </td>
                        <td>
                            <div class="custom-control custom-switch switch-module ">
                                <input type="checkbox" class="custom-control-input Switch" data-table="paygates"
                                       data-id="<?=$list['id'];?>" data-col="status"
                                       id="status<?=$list['id'];?>"  <?=$list['status'] == '1' ? 'checked' : '';?> > >
                                <label class="custom-control-label" for="status<?=$list['id'];?>"></label>
                            </div>
                        </td>
                      <td><?=$list['withdraw_vendor'];?></td>
                       <td><?=$list['deposit_vendor'];?></td>
                        <td>
                            <a href="<?=BASE_URL("admin/paygate/".$list['id']."/edit");?>"><span
                                        class="my-1 my-lg-0 btn btn-sm_table btn-info">
                                <i class="fas fa-edit"></i> Sửa
                                </span></a>

                             <button style="color:white;" onclick="RemoveRow('<?=$list['id'];?>', '<?=$list['name'];?>')"
                                                        class="my-1 my-lg-0 btn btn-sm_table btn-danger"
                                                        type="button">
                                                        <i
                                                class="fas fa-trash-alt"></i><span class="">Xóa</span>
                                            </button>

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
                                $total = $IULA->num_rows(" SELECT * FROM `paygates` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/paygate/list?"), $from, $total, $sotin1trang) . '</center>';}?>                                        
         
            </ul>

                    </div>
                </div>
            </div>
       <div class="cpanel-wrap">
            <h6>Danh sách chưa cài đặt</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <thead>
                    <tr>
                        <th>Tên</th>
                        <th>Mã cổng</th>
                        <th>Tiền tệ mặc định</th>
                        <th>Hỗ trợ thanh toán</th>
                        <th>Phiên bản</th>
                        <th>Hành động</th>
                    </tr>
                    </thead>
                    <tbody>
                                            <tr>
                            <td>Appota</td>
                            <td>Appota</td>
                            <td>VND</td>
                            <td></td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Appota">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Thanh toán COD</td>
                            <td>Cod</td>
                            <td>VND</td>
                            <td>VND,USD,JPY,EUR,CNY...</td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Cod">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Coinpayments</td>
                            <td>Coinpayment</td>
                            <td>USD</td>
                            <td>USD</td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Coinpayment">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Ngân hàng nội địa</td>
                            <td>Localbank</td>
                            <td>VND</td>
                            <td></td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Localbank">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Ví Momo</td>
                            <td>Momo</td>
                            <td>VND</td>
                            <td></td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Momo">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Ví Ngân Lượng</td>
                            <td>Nganluong</td>
                            <td>VND</td>
                            <td></td>
                            <td>2.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Nganluong">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Onepay</td>
                            <td>Onepay</td>
                            <td>VND</td>
                            <td></td>
                            <td>2.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Onepay">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Cổng thanh toán Paypal</td>
                            <td>Paypal</td>
                            <td>USD</td>
                            <td>USD,EUR,JPY</td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Paypal">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Perfectmoney</td>
                            <td>Perfectmoney</td>
                            <td>USD</td>
                            <td>USD,EUR</td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Perfectmoney">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Smilepay.net</td>
                            <td>Smp</td>
                            <td>TWD</td>
                            <td></td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Smp">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Stripe Credit cards</td>
                            <td>StripePay</td>
                            <td>USD</td>
                            <td>USD,EUR</td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/StripePay">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Usdt Huobi</td>
                            <td>Usdt</td>
                            <td>USDT</td>
                            <td></td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Usdt">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Ví điện tử</td>
                            <td>Wallet</td>
                            <td>VND</td>
                            <td>VND,USD,JPY,EUR,KHR,LAK,TWD,CNY,KRW,RUB....</td>
                            <td>2.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Wallet">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>Webmoney</td>
                            <td>Webmoney</td>
                            <td>USD</td>
                            <td>USD,EUR</td>
                            <td>1.0</td>
                            <td>
                                <a href="<?=BASE_URL("admin/paygate/add");?>/Webmoney">
                                                    <span class="my-1 my-lg-0 btn btn-sm_table btn-warning">
                                <i class="fas fa-plus"></i> Thêm
                                </span>
                                </a>
                            </td>
                        </tr>
                                        </tbody>
                </table>
            </div>
        </div>
       <script type="text/javascript">
function RemoveRow(id, name) {
    cuteAlert({
        type: "question",
        title: "CẢNH BÁO",
        message: "Bạn có chắc chắn muốn xóa  " + name + " không ?",
        confirmText: "Đồng Ý",
        cancelText: "Hủy"
    }).then((e) => {
        if (e) {
            postRemove(id);
        }
    })
}


function postRemove(id) {
    $.ajax({
        url: "<?=BASE_URL('backend/paygate/controllers/removePaygate.php');?>",
        type: 'POST',
        dataType: "JSON",
        data: {
            id: id
        },
        success: function(response) {
            if (response.status == 'success') {
                cuteToast({
                    type: "success",
                    message: response.msg,
                    timer: 3000
                });
            } else {
                cuteToast({
                    type: "error",
                    message: response.msg,
                    timer: 5000
                });
            }
        }
    });
}

</script>


    <script>
      $(document).ready(function () {
            $(".Switch").on('click', function () {
               var isChecked = $(this).prop('checked'); 
                $.ajax({
                    url: "<?=BASE_URL('backend/paygate/controllers/updateToggle.php');?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        action: 'updateToggle',
                        table: $(this).attr('data-table'),
                        col: $(this).attr('data-col'),
                        id: $(this).attr('data-id'),
                        status: isChecked ? 1 : 0, 
                    },
                      success: function(response) {
                    if (response.status == 'success') {
                        cuteToast({
                            type: "success",
                            message: response.msg,
                            timer: 5000
                        });
                    } else {
                        cuteToast({
                            type: "error",
                            message: response.msg,
                            timer: 5000
                        });
                    }
                },
                }).done(function () {

                });
            });
        });

    </script>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>