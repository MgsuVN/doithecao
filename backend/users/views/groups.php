<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");


if (isset($_POST['name']) && $_POST['name'] == 'system') 
{
    $hien_thi_nhom_ck_1 = $_POST['hien_thi_nhom_ck_1'] == 0 ? 'OFF' : 'ON';
    $hien_thi_nhom_ck_2 = $_POST['hien_thi_nhom_ck_2'] == 0 ? 'OFF' : 'ON';
    $hien_thi_nhom_ck_3 = $_POST['hien_thi_nhom_ck_3'] == 0 ? 'OFF' : 'ON';
    $hien_thi_nhom_ck_4 = $_POST['hien_thi_nhom_ck_4'] == 0 ? 'OFF' : 'ON';
    $ten_nhom_ck_1 = xss($_POST['ten_nhom_ck_1']);
    $ten_nhom_ck_2 = xss($_POST['ten_nhom_ck_2']);
    $ten_nhom_ck_3 = xss($_POST['ten_nhom_ck_3']);
    $ten_nhom_ck_4 = xss($_POST['ten_nhom_ck_4']);
    
    // Kiểm tra $ten_nhom_ck_1
if ($ten_nhom_ck_1 === '') {
       use_msg_success_link("Kiểm tra lại tên nhóm!", BASE_URL("admin/users/groups"), 1000);    

}

// Kiểm tra $ten_nhom_ck_2
if ($ten_nhom_ck_2 === '') {
       use_msg_success_link("Kiểm tra lại tên nhóm!", BASE_URL("admin/users/groups"), 1000);    
}

// Kiểm tra $ten_nhom_ck_3
if ($ten_nhom_ck_3 === '') {
       use_msg_success_link("Kiểm tra lại tên nhóm!", BASE_URL("admin/users/groups"), 1000);    
}

// Kiểm tra $ten_nhom_ck_4
if ($ten_nhom_ck_4 === '') {
       use_msg_success_link("Kiểm tra lại tên nhóm!", BASE_URL("admin/users/groups"), 1000);    
}


    $IULA->update("options", array('value' => $hien_thi_nhom_ck_1), "`name` = 'hien_thi_nhom_ck_1'");
    $IULA->update("options", array('value' => $hien_thi_nhom_ck_2), "`name` = 'hien_thi_nhom_ck_2'");
    $IULA->update("options", array('value' => $hien_thi_nhom_ck_3), "`name` = 'hien_thi_nhom_ck_3'");
    $IULA->update("options", array('value' => $hien_thi_nhom_ck_4), "`name` = 'hien_thi_nhom_ck_4'");
    $IULA->update("options", array('value' => $ten_nhom_ck_1), "`name` = 'ten_nhom_ck_1'");
    $IULA->update("options", array('value' => $ten_nhom_ck_2), "`name` = 'ten_nhom_ck_2'");
    $IULA->update("options", array('value' => $ten_nhom_ck_3), "`name` = 'ten_nhom_ck_3'");
    $IULA->update("options", array('value' => $ten_nhom_ck_4), "`name` = 'ten_nhom_ck_4'");
   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/users/groups"), 1000);    
 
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
     
        <div class="col-xl-4 col-lg-4">
            <div class="cpanel-card card">
                <div class="card-body">
                    <div class="form-m1">
                        <div class="row row5">
                            <div class="col-12">
                                <h6>Cấu hình nhóm thành viên</h6>
                            </div>
                            <div class="col-12">
                            <form method="POST" action="<?=BASE_URL("admin/users/groups");?>" accept-charset="UTF-8">
                                  <input name="name" type="hidden" class="form-control" value="system">
                                <div class="position-relative mt-1">
                                    <div class="form-group">
                                        <label for="key" class="col-form-label font-weight-bold">Hiển thị nhóm  <?=$IULA->site('ten_nhom_ck_1');?> </label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_1" value="1"  <?=$IULA->site('hien_thi_nhom_ck_1') == 'ON' ? 'checked' : '';?>
                                                                           >Có</label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_1" value="0" <?=$IULA->site('hien_thi_nhom_ck_1') == 'OFF' ? 'checked' : '';?>
                                                                            >Không</label>
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <div class="form-group">
                                        <label for="key" class="col-form-label font-weight-bold">Hiển thị nhóm  <?=$IULA->site('ten_nhom_ck_2');?> </label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_2" value="1"  <?=$IULA->site('hien_thi_nhom_ck_2') == 'ON' ? 'checked' : '';?>
                                                                           >Có</label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_2" value="0" <?=$IULA->site('hien_thi_nhom_ck_2') == 'OFF' ? 'checked' : '';?>
                                                                            >Không</label>
                                    </div>
                                </div>
                                <div class="position-relative mt-1">
                                    <div class="form-group">
                                        <label for="key" class="col-form-label font-weight-bold">Hiển thị nhóm  <?=$IULA->site('ten_nhom_ck_3');?> </label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_3" value="1"  <?=$IULA->site('hien_thi_nhom_ck_3') == 'ON' ? 'checked' : '';?>
                                                                           >Có</label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_3" value="0" <?=$IULA->site('hien_thi_nhom_ck_3') == 'OFF' ? 'checked' : '';?>
                                                                            >Không</label>
                                    </div>
                                </div>
                                 <div class="position-relative mt-1">
                                    <div class="form-group">
                                        <label for="key" class="col-form-label font-weight-bold">Hiển thị nhóm  <?=$IULA->site('ten_nhom_ck_4');?> </label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_4" value="1"  <?=$IULA->site('hien_thi_nhom_ck_4') == 'ON' ? 'checked' : '';?>
                                                                           >Có</label>
                                        <label class="radio-inline"><input type="radio" name="hien_thi_nhom_ck_4" value="0" <?=$IULA->site('hien_thi_nhom_ck_4') == 'OFF' ? 'checked' : '';?>
                                                                            >Không</label>
                                    </div>
                                </div>

                                <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Tên nhóm 1: <?=$IULA->site('ten_nhom_ck_1');?>  </label>
                                    <input class="form-control" type="text" name="ten_nhom_ck_1"
                                           value="<?=$IULA->site('ten_nhom_ck_1');?>" placeholder="VD thành viên">
                                </div>
                                 <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Tên nhóm 2: <?=$IULA->site('ten_nhom_ck_2');?>  </label>
                                    <input class="form-control" type="text" name="ten_nhom_ck_2"
                                           value="<?=$IULA->site('ten_nhom_ck_2');?>" placeholder="VD đại lý">
                                </div>
                                 <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Tên nhóm 3: <?=$IULA->site('ten_nhom_ck_3');?>  </label>
                                    <input class="form-control" type="text" name="ten_nhom_ck_3"
                                           value="<?=$IULA->site('ten_nhom_ck_3');?>" placeholder="VD tổng đại lý">
                                </div>
                                 <div class="position-relative mt-1">
                                    <label for="key" class="col-form-label font-weight-bold">Tên nhóm 4: <?=$IULA->site('ten_nhom_ck_4');?>  </label>
                                    <input class="form-control" type="text" name="ten_nhom_ck_4"
                                           value="<?=$IULA->site('ten_nhom_ck_4');?>" placeholder="VD Siêu vip">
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