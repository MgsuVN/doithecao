<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");





$list_whitelists = " SELECT * FROM `whitelist` ORDER BY id DESC  ";

?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-6">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            IP cho phép rút tiền qua api   
             <div class="heading-button">
            <a href="<?=BASE_URL("admin/whitelists/create");?>" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
            </a>
        </div>
            
            </div>
            </div>
           
            <div class="cpanel-heading_links">
              
           </div>
    </div>                </div>
            </div>
                <div class="row row5">
                <div class="cpanel-wrap">
                 <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                   
                           <th>Địa chỉ IP</th>
                            <th>Mã KH</th>
                             <th>Ngày thêm</th>
                            <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                      <?php $i=0; foreach ($IULA->get_list($list_whitelists) as $row) {?>
                                                    <tr>
                    <td class="text-center">
                        <?=$row['ip'];?>
                    </td>
                      <td class="text-center">
                        <?=$row['user_id'];?>
                    </td>
                      <td class="text-center">
                        <?=$row['created_at'];?>
                    </td>
                    <td class="text-center">
                     
                         <button style="color:white;" onclick="RemoveRow('<?=$row['id'];?>', '<?=$row['ip'];?>')"
                                                class="my-1 my-lg-0 btn btn-sm_table btn-danger deleteClick"  type="button">
                                                  <i class="fas fa-trash-alt"></i><span class="">Xóa</span>
                               </button>
                    </td>

                </tr>
      <?php }?>
                </tbody>
            </table>
        </div>
         <div class="row align-items-center justify-content-between mt-3">
               
                <div class="col-sm-12">
                    <div class="section-pagination">
                        <ul class="pagination" role="navigation">
                                     
            </ul>

                    </div>
                </div>
            </div>
    </div>

    </div>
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
        }
    })
}


function postRemove(id) {
    $.ajax({
        url: "<?=BASE_URL('backend/whitelists/controllers/removeIp.php');?>",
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
 

        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>