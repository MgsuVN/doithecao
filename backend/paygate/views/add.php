<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");

 if (!isset($_GET['id'])) {  
    require_once(__DIR__."/../../../frontend/page/views/404.php");
    die();
}
    $id  = xss($_GET['id']);
    
    
  if (isset($_POST['bankcode']))
   {  
      $new_code = $id.'_'.xss($_POST['bankcode']);
     $paygates = $IULA->get_row(" SELECT * FROM `paygates` WHERE `code` = '$new_code'  ");
   if($paygates)
   {  
   use_msg_success_link("Mã ngân hàng này đã tồn tại!", BASE_URL("admin/paygate/add/".$id), 1000);    
   }
  //ADD VÀO NÀY 
   $id_new = $IULA->insert_id("paygates", [
         'currency_id'      => 1,
         'currency_code	'        => 'VND',
         'code'        => $new_code,
         'paygate'        => $id,
         'type'        => $id,
         'mid_bank'        => xss($_POST['mid_bank']),
         'created_at'        => gettime(),
         'name'      => xss($_POST['name']),
        ]);
    if($id_new)
   {
   use_msg_success_link("Thêm thành công!", BASE_URL("admin/paygate/".$id_new."/edit"), 1000);    
   }
   use_msg_success_link("Thêm thất bại!", BASE_URL("admin/paygate/add/".$id), 1000);    
     }
  ?> 
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
                    </div>
            </div>
    </div>                </div>
            </div>
                <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                                <div class="card">
                    <div class="card-header" style="border-bottom: 0">
                        <h3 class="card-title">Thêm cổng thanh toán</h3>
                    </div>
                    <form method="POST" action="<?=BASE_URL("admin/paygate/add");?>/<?=$id;?>" accept-charset="UTF-8">
                    <div class="card-body p-0">
                        <div class="card-body row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Tên cổng thanh toán: </label>
                                    <input name="name" type="text" class="form-control" id="name"
                                           value=""   placeholder="Ví dụ <?=$id;?> rút tiền tự động miễn phí">
                                </div>
                                <div class="form-group">
                                    <label for="name">Mã cổng: </label>
                                    <input name="code" type="text" class="form-control" id="code"
                                           value="<?=$id;?>" readonly="readonly">
                                </div>
                                <div class="form-group">
                                    <label for="bankcode">Mã ngân hàng: </label>
                                    <input name="bankcode" type="text" class="form-control" id="bankcode"
                                           placeholder="Ví dụ: <?=$id;?>_VCB, <?=$id;?>_SKRILL, <?=$id;?>_BTC...">
                                </div>
                                <div class="form-group">
                                    <label for="mid_bank">Mã liên ngân hàng, dùng để tạo qr khi khách rút tiền( nếu có): </label>
                                    <input name="mid_bank" type="text" class="form-control" id="mid_bank"
                                           placeholder="xem ở mục mã liên ngân hàng ">
                                </div>

                            </div>

                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Thêm cổng thanh toán</button>
                        </div>
                        </form>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->

        </div>