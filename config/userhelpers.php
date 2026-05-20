<?php
if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
 
 
 function getUserInfoShort($id, $IULA)
 {
        $user =  $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ");
        if($user){
              $url= BASE_URL('').'admin/users/list?id='.$id;
            $a = '<a href='."$url".' target='."_blank".'>'.$user['name'].'</a>';
            $info = $a." <br>".$user['phone'];
        }else{
            $info = '';
        }
        return $info;
 }
 
  function getUserInfoWallet($id, $IULA)
 {
        $user =  $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ");
        if($user){
            $info = $user['number_wallets'];
        }else{
            $info = '';
        }
        return $info;
 }
 
 function getUserGroup($id, $IULA)
{
        if($getUser = $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' "))
        {
            if($getUser['nhom_ck'] == 'nhom_ck_1')
            {
                return $IULA->site('ten_nhom_ck_1');
            }
            if($getUser['nhom_ck'] == 'nhom_ck_2')
            {
                return $IULA->site('ten_nhom_ck_2');
            }
            if($getUser['nhom_ck'] == 'nhom_ck_3')
            {
                return $IULA->site('ten_nhom_ck_3');
            }
            if($getUser['nhom_ck'] == 'nhom_ck_4')
            {
                return $IULA->site('ten_nhom_ck_4');
            }
            
    }
    else
    {
   return $IULA->site('ten_nhom_ck_1');
}
}