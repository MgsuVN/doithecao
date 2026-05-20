<?php

    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
       if($getUser['twofactor'] != '2FA' )
  {
     use_msg_error_link("Bạn có bật 2FA đâu mà đòi tắt hyhy",BASE_URL('security/list'), "1000");
   }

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
        <div class="col-12">
            	<div id="thongbao"></div>
            <div class="box-content table-responsive">
                    <div class="template-1-heading">
                        <h5 class="text-uppercase text-center">Xác thực</h5>
                        <p class="mb-0 text-dark lh-18 text-center">
                            Để tắt bảo mật vui lòng nhập mã xác thực Google Auth
                        </p>
                    </div>
                    <div class="position-relative mb-2">
    <label for="" class="col-form-label font-weight-bold">Mã xác thực:</label>
    <input type="text" class="form-control" name="secret"  id="secret" maxlength="6"
           placeholder="Nhập mã xác thực Google Auth">
</div>

                    <div class="form-group">
                           <input class="form-control" id="token" type="hidden" value="<?=$getUser['token'];?>">        

                    <button type="submit"  id="OffGoogleAuth"  class="btn btn-theme_secondary btn-lg primary-color" style="width: 100%">
                <i class="fas fa-upload"></i>
                XÁC NHẬN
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
$("#OffGoogleAuth").on("click", function() {

    $('#OffGoogleAuth').html( '<i class="fas fa-upload"></i> XÁC NHẬN').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/twofactor/controllers/disable-googleauth.php");?>",
        method: "POST",
        data: {
            secret: $("#secret").val(),
            token: $("#token").val(),
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#OffGoogleAuth').html(
                    '<i class="fas fa-upload"></i> XÁC NHẬN')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
    
     if($getUser['twofactor'] != '2FA' )
  {
     use_msg_error_link("Bạn Không Bật 2FA Để Tắt",BASE_URL('bsecurity/list'), "3000");
   }
?>