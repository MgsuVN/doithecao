    
                <div class="col-md-12">
                    <div class="heading-m1">
                        <div class="title">
                            Thông tin đơn hàng
                        </div>
                    </div>
                 <article class="card" style="margin-bottom: 15px">
                        <div class="card-body row">
                            <div class="col"><strong>Mã đơn hàng #:</strong> <br> <?=$order_naptien['order_code'];?> 
                            </div>
                            <div class="col"><strong>Tổng số tiền:</strong>
                                <br> <?=format_cash($order_naptien['net_amount']);?> đ</div>
                             <div class="col"><strong>TT hóa đơn:</strong><br>
                              <?=status_all($order_naptien['status']);?>
                            </div>
                            <div class="col"><strong>Ngày tạo:</strong>
                                <br> <?=$order_naptien['created_at'];?>  </div>
                        </div>
                    </article>

                    
                                            <table class="table table-bordered table-striped dataTable table-module">
    <tbody>
    <tr>
        <td>Quỹ</td>
        <td>Ví <?=$_ENV['LINK_WEB_MINH'];?> </td>
    </tr>
        <tr>
        <td>Số tiền  nạp </td>
        <td>
                            <strong class="text-success"> <?=format_cash($order_naptien['pay_amount']);?>đ</strong>
            
        </td>
    </tr>
                <tr>
       <tr>
        <td>Phí nạp</td>
        <td>
                            <strong class="text-danger"> <?=format_cash($order_naptien['fees']);?>đ</strong>
            
        </td>
          </tr>
         <tr>
         <td>Tiền sẽ nhận</td>
        <td>
                            <strong class="text-success"> <?=format_cash($order_naptien['net_amount']);?>đ</strong>
            
        </td>
    </tr>
                <tr>              
        <td>Trạng thái đơn hàng</td>
        <td>
            <?=status_all($order_naptien['status']);?>
        </td>
    </tr>
    </tbody>
</table>
                    
                                            <div class="heading-m1">
                            <div class="title">
                                Thông tin thanh toán<?=$order_naptien['status'] == 'xuly' ? ' <i class="fa fa-sync-alt fa-spin"></i>Đang chờ': '' ;?> 
                            </div>
                        </div>

<?php 
    $infobankadmin = $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` = '".$order_naptien['paygate_code']."'  ");
?>
<table class="table table-bordered table-module">
    <thead>
    <tr>
        <th>Ngân hàng</th>
        <th colspan="2"><b><?=$infobankadmin['name'];?></b></th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>Số tài khoản:</td>
        <td><b><?=$infobankadmin['sotaikhoan_admin'];?>  </b>
           <button onclick="copy()" data-toggle="tooltip" title="hệ thống sẽ copy mã thẻ" class="copyaccnum btn btn-primary btn-xs"   data-clipboard-text="<?=$infobankadmin['sotaikhoan_admin'];?>"><i class="fas fa-copy"></i></button> 
        </td>
          <td rowspan="4" width="200px">
             <?php  if($infobankadmin['code'] == 'MOMO' && $infobankadmin['token_nap'] != ''){ ?>  
<style>.image-qr-code {
  width: 200px; 
  height: 200px; 
  object-fit: cover;
  object-position: center; 
}</style>
            <?=file_get_contents("https://api.web2m.com/momoqrcodeapi/".$infobankadmin['sotaikhoan_admin']."/".$order_naptien['net_amount']);?>
              <?php }else if($infobankadmin['code'] == 'MOMO' && $infobankadmin['token'] == ''){?>
              
            <img src="<?=BASE_URL('');?><?=$infobankadmin['logo'];?> " width="200px">
        <?php  } else{?>  
            <img src="https://img.vietqr.io/image/<?=$infobankadmin['bank_id'];?>-<?=$infobankadmin['sotaikhoan_admin'];?>-qr_only.jpg?amount=<?=$order_naptien['net_amount'];?>&addInfo=<?=$order_naptien['description'];?>&accountName=<?=$infobankadmin['tentaikhoan_admin'];?>" width="200px">
  <?php  }?>  
        </td>
            </tr>
            <tr>
            <td width="30%">Chủ tài khoản:</td>
            <td><b><?=$infobankadmin['tentaikhoan_admin'];?></b>
            </td>
        </tr>
        <tr>
        <td>Số tiền:</td>
        <td><b><?=format_cash($order_naptien['net_amount']);?> VND</b>
       <button onclick="copy()" data-toggle="tooltip" title="hệ thống sẽ copy mã thẻ" class="copyamount btn btn-primary btn-xs"   data-clipboard-text="<?=$order_naptien['net_amount'];?>"><i class="fas fa-copy"></i></button> 

        </td>
    </tr>
    <tr>
        <td>Nội dung chuyển tiền:</td>
        <td><b><?=$order_naptien['description'];?></b>
       <button onclick="copy()" data-toggle="tooltip" title="hệ thống sẽ copy mã thẻ" class="copymes btn btn-primary btn-xs"   data-clipboard-text="<?=$order_naptien['description'];?>"><i class="fas fa-copy"></i></button> 

        </td>
    </tr>
    </tbody>
</table>
<div class="text-danger">Vui lòng thanh toán vào số tài khoản bên trên. Yêu cầu copy chính xác số tiền và nội dung chuyển khoản đối với loại chuyển khoản. Hệ thống sẽ hủy giao dịch nếu không nhận được thanh toán trong vòng 15 phút</div>
                        <input name="token" id="token" type="hidden" value="<?=$getUser['token'];?>">
                        <input name="order_code" id="order_code" type="hidden" value=" <?=$order_naptien['order_code'];?>">
                                     <div class="text-right">
                                    <button  id="Huynaptien"  class="btn btn-danger">Hủy nạp tiền</button>
                                                    </div>
                    
                </div>

<script type="text/javascript">
$("#Huynaptien").on("click", function() {

    $('#Huynaptien').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/wallet/controllers/cancel-deposit.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            order_code: $("#order_code").val(),
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Huynaptien').html(
                    'Hủy nạp tiền')
                .prop('disabled', false);
        }
    });
});
</script>
   
<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.6/clipboard.min.js"></script>
<script>
    var clipboard = new ClipboardJS('.copyaccnum');

    clipboard.on('success', function (e) {
        console.log(e);

    });

    clipboard.on('error', function (e) {
        console.log(e);
    });
</script>

<script>
    var clipboard = new ClipboardJS('.copyamount');

    clipboard.on('success', function (e) {
        console.log(e);

    });

    clipboard.on('error', function (e) {
        console.log(e);
    });
</script>

<script>
    var clipboard = new ClipboardJS('.copymes');

    clipboard.on('success', function (e) {
        console.log(e);

    });

    clipboard.on('error', function (e) {
        console.log(e);
    });
</script>
<script>
function copy() {
    cuteToast({
        type: "success",
        message: "Đã sao chép vào bộ nhớ tạm",
        timer: 5000
    });
}</script>               
                  
