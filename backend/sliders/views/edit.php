<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    
  

 if (!isset($_GET['id'])) {     echo $_GET['id']  ;
    require_once(__DIR__."/../../../frontend/page/views/404.php");
    die();
}
    $id  = xss($_GET['id']);
    $sliders = $IULA->get_row(" SELECT * FROM `sliders` WHERE `id` = '$id'  ");
   if(!$sliders)
   {
     require_once(__DIR__."/../../../frontend/page/views/404.php");    
     die();
   }
   
   
    if (isset($_POST['slider_name']))
   {
   $url_image = $sliders['slider_image'];
   if (check_img('image') == true) {
    $rand = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 5);
    $uploads_dir = 'assets/storage/images/image_'.$rand.'.png';
    $tmp_name = $_FILES['image']['tmp_name'];
    $addlogo = move_uploaded_file($tmp_name, $uploads_dir);
    if ($addlogo) {
        $url_image = '/assets/storage/images/image_'.$rand.'.png';
    }
   }
  $IULA->update("sliders", [
    "slider_name" => xss($_POST['slider_name']), 
    "slider_image" => $url_image, 
    "slider_btn_text" => xss($_POST['slider_btn_text']),
    "slider_btn_url" => xss($_POST['slider_btn_url']),
    "slider_text" => xss($_POST['slider_text']),
    "sort_order" => intval($_POST['sort_order']),
    "status" => intval($_POST['status']),
], " `id` = $id " );
   use_msg_success_link("Cập nhật thành công!",BASE_URL("admin/sliders/edit/".$sliders['id']), 1000);    
   }
   

   
 
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Trình diễn ảnh
      </div>
            </div>
            <div class="cpanel-heading_links">
            <a href="<?=BASE_URL("admin/sliders/list");?>">
    <i class="fas fa-home-alt"></i>
    Tất cả
</a>


        </div>
    </div>                </div>
            </div>
              <div class="cpanel-wrap">
                <div class="form-m1">
            <form method="POST" action="<?=BASE_URL("admin/sliders/edit");?>/<?=$sliders['id'];?>" accept-charset="UTF-8" enctype="multipart/form-data">
            <div class="row row5">
                <div class="col-lg-6">
                    <div class="row row5 row-mb_nospacing">
                        <div class="col-lg-6">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Tên:</label>
                                <input name="slider_name" type="text" class="form-control" id="slider_name"
                                       placeholder="Name"
                                       value="<?=$sliders['slider_name'];?>">
                            </div>

                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Hình ảnh:</label>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="row">
                                                <input class="form-control" type="file" name="image" >
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <img id="logo-icon" class="imgPreview" style="max-height: 50px"
                                                 src="<?=strpos($sliders['slider_image'], 'http') ? $sliders['slider_image'] : $base_url . $sliders['slider_image'];?>"/>
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Tên nút bấm:</label>
                                <input name="slider_btn_text" type="text" class="form-control" id="slider_btn_text"
                                       placeholder="Button Name" value="<?=$sliders['slider_btn_text'];?>">
                            </div>

                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Đường dẫn của nút:</label>
                                <input name="slider_btn_url" type="text" class="form-control" id="slider_btn_url"
                                       placeholder="Button Url" value="<?=$sliders['slider_btn_url'];?>">
                            </div>

                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Mô tả:</label>
                                <textarea name="slider_text" id="slider_text" class="form-control"
                                          rows="5"><?=$sliders['slider_text'];?></textarea>
                            </div>

                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Thứ tự:</label>
                                <input name="sort_order" type="text" class="form-control" id="sort_order"
                                       placeholder="Sort Order" value="<?=$sliders['sort_order'];?>">
                            </div>

                            <div class="position-relative mt-1">
                                <input name="status" id="status" type="hidden" value="0">
                            </div>

                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-default">
                            Thêm mới
                        </button>
                    </div>

                </div>

            </div>
            </form>
        </div>
    </div>
    <!-- /.content -->
        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>
