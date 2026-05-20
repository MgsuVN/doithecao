<?php
    define("IN_SITE", true);
    require_once(__DIR__."/config/config.php");
    require_once(__DIR__."/config/function.php");

$IULA = new IULA();
$module = !empty($_GET['module']) ? xss($_GET['module']) : 'frontend';
if ($IULA->site('status') != 'ON' && $module  == 'frontend') {
    require_once(__DIR__.'/frontend/page/views/maintenance.php');
    exit();
}
$category = !empty($_GET['category']) ? xss($_GET['category']) : 'page';
$views = !empty($_GET['views']) ? xss($_GET['views']) : 'views';
$action = !empty($_GET['action']) ? xss($_GET['action']) : 'home';
if($action == 'footer' || $action == 'header' || $action == 'sidebar' || $action == 'nav'):
    require_once(__DIR__.'/frontend/page/views/404.php');
    exit();
endif;
$path = "$module/$category/$views/$action.php";
if (file_exists($path)) {
    require_once(__DIR__.'/'.$path);
    exit();
} else {
    require_once(__DIR__.'/frontend/page/views/404.php');
    exit();
}
?>