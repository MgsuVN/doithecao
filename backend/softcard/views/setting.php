<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
  
      
 if(isset($_POST['meta_title']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['meta_title'])
           ), " `name` = 'title_muathecao' ");
  }
   if(isset($_POST['description']))
  {
           $IULA->update("options", array(
                'value' => base64_encode($_POST['description'])
           ), " `name` = 'notice_muathe' ");

  }  
  
if (isset($_POST['name']) && $_POST['name'] == 'system') 
{
    $status_muathe = $_POST['status_muathe'] == 0 ? 'ON' : 'OFF';
    $limit_muathe = xss($_POST['limit_muathe']);
    if(!is_numeric($limit_muathe))
    {
    use_msg_success_link("Dữ liệu đầu vào phải là số!", BASE_URL("admin/softcard/setting"), 1000);    
    }
    $IULA->update("options", array('value' => $status_muathe), "`name` = 'status_muathe'");
    $IULA->update("options", array('value' => $limit_muathe), "`name` = 'limit_muathe'");
   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/softcard/setting"), 1000);    
 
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
            <?php
                require_once(__DIR__."/../../../backend/softcard/views/heading_links.php");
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
                            <form method="POST" action="<?=BASE_URL("admin/softcard/setting");?>" accept-charset="UTF-8">

                            <div class="position-relative mt-1">
                                <label for="key" class="col-form-label font-weight-bold">Meta Title:</label>
                                <input name="meta_title" type="text" class="form-control"
                                        value="<?=$IULA->site('title_muathecao');?>" >
                            </div>

                            <div class="position-relative mt-1">
                                <label for="value" class="col-form-label font-weight-bold">Mô tả về dịch vụ:</label>
                                <textarea name="description" id="description" class="form-control description"><?=base64_decode($IULA->site('notice_muathe'));?></textarea>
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
        <div class="col-xl-4 col-lg-4">
            <div class="cpanel-card card">
                <div class="card-body">
                    <div class="form-m1">
                        <div class="row row5">
                            <div class="col-12">
                                <h6>Cấu hình khác</h6>
                            </div>
                            <div class="col-12">
                            <form method="POST" action="<?=BASE_URL("admin/softcard/setting");?>" accept-charset="UTF-8">
                                  <input name="name" type="hidden" class="form-control" value="system">
                                <div class="position-relative mt-1">
                                    <div class="form-group">
                                        <label for="key" class="col-form-label font-weight-bold">Dừng bán: </label>
                                        <label class="radio-inline"><input type="radio" name="status_muathe" value="1"  <?=$IULA->site('status_muathe') == 'OFF' ? 'checked' : '';?>
                                                                           >Có</label>
                                        <label class="radio-inline"><input type="radio" name="status_muathe" value="0" <?=$IULA->site('status_muathe') == 'ON' ? 'checked' : '';?>
                                                                            >Không</label>
                                    </div>
                                </div>

                                <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Số thẻ mua tối đa trong 1 đơn: </label>
                                    <input class="form-control" type="number" name="limit_muathe"
                                           value="<?=$IULA->site('limit_muathe');?>" placeholder="Nên để khoảng 10 thẻ">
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
CKEDITOR.replace("description");
</script>        
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>