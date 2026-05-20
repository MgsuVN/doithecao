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
$user_id_nap = '';
$seri_the = '';
$user_id = '';
if(!empty($_GET['user_id']))
{
    $user_id = xss($_GET['user_id']);
   $where .= " AND `user_id` = '$user_id'";
}
if(!empty($_GET['user_id_nap']))
{
    $user_id_nap = xss($_GET['user_id_nap']);
   $where .= " AND `user_id_nap` = '$user_id_nap'";
}
if(!empty($_GET['seri_the']))
{
    $seri_the= xss($_GET['seri_the']);
   $where .= " AND `seri_the` = '$seri_the'";
}

$list_affiliates= " SELECT * FROM `affiliates` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
         Lịch sử hoa hồng 
       </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/affiliate/views/heading_links.php");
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
        <form action="<?=BASE_URL('admin/affiliates/list');?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id_nap;?>" name="user_id_nap" placeholder="Mã khách hàng nạp thẻ">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng nhận">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$seri_the;?>" name="seri_the" placeholder="Seri">
</div>

 
                     <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                        <span class="fal fa-search"></span>
                        Tìm kiếm
                    </button>
                    <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/affiliates/list');?>">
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
                   <th>Mã giới thiệu</th>
                    <th>Mã đơn hàng</th>
                    <th>Doanh thu</th>
                    <th>Huê hồng</th>
                    <th>Người nhận</th>
                    <th>Người Nạp</th>
                    <th>Mô-đun</th>
                    <th>Ngày tạo</th>
                    </tr>
                    </thead>
                    <tbody>
                       <?php foreach($IULA->get_list($list_affiliates) as $affiliates) { ?>  
                    <tr>
                    <td><?=$affiliates['ref_id'];?></td>
                    <td><?=$affiliates['order_code'];?></td>
                    <td><?=format_cash($affiliates['order_price']);?>đ</td>
                     <td><?=format_cash($affiliates['amount']);?>đ</td>
                     <td><?=getUserInfoShort($affiliates['user_id'],$IULA);?></td>
                     <td><?=getUserInfoShort($affiliates['user_id_nap'],$IULA);?></td>
                     <td><?=$affiliates['module'];?></td>
                    <td><?=$affiliates['created_at'];?></td>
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
                                $total = $IULA->num_rows(" SELECT * FROM `affiliates` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/affiliates/list?user_id_nap=$user_id_nap&user_id=$user_id&seri_the=$seri_the&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
            </ul>

                    </div>
                </div>
            </div>
    </div>
        </div>
   
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>