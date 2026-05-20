<?php
    if (!isset($_GET['id'])) 
    {  
     redirect(BASE_URL('/'));
    }
    $title = 'Order '.$_GET['id'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
?>




<div id="main" class="main">
            <div class="section-gap">
        <div class="container">
        <div class="blockPage">
        <div class="heading-new template-1-heading ">
        </div>
        <div class="blockContent">
        <div id="thongbao" ></div>
        <div class="row">
 <?php  if($order_ruttien = $IULA->get_row(" SELECT * FROM `wallet_orders_ruttien` WHERE `order_code` =  '".xss($_GET['id'])."'  AND `user_id` =  '".$getUser['id']."'   "))
 {?>
 
<?php
    require_once(__DIR__."/../../../frontend/order/views/ruttien.php");
?>

<?php } else if($order_naptien = $IULA->get_row(" SELECT * FROM `wallet_orders_naptien` WHERE `order_code` =  '".xss($_GET['id'])."'  AND `user_id` =  '".$getUser['id']."'   "))
{?>   

<?php
    require_once(__DIR__."/../../../frontend/order/views/naptien.php");
?>

<?php } else if($order_muathe = $IULA->get_row(" SELECT * FROM `softcards_orders` WHERE `order_code` =  '".xss($_GET['id'])."' AND `user_id` = '".$getUser['id']."'  AND `status` =  'completed'  "))
    {
      $tongtientru = $IULA->get_row("SELECT SUM(`total_price`) FROM `softcards_orders` WHERE  `order_code` =  '".xss($_GET['id'])."' AND `user_id` = '".$getUser['id']."'  AND `status` =  'completed' ")['SUM(`total_price`)'];
    ?>   
    
<?php
    require_once(__DIR__."/../../../frontend/order/views/muathe.php");
?>

   <?php } else{ ?>   
    
                 <div class="col-md-12">
                    <div class="heading-m1">
                        <div class="title">
                            Đơn hàng
                        </div>
                    </div>
                  <div class="alert-custom alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                   Ghi chú: Hóa đơn không tồn tại hoặc ở trạng thái không thể xem <br>
                   Ghi chú: Nếu đây là đơn mua thẻ đã thành công thì có thể do lấy thẻ từ NCC thất bại, vui lòng báo admin
                     </div>
                    <article class="card" style="margin-bottom: 15px">
                        <div class="card-body row">
                            <div class="col"><strong>Hóa đơn #:</strong> <br> Không tìm thấy
                            </div>
                            <div class="col"><strong>Số tiền:</strong>
                                <br> Không tìm thấy</div>
                            <div class="col"><strong>TT hóa đơn:</strong><br>
                                <label class="badge badge-module badge-danger">Không tìm thấy</label>
                            </div>
                            <div class="col"><strong>Ngày tạo:</strong>
                                <br>Không tìm thấy</div>
                        </div>
                    </article>
              
               <?php }?>   



<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>