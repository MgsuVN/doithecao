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
     $user =  $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ");
     if($user['admin'] ==  0)
     { 
       $isRemove = $IULA->remove("users", " `id` = '$id' ");
      }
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
$username = '';
$name = '';
$email = '';
$phone = '';
$status = '';
$admin= '';
$money = '';
$ip = '';
$id = '';
$group = '';
$total_money = '';
if(!empty($_GET['id']))
{
    $id = xss($_GET['id']);
   $where .= " AND `id` = '$id'";
}
if(!empty($_GET['group']))
{
    $group = xss($_GET['group']);
   $where .= " AND `nhom_ck` = '$group'";
}

if(!empty($_GET['username']))
{
    $username = xss($_GET['username']);
  
        $where .= " AND `username` = '$username'";
    }


if(!empty($_GET['email']))
{
    $email = xss($_GET['email']);
  
        $where .= " AND `email` = '$email'";
    }
   
if(!empty($_GET['phone']))
{
    $phone = xss($_GET['phone']);
  
        $where .= " AND `phone` = '$phone'";
    }
if(!empty($_GET['name']))
{
    $name = xss($_GET['name']);
  
        $where .= " AND `phone` = '$phone'";
    }
if(!empty($_GET['ip']))
{
    $ip = xss($_GET['ip']);
  
        $where .= " AND `ip` = '$ip'";
    }  
    
// 0 là hoạt động
if(!empty($_GET['status']))
{
    $status = xss($_GET['status']);
    $where .= " AND `status` = '$status'";
    }     
    
// 1 là admin
  if(!empty($_GET['admin']))
{
       $admin = xss($_GET['admin']);
    $where .= " AND `admin` = $admin";
}
    
if(!empty($_GET['money'])){
    $money = xss($_GET['money']);
    if($money == 1){
        $order_by = ' ORDER BY `money` ASC ';
    }else if($money == 2){
        $order_by = ' ORDER BY `money` DESC ';
    }
} 
if(!empty($_GET['total_money'])){
    $total_money = xss($_GET['total_money']);
    if($total_money == 1){
        $order_by = ' ORDER BY `total_money` ASC ';
        $sodutong = 'Tăng dần';
    }else if($total_money == 2){
        $order_by = ' ORDER BY `total_money` DESC ';
       
          $sodutong = 'Giảm dần';
    }
    
}    
  $list_users = " SELECT * FROM `users` WHERE $where $order_by LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Thành viên | Danh sách        </div>
            </div>
            <div class="cpanel-heading_links">
            <a href="<?=BASE_URL("admin/users/list");?>">
    <i class="fas fa-home-alt"></i>
    Tất cả
</a>
 <?php
  require_once(__DIR__."/../../../backend/users/views/heading_links.php");
    ?>

        </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
                <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL("admin/users/list");?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$id;?>" name="id" placeholder="order.id">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$username;?>" name="username" placeholder="Tên đăng nhập">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$name;?>" name="name" placeholder="Tên">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$email;?>" name="email" placeholder="Email">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$phone;?>" name="phone" placeholder="Sđt">
</div>
<div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$ip;?>" name="ip" placeholder="Địa chỉ ip">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <select name="group" class="form-control">
                    <option value=""
                     selected="selected" >-- Nhóm --</option>

                                                <option <?=$group == 'nhom_ck_1' ? 'selected' : '';?> value="nhom_ck_1"
                            ><?=$IULA->site('ten_nhom_ck_1');?> </option>
                                    <option <?=$group == 'nhom_ck_2' ? 'selected' : '';?> value="nhom_ck_2"
                            ><?=$IULA->site('ten_nhom_ck_2');?> </option>
                                    <option <?=$group == 'nhom_ck_3' ? 'selected' : '';?> value="nhom_ck_3"
                            ><?=$IULA->site('ten_nhom_ck_3');?> </option>
                            <option <?=$group == 'nhom_ck_4' ? 'selected' : '';?> value="nhom_ck_4"
                            ><?=$IULA->site('ten_nhom_ck_4');?> </option>
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <select name="status" class="form-control">
                    <option value=""
                     selected="selected" >-- Trạng thái --</option>

                            <option <?=$status == 1 ? 'selected' : '';?> value="1"
                            >Đang khóa</option>
                                    <option <?=$status == '0' ? 'selected' : '';?>  value="0"
                            >Hoạt động </option>
                                        </select>
</div>
 <div class="col-lg col-md-3 col-6">
    <select name="money" class="form-control">
                    <option value=""
                     selected="selected" >-- Số dư --</option>

                            <option <?=$money == 1 ? 'selected' : '';?> value="1"
                            >Tăng Dần</option>
                                    <option <?=$money == 2 ? 'selected' : '';?>  value="2"
                            >Giảm Dần </option>
                                        </select>
</div>
                                            
                         <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                        <span class="fal fa-search"></span>
                        Tìm kiếm
                    </button>
                                        <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL("admin/users/list");?>">
                        <i class="fa fa-trash"></i>
                        Bỏ lọc
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

        <form action="<?=BASE_URL("admin/users/list");?>" method="POST">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                    <th class="text-center">
                        <input type="checkbox" class="mt-1 check-all" value="">
                    </th>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                    <th>SDT</th>
                    <th>Số dư</th>
                    <th>Online</th>
                    <th>Nhóm</th>
                    <th>2FA</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th class="text-center">Thao tác</th>
                </tr>
                </thead>
                <tbody>
                     <?php foreach($IULA->get_list($list_users) as $row) { ?>
                                    <tr>
                      <td class="text-center"><input type="checkbox" class="mt-1 check-only" name="check[]" value="<?=$row['id'];?>">
                        </td>
                        <td><?=$row['id'];?></td>
                        <td><?=$row['name'];?> </td>
                        <td><i class="ace-icon fa fa-user bigger-130"></i><strong><?=$row['username'];?></strong></td>
                        <td><i class="ace-icon fa fa-envelope bigger-130"></i> <?=$row['email'];?> <?=$row['verify_email'] == 1 ? '<span class="text-success"><i class="ace-icon fa fa-check-circle"></i></span>'   :  '<span class="text-danger"><i class="ace-icon fa fa-times-circle"></i></span>' ;?> </td>
                        <td> <?=$row['phone'];?></td>
                        <td><span class="text-dark" style="display:block"><strong><?=format_cash($row['money']);?> VND</strong></span></td>
                          <td><?=timeAgo($row['time_session']);?></td> 
                        <td><?=getUserGroup($row['id'], $IULA);?></td>
                        <td><?=$row['twofactor'];?></td>
                        <td>  <div class="custom-control custom-switch switch-module" >
                                    <input type="checkbox" class="custom-control-input Switch" data-table="users" data-id="<?=$row['id'];?>" data-col="status" id="customSwitch<?=$row['id'];?>"  <?=$row['status'] == '0' ? 'checked' : '';?> >
                                    <label class="custom-control-label" for="customSwitch<?=$row['id'];?>"></label>
                                </div>
                                                    </td>
                        <td><?=$row['created_at'];?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="#"
                                   title="Đặt lại tài khoản, mở khóa tài khoản, spam..."> <span class="my-1 my-lg-0 btn btn-sm_table btn-warning"><i
                                            class="fa fa-sync-alt"></i></span></a>
                                <a href="<?=BASE_URL("admin/users/edit");?>/<?=$row['id'];?>"
                                   title="Sửa"> <span class="my-1 my-lg-0 btn btn-sm_table btn-info"><i class="fas fa-edit"></i></span></a>
                                           <button style="color:white;" onclick="RemoveRow('<?=$row['id'];?>', '<?=$row['name'];?>')"
                                                        class="my-1 my-lg-0 btn btn-sm_table btn-danger"
                                                        type="button">
                                                        <i
                                                class="fas fa-trash-alt"></i><span class=""></span>
                                            </button>
                                                
                                    <a href="<?=BASE_URL("admin/users/login-user");?>/<?=$row['id'];?>"
                                       title="Đăng nhập vào tài khoản thành viên"><span
                                            class="my-1 my-lg-0 btn btn-sm_table btn-warning"><i
                                                class="fa fa-sign-in "></i></span></a>
                                    <a href="<?=BASE_URL("admin/wallets/".$row['id']."/edit");?>"
                                       title="Nạp rút tiền"> <span
                                            class="my-1 my-lg-0 btn btn-sm_table btn-success"><i
                                                class="fas fa-dollar-sign"></i> Nạp rút</span></a>
                                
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
                                $total = $IULA->num_rows(" SELECT * FROM `users` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/users/list?id=$id&username=$username&name=$name&email=$email&phone=$phone&ip=$ip&group=$group&status=$status&money=$money&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
 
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
                    url: "<?=BASE_URL('backend/users/controllers/updateToggle.php');?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        action: 'updateToggle',
                        table: $(this).attr('data-table'),
                        col: $(this).attr('data-col'),
                        id: $(this).attr('data-id'),
                        status: isChecked ? 0 : 1, 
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
        message: "Bạn có chắc chắn muốn xóa thành viên " + name + " không ?",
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
        url: "<?=BASE_URL('backend/users/controllers/removeUser.php');?>",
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
