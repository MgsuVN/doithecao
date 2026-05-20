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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Đăng Nhập</a>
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
                Đăng Nhập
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
                                                Tên đăng nhập:
                                            </label>
                                        </div>
                                        <div class="col-lg-8">
                                            <input type="text" class="form-control"
                                required autofocus placeholder="Email hoặc số điện thoại"
                                   id="username"  name="username" />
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
                                        <input type="password" class="form-control"
                                   autocomplete="off"
                                   name="password" required
                                   placeholder="Mật khẩu"
                                   id="password"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                           <?php  if($IULA->site('recaptcha_key') != null && $IULA->site('recaptcha_secret') != null){ ?>
                         <div class="row row15">
                                <div class="col-lg-8 offset-lg-4">
                        <div class="g-recaptcha" data-sitekey="<?=$IULA->site('recaptcha_key');?>"></div>
                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>

                          </div>
                            </div>
                             <?php }?>   
                            
                            
                         <div class="row row15">
                                <div class="col-lg-8 offset-lg-4">
                                    <div class="form-group form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck">
                                        <label class="form-check-label"
                                               for="exampleCheck">Ghi nhớ?</label>
                                    </div>
                                    <button type="submit" id="Login"  class="btn btn-primary btn-default font-weight-bold">Đăng nhập</button>
                                    <a href="<?=$base_url;?>/account/reset-password" class="ml-3">Quên mật khẩu?</a>
                                </div>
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

    $('#Login').html('Đăng nhập').prop('disabled',
        true);
         var captcha_response = 0;
        <?php  if($IULA->site('recaptcha_key') != null && $IULA->site('recaptcha_secret') != null){ ?>
     var captcha_response = grecaptcha.getResponse();
        <?php }?>  
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/login.php");?>",
        method: "POST",
        data: {
            username: $("#username").val(),
            captcha_response: captcha_response,
            exampleCheck: $("#exampleCheck").prop("checked") ? 1 : 0, 
            password: $("#password").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Login').html(
                    'Đăng nhập')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>