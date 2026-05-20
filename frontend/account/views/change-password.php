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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Đổi mật khẩu đăng nhập</a>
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
 
        
        <div class="col-md-12">
            <div class="information-inner">
                <div class="card rounded-sm bg-white">
                    <div class="card-header bg-transparent rounded-0 border-0">
                        <div class="heading-m1">
                            <div class="title">
                                Đổi mật khẩu 
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="information-form form-m1" id="informationFrom">
       		     	<input type="hidden" id="token" value="<?=isset($_SESSION['login']) ? $getUser['token'] : '';?>">
                                <div class="row row5 rowmb3 mt-2 mt-md-0">
                                    <div class="col-md-4">
                                        <label for="fullname" class="mb-0 font-weight-bold">
                                            Mật khẩu hiện tại     </label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group mb-0">
                                            <input id="mk" type="password" class="form-control" name="mk" required=""
                                                   placeholder="Mật khẩu  hiện tại">
                                        </div>
                                    </div>
                                </div>
                                <div class="row row5 rowmb3 mt-2 mt-md-0">
                                    <div class="col-md-4">
                                        <label for="email" class="mb-0 font-weight-bold">
                                            Mật khẩu mới
                                        </label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group mb-0">
                                            <input id="mk_new" type="password" class="form-control" name="mk_new" required=""
                                                   placeholder="Mật khẩu mới">
                                        </div>
                                    </div>
                                </div>
                                <div class="row row5 rowmb3 mt-2 mt-md-0">
                                    <div class="col-md-4">
                                        <label for="email" class="mb-0 font-weight-bold">
                                            Nhập lại mật khẩu mới
                                        </label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group mb-0">
                                            <input id="mk_renew" type="password" class="form-control" name="mk_renew" required=""
                                                   placeholder="Nhập lại mật khẩu mới">
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-5 pt-4 border-top text-center text-md-left">
                                     <button type="submit"  id="ChangerMk"  class="btn btn-theme_secondary btn-default font-weight-bold w-100" style="width: 100%">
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

    </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$("#ChangerMk").on("click", function() {

    $('#ChangerMk').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/change-password.php");?>",
        method: "POST",
        data: {
            mk: $("#mk").val(),
            mk_new: $("#mk_new").val(),
            mk_renew: $("#mk_renew").val(),
            token: $("#token").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#ChangerMk').html(
                    'CẬP NHẬT')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>