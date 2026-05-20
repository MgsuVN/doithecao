<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
  
      
 if(isset($_POST['meta_title']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['meta_title'])
           ), " `name` = 'title_doithecao' ");
  }
   if(isset($_POST['description']))
  {
           $IULA->update("options", array(
                'value' => base64_encode($_POST['description'])
           ), " `name` = 'thongbao' ");

  }  
  
if (isset($_POST['name']) && $_POST['name'] == 'system') 
{
    $status_doithe = $_POST['stopcharging'] == 0 ? 'ON' : 'OFF';
    $time_check_spam_card = xss($_POST['time_check_spam_card']);
    $anti_card_api_xuly = xss($_POST['anti_card_api_xuly']);
    $anti_card_api_thatbai = xss($_POST['anti_card_api_thatbai']);
    $anti_card_web_xuly = xss($_POST['anti_card_web_xuly']);
    $anti_card_web_thatbai = xss($_POST['anti_card_web_thatbai']);
    $penalty_charging = xss($_POST['penalty_charging']);
    if(!is_numeric($time_check_spam_card) ||  !is_numeric($anti_card_api_xuly) ||  !is_numeric($anti_card_api_thatbai) |  !is_numeric($anti_card_web_xuly) |  !is_numeric($anti_card_web_thatbai))
    {
    use_msg_success_link("Dữ liệu đầu vào phải là số!", BASE_URL("admin/chargings/setting"), 1000);    
    }
    $IULA->update("options", array('value' => $status_doithe), "`name` = 'status_doithe'");
    $IULA->update("options", array('value' => $time_check_spam_card), "`name` = 'time_check_spam_card'");
    $IULA->update("options", array('value' => $anti_card_api_xuly), "`name` = 'anti_card_api_xuly'");
    $IULA->update("options", array('value' => $anti_card_api_thatbai), "`name` = 'anti_card_api_thatbai'");
    $IULA->update("options", array('value' => $anti_card_web_xuly), "`name` = 'anti_card_web_xuly'");
    $IULA->update("options", array('value' => $anti_card_web_thatbai), "`name` = 'anti_card_web_thatbai'");
    $IULA->update("options", array('value' => $penalty_charging), "`name` = 'penalty_charging'");

   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/chargings/setting"), 1000);    
 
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
                require_once(__DIR__."/../../../backend/chargings/views/heading_links.php");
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
                            <form method="POST" action="<?=BASE_URL("admin/chargings/setting");?>" accept-charset="UTF-8">

                            <div class="position-relative mt-1">
                                <label for="key" class="col-form-label font-weight-bold">Meta Title:</label>
                                <input name="meta_title" type="text" class="form-control"
                                        value="<?=$IULA->site('title_doithecao');?>" >
                            </div>

                            <div class="position-relative mt-1">
                                <label for="value" class="col-form-label font-weight-bold">Mô tả về dịch vụ:</label>
                                <textarea name="description" id="description" class="form-control description"><?=base64_decode($IULA->site('thongbao'));?></textarea>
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
                            <form method="POST" action="<?=BASE_URL("admin/chargings/setting");?>" accept-charset="UTF-8">
                                  <input name="name" type="hidden" class="form-control" value="system">
                                <div class="position-relative mt-1">
                                    <div class="form-group">
                                        <label for="key" class="col-form-label font-weight-bold">Dừng tẩy thẻ: </label>
                                        <label class="radio-inline"><input type="radio" name="stopcharging" value="1"  <?=$IULA->site('status_doithe') == 'OFF' ? 'checked' : '';?>
                                                                           >Có</label>
                                        <label class="radio-inline"><input type="radio" name="stopcharging" value="0" <?=$IULA->site('status_doithe') == 'ON' ? 'checked' : '';?>
                                                                            >Không</label>
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Phạt gửi sai mệnh giá (%): </label>
                                    <input class="form-control" type="number" name="penalty_charging"
                                           value="<?=$IULA->site('penalty_charging');?>" placeholder="nên để 50">
                                </div>
                                <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Time Check Spam Thẻ(Tính Bằng s): </label>
                                    <input class="form-control" type="number" name="time_check_spam_card"
                                           value="<?=$IULA->site('time_check_spam_card');?>" placeholder="Nên để khoảng 600s">
                                </div>
                                <div class="position-relative mt-1">
                                        <label for="key" class="col-form-label font-weight-bold">Số thẻ chờ xử lý tối đa [THẺ API] </label>
                                        <input class="form-control" type="number" name="anti_card_api_xuly"
                                               value="<?=$IULA->site('anti_card_api_xuly');?>" placeholder="Nên để khoảng 20">
                                </div>
                                <div class="position-relative mt-1">
                                        <label for="key" class="col-form-label font-weight-bold">Số thẻ tối đa thất bại trong Time Check [THẺ API]</label>
                                        <input class="form-control" type="number" name="anti_card_api_thatbai"
                                               value="<?=$IULA->site('anti_card_api_thatbai');?>" placeholder="Nên để khoảng 15">
                                </div>
                                 <div class="position-relative mt-1">
                                        <label for="key" class="col-form-label font-weight-bold">Số thẻ chờ xử lý tối đa[THẺ WEB]</label>
                                        <input class="form-control" type="number" name="anti_card_web_xuly"
                                               value="<?=$IULA->site('anti_card_web_xuly');?>" placeholder="Nên để khoảng 10">
                                </div>
                                  <div class="position-relative mt-1">
                                        <label for="key" class="col-form-label font-weight-bold">Số thẻ tối đa thất bại trong Time Check [THẺ WEB]</label>
                                        <input class="form-control" type="number" name="anti_card_web_thatbai"
                                               value="<?=$IULA->site('anti_card_web_thatbai');?>" placeholder="Nên để khoảng 10">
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