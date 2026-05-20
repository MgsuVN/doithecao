<?php


    if (!isset($_GET['id'])) 
    {  
     redirect(BASE_URL('/'));
    }
    $title = 'Order '.$_GET['id'];
    require_once(__DIR__.'/../../../models/is_user.php');
    $wallet_history = $IULA->get_row(" SELECT * FROM `wallet_history` WHERE `order_code` =  '".xss($_GET['id'])."'  AND `user_id` = '".$getUser['id']."'  AND `type_money` = '-'   ");
    if (!$wallet_history) 
    {  
     redirect(BASE_URL('/'));
    }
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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Chuyển Tiền</a>
                </li>
                            </ol>
        </div>
    </div>

        <div class="section-gap">
        <div class="container">
                <div class="alert alert-success alert-dismissible alert-custom ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <ul class="mb-0 pl-3">
            <li>Chuyển quỹ thành công!</li>
        </ul>
    </div>




    <div class="section-gap">
        <div class="row">
            <div class="col-md-12">
                <div class="heading-m1">
                    <div class="title">
                        Kết quả chuyển tiền
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-module">
                        <tbody>

                        <tr>
                            <td style="width: 50%">Hóa đơn:</td>
                            <td><?=$wallet_history['order_code'];?>
                            </td>
                        </tr>
                        <tr>
                            <td>Tài khoản nhận:</td>
                            <td><?=$IULA->get_row("SELECT * FROM `users` WHERE `id` =  ".$wallet_history['user_id_nhan']."")['name'];?><br>
                                
                            </td>
                        </tr>
                        <tr>
                            <td>Số tiền:</td>
                            <td>
                                <b>
                                    <span class="text-success"><?=format_cash($wallet_history['sotienthaydoi']);?>đ</span>
                                </b>
                            </td>
                        </tr>
                        <tr>
                            <td>Nội dung:</td>
                            <td><?=$wallet_history['message'];?>

                            </td>
                        </tr>
                        <tr>
                            <td>Trạng thái:</td>
                            <td>
                                <span class="badge badge-success badge-module">Thành công</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-center" style="padding-top: 20px"><a href="<?=$base_url;?>/wallet/transfer">
                            <button class="btn btn-warning">Xem lịch sử</button>
                        </a></div>
                </div>
            </div>
        </div>
    </div>


        </div>
    </div>
</div>





<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>