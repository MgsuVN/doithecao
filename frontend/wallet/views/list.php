<?php 
 $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
?>




<div id="main" class="main">
            <div class="section-gap">
        <div class="container">
            
    
    
    <div class="description mb-3">
        <div class="title">
            Quỹ số dư
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-module">
            <thead>
            <tr>
                <th class="text-center">Loại</th>
                <th class="text-center">Số dư khả dụng</th>
                <th class="text-center">Số dư tạm giữ</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-center">Chức năng</th>
            </tr>
            </thead>
            <tbody>
                                                <tr>
                        <td class="text-center">Quỹ Chính</td>
                        <td class="text-center">
                            <span class="text-success"><b><?=format_cash($getUser['money']);?>đ</b></span>
                        </td>
                        <td class="text-center">
                                <span
                                        class="text-danger"><i>0đ</i></span>
                        </td>
                        <td class="text-center"><span
                                    class="badge badge-success badge-module">Hoạt động</span>                         </td>
                        <td  class="text-center">
                            <a href="<?=BASE_URL('wallet/history/vnd');?>"><span class="btn btn-sm btn-info" style="margin: 2px"><i
                                            class="fa fa-history"></i> Lịch sử</span></a>

                            <a href="<?=BASE_URL('wallet/deposit/vnd');?>"><span class="btn btn-sm btn-success" style="margin: 2px"><i
                                            class="fa fa-plus-circle"></i> Nạp quỹ</span></a>

                            <a href="<?=BASE_URL('wallet/withdraw/vnd');?>"><span class="btn btn-sm btn-warning" style="margin: 2px"><i
                                            class="fa fa-minus-circle"></i> Rút quỹ</span></a>

                                                    </td>
                    </tr>
                                              
                            
            </tbody>
        </table>

    </div>


        </div>
    </div>
</div>
<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");

?>