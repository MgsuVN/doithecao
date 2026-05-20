<?php

    $title = $base_url.$_SERVER['REQUEST_URI'];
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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Quên mật khẩu</a>
                </li>
                            </ol>
        </div>
    </div>
	<div id="thongbao"></div>
        <div class="section-gap">
        <div class="container">
            
        <div class="py-4">
        <div class="row">
            <div class="col-md-6">
                <div class="description mb-3">
                    <div class="text-left title">
                        Khôi phục bằng email
                    </div>
                </div>
                    <div class="row row15">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-lg-4">
                                    <label for="" class="col-form-label font-weight-bold">
                                        E-Mail Address:
                                    </label>
                                </div>
                                <div class="col-lg-8">
                                    <input id="email" type="email"
                                           class="form-control"
                                           name="email" value="" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" id="sendotp" class="btn btn-primary">
                                Gửi mật khẩu vào Email
                            </button>
                        </div>
                    </div>
                </form>

            </div>
                            <div class="col-md-6">
                    <div class="border rounded-lg p-3 mb-4">
                        <div class="description mb-3">
                            <div class="text-left title">
                                Khôi phục bằng tin nhắn
                            </div>
                        </div>
                        <p>Khôi phục mật khẩu đăng nhập qua tele: </p>
                        <p>Tính năng này hiện bảo trì, quý khách sử dụng email để nhận mật khẩu đăng nhập mới</a></p>
                    </div>

                </div>
            
        </div>
    </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$("#sendotp").on("click", function() {

    $('#sendotp').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/reset-password.php");?>",
        method: "POST",
        data: {
            email: $("#email").val(),
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#sendotp').html(
                    ' Gửi mật khẩu vào Email')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>