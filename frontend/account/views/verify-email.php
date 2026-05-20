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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Xác minh email</a>
                </li>
                            </ol>
        </div>
    </div>


        <div class="section-gap">
        <div class="container">
               <div id="thongbao"></div> 
   <div class="row row10">
        <div class="col-md-12">
            <div class="information-inner">
                <div class="card rounded-sm bg-white">
                    <div class="card-header bg-transparent rounded-0 border-0">
                        <div class="heading-m1">
                            <div class="title">
                              Xác minh email
                            </div>
                        </div>
                    </div>
               <div class="col-12">
            <div class="box-content table-responsive">
                    <div class="template-1-heading">
                        <h5 class="text-uppercase text-center">Xác thực</h5>
                        <p class="mb-0 text-dark lh-18 text-center">
                            Để kích hoạt được thao tác vui lòng xác thực danh tính của bạn
                        </p>
                    </div>
                    <label>Mã xác thực</label>
                    <div class="input-group">
    <input type="text" class="form-control" id="otp" placeholder="Mã xác thực đã được gửi vào email của bạn">
    <div class="input-group-append">
        <button class="btn btn-primary" type="button" id="sendcode">Gửi mã</button>
    </div>
    
</div>
                       <input type="hidden" id="token" value="<?=isset($_SESSION['login']) ? $getUser['token'] : '';?>">
<br>
                    <div class="form-group">
                        <button class="btn btn-warning" id="xacnhan" style="width: 100%">Thực hiện</button>
                    </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>


<script type="text/javascript">
$("#sendcode").on("click", function() {

    $('#sendcode').html('ĐANG GỬI').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/verify-email-otp.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#sendcode').html(
                    'Thực hiện')
                .prop('disabled', false);
        }
    });
});
</script>
<script type="text/javascript">
$("#xacnhan").on("click", function() {

    $('#xacnhan').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/verify-email.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            otp: $("#otp").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#xacnhan').html(
                    'Thực hiện')
                .prop('disabled', false);
        }
    });
});
</script>

<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>