<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");

 if (!isset($_GET['id'])) { 
    require_once(__DIR__."/../../../frontend/page/views/404.php");
    die();
}

    $id  = xss($_GET['id']);
    $paygate_vendors = $IULA->get_row(" SELECT * FROM `paygate_vendors` WHERE `code` = '$id'  ");
   if(!$paygate_vendors)
   {
     require_once(__DIR__."/../../../frontend/page/views/404.php");    
     die();
   }
   
  //DỮ LIỆU THÔNG TIN NGÂN HÀNG
 $configs  =  json_decode($paygate_vendors['configs'], true);

 if (isset($_POST['name']))
  {
 $IULA->update("paygate_vendors", [
    "name" => xss($_POST['name']),
    "configs" => json_encode($_POST['configs']),
], " `code` = '".xss($_POST['code'])."' " );
   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/paygate/vendors-edit/".xss($_POST['code']).""), 1000);    

}
  
  ?> 
   <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Cấu hình api nạp rút</div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/paygate/views/heading_links.php");
                ?>
                

        </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
        <div class="row row5">
            <div class="col-12 col-md-6">
                                <div class="form-m1">
                    <form method="POST" action="<?=BASE_URL("admin/paygate/vendors-edit");?>/<?=$paygate_vendors['code'];?>" accept-charset="UTF-8">
                    <div class="position-relative mt-1">
                        <label for="name" class="col-form-label font-weight-bold">Tên nhà cung cấp:</label>
                        <input name="name" type="text" class="form-control" id="name"
                               placeholder="Tên nhà cung cấp" value="<?=$paygate_vendors['name'];?>">
                    </div>
                    <div class="position-relative mt-1">
                        <label for="provider" class="col-form-label font-weight-bold">Mã nhà cung cấp:</label>
                        <input name="code" type="text" class="form-control" id="name"
                               value="<?=$paygate_vendors['code'];?>"
                               readonly="readonly">
                             
                    </div>
<?php
foreach ($configs as $key => $conf) {
    // Truncate the last 10 characters
    $hiddenConf = substr_replace($conf, '**********', -10);
    
    echo '<div class="position-relative mt-1">';
    echo '<label for="' . $key . '" class="col-form-label font-weight-bold">' . $key . ':</label>';
    echo '<input name="configs[' . $key . ']" type="text" class="form-control" id="' . $key . '"  placeholder="' . $hiddenConf . '"  value="">';
    echo '</div>';
}
?>
<label class="col-form-label font-weight-bold">Link ApiWebMe: <?= $_ENV['LINK_API_RUTTIEN'];?></label></br>
 <i>*Hệ thống sẽ tự động ẩn token để bảo vệ số dư trong trường hợp bị lộ tài khoản admin</i></br>
 <i>Điền đầy đủ các token và bấm lưu 1 lần là được</i></br>
 <i>Trường 'token' là token rút tiền ATM/MOMO </i></br>
 <i>Trường 'token_deposit_mbbank' là token nạp tiền của mb bank Tại Nhà cung cấp API  nếu có dùng </i></br>
 <i>Trường 'token_deposit_vietcombank' là token nạp tiền của Vietcombank Tại Nhà cung cấp API  nếu có dùng </i></br>
 <i>Cái nào không dùng thì bỏ qua </i>

                                        <div class="mt-4">
                        <button type="submit"
                                class="btn btn-warning btn-default"><i
                                    class="fas fa-save"></i> Cập nhật
                        </button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
        </div>
        
        <?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>