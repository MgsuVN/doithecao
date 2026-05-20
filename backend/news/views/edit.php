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
    $row = $IULA->get_row("SELECT * FROM `news` WHERE `id` = '$id'");
    if (!$row)
    {
      require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
    }
   
 




    if (isset($_POST['title'])) 
    {
    if($_POST['title'] == '')    
    {
        use_msg_error_link("Cần có tiêu đề!",  BASE_URL('admin/news/edit/'.$row['id']), 1000);
    }
    if($_POST['description'] == '')    
    {
        use_msg_error_link("Cần có nội dung!",  BASE_URL('admin/news/edit/'.$row['id']), 1000);
    }
   
    if ($IULA->get_row("SELECT * FROM `news` WHERE `news_slug` = '".create_slug(xss($_POST['title']))."'  AND  `id`!= '".$row['id']."'")) {
        use_msg_error_link(" Tiêu đề đã tồn tại rồi!", BASE_URL('admin/news/edit/'.$row['id']), 1000);
    }
    $url_image = $row['image'];
   if (check_img('image') == true) {
    $rand = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 5);
    $uploads_dir = 'assets/storage/images/image_'.$rand.'.png';
    $tmp_name = $_FILES['image']['tmp_name'];
    $addlogo = move_uploaded_file($tmp_name, $uploads_dir);
    if ($addlogo) {
        $url_image = '/assets/storage/images/image_'.$rand.'.png';
    }
    }

   if (empty($url_image)) {
    use_msg_error_link("Ảnh bìa để trống sẽ rất xấu!",  BASE_URL('admin/news/edit/'.$row['id']), 100000);
   }
        
    $isInsert = $IULA->update("news", [
        'view_count'     => xss($_POST['view_count']) ?? 0,
        'title'     => xss($_POST['title']),
        'image'     => $url_image,
        'news_slug'      => create_slug(xss($_POST['title'])),
        'description'   => base64_encode($_POST['description']),
        'short_description'   => base64_encode($_POST['short_description']),
        'created_at' =>  gettime()
    ], " `id` = '".$row['id']."' ");
    if ($isInsert) {
        use_msg_success_link(" Thành công!",    BASE_URL('admin/news/edit/'.$row['id']), 1000);
    } else {
        use_msg_error_link("Thêm news thất bại!",   BASE_URL('admin/news/edit/'.$row['id']), 1000);
    }
}

?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Đổi thẻ cào        </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/news/views/heading_links.php");
                ?>
           </div>
    </div>                </div>
            </div>
                <!-- Main content -->
    <div class="cpanel-wrap">
                <div class="form-m1">
            <form method="POST" action="<?=BASE_URL('admin/news/edit');?>/<?=$row['id'];?>" accept-charset="UTF-8" enctype="multipart/form-data">
             <div class="row row5">
                <div class="col-lg-8 mb-3">
                    <div class="row row-x-5">
                        <div class="col-lg-6">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Tiêu đề:</label>
                                <input name="title" type="text" class="form-control" id="title"
                                       placeholder="Title" value="<?=$row['title'];?>">

                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Đường dẫn SEO:</label>
                                <input name="news_slug" type="text" class="form-control" id="news_slug"
                                       placeholder="Đường dẫn SEO" value="<?=$row['news_slug'];?>">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Nội dung:</label>
                                <textarea name="description"  class="form-control description" id="description"
                                          rows="30"><?=base64_decode($row['description']);?></textarea>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Mô tả ngắn:</label>
                                <textarea name="short_description" id="short_description" class="form-control"
                                          rows="4"><?=$row['short_description'];?></textarea>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cpanel-card card">
                        <div class="card-body">
                            <div class="form-m1">
                                <div class="row row5">
                                    <div class="col-12">
                                        <label for="" class="col-form-label py-0 font-weight-bold">
                                            THÔNG TIN THÊM
                                        </label>
                                    </div>
                                   
                                     <div class="col-sm-6">
                                        <div class="position-relative">
                                            <label for="" class="col-form-label py-0 font-weight-bold">
                                               Ảnh bìa
                                            </label>
                                            <input class="form-control" type="file" name="image" >
                                        </div>
                                    </div>
                                     <div class="col-6">
                                                        <img id="logo-icon" class="imgPreview" style="max-height: 50px"
                                                              src="<?=BASE_URL($row['image']);?>"  />
                                                       
                                                    </div>
                                    <div class="col-sm-6">
                                        <div class="position-relative">
                                            <label for="" class="col-form-label py-0 font-weight-bold">
                                                Lượt xem
                                            </label>
                                            <input name="view_count" type="text" class="form-control" id="view_count"
                                                   value="<?=($row['view_count']);?>">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-1">
                <button type="submit" class="btn btn-success btn-default">
                    <i class="fas fa-plus"></i> Lưu lại
                </button>
            </div>
            </form>
        </div>
    </div>
<script>
CKEDITOR.replace("description");
</script>
    <script type="text/javascript">
        $(document).ready(function () {

            $('#title').focusout(function () {
                var pname = $(this).val();
                $.ajax({
                    url: '<?=BASE_URL("backend/news/controllers/ajaxslug.php");?>',
                    method: "post",
                    data: {
                        title: pname,
                    },
                    success: function (data) {
                        if (data) {
                            $("#news_slug").attr('value', data);
                            $("#seo_title").attr('value', pname);
                        }
                    }

                });

            });
        });

    </script>
        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>