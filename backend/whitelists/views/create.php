<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");

  if (isset($_POST['user_id']))
   {  
  //ADD VÀO NÀY 
      $IULA->insert("whitelist", [
         'user_id'      => xss($_POST['user_id']),
         'ip	'        => xss($_POST['ip']),
         'created_at'        => gettime(),
        ]);

   use_msg_success_link("Thêm thành công!", BASE_URL("admin/whitelists/list"), 1000);    
   }
  ?> 
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Thêm IP        </div>
            </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
                <div class="form-m1">
            <form method="POST" action="<?=BASE_URL("admin/whitelists/create");?>" accept-charset="UTF-8">
            <div class="row row5">
                <div class="col-lg-6">
                    <div class="row row5 row-mb_nospacing">
                        <div class="col-lg-12">

                            <div class="position-relative mt-1">
                                <label for="name" class="col-form-label font-weight-bold">Địa chỉ IP</label>
                                <input name="ip" type="text" class="form-control" value="" placeholder="192.168.0.1">
                            </div>
                            <div class="form-group">
                                <label for="user_id" class="col-form-label font-weight-bold">Mã KH (Không bắt buộc- dùng để ghi nhớ):</label>
                                <input name="user_id" type="text" class="form-control" value="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-1">
                <button type="submit"
                        class="btn btn-success btn-default"><i class="fas fa-plus"></i> Thêm mới
                </button>
            </div>
            </form>
        </div>
    </div>
        </div>