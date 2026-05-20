<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");

      
 $sotin1trang = 10;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;

$where = ' `id` > 0 ';
$value = '';
$method = '';
$fromdate = '';
$todate = '';
$telco = '';
$post_value = '';
$status = '';
$user_id = '';
if(!empty($_GET['user_id']))
{
    $user_id = xss($_GET['id']);
   $where .= " AND `user_id` = '$user_id'";
}

if(!empty($_GET['telco']))
{
    $telco = xss($_GET['telco']);
  
        $where .= " AND `telco` = '$telco'";
    }
    
if(!empty($_GET['method']))
{
    $method = xss($_GET['method']);
  
        $where .= " AND `method` = '$method'";
    }

if(!empty($_GET['value']))
{
    $post_value = xss($_GET['value']);
  
        $where .= " AND `post_value` = '$post_value'";
    }
    

if(!empty($_GET['status']))
{
    $status = xss($_GET['status']);
    $where .= " AND `status` = '$status'";
 }


if(!empty($_GET['fromdate']))
{
    $fromdate = xss($_GET['fromdate']);
  
        $where .= " AND `created_at` >= '$fromdate'";
}  
if(!empty($_GET['todate']))
{
    $todate = xss($_GET['todate']);
  
        $where .= " AND `created_at` <= '$todate'";
}  
  $danhsachthe= " SELECT * FROM `chargings` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  $tongkhai = $IULA->get_row("SELECT SUM(`post_value`) FROM `chargings` WHERE $where ")['SUM(`post_value`)'];
  $tongthuc = $IULA->get_row("SELECT SUM(`real_value`) FROM `chargings` WHERE $where ")['SUM(`real_value`)'];
  $tongkhachnhan = $IULA->get_row("SELECT SUM(`amount`) FROM `chargings` WHERE $where ")['SUM(`amount`)'];
  $tongprovider_amount = $IULA->get_row("SELECT SUM(`provider_amount`) FROM `chargings` WHERE $where ")['SUM(`provider_amount`)'];
  $tonglai = $IULA->get_row("SELECT SUM(`profit`) FROM `chargings` WHERE $where ")['SUM(`profit`)'];
  $now = date("Y-m-d");
?>

  <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Thống kê đổi thẻ        </div>
            </div>
    </div>                </div>
            </div>
            
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                                <div class="card table-responsive">

                    <div class="card-header" style="border-bottom: 0">
                        <div class="card-tools " style="float: left;position: relative;right: 0px;left: 0px;">
                            <div class="input-group input-group-sm dataTables_filter" style="">
                                <form action="" name="formSearch" method="GET" >
                                    <div class="input-group">
                                        <select name="telco" class="form-control" style="">
                                            <option value="" >Loại thẻ</option>
                                                                                              <option <?=$telco == 'GARENA' ? 'selected' : '';?> value="GARENA" >GARENA</option>
                                                                                            <option <?=$telco == 'GATE' ? 'selected' : '';?>  value="GATE" >GATE</option>
                                                                                            <option <?=$telco == 'MOBIFONE' ? 'selected' : '';?>  value="MOBIFONE" >MOBIFONE</option>
                                                                                            <option  <?=$telco == 'VCOIN' ? 'selected' : '';?> value="VCOIN" >VCOIN</option>
                                                                                            <option <?=$telco == 'VIETTEL' ? 'selected' : '';?>  value="VIETTEL" >VIETTEL</option>
                                                                                            <option <?=$telco == 'VINAPHONE' ? 'selected' : '';?>  value="VINAPHONE" >VINAPHONE</option>
                                                                                            <option <?=$telco == 'VNMOBI' ? 'selected' : '';?>  value="VNMOBI" >VNMOBI</option>
                                                                                            <option <?=$telco == 'ZING' ? 'selected' : '';?>  value="ZING" >ZING</option>
                                                                                                                                        </select>

                                        <select name="value" class="form-control" style="">

                                            <option value=""  selected="selected" >Mệnh giá</option>
                                            <option value="10000" <?=$value == '10000' ? 'selected' : '';?> >10.000đ</option>
                                            <option value="20000" <?=$value == '20000' ? 'selected' : '';?>>20.000đ</option>
                                            <option value="30000" <?=$value == '30000' ? 'selected' : '';?>>30.000đ</option>
                                            <option value="50000" <?=$value == '50000' ? 'selected' : '';?>>50.000đ</option>
                                            <option value="100000" <?=$value == '100000' ? 'selected' : '';?>>100.000đ</option>
                                            <option value="200000" <?=$value == '200000' ? 'selected' : '';?>>200.000đ</option>
                                            <option value="300000" <?=$value == '300000' ? 'selected' : '';?>>300.000đ</option>
                                            <option value="500000" <?=$value == '500000' ? 'selected' : '';?>>500.000đ</option>
                                            <option value="1000000" <?=$value == '1000000' ? 'selected' : '';?>>1.000.000đ</option>
                                            <option value="2000000" <?=$value == '2000000' ? 'selected' : '';?>>2.000.000đ</option>
                                            <option value="3000000" <?=$value == '3000000' ? 'selected' : '';?>>3.000.000đ</option>
                                            <option value="5000000" <?=$value == '5000000' ? 'selected' : '';?>>5.000.000đ</option>

                                        </select>

                                        <select name="status" class="form-control" style="">
                                            <option value="" >Tất cả</option>
                                            <option value="1" <?=$status == 1 ? 'selected' : '';?>>Thẻ đúng</option>
                                            <option value="2" <?=$status == 2 ? 'selected' : '';?>>Sai mệnh giá</option>
                                            <option value="3" <?=$status == 3 ? 'selected' : '';?>>Thẻ lỗi</option>
                                            <option value="99" <?=$status == 99 ? 'selected' : '';?>>Thẻ chờ</option>
                                            <option value="4" <?=$status == 4 ? 'selected' : '';?> >Bảo trì</option>
                                        </select>

                                        <select name="method" class="form-control" style="">
                                            <option value=""  selected="selected" >Kiểu gửi</option>
                                            <option value="API" <?=$method == 'API' ? 'selected' : '';?>>API</option>
                                              <option value="WEB" <?=$method == 'WEB' ? 'selected' : '';?>>WEB</option>
                                        </select>
                                         <input class="form-control" value="<?= !empty($_GET['fromdate']) ? $_GET['fromdate'] : "$now" ?>" name="fromdate" id="datepicker"> 
                                      <input class="form-control" value="<?= !empty($_GET['todate']) ? $_GET['todate'] : "$now" ?>" name="todate" id="datepicker2">
                                        <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng">
                                        <div class="input-group-append">
                                         <button type="submit" name="submit" value="filter" class="btn btn-warning"><i class="fa fa-search"></i> Lọc</button>
                                  </div>   </div>
                                </form>
                            </div>
                        </div>
                    </div>
        <br>
                    <div class="card-body" style="padding-top: 0;">
                        <div class="row table-responsive"><div class="col-sm-12">
                                <table class="table table-bordered table-striped ">
                                    <thead>
                                    <tr>
                                        <th>TT</th>
                                        <th>Thông tin thẻ</th>
                                        <th>Mạng</th>
                                        <th>Khách hàng</th>
                                        <th>Khai báo</th>
                                        <th>Thực</th>
                                        <th>Khách Nhận</th>
                                          <th>NCC Nhận</th>
                                          <th>Lãi</th>
                                        <th>Gửi lúc</th>
                                        <th>Duyệt lúc</th>
                                        <th>Hình thức</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($IULA->get_list($danhsachthe) as $card) { ?>
                                           <tr class="irow">

                                            <td><?=status_chargings($card['status']);?></td>
                                            <td>
                                                M:<?=$card['code'];?><br>S:<?=$card['serial'];?>
                                            </td>
                                            <td><?=$card['telco'];?> </td>
                                            <td><?=getUserInfoShort($card['user_id'],$IULA);?></td>
                                            <td><?=format_cash($card['post_value']);?></td>
                                            <td><?=format_cash($card['real_value']);?></td>
                                            <td><?=format_cash($card['amount']);?> </td>
                                            <td><?=format_cash($card['provider_amount']);?> </td>
                                            <td><?=format_cash($card['profit']);?>  </td>
                                              <td><?=$card['created_at'];?> </td>
                                            <td><strong><?=$card['updated_at'];?></strong></td>
                                            <td><?=$card['method'];?> <br><?=$card['ipaddress'];?></td>


                                        </tr>
                                               <?php }?> 
                                  </tbody>
                                    <tfoot>

                                    <tr>

                                        <th colspan="4" class="text-right">Tổng số:</th>
                                      <th><?= $page == 1 ? format_cash($tongkhai) : 0 ?> đ</th>
<th><?= format_cash($tongthuc)?> đ</th>
<th><?= format_cash($tongkhachnhan) ?> đ</th>
<th><?= format_cash($tongprovider_amount) ?> đ</th>
<th><?= format_cash($tonglai) ?>đ</th>


                                        <th colspan="3"></th>

                                    </tr>
                                    </tfoot>

                                </table>

                            </div></div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="float-right" id="dynamic-table_paginate">
                                    <ul class="pagination" role="navigation">
        
                    <?php
                                $total = $IULA->num_rows(" SELECT * FROM `chargings` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/statistic/chargings?telco=$telco&value=$value&status=$status&method=$method&fromdate=$fromdate&todate=$todate&user_id$user_id&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>
            </ul>

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Delete form -->


                    <!-- End Delete form-->


                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
        </div>
         <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
        $( function() {
            $( "#datepicker" ).datepicker({
                dateFormat: 'dd-mm-yy',
                showButtonPanel: true
            });
            $( "#datepicker2" ).datepicker({
                dateFormat: 'dd-mm-yy',
                showButtonPanel: true
            });
        } );
    </script>

<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>