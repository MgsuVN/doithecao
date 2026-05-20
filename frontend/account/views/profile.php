<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    
    
    
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
?>

<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Sửa thông tin</a>
                </li>
                            </ol>
        </div>
    </div>


        <div class="section-gap">
        <div class="container">
                
    <div class="row row10">
        <div class="col-md-8">
            <div class="information-inner">
                <div class="card rounded-sm bg-white">
                    <div class="card-header bg-transparent rounded-0 border-0">
                        <div class="heading-m1">
                            <div class="title">
                                Sửa thông tin
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="information-view" id="informationView">
                            <div class="information-list">
                                                                    <div class="row no-gutters pb-3 mb-3">
                                        <div class="col-5 col-md-4">
                                            Tên đăng nhập
                                        </div>
                                        <div class="col-7 text-right text-md-left pl-md-8 col-md-8">
                                            <b><?=$getUser['username'];?></b>
                                        </div>
                                    </div>
                                                                <div class="row no-gutters pb-3 mb-3">
                                    <div class="col-5 col-md-4">
                                        Họ và tên:
                                    </div>
                                    <div class="col-7 text-right text-md-left pl-md-8 col-md-8">
                                        <b><?=$getUser['name'];?></b>
                                    </div>
                                </div>
                                <div class="row no-gutters pb-3 mb-3">
                                    <div class="col-5 col-md-4">
                                        Email:
                                    </div>
                                    <div class="col-7 text-right text-md-left pl-md-8 col-md-8">
                                      <b><?= $getUser['verify_email'] == 1 ? $getUser['email'].' <label for="" class="badge badge-success badge-module mb-0">
                                                Đã xác minh
                                            </label>' : $getUser['email'].' </br><label for="" class="badge badge-danger badge-module mb-0">
                                                Chưa Xác Minh
                                            </label>
                                            <a href="'.$base_url.'/account/verify-email"
                                               class="text-small ml-1">Xác minh ngay</a>'; ?></b>   
                                        
                                    </div>
                                </div>
                                <div class="row no-gutters pb-3 mb-3">
                                    <div class="col-5 col-md-4">
                                        Nhóm:
                                    </div>
                                    <div class="col-7 text-right text-md-left pl-md-8 col-md-8">
                                        <b> <?=getUserGroup($getUser['id'], $IULA);?> </b>
                                    </div>
                                </div>
                                <div class="row no-gutters pb-3 mb-3">
                                    <div class="col-5 col-md-4">
                                        Điện Thoại:
                                    </div>
                                    <div class="col-7 text-right text-md-left pl-md-8 col-md-8">
                                        <b><?= $getUser['phone']; ?></b>
                                    </div>
                                </div>
                                   <div class="row no-gutters pb-3 mb-3">
                                    <div class="col-5 col-md-4">
                                        Ngày đăng ký:
                                    </div>
                                    <div class="col-7 text-right text-md-left pl-md-8 col-md-8">
                                        <b><?=$getUser['created_at']  ;?></b>
                                    </div>
                                </div>
                                <div class="mt-5 pt-4 border-top text-center text-md-left">
                                <a href="<?=$base_url;?>/account/profile-edit" class="btn btn-success btn-small updateInformation">
                                    Sửa thông tin
                                </a>
                                <a href="<?=$base_url;?>/account/change-password"
                                   class="btn btn-secondary btn-small updateInformation">
                                    Đổi mật khẩu
                                </a>
                                <a href="<?=$base_url;?>/account/change-two-level-password"
                                   class="btn btn-warning btn-small updateInformation">
                                   Cập nhật/Đổi MKC2
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="loading-pure" style="display: none">
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>
   <?php
    require_once(__DIR__."/../../../frontend/account/views/sodu-baomat.php");
    ?>
    </div>
    <div class="mt-4">
        <div class="description mb-3">
            <div class="sub-title">
                Lịch sử đăng nhập
            </div>
        </div>
        <div class="table-responsive">
            <table id="example1"  class="table table-bordered table-striped table-module">
                <thead>
                <tr>
                    <th>IP</th>
                    <th>Ngày tạo</th>
                    <th>Địa Chỉ</th>
                     <th>Trình duyệt</th>
                </tr>
                </thead>
                <tbody>
                    <?php foreach($IULA->get_list("SELECT * FROM `logs` WHERE `user_id` = '".$getUser['id']."' ORDER  BY id DESC LIMIT 10  ") as $LOG) { ?>
                                    <tr>
                        <td><b><?=$LOG['ip'];?></b></td>
                        <td><?=$LOG['createdate'];?></td>
                        <td><?=$LOG['action'];?></td>
                         <td><?=$LOG['device'];?></td>
                    </tr>
                        <?php }?>
                                </tbody>
            </table>
        </div>
    </div>


        </div>
    </div>
</div>



<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>