<?php 
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    
?>


<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Affiliate</a>
                </li>
                            </ol>
        </div>
    </div>
     <div class="section-gap">
        <div class="container">
                
   <div class="description mb-3">
        <div class="title">
            Link giới thiệu
        </div>
    </div>
        <div class="row">
            <div class="col-md-12">
                 <div class="alert-custom alert alert-warning"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
           <?=json_decode($IULA->site('notice_ref'));?> 
        </div>
            </div>
            <div class="col-md-12">
                <table class="table table-bordered table-module">
                    <thead>
                    <tr>
                        <th>Loại</th>
                        <th>Tỷ lệ hoa hồng</th>
                        <th>Thanh toán</th>
                    </tr>
                    </thead>
                    <tbody>
                         <tr>
                                <td>Đổi thẻ cào</td>
                                <td><?=$IULA->site('ref_ck');?> % </td>
                                <td>Lập tức</td>
                            </tr>
                 </tbody>
                </table>

            </div>
            <div class="col-md-12">
                <table class="table table-bordered table-module">
                    <thead>
                    <tr>
                        <th>Liên kết chia sẻ</th>
                        <th>Số lượt click</th>
                        <th>Số ref đã mời</th>
                        <th>Tổng hoa hồng đã nhận</th>
                    </tr>
                    </thead>
                    <tbody>
                         <tr>
<td><a href="<?=BASE_URL('account/register');?>?ref=<?=$getUser['number_wallets'];?>" onclick="copyLink(event)"><?=BASE_URL('account/register');?>?ref=<?=$getUser['number_wallets'];?></a></td>
                                <td><?=$getUser['ref_click'];?> </td>
                                  <td> <?=$IULA->num_rows(" SELECT * FROM `users` WHERE `ref_id` = '".$getUser['number_wallets']."'  ORDER BY id DESC ");?> </td>
                                  <td><?=format_cash($IULA->get_row("SELECT SUM(`amount`) FROM `affiliates` WHERE  `user_id` = '".$getUser['id']."' ORDER BY id DESC ")['SUM(`amount`)']);?></td>  

                            </tr>
                 </tbody>
                </table>
 </div>
            </div>
               <div class="section-gap">
        <div class="description mb-3">
            <div class="title">
                Lịch sử thu nhập
            </div>
        </div>
        <div class="row">
            <div class=" col-md-12">
               <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-module">
                        <thead>
                        <tr>
                             <th class="text-center">#</th>
                            <th class="text-center">Mã giao dịch</th>
                            <th class="text-center">Loại</th>
                            <th class="text-center">Số tiền giao dịch</th>
                            <th class="text-center">Hoa hồng</th>
                            <th class="text-center">Từ thành viên</th>
                            <th class="text-center">Ngày tạo</th>
                            <th class="text-center">Ngày thanh toán</th>
                            <th class="text-center">Trạng thái</th>
                        </tr>
                        </thead>
                        <tbody>
                              <?php
                               $i = 0;
                   foreach($IULA->get_list(" SELECT * FROM `affiliates` WHERE `user_id` = '".$getUser['id']."' ORDER BY id DESC limit 20") as $row2){
                    ?>
                       <tr>
                             <td><?=$i++;?></td>
                      <td><?=$row2['order_code'];?></td>
                      <td><?=$row2['module'];?></td>
                      <td><?=$row2['order_price'];?></td>
                       <td><?=$row2['amount'];?></td>
                        <td> <?=$IULA->get_row("SELECT * FROM `users` WHERE `id` =  ".$row2['user_id_nap']."")['name'];?> </td>
                         <td><?=$row2['created_at'];?></td>
                           <td><?=$row2['created_at'];?></td>
                             <td>ĐÃ PAY</td>
                          
                          
                          
                           </tr>
                         <?php }?>
                                                </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="section-gap">
        <div class="description mb-3">
            <div class="title">
                Thành viên dưới cấp
            </div>
        </div>
       <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-module">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Tên</th>
                    <th>Username</th>
                    <th>Ngày đăng ký</th>
                </tr>
                </thead>
                   <tbody>
                <?php
                   $i = 0;
                   foreach($IULA->get_list(" SELECT * FROM `users` WHERE `ref_id` = '".$getUser['number_wallets']."' ORDER BY id DESC LIMIT 20 ") as $row){
                    ?>
             
                     <tr>
                            <td><?=$i++;?></td>
                      <td><?=$row['name'];?></td>
                       <td><span class="label label-primary"><?=$row['name'];?></td>
                          <td><span class="label label-primary"><?=$row['created_at'];?></td>
                           </tr>
                             <?php }?>
                                </tbody>
            </table>
        </div>
    </div>
        </div>
    </div>
</div>
<script>
function copyLink(event) {
    event.preventDefault(); // Ngăn chặn hành động mặc định của thẻ a (chuyển hướng đến trang mới)
    var link = event.target.href; // Lấy nội dung liên kết
    navigator.clipboard.writeText(link); // Copy nội dung liên kết vào clipboard
    cuteToast({
        type: "success",
        message: "Đã sao chép vào bộ nhớ tạm, chia sẻ qua các hội nhóm face, zalo, hoặc youtube để thu hút thêm nhiều ref bạn nhé ",
        timer: 5000
    }); // Hiển thị thông báo cuteToast cho người dùng
}
</script>

<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>