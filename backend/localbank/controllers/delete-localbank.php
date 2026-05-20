<?php 
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
     $IULA = new IULA;
    
     if ($_SERVER['REQUEST_METHOD'] == 'POST') 
      {
        $id = xss($_POST['id']); // id localbanks_user
        if(empty($id))
        {
        $data = json_encode([
            'status'    => 'error',
            'msg'       => ' không tồn tại trong hệ thống'
        ]);
        die($data);
        }
        
        $check =  $IULA->remove("localbanks_user", " `id` = '$id' ");
        if ($check)
        {
        $data = json_encode([
            'status'    => 'success',
            'msg'       => 'Xóa thành công'
        ]);
        die($data);
      }
      else 
      {
         $data = json_encode([
            'status'    => 'success',
            'msg'       => 'Xóa thất bại'
        ]);
        die($data);

      }
      }
       die('The Request Not Found');
     
     
 
