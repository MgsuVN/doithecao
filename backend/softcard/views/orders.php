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
       $isRemove = $IULA->remove("softcards_orders", " `id` = '$id' ");
    }
   }
  }


$sotin1trang = 20 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;



$where = " `id` > 1  ";
$status = '';
$user_id = '';
$service_code = '';
$value = '';
$order_code = '';
$serial_or_code = '';
$to_date = '';
$from_date = '';
if(!empty($_GET['user_id']))
{
    $user_id = xss($_GET['user_id']);
   $where .= " AND `user_id` = '$id'";
}

if(!empty($_GET['service_code']))
{
        $service_code = xss($_GET['service_code']);
        $where .= " AND `service_code` = '$service_code'";
 }
 if(!empty($_GET['order_code']))
{
        $order_code = xss($_GET['order_code']);
        $where .= " AND `order_code` = '$order_code'";
 }
if(!empty($_GET['status']))
{
    $status = xss($_GET['status']);
    
    $where .= " AND `status` = '$status'";
    }
if(!empty($_GET['value']))
{
    $value = xss($_GET['value']);
    
    $where .= " AND `value` = '$value'";
    }   

 if(isset($_GET['serial_or_code']))
  {  
   $serial_or_code  =  xss($_GET['serial_or_code']) ;
   $order_code = $IULA->get_row("SELECT * FROM `softcard_purchased` WHERE `serial` =  $serial_or_code or `code` =  $serial_or_code ");
   if($order_code)
   {
    $order_code = $order_code['order_code']   ;
    $where .= " AND `order_code` = '$order_code'";   
   }
   else 
  {
    $where .= " AND `order_code` = '0'";   
  }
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

 if(isset($_POST['submit']) && is_numeric($_POST['id_softcard']))
  {  
   require_once(__DIR__."/../../../backend/softcard/controllers/softcard.php");    
  }



$list_softcards_orders= " SELECT * FROM `softcards_orders` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  $menhgia = $IULA->get_row("SELECT SUM(`value`) FROM `softcards_orders` WHERE $where ")['SUM(`value`)'];
  $soluong = $IULA->get_row("SELECT SUM(`qty`) FROM `softcards_orders` WHERE $where ")['SUM(`qty`)'];
  $thanhtien = $IULA->get_row("SELECT SUM(`total_price`) FROM `softcards_orders` WHERE $where ")['SUM(`total_price`)'];  
$thanhtienncc = $IULA->get_row("SELECT SUM(`provider_total_price`) FROM `softcards_orders` WHERE $where ")['SUM(`provider_total_price`)'];  
$profit = $IULA->get_row("SELECT SUM(`profit`) FROM `softcards_orders` WHERE $where ")['SUM(`profit`)'];  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Đơn bán thẻ
        </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/softcard/views/heading_links.php");
                ?>
        </div>
    </div>                </div>
            </div>
            
    <div class="modal fade modal-module" id="SoftcardModal">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div id="SoftcardAjaxContent"></div>
            </div>
        </div>
    </div>

    <div class="cpanel-wrap">
                <div class="row">
            <div class="col-md-2">
                <div class="mb-2">
                    <div class="form-m1 form-m1_filter">
                        <form action="<?=BASE_URL('admin/softcard/orders');?>" name="formSearch" method="GET">
                            <div class="row row5 rowmb3">
                                <div class="col-md-6 col-12">
                                    <input class="form-control" name="serial_or_code" value="<?=$serial_or_code;?>" 
                                           placeholder="Seri,mã thẻ">
                                </div>
                                <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0 ">
                                    <button class="btn btn-warning btn-small m-1 my-md-0" type="submit" name="submit"
                                            value="filter">
                                        <span class="fal fa-search"></span>
                                        Tìm thẻ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-10">
                                    <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL('admin/softcard/orders');?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$order_code;?>" name="order_code" placeholder="Hóa đơn">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng">
</div>

                                              <div class="col-lg col-md-3 col-6">
    <select name="service_code" class="form-control">
                    <option value=""
                     selected="selected" >-- Mã dịch vụ --</option>
                                                   <option <?=$service_code == 'Viettel' ? 'selected' : '';?> value="Viettel"
                            >Viettel</option>
                                    <option <?=$service_code == 'Vina' ? 'selected' : '';?> value="Vina"
                            >Vina</option>
                                    <option <?=$service_code == 'Mobi' ? 'selected' : '';?> value="Mobi"
                            >Mobi</option>
                                    <option <?=$service_code == 'Vnmobile' ? 'selected' : '';?> value="Vnmobile"
                            >Vnmobile</option>
                                    <option <?=$service_code == 'Garena' ? 'selected' : '';?> value="Garena"
                            >Garena</option>
                                    <option <?=$service_code == 'Appota' ? 'selected' : '';?> value="Appota"
                            >Appota</option>
                                    <option <?=$service_code == 'Zing' ? 'selected' : '';?> value="Zing"
                            >Zing</option>
                                    <option <?=$service_code == 'Vcoin' ? 'selected' : '';?>value="Vcoin"
                            >Vcoin</option>
                                    <option <?=$service_code == 'Gate' ? 'selected' : '';?> value="Gate"
                            >Gate</option>
                                    <option <?=$service_code == 'Carot' ? 'selected' : '';?> value="Carot"
                            >Carot</option>
                                    <option <?=$service_code == 'Funcard' ? 'selected' : '';?>  value="Funcard"
                            >Funcard</option>
                                    <option <?=$service_code == 'Kis' ? 'selected' : '';?> value="Kis"
                            >Kis</option>
                                    <option <?=$service_code == 'Scoin' ? 'selected' : '';?> value="Scoin"
                            >Scoin</option>
                                    <option <?=$service_code == 'Gosu' ? 'selected' : '';?> value="Gosu"
                            >Gosu</option>
                                    <option <?=$service_code == 'Kul' ? 'selected' : '';?> value="Kul"
                            >Kul</option>
                                    <option  <?=$service_code == 'Oncash' ? 'selected' : '';?> value="Oncash"
                            >Oncash</option>
                                    <option <?=$service_code == 'Sohacoin' ? 'selected' : '';?> value="Sohacoin"
                            >Sohacoin</option>
                                    <option <?=$service_code == 'Vega' ? 'selected' : '';?> value="Vega"
                            >Vega</option>
                                    <option <?=$service_code == 'BITVN' ? 'selected' : '';?> value="BITVN"
                            >BITVN</option>
                                                </select>
</div>
                                        
                                            <div class="col-lg col-md-3 col-6">
    <select name="value" class="form-control">
                    <option value=""
                     selected="selected" >-- Mệnh giá --</option>
                                                      <option <?=$value == '10000' ? 'selected' : '';?> value="10000"
                            >10.000đ</option>
                                    <option <?=$value == '20000' ? 'selected' : '';?>   value="20000"
                            >20.000đ</option>
                                    <option  <?=$value == '30000' ? 'selected' : '';?>  value="30000"
                            >30.000đ</option>
                                    <option <?=$value == '50000' ? 'selected' : '';?>  value="50000"
                            >50.000đ</option>
                                    <option <?=$value == '100000' ? 'selected' : '';?>  value="100000"
                            >100.000đ</option>
                                    <option <?=$value == '200000' ? 'selected' : '';?>  value="200000"
                            >200.000đ</option>
                                    <option <?=$value == '300000' ? 'selected' : '';?>  value="300000"
                            >300.000đ</option>
                                    <option <?=$value == '500000' ? 'selected' : '';?>   value="500000"
                            >500.000đ</option>
                                    <option <?=$value == '1000000' ? 'selected' : '';?>  value="1000000"
                            >1.000.000đ</option>
                                    <option <?=$value == '2000000' ? 'selected' : '';?>  value="2000000"
                            >2.000.000đ</option>
                                    <option <?=$value == '3000000' ? 'selected' : '';?>  value="3000000"
                            >3.000.000đ</option>
                                    <option  <?=$value == '5000000' ? 'selected' : '';?>  value="5000000"
                            >5.000.000đ</option>
                                                </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <select name="provider" class="form-control">
                    <option value=""
                     selected="selected" >-- Nhà cung cấp --</option>

                                                <option value=""
                            > <?=$_ENV['LINK_WEB_ME'];?> </option>
                                  
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <select name="status" class="form-control">
                    <option value=""
                     selected="selected" >-- Trạng thái --</option>
                               <option<?=$status == 'completed' ? 'selected' : '';?> value="completed"
                            >Hoàn thành</option>
                                    <option <?=$status == 'pending' ? 'selected' : '';?> value="pending"
                            >Chờ xử lý</option>
                                    <option <?=$status == 'canceled' ? 'selected' : '';?> value="canceled"
                            >Đã hủy</option>
                                    <option <?=$status == 'none' ? 'selected' : '';?> value="none"
                            >Đang tạo</option>
                                        </select>
</div>
<div class="col-lg col-md-3 col-6">
    <div class="position-relative z-index-2">
        <input class="form-control" value="<?=$from_date;?>" name="from_date" type="date">
        <div class="icon-ios"></div>
    </div>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <div class="position-relative z-index-2">
        <input class="form-control" value="<?=$to_date;?>" name="to_date" type="date">
        <div class="icon-ios"></div>
    </div>
</div>
                                                    <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                        <span class="fal fa-search"></span>
                        Tìm kiếm
                    </button>
                           <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/softcard/orders');?>">
                        <i class="fa fa-trash"></i>
                        Bỏ lọc
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

                            </div>
        </div>
        <form action="<?=BASE_URL('admin/softcard/orders');?>" method="POST">
            <div class="table-responsive">
                <table class="table table-bordered table-module-white" id="table-rowspan">
                    <thead>
                    <tr>
                        <th class="text-center">
                            <input type="checkbox" class="mt-1 check-all" value="">
                        </th>
                        <th>Mã</th>
                        <th>Hóa đơn</th>
                        <th>Sản phẩm</th>
                        <th>Mã SP</th>
                        <th>Mệnh giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Tiền TT NCC</th>
                        <th>Tiền Lãi</th>
                        <th>NCC</th>
                        <th>Trạng thái</th>
                        <th>Khách hàng</th>
                        <th>Mã KH</th>
                        <th>Hình thức</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                    </thead>
                    <tbody>
                            <?php foreach($IULA->get_list($list_softcards_orders) as $card) { ?>
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" class="mt-1 check-only" name="check[]"
                                           value="<?=$card['id'];?>">
                                </td>
                                <td><?=$card['id'];?></td>
                                <td class="dong"><?=$card['order_code'];?></td>
                                <td>
                                   <?=$card['name'];?>
                                </td>
                                <td><?=$card['service_code'];?> </td>
                                <td><?=format_cash($card['value']);?></td>
                                <td><?=$card['qty'];?> </td>
                                <td><?=format_cash($card['total_price']);?>đ</td>
                                <td><?=format_cash($card['provider_total_price'])?? '0';?>đ</td>
                                 <td><?=format_cash($card['profit'])?? '0';?>đ</td>
                                <td> <?=$_ENV['LINK_WEB_ME'];?> </td>
                                <td><?=status_order($card['status']);?>
                                </td>
                                <td><?=getUserInfoShort($card['user_id'],$IULA);?></td>
                                <td><?=$card['user_id'];?> </td>
                                <td><?=$card['method'];?></td>
                                <td><?=$card['created_at'];?></td>
                                <td>
                                    <div class="action-buttons text-center">
                                                                <span class="btn btn-info edit-softcard-btn btn-sm"
                                                                      data-id="<?=$card['id'];?>"><span><i
                                                                                class="fas fa-cogs"></i> Chi tiết</span></span>
                                    </div>
                                </td>
                            </tr>
                              <?php }?>
                                 
                                                                </tbody>
                                            <tfoot>
                        <tr>
                            <td colspan="5">
                                <div class="float-right">
                                        Thành tiền:
                                        <strong><th><?= format_cash($menhgia)?> đ</th></strong> 
                                        <strong><th><?= format_cash($soluong)  ?>Thẻ </th></strong>   
                                        <strong><th><?=  format_cash($thanhtien)  ?> đ</th></strong>   
                                         <strong><th><?=  format_cash($thanhtienncc)  ?> đ</th></strong>   
                                          <strong><th><?=  format_cash($profit)  ?> đ</th></strong>   
                                           <th colspan="7"></th>
                                        </div>
                            </td>
                        </tr>
                        </tfoot>
                                    </table>
            </div>
            <div class="row align-items-center justify-content-between mt-3">
                <div class="col-sm-6 mb-2 mb-sm-0">
                    <div class="form-m1">
                        <div class="form">
                            <div class="row row5 rowmb3 justify-content-center justify-content-sm-start">
                                <div class="col-5 col-sm-6 col-md-5 col-lg-4 col-xl-3">
                                    <select name="action" class="form-control" required>
                                        <option value="">-- Chọn thao tác --</option>
                                        <option value="delete">Xóa</option>
                                    </select>
                                </div>
                                <div class="col-4 col">
                                    <input name="module" value="softcardorder" type="hidden">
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
                                $total = $IULA->num_rows(" SELECT * FROM `softcards_orders` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/softcard/orders?order_code=$order_code&user_id=$user_id&service_code=$service_code&value=$value&provider=&status=$status&from_date=$from_date&to_date=$to_date&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
            </ul>

                    </div>
                </div>
            </div>
        </form>
    </div>
        </div>
         <script>
        const handleRowspan = function () {
            let prevCell;
            let prevCellVal = '';
            let prevCellButton = '';
            let rowSpan = 1;

            // Gắn thêm id table-rowspan vào table
            $("#table-rowspan tbody tr").each(function () {
                let row = $(this);
                let firstCell = row.find('td.dong') // Lấy ra td có class dong;
                let firstCellButton = row.find('td.dong-button') // Lấy ra td có class dong-button (phụ thuộc với class dòng);
                let firstCellVal = firstCell.text();

                if (firstCellVal === prevCellVal) {
                    rowSpan++;
                    if (prevCell) {
                        prevCell.attr("rowspan", rowSpan) // Gán số lượng rowspan vào td tạm class dong;
                        firstCell.remove() // Xóa bỏ html của td class dong được khai báo ban đầu;

                        prevCellButton.attr("rowspan", rowSpan) // Gán số lượng rowspan vào td tạm class dong-button;
                        firstCellButton.remove() // Xóa bỏ html của td class dong-button được khai báo ban đầu;
                    }
                } else {
                    prevCell = firstCell // Gán td dong được khai báo mặc định bên html;
                    prevCellVal = firstCellVal // Gán value của td dong vào biến tạm, dùng để so sánh giá trị;
                    prevCellButton = firstCellButton // Gán td dong-button được khai báo mặc định bên html;
                    rowSpan = 1;
                }
            });
        }

        $(function () {
            handleRowspan();
        })
    </script>
     <script>
        $(document).ready(function () {
            $(".edit-softcard-btn").click(function () {
                var id = $(this).attr('data-id');
                $.get("<?=BASE_URL("admin/softcard/ajax");?>/" + id, function (data) {
                    $("#SoftcardAjaxContent").html(data);
                });
                $("#SoftcardModal").modal();
                return false;
            });
        });
    </script>     
        
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>