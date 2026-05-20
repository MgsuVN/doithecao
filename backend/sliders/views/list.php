<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
  ?> 
   <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Trình diễn ảnh</div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/sliders/views/heading_links.php");
                ?>
                
        
        </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <thead>
                    <tr>
                        <th>Slider Name</th>
                        <th style="width: 40%">Slider Text</th>
                        <th>Sắp xếp</th>
                        <th>Ảnh</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        
                         <?php foreach($IULA->get_list(" SELECT * FROM `sliders`  ") as $sliders) { ?>            
                                                                        <tr>
                                <td><?=$sliders['slider_name'];?></td>
                                 <td><?=$sliders['slider_text'];?></td>
                                 <td><?=$sliders['sort_order'];?></td>
                                  <td>  <img src="<?=strpos($sliders['slider_image'], 'http') ? $sliders['slider_image'] : $base_url . $sliders['slider_image'];?>" style="max-width: 50%; max-height: 10%;"></td>
                                <td>
                                    <div class="custom-control custom-switch switch-module" >
                                        <input type="checkbox" class="custom-control-input Switch" data-table="sliders" data-id="<?=$sliders['id'];?>" data-col="status" id="customSwitch<?=$sliders['id'];?>"<?=$sliders['status'] == '1' ? 'checked' : '';?>  >
                                        <label class="custom-control-label" for="customSwitch<?=$sliders['id'];?>"></label>
                                    </div>
                                </td>
                                <td>

                                    <a href="<?=BASE_URL("admin/sliders/edit");?>/<?=$sliders['id'];?>"><span
                                            class="my-1 my-lg-0 btn btn-sm_table btn-info">
                                        <i title="Sửa" class="fas fa-edit"></i></span>
                                    </a>
                                  <button style="color:white;" onclick="RemoveRow('<?=$sliders['id'];?>', '<?=$sliders['slider_name'];?>')"
                                                        class="my-1 my-lg-0 btn btn-sm_table btn-danger"
                                                        type="button">
                                                        <i
                                                class="fas fa-trash-alt"></i><span class=""></span>
                                            </button>


                                </td>
                            </tr>   <?php }?>  
                                        
                                                                </tbody>

                </table>
            </div>
           
        </form>

    </div>

  
        </div>

    <script>
      $(document).ready(function () {
            $(".Switch").on('click', function () {
               var isChecked = $(this).prop('checked'); 
                $.ajax({
                    url: "<?=BASE_URL('backend/sliders/controllers/updateToggle.php');?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        action: 'updateToggle',
                        table: $(this).attr('data-table'),
                        col: $(this).attr('data-col'),
                        id: $(this).attr('data-id'),
                        status: isChecked ? 1 : 0, 
                    },
                      success: function(response) {
                    if (response.status == 'success') {
                        cuteToast({
                            type: "success",
                            message: response.msg,
                            timer: 5000
                        });
                    } else {
                        cuteToast({
                            type: "error",
                            message: response.msg,
                            timer: 5000
                        });
                    }
                },
                }).done(function () {

                });
            });
        });

    </script>
    
    <script type="text/javascript">
function RemoveRow(id, name) {
    cuteAlert({
        type: "question",
        title: "CẢNH BÁO",
        message: "Bạn có chắc chắn muốn xóa " + name + " không ?",
        confirmText: "Đồng Ý",
        cancelText: "Hủy"
    }).then((e) => {
        if (e) {
            postRemove(id);
            location.reload();
        }
    })
}


function postRemove(id) {
    $.ajax({
        url: "<?=BASE_URL('backend/sliders/controllers/removeSliders.php');?>",
        type: 'POST',
        dataType: "JSON",
        data: {
            id: id
        },
        success: function(response) {
            if (response.status == 'success') {
                cuteToast({
                    type: "success",
                    message: "Đã xóa thành công item " + id,
                    timer: 3000
                });
            } else {
                cuteToast({
                    type: "error",
                    message: "Đã xảy ra lỗi khi xoá item " + id,
                    timer: 5000
                });
            }
        }
    });
}

</script>
        
        
        <?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>