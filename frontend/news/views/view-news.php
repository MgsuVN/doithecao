<?php
 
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
    if (isset($_GET['id']))
    { 
    $row_news = $IULA->get_row("SELECT * FROM `news` WHERE `news_slug` ='".xss($_GET['id'])."'  AND `status` = '1' ");
    if (!$row_news) {
    header("Location: /");
    exit();
    }
    $IULA->cong("news", 'view_count', 1, " `id` = '".$row_news['id']."' ");
   }

    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    
    
?>



<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>"><?=$row_news['title'];?></a>
                </li>
                            </ol>
        </div>
    </div>
     <div class="section-gap">
        <div class="container">
               <div class="row justify-content-center page-article_detail">
        <div class="col-md-8 col-lg-9">
            <div class="article-inner_title">
                <h1><?=$row_news['title'];?></h1>
            </div>
            <div class="article-inner_meta">
                <div class="meta-post">
                    <span>Ngày đăng: <?=($row_news['created_at']);?></span>
                    <span>Đã xem: <?=($row_news['view_count']);?></span>
                </div>
            </div>
            <div class="article-inner_desc">
                 <?=base64_decode($row_news['description']);?>
            </div>
        </div>
        <div class="col-md-4 col-lg-3">
                            <div class="section-sidebar">
                    <div class="section-sidebar_title">
                        Xem thêm
                    </div>
                    <div class="section-sidebar_list">
                <?php foreach($IULA->get_list("SELECT * FROM `news` WHERE `status` = '1' ORDER BY id DESC limit 4") as $row_news2) { ?>
                                                    <div class="section-sidebar_list__item">
                                <div class="item-thumb">
                                    <a href="<?=BASE_URL('news/'.$row_news2['news_slug']);?>">
                                        <img src="<?=strpos($row_news2['image'], 'http') ? $row_news2['image'] : BASE_URL('') . $row_news2['image'];?>" alt="">
                                    </a>
                                </div>
                                <div class="item-content">
                                    <div class="item-content_title">
                                        <a href="<?=BASE_URL('news/'.$row_news2['news_slug']);?>"> <?=$row_news2['title'];?></a>
                                    </div>
                                    <div class="item-content_meta">
                                      <?=($row_news2['created_at']);?>
                                    </div>
                                </div>
                            </div>
                               
                            <?php }?>
                    </div>
                </div>
                    </div>
    </div>

        </div>
    </div>
</div>



<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>