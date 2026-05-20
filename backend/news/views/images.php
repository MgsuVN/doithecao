<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");

    
    
 if(isset($_POST['type']))
    {
        if($_POST['type'] == 'Delete' && isset($_POST['path']))
        {
            $isDelete = unlink($_POST['path']);
            if($isDelete)
            {
                use_msg_success_link("Xóa thành công", BASE_URL('admin/news/images'), 500);
            }
            else
            {
               use_msg_success_link("Xóa thành công", BASE_URL('admin/news/images'), 500);
            }
        }
    }
    
    
if(isset($_POST['UploadIMG']) )
{
    if($_FILES['listimg']['name'])
    {
        foreach($_FILES['listimg']['name'] as $name => $value)
        {
            $rand = random("QWERTYUIOPASDFGHJKLZXCVBNM0123456789", 12);
            $uploads_dir = 'assets/storage/images';
            $tmp_name = $_FILES['listimg']['tmp_name'][$name];
            $url_img = "/upload_".$rand.".png";
            move_uploaded_file($tmp_name, $uploads_dir.$url_img);
        }
    }
    use_msg_success_link("Tải lên thành công !", BASE_URL('admin/news/images'), 500);
}
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
           Danh sách ảnh    </div>
            
              <button type="button" class="btn btn-danger btn-block" data-toggle="modal"
                                data-target="#modal-default">
                                Tải ảnh lên
                            </button>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/news/views/heading_links.php");
                ?>
           </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
                 <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                   
                                         <th>STT</th>
                                        <th>FILE</th>
                                        <th>FILE NAME</th>
                                        <th>URL FULL</th>
                                        <th>SIZE</th>
                                        <th>CREATEDATE</th>
                                        <th>THAO TÁC</th>
                </tr>
                </thead>
                <tbody>
                              <?php $i = COUNT(dirToArray('assets/storage/images/')); foreach(dirToArray('assets/storage/images/') as $row){ ?>
                                                    <tr>
                      <td width="5%"><?=$i++;?></td>
                     <td width="10%"><img width="100%" src="<?=BASE_URL('assets/storage/images/'.$row);?>" /> </td>
                    <td width="20%"><input type="text" value="<?=$row;?>" class="form-control" readonly></td>
                      <td width="40%"><input type="text"
                                                value="<?=BASE_URL('assets/storage/images/'.$row);?>"
                                                class="form-control" readonly> </td>
                        <td width="5%">
                                            <b><?=FileSizeConvert(realFileSize('assets/storage/images/'.$row));?></b>
                                        </td>
                      <td width="5%">
                                            <i><?=timeAgo(GetCorrectMTime('assets/storage/images/'.$row));?></i>
                                        </td>       
                                        <td><button class="btn btn-danger Delete" data-path="assets/storage/images/<?=$row;?>">Xóa ảnh</button></td>
                                                
                   
                </tr>
      <?php }?>
                </tbody>
            </table>
        </div>
        <div class="row align-items-center justify-content-between mt-3">
            <div class="col-sm-6 mb-2 mb-sm-0">
                <div class="form-m1">
                    <div class="form">
                      
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="section-pagination">
                    <ul class="pagination" role="navigation">
        
            </ul>

                </div>
            </div>
        </div>

    </div>
        </div>
        
<div class="modal fade" id="modal-default">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Upload ảnh</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Chọn list ảnh</label>
                        <div class="col-sm-9">
                            <div class="form-line">
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="form-control" id="exampleInputFile" name="listimg[]"
                                            multiple>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">ĐÓNG</button>
                    <button type="submit" name="UploadIMG" class="btn btn-primary">TẢI LÊN</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->        
<script type="text/javascript">
$(".Delete").on("click", function() {
    Swal.fire({
        title: 'Xóa tệp',
        text: "Bạn có đồng ý xóa tệp này không?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Xóa ngay',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            $('.Delete').html('ĐANG XỬ LÝ').prop('disabled',
                true);
            $.ajax({
                url: "<?=BASE_URL("admin/news/images");?>",
                method: "POST",
                data: {
                    type: 'Delete',
                    path: $(this).attr("data-path")
                },
                success: function(response) {
                    $("#thongbao").html(response);
                    $('.Delete').html('DELETE').prop('disabled', false);
                    // Reload trang sau khi xóa thành công
                    location.reload();
                }
            });
        }
    })
});
</script>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>