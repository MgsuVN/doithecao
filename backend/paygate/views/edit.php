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
    $paygates = $IULA->get_row(" SELECT * FROM `paygates` WHERE `id` = '$id'  ");
   if(!$paygates)
   {
     require_once(__DIR__."/../../../frontend/page/views/404.php");    
     die();
   }

   
   
  //DỮ LIỆU THÔNG TIN NGÂN HÀNG
 $configs  =  json_decode($paygates['configs'], true);
 
 //PHÍ NẠP TIỀN CỐ ĐỊNH
 $d_fixed_fees  =  json_decode($paygates['d_fixed_fees'], true);
 //PHÍ NẠP TIỀN%
 $d_percent_fees  =  json_decode($paygates['d_percent_fees'], true);  
  //MỨC NẠP KHÔNG PHÍ%
 $d_nofees  =  json_decode($paygates['d_nofees'], true); 
 //MIN NẠP
 $d_min  =  json_decode($paygates['d_min'], true); 
 //MAX  NẠP
 $d_max  =  json_decode($paygates['d_max'], true); 
 //MAX  NẠP NGÀY
 $d_daily_limit  =  json_decode($paygates['d_daily_limit'], true); 
 
 
#RÚT TIỀN 
 //PHÍ RÚT TIỀN CỐ ĐỊNH
 $w_fixed_fees  =  json_decode($paygates['w_fixed_fees'], true);
 //PHÍ RÚT TIỀN%
 $w_percent_fees  =  json_decode($paygates['w_percent_fees'], true);  
  //MỨC RÚT KHÔNG PHÍ%
 $w_nofees  =  json_decode($paygates['w_nofees'], true); 
 //MIN RÚT
 $w_min  =  json_decode($paygates['w_min'], true); 
 //MAX  RÚT
 $w_max  =  json_decode($paygates['w_max'], true); 
 //MAX  RÚT NGÀY
 $w_daily_limit  =  json_decode($paygates['w_daily_limit'], true); 
 
 
 #CHUYỂN TIỀN 
 //PHÍ RÚT TIỀN CỐ ĐỊNH
 $t_fixed_fees  =  json_decode($paygates['t_fixed_fees'], true);
 //PHÍ RÚT TIỀN%
 $t_percent_fees  =  json_decode($paygates['t_percent_fees'], true);  
  //MỨC RÚT KHÔNG PHÍ%
 $t_nofees  =  json_decode($paygates['t_nofees'], true); 
 //MIN RÚT
 $t_min  =  json_decode($paygates['t_min'], true); 
 //MAX  RÚT
 $t_max  =  json_decode($paygates['t_max'], true); 
 //MAX  RÚT NGÀY
 $t_daily_limit  =  json_decode($paygates['t_daily_limit'], true); 
 
 
 
 
 
  //UPDATE CHO BANK/ MOMO
    if (isset($_POST['name']) && $paygates['code'] != 'Wallet_VND')
   {
  $IULA->update("paygates", [
    "name" => xss($_POST['name']), //TÊN 
    "code" => xss($_POST['code']), // MÃ BANK
    "configs" => json_encode($_POST['configs']),
    "allow_groups" => json_encode($_POST['groups']  ?? ''),
    "d_fixed_fees" => json_encode($_POST['d_fixed_fees']),
    "d_percent_fees" => json_encode($_POST['d_percent_fees']),
    "d_nofees" => json_encode($_POST['d_nofees']),
    "w_fixed_fees" => json_encode($_POST['w_fixed_fees']),
    "w_percent_fees" => json_encode($_POST['w_percent_fees']),
    "w_nofees" => json_encode($_POST['w_nofees']),
    "status" => isset($_POST['status']) ? 1 : 0,  // trạng thái hoạt động
    "balance" => floatval($_POST['balance']), // số dư
   // "canceltime" => intval($_POST['canceltime']), // thời gian hủy đơn hàng nạp
    "sort" => intval($_POST['sort']),// sắp xếp
    "withdraw_vendor" => $_POST['withdraw_vendor'],// đơn vị xử lý rút
    "deposit_vendor" => $_POST['deposit_vendor'], // đơn vị xưt lý nạp tiền
], " `id` = $id " );
   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/paygate/list"), 1000);    

   }
 
 
   //UPDATE Wallet_VND
    if (isset($_POST['name']) && $paygates['code'] == 'Wallet_VND')
   {
  $IULA->update("paygates", [
    "name" => xss($_POST['name']), //TÊN 
    "code" => xss($_POST['code']), // MÃ BANK
    "allow_groups" => json_encode($_POST['groups']  ?? ''),
    "d_min" => json_encode($_POST['d_min']),
    "d_max" => json_encode($_POST['d_max']),
    "d_daily_limit" => json_encode($_POST['d_daily_limit']),
    "w_min" => json_encode($_POST['w_min']),
    "w_max" => json_encode($_POST['w_max']),
    "w_daily_limit" => json_encode($_POST['w_daily_limit']),
    "t_fixed_fees" => json_encode($_POST['t_fixed_fees']),
    "t_percent_fees" => json_encode($_POST['t_percent_fees']),
    "t_nofees" => json_encode($_POST['t_nofees']),
    "t_min" => json_encode($_POST['t_min']),
    "t_max" => json_encode($_POST['t_max']),
    "t_daily_limit" => json_encode($_POST['t_daily_limit']),
    "withdraw_paygate" => json_encode($_POST['withdraw_paygate']), //cổng hỗ trợ rút
    "deposit_paygate" => json_encode($_POST['deposit_paygate']), // cổng hỗ trợ nap
    "status" => isset($_POST['status']) ? 1 : 0,  // trạng thái hoạt động
], " `id` = $id " );

   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/paygate/list"), 1000);    

   }
 
 
 
  ?> 
   <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Danh sách ngân hàng</div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/paygate/views/heading_links.php");
                ?>
                
                
        </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
                <form method="POST" action="<?=BASE_URL("admin/paygate/".$paygates['id']."/edit");?>" accept-charset="UTF-8">
                    
          <?php if($paygates['code'] != 'Wallet_VND') {?>
               <?php
                require_once(__DIR__."/../../../backend/paygate/views/edit-code!-vnd.php");
                ?>
          <?php }?>      
          
          <?php if($paygates['code'] == 'Wallet_VND') {?>
           <?php
                require_once(__DIR__."/../../../backend/paygate/views/edit-code-vnd.php");
                ?>
          
         <?php }?>  
        <div class="mt-4">
            <button type="submit"
                    class="btn btn-warning btn-default"><i class="fas fa-save"></i> Cập nhật
            </button>
        </div>
    </div>
    </form>

    <script type="text/javascript">
        $(document).ready(function () {
            $(".changemoney").on('change', function () {
                $(".valuemoney").text(this.value);
            });
        });
    </script>
        </div>
        
        <?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>