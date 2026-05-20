<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    
    if (isset($_GET['token'])) 
    {
    if (!$row = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '".xss(base64_decode(base64_decode($_GET['token'])))."' ")) 
    {
        redirect(BASE_URL('admin/account/login'));
    }
    } else {
    redirect(BASE_URL('admin/account/login'));
    }
    
    require_once(__DIR__."/../../../backend/page/views/header.php");
?>

<body>


    <style>
        body {
            background: #d2d6de;
            font-family: 'Source Sans Pro', 'Helvetica Neue', Arial, sans-serif, Open Sans;
            font-size: 14px;
            line-height: 1.42857;
            height: 350px;
            padding: 0;
            margin: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-weight: 400;
            overflow-x: hidden;
            overflow-y: auto;

        }

        .form-control {
            background-color: #ffffff;
            background-image: none;
            border: 1px solid #999999;
            border-radius: 0;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset;
            color: #333333;
            display: block;
            font-size: 14px;
            height: 34px;
            line-height: 1.42857;
            padding: 6px 12px;
            transition: border-color 0.15s ease-in-out 0s, box-shadow 0.15s ease-in-out 0s;
            width: 100%;
        }

        .login-box, .register-box {
            width: 360px;
            margin: 7% auto;
        }

        .login-page, .register-page {
            background: #d2d6de;
        }

        .login-logo, .register-logo {
            font-size: 35px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 300;
        }

        .login-box-msg, .register-box-msg {
            margin: 0;
            text-align: center;
            padding: 0 20px 20px 20px;
        }

        .login-box-body, .register-box-body {
            background: #fff;
            padding: 20px;
            border-top: 0;
            color: #666;
        }

        .has-feedback {
            position: relative;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .has-feedback .form-control {
            padding-right: 42.5px;
        }

        .login-box-body .form-control-feedback, .register-box-body .form-control-feedback {
            color: #777;
        }

        .form-control-feedback {
            position: absolute;
            top: 0;
            right: 0;
            z-index: 2;
            display: block;
            width: 34px;
            height: 34px;
            line-height: 34px;
            text-align: center;
            pointer-events: none;
        }

        .checkbox, .radio {
            position: relative;
            display: block;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .icheck > label {
            padding-left: 0;
        }

        .checkbox label, .radio label {
            min-height: 20px;
            padding-left: 20px;
            margin-bottom: 0;
            font-weight: 400;
            cursor: pointer;
        }

    </style>

    <div class="login-box">
        

        <div class="login-logo">
            <a href="<?=BASE_URL('logo');?>"><img src="<?=BASE_URL($IULA->site('logo'));?>" height="40px"/></a>
        </div><!-- /.login-logo -->

        <div class="login-box-body">
            <h4 class="login-box-msg">Xác minh đăng nhập</h4>
                <div class="form-group has-feedback">
                    <input type="text" name="code" placeholder="Nhập mã xác minh 2FA " class="form-control" id="code"
                           size="30" required>
                      <input id="token" type="hidden" value="<?=$row['token'];?>">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>

                </div>
                
               
                <div class="form-group has-feedback">
                    <input type="submit" name="submit" value="Xác minh ngay"  id="btnVerify"
                           class="btn btn-primary btn-block btn-flat">
                </div>

        </div>
    </div>
<script type="text/javascript">
$("#btnVerify").on("click", function() {
    $('#btnVerify').html('<i class="fa fa-spinner fa-spin"></i> Loading...').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL('backend/account/controllers/verify.php');?>",
        method: "POST",
        dataType: "JSON",
        data: {
             action: "VerifyGoogle2FA",
            code: $("#code").val(),
            token: $("#token").val()
        },
        success: function(respone) {
            if (respone.status == 'success') {
                cuteToast({
                    type: "success",
                    message: respone.msg,
                    timer: 5000
                });
                setTimeout("location.href = '<?=BASE_URL('admin');?>';", 100);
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
            $('#btnVerify').html('Login').prop('disabled', false);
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

 