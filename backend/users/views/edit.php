<?php
$title = $base_url . $_SERVER['REQUEST_URI'];
require_once(__DIR__ . "/../../../models/is_admin.php");
require_once(__DIR__ . "/../../../backend/page/views/header.php");
require_once(__DIR__ . "/../../../backend/page/views/nav.php");

if (!isset($_GET['id'])) {   
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");
    die();
}

$id = xss($_GET['id']);
$user = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id'");

if (!$user) {
    require_once(__DIR__ . "/../../../frontend/page/views/404.php");    
    die();
}

if (isset($_POST['username'])) {   
    $email = xss($_POST['email']);
    $phone = xss($_POST['phone']);

    // Chỉ kiểm tra trùng email nếu email không rỗng
    if (!empty(trim($email))) {
        $getemail = $IULA->get_row("SELECT * FROM `users` WHERE `email` = '$email' AND `id` != " . $user['id'] . " ");   
        if ($getemail) {
            use_msg_success_link("Email đã tồn tại!", BASE_URL("admin/users/edit/" . $user['id'] . ""), 1000);    
            die();
        }
    }

    // Chỉ kiểm tra trùng phone nếu phone không rỗng
    if (!empty(trim($phone))) {
        $getphone = $IULA->get_row("SELECT * FROM `users` WHERE `phone` = '$phone' AND `id` != " . $user['id'] . " ");   
        if ($getphone) {
            use_msg_success_link("SDT đã tồn tại!", BASE_URL("admin/users/edit/" . $user['id'] . ""), 1000);    
            die();
        }
    }

    $isUpdate = $IULA->update('users', [
        'username'     => xss($_POST['username']),
        'email'        => $email, // Cập nhật rỗng nếu không nhập
        'phone'        => $phone, // Cập nhật rỗng nếu không nhập
        'twofactor'    => xss($_POST['twofactor']),
        'name'         => xss($_POST['name']),
        'admin'        => xss($_POST['admin']),
        'failed_reason' => xss($_POST['failed_reason']),
        'nhom_ck'      => xss($_POST['nhom_ck']),
        'updated_at'   => gettime(),
    ], " `id` = " . $user['id'] . " ");

    if ($isUpdate) {
        if (!empty($_POST['password'])) {
            $IULA->update('users', [
                'password' => md5(xss($_POST['password'])),
            ], " `id` = " . $user['id'] . " ");
        }   
        if (!empty($_POST['mkc2'])) {
            $IULA->update('users', [
                'mkc2' => md5(xss($_POST['mkc2'])),
            ], " `id` = " . $user['id'] . " ");
        }   
        use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/users/edit/" . $user['id'] . ""), 1000);    
    }
}
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Thành viên | Danh sách        </div>
            </div>
            <div class="cpanel-heading_links">
            <a href="">
    <i class="fas fa-home-alt"></i>
    Tất cả
</a>
 <?php
  require_once(__DIR__."/../../../backend/users/views/heading_links.php");
    ?>

        </div>
    </div>                </div>
            </div>
                 <div class="cpanel-wrap">
                <div class="form-m1">
            <form method="POST" action="<?=BASE_URL("admin/users/edit");?>/<?=$user['id'];?>" accept-charset="UTF-8" autocomplete="off">
            <div class="row row5">
                <div class="col-lg-6">
                    <div class="row row5 row-mb_nospacing">
                             <div class="col-lg-12">
                                <div class="text-right">API TOKEN: <strong><?=$user['api_token'];?></strong>
<a href="<?=BASE_URL("admin/users/refresh-api-key");?>/<?=$user['id'];?>" onclick="return confirm('Bạn có chắc chắn muốn cập nhật API Key không?')">
  <span class="btn btn-sm_table btn-warning">
    <i class="fa fa-sync-alt"></i> Cập nhật API Key
  </span>
</a>                                </div>
                            </div>
                        <div class="col-lg-6">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">
                                    Tên đăng nhập:
                                </label>
                                <input name="username" type="text" class="form-control" id="username"
                                       value="<?=$user['username'];?>">
                            </div>
                            <div class="position-relative mt-1">
                                <label for=""
                                       class="col-form-label font-weight-bold">
                                    Họ & tên:
                                </label>
                                <input name="name" type="text" class="form-control" id="name"
                                       placeholder="Enter Full Name" value="<?=$user['name'];?>">
                            </div>
                            <div class="position-relative mt-1">
                                <label for=""
                                       class="col-form-label font-weight-bold">
                                    Email:
                                </label>
                                <input name="email" type="email" class="form-control" id="email" placeholder="Email"
                                       value="<?=$user['email'];?>">
                            </div>
                            <div class="position-relative mt-1">
                                <label for=""
                                       class="col-form-label font-weight-bold">
                                    Số điện thoại:
                                </label>
                                <input name="phone" type="text" class="form-control" id="phone"
                                       placeholder="Enter Number Phone" value="<?=$user['phone'];?>">
                            </div>
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">
                                    Vai trò: :
                                </label>
                                <select class="form-control" name="admin">
                               <option <?=$user['admin'] == 0 ? 'selected' : '';?> value="0">Thành viên</option>
                                 <option <?=$user['admin'] == 1 ? 'selected' : '';?> value="1">Admin</option>
                                </select>
                            </div>
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">
                                    2FA:<?=$user['twofactor'];?>
                                </label>
                                <select class="form-control" name="twofactor">
                                 <option value="">Không đặt</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="position-relative mt-1">
                                <div class="row no-gutters align-items-center">
                                    <label for=""
                                           class="col-form-label font-weight-bold">
                                        Nhóm:
                                    </label>
                                    <select name="nhom_ck" class="form-control" id="">
                                                                                    <option value="nhom_ck_1" <?=$user['nhom_ck'] == 'nhom_ck_1' ? 'selected' : '';?>><?=$IULA->site('ten_nhom_ck_1');?></option>
                                                                                    <option value="nhom_ck_2"  <?=$user['nhom_ck'] == 'nhom_ck_2' ? 'selected' : '';?> ><?=$IULA->site('ten_nhom_ck_2');?></option>
                                                                                    <option value="nhom_ck_3" <?=$user['nhom_ck'] == 'nhom_ck_3' ? 'selected' : '';?>><?=$IULA->site('ten_nhom_ck_3');?></option>
                                                                                     <option value="nhom_ck_4" <?=$user['nhom_ck'] == 'nhom_ck_4' ? 'selected' : '';?>><?=$IULA->site('ten_nhom_ck_4');?></option>
                                                                            </select>
                                </div>
                            </div>
                                                       
                                                        <div class="position-relative mt-1">
                                <label for=""
                                       class="col-form-label font-weight-bold">
                                    Mật khẩu:
                                </label>
                                <input name="password" type="password" class="form-control" id="password" placeholder="Tối thiếu 6 ký tự" value="">
                            </div>
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">
                                    Mật khẩu cấp 2:
                                </label>
                                <input name="mkc2" type="password" class="form-control" id="mkc2" placeholder="Nhập mật khẩu cấp 2">
                            </div>
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Lý do từ chối đăng nhập:</label>
                                <input name="failed_reason" class="form-control" value="<?=$user['failed_reason'];?>" >
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-default">
                    Cập nhật thông tin
                </button>
            </div>
            </form>
        </div>
    </div>

        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>
