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
$username = '';
$email = '';
$phone = '';
$telco = '';
$post_value = '';
$status = '';
$code = '';
$serial = '';
$user_id = '';
$request_id = '';
$to_date = '';
$from_date = '';
if(!empty($_GET['user_id']))
{
    $user_id = xss($_GET['user_id']);
   $where .= " AND `user_id` = '$user_id'";
}
if(!empty($_GET['request_id']))
{
    $request_id = xss($_GET['request_id']);
   $where .= " AND `request_id` = '$request_id'";
}


if(!empty($_GET['telco']))
{
    $telco = xss($_GET['telco']);
  
        $where .= " AND `telco` = '$telco'";
    }
    


if(!empty($_GET['post_value']))
{
    $post_value = xss($_GET['post_value']);
  
        $where .= " AND `post_value` = '$post_value'";
    }
    

if(!empty($_GET['status']))
{
    $status = xss($_GET['status']);
    $where .= " AND `status` = '$status'";
    }

if(!empty($_GET['code']))
{
    $code = xss($_GET['code']);
  
        $where .= " AND `code` = '$code'";
    }
    

if(!empty($_GET['serial']))
{
    $serial = xss($_GET['serial']);
  
        $where .= " AND `serial` = '$serial'";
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

 if(isset($_POST['submit']) && is_numeric($_POST['id_chargings']))
  {  
   require_once(__DIR__."/../../../backend/chargings/controllers/chargings.php");    
  }




$danhsachthe= " SELECT * FROM `chargings` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Đổi thẻ cào        </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/chargings/views/heading_links.php");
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
        <form action="<?=BASE_URL('admin/chargings/doithecao');?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                            <div class="col-lg col-md-3 col-6">
    <select name="telco" class="form-control">
                    <option value=""
                     selected="selected" >-- Loại thẻ --</option>

                                                <option <?=$telco == 'VIETTEL'  ? 'selected' : '';?>  value="VIETTEL"
                            >Viettel</option>
                                    <option <?=$telco == 'VINAPHONE'  ? 'selected' : '';?> value="VINAPHONE"
                            >Vinaphone</option>
                                    <option <?=$telco == 'MOBIFONE'  ? 'selected' : '';?> value="MOBIFONE"
                            >Mobifone</option>
                                    <option <?=$telco == 'ZING'  ? 'selected' : '';?> value="ZING"
                            >Zing</option>
                                    <option <?=$telco == 'VIETNAMOBILE'  ? 'selected' : '';?> value="VIETNAMOBILE"
                            >Vietnamobile</option>
                                    <option <?=$telco == 'GARENA'  ? 'selected' : '';?> value="GARENA"
                            >Garena</option>
                                    <option <?=$telco == 'GATE'  ? 'selected' : '';?> value="GATE"
                            >Gate</option>
                                    <option <?=$telco == 'VCOIN'  ? 'selected' : '';?> value="VCOIN"
                            >Vcoin</option>
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <select name="post_value" class="form-control">
                    <option value=""
                     selected="selected" >-- Mệnh giá --</option>

                                                <option <?=$post_value == 10000  ? 'selected' : '';?> value="10000"
                            >10.000đ</option>
                                    <option <?=$post_value == 20000  ? 'selected' : '';?> value="20000"
                            >20.000đ</option>
                                    <option <?=$post_value == 30000  ? 'selected' : '';?> value="30000"
                            >30.000đ</option>
                                    <option <?=$post_value == 50000  ? 'selected' : '';?> value="50000"
                            >50.000đ</option>
                                    <option <?=$post_value == 100000  ? 'selected' : '';?> value="100000"
                            >100.000đ</option>
                                    <option <?=$post_value == 200000  ? 'selected' : '';?> value="200000"
                            >200.000đ</option>
                                    <option <?=$post_value == 500000  ? 'selected' : '';?> value="500000"
                            >500.000đ</option>
                                    <option <?=$post_value == 1000000  ? 'selected' : '';?> value="1000000"
                            >1.000.000đ</option>
                            <option <?=$post_value == 2000000  ? 'selected' : '';?> value="2000000"
                            >2.000.000đ</option>
                            <option <?=$post_value == 3000000  ? 'selected' : '';?> value="3000000"
                            >3.000.000đ</option>
                            <option <?=$post_value == 5000000  ? 'selected' : '';?> value="5000000"
                            >5.000.000đ</option>
                            <option <?=$post_value == 10000000  ? 'selected' : '';?> value="10000000"
                            >10.000.000đ</option>
                                        </select>
</div>
                                           
                                            <div class="col-lg col-md-3 col-6">
    <select name="status" class="form-control">
                    <option value=""
                     selected="selected" >-- Trạng thái --</option>

                          <option  <?=$status == 1 ? 'selected' : '';?> value="1"
                            >Thành công</option>
                                    <option  <?=$status == 2  ? 'selected' : '';?> value="2"
                            >Sai mệnh giá</option>
                                    <option  <?=$status == 3 ? 'selected' : '';?> value="3"
                            >Thất bại</option>
                                    <option <?=$status ==  4 ? 'selected' : '';?> value="4"
                            >Bỏ qua</option>
                                    <option <?=$status == 99 ? 'selected' : '';?> value="99"
                            >Chờ xử lý</option>
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$serial;?>" name="serial" placeholder="Serial">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$code;?>" name="code" placeholder="Mã nạp">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$request_id;?>" name="request_id" placeholder="Request ID">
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
                    <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/chargings/doithecao');?>">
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
                         <th width="5px;"><input type="checkbox" name="check_all" id="check_all"
                                                        value="option1"></th>
                        <th>ID</th>
                        <th>TT</th>
                        <th>Khai</th>
                        <th>KHÁCH</th>
                        <th>Xử lý</th>
                        <th>Thẻ</th>
                        <th>Mạng</th>
                        <th>NCC</th>
                        <th>Giá Thực</th>
                        <th>Phạt</th>
                        <th>Phí</th>
                        <th>Nhận</th>
                        <th>Lãi</th>
                        <th>Gửi/Duyệt</th>
                        <th>Hình thức</th>
                    </tr>
                    </thead>
                    <tbody>
    <?php if (empty($IULA->get_list($danhsachthe))) { ?>
        <tr>
            <td colspan="17" class="text-center alert alert-info">Không có dữ liệu!</td>
        </tr>
    <?php } else { ?>
        <?php foreach($IULA->get_list($danhsachthe) as $card) { ?>  
                    <tr class="irow" data-id="<?=$card['id'];?>">
                    <td><input type="checkbox" data-id="<?=$card['id'];?>" name="checkbox"  class="checkbox" value="<?=$card['id'];?>" /></td>    
                    <td><?=$card['id'];?></td>
                    <td><?=status_chargings($card['status']);?></br> </td>
                    <td><span class="text-success"><strong><?=format_cash($card['post_value']);?></strong></span>
                    </td>
                    <td><?=getUserInfoShort($card['user_id'],$IULA);?></td>
                    <td><span class=" btn btn-success edit-charging-btn btn-sm" data-id="<?=$card['id'];?>"><i class="fas fa-cogs"></i> Chi tiết</span> 
                        <?php  if($card['status'] == '99'){ ?>
                        <form method="POST" action="<?=BASE_URL('admin/chargings/doithecao');?>" accept-charset="UTF-8">
                        <input name="id_chargings" type="hidden" value="<?=$card['id'];?>">   
                        <button type="submit" name="submit" value="LAYTRANGTHAI" class="btn btn-light btn-sm gettt-charging-btn" data-toggle="tooltip" title="Lấy trạng thái từ web mẹ"> 
                        <i class="ace-icon fa fa-download"></i> Lấy TT</span>
                        </form><?php }?></td>
                    <td> <button class="copycode btn btn-light btn-sm"
                                        data-clipboard-text="<?=$card['code'];?>"
                                        data-toggle="tooltip" title="Copy">
                                    <b><?=$card['code'];?></b>
                                </button>
                              <br>
                                <span style="font-size:13px; margin-top: 5px;"><i><?=$card['serial'];?></i></span>
                                </td>
                    <td><?=$card['telco'];?><br></td>
                    <td><?=$card['provider'];?>  
                       <?php  if($card['status'] == '99'){ ?>
                        <form method="POST" action="<?=BASE_URL('admin/chargings/doithecao');?>" accept-charset="UTF-8">
                        <input name="id_chargings" type="hidden" value="<?=$card['id'];?>">   
                        <button type="submit" name="submit" value="GUILAITHE" class="btn btn-light btn-sm" data-toggle="tooltip" title="Gửi lại thẻ sang web mẹ"> 
                       <i  class="fa fa-sync-alt"></i>Gửi lại</span>
                        </form><?php }?> </td>
                    <td><?=format_cash($card['real_value'] ?? 0);?></td>
                    <td><?=$card['penalty']?? 0;?>%</td>
                    <td><?=$card['fees'];?>%</td>
                    <td><?=format_cash($card['amount'] ?? 0);?></td>
                   <td><?php
    if ($card['profit'] > 0) {
        echo '<span class="text-success">' . format_cash($card['profit']) . '</span>';
    } else {
        echo '<span class="text-danger">' . format_cash($card['profit']) . '</span>';
    }?>
</td>
                    <td><?=$card['created_at'];?> <br> <span class="text-success" style="font-size: 13px"><?=$card['updated_at'];?></span></td>
                    <td><?=$card['method'];?><br><span style="font-size: 13px"><?=$card['request_id'] ?? '';?></span></td>
                    </tr>
                    <?php }?>
    <?php } ?>
</tbody>
                    <tfoot>
                   <tr>
                  <td colspan="17">
                      <button class="btn btn-danger btn-sm" type="button" onclick="deleteConfirm()"
                                            name="btn_delete"><i class="fas fa-trash mr-1"></i>Delete</button>
                    <div class="float-right">
                    Tổng gửi:
                                        <strong><?php

    $sumPostValue = $IULA->get_row("SELECT SUM(`post_value`) FROM `chargings` WHERE  $where")['SUM(`post_value`)'];
    echo format_cash($sumPostValue) . 'đ';

?></strong>                                                                              |  Tổng thực:
                                        <strong><?php

    $sumPostValue = $IULA->get_row("SELECT SUM(`real_value`) FROM `chargings` WHERE  $where")['SUM(`real_value`)'];
    echo format_cash($sumPostValue) . 'đ';

?></strong>                                                                              |  Số tiền:
                                        <strong><?php

    $sumPostValue = $IULA->get_row("SELECT SUM(`amount`) FROM `chargings` WHERE  $where")['SUM(`amount`)'];
    echo format_cash($sumPostValue) . 'đ';

?></strong>                                                                              |  Lãi:
                                        <strong><?php

    $sumPostValue = $IULA->get_row("SELECT SUM(`profit`) FROM `chargings` WHERE  $where")['SUM(`profit`)'];
    echo format_cash($sumPostValue) . 'đ';

?></strong>                                                                       </div>
                            </td>
                        </tr>
                        </tfoot>
                                    </table>
            </div>
            <div class="row align-items-center justify-content-between mt-3">
                <div class="col-sm-6">
                    <div class="section-pagination">
                        <ul class="pagination" role="navigation">
        
                      <?php
                                $total = $IULA->num_rows(" SELECT * FROM `chargings` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/chargings/doithecao?telco=$telco&post_value$post_value=&status=$status&user_id$user_id&serial=$serial&code=$code&request_id=$request_id&from_date=$from_date&to_date=$to_date&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
            </ul>

                    </div>
                </div>
            </div>
    </div>

     <script type="text/javascript">
        $(document).ready(function () {
            $(".edit-charging-btn").click(function () {
                var id = $(this).attr('data-id');
                $("#CharigngAjaxContent").html('');
                $.get("<?=BASE_URL("admin/chargings/ajax");?>/" + id, function (data) {
                    $("#CharigngAjaxContent").html(data);
                });
                $("#ChargingModal").modal();
            });
        });
        
     $(document).ready(function() {
    $('#check_all').on('click', function() {
        if (this.checked) {
            $('.checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.checkbox').each(function() {
                this.checked = false;
            });
        }
    });
    $('.checkbox').on('click', function() {
        if ($('.checkbox:checked').length == $('.checkbox').length) {
            $('#check_all').prop('checked', true);
        } else {
            $('#check_all').prop('checked', false);
        }
    });
});   
    function deleteConfirm() {
    var result = confirm("Bạn có thực sự muốn xóa các bản ghi đã chọn?");
    if (result) {
        var checkbox = document.getElementsByName('checkbox');
        for (var i = 0; i < checkbox.length; i++) {
            if (checkbox[i].checked === true) {
                postRemove(checkbox[i].value);
            }
        }
        location.reload();
    }
}    
        


function postRemove(id) {
    $.ajax({
        url: "<?=BASE_URL('backend/chargings/controllers/removeCard.php');?>",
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
    
    
    
       <script type="text/javascript">
        var clipboard = new ClipboardJS('.copycode');
        clipboard.on('success', function (e) {
            console.log(e);

        });
        clipboard.on('error', function (e) {
            console.log(e);
        });
    </script>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>