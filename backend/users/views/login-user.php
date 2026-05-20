<?php
    require_once(__DIR__."/../../../models/is_admin.php");
    $IULA = new IULA();
if (isset($_GET['id'])){
    
    $id = xss($_GET['id']);
    $user = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ");
    if (!$user) {
        redirect('admin/users/list');
    }
    setcookie("token", $user['token'], time() + 1800, "/");
    $_SESSION['login'] = $user['token'];
    redirect('/');
}
 redirect('admin/users/list');
