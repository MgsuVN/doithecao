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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Cập nhật thông tin</a>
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
                   Cập nhật thông tin
                </div>
            </div>
        </div>
            	<div id="thongbao"></div>
        <?php  if($getUser['mkc2'] == NULL){ ?>   
        <div class="col-12">
            <div class="box-content table-responsive">
                    <div class="template-1-heading">
                        <h5 class="text-uppercase text-center">Xác thực</h5>
                        <p class="mb-0 text-dark lh-18 text-center">
                         Bạn chưa cài mật khẩu cấp 2, vui lòng nhập mật khẩu cấp 2 muốn cài tại đây
                        </p>
                    </div>
                    <div class="position-relative mb-2">
    <label for="" class="col-form-label font-weight-bold">Mật khẩu cấp 2 cần đặt:</label>
    <input type="text" class="form-control" name="matkhaucap2"  id="matkhaucap2" 
           placeholder="Nhập mật khẩu cấp 2 ">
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
        
        
        <?php } else{ ?>
        
        <div class="col-md-12">
            <div class="information-inner">
                <div class="card rounded-sm bg-white">
                    <div class="card-header bg-transparent rounded-0 border-0">
                        <div class="heading-m1">
                            <div class="title">
                                Đổi mật khẩu cấp 2
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="information-form form-m1" id="informationFrom">
                                 <input class="form-control" id="token" type="hidden" value="<?=$getUser['token'];?>">   
                                <div class="row row5 rowmb3 mt-2 mt-md-0">
                                    <div class="col-md-4">
                                        <label for="fullname" class="mb-0 font-weight-bold">
                                            Mật khẩu cấp 2 hiện tại <span class="btn btn-sm_table btn-warning" id="send_matkhaucap2" onclick="confirm('Chúng tôi sẽ gửi mới mật khẩu cấp 2 về mail của bạn.')"><i class="fa fa-sync-alt">Quên? Gửi mới về mail</i></span>
                                        </label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group mb-0">
                                            <input id="mkc2" type="password" class="form-control" name="mkc2" required=""
                                                   placeholder="Mật khẩu cấp 2 hiện tại">
                                        </div>
                                    </div>
                                </div>
                                <div class="row row5 rowmb3 mt-2 mt-md-0">
                                    <div class="col-md-4">
                                        <label for="email" class="mb-0 font-weight-bold">
                                            Mật khẩu cấp 2 mới
                                        </label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group mb-0">
                                            <input id="mkc2_new_1" type="password" class="form-control" name="mkc2_new_1" required=""
                                                   placeholder="Mật khẩu cấp 2 mới">
                                        </div>
                                    </div>
                                </div>
                                <div class="row row5 rowmb3 mt-2 mt-md-0">
                                    <div class="col-md-4">
                                        <label for="email" class="mb-0 font-weight-bold">
                                            Nhập lại mật khẩu cấp 2 mới
                                        </label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group mb-0">
                                            <input id="mkc2_new_2" type="password" class="form-control" name="mkc2_new_2" required=""
                                                   placeholder="Nhập lại mật khẩu cấp 2 mới">
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-5 pt-4 border-top text-center text-md-left">
                                     <button type="submit"  id="ChangerMk2"  class="btn btn-theme_secondary btn-default font-weight-bold w-100" style="width: 100%">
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
          <?php   }?>
        
    </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$("#ChangerMk2").on("click", function() {

    $('#ChangerMk2').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/change-two-level-password.php");?>",
        method: "POST",
        data: {
            mkc2: $("#mkc2").val(),
            mkc2_new_1: $("#mkc2_new_1").val(),
            mkc2_new_2: $("#mkc2_new_2").val(),
            token: $("#token").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#ChangerMk2').html(
                    'CẬP NHẬT')
                .prop('disabled', false);
        }
    });
});
</script>

<script type="text/javascript">
$("#send_matkhaucap2").on("click", function() {

    $('#send_matkhaucap2').html('<i class="fa fa-sync-alt fa-spin"></i>Đang gửi').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/change-two-level-password-otp.php");?>",
        method: "POST",
        data: {
            token: $("#token").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#send_matkhaucap2').html(
                    '<i class="fa fa-sync-alt">Quên? Gửi mới về mail</i>')
                .prop('disabled', false);
        }
    });
});
</script>

<script type="text/javascript">
$("#OnMkc2").on("click", function() {

    $('#OnMkc2').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/change-two-level-password-update.php");?>",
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
?>