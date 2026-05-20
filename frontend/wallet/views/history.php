<?php 

    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    
    
 $sotin1trang = 10;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;

$where = ' `user_id` = '.$getUser['id'].' ';
$type = '';
$message = '';
$order_code = '';
$to_date = '';
$from_date = '';

if(!empty($_GET['type']))
{
    $type = xss($_GET['type']);
   $where .= " AND `type` = '$type'";
}  
if(!empty($_GET['message'])){
    $message = xss($_GET['message']);
    $where .= ' AND `message` LIKE "%'.$message.'%" ';
}
if(!empty($_GET['from_date']))
{
    $from_date = xss($_GET['from_date']);
  
        $where .= " AND `created_at` >= '$from_date'";
}  
if(!empty($_GET['to_date']))
{
    $to_date = xss($_GET['to_date']);
  
        $where .= " AND `created_at` <= '$to_date'";
}  

if(!empty($_GET['order_code']))
{
    $order_code = xss($_GET['order_code']);
  
        $where .= " AND `order_code` = '$order_code'";
    }
    

?>


<style>
.icon-ios::before {
  position: absolute;
  content: "";
  background-image: url("<?=BASE_URL('assets/img/ios.webp');?>");
  background-repeat: no-repeat;
  background-size: contain;
  width: 14px; 
  height: 14px;
  color: var(--gray-700); 
  top: 50%;
  right: 0.75rem;
  transform: translateY(-50%);
  z-index: -1;
}

</style>

<div id="main" class="main">
            <div class="section-gap">
        <div class="container">
            
        <div class="description mb-3">
        <div class="title">
            Lịch sử quỹ
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="table-filter form-inner mb-2">
                <div class="form-m1">
<form action="" name="formSearch" method="GET">
    <div class="row row5 rowmb3">
                                    <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<input class="form-control" value="" name="order_code" placeholder="Hóa đơn">
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<input class="form-control" value="" name="message" placeholder="Nội dung">
</div>

                    </div>
                </div>
                       <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<select name="type" class="form-control">

  <option value="">Loại giao dịch</option>
    <option <?=$type == 'chargings' ? 'selected' : '';?> value="chargings">Đổi Thẻ</option>
  <option <?=$type == 'softcard' ? 'selected' : '';?> value="softcard">Mua Thẻ</option>
    <option <?=$type == 'transfer' ? 'selected' : '';?> value="transfer" >Chuyển Tiền</option>
    <option <?=$type == 'withdraw' ? 'selected' : '';?> value="withdraw" >Rút Tiền</option>
    <option <?=$type == 'deposit' ? 'selected' : '';?> value="deposit">Nạp Tiền</option>

</select>
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="position-relative">
    <input class="form-control" class="fa-regular fa-calendar" value="<?=$from_date;?>"  name="from_date" type="date"> <div class="icon-ios"></div>
</div>


                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="position-relative">
    <input class="form-control" value="<?=$to_date;?>"  name="to_date" type="date"><div class="icon-ios"></div>
</div>


                    </div>
                </div>
                            <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
            <button class="btn button-theme btn-primary btn-small text-nowrap m-1 my-md-0" type="submit" name="submit" value="filter">
                <span class="fas fa-search me-1"></span>
                Lọc
            </button>
            <a href="/wallet/history/vnd" class="btn button-theme btn-danger btn-small text-nowrap m-1 my-md-0">
                <i class="fa fa-trash-alt me-1"></i>
                Bỏ lọc
            </a>
        </div>
    </div>
</form>
</div>

            </div>
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module">
                <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Trước GD</th>
                    <th>Số tiền</th>
                    <th>Sau GD</th>
                    <th>Tiền Tệ</th>
                    <th>Ngày tạo</th>
                    <th>Nội dung</th>
                </tr>
                </thead>
                <tbody>
                     <?php foreach($IULA->get_list("SELECT * FROM `wallet_history` WHERE $where   ORDER BY id DESC LIMIT $from,$sotin1trang ") as $history) { ?>
                             
                      <tr>
                 <td><?=$history['order_code'];?></td>           
                 <td><?=format_cash($history['sotientruoc']);?>đ</td> 
                 <td <?=$history['type_money'] == '+' ? 'class="text-success"' :'class="text-danger"'  ;?> ><b><?=format_cash($history['sotienthaydoi']);?>đ</b></td> 
                 <td><?=format_cash($history['sotiensau']);?>đ</td> 
                 <td>VND</td> 
                  <td><?=$history['created_at'];?></td>
                  <td><?=$history['message'];?></td>
                    </tr>
                    <?php }?>
                  </tbody>
                <tfoot>
                </tfoot>
            </table>
            </div>
             <?php $total = $IULA->num_rows(" SELECT * FROM `wallet_history` WHERE $where ORDER  BY id DESC");
               if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("wallet/history/vnd?order_code=$order_code&message=$message&type=$type&from_date=$from_date&to_date=$to_date&"), $from, $total, $sotin1trang) . '</center>';}?>


        </div>
    </div>
        </div>
    </div>
</div>
<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");

?>