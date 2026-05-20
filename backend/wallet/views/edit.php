<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
    require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
   $teleHelp  =  new TelegramHelper($IULA) ;
 if (!isset($_GET['id'])) {    
    require_once(__DIR__."/../../../frontend/page/views/404.php");
    die();
}
    $id  = xss($_GET['id']);
    $wallet = $IULA->get_row(" SELECT * FROM `users` WHERE `id` = '$id'  ");
   if(!$wallet)
   {
     require_once(__DIR__."/../../../frontend/page/views/404.php");    
     die();
   }
if (isset($_POST['action'])) {
    $sotien = xss($_POST['balance']);
    $action = xss($_POST['action']);
    $description = xss($_POST['description']);

    if ($sotien <= 0 || !is_numeric($sotien)) {
        use_msg_error_link("Số tiền không hợp lệ!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
    } elseif (strlen($description) > 100) {
        use_msg_error_link("Nội dung quá dài!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
    } else {
        require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($IULA);
        
        if ($action == '-') {
            // TIẾN HÀNH TRỪ TIỀN 
            $order_code = "W_" . strtoupper(uniqid());
            $response = $w_helper->RemoveCredits($wallet['id'], abs($sotien), $description ,$order_code, 0,  "withdraw");
            if ($response) {
            $content =  $getUser['email']. ". \n";
               $content .= "Hành động: Trừ tiền cho thành viên ID ".$wallet['id']." \n";
               $teleHelp->sendMessage($content);  
                use_msg_success_link("Trừ tiền ví thành viên thành công!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
            } else {
                use_msg_error_link("Trừ tiền ví thành viên thất bại có thể do số dư không đáp ứng!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
            }

        } elseif ($action == '+') {
            // TIẾN HÀNH CỘNG TIỀN 
            $order_code = "D_" . strtoupper(uniqid());
            $response = $w_helper->AddCredits($wallet['id'], abs($sotien), $description ,$order_code, 0,  "deposit");
            if ($response) {
                $content =  $getUser['email']. ". \n";
                $content .= "Hành động: Cộng tiền cho thành viên ID ".$wallet['id']." \n";
                $teleHelp->sendMessage($content);  
                
                
                use_msg_success_link("Cộng tiền ví thành viên thành công!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
            } else {
                use_msg_error_link("Cộng tiền ví thành viên thất bại!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
            }
        } else {
            use_msg_error_link("Vui lòng chọn hình thức hợp lệ!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
        }
    }
    use_msg_error_link("Lỗi không xác định, admin vui lòng kiểm tra thủ công lại!", BASE_URL("admin/wallets/".$wallet['id']."/edit"), 2000);
} 

     
   
   
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Quỹ | Sửa ví        </div>
            </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
            <div class="row row5">
        <div class="col-12">
            <div class="row row10 rowmb5">
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover table-module mb-0">
                            <tbody>
                            <tr>
                                <td>Thành viên</td>
                                <th><?=$wallet['name'];?></th>
                            </tr>
                            <tr>
                                <td>Địa chỉ ví</td>
                                <th><?=$wallet['number_wallets'];?></th>
                            </tr>
                            <tr>
                                <td>Loại ví</td>
                                <th>VND</th>
                            </tr>
                            <tr>
                                <td>Số dư khả dụng</td>
                                <th><?=format_cash($wallet['money']);?> VND</th>
                            </tr>
                            <tr>
                                <td>Ngày tạo</td>
                                <th><?=$wallet['created_at'];?></th>
                            </tr>
                            <tr>
                                <td>Ngày cập nhật</td>
                                <th><?=$wallet['updated_at'];?></th>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-m1">
                        <form method="POST" action="<?=BASE_URL("admin/wallets/".$wallet['id']."/edit");?>" accept-charset="UTF-8" autocomplete="off">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                <tbody>
                                <tr>
                                    <td style="min-width: 30%">
                                        <label for=""
                                               class="col-form-label font-weight-bold py-0">
                                            Trạng thái:
                                        </label>
                                    </td>
                                    <td>
                                        <div class="custom-control custom-switch switch-module">
                                            <input type="checkbox" class="custom-control-input Switch"
                                                   data-table="wallets" data-id="<?=$wallet['id'];?>" data-col="status"
                                                   id="customSwitch<?=$wallet['id'];?>"
                                                      <?=$wallet['status_wallets'] == '0' ? 'checked' : '';?> >
                                            <label class="custom-control-label"
                                                   for="customSwitch<?=$wallet['id'];?>"></label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <label for=""
                                               class="col-form-label font-weight-bold py-0">
                                            Hình thức:
                                        </label>
                                    </td>
                                    <td>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                   id="inlineCheckbox1" name="action" value="" checked>
                                            <label class="form-check-label"
                                                   for="inlineCheckbox1">Chọn loại</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                   id="inlineCheckbox2" name="action" value="+">
                                            <label class="form-check-label"
                                                   for="inlineCheckbox2">Nạp tiền</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                   id="inlineCheckbox3" name="action" value="-">
                                            <label class="form-check-label" for="inlineCheckbox3">
                                                Rút tiền</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <label for=""
                                               class="col-form-label font-weight-bold py-0">
                                            Số tiền:
                                        </label>
                                    </td>
                                    <td>
                                        <input id="formattedNumberField" type="text" name="balance" class="form-control"
                                               placeholder="Số tiền" aria-label="Recipient's username"
                                               aria-describedby="basic-addon2">

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <label for=""
                                               class="col-form-label font-weight-bold py-0">
                                            Số tiền gồm phí:
                                        </label>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" disabled id="showit"
                                               placeholder="0 VND">
                                    </td>
                                </tr>
                                                                <tr>
                                    <td>
                                        <label for=""
                                               class="col-form-label font-weight-bold py-0">
                                            Mô tả giao dịch:
                                        </label>
                                    </td>
                                    <td>
                                                    <textarea name="description" id="" rows="2"
                                                              class="form-control"
                                                              placeholder="Mô tả giao dịch">Admin deposit/withdraw fund</textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <button type="submit" class="btn btn-primary btn-default">
                                            Thực hiện giao dịch
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        $("#formattedNumberField").on('keyup', function () {
            var n = parseInt($(this).val().replace(/\D/g, ''), 10);
            $("#showit").val(n.toLocaleString());
        });
    </script>
      <script>
      $(document).ready(function () {
            $(".Switch").on('click', function () {
               var isChecked = $(this).prop('checked'); 
                $.ajax({
                    url: "<?=BASE_URL('backend/wallet/controllers/updateToggle.php');?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        action: 'updateToggle',
                        table: $(this).attr('data-table'),
                        col: $(this).attr('data-col'),
                        id: $(this).attr('data-id'),
                        status: isChecked ? 0 : 1, 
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
    <!-- /.content -->
        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>