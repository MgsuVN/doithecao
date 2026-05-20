 <?php if (!defined('IN_SITE')) {
    die('The Request Not Found');
} ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title><?=$title;?></title>
    <meta name="description" content="<?=$title;?>">
    <link rel="icon" href="<?=BASE_URL('logo');?>">
     <!-- Favicon -->
    <link rel="shortcut icon" href="<?=base_url('');?><?=$IULA->site('favicon');?>" />
    <link rel="apple-touch-icon" href="<?=BASE_URL('logo');?>">
    <meta name="robots" content="noindex,nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,300;1,400;1,500;1,700;1,900&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="<?=BASE_URL('');?>public/admin/plugins/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>public/admin/plugins/bootstrap-flatpickr/bootstrap-flatpickr.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>public/admin/plugins/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>public/admin/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>public/admin/fonts/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>public/admin/css/style.css">
    <link rel="stylesheet" href="<?=BASE_URL('');?>public/cute-alert/style.css">
    <script src="<?=BASE_URL('');?>public/cute-alert/cute-alert.js"></script>
    <style>
        :root {
            --template-color: #3c444d;
            --template-hover: #2c3138;
            --primary-color: #20a53a;
            --primary-hover: #20a53a;
            --primary-rgb: 32, 165, 58;
        }
    </style>
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/plugins/jquery.min.js"></script>
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/plugins/bootstrap-flatpickr/bootstrap-flatpickr.js"></script>
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/plugins/bootstrap-flatpickr/bootstrap-flatpickr-vn.js"></script>
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/plugins/select2/js/select2.min.js"></script>
    <script type="text/javascript" src="<?=BASE_URL('');?>public/admin/js/app.js"></script>
    <script src="<?=BASE_URL('');?>public/admin/js/clipboard.min.js" type="text/javascript"></script>
    <script src="<?=BASE_URL('public/ckeditor');?>/ckeditor.js"></script>
    </head>