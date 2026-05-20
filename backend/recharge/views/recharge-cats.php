<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checks = isset($_POST['check']) ? $_POST['check'] : array();
    $action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'delete') {
    foreach ($checks as $check) {
        $id =  xss($check);
        $webcon =  $IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `id` = '$id' ");
        $isRemove = $IULA->remove("users", " `id` = '$id' ");
    }
}
 }



 $sotin1trang = 20;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;
$order_by = ' ORDER BY id DESC ';
$where = ' `id` > 0 ';
$name = '';
$tenweb = '';
$webme = '';
$status = '';

  $list_rechargews = " SELECT * FROM `rechargews_cat` WHERE $where $order_by LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Nạp topup    </div>
             <div class="heading-button">
            <a href="<?=BASE_URL("admin/recharge-cats/create");?>" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
            </a>
        </div>
            </div>
            
            <div class="cpanel-heading_links">
            <a href="<?=BASE_URL("admin/recharge-cats");?>">
    <i class="fas fa-home-alt"></i>
    Tất cả
</a>

        </div>
    </div>                </div>
            </div>

        <form action="<?=BASE_URL("admin/recharge-cats");?>" method="POST">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                    <th class="text-center">
                        <input type="checkbox" class="mt-1 check-all" value="">
                    </th>
                    <th>Tên	</th>
                    <th>Hình ảnh</th>
                    <th>Slug</th>
                    <th>Sắp xếp</th>
                    <th>Trạng thái</th>
                    <th>Thời Gian</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                     <?php foreach($IULA->get_list($list_rechargews) as $row) { ?>
                                    <tr>
                      <td class="text-center"><input type="checkbox" class="mt-1 check-only" name="check[]" value="<?=$row['id'];?>">
                        </td>
                        <td><?=$row['name'];?></td>
                        <td><img src="<?=$row['image'];?>" height="35px"></td>
                        <td> <?=$row['slug'];?> </td>
                        <td><?=$row['sort'];?></td>
                        <td>  <div class="custom-control custom-switch switch-module" >
                                    <input type="checkbox" class="custom-control-input Switch" data-table="rechargews_cat" data-id="<?=$row['id'];?>" data-col="status" id="customSwitch<?=$row['id'];?>"  <?=$row['status'] == '1' ? 'checked' : '';?> >
                                    <label class="custom-control-label" for="customSwitch<?=$row['id'];?>"></label>
                                </div>
                                                    </td>
                                                    
                        <td><?=$row['created_at'];?></td>
                        <td>
                            <div class="text-center">                          
                            <div class="action-buttons">
                            <a href="<?=BASE_URL("admin/recharge-cats/edit/".$row['id']);?>"><span class="my-1 my-lg-0 btn btn-sm_table btn-info">
                                        <i class="fas fa-edit"></i> Sửa
                                    </span></a>
                                 <button style="color:white;" onclick="RemoveRow('<?=$row['id'];?>', '<?=$row['name'];?>')"
                                                        class="my-1 my-lg-0 btn btn-sm_table btn-danger"
                                                        type="button">
                                                        <i
                                                class="fas fa-trash-alt"></i><span class=""></span>
                                            </button>
                            </div>
                            </div>
                        </td>
                    </tr>
                             <?php }?>        
                                </tbody>
            </table>
        </div>
        <div class="row align-items-center justify-content-between mt-3">
            <div class="col-sm-6 mb-2 mb-sm-0">
                <div class="form-m1">
                    <div class="form">
                        <div class="row row5 rowmb3 justify-content-center justify-content-sm-start">
                            <div class="col-5 col-sm-6 col-md-5 col-lg-4 col-xl-3">
                                <select name="action" class="form-control">
                                    <option value="" selected="selected">Hành động(nguy hiểm)</option>
                                    <option value="delete">Xoá đã chọn</option>
                                </select>
                            </div>
                            <div class="col-4 col">
                                <button class="btn btn-primary btn-small" type="submit">
                                    <i class="fas fa-check-circle mr-1"></i>Thực hiện
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="section-pagination">
                    <ul class="pagination" role="navigation">
         <?php
                                $total = $IULA->num_rows(" SELECT * FROM `rechargews_cat` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/recharge-cats"), $from, $total, $sotin1trang) . '</center>';}?>                                        
 
            </ul>

                </div>
            </div>
        </div>
        </form>
    </div>



    <script>
      $(document).ready(function () {
            $(".Switch").on('click', function () {
               var isChecked = $(this).prop('checked'); 
                $.ajax({
                    url: "<?=BASE_URL('backend/recharge/controllers/updateToggle.php');?>",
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
        message: "Bạn có chắc chắn muốn xóa  " + name + " không ?",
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
        url: "<?=BASE_URL('backend/recharge/controllers/removedanhmuc.php');?>",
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
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="deleteForm" action="" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Delete User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div id="deleteMes" class="modal-body">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close
                        </button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <input type="hidden" name="_method" value="delete"/>
                </form>
            </div>
        </div>
    </div>
    <!-- End Delete form-->
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>
