<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    
    
    if($IULA->site('status_ref') == 'ON'){
    if(isset($_GET['ref']) ){
        $ref_id = xss($_GET['ref']);
         // check người mời
            $check= $IULA->get_row("SELECT * FROM `users` WHERE `number_wallets` = '$ref_id' ");
            if($check)
            {
            $IULA->cong("users", "ref_click", 1, " `number_wallets` = '$ref_id' ");
            $_SESSION['ref'] = xss($_GET['ref']);

        }
        else{
            $_SESSION['ref'] = NULL;
        }
    }
}

if(empty($_SESSION['ref']))
{
    $_SESSION['ref'] = NULL;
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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Đăng ký</a>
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
                Đăng ký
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
                                            <input id="username" type="text" class="form-control" 
                                       value="" required autofocus
                                       placeholder="Tên đăng nhập">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                        <div class="row row15">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <label for="" class="col-form-label font-weight-bold">
                                            Họ và tên
                                        </label>
                                    </div>
                                    <div class="col-lg-8">
                            <input type="text" class="form-control" value=""
                                   placeholder="Họ và tên"
                                   id="name"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row row15">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <label for="" class="col-form-label font-weight-bold">
                                             Số đt hoặc email
                                        </label>
                                    </div>
                                    <div class="col-lg-8">
                                         <input type="text" class="form-control" autocomplete="off"
                                   id="sdtemail"
                                   value=""
                                   placeholder="Số Điện Thoại Hoặc Email"
                                   required/>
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
                        </div>
                        <div class="row row15">
                            <div class="col-lg-8 offset-lg-4">
                                <button type="submit" id="Register" class="btn btn-primary btn-default font-weight-bold w-100">
                                    Đăng ký
                                </button>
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
$("#Register").on("click", function() {

    $('#Register').html('Đăng ký').prop('disabled',
        true);
         var captcha_response = 0;
        <?php  if($IULA->site('recaptcha_key') != null && $IULA->site('recaptcha_secret') != null){ ?>
     var captcha_response = grecaptcha.getResponse();
        <?php }?>  
        
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/register.php");?>",
        method: "POST",
        data: {
            sdtemail: $("#sdtemail").val(),
            captcha_response: captcha_response,
            username: $("#username").val(),
            name: $("#name").val(),
            password: $("#password").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Register').html(
                    'Đăng ký')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>