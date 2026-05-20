<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
 
?>



<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Bảo mật tài khoản</a>
                </li>
                            </ol>
        </div>
    </div>

        <div class="section-gap">
        <div class="container">
                <div class="row">
        <div class="col-12">
            
        </div>
        <div class="col-12">
            <div class="description mb-3">
                <div class="title">
                    Bảo mật tài khoản
                </div>
            </div>
        </div>
            	<div id="thongbao"></div>
        <div class="col-12">
            <div class="box-content table-responsive">
                    <div class="template-1-heading">
                        <h5 class="text-uppercase text-center">Xác thực</h5>
                        <p class="mb-0 text-dark lh-18 text-center">
                          Để kích hoạt phương thức xác thực mật khẩu cấp 2, bạn cần nhập lại mật khẩu cấp 2 đã cài đặt
                        </p>
                    </div>
                    <div class="position-relative mb-2">
    <label for="" class="col-form-label font-weight-bold">Mật khẩu cấp 2 :</label>
    <input type="text" class="form-control" name="matkhaucap2"  id="matkhaucap2" 
           placeholder="Nhập mật khẩu cấp 2 hiện tại của bạn">
</div>

                    <div class="form-group">
                           <input class="form-control" id="token" type="hidden" value="<?=$getUser['token'];?>">        

                    <button type="submit"  id="OnMkc2"  class="btn btn-theme_secondary btn-default font-weight-bold w-100" style="width: 100%">
                <i class="fas fa-upload"></i>
                CẬP NHẬT
            </button>   
                    </div>
                </form>
            </div>
        </div>
        
        

    </div>
        </div>
    </div>
</div>


<script type="text/javascript">
$("#OnMkc2").on("click", function() {

    $('#OnMkc2').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/twofactor/controllers/active-two-level-password.php");?>",
        method: "POST",
        data: {
            matkhaucap2: $("#matkhaucap2").val(),
            token: $("#token").val(),
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#OnMkc2').html(
                    'CẬP NHẬT')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
    if($getUser['twofactor'] != null )
  {
     use_msg_error_link("Vui lòng tắt phương thức xác thực cũ để tạo mới",BASE_URL('security/list'), "3000");
   }
?>