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

  // LẤY VÍ VND GET PHÍ CHUYỂN TIỀN
  $paygates = $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND'  ");
 #CHUYỂN TIỀN 
 //PHÍ  TIỀN CỐ ĐỊNH
 $t_fixed_fees  =  json_decode($paygates['t_fixed_fees'], true);
 //PHÍ RÚT TIỀN%
 $t_percent_fees  =  json_decode($paygates['t_percent_fees'], true);  
  //MỨC  KHÔNG PHÍ%
 $t_nofees  =  json_decode($paygates['t_nofees'], true); 
 //MIN 
 $t_min  =  json_decode($paygates['t_min'], true); 
 //MAX  
 $t_max  =  json_decode($paygates['t_max'], true); 
 //MAX  NGÀY
 $t_daily_limit  =  json_decode($paygates['t_daily_limit'], true); 

?>



<link rel="stylesheet" href="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Chuyển Tiền</a>
                </li>
                            </ol>
        </div>
    </div>
    
        <div class="section-gap">
        <div class="container">
            
    
        
     <div class="alert-custom alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
      <?=base64_decode($IULA->site('notice_chuyen'));?>    
    </div>
    <div class="section-gap">
        <div class="row">

            <div class="col-md-6">
                                <div class="description mb-3">
                    <div class="title">
                        TẠO YÊU CẦU CHUYỂN TIỀN
                    </div>
                </div>
                <div class="form-m1">
                    	<div id="thongbao"></div>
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
                                    Tài khoản nhận:
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <input  type="text"
                                       placeholder="Nhập email hoặc số điện thoại hoặc username"
                                       class="form-control" name="taikhoannhan"  id="taikhoannhan"  value=""/>
                            </div>
                        </div>
                        <div class="row row10">
                            <div class="col-5 col-sm-4">
                                <label for="" class="col-form-label font-weight-bold">
                                    Tên người nhận:
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <input id="payee_name" type="text" class="form-control" name="payee_name" value="" readonly>
                            </div>
                        </div>
                        <div class="row row10">
                            <div class="col-5 col-sm-4">
                                <label for="" class="col-form-label font-weight-bold">
                                    Số tiền:
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <input type="text" class="form-control fnum" name="sotien"  id="sotien" value=""
                                       placeholder="đ">
                            </div>
                        </div>

                        <div class="row row10">
                            <div class="col-5 col-sm-4">
                                <label for="" class="col-form-label font-weight-bold">
                                    Nội dung
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <input name="description" id="description" class="form-control" rows="4"
                                          placeholder="Nội dung">
                            </div>
                        </div>
                          <?php  if($getUser['twofactor'] == 'MKC2'){ ?>
                         <div class="row row10">
                            <div class="col-5 col-sm-4">
                                <label for="" class="col-form-label font-weight-bold">
                                   Mật khẩu cấp 2
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <input name="code" id="code" class="form-control" 
                                          placeholder="Mật khẩu cấp 2">
                            </div>
                        </div>
                          <?php   }?>   
                          <?php  if($getUser['twofactor'] == '2FA'){ ?>
                        <div class="row row10">
                            <div class="col-5 col-sm-4">
                                <label for="" class="col-form-label font-weight-bold">
                                  Mã Google2FA 
                                </label>
                            </div>
                            <div class="col-7 col-sm-8">
                                <input name="code" id="code" class="form-control" 
                                          placeholder="Mã Google2FA">
                            </div>
                        </div>
                          <?php   }?>   
                         <input name="token" id="token" type="hidden" value="<?=$getUser['token'];?>">
                        <div class="row row10">
                            <div class="col-sm-8 offset-sm-4 text-center">
                                <button type="submit" id="Chuyentien" class="btn btn-theme_secondary  btn-default font-weight-bold w-100">
                                   <i class="fas fa-upload"></i> CHUYỂN TIỀN NGAY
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
                                <td>Phí %</td>
                                <th><?=floatval($t_percent_fees[$getUser['nhom_ck']]);?> %</th>
                            </tr>
                             <tr>
                                <td>Phí cố định</td>
                                <th><?=floatval($t_fixed_fees[$getUser['nhom_ck']]);?> VND</th>
                            </tr>
                             <tr>
                                <td>Tổng hạn mức ngày</td>
                                <th><?=format_cash(floatval($t_daily_limit[$getUser['nhom_ck']]));?> VND</th>
                            </tr>
                            <tr>
                                <td>Số tiền tối thiểu</td>
                                <th><?=format_cash(floatval($t_min[$getUser['nhom_ck']]));?> VND</th>
                            </tr>
                            <tr>
                                <td>Số tiền tối đa</td>
                                <th><?=floatval($t_max[$getUser['nhom_ck']] ?? 0) !== 0 ? format_cash(floatval($t_max[$getUser['nhom_ck']])).'VND' : 'Không giới hạn'; ?></th>
                            </tr>
                        </table>
                    </div>
                    
                            </div>
        </div>
    </div>
 <div class="mt-4">
    <div class="description mb-3">
        <div class="sub-title">
            Lịch sử chuyển tiền
        </div>
    </div>
    <div class="table-responsive">
        <table id="example1" class="table table-bordered table-striped table-module">
            <thead>
                <tr>
                    <th class="text-center">Mã đơn hàng</th>
                    <th class="text-center">Số tiền</th>
                    <th class="text-center">Người nhận / Chuyển</th>
                    <th class="text-center">Nội dung</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $historyList = $IULA->get_list("SELECT * FROM `wallet_history` WHERE `type` = 'transfer' AND (`user_id` = '".$getUser['id']."' OR `user_id_nhan` = '".$getUser['id']."') ORDER BY id DESC");
                if (!empty($historyList)) {
                    foreach ($historyList as $transfer) {
                        $isSender = ($transfer['user_id'] == $getUser['id'] && $transfer['type_money'] == '-');
                        $isReceiver = ($transfer['user_id_nhan'] == $getUser['id'] && $transfer['type_money'] == '+');
                        if ($isSender || $isReceiver) {
                            $displayAmount = ($isSender ? '-' : '+') . format_cash($transfer['sotienthaydoi']);
                            $otherUserId = $isSender ? $transfer['user_id_nhan'] : $transfer['user_id_chuyen'];
                            $otherUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$otherUserId."'");
                            if (empty($otherUser) && $isReceiver) {
                                $otherUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$transfer['user_id_chuyen']."'");
                            }
                            ?>
                            <tr>
                                <td class="text-center"><?= htmlspecialchars($transfer['order_code']); ?></td>
                                <td class="text-center"><?= htmlspecialchars($displayAmount); ?> đ</td>
                                <td class="text-center">
                                    <?php if (!empty($otherUser)) { ?>
                                        <p class="mb-0"><?= htmlspecialchars($otherUser['name']); ?></p>
                                        <p class="text-13px text-muted mb-0"><?= htmlspecialchars($otherUser['email']); ?></p>
                                    <?php } else { ?>
                                        <p class="mb-0 text-danger">Không xác định</p>
                                    <?php } ?>
                                </td>
                                <td class="text-center"><?= htmlspecialchars($transfer['message']); ?></td>
                                <td class="text-center"><span class="badge badge-module badge-success">Thành công</span></td>
                                <td class="text-center"><?= htmlspecialchars($transfer['created_at']); ?></td>
                            </tr>
                        <?php 
                        }
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-center text-muted">Không có giao dịch nào</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

 <script type="text/javascript">
            $('#taikhoannhan').change(function() {
                var ketqua = 'Đang tìm kiếm';
                document.getElementById("payee_name").value = (ketqua.toString().replace(
                    /(.)(?=(\d{3})+$)/g, '$1.'));
                $.ajax({
                url: "<?=BASE_URL("frontend/wallet/controllers/check-name-transfer.php");?>",
                method: "POST",
                data: {
                 taikhoannhan: $("#taikhoannhan").val(),
                 token: $("#token").val(),
                   },
                  success: function(response) {
                var ketqua = response;
               document.getElementById("payee_name").value = (ketqua.toString().replace(
                /(.)(?=(\d{3})+$)/g, '$1') + '');
    }
});
            });
            </script>

    
<script type="text/javascript">
$("#Chuyentien").on("click", function() {

    $('#Chuyentien').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/wallet/controllers/transfer.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            taikhoannhan: $("#taikhoannhan").val(),
            description: $("#description").val(),
            code: $("#code").val(),
            sotien: $("#sotien").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Chuyentien').html(
                    '<i class="fas fa-upload"></i> CHUYỂN TIỀN NGAY')
                .prop('disabled', false);
        }
    });
});
</script>
 <script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/jszip/jszip.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?=BASE_URL('public/AdminLTE3');?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>