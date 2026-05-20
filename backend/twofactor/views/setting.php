<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
  
   if(isset($_POST['name']))
   {
           $IULA->update("options", array(
                'value' => base64_encode($_POST['notice_baomat'])
           ), " `name` = 'notice_baomat' ");
           
             $IULA->update("options", array(
                'value' => base64_encode($_POST['notice_ruttien'])
           ), " `name` = 'notice_ruttien' ");
             $IULA->update("options", array(
                'value' => base64_encode($_POST['notice_naptien'])
           ), " `name` = 'notice_naptien' ");
             $IULA->update("options", array(
                'value' => base64_encode($_POST['notice_chuyen'])
           ), " `name` = 'notice_chuyen' ");

   }  
  
  
?>
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
           Cấu hình       </div>
                <div class="heading-button">
            <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
            </a>
        </div>
            </div>
            <div class="cpanel-heading_links">
          
         </div>
    </div>                </div>
            </div>
                <div class="row row5">
        <div class="col-xl-8 col-lg-4">
                        <div class="tabs-m1">
                <ul class="nav nav-tabs" style="justify-content: left !important;">
                                            <li class="nav-item">
                            <a class="nav-link active "
                               data-toggle="tab" href="#vi">Tiếng Việt</a>
                        </li>
                                    </ul>
                <div class="tab-content">
                        <div class="tab tab-pane fade active  show" id="vi">
                            <form method="POST" action="<?=BASE_URL("admin/twofactor/setting");?>" accept-charset="UTF-8">
                            <div class="position-relative mt-1">
                                <label for="value" class="col-form-label font-weight-bold">Mô tả trong mục bảo mật:</label>
                                <textarea name="notice_baomat" id="notice_baomat" class="form-control description"><?=base64_decode($IULA->site('notice_baomat'));?></textarea>
                            </div>
                            
                             <div class="position-relative mt-1">
                                <label for="value" class="col-form-label font-weight-bold">Mô tả mục rút tiền:</label>
                                <textarea name="notice_ruttien" id="notice_ruttien" class="form-control description"><?=base64_decode($IULA->site('notice_ruttien'));?></textarea>
                            </div>
                             <div class="position-relative mt-1">
                                <label for="value" class="col-form-label font-weight-bold">Mô tả mục nạp tiền:</label>
                                <textarea name="notice_naptien" id="notice_naptien" class="form-control description"><?=base64_decode($IULA->site('notice_naptien'));?></textarea>
                            </div>
                             <div class="position-relative mt-1">
                                <label for="value" class="col-form-label font-weight-bold">Mô tả mục chuyển tiền:</label>
                                <textarea name="notice_chuyen" id="notice_chuyen" class="form-control description"><?=base64_decode($IULA->site('notice_chuyen'));?></textarea>
                            </div>
                               <input name="name" type="hidden" class="form-control" value="thongbao">
                             <div class="mt-3">
                                <button type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
                            </div>
                            </form>
                        </div>
                      </div>
            </div>

        </div>
  
    </div>
        </div>
        
<!-- ckeditor -->
<script>
CKEDITOR.replace("notice_baomat");
CKEDITOR.replace("notice_ruttien");
CKEDITOR.replace("notice_naptien");
CKEDITOR.replace("notice_chuyen");
</script>        
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>