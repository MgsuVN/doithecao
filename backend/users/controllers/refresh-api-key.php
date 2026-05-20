    <link rel="stylesheet" href="<?=BASE_URL('');?>public/admin/plugins/sweetalert2/sweetalert2.min.css">
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/plugins/sweetalert2/sweetalert2.min.js"></script>

<?php
     define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    $IULA = new IULA();
    
     if (!isset($_GET['id'])) 
    {  
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
    }
    $id  = xss($_GET['id']);
    $user = $IULA->get_row(" SELECT * FROM `users` WHERE `id` = '$id'  ");
   if(!$user)
   {
     require_once(__DIR__."/../../../frontend/page/views/404.php");    
     die();
   }
   
    $isUpdate = $IULA->update('users', [
            'api_token'     =>  md5($user['username'].random('0123456789qwertyuiopasdgjklzxcvbnm', 6).time().$user['phone']),
       ], " `id` = ".$user['id']." ");
       
     if($isUpdate)
    {
   use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/users/edit/".$user['id'].""), 10000);    
    }
    