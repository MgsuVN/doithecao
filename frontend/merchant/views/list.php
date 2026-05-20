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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Api đổi thẻ cào tự động</a>
                </li>
                            </ol>
        </div>
    </div>
    
         <div class="section-gap">
        <div class="container">
                

        <div class="row">
            <div class="col-12">
                <div class="template-1-heading">
                    <div class="description mb-3">
                        <div class="title">
                            DANH SÁCH KẾT NỐI API
                        </div>
                            <div id="thongbao"></div>
                    </div>
                      <div class="alert-custom alert alert-warning"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
           <?=base64_decode($IULA->site('notice_merchant'));?> 
        </div>
                    <a href="https://documenter.getpostman.com/view/5740908/TVYJ5Ggr" target="_blank" rel="nofollow"><p>
                            Tài liệu hướng dẫn API đổi thẻ</p></a>
                </div>
            </div>
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-module">
                        <thead>
                        <tr class="bg-theme">
                            <th>ID</th>
                            <th>Loại API</th>
                            <th>Thông tin</th>
                            <th>Kiểu</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                        </thead>
                        <tbody>
                              <?php foreach($IULA->get_list("SELECT * FROM `merchants` WHERE `user_id` = '".$getUser['id']."' ORDER  BY id DESC ") as $api) { ?>
                                   <tr>
                                    <td><?=$api['id'];?></td>
                                    <td><?=$api['module'];?></td>
                                   <td>
    Partner ID: <?=$api['partner_id'];?> <br>
    Ví: <?=$api['wallet_num'];?> <br>
    <?php if ($api['module'] === 'Charging'): ?>
        Partner Key: <?=$api['partner_key'];?>
    <?php else: ?>
        Partner Key: *******************
    <?php endif; ?>
</td>
                                    <td><?=$api['callback_type'];?> <br><?=$api['callback'];?> 
                                        <br>
                                        <small></small>
                                        <br>
                                                                            </td>
                                    <td class="text-center">                                            <?php echo ($api['status'] == '1') ? '<span class="badge badge-success badge-module">Hoạt Động </span>' : '<span class="badge badge-danger badge-module">Đang tắt</span>'; ?></span>                                     </td>
                                    <td class="text-center">
                                        </a>
                                        <a href="/merchant/view/<?= base64_encode(base64_encode($api['partner_key'])); ?>" class="view-merchart">
    <button class="btn btn-warning btn-sm_table">Xem <i class="fal fa-external-link-alt ml-1"></i></button>
</a>
<a href="/merchant/edit/<?= base64_encode(base64_encode($api['partner_key'])); ?>">
                                            <button class="btn btn-info btn-sm_table">Sửa <i class="fal fa-pencil ml-1"></i></button>
                                        </a>
                                          <a  onclick="return confirm('Bạn có chắc chắn thực hiện hành động này?');">
                                        <button class="btn btn-danger btn-sm_table Xoaapi"
                                                    data-id="<?=$api['id'];?>">Xóa <i class="fas fa-trash-alt ml-1"></i></button>
                                        </a>
                                    </td>
                                </tr>  <?php }?>
                                         
                                                                            </tbody>
                    </table>
                </div>
                
            </div>
            <div class="col-12 mt-3">
                <div class="row">
                    <div class="col-md-9">
                        <div class="heading-m1">
                            <div class="title">
                                Thêm mới
                            </div>
                        </div>
                        <div class="information-form form-m1" id="informationFrom">
                                <div id="thongbao">  </div>
                            <div class="row row10">
                                <div class="col-md-4">
                                    <label for="user" class="mb-3 mb-md-0 font-weight-bold">
                                        Loại API
                                    </label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-0">
                                        <select class="form-control" name="module" id ="module">
                                            <option value="Charging">Đổi thẻ cào</option>
                                            <option value="Softcard">Mua thẻ cào</option>
                                            <option value="Recharge">Nạp tiền topup</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row row10">
                                <div class="col-md-4">
                                    <label for="user" class="mb-3 mb-md-0 font-weight-bold">
                                        Chọn ví giao dịch
                                    </label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-0">
                                        <select name="number_wallets"  id="number_wallets" class="form-control">
                                     <option value="<?=$getUser['number_wallets'];?>"> VND - <?=format_cash($getUser['money']);?>
                                                </option>
                                                                                    </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row row10">
                                <div class="col-md-4">
                                    <label for="user" class="mb-3 mb-md-0 font-weight-bold">
                                        Kiểu Callback
                                    </label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-0">
                                        <select name="callback_type" id="callback_type" class="form-control">
                                            <option value="GET">GET</option>
                                            <option value="POST">POST</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row row10">
                                <div class="col-md-4">
                                    <label for="user" class="mb-3 mb-md-0 font-weight-bold">
                                        Đường dẫn nhận dữ liệu (Callback Url)
                                    </label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-0">
                                        <input name="callback" id="callback" type="text" class="form-control" 
                                               placeholder="Đường dẫn nhận dữ liệu (Callback Url)"
                                               value="">
                                    </div>
                                </div>
                            </div>
                            <div class="row row10">
                                <div class="col-md-4">
                                    <label for="user" class="mb-3 mb-md-0 font-weight-bold">
                                        Địa chỉ IP (không bắt buộc)
                                    </label>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-0">
                                        <input name="ips"  id="ips" type="text" class="form-control" id="ips"
                                               placeholder="Địa chỉ IP (không bắt buộc)" value="">
                                    </div>
                                </div>
                            </div>
                                   			<input type="hidden" id="token" value="<?=$getUser['token'] ;?>">
                            <div class="text-center mt-2">
                                <button type="submit"  id="Themapi"  class="btn btn-theme_secondary btn-lg primary-color   m-auto">
                <i class="fas fa-upload"></i>
                Thêm thông tin kết nối
            </button>
                            </div>

                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>
    </div>
</div>

<script type="text/javascript">
$("#Themapi").on("click", function() {

    $('#Themapi').html('<i class="fa fa-sync-alt fa-spin"></i> Thêm thông tin kết nối').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/merchant/controllers/add-merchant.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            number_wallets: $("#number_wallets").val(),
            module: $("#module").val(),
            callback_type: $("#callback_type").val(),
            ips: $("#ips").val(),
            callback: $("#callback").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Themapi').html( '<i class="fas fa-upload"></i> Thêm thông tin kết nối')
                .prop('disabled', false);
        }
    });
});
</script>
<script type="text/javascript">
$('.Xoaapi').on('click', function(e) {
    $('.Xoaapi').html('ĐANG XỬ LÝ').prop('disabled', true);
    $.ajax({
        url: "<?=BASE_URL("frontend/merchant/controllers/delete-merchant.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            id: ($(this).attr("data-id"))
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('.Xoaapi').html(
                    'Xóa  <i class="fas fa-trash-alt ml-1"></i>')
                .prop('disabled', false);
        }
    });
    return false;
});
</script>
 
  
<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>