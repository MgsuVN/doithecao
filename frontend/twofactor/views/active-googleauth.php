<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    use PragmaRX\Google2FAQRCode\Google2FA;
   // Tạo đối tượng Google2FA
   $google2fa = new Google2FA();
   
  // tạo mã mới
 $code2fa = $google2fa->generateSecretKey();
 
// lấy tên miền 
 $tenungdung = $_SERVER['HTTP_HOST'];
 
 
// Tạo mã QR cho use 
$qrCodeUrl = $google2fa->getQRCodeUrl(
   $tenungdung,
   $getUser['username'],
    $code2fa
);

// get url
$chartUrl = 'https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=' . urlencode($qrCodeUrl);




?>



<div id="main" class="main">
            <div class="section-gap">
        <div class="container">
                <h4 style="margin-top: 40px"><span class="text-uppercase">Tạo khóa bảo mật 2 lớp</span></h4>
    
    <div class="blockContent">
        <div class="row">
            <div class=" col-md-12">
                
                <div class="card">
                    
                    <!-- /.card-header -->
                    <div class="card-body row">
                        <div class="col-md-12">
                            	<div id="thongbao"></div>
                            <p>Để kích hoạt dịch vụ này, vui lòng tải ứng dụng Google
                                Authenticator trên ChPlay nếu bạn dùng Android, và trên Appstore nếu bạn dùng
                                IOS</p>
                            <p>Android: <a target="_blank" href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=vi">Tải ở đây</a></p>
                            <p>IOS: <a target="_blank" href="https://apps.apple.com/vn/app/google-authenticator/id388497605?l=vi">Tải ở đây</a></p>
                            <p>Sau khi cài đặt xong, bạn hãy mở app đó lên, nhấn vào nút thêm, sau đó quét mã vạch hiện ở ngay dưới. Lúc này bạn đã tạo được mã xác thực, sau đó điền vào để xác thực.</p>
                            <p>Lưu ý: Cứ 30 giây hệ thống sẽ tự động tạo mã mới. Hãy lưu trữ khóa bảo mật để dùng trong trường hợp bạn mất điện thoại</p>
                            <p class="text-danger" style="margin-top: 20px">KHÓA BẢO MẬT: <?=$code2fa;?></p>
                            <p><img src="<?php echo $chartUrl; ?>" alt="QR Code"></p>
                            <div class="form-group">
                                <label for="ips">Mã xác thực:</label><br>
                                <input name="check2fa" id="check2fa" type="text" class="form-control"
                                       placeholder="Nhập mã trên App sau khi quét thành công" value="">
                                <input name="secret" id="secret"  value="<?=$code2fa;?>" type="hidden">
                                  <input class="form-control" id="token" type="hidden" value="<?=$getUser['token'];?>">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
 <button type="submit"  id="GoogleAuth"  class="btn btn-theme_secondary btn-lg primary-color">
                <i class="fas fa-upload"></i>
                XÁC NHẬN
            </button>                    </div>
                </div>
            </div>
        </div>
    </div>

        </div>
    </div>
</div>

<script type="text/javascript">
$("#GoogleAuth").on("click", function() {

    $('#GoogleAuth').html('<i class="fas fa-upload"></i> XÁC NHẬN').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/twofactor/controllers/active-googleauth.php");?>",
        method: "POST",
        data: {
            secret: $("#secret").val(),
              token: $("#token").val(),
            check2fa: $("#check2fa").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#GoogleAuth').html(
                    '<i class="fas fa-upload"></i> XÁC NHẬN')
                .prop('disabled', false);
        }
    });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
     if($getUser['twofactor'] != null )
  {
     use_msg_error_link("Vui lòng tắt phương thức xác thực cũ để tạo mới",BASE_URL('security/list'), "3000");
   }
?>