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
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Thêm Ngân Hàng</a>
                </li>
                            </ol>
        </div>
    </div>
    

        <div class="section-gap">
        <div class="container">
                
    <div class="section-gap">
        <div class="description mb-3">
            <div class="title">
                Tài khoản ngân hàng
            </div>
        </div>
        <div class="table-responsive mt-4">
           <table class="table table-bordered table-module">
                                                        <br>

                                <thead>
                                    <tr>
                                            <th class="text-center">STT</th>
                                            <th class="text-center">NGÂN HÀNG</th>
                                            <th class="text-center">SỐ TÀI KHOẢN</th>
                                            <th class="text-center">CHỦ TÀI KHOẢN</th>
                                            <th class="text-center">TRẠNG THÁI</th>
                                            <th class="text-center">THAO TÁC</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                    $i = 0;
                                    foreach($IULA->get_list(" SELECT * FROM `localbanks_user` WHERE `user_id` = '".$getUser['id']."' ORDER BY id DESC ") as $row){
                                    ?>
                                        <tr>
                                            <td class="text-center"><?=$i++;?></td>
                                            <td class="text-center"><?=$row['paygate_code'];?></td>
                                            <td class="text-center"><?=$row['account_num'];?></td>
                                            <td class="text-center"><?=$row['account_name'];?></td>
                                            <td class="text-center"> <span class="badge badge-success badge-module">Hoạt động</span>  </td>
                                            <td class="text-center"><button class="btn btn-danger btnDelete XoaListBank"
                                                    data-id="<?=$row['id'];?>">Xóa</button></td>
                                              </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            
                            
                            
            
        </div>
        <div class=" description mt-4 mt-lg-0">
            <div class="title">
                Thêm ngân hàng
            </div>
        </div>
        <div class="row">
            <div class="form-m1 col-md-6">
                	<div id="thongbao"></div>
                <div class="row row5 rowmb3 mt-2 mt-md-0">
                    <div class="col-sm-4">
                        <label for="" class="col-form-label pb-0 font-weight-bold">
                            Ngân hàng:
                        </label>
                    </div>
                    <div class="col-sm-8">
                        <select name="code" id="code" class="form-control">
                            <option value="">--- Chọn ngân hàng ---</option>
                              <?php foreach($IULA->get_list("SELECT * FROM `paygates`  WHERE  `code` != 'Wallet_VND'   AND `status` = '1'  ORDER  BY id ASC ") as $nganhang) { ?>
                               <option value="<?=$nganhang['code'];?>"><?=$nganhang['name'];?></option>
                                  <?php }?>
                               

                                                    </select>
                    </div>
                </div>
                <div class="row row5 rowmb3 mt-2 mt-md-0">
                    <div class="col-sm-4">
                        <label for="" class="col-form-label pb-0 font-weight-bold">
                            Số tài khoản:
                        </label>
                    </div>
                    <div class="col-sm-8">
                        <input name="account_num" type="text" class="form-control" id="account_num"
                               placeholder="Số tài khoản" value="">
                    </div>
                </div>
                <div class="row row5 rowmb3 mt-2 mt-md-0">
                    <div class="col-sm-4">
                        <label for="" class="col-form-label pb-0 font-weight-bold">
                            Chủ tài khoản:
                        </label>
                    </div>
                    <div class="col-sm-8">
                        <input name="account_name" type="text" class="form-control" id="account_name"
                               placeholder="Chủ tài khoản" value="">
                    </div>
                </div>
                <div class="row row5 rowmb3 mt-2 mt-md-0">
                    <div class="col-sm-8 offset-sm-4 text-center text-center">
                          <input name="token" id="token" type="hidden" value="<?=$getUser['token'];?>">
                       <button type="submit" id="Themnganhang" class="btn btn-theme_secondary  btn-default font-weight-bold w-100">
                                   THÊM NGAY
                                </button>
                    </div>
                </div>

                </form>
            </div>
        </div>
    </div>

<script type="text/javascript">
$("#Themnganhang").on("click", function() {

    $('#Themnganhang').html('ĐANG XỬ LÝ').prop('disabled',
        true);
    $.ajax({
        url: "<?=BASE_URL("frontend/localbank/controllers/add-localbank.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            code: $("#code").val(),
            account_num: $("#account_num").val(),
            account_name: $("#account_name").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Themnganhang').html(
                    ' THÊM NGAY')
                .prop('disabled', false);
        }
    });
});
</script>
<script type="text/javascript">
$('.XoaListBank').on('click', function(e) {
    $('.XoaListBank').html('ĐANG XỬ LÝ').prop('disabled', true);
    $.ajax({
        url: "<?=BASE_URL("frontend/localbank/controllers/delete-localbank.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            id: ($(this).attr("data-id"))
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('.XoaListBank').html(
                    'Xóa')
                .prop('disabled', false);
        }
    });
    return false;
});
</script>
        </div>
    </div>
</div>
<br>

<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>