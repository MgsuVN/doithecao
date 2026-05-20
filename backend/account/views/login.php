<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
     if (!isset($_SESSION['login'])) 
    {
    if(isset($_COOKIE["token"]))
    {
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '".xss($_COOKIE['token'])."' ");
        //TOKEN KHÔNG HỢP LỆ==> XÓA
        if(!$getUser)
         {
        setcookie('token', null, 0, '/');
        session_destroy();
        header('location: /');
        exit();
        } 
         // Nếu $_COOKIE hợp lệ thì lưu vào $_SESSION
        if ($getUser) 
        {
            $_SESSION['login'] = $getUser['token'];
       }
    }
}

    if(isset($_SESSION['login']))
    {
    require_once(__DIR__."/../../../models/is_user.php");
    }
    $title = $IULA->site('title');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
?>

<body>
<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="https://nappay.vn">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="https://nappay.vn/admincp/login">Đăng nhập</a>
                </li>
                            </ol>
        </div>
    </div>

        <div class="section-gap">
        <div class="container">
            
    <div class="py-4">
            <div class="description mb-3">
                <div class="text-left title">
                    Quản trị hệ thống
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-m1">
                        <form method="POST" class="mb-0" action="https://nappay.vn/admincp/login" aria-label="Đăng nhập">
                            <input type="hidden" name="_token" value="wS9w7sgNWjqTOKPH6UH417TZJE2NhoACP0lNfdhV">                            <div class="row row15">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="" class="col-form-label font-weight-bold">
                                                Email đăng nhập:
                                            </label>
                                        </div>
                                        <div class="col-lg-8">
                                            <input type="text" class="form-control" name="email" id="email" value="" required="" autofocus="" placeholder="Email " autocomplete="off" id="username">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row row15">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="" class="col-form-label font-weight-bold">
                                                Mật khẩu
                                            </label>
                                        </div>
                                        <div class="col-lg-8">
                                            <input type="password" class="form-control" autocomplete="off" name="password" required="" placeholder="Mật khẩu" id="password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row row15">
                                <div class="col-lg-8 offset-lg-4">
                                    <div class="form-group form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">Ghi nhớ?</label>
                                    </div>
                                    <button type="submit" name="submit" id="btnLogin" class="btn btn-primary btn-default font-weight-bold">Đăng nhập</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

</div>

        </div>
    </div>
</div>
   
<script type="text/javascript">
$("#btnLogin").on("click", function() {
    $('#btnLogin').html('<i class="fa fa-spinner fa-spin"></i> Loading...').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL('backend/account/controllers/login.php');?>",
        method: "POST",
        dataType: "JSON",
        data: {
            email: $("#email").val(),
            password: $("#password").val(),
        },
        success: function(respone) {
            if (respone.status == 'success') {
                cuteToast({
                    type: "success",
                    message: respone.msg,
                    timer: 5000
                });
                setTimeout("location.href = '<?=BASE_URL('admin');?>';", 500);
            } 
            else if (respone.status == 'verify') {
                cuteToast({
                    type: "warning",
                    message: respone.msg,
                    timer: 5000
                });
                setTimeout("location.href = '" + respone.url +"';", 1000);
            }
            else {
                cuteToast({
                    type: "error",
                    message: respone.msg,
                    timer: 5000
                });
            }
            $('#btnLogin').html('Login').prop('disabled', false);
        },
        error: function() {
            cuteToast({
                type: "error",
                message: 'Không thể xử lý',
                timer: 5000
            });
        }

    });
});
</script>

</body>

 <?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>