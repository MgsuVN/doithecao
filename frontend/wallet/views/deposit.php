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


  // LẤY VÍ VND GET PHÍ RÚT
  $paygates = $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND'  ");
 //MIN 
 $d_min  =  json_decode($paygates['d_min'], true); 
 //MAX  
 $d_max  =  json_decode($paygates['d_max'], true); 
 //MAX  NGÀY
 $d_daily_limit  =  json_decode($paygates['d_daily_limit'], true); 
 $deposit_paygate =    json_decode($paygates['deposit_paygate']);
?>




<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Nạp Tiền</a>
                </li>
                            </ol>
        </div>
    </div>
    <div id="thongbao"></div>
        <div class="section-gap">
        <div class="container">
            
    
        
     <div class="alert-custom alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
      <?=base64_decode($IULA->site('notice_naptien'));?>    
    </div>
    <div class="section-gap">
        <div class="row">

            <div class="col-md-6">
                                <div class="description mb-3">
                    <div class="title">
                        TẠO YÊU CẦU NẠP TIỀN
                    </div>
                </div>
                <div class="form-m1">
                    	
                        <input name="token" id="token" type="hidden" value="<?=$getUser['token'];?>">
                        <div class="row row10">
                            <div class="col-12">
                                <label for="" class="col-form-label">
                                    Số dư quỹ: <b
                                        class="font-weight-bold text-success"><?=format_cash($getUser['money']);?>  VND</b>
                                </label>
                            </div>
                        </div>
                        <div class="row row10">
                            <div class="col-5 col-sm-4">
                                <label for="" class="col-form-label font-weight-bold">
                                    Số tiền nạp:
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <input name="net_amount" type="text" class="form-control fnum" id="net_amount"
                                       placeholder="Số tiền nạp"
                                       value="">
                                <span
                                    class="text-danger text-small">Tối thiểu <?=format_cash(floatval($d_min[$getUser['nhom_ck']] ??  0));?> VND   , Tối đa <?=format_cash(floatval($d_max[$getUser['nhom_ck']] ??  0 ));?>VND</span>
                            </div>
                        </div>
                        <div class="row row10">
                            <div class="col-5 col-sm-4">
                                <label for="" class="col-form-label font-weight-bold">
                                    Cổng thanh toán:
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <select class="form-control" name="paygate_code" id="paygate_code"  required>
                                    <?php foreach($deposit_paygate as $list) { ?> 
                                   <option value="<?=$list;?>"><?= $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` ='$list'  ")['name'];?></option>
                                    <?php }?>
            </select>
                            </div>
                        </div>
                        <div class="row row10">
                            <div class="col-sm-8 offset-sm-4 text-center text-center">
                                  <button type="submit" id="Naptien" class="btn btn-primary btn-default font-weight-bold w-100">
                                  <i class="fas fa-upload"></i> NẠP TIỀN NGAY
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6 mt-4 mt-lg-0">
                                    <div class="description mb-1">
                        <div class="small-title">
                            Hạn mức và phí:
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-module">
                            <tr>
                                <td>Tổng hạn mức ngày</td>
                                <th><?=format_cash(floatval($d_daily_limit[$getUser['nhom_ck']] ??  0));?> đ</th>
                            </tr>
                            <tr>
                                <td>Số tiền tối thiểu</td>
                            <th><?=format_cash(floatval($d_min[$getUser['nhom_ck']] ??  0));?> đ</th>
                            </tr>
                            <tr>
                                <td>Số tiền tối đa</td>
                            <th><?=format_cash(floatval($d_max[$getUser['nhom_ck']] ??  0));?> đ</th>
                            </tr>
                        </table>
                    </div>
                                                    <div class="mt-4">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-module">
                                <tr>
                                    <th>Cổng thanh toán</th>
                                    <th class="text-center">Phí cố định</th>
                                    <th class="text-center">Phí %</th>
                                    <th class="text-center">Mức nạp không phí</th>
                                </tr>
                          <?php foreach($deposit_paygate as $list) { 
                            $nganhang =  $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` ='$list'  ");
                            $phicodinh = json_decode($nganhang['d_fixed_fees'], true);
                            $phiphantram = json_decode($nganhang['d_percent_fees'], true);
                            $muckhongphi = json_decode($nganhang['d_nofees'], true);
                             ?>                                                                    <tr>
                                        <td><?=$nganhang['name'];?></td>
                                <td class="text-center"><?=format_cash(floatval($phicodinh[$getUser['nhom_ck']] ??  0));?>đ</td>
                                <td class="text-center"><?=floatval($phiphantram[$getUser['nhom_ck']] ??  0);?>%
                                <td class="text-center"><?=format_cash(floatval($muckhongphi[$getUser['nhom_ck']] ??  0));?>đ
                                            %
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
                Lịch sử nạp tiền
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-module">
                <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th class="text-center">Số tiền</th>
                     <th class="text-center">Phí</th>
                    <th>Cổng thanh toán</th>
                    <th>Ngày tạo</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
                 <?php foreach($IULA->get_list("SELECT * FROM `wallet_orders_naptien` WHERE  `user_id` = ".$getUser['id']."  ORDER BY id DESC LIMIT $from,$sotin1trang") as $lichsu) {
                             ?>   
                       <tr>
                   <td><?=$lichsu['order_code'];?></td>
                <td class="text-center"><?=format_cash($lichsu['net_amount']);?>đ </td>
                 <td class="text-center"><?=$lichsu['fees'];?> </td>
                <td class="text-center"><?=$lichsu['paygate_code'];?> </td>
                 <td class="text-center"><?=$lichsu['created_at'];?> </td>
                   <td class="text-center"><?= status_order($lichsu['status']);?> </td>
                   <td class="text-center">
                        <a href="<?=BASE_URL('order');?>/<?=$lichsu['order_code'];?>"
                           class="btn btn-sm_table btn-outline-primary">
                            Xem <i class="fas fa-eye"></i>
                        </a>
                    </td>
                                    </tr>
                    <?php }?>
                </thead>
                <tbody>
               </tbody>
            </table>
        </div>
         <ul class="pagination" role="navigation">
                                        <?php
                                $total = $IULA->num_rows(" SELECT * FROM `wallet_orders_naptien` WHERE `user_id` = ".$getUser['id']."  ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("wallet/deposit/vnd?"), $from, $total, $sotin1trang) . '</center>';}?>
                                  </ul> 
                                    </div>
    </div>

        </div>
    </div>
</div>


<script type="text/javascript">
$("#Naptien").on("click", function() {

    $('#Naptien').html('<i class="fa fa-sync-alt fa-spin"></i> ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/wallet/controllers/deposit.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            net_amount: $("#net_amount").val(),
            paygate_code: $("#paygate_code").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Naptien').html(
                    '<i class="fas fa-upload"></i> NẠP TIỀN NGAY')
                .prop('disabled', false);
        }
    });
});
</script>

<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>