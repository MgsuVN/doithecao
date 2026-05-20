<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
   



$sotin1trang = 20;
if(isset($_GET['page'])){
    $page = xss(intval($_GET['page']));
}
else{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;
$where = " `id` > 0 ";
$ip = '';
$device  = '';
$id  = '';
$actionuser =  '';
if(!empty($_GET['ip'])){
    $ip = xss($_GET['ip']);
    $where .= ' AND `ip` LIKE "%'.$ip.'%" ';
}
if(!empty($_GET['device'])){
    $device = xss($_GET['device']);
    $where .= ' AND `device` LIKE "%'.$device.'%" ';
}
if(!empty($_GET['id'])){
    $id = xss($_GET['id']);
    $where .= ' AND `user_id` = "'.$id.'" ';
}
if(!empty($_GET['actionuser'])){
    $actionuser = xss($_GET['actionuser']);
    $where .= ' AND `action` LIKE "%'.$actionuser.'%" ';
}


$listDatatable = $IULA->get_list(" SELECT * FROM `logs` WHERE $where ORDER BY `id` DESC LIMIT $from,$sotin1trang ");
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Thành viên | Lịch sử hệ thống  </div>
            </div>
            <div class="cpanel-heading_links">
            <a href="<?=BASE_URL("admin/users/login-logs");?>">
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
        <form action="<?=BASE_URL("admin/users/login-logs");?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                            <div class="col-lg col-md-6 col-6">
    <input class="form-control" value="<?=$id;?>" name="id" placeholder="ID khách hàng">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$ip;?>" name="ip" placeholder="Địa chỉ ip">
</div>
   <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$device;?>" name="device" placeholder="User Agent	">
</div>
<div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$action;?>" name="actionuser" placeholder="Hành động	">
</div>
                                         
                                            
                         <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                        <span class="fal fa-search"></span>
                        Tìm kiếm
                    </button>
                                        <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL("admin/users/login-logs");?>">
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
                    <th class="text-center">
                        <input type="checkbox" class="mt-1 check-all" value="">
                    </th>
                    <th>ID</th>
                    <th>Thông tin khách</th>
                    <th>Ip</th>
                    <th>Hành động</th>
                    <th>Thời gian</th>
                    <th>User Agent</th>
                </tr>
                </thead>
                <tbody>
                      <?php foreach ($listDatatable as $row) {?>
                                    <tr>
                      <td class="text-center"><input type="checkbox" class="mt-1 check-only" name="check[]" value="<?=$row['id'];?>">
                        </td>
                        <td><?=$row['id'];?></td>
                        <td><a href="<?=base_url('admin/users/list?id='.$row['user_id']);?>"><?=getRowRealtime("users", $row['user_id'], "name");?>
                                                    [ID <?=$row['user_id'];?>]</a>   </td>
                       <td><?=$row['ip'];?></td>                             
                        <td><?=$row['action'];?></td>
                         <td><?=$row['createdate'];?></td>
                             <td><?=$row['device'];?></td>
                    </tr>
                             <?php }?>        
                                </tbody>
            </table>
        </div>
        <div class="row align-items-center justify-content-between mt-3">
            <div class="col-sm-6 mb-2 mb-sm-0">
                <div class="form-m1">
                  
                </div>
            </div>
            <div class="col-sm-6">
                <div class="section-pagination">
                    <ul class="pagination" role="navigation">
         <?php
                                $total = $IULA->num_rows(" SELECT * FROM `logs` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/users/login-logs?id=$id&ip=$ip&device=$device&actionuser=$actionuser&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
 
            </ul>

                </div>
            </div>
        </div>
    </div>


<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>
