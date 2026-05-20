<?php

    $title = $base_url.$_SERVER['REQUEST_URI'];
    
 if (!isset($_SESSION['login'])) 
    {
    if(isset($_COOKIE["token"]))
    {
        $getUser = $IULA->get_row("SELECT * FROM `users` WHERE `token` = '".xss($_COOKIE['token'])."' ");
        //TOKEN KHÔNG HỢP LỆ==> XÓA
        if(!$getUser)
         {
        setcookie('token', null, 0, '/');
        session_start();
        session_destroy();
        header('location: /');
        exit();
        } 
         // Nếu $_COOKIE hợp lệ thì lưu vào $_SESSION
        if ($getUser) 
        {
            $_SESSION['login'] = $getUser['token'];
       }
    }
}

    if(isset($_SESSION['login']))
    {
    require_once(__DIR__."/../../../models/is_user.php");
    }

    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    
    
   
$sotin1trang = 20 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;

$where = ' `id` > 0  AND  `status` = 1 ';

$list_new = " SELECT * FROM `news` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang "; 
?>


<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">News</a>
                </li>
                            </ol>
        </div>
    </div>
   <div class="section-gap">
        <div class="container">
                <div class="description mb-3">
        <div class="text-center title">
            Tin tức và sự kiện
        </div>
    </div>
    <div class="row row25">
        
         <?php foreach($IULA->get_list($list_new) as $row2) { ?>
                            <div class="col-lg-3 col-md-4 col-6">
            <div class="article-item article-item_noshadow">
                <div class="article-item_header">
                    <a href="<?=BASE_URL('news/'.$row2['news_slug']);?>">
                        <img src="<?=strpos($row2['image'], 'http') ? $row2['image'] : BASE_URL('') . $row2['image'];?>" alt="">
                    </a>
                </div>
                <div class="article-item_body">
                    <a href="<?=BASE_URL('news/'.$row2['news_slug']);?>">
                        <strong><?=$row2['title'];?></strong>
                    </a>
                </div>
            </div>
        </div>
               <?php }?>
                        </div>
    <div class="section-pagination">
     <ul class="pagination" role="navigation">
        
                      <?php
                                $total = $IULA->num_rows(" SELECT * FROM `news` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("news?"), $from, $total, $sotin1trang) . '</center>';}?>                                        
            </ul>
    </div>

        </div>
    </div>
</div>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>