<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . '/../../../models/is_user.php');
require_once(__DIR__ . "/../../../frontend/page/views/header.php");
require_once(__DIR__ . "/../../../frontend/page/views/nav.php");
?>

<div id="main" class="main">
    <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Thông Tin Tài Khoản</a>
                </li>
            </ol>
        </div>
    </div>

    <div class="section-gap">
        <div class="container">
            <div id="thongbao"></div> 
            <div class="row row10">
                <div class="col-md-8">
                    <div class="information-inner">
                        <div class="card rounded-sm bg-white">
                            <div class="card-header bg-transparent rounded-0 border-0">
                                <div class="heading-m1">
                                    <div class="title">
                                        Sửa thông tin tài khoản
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="information-form form-m1" id="informationFrom">
                                    <input name="token" id="token" type="hidden" value="<?=$getUser['token'];?>">
                                    <div class="row row5 rowmb3 mt-2 mt-md-0">
                                        <div class="col-md-4">
                                            <label for="user" class="mb-0 font-weight-bold">
                                                Tên đăng nhập <span class="text-success"><i class="ace-icon fa fa-check-circle"></i></span>
                                            </label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control" name="username"
                                                       value="<?=htmlspecialchars($getUser['username']);?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row row5 rowmb3 mt-2 mt-md-0">
                                        <div class="col-md-4">
                                            <label for="fullname" class="mb-0 font-weight-bold">
                                                Họ và tên
                                            </label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control" name="name" id="name"
                                                       value="<?=htmlspecialchars($getUser['name']);?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row row5 rowmb3 mt-2 mt-md-0">
                                        <div class="col-md-4">
                                            <label for="email" class="mb-0 font-weight-bold">
                                                Email <?=$getUser['verify_email'] == 1 ? '<span class="text-success"><i class="ace-icon fa fa-check-circle"></i></span>' : '<span class="text-danger"><i class="ace-icon fa fa-times-circle"></i></span>';?>
                                            </label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control" id="email" name="email"
                                                       value="<?=empty(trim($getUser['email'])) ? '' : htmlspecialchars($getUser['email']);?>"
                                                       <?=$getUser['verify_email'] == 1 ? 'readonly' : '';?>>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row row5 rowmb3 mt-2 mt-md-0">
                                        <div class="col-md-4">
                                            <label for="phone" class="mb-0 font-weight-bold">
                                                Số điện thoại <?=$getUser['phone'] ? '<span class="text-success"><i class="ace-icon fa fa-check-circle"></i></span>' : '<span class="text-danger"><i class="ace-icon fa fa-times-circle"></i></span>';?>
                                            </label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control" name="phone" id="phone"
                                                       value="<?=empty(trim($getUser['phone'])) ? '' : htmlspecialchars($getUser['phone']);?>"
                                                       <?=empty(trim($getUser['phone'])) ? '' : 'readonly';?>>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row row5 rowmb3 mt-2 mt-md-0">
                                        <div class="col-md-4">
                                            <label for="language" class="mb-0 font-weight-bold">
                                                Giới tính
                                            </label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group mb-0">
                                                <select name="gender" class="form-control" id="gender">
                                                    <option value="male" <?=($getUser['gender'] ?? '') == 'male' ? 'selected' : '';?> >Nam</option>
                                                    <option value="female" <?=($getUser['gender'] ?? '') == 'female' ? 'selected' : '';?> >Nữ</option>
                                                    <option value="unknown" <?=($getUser['gender'] ?? '') == 'unknown' ? 'selected' : '';?> >Không khai báo</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <i>Thông tin phone/mail chỉ admin web mới có thể thay đổi</i>
                                    <div class="mt-5 pt-4 border-top text-center text-md-left">
                                        <button type="submit" id="Capnhat" class="btn btn-theme_secondary btn-default font-weight-bold w-100">
                                            Cập Nhật Thông Tin
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> </div>
                    <?php require_once(__DIR__ . "/../../../frontend/account/views/sodu-baomat.php"); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$("#Capnhat").on("click", function() {
    $('#Capnhat').html('ĐANG XỬ LÝ').prop('disabled', true);
    $.ajax({
        url: "<?=BASE_URL("frontend/account/controllers/profile-edit.php");?>",
        method: "POST",
        data: {
            token: $("#token").val(),
            gender: $("#gender").val(),
            email: $("#email").val(),
            phone: $("#phone").val(),
            name: $("#name").val()
        },
        success: function(response) {
            $("#thongbao").html(response);
            $('#Capnhat').html('Cập Nhật Thông Tin').prop('disabled', false);
        }
    });
});
</script>

<?php 
require_once(__DIR__ . "/../../../frontend/page/views/footer.php");
?>