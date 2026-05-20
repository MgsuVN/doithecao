<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
    
     if (isset($_POST['title'])) 
     {
         die(create_slug(xss($_POST['title'])));
     }
     else{
         die();
     }
    