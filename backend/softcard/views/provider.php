<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    
    
 if(isset($_POST['partner_key']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['partner_key'])
           ), " `name` = 'partner_key_muathe' ");

  }
   if(isset($_POST['partner_id']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['partner_id'])
           ), " `name` = 'partner_id_muathe' ");

  }  
  if(isset($_POST['sovi_webme']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['sovi_webme'])
           ), " `name` = 'sovi_webme' ");

  }  
  
?>
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Các loại thẻ        </div>
                <div class="heading-button">
            <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
            </a>
        </div>
            </div>
            <div class="cpanel-heading_links">
            <?php
                require_once(__DIR__."/../../../backend/softcard/views/heading_links.php");
                ?>
        </div>
        </div>                </div>
            </div>
                <div class="cpanel-wrap">
        <div class="row row5">
            <div class="col-12 col-md-6">
                                <div class="form-m1">
                    <form method="POST" action="<?=BASE_URL("admin/softcard/provider");?>" accept-charset="UTF-8">
                    <div class="position-relative mt-1">
                        <label for="name" class="col-form-label font-weight-bold">Tên nhà cung cấp:</label>
                        <input name="name" type="text" class="form-control" id="name"
                               placeholder="Tên nhà cung cấp" value="NCC tẩy thẻ <?= $_ENV['LINK_API_MUATHE'];?>">
                    </div>
                    <div class="position-relative mt-1">
                        <label for="provider" class="col-form-label font-weight-bold">Link nhà cung cấp:</label>
                        <input name="provider" type="text" class="form-control" id="name"
                               placeholder="provider" value="<?= $_ENV['LINK_API_MUATHE'];?>"
                               readonly="readonly">
                    </div>

                    <div class="position-relative mt-1">
                        <label for="callback" class="col-form-label font-weight-bold">Callback Url kiểu POST:</label>
                        <input name="callback" type="text" class="form-control" id="name"
                               value="Api mua thẻ không cần callback"
                               readonly="readonly">
                    </div>

                    <div class="position-relative mt-1">
                        <label for="callback" class="col-form-label font-weight-bold">Callback Url kiểu GET:</label>
                        <input name="callback" type="text" class="form-control" id="name"
                               value="Api mua thẻ không cần callback"
                               readonly="readonly">
                    </div>
                                            <div class="position-relative mt-1">
                            <label for="partner_id" class="col-form-label font-weight-bold">partner_id mua thẻ (Tạo ở web mẹ):</label>
                            <input name="partner_id" type="text" class="form-control"
                                   id="partner_id" value="<?=$IULA->site('partner_id_muathe');?>">
                        </div>
                                            <div class="position-relative mt-1">
                            <label for="partner_key" class="col-form-label font-weight-bold">partner_key mua thẻ (Tạo ở web mẹ, hệ thống ẩn 10 ký tự cuối để bảo vệ api key này):</label>
                          <?php
$partnerKeyMuathe = $IULA->site('partner_key_muathe');
$hiddenPartnerKey = substr($partnerKeyMuathe, 0, -10); // Lấy tất cả ký tự trừ 10 ký tự cuối

echo '<input name="partner_key" type="text" class="form-control" id="partner_key" value="' . htmlspecialchars($hiddenPartnerKey) . '">';
?>


                        </div>
                         <div class="position-relative mt-1">
                            <label for="partner_key" class="col-form-label font-weight-bold">Số ví (Lấy ở web mẹ):</label>
                            <input name="sovi_webme" type="text" class="form-control"
                                   id="sovi_webme" value="<?=$IULA->site('sovi_webme');?>">
                        </div>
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