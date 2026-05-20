<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    $IULA= new IULA();

      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $paygate_id = xss($_POST['paygate_id']);
         if(empty($_SESSION['login']))
        {
           die('Đăng nhập thất bại');
        }
         if(empty($token)) 
         {
           die('Đăng nhập thất bại');
         }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          die('Đăng nhập thất bại');
        }
        if(empty($paygate_id))
        {
            die('Truyền thiếu thông tin');
        }
        $nganhanguse = $IULA->get_row("SELECT * FROM `localbanks_user` WHERE `id` = '$paygate_id'");
        if(!$nganhanguse) 
        {
           die('Lỗi ngân hàng '); 
        }
        $paygate_code_use = $nganhanguse['paygate_code'];
        $bank = $IULA->get_row("SELECT * FROM `paygates` WHERE `code` = '$paygate_code_use'  AND `status_ruttien` = 'ON' AND `code` != 'BANK_ADMIN' ");
         if(!$bank) 
        {
            die('Lỗi ngân hàng ');
        }
        
           die('<div class="row row10 rowmb5">
   <label class="col-form-label col-sm-4 font-weight-bold">
     Thông tin </label>
       <div class="col-sm-8">
                <p class="text-primary"><b>'.$bank['name'].'</b></p>
                <p class="text-danger">Chủ tài khoản: <b></b>'.$nganhanguse['account_name'].'</p>
                <span class="text-success" >Số tài khoản: <b >'.$nganhanguse['account_num'].'</b></span>
                </div> </div>');
        
      }
    die('The Request Not Found');