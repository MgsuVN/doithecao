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
$order_by = 'ORDER BY id DESC ';
$keyword = '';
$type = '';

if(!empty($_GET['type']) && !empty($_GET['keyword']))
{
    $keyword = xss($_GET['keyword']);
    $type = $_GET['type'];    
    if($_GET['type'] ==  'wallet')
    {
    $where .= " AND `number_wallets` = '$keyword'";
    }
    if($_GET['type'] ==  'email')
    {
    $where .= " AND `email` = '$keyword'";
    }
    if($_GET['type'] ==  'user_id')
    {
    $where .= " AND `id` = '$keyword'";
    }
    if($_GET['type'] ==  'phone')
    {
    $where .= " AND `phone` = '$keyword'";
    }
    if($_GET['type'] ==  'desc')
    {
    $order_by = ' ORDER BY `total_money` DESC ';
    }
    if($_GET['type'] ==  'desc')
    {
    $order_by = ' ORDER BY `money` DESC ';
    }
    if($_GET['type'] ==  'asc')
    {
    $order_by = ' ORDER BY `money` ASC ';
    }
}

$list_wallet = " SELECT * FROM `users` WHERE $where $order_by LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
              Quỹ | Danh sách
     </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/wallet/views/heading_links.php");
                ?>
 </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
                <div class="mb-2">
            <div class="form-m1 form-m1_filter">
                <form action="">
                    <div class="row row5 rowmb3">
                        <div class="col-md-2 col-6">
                            <select name="type" class="form-control" style="">
                                <option value="wallet"
                                       <?=$type == 'wallet' ? 'selected' : '';?> >
                                    Theo số ví
                                </option>
                                <option value="email"
                                        <?=$type == 'email' ? 'selected' : '';?> > 
                                    Theo email
                                </option>
                                <option value="user_id"
                                      <?=$type == 'user_id' ? 'selected' : '';?> >
                                    Theo ID thành viên
                                </option>
                                <option value="phone"
                                       <?=$type == 'phone' ? 'selected' : '';?> >
                                    Theo số điện thoại
                                </option>
                                <option value="desc"
                                       <?=$type == 'desc' ? 'selected' : '';?>   >
                                    Theo số dư giảm dần
                                </option>
                                <option value="asc"
                                       <?=$type == 'asc' ? 'selected' : '';?>   >
                                    Theo số dư tăng dần
                                </option>

                            </select>
                        </div>
                        <div class="col-md-2 col-6">
                            <input type="text" name="keyword" class="form-control" placeholder="Tìm kiếm"
                                   value="<?=$keyword;?>"/>
                        </div>
                        <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0 ">
                            <button class="btn btn-primary btn-small m-1 my-md-0" type="submit">
                                <span class="fal fa-search"></span>
                                Tìm kiếm
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                    <th>Thành viên</th>
                    <th>Mã KH</th>
                    <th>Địa chỉ ví</th>
                    <th>Loại tiền tệ</th>
                    <th>Số dư</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                     <?php foreach($IULA->get_list($list_wallet) as $row) { ?>
                                    <tr>
                       <td><?=getUserInfoShort($row['id'], $IULA);?></td>
                         <td><?=$row['id'];?></td>
                        <td><?=$row['number_wallets'];?> </td>
                        <td>VND</td>
                        <td><?=format_cash($row['money']);?>đ</td>
                        <td>
                            <div class="custom-control custom-switch switch-module">
                                <input type="checkbox" class="custom-control-input Switch" data-table="wallets"
                                       data-id="<?=$row['id'];?>" data-col="status" id="customSwitch<?=$row['id'];?>"
                                        <?=$row['status_wallets'] == '0' ? 'checked' : '';?> >
                                <label class="custom-control-label" for="customSwitch<?=$row['id'];?>"></label>
                            </div>
                        </td>
                        <td><?=$row['created_at'];?></td>
                        <td>
                            <a href="<?=BASE_URL("admin/wallets/".$row['id']."/edit");?>">
                                <button type="button" class="btn btn-primary btn-sm_table">
                                    <i class=" fa fa-pencil"></i> Nạp rút
                                </button>
                            </a>
                        </td>
                    </tr>
                      <?php }?>        
                    
                   <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><strong>Tổng số dư</strong></td>
                    <td><strong><?=format_cash($IULA->get_row("SELECT SUM(`money`) FROM `users` WHERE `money` > 0 ")['SUM(`money`)']);?>đ</strong></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                 
                </tbody>
            </table>
        </div>
        <div class="row align-items-center justify-content-between mt-3">
            <div class="col-sm-6 mb-2 mb-sm-0">
            </div>
            <div class="col-sm-6">
                <div class="section-pagination float-right">
                    <ul class="pagination" role="navigation">
          <?php
                                $total = $IULA->num_rows(" SELECT * FROM `users` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/wallets/list?type=$type&keyword=$keyword&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
 
            </ul>

                </div>
            </div>
        </div>
    </div>
        </div>
        
            <script>
      $(document).ready(function () {
            $(".Switch").on('click', function () {
               var isChecked = $(this).prop('checked'); 
                $.ajax({
                    url: "<?=BASE_URL('backend/wallet/controllers/updateToggle.php');?>",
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
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>