<?php
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
   if(empty($_GET['id']))
   {  
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
   }
    $id  = xss($_GET['id']);
    
    $lichsudongtien = $IULA->get_list(" SELECT * FROM `wallet_history` WHERE `user_id` = '$id' ORDER BY id DESC LIMIT 10  ");
    
    if(!$lichsudongtien)
   {
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
    }

 ?>
 
 
 
<div class="table-responsive">
<table class="table table-bordered table-module">
    <thead>
    <tr>
        <th>Mã giao dịch</th>
        <th>Trước GD</th>
        <th>Số tiền</th>
        <th>Sau GD</th>
        <th>Ngày tạo</th>
        <th>Ghi chú</th>
    </tr>
    </thead>
      <tbody>
                               <?php $i=0; foreach ($lichsudongtien as $row) {?>
                                            <tr>
                                        <td><?=$row['order_code'];?></td>
                                           <td><b><?=format_cash($row['sotientruoc']);?>đ</b>
                                        <td> <b style="color:red"><?=format_cash($row['sotienthaydoi']);?>đ </b>
                                        <td><b style="color:green"><?=format_cash($row['sotiensau']);?>đ</b>
                                                <td><?=$row['created_at'];?></td>
                                        <td><?=$row['message'];?></td>
                                    </tr>
                                           <?php }?>
                                           </tbody>
</table>
</div>
