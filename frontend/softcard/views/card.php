<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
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

$where = ' `user_id` = '.$getUser['id'].' ';

if (!function_exists('softcard_slugify')) {
    function softcard_slugify($text) {
        $text = trim((string)$text);
        if (function_exists('mb_strtolower')) {
            $text = mb_strtolower($text, 'UTF-8');
        } else {
            $text = strtolower($text);
        }
        $map = array(
            'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a',
            'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e',
            'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i',
            'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o',
            'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u',
            'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y',
            'đ'=>'d'
        );
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
        $text = trim($text, '-');
        return $text;
    }
}

$cardSlug = !empty($_GET['slug']) ? xss($_GET['slug']) : '';
$selectedProductId = 23;
if ($cardSlug !== '') {
    $allSoftcardProducts = $IULA->get_list("SELECT * FROM `softcard_products` WHERE `status` = 'ON' ORDER BY id ASC");
    foreach ($allSoftcardProducts as $productItem) {
        $productSlug = 'the-' . softcard_slugify($productItem['name']);
        if ($productSlug === $cardSlug) {
            $selectedProductId = (int)$productItem['id'];
            break;
        }
    }
}

?>




<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Mua mã thẻ</a>
                </li>
                            </ol>
        </div>
    </div>

 <div id="thongbao"></div>
        <div class="section-gap">
        <div class="container">
    <div class="description mb-3">
    <div class="title">
        <?=$IULA->site('title_muathecao');?>
    </div>
   <?=base64_decode($IULA->site('notice_muathe'));?>
</div>
<div class="tabs-m1 mt-5">
            <ul class="nav nav-tabs justify-content-start mb-4">
                                        <li class="nav-item">
                    <a class="nav-link  active " data-toggle="tab" id="tab-1" href="#cate1">
                        Thẻ điện thoại
                    </a>
                </li>
                                                <li class="nav-item">
                    <a class="nav-link " data-toggle="tab" id="tab-2" href="#cate2">
                        Thẻ game
                    </a>
                </li>
                                        </ul>
        <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="tab-content mb-5">
                             <div class="tab tab-pane fade  active show " id="cate1">
                            <div class="row row10">
                                        <?php foreach($IULA->get_list("SELECT * FROM `softcard_products` WHERE `status` = 'ON' AND `cat_id` = '1' ORDER  BY id ASC ") as $loaithe) { ?>
                                               <div class="col-lg-3 col-4">
                                            <a href="<?=BASE_URL('card/the-' . softcard_slugify($loaithe['name']));?>"
                                               class="card-product card card-cloneTab  <?=$loaithe['id'] == $selectedProductId ? 'active' : '';?>  ">
                                                <div class="card-image">
                                                    <img src="<?=strpos($loaithe['image'], 'http') ? $loaithe['image'] : BASE_URL('') . $loaithe['image'];?>"
                                                         alt="">
                                                    <svg width="30" height="28" viewBox="0 0 30 28" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M17.9636 18.8194C17.2561 19.5282 16.3136 19.9183 15.3123 19.9183C14.3111 19.9183 13.3686 19.5282 12.6612 18.8194L7.34863 13.5071C6.64002 12.7994 6.25001 11.8571 6.25001 10.8558C6.25001 9.85442 6.64002 8.91213 7.34863 8.20466C8.0561 7.49582 8.99862 7.10581 9.99997 7.10581C11.0011 7.10581 11.9436 7.49582 12.6511 8.20466L15.3123 10.8645L22.6586 3.51835C20.2586 1.47217 17.1511 0.230957 13.7499 0.230957C6.15617 0.230957 0 6.38713 0 13.9807C0 21.5744 6.15617 27.7306 13.7499 27.7306C21.3435 27.7306 27.4996 21.5744 27.4996 13.9807C27.4996 12.5595 27.2836 11.1895 26.8835 9.89951L17.9636 18.8194Z"
                                                            fill="var(--primary-color)"></path>
                                                        <path
                                                            d="M15.3123 17.4181C14.9923 17.4181 14.6723 17.2956 14.4286 17.0519L9.11627 11.7394C8.62738 11.2507 8.62738 10.4606 9.11627 9.97195C9.60493 9.48307 10.3948 9.48307 10.8837 9.97195L15.3123 14.4005L27.8661 1.84696C28.3547 1.3583 29.1446 1.3583 29.6335 1.84696C30.1221 2.33585 30.1221 3.12571 29.6335 3.6146L16.196 17.0519C15.9524 17.2956 15.6322 17.4181 15.3123 17.4181Z"
                                                            fill="#25597B"></path>
                                                    </svg>
                                                </div>
                                            </a>
                                        </div>
                                                <?php }?>
                            </div>
                        </div>
                        <div class="tab tab-pane fade " id="cate2">
                            <div class="row row10">
                                        <?php foreach($IULA->get_list("SELECT * FROM `softcard_products` WHERE `status` = 'ON' AND `cat_id` = '2' ORDER  BY id ASC ") as $loaithe) { ?>
                                               <div class="col-lg-3 col-4">
                                            <a href="<?=BASE_URL('card/the-' . softcard_slugify($loaithe['name']));?>"
                                               class="card-product card card-cloneTab  <?=$loaithe['id'] == $selectedProductId ? 'active' : '';?>  ">
                                                <div class="card-image">
                                                    <img src="<?=strpos($loaithe['image'], 'http') ? $loaithe['image'] : BASE_URL('') . $loaithe['image'];?>"
                                                         alt="">
                                                    <svg width="30" height="28" viewBox="0 0 30 28" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M17.9636 18.8194C17.2561 19.5282 16.3136 19.9183 15.3123 19.9183C14.3111 19.9183 13.3686 19.5282 12.6612 18.8194L7.34863 13.5071C6.64002 12.7994 6.25001 11.8571 6.25001 10.8558C6.25001 9.85442 6.64002 8.91213 7.34863 8.20466C8.0561 7.49582 8.99862 7.10581 9.99997 7.10581C11.0011 7.10581 11.9436 7.49582 12.6511 8.20466L15.3123 10.8645L22.6586 3.51835C20.2586 1.47217 17.1511 0.230957 13.7499 0.230957C6.15617 0.230957 0 6.38713 0 13.9807C0 21.5744 6.15617 27.7306 13.7499 27.7306C21.3435 27.7306 27.4996 21.5744 27.4996 13.9807C27.4996 12.5595 27.2836 11.1895 26.8835 9.89951L17.9636 18.8194Z"
                                                            fill="var(--primary-color)"></path>
                                                        <path
                                                            d="M15.3123 17.4181C14.9923 17.4181 14.6723 17.2956 14.4286 17.0519L9.11627 11.7394C8.62738 11.2507 8.62738 10.4606 9.11627 9.97195C9.60493 9.48307 10.3948 9.48307 10.8837 9.97195L15.3123 14.4005L27.8661 1.84696C28.3547 1.3583 29.1446 1.3583 29.6335 1.84696C30.1221 2.33585 30.1221 3.12571 29.6335 3.6146L16.196 17.0519C15.9524 17.2956 15.6322 17.4181 15.3123 17.4181Z"
                                                            fill="#25597B"></path>
                                                    </svg>
                                                </div>
                                            </a>
                                        </div>
                                                <?php }?>
                            </div>
                        </div>
                          </div>
     <div class="description mb-3">
                <div class="sub-title">
                    Chọn mệnh giá thẻ
                </div>
            </div>
     <div class="tab-content">
    <?php foreach($IULA->get_list("SELECT * FROM `softcard_products` ORDER BY id ASC ") as $softcard_products) { ?>                
        <div class="tab tab-pane fade <?=$softcard_products['id'] == $selectedProductId ? 'active show' : '';?>" id="option<?=$softcard_products['id'];?>">
            <div class="row row10">
                <input type="hidden" id="token" value="<?=isset($_SESSION['login']) ? $getUser['token'] : '';?>">
                <?php foreach($IULA->get_list("SELECT * FROM `softcard_items` WHERE `softcard_id` = ".$softcard_products['id']." AND `status` = '1' ORDER BY id ASC ") as $softcard_items_id) { ?>
                    <div class="col-lg-3 col-4">
                        <?php 
                            $cart_item_ids = array();
                            foreach($IULA->get_list("SELECT * FROM `softcards_orders` WHERE `user_id` = '".$getUser['id']."' AND `status` = 'none' ORDER BY id_items DESC") as $listcard) {
                                $cart_item_ids[] = $listcard['id_items'];
                            }
                            $active_class = in_array($softcard_items_id['id'], $cart_item_ids) ? 'active' : '';
                            if (!$active_class) {
                        ?>
                            <div class="card-price sc-item-btn" title="<?=$softcard_items_id['name'];?>" data-id="<?=$softcard_items_id['id'];?>" id="<?=$softcard_items_id['id'];?>" data-row="<?=$softcard_items_id['id'];?>"> 
                                <svg width="30" height="28" viewBox="0 0 30 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.9636 18.8193C17.2561 19.5281 16.3136 19.9181 15.3123 19.9181C14.3111 19.9181 13.3686 19.5281 12.6612 18.8193L7.34863 13.507C6.64002 12.7993 6.25001 11.857 6.25001 10.8556C6.25001 9.8543 6.64002 8.912 7.34863 8.20454C8.0561 7.4957 8.99862 7.10569 9.99997 7.10569C11.0011 7.10569 11.9436 7.4957 12.6511 8.20454L15.3123 10.8643L22.6586 3.51823C20.2586 1.47205 17.1511 0.230835 13.7499 0.230835C6.15617 0.230835 0 6.38701 0 13.9805C0 21.5743 6.15617 27.7305 13.7499 27.7305C21.3435 27.7305 27.4996 21.5743 27.4996 13.9805C27.4996 12.5594 27.2836 11.1894 26.8835 9.89939L17.9636 18.8193Z" fill="white"></path>
                                    <path d="M15.3123 17.4181C14.9923 17.4181 14.6723 17.2956 14.4286 17.0519L9.1163 11.7394C8.62741 11.2507 8.62741 10.4606 9.1163 9.97195C9.60496 9.48307 10.3948 9.48307 10.8837 9.97195L15.3123 14.4005L27.8661 1.84696C28.3548 1.3583 29.1446 1.3583 29.6335 1.84696C30.1222 2.33585 30.1222 3.12571 29.6335 3.6146L16.196 17.0519C15.9525 17.2956 15.6323 17.4181 15.3123 17.4181Z" fill="white"></path>
                                </svg>
                                <div class="text">
                                    <?=$softcard_items_id['name'];?>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="card-price sc-item-btn <?=$active_class;?>" title="<?=$softcard_items_id['name'];?>" data-id="<?=$softcard_items_id['id'];?>" id="<?=$softcard_items_id['id'];?>" data-row="<?=$softcard_items_id['id'];?>"> 
                                <svg width="30" height="28" viewBox="0 0 30 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                     <path d="M17.9636 18.8193C17.2561 19.5281 16.3136 19.9181 15.3123 19.9181C14.3111 19.9181 13.3686 19.5281 12.6612 18.8193L7.34863 13.507C6.64002 12.7993 6.25001 11.857 6.25001 10.8556C6.25001 9.8543 6.64002 8.912 7.34863 8.20454C8.0561 7.4957 8.99862 7.10569 9.99997 7.10569C11.0011 7.10569 11.9436 7.4957 12.6511 8.20454L15.3123 10.8643L22.6586 3.51823C20.2586 1.47205 17.1511 0.230835 13.7499 0.230835C6.15617 0.230835 0 6.38701 0 13.9805C0 21.5743 6.15617 27.7305 13.7499 27.7305C21.3435 27.7305 27.4996 21.5743 27.4996 13.9805C27.4996 12.5594 27.2836 11.1894 26.8835 9.89939L17.9636 18.8193Z" fill="white"></path>
                                    <path d="M15.3123 17.4181C14.9923 17.4181 14.6723 17.2956 14.4286 17.0519L9.1163 11.7394C8.62741 11.2507 8.62741 10.4606 9.1163 9.97195C9.60496 9.48307 10.3948 9.48307 10.8837 9.97195L15.3123 14.4005L27.8661 1.84696C28.3548 1.3583 29.1446 1.3583 29.6335 1.84696C30.1222 2.33585 30.1222 3.12571 29.6335 3.6146L16.196 17.0519C15.9525 17.2956 15.6323 17.4181 15.3123 17.4181Z" fill="white"></path>
                                </svg>
                                <div class="text">
                                    <?=$softcard_items_id['name'];?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?> 
            </div>
        </div>
    <?php } ?>     
</div>
                     
  </div>
<div class="col-xl-4 col-lg-5 mt-4 mt-lg-0">
             
<?php if (!$IULA->get_row("SELECT * FROM `softcards_orders` WHERE `user_id` = '".$getUser['id']."' AND `status` = 'none'")) { ?>

<div class="overflow-hidden" id="shopping-cart-wrapper">
    <div class="card card-cart overflow-hidden">
        <div class="card-header py-2 px-3">
            <div class="card-title mb-0 d-flex align-items-center justify-content-between">
                Giỏ hàng
                <span><i class="fas fa-shopping-basket"></i></span>
            </div>
        </div>
        <div class="card-body p-3 bg-white">
            <div class="text-danger py-2 h6 text-center mb-0">
                Giỏ hàng đang trống
            </div>
        </div>
    </div>
</div>

<?php } else { ?>
<div class="overflow-hidden" id="shopping-cart-wrapper">
    <div class="card card-cart overflow-hidden">
        <div class="card-header py-2 px-3">
            <div class="card-title mb-0 d-flex align-items-center justify-content-between">
                Giỏ hàng
                <span><i class="fas fa-shopping-basket"></i></span>
            </div>
        </div>
        <div class="card-body p-3 bg-white">
            <div class="form-m1">
                <?php
                $totalAmount = 0;
                foreach ($IULA->get_list("SELECT * FROM `softcards_orders` WHERE `user_id` = '".$getUser['id']."' AND `status` = 'none' ORDER BY id_items DESC") as $listcard) {
                    $itemTotalPrice = $listcard['total_price'] * $listcard['qty'];
                    $totalAmount += $itemTotalPrice;
                ?>
                    <div class="item">
                        <div class="row row5 rowmb3 align-items-center">
                            <div class="col-md-6 col-6">
                                <div class="cart-name d-flex align-items-center">
                                    <div class="cart-price text-left">
                                        <?=$listcard['name'];?>
                                    </div>
                                </div>
                                <div class="cart-percent text-muted">
                                    Chiết Khấu: <?=$listcard['discount'];?>
                                </div>
                            </div>
                            <div class="col-md-6 col-6">
                                <div class="d-flex align-items-center justify-content-end">
                                    <div class="cart-quantity">
                                        <input type="text" class="input-quantity quantity shopping-cart-qty" name="quantity" id="qty-<?=$listcard['id'];?>" value="<?=$listcard['qty'];?>">
                                        <?php if ($listcard['qty'] < $IULA->site('limit_muathe')) : ?>
                                            <a href="#" class="button-quantity button-quantity_up" data-sku="<?=$listcard['id'];?>" data-field="qty-<?=$listcard['id'];?>">
                                                <i class="fa fa-angle-up"></i>
                                            </a>
                                        <?php else: ?>
                                            <button class="button-quantity button-quantity_up btn-number" disabled="" data-type="minus" type="button" data-field="qty-<?=$listcard['id'];?>">
                                                <i class="fa fa-angle-up"></i>
                                            </button>
                                        <?php endif; ?>    
                                        <?php if ($listcard['qty'] > 1): ?>
                                            <a href="#" class="button-quantity button-quantity_down" data-sku="<?=$listcard['id'];?>" data-field="qty-<?=$listcard['id'];?>">
                                                <i class="fa fa-angle-down"></i>
                                            </a>
                                        <?php else: ?>
                                            <button class="button-quantity button-quantity_down btn-number" disabled="" data-type="minus" type="button" data-field="qty-<?=$listcard['id'];?>">
                                                <i class="fa fa-angle-down"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    <div class="cart-price ml-1">
                                        <?=format_cash($itemTotalPrice);?> đ
                                    </div>
                                    <a class="cart-delete flex-shrink-0 ml-2 delCart cell-delete-item" data-id="<?=$listcard['id_items'];?>">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <div class="total">
                    <div class="row row5 rowmb3 align-items-center">
                        <div class="col-6">
                            <div class="cart-total">
                                Tổng:
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card-total-value">
                                <?=format_cash($totalAmount);?> đ
                            </div>
                        </div>
                    </div>
                </div>
                <div class="info"> 
                <div class="info-item">
                    <label for="" class="col-form-label font-weight-bold">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Email" value="<?=$getUser['email'];?>">
                </div>
                    <div class="info-item">
                        <div class="clearfix" style="margin-bottom: 15px"></div>
                        <div class="text-left">
                            <label class="template-1-label text-dark font-weight-bold">Phương thức thanh toán:</label>
                            <div class="row">
                                <div class="col-md-12">
                                    <select name="paygate_code" class="form-control">
                                        <option value=""><?=$IULA->get_row("SELECT * FROM `paygates` WHERE `code` = 'Wallet_VND' ")['name'];?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <br>
                    </div>
                    <div class="info-item text-small">
                        <span class="text-muted">Bằng việc chọn Thanh toán, bạn đồng ý với</span> chính sách cung cấp, hủy và hoàn trả dịch vụ
                    </div>
                    <div class="info-item">
                        <a href="<?=BASE_URL('checkout');?>/<?=$listcard['order_code'];?>" class="btn btn-large btn-theme_secondary w-100">
                            Thanh toán
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
</div>

 </div>
  </div>


            <div class="row">
            <div class="col-12 mt-4">
                <div class="description mb-3">
                    <div class="title">
                        Lịch sử mua thẻ
                    </div>
                </div>
            </div>
            <div class="col-12">
                 <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-module">
                        <thead>
                        <tr class="bg-theme">
                            <th style="text-align: center">Hóa đơn</th>
                            <th style="text-align: center">Sản phẩm</th>
                            <th style="text-align: center">Đơn hàng</th>
                            <th style="text-align: center">Số tiền</th>
                            <th style="text-align: center">Ngày tạo</th>
                            <th style="text-align: center">Hành động</th>
                        </tr>
                        </thead>
<tbody>
    <?php    
    $i = 0;
    $processed_order_codes = array();
    foreach($IULA->get_list("SELECT * FROM `softcards_orders` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang") as $row) {
        if (!in_array($row['order_code'], $processed_order_codes)) {
            $processed_order_codes[] = $row['order_code'];
            $related_orders = $IULA->get_list("SELECT * FROM `softcards_orders` WHERE `order_code` = '".$row['order_code']."' ORDER BY id ASC");
            $rowspan = count($related_orders);
            $is_completed = ($related_orders[0]['status'] == 'completed');
            ?>
            <tr>
                <td class="dong" rowspan="<?=$rowspan;?>" style="text-align: center"><?=$row['order_code'];?></td>
                <td style="text-align: center"><strong><?=$related_orders[0]['qty'];?></strong> <?=$related_orders[0]['name'];?></td>
                <td style="text-align: center"><?=status_order($related_orders[0]['status']);?></td>
                <td style="text-align: center"><?=format_cash($related_orders[0]['total_price'] * $related_orders[0]['qty']);?></td>
                <td style="text-align: center"><?=$related_orders[0]['created_at'];?></td>
                <td style="text-align: center" class="text-center dong-button" rowspan="<?=$rowspan;?>">
                    <a href="<?=BASE_URL($is_completed ? 'order' : 'checkout');?>/<?=$row['order_code'];?>">
                        <button type="submit" class="btn btn-info btn-sm">Xem <i class="fas fa-external-link-alt ml-1"></i></button>
                    </a>
                </td>
            </tr>
            <?php
            for ($j = 1; $j < $rowspan; $j++) {
                $is_completed = ($related_orders[$j]['status'] == 'completed');
                ?>
                <tr>
                    <td style="text-align: center"><strong><?=$related_orders[$j]['qty'];?></strong> <?=$related_orders[$j]['name'];?></td>
                    <td style="text-align: center"><?=status_order($related_orders[$j]['status']);?></td>
                    <td style="text-align: center"><?=format_cash($related_orders[$j]['total_price'] * $related_orders[$j]['qty']);?></td>
                    <td style="text-align: center"><?=$related_orders[$j]['created_at'];?></td>
                </tr>
                <?php
            }
        }
    }
    ?>
</tbody>



                    </table>
                </div>
                   <ul class="pagination" role="navigation">
                                        <?php
                                $total = $IULA->num_rows(" SELECT * FROM `softcards_orders` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("card?"), $from, $total, $sotin1trang) . '</center>';}?>
        </ul> 
            </div>
        </div>

            </div>
    </div>
</div>
   <script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
     
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
  
          const handleRowspan = function () {
            let prevCell;
            let prevCellVal = '';
            let prevCellButton = '';
            let rowSpan = 1;

            // Gắn thêm id table-rowspan vào table
            $("#example1 tbody tr").each(function () {
                let row = $(this);
                let firstCell = row.find('td.dong') // Lấy ra td có class dong;
                let firstCellButton = row.find('td.dong-button') // Lấy ra td có class dong-button (phụ thuộc với class dòng);
                let firstCellVal = firstCell.text();

                if (firstCellVal === prevCellVal) {
                    rowSpan++;
                    if (prevCell) {
                        prevCell.attr("rowspan", rowSpan) // Gán số lượng rowspan vào td tạm class dong;
                        firstCell.remove() // Xóa bỏ html của td class dong được khai báo ban đầu;

                        prevCellButton.attr("rowspan", rowSpan) // Gán số lượng rowspan vào td tạm class dong-button;
                        firstCellButton.remove() // Xóa bỏ html của td class dong-button được khai báo ban đầu;
                    }
                } else {
                    prevCell = firstCell // Gán td dong được khai báo mặc định bên html;
                    prevCellVal = firstCellVal // Gán value của td dong vào biến tạm, dùng để so sánh giá trị;
                    prevCellButton = firstCellButton // Gán td dong-button được khai báo mặc định bên html;
                    rowSpan = 1;
                }
            });
        }

        $(function () {
            handleRowspan();
        })
</script>
<script>
$(document).ready(function() {
    $('body').on('click', '.sc-item-btn', function(e) {
        var token = $("#token").val();
        var ele = $(this);
        var itemId = ele.data('id');
        var type = '';
        var row = '';

        if (ele.hasClass('active')) {
            ele.removeClass('active');
            type = 'remove';
            row = ele.data('id');
            ajaxUrl = "<?= BASE_URL('frontend/softcard/controllers/detele-softcard.php') ?>";
        } else {
            ele.addClass('active');
            type = 'add';
            ajaxUrl = "<?= BASE_URL('frontend/softcard/controllers/add-softcard.php') ?>";
        }

        $.ajax({
            url: ajaxUrl,
            method: "POST",
            data: {
                token: token,
                itemId: itemId,
                type: type,
                row: row
            },
            beforeSend: function() {
            },
            success: function(response) {
                var result = JSON.parse(response);
                $("#thongbao").html(result.messenger);
                if (type == 'add') {
                    ele.data('row', result.row);
                }
                if (result.cart) {
                    $('#shopping-cart-wrapper').html(result.cart);
                }
            }
        });
    });
    // Mã xử lý xóa sản phẩm trực tiếp từ giỏ hàng
    $(document).on("click", ".cart-delete", function() {
        var token = $("#token").val();
        var itemId = $(this).closest("a").attr("data-id");
        $(this).html('<i class="fas fa-times"></i>').prop("disabled", true);
        $.ajax({
            url: "<?= BASE_URL('frontend/softcard/controllers/detele-softcard.php') ?>",
            method: "POST",
            data: {
                token: token,
                itemId: itemId
            },
            success: function(response) {
                var result = JSON.parse(response);
                $("#thongbao").html(result.messenger);
                location.reload();
                if (result.cart) {
                    $("#shopping-cart-wrapper").html(result.cart);
                    
                }
            }
        });
    });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    $('body').on('click', '.button-quantity_up', function(e) {
        e.preventDefault();
        var button = $(this);
        var itemId = button.data('sku');
        var inputField = $("#" + button.data("field"));

        $.ajax({
            url: "<?= BASE_URL('frontend/softcard/controllers/soluong-softcard.php') ?>",
            type: "POST",
            data: {
                action: 'increase',
                id: itemId
            },
            success: function(response) {
                var result = JSON.parse(response);
                if (result.status === 'success') {
                    inputField.val(result.newQty);
                    location.reload();
                }
                $("body").append(result.messenger);
            },
            error: function() {
                console.log("Có lỗi xảy ra khi tăng số lượng!");
            }
        });
    });

    $('body').on('click', '.button-quantity_down', function(e) {
        e.preventDefault();
        var button = $(this);
        var itemId = button.data('sku');
        var inputField = $("#" + button.data("field"));

        $.ajax({
            url: "<?= BASE_URL('frontend/softcard/controllers/soluong-softcard.php') ?>", 
            type: "POST",
            data: {
                action: 'decrease',
                id: itemId
            },
            success: function(response) {
                var result = JSON.parse(response);
                if (result.status === 'success') {
                    inputField.val(result.newQty);
                    location.reload();
                }
                $("body").append(result.messenger);
            },
            error: function() {
                console.log("Có lỗi xảy ra khi giảm số lượng!");
            }
        });
    });
});
</script>



<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");

?>