<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    
    
    
if (isset($_POST['SaveSettings'])) {
        foreach ($_POST as $key => $value) {
            $IULA->update("options", array(
                'value' => $value
            ), " `name` = '$key' ");
        }
         
       if (check_img('favicon') == true) {
            $rand = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 5);
            $uploads_dir = 'assets/storage/images/image_'.$rand.'.png';
            $tmp_name = $_FILES['favicon']['tmp_name'];
            $addlogo = move_uploaded_file($tmp_name, $uploads_dir);
         if ($addlogo) {
                $IULA->update('options', [
                    'value'  => 'assets/storage/images/image_'.$rand.".png",
                ], " `name` = 'favicon' ");
         }
        }
        
        
        if (check_img('image') == true) {
            $rand = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 5);
            $uploads_dir = 'assets/storage/images/image_'.$rand.'.png';
            $tmp_name = $_FILES['image']['tmp_name'];
            $addlogo = move_uploaded_file($tmp_name, $uploads_dir);
         if ($addlogo) {
                $IULA->update('options', [
                    'value'  => 'assets/storage/images/image_'.$rand.".png",
                ], " `name` = 'image' ");
         }
        }
         if (check_img('logo') == true) {
            $rand = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 5);
            $uploads_dir = 'assets/storage/images/image_'.$rand.'.png';
            $tmp_name = $_FILES['logo']['tmp_name'];
            $addlogo = move_uploaded_file($tmp_name, $uploads_dir);
         if ($addlogo) {
                $IULA->update('options', [
                    'value'  => 'assets/storage/images/image_'.$rand.".png",
                ], " `name` = 'logo' ");
         }
        }
        use_msg_success_link(" Thành công!",    BASE_URL('admin/system/settings'), 1000);
    }    
    
if (isset($_POST['SaveSettings_system'])) {
        foreach ($_POST as $key => $value) {
            $IULA->update("options", array(
                'value' => $value
            ), " `name` = '$key' ");
        }
        use_msg_success_link("Thành công!",    BASE_URL('admin/system/settings'), 1000);
}
?>



<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Cấu hình        </div>
            </div>
            <div class="cpanel-heading_links">
            <?php
                require_once(__DIR__."/../../../backend/chargings/views/heading_links.php");
                ?>

        </div>
    </div>                </div>
            </div>
                <div class="row row5">
        <div class="col-xl-12 col-lg-12">
            
            <div class="tabs-m1">
                <ul class="nav nav-tabs" style="justify-content: left !important;">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#general">
                            Thông tin
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#user">
                            Người dùng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#connection">
                            Kết nối
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#design">
                            Thiết kế
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#additional">
                            Khác
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab tab-pane fade active show" id="general">
                        <form action="<?=BASE_URL("admin/system/settings");?>" method="POST" enctype="multipart/form-data">
                  <div class="row">
            <div class="col-sm-4 float-left text-center" style="display: inline-block">
                <div class="form-group">
                    <div class="preview">
                        <img id="favicon-icon" class="imgPreview"
                             src="<?=BASE_URL($IULA->site('favicon'));?>"  style="max-width: 10%; max-height: 10%;"/>
                    </div>
                    <input class="form-control" type="file" name="favicon" >
                </div>
                <label style="display:block"><b>Favicon Icon</b></label>
            </div>

            <div class="col-sm-4 float-left text-center" style="display: inline-block">
                <div class="form-group">
                    <div class="preview">
                        <img id="logo-icon" class="imgPreview" src="<?=BASE_URL($IULA->site('logo'));?>"  style="max-width: 10%; max-height: 10%;"/>
                      
                    </div>
                    <input class="form-control" type="file" name="logo" >
                </div>
                <label style="display:block"><b>Website Logo</b></label>
            </div>
            <div class="col-sm-4 float-left text-center" style="display: inline-block">
                <div class="form-group">
                    <div class="preview">
                        <img id="backendlogo-icon" class="imgPreview"
                             src="<?=BASE_URL($IULA->site('image'));?>"  style="max-width: 10%; max-height: 10%;"/>
                    </div>
                     <input class="form-control" type="file" name="image" >
                </div>
                <label style="display:block"><b>Image</b></label>
            </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>
                <tr>
                    <td>Tên công ty</td>
                    <td>
                        <input type="text" name="tencongty" class="form-control"
                               value="<?=$IULA->site('tencongty');?>">
                    </td>
                </tr>
                <tr>
                    <td>Title</td>
                    <td>
                        <input type="text" name="title" class="form-control"
                               value="<?=$IULA->site('title');?>">
                    </td>
                </tr>
              <tr>
                    <td>Description</td>
                    <td>
                        <input type="text" name="description" class="form-control"
                               value="<?=$IULA->site('description');?>">
                    </td>
                </tr>
                <td>Author</td>
                    <td>
                        <input type="text" name="author" class="form-control"
                               value="<?=$IULA->site('author');?>">
                    </td>
                </tr>
                 <tr>
                    <td>Keywords</td>
                    <td>
                        <input type="text" name="keywords" class="form-control"
                               value="<?=$IULA->site('keywords');?>"  placeholder="VD: doithecao, đổi thẻ cào thành tiền, mua bán thẻ">
                    </td>
                </tr>
                <tr>
                    <td>Lĩnh vực hoạt động</td>
                    <td>
                        <input type="text" name="linhvuc" class="form-control"
                               value="<?=$IULA->site('linhvuc');?>">
                    </td>
                </tr>

                <tr>
                    <td>Địa chỉ công ty</td>
                    <td>
                        <input type="text" name="diachi" class="form-control"
                               value="<?=$IULA->site('diachi');?>">
                    </td>

                </tr>
                <tr>
                    <td>Email</td>
                    <td>
                        <input type="email" name="email" class="form-control"
                               value="<?=$IULA->site('email');?>">
                    </td>

                </tr>
                <tr>
                    <td>Hotline</td>
                    <td>
                        <input type="text" name="hotline" class="form-control"
                               value="<?=$IULA->site('hotline');?>">
                    </td>

                </tr>
                <tr>
                    <td>Facebook</td>
                    <td>
                        <input type="text" name="facebook" class="form-control"
                               value="<?=$IULA->site('facebook');?>">
                    </td>

                </tr>

                <tr>
                    <td>Telegram</td>
                    <td>
                        <input type="text" name="telegram" class="form-control"
                               value="<?=$IULA->site('telegram');?>">
                    </td>
                </tr>
                 <tr>
                    <td>Thời gian OFF modal thông báo</td>
                    <td>
                        <input type="text" name="time_off_modal" class="form-control"
                               value="<?=$IULA->site('time_off_modal');?>">
                       <i>(<?=$IULA->site('time_off_modal');?> => thông báo không hiện lại sau 
                                                        <?=timeAgo2($IULA->site('time_off_modal'));?>)</i>           
                    </td>
                  
                </tr>
                <tr>
                    <td>Thời gian lưu phiên đăng nhập</td>
                    <td>
                        <input type="text" name="time_session_login" class="form-control"
                               value="<?=$IULA->site('time_session_login');?>">
                         <i>Tính bằng giây (<?=floatval($IULA->site('time_session_login'));?> =>
                                <?=timeAgo2(floatval($IULA->site('time_session_login')));?>) </i>    
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-6">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>
                <tr>
                    <td>Copyright</td>
                    <td>
                        <input type="text" name="copyright" class="form-control"
                               value="<?=$IULA->site('copyright');?>">
                    </td>
                </tr>
                <tr>
                    <td>Website Status:</td>
                    <td>
                        <select class="form-control" name="status" id="status">
                            <option value="ON"
                                   <?=$IULA->site('status') == 'ON' ? 'selected' : '';?>  >
                                ONLINE
                            </option>
                            <option value="OFF"
                                    <?=$IULA->site('status') == 'OFF' ? 'selected' : '';?>>
                                OFFLINE
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Bật POPUP trang chủ</td>
                    <td>
                        <select class="form-control" name="globalpopup" id="globalpopup">

                            <option value="ON"    <?=$IULA->site('globalpopup') == 'ON' ? 'selected' : '';?>>
                                     
                                Bật
                            </option>
                            <option value="OFF"
                                     <?=$IULA->site('globalpopup') == 'OFF' ? 'selected' : '';?> >
                                Tắt
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><textarea id="notice_popup" name="notice_popup"
                                                          class="form-control"
                                                          placeholder="Nội dung Popup"><?=$IULA->site('notice_popup');?></textarea>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-12">
            <div class="mt-4">
                <button name="SaveSettings"  type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
            </div>
        </div>
    </div>
</form>                    </div>
                    <div class="tab tab-pane fade" id="user">
                        <form action="<?=BASE_URL("admin/system/settings");?>" method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-6">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>
                <tr>
                    <td>Nhóm người dùng mặc định khi đăng ký</td>
                    <td>
                       <select class="form-control select2bs4" name="rank_mac_dinh">
                                                <option value="nhom_ck_1"  <?=$IULA->site('rank_mac_dinh') == 'nhom_ck_1' ? 'selected' : '';?>><?=$IULA->site('ten_nhom_ck_1');?></option>
                                              <option value="nhom_ck_2"  <?=$IULA->site('rank_mac_dinh') == 'nhom_ck_2' ? 'selected' : '';?>><?=$IULA->site('ten_nhom_ck_2');?></option>
                                              <option value="nhom_ck_3"  <?=$IULA->site('rank_mac_dinh') == 'nhom_ck_3' ? 'selected' : '';?>><?=$IULA->site('ten_nhom_ck_3');?></option>
                                              <option value="nhom_ck_4"  <?=$IULA->site('rank_mac_dinh') == 'nhom_ck_4' ? 'selected' : '';?> ><?=$IULA->site('ten_nhom_ck_4');?></option>
                                            </select>
                    </td>
                </tr>
                <tr>
                    <td>Chuyển số dư:</td>
                    <td>
                        <select class="form-control" name="status_chuyentien"
                                id="status_chuyentien">
                            <option value="OFF"<?=$IULA->site('status_chuyentien') == 'OFF' ? 'selected' : '';?>
                                    >
                                Không cho phép
                            </option>
                            <option value="ON"
                                 <?=$IULA->site('status_chuyentien') == 'ON' ? 'selected' : '';?>>
                                Cho phép
                            </option>
                        </select>
                    </td>
                </tr>
                 
                <tr>
                    <td>Khóa tài khoản nếu sai pasword số lần là:</td>
                    <td>
                      <input type="number" name="login_failed"
                               value="<?=$IULA->site('login_failed');?>" class="form-control">
                      <a target="_blank"  href="#">Để tránh bị check pass, tự mở khóa khi khôi phục qua email</a>           
                    </td>
                </tr>
                
                </tbody>
            </table>
            <div class="mt-4">
                <button  name="SaveSettings_system" type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
            </div>
        </div>

    </div>
</form>                    </div>
                    <div class="tab tab-pane fade" id="connection">
                        <form action="<?=BASE_URL("admin/system/settings");?>" method="POST" enctype="multipart/form-data">
     <div class="row">
        <div class="col-md-6">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>

                <tr>
                    <td>Google recaptcha key [reCAPTCHA v2]:</td>
                    <td>
                        <input type="text" name="recaptcha_key" class="form-control"
                               value="<?=$IULA->site('recaptcha_key');?>">
                          <a target="_blank"  href="#">Bỏ trống nếu không cần dùng, nó chỉ cần thiết khi có người spam tạo clone</a>                       
                    </td>
                </tr>
                <tr>
                    <td>Google recaptcha secret [reCAPTCHA v2]:</td>
                    <td>
                        <input type="text" name="recaptcha_secret"
                               value="<?=$IULA->site('recaptcha_secret');?>" class="form-control">
                          <a target="_blank"  href="#">Bỏ trống nếu không cần dùng, nó chỉ cần thiết khi có người spam tạo clone</a>                       
                    </td>
                </tr>
                </tbody>
            </table>
            <div class="mt-4">
                <button  name="SaveSettings_system"  type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
            </div>
        </div>
    </div>
</form>
                    </div>
                    <div class="tab tab-pane fade" id="design">
                        <form action="<?=BASE_URL("admin/system/settings");?>" method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-6">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>
                <tr>
                    <td>Màu slide</td>
                    <td>
                            <input type="text" name="slide_color" class="form-control"
                                   value="<?=$IULA->site('slide_color');?>">
                    </td>

                </tr>
                <tr>
                    <td>Màu chủ đạo</td>
                    <td>
                            <input type="text" name="theme_color" class="form-control"
                                   value="<?=$IULA->site('theme_color');?>">
                    </td>

                </tr>
                <tr>
                    <td>Màu phụ</td>
                    <td>
                            <input type="text" name="theme_color_2" class="form-control"
                                   value="<?=$IULA->site('theme_color_2');?>">
                    </td>

                </tr>
                </tbody>
            </table>
        </div>
         <div class="col-md-6">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>
               
                <tr>
                    <td>Chèn Script/HTML trong thẻ Header:</td>
                    <td>
                                                <textarea name="javascript_header"
                                                          class="form-control"><?=$IULA->site('javascript_header');?></textarea>
                    </td>
                </tr>
                <tr>
                    <td>Chèn Script/HTML ở chân web:</td>
                    <td>
                                                <textarea name="javascript_footer"
                                                          class="form-control"><?=$IULA->site('javascript_footer');?></textarea>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-12">
            <div class="mt-4">
                <button  name="SaveSettings_system"  type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
            </div>
        </div>
    </div>
</form>
                    </div>
                    <div class="tab tab-pane fade" id="additional">
                        <form action="<?=BASE_URL("admin/system/settings");?>" method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-8">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>
                                                    <tr>
                    <td>Giới hạn rút tiền auto qua api [MOMO]</td>
                    <td>
                            <input type="number" name="max_rut_auto_momo" class="form-control"
                                   value="<?=$IULA->site('max_rut_auto_momo');?>">
                     <a target="_blank"  href="#">Bạn cài 10000 => chỉ các đơn  dưới 10000 mới được chuyển tự động</a>                            
                    </td>
                </tr>
                                    <tr>
                    <td>Giới hạn rút tiền auto qua api [ATM]</td>
                    <td>
                            <input type="number" name="max_rut_auto_atm" class="form-control"
                                   value="<?=$IULA->site('max_rut_auto_atm');?>">
                     <a target="_blank"  href="#">Bạn cài 10000 => chỉ các đơn  dưới 10000 mới được chuyển tự động</a>                            
                    </td>
                </tr>
                <tr>
                    <td>Nội dung nạp [ATM/MOMO]</td>
                    <td>
                            <input type="text" name="noi_dung_nap_tien" class="form-control" maxlength="50"
                                   value="<?=$IULA->site('noi_dung_nap_tien');?>">
                   <a target="_blank"  href="#">Ngắn gọi không dấu,đặt dài lỗi ráng chịu nha  </a>                          
                    </td>
                </tr>
                 <tr>
                    <td>Nội dung rút [ATM/MOMO][BẮT BUỘC ĐỔI]</td>
                    <td>
                            <input type="text" name="noi_dung_rut_tien" maxlength="50"   class="form-control"
                                   value="<?=$IULA->site('noi_dung_rut_tien');?>">
                   <a target="_blank"  href="#">Ngắn gọi không dấu ,đặt dài lỗi ráng chịu nha  </a>                          
                    </td>
                </tr>
                 <tr>
                    <td>Thời gian hết hạn hóa đơn nạp tiền [ATM/MOMO]</td>
                    <td>
                            <input type="number" name="deposit_expiration" class="form-control"
                                   value="<?=$IULA->site('deposit_expiration');?>">
                   <a target="_blank"  href="#">Tính bằng giây, nên để 900s là ổn nhất</a>                          
                    </td>
                </tr>
                 <tr>
                    <td>Token bot telegram admin [Nhận Noti website] </td>
                    <td>
                            <input type="text" name="telegram_token" class="form-control"
                                   value="<?=$IULA->site('telegram_token');?>">
                                  <i> </i>
                     <a target="_blank"  href="https://huongdan.cytrontech.vn/how-to-create-a-telegram-bot-get-the-api-key-and-chat-id.html">Xem
                                                    hướng dẫn</a>             
                    </td>
                </tr>
                 <tr>
                    <td>Chat ID tele telegram admin[Nhận Noti website]</td>
                    <td>
                            <input type="text" name="telegram_chat_id" class="form-control"
                                   value="<?=$IULA->site('telegram_chat_id');?>">
                    </td>
                </tr>
                   <tr>
                    <td>Email smtp(Không cần thiết lắm)</td>
                    <td>
                            <input type="text" name="smtp_email" class="form-control"
                                   value="<?=$IULA->site('smtp_email');?>">
                   <a target="_blank"  href="https://wpseo.vn/huong-dan-lay-mat-khau-gmail-smtp/">Xem
                                                    hướng dẫn</a>         
                    </td>
                </tr>
                 </tr>
                   <tr>
                    <td>Password email smtp(Không cần thiết lắm)</td>
                    <td>
                            <input type="text" name="smtp_password" class="form-control"
                                   value="<?=$IULA->site('smtp_password');?>">
                    </td>
                </tr>
                                                        </tbody>
            </table>
            <div class="mt-4">
                <button  name="SaveSettings_system"  type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
            </div>
        </div>
    </div>
</form>                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
  <script>

CKEDITOR.replace("notice_popup");

</script>      
        <?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>