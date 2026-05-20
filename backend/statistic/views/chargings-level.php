<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");
  $chargings_level = "SELECT user_id, SUM(real_value) AS total_real_value
FROM chargings
WHERE created_at >= DATE(NOW()) AND created_at < DATE(NOW()) + INTERVAL 1 DAY
GROUP BY user_id
ORDER BY total_real_value DESC
LIMIT 10;";
  
?>
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Sản lượng tẩy thẻ        </div>
            </div>
    </div>                </div>
            </div>
                <div class="row row5">
        <div class="col-lg-6">
           <div class="mb-2">
              
            </div>
            <div class="cpanel-wrap">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                    <th>Khách</th>
                    <th>Mã KH</th>
                    <th>Sản lượng</th>
                </tr>
                </thead>
                <tbody>
                     <?php foreach($IULA->get_list($chargings_level) as $row) { ?>
                                    <tr>
                        <td><?=getUserInfoShort($row['user_id'], $IULA);?></td>
                         <td><?=$row['user_id'];?></td>
                           <td><?=format_cash($IULA->get_row("SELECT SUM(`real_value`) FROM `chargings` WHERE `real_value`>  '0' AND user_id  = ".$row['user_id']."  AND `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY  ")['SUM(`real_value`)']);?>đ</td>
                        <td></td>
                    </tr>
                             <?php }?>        
                                </tbody>
            </table>
        </div>
      
    </div>

<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>
