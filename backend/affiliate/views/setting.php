<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
  
      
 if(isset($_POST['notice_ref']))
  {
           $IULA->update("options", array(
                'value' => json_encode($_POST['notice_ref'])
           ), " `name` = 'notice_ref' ");
  }
 
  
if (isset($_POST['name']) && $_POST['name'] == 'affiliate') 
{
    $status_ref = $_POST['status_ref'] == 0 ? 'OFF' : 'ON';
    $ref_ck = xss($_POST['ref_ck']);
    $IULA->update("options", array('value' => $status_ref), "`name` = 'status_ref'");
    $IULA->update("options", array('value' => $ref_ck), "`name` = 'ref_ck'");
   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/affiliates/setting"), 1000);    
 
}
  
  
?>
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
           Cấu hình Hoa hồng      </div>
                <div class="heading-button">
            <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
            </a>
        </div>
            </div>
            <div class="cpanel-heading_links">
            <?php
                require_once(__DIR__."/../../../backend/affiliate/views/heading_links.php");
                ?>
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
                            <form method="POST" action="<?=BASE_URL("admin/affiliates/setting");?>" accept-charset="UTF-8">
                            <div class="position-relative mt-1">
                                <label for="value" class="col-form-label font-weight-bold">Mô tả về dịch vụ:</label>
                                <textarea name="notice_ref" id="notice_ref" class="form-control description"><?=base64_decode($IULA->site('notice_ref'));?></textarea>
                            </div>
                             <div class="mt-3">
                                <button type="submit" class="btn btn-primary btn-lg">Lưu cấu hình</button>
                            </div>
                            </form>
                        </div>
                      </div>
            </div>

        </div>
        <div class="col-xl-4 col-lg-4">
            <div class="cpanel-card card">
                <div class="card-body">
                    <div class="form-m1">
                        <div class="row row5">
                            <div class="col-12">
                                <h6>Cấu hình khác</h6>
                            </div>
                            <div class="col-12">
                            <form method="POST" action="<?=BASE_URL("admin/affiliates/setting");?>" accept-charset="UTF-8">
                                  <input name="name" type="hidden" class="form-control" value="affiliate">
                                <div class="position-relative mt-1">
                                    <div class="form-group">
                                        <label for="key" class="col-form-label font-weight-bold">Bật hoa hồng: </label>
                                        <label class="radio-inline"><input type="radio" name="status_ref" value="1"  <?=$IULA->site('status_ref') == 'ON' ? 'checked' : '';?>
                                                                           >Có</label>
                                        <label class="radio-inline"><input type="radio" name="status_ref" value="0" <?=$IULA->site('status_ref') == 'OFF' ? 'checked' : '';?>
                                                                            >Không</label>
                                    </div>
                                </div>

                                <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">% hoa hồng đổi thẻ: </label>
                                    <input class="form-control" type="text" name="ref_ck"
                                           value="<?=$IULA->site('ref_ck');?>" placeholder="VD: 0.1">
                                </div>
                                
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-warning btn-lg">Lưu cấu hình</button>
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
        
<!-- ckeditor -->
<script>
CKEDITOR.replace("notice_ref");
</script>        
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>