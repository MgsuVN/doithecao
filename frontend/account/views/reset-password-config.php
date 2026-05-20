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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Xác nhận khôi phục mật khẩu</a>
                </li>
                            </ol>
        </div>
    </div>
        <div class="section-gap">
        <div class="container">
    	<div id="thongbao"></div>
    	<div class="py-4">
        <div class="description mb-3">
            <div class="text-left title">
              Khôi phục mật khẩu
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="form-m1">
                    
                               <div class="row row15">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="" class="col-form-label font-weight-bold">
                                               Otp:
                                            </label>
                                        </div>
                                        <div class="col-lg-8">
                                            <input type="text" class="form-control"
                                required autofocus placeholder="Otp mà chúng tôi gửi đến email của bạn"
                                   id="otp"  name="otp" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <div class="row row15">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <label for="" class="col-form-label font-weight-bold">
                                            Mật khẩu mới:
                                        </label>
                                    </div>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control"
                                   autocomplete="off"
                                   name="password" required
                                   placeholder="Mật khẩu mới"
                                   id="password"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="row row15">
                            <div class="col-lg-8 offset-lg-4">
                                <button type="submit" id="Login" class="btn btn-primary btn-default font-weight-bold w-100">
                                  Xác nhận đổi mật khẩu
                                </button>
                            </br>   </br>
                                   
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
		</div>
</section>

<script type="text/javascript">
$("#Login").on("click", function() {

    $('#Login').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/reset-password-config.php");?>",
        method: "POST",
        data: {
            otp: $("#otp").val(),
            password: $("#password").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Login').html(
                    'Đăng nhập tài khoản')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>