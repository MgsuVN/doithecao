<?php

    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    
    $row_api = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_key` ='".xss(base64_decode(base64_decode($_GET['id'])))."' ");
    if (!$row_api) {
    header("Location: /");
    exit();
    }
    
    
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    


?>
<div id="main" class="main">
    
    <div class="section-gap">
        <div class="container">
                <div class="row">
        <div class="col-12 mt-3">
            <div class="row">
                <div class="col-md-6">
                    <div class="description mb-3">
                        <div class="title">
                           Thông tin kết nối của bạn 
                        <div id="thongbao" class="mt-2"></div>
                        </div>
                    </div>
                      <i>Thông tin này chỉ hiện 1 lần duy nhất, sau khi thoát trang này bạn sẽ không thể xem lại api key này</i>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Loại API:</label>
                        <input type="text" class="form-control"
                               value="<?=$row_api['module'];?>" readonly>
                    </div>
                 <div class="form-group">
    <label class="mb-2 font-weight-bold">Kiểu:</label>
    <select id="callback_type" class="form-control">
        <option value="POST" <?= ($row_api['callback_type'] == 'POST') ? 'selected' : ''; ?>>POST</option>
        <option value="GET" <?= ($row_api['callback_type'] == 'GET') ? 'selected' : ''; ?>>GET</option>
    </select>
</div>

                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Đường dẫn nhận dữ liệu (Callback Url):</label>
                        <input type="text" id='callback' class="form-control"
                               value="<?=$row_api['callback'];?>">
                    </div>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Địa chỉ IP (không bắt buộc):</label>
                        <input type="text" class="form-control"
                               placeholder="Địa chỉ IP (không bắt buộc)" value="<?=$row_api['ips'];?>">
                    </div>
                    <div class="form-group mb-4">
                        <input type="hidden" id="token" value="<?=$getUser['token'] ;?>">
                        <button id='updateMerchant' type="submit" class="btn btn-primary">Cập nhật</button>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

        </div>
    </div>
</div>
<script type="text/javascript">
$("#updateMerchant").on("click", function() {
    $('#updateMerchant').html('<i class="fa fa-sync-alt fa-spin"></i> Đang cập nhật...').prop('disabled', true);

    $.ajax({
        url: "<?= BASE_URL('frontend/merchant/controllers/update-merchant.php'); ?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            partner_key: "<?=$row_api['partner_key'];?>", // Lấy Partner Key từ URL
            callback_type: $("#callback_type").val(),
            callback: $("#callback").val(),
            ips: $("#ips").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#updateMerchant').html('<i class="fas fa-save"></i> Cập Nhật').prop('disabled', false);
        }
    });
});
</script>

  
<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>