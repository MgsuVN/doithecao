<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");

$sotin1trang = 20 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;


$where = ' `id` > 0 ';
$partner_id = '';
$partner_key = '';
$status = '';
$callback = '';
$user_id = '';
if(!empty($_GET['user_id']))
{
    $user_id = xss($_GET['user_id']);
   $where .= " AND `user_id` = '$user_id'";
}
if(!empty($_GET['partner_id']))
{
    $partner_id = xss($_GET['partner_id']);
   $where .= " AND `partner_id` = '$partner_id'";
}
if(!empty($_GET['partner_id']))
{
    $partner_key = xss($_GET['partner_key']);
   $where .= " AND `partner_key` = '$partner_key'";
}

if(!empty($_GET['callback']))
{
    $callback = xss($_GET['callback']);
   $where .= 'AND `callback` LIKE "%'.$callback.'%""';
}
$list_api= " SELECT * FROM `merchants` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
          Kết nối API
       </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/merchant/views/heading_links.php");
                ?>
        </div>
    </div>                </div>
            </div>
                <div class="modal fade modal-module" id="ChargingModal">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div id="CharigngAjaxContent"></div>
            </div>
        </div>
    </div>

    <div class="cpanel-wrap">
                            <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL('admin/merchants/list');?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$partner_id;?>" name="partner_id" placeholder="partner_id">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$partner_key;?>" name="partner_key" placeholder="partner_key">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$callback;?>" name="callback" placeholder="callback">
</div>
 <div class="col-lg col-md-3 col-6">
    <select name="status" class="form-control">
                    <option value=""
                     selected="selected" >-- Trạng thái --</option>

                          <option value="0"
                            >Tắt</option>
                                    <option  value="1"
                            >Bật</option>
                                        </select>
</div>

                     <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                        <span class="fal fa-search"></span>
                        Tìm kiếm
                    </button>
                    <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/merchants/list');?>">
                        <i class="fa fa-trash"></i>
                        Bỏ lọc
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Partner ID</th>
                        <th>Partner Key</th>
                        <th>Địa chỉ ví</th>
                        <th>IP</th>
                        <th>Loại</th>
                        <th>Callback</th>
                        <th>Ngày tạo</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                       <?php foreach($IULA->get_list($list_api) as $api) { ?>  
                    <tr class="irow" data-id="<?=$api['id'];?>">
                    <td><?=$api['id'];?></td>
                     <td><?=getUserInfoShort($api['user_id'],$IULA);?></td>
                     <td><?=$api['partner_id'];?></td>
                    <td><?=$api['partner_key'];?></td>
                    <td><?=getUserInfoWallet($api['user_id'],$IULA);?></td>
                    <td><?=$api['ips'];?></td>
                    <td><?=$api['module'];?></td>
                    <td><?=$api['callback'];?></td>
                    <td><?=$api['created_at'];?></td>
                   <td>
                                <div class="custom-control custom-switch switch-module">
                                    <input type="checkbox" class="custom-control-input Switch" data-table="merchants"
                                           data-id="<?=$api['id'];?>" data-col="status"
                                           id="customSwitch<?=$api['id'];?>"
                                            <?=$api['status'] == '1' ? 'checked' : '';?> >
                                    <label class="custom-control-label" for="customSwitch<?=$api['id'];?>"></label>
                                </div>
                            </td>
                <td>
                                        <a href="<?=BASE_URL("admin/merchants/edit");?>/<?=$api['id'];?>"><span
                                            class="my-1 my-lg-0 btn btn-sm_table btn-info"><i
                                                class="fas fa-edit"></i> Sửa</span></a>
                                   <button style="color:white;" onclick="RemoveRow('<?=$api['id'];?>', '<?=$api['partner_id'];?>')"
                                                        class="my-1 my-lg-0 btn btn-sm_table btn-danger"
                                                        type="button">
                                                        <i
                                                class="fas fa-trash-alt"></i><span class=""></span>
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
        
                      <?php
                                $total = $IULA->num_rows(" SELECT * FROM `merchants` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/merchants/list?user_id=$user_id&partner_id=$partner_id&partner_key=$partner_key&callback=$callback&status=$status&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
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
        url: "<?=BASE_URL('backend/merchant/controllers/removeMerchant.php');?>",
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
    <script>
      $(document).ready(function () {
            $(".Switch").on('click', function () {
               var isChecked = $(this).prop('checked'); 
                $.ajax({
                    url: "<?=BASE_URL('backend/merchant/controllers/updateToggle.php');?>",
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
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>