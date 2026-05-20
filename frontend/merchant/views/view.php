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
                        
                        </div>
                    </div>
                      <i>Thông tin này chỉ hiện 1 lần duy nhất, sau khi thoát trang này bạn sẽ không thể xem lại api key này</i>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Partner ID:</label>
                        <input type="text" class="form-control" value="<?=$row_api['partner_id'];?>">
                    </div>

                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Partner Key:</label>
                        <input type="text" class="form-control" value="<?=$row_api['partner_key'];?>">
                    </div>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Mã ví điện tử:</label>
                        <input type="text" class="form-control" value="<?=$row_api['wallet_num'];?>">
                    </div>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Loại API:</label>
                        <input type="text" class="form-control"
                               value="<?=$row_api['module'];?>" readonly>
                    </div>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Kiểu:</label>
                        <input type="text" class="form-control" value="<?=$row_api['callback_type'];?>">
                    </div>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Đường dẫn nhận dữ liệu (Callback Url):</label>
                        <input type="text" class="form-control"
                               value="<?=$row_api['callback'];?>">
                    </div>
                    <div class="form-group">
                        <label class="mb-2 font-weight-bold">Địa chỉ IP (không bắt buộc):</label>
                        <input type="text" class="form-control"
                               placeholder="Địa chỉ IP (không bắt buộc)" value="<?=$row_api['ips'];?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

        </div>
    </div>
</div>
 
  
<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>