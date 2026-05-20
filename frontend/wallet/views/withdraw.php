<?php 
   $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    
    
     $sotin1trang = 10;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;



$where = ' `user_id` = '.$getUser['id'].' ';
$status = '';
$order_code = '';
$account_num = '';
if(!empty($_GET['status']))
{
    $status = xss($_GET['status']);
   $where .= " AND `status` = '$status'";
}  
if(!empty($_GET['account_num']))
{
    $account_num = xss($_GET['account_num']);
   $where .= " AND `account_num` = '$account_num'";
}  

if(!empty($_GET['order_code']))
{
    $order_code = xss($_GET['order_code']);
  
        $where .= " AND `order_code` = '$order_code'";
    }



  // LẤY VÍ VND GET PHÍ RÚT
  $paygates = $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND'  ");
 //MIN 
 $w_min  =  json_decode($paygates['w_min'], true); 
 //MAX  
 $w_max  =  json_decode($paygates['w_max'], true); 
 //MAX  NGÀY
 $w_daily_limit  =  json_decode($paygates['w_daily_limit'], true); 
 $withdraw_paygate =    json_decode($paygates['withdraw_paygate']);

?>




<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Rút Tiền</a>
                </li>
                            </ol>
        </div>
    </div>
        	<div id="thongbao"></div>

        <div class="section-gap">
        <div class="container">
            
        
     <div class="alert-custom alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
      <?=base64_decode($IULA->site('notice_ruttien'));?>    
    </div>
    <div class="section-gap">
                            

        <div class="row">
            <div class="col-md-6 col-lg-5">
                <div class="description mb-3">
                    <div class="title text-uppercase">
                        Rút quỹ
                    </div>
                </div>
                <div class="form-m1">
                        <div class="row row10 rowmb5">
                            <div class="col-12">
                                <label for="" class="col-form-label">
                                    Số dư quỹ: <b class="font-weight-bold text-success"><?=format_cash($getUser['money']);?> VND</b>
                                </label>
                                <input name="token" id="token" type="hidden" value="<?=$getUser['token'];?>">
                            </div>
                        </div>
                        <div class="row row10 rowmb5">
    <label for="" class="col-form-label col-sm-4 font-weight-bold">
        Số tiền rút:
    </label>
    <div class="col-sm-8">
        <input name="sotienrut" type="number" class="form-control fnum" id="sotienrut" placeholder="Số tiền" value="">
        <span class="text-danger text-small">Tối thiểu <?= format_cash(floatval($w_min[$getUser['nhom_ck']] ?? 0)); ?> VND, Tối đa <?= format_cash(floatval($w_max[$getUser['nhom_ck']] ?? 0)); ?> VND</span>
    </div>
</div>

                       <div class="row row10 rowmb5">
    <label for="" class="col-form-label col-sm-4 font-weight-bold">
    </label>
    <div class="col-sm-8">
        <input type="text" class="form-control" id="giatrichuyendoi" readonly>
    </div>
</div>

<script>
document.getElementById('sotienrut').addEventListener('input', function(e) {
    var value = parseInt(e.target.value);
    if (!isNaN(value)) {
        var formattedValue = formatNumber(value);
        document.getElementById('giatrichuyendoi').value = formattedValue;
    }
});

function formatNumber(num) {
  return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + "đ";
}
</script>
                        <div class="row row10 rowmb5 align-items-center">
                            <label for="" class="col-form-label col-sm-4 font-weight-bold">
                                Chọn ngân hàng<br>
                                (
                                <a href="<?=$base_url;?>/localbank/list" class="text-danger font-weight-bold">Thêm ngân hàng</a>
                                )
                            </label>
                            <div class="col-sm-8">
                               <select name="paygate_id" id="paygate_id" class="form-control">
                            <option value="">--- Chọn ngân hàng ---</option>
                              <?php foreach($IULA->get_list("SELECT * FROM `localbanks_user` WHERE  `user_id` =  '".$getUser['id']."' ORDER  BY id ASC ") as $nganhang) {
                               if (!in_array($nganhang['paygate_code'], json_decode($paygates['withdraw_paygate'], true))) 
                               { 
                                  continue ; 
                               }
                               $paygatesname = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$nganhang['paygate_code']."' ")['name'];
                              ?>
                               <option value="<?=$nganhang['id'];?>"><?=$paygatesname;?> / <?=$nganhang['account_num'];?> / <?=$nganhang['account_name'];?></option>
                                
                                  <?php }?>
                               

                                                    </select>
                            </div>
                        </div>
                          <?php  if($getUser['twofactor'] == 'MKC2'){ ?>
                         <div class="row row10 rowmb5">
                            <label for="" class="col-form-label col-sm-4 font-weight-bold">
                              Mật khẩu cấp 2
                            </label>
                            <div class="col-sm-8">
                                <input name="code" type="text" class="form-control " id="code" placeholder="Mật khẩu cấp 2"
                                       value="">
                            </div>
                        </div>
                         <?php   }?>   
                          <?php  if($getUser['twofactor'] == '2FA'){ ?>
                         <div class="row row10 rowmb5">
                            <label for="" class="col-form-label col-sm-4 font-weight-bold">
                              Mã Google2FA 
                            </label>
                            <div class="col-sm-8">
                                <input name="code" type="text" class="form-control " id="code" maxlength"6" placeholder="Google2FA"
                                       value="" >
                            </div>
                        </div>
                         <?php   }?>   
                        <div class="row row10">
                            <div class="col-sm-8 offset-sm-4 text-center text-center">
                                 <button type="submit" id="Ruttien" class="btn btn-theme_secondary btn-default font-weight-bold w-100">
                                   <i class="fas fa-upload"></i> RÚT TIỀN NGAY
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-6 col-lg-7 mt-4 mt-lg-0">
                                <div class="description mb-1">
                    <div class="small-title text-uppercase">
                        Hạn mức và phí:
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-module">
                        <tr>
                            <td style="width: 50%">Tổng hạn mức ngày</td>
                            <th><?=format_cash(floatval($w_daily_limit[$getUser['nhom_ck']] ??  0));?> đ</th>
                        </tr>
                        <tr>
                            <td>Số tiền tối thiểu</td>
                            <th><?=format_cash(floatval($w_min[$getUser['nhom_ck']] ??  0));?> đ</th>
                        </tr>
                        <tr>
                            <td>Số tiền tối đa</td>
                            <th><?=format_cash(floatval($w_max[$getUser['nhom_ck']] ??  0));?> đ</th>
                        </tr>
                    </table>
                </div>

                                    <div class="mt-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-module">
                            <tr>
                                <th style="width: 50%">Cổng thanh toán</th>
                                <th class="text-center">Phí cố định</th>
                                <th class="text-center">Phí %</th>
                                <th class="text-center">Mức rút không phí</th>
                            </tr>
                          <?php foreach($withdraw_paygate as $list) { 
                            $nganhang =  $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` ='$list'  ");  
                            $phicodinh = json_decode($nganhang['w_fixed_fees'], true);
                            $phiphantram = json_decode($nganhang['w_percent_fees'], true);
                            $muckhongphi = json_decode($nganhang['w_nofees'], true);
                             ?>
                             <tr>
  
                                <td><?=$nganhang['name'];?></td>
                                <td class="text-center"><?= format_cash(floatval($phicodinh[$getUser['nhom_ck']] ?? 0)); ?>đ</td>
                                <td class="text-center"><?= floatval($phiphantram[$getUser['nhom_ck']] ?? 0); ?>%</td>
                                <td class="text-center">
    <?php
    $nhom_ck_key = $getUser['nhom_ck'];
    $muckhongphi_value = isset($muckhongphi[$nhom_ck_key]) ? floatval($muckhongphi[$nhom_ck_key]) : '';

    if ($muckhongphi_value !== '') {
        echo format_cash($muckhongphi_value) . 'đ';
    }
    ?>
</td>
                                
                            </tr>
                               <?php }?>
                                                        </table>
                    </div>
                </div>
                                                    </div>
        </div>
    </div>
    <div class="mt-4">
        <div class="description mb-3">
            <div class="sub-title">
                Lịch sử rút tiền
            </div>
        </div>
            <div class="row">
        <div class="col-md-12">
            <div class="table-filter form-inner mb-2">
                <div class="form-m1">
<form action="" name="formSearch" method="GET">
    <div class="row row5 rowmb3">
                                    <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<input class="form-control" value="<?=$order_code;?>" name="order_code" placeholder="Hóa đơn">
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<input class="form-control" value="<?=$account_num;?>" name="account_num" placeholder="Tài khoản nhận">
</div>

                    </div>
                </div>
                       <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<select name="status" class="form-control">

  <option value="">Trạng thái</option>
    <option <?=$status == 'pending' ? 'selected' : '';?> value="pending">Chờ Xử Lý</option>
  <option  <?=$status == 'completed' ? 'selected' : '';?>  value="completed">Thành Công</option>
    <option  <?=$status == 'canceled' ? 'selected' : '';?>  value="canceled" >Đã Hủy</option>

</select>
</div>

                    </div>
                </div>
                           
                            <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
            <button class="btn button-theme btn-primary btn-small text-nowrap m-1 my-md-0" type="submit" name="submit" value="filter">
                <span class="fas fa-search me-1"></span>
                Lọc
            </button>
            <a href="<?=$base_url;?>/wallet/withdraw/vnd" class="btn button-theme btn-danger btn-small text-nowrap m-1 my-md-0">
                <i class="fa fa-trash-alt me-1"></i>
                Bỏ lọc
            </a>
        </div>
    </div>
</form>
</div>

            </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-module">
                <thead>
                    
                <tr>
                    <th>Hóa đơn</th>
                    <th class="text-center">Số tiền</th>
                    <th>Ngân hàng</th>
                    <th>Tên tài khoản</th>
                    <th>Số tài khoản</th>
                    <th class="text-center">Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th class="text-center">Hành động</th>
                </tr>
                </thead>
                <tbody>
                    <?php foreach($IULA->get_list("SELECT * FROM `wallet_orders_ruttien` WHERE $where  ORDER BY id DESC LIMIT $from,$sotin1trang ") as $withdraw) {
                             ?>
                            <tr>
                    <td><?=$withdraw['order_code'];?></td>
                    <td class="text-center"><b class="text-danger">-<?=format_cash($withdraw['pay_amount']);?>đ</b></td>
                    <td><?=$IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '".$withdraw['paygate_code']."' ")['name']?? 'Ngân hàng không rõ';?> </td>
                    <td><?=$withdraw['account_name'];?></td>
                    <td><?=$withdraw['account_num'];?></td>
                    <td class="text-center">
                     <?=status_order($withdraw['status']);?>
                    </td>
                    <td><?=$withdraw['created_at'];?></td>
                    <td class="text-center">
                        <a href="<?=BASE_URL('order');?>/<?=$withdraw['order_code'];?>"
                           class="btn btn-sm_table btn-outline-primary">
                            Xem <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                   <?php }?>
                </tbody>
            </table>
              <div>
                   <ul class="pagination" role="navigation">
                                        <?php
                                $total = $IULA->num_rows(" SELECT * FROM `wallet_orders_ruttien` WHERE $where  ORDER  BY id DESC");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("wallet/withdraw/vnd?"), $from, $total, $sotin1trang) . '</center>';}?>
                                </ul>       </div>
                        </div>
    </div>


        </div>
    </div>
</div>

             
            
<script type="text/javascript">
$("#Ruttien").on("click", function() {

    $('#Ruttien').html('<i class="fa fa-sync-alt fa-spin"></i> ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/wallet/controllers/withdraw.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            paygate_id: $("#paygate_id").val(),
             code: $("#code").val(),
            sotienrut: $("#sotienrut").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Ruttien').html(
                    ' RÚT TIỀN NGAY')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>