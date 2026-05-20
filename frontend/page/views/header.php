 <?php if (!defined('IN_SITE')) {
    die('The Request Not Found');
} ?>
<!--  DEVELOPER BY MINH TIEN DEV | TELEGRAM: @mtiendev | NẾU BẠN THAY ĐỔI DÒNG NÀY CHÚNG TÔI SẼ KHÔNG HỖ TRỢ VÀ BẢO HÀNH LỖI. -->
<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html" charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="content-language" content="vi">
    <meta name="robots" content="index, follow'">
    <title><?=isset($title) ? $title : $IULA->site('title');?></title>
    <link rel="canonical" href="<?=$base_url;?>" />
    <meta name="descriptionription" content="<?=isset($body['description']) ? $body['description'] : $IULA->site('description');?>" />
    <meta name="keywords" content="<?=isset($body['keyword']) ? $body['keyword'] : $IULA->site('keyword');?>">
    <meta name="copyright" content="<?=isset($title) ? $title : $IULA->site('title');?>" />
    <meta name="author" content="<?=$IULA->site('author');?>" />
    <!-- Open Graph data -->
    <meta property="og:title" content="<?=isset($body['title']) ? $body['title'] : $IULA->site('title');?>">
    <meta property="og:type" content="Website">
    <meta property="og:url" content="<?=BASE_URL('');?>">
    <meta property="og:image:alt" content="<?=isset($body['description']) ? $body['description'] : $IULA->site('description');?>">
    <meta property="og:image" content="<?=isset($body['image']) ? $body['image'] : BASE_URL($IULA->site('image'));?>">
    <meta property="og:descriptionription" content="<?=isset($body['description']) ? $body['description'] : $IULA->site('description');?>">
    <meta property="og:site_name" content="<?=isset($body['title']) ? $body['title'] : $IULA->site('title');?>">
    <meta property="article:section" content="<?=isset($body['description']) ? $body['description'] : $IULA->site('description');?>">
    <meta property="article:tag" content="<?=isset($body['keyword']) ? $body['keyword'] : $IULA->site('keyword');?>">
     <!-- Twitter Card data -->
    <meta name="twitter:card" content="<?=isset($body['image']) ? $body['image'] : BASE_URL($IULA->site('image'));?>">
    <meta name="twitter:site" content="@wmt24h">
    <meta name="twitter:title" content="<?=isset($body['title']) ? $body['title'] : $IULA->site('title');?>">
    <meta name="twitter:description" content="<?=isset($body['description']) ? $body['description'] : $IULA->site('description');?>">
    <meta name="twitter:creator" content="@wmt24h">
    <meta name="twitter:image:src" content="<?=isset($body['image']) ? $body['image'] : BASE_URL($IULA->site('image'));?>">
    <link rel="alternate" hreflang="vi-vn" href="<?=BASE_URL('');?>">
    <link rel="canonical" href="<?=BASE_URL('');?>">
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?=BASE_URL('');?><?=$IULA->site('favicon');?>" />
    <style>
    :root {
        --primary-color: <?=$IULA->site('theme_color');?>;
        --primary-hover: <?=$IULA->site('theme_color_2');?>;
        --primary-rgb: 1, 36, 103;
    }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=BASE_URL('');?>assets/default/plugins/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>assets/default/plugins/bootstrap-flatpickr/bootstrap-flatpickr.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>assets/default/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>assets/default/plugins/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>assets/default/fonts/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>assets/default/css/style.css">
    <link rel="stylesheet" href="<?=BASE_URL('public');?>/sweetalert2/sweetalert2.css">
    <link rel="stylesheet" href="<?=BASE_URL('public');?>/font/fontawesome-free-5.15.4-web/css/all.min.css">
    <!-- jQuery -->
    <script type="text/javascript" src="<?=BASE_URL('assets');?>/default/plugins/jquery.min.js"></script>
     <!-- Cute Alert -->
    <link class="main-stylesheet" href="<?=BASE_URL('public/cute-alert');?>/style.css" rel="stylesheet" type="text/css">
    <?=$IULA->site('javascript_header');?>
    </head>
    
   