<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    
  

 if (!isset($_GET['id'])) {   ;
    require_once(__DIR__."/../../../frontend/page/views/404.php");
    die();
}
    $id  = xss($_GET['id']);
    $merchant = $IULA->get_row(" SELECT * FROM `merchants` WHERE `id` = '$id'  ");
   if(!$merchant)
   {
     require_once(__DIR__."/../../../frontend/page/views/404.php");    
     die();
   }
   
 if(isset($_POST['partner_key']))
  {   
   $isUpdate = $IULA->update('merchants', [
            'callback'     => xss($_POST['callback']),
            'callback_type'     => xss($_POST['callback_type']),
            'callback_post_type'     => xss($_POST['callback_post_type']),
            'checksign' => 0,
            'status' => 0,
            'updated_at'     => gettime(),
       ], " `id` = ".$merchant['id']." ");
    if ($isUpdate) {
            if (!empty($_POST['checksign'])) {
                $isUpdate = $IULA->update('merchants', [
               'checksign' => 1,
                 ], " `id` = ".$merchant['id']." ");
            }   
            if (!empty($_POST['status'])) {
                $isUpdate = $IULA->update('merchants', [
               'status' => 1,
                 ], " `id` = ".$merchant['id']." ");
            }   
   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/merchants/edit/".$merchant['id'].""), 1000);    

    }
       
  }
   
 
  
?>
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Kết nối API        </div>
            </div>
    </div>                </div>
            </div>
            
    <div class="cpanel-wrap">
                <div class="form-m1">
            <form method="POST" action="<?=BASE_URL("admin/merchants/edit");?>/<?=$merchant['id'];?>" accept-charset="UTF-8">
            <div class="row row5">
                <div class="col-lg-6">
                    <div class="row row5 row-mb_nospacing">
                        <div class="col-lg-6">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Khách hàng:</label>
                                <input name="user_id" type="text" class="form-control" id="user_id" placeholder="User ID" value="<?=$merchant['user_id'];?>" readonly >
                            </div>

                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Partner ID:</label>
                                <input name="partner_id" type="text" class="form-control" id="partner_id" placeholder="Partner ID" value="<?=$merchant['partner_id'];?>" readonly>
                            </div>
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Partner Key:</label>
                                <input name="partner_key" type="text" class="form-control" id="partner_key" placeholder="Partner Key" value="<?=$merchant['partner_key'];?>" readonly>
                            </div>
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Địa chỉ ví:</label>
                                <input name="wallet_num" type="text" class="form-control" id="wallet_num" placeholder="Ví dụ: 00555666888" value="<?=$merchant['wallet_num'];?>" readonly>
                            </div>

                        </div>

                        <div class="col-lg-6">
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Callback URL:</label>
                                <input name="callback" type="text" class="form-control" id="callback" placeholder="http://" value="<?=$merchant['callback'];?>">
                            </div>
                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Kiểu gọi:</label>
                                <select name="callback_type" class="form-control">
                                    <option value="POST"   <?=$merchant['callback_type'] == 'POST' ? 'selected' : '';?> >POST</option>
                                    <option value="GET"     <?=$merchant['callback_type'] == 'GET' ? 'selected' : '';?> > GET</option>
                                </select>
                            </div>

                            <div class="position-relative mt-1">
                                <label for="" class="col-form-label font-weight-bold">Json Post ?</label>
                                <select name="callback_post_type" class="form-control">
                                    <option value="Json"   <?=$merchant['callback_post_type'] == 'Json' ? 'selected' : '';?> >Json</option>
                                    <option value="" <?=$merchant['callback_post_type'] == '' ? 'selected' : '';?>>Thông thường</option>
                                </select>
                            </div>


                            <div class="position-relative mt-1 d-flex">

                                <label for="" class="col-form-label font-weight-bold">Kiểm tra chữ ký:</label>
                                <div class="custom-control custom-switch switch-module mt-2 ml-2">
                                    <input type="checkbox" class="custom-control-input " name="checksign"
                                           value="checksign"        <?=$merchant['checksign'] == '1' ? 'checked' : '';?>                                            id="customSwitch">
                                    <label class="custom-control-label" for="customSwitch"></label>
                                </div>

                            </div>

                            <div class="position-relative mt-1 d-flex">
                                <label for="" class="col-form-label font-weight-bold ">Trạng thái:</label>

                                <div class="custom-control custom-switch switch-module mt-2 ml-2">
                                    <input type="checkbox" class="custom-control-input " name="status" value="status"
                                              <?=$merchant['status'] == '1' ? 'checked' : '';?>                                              id="customSwitchstatus">
                                    <label class="custom-control-label" for="customSwitchstatus"></label>
                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-default">
                    Cập nhật
                </button>
            </div>
            </form>
        </div>
        <!-- /.card -->
    </div>

        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>
