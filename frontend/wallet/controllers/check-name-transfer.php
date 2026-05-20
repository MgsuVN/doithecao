<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");

     $IULA= new IULA();
      if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $token = xss($_POST['token']);
        $taikhoannhan = xss($_POST['taikhoannhan']);
         if(empty($_SESSION['login']))
        {
                  die('Đăng nhập thất bại');

        }
         if (empty($token)) 
         {
           die('Đăng nhập thất bại');
        }
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '$token'");
        if(!$getUser) 
        {
          die('Đăng nhập thất bại');
        }
        if(empty($taikhoannhan))
        {
            die('Truyền thiếu thông tin');
        }
       // kiểm tra xem dữ liệu người nhận là gì 
         $checkusenhan = is_phone_or_email($taikhoannhan);
        if($checkusenhan == '1')
        {
        $rownhan = $IULA->get_row(" SELECT * FROM `users` WHERE `phone` = '$taikhoannhan' ");
        }
        else if($checkusenhan == '2')
        {
        $rownhan = $IULA->get_row(" SELECT * FROM `users` WHERE `email` = '$taikhoannhan'  ");
        }
        else 
        {
        $rownhan = $IULA->get_row(" SELECT * FROM `users` WHERE `username` = '$taikhoannhan'  ");
        }
        if(!$rownhan)
        {
            die('Người nhận không tồn tại');
        }
         die($rownhan['name']);
      }
     die('The Request Not Found');
 ?>
 
