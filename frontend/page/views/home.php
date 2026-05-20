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
    
// THỰC HIỆN CHƯƠNG TRÌNH    
    
    $title = $IULA->site('title');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");


?>

<div id="main" class="main">
        <div class="section-banner">
        <div class="swiper" id="slideBanner">
            <div class="swiper-wrapper h-auto">
                
                    <?php foreach($IULA->get_list("SELECT * FROM `sliders` WHERE `status` = '1' ORDER BY sort_order  asc") as $row_slider ){ ?>
                        <div class="swiper-slide h-auto" style="--color-slider: <?=$IULA->site('slide_color');?>, <?=$IULA->site('slide_color');?>">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-md-6 order-2 order-md-1">
                                        <h3 class="section-banner_title">
                                          <?=$row_slider['slider_name'];?>
                                        </h3>
                                        <p class="section-banner_desc">
                                             <?=$row_slider['slider_text'];?>
                                        </p>
                                        <div class="section-banner_button">
                                            <a href="<?=strpos($row_slider['slider_btn_url'], 'http') ? $row_slider['slider_btn_url'] : $base_url . $row_slider['slider_btn_url'];?>" class="btn btn-light font-weight-bold px-4">
                                              <?=$row_slider['slider_btn_text'];?>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 order-1 order-md-2">
                                        <div class="section-banner_image">
                                            <a href="<?=strpos($row_slider['slider_image'], 'http') ? $row_slider['slider_image'] : $base_url . $row_slider['slider_image'];?>"
                                               class="d-inline-block">
                                                <img src="<?=strpos($row_slider['slider_image'], 'http') ? $row_slider['slider_image'] : $base_url . $row_slider['slider_image'];?>"
                                                     alt="<?=$row_slider['slider_name'];?>">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php }?> 
                           </div>
            <div class="slide-button-prev"><i class="fal fa-angle-left"></i></div>
            <div class="slide-button-next"><i class="fal fa-angle-right"></i></div>
        </div>
    </div>
            <div class="section-gap">
            <div class="container">
                <div class="description mb-3">
    <div class="text-center title">
      <?=$IULA->site('title_doithecao');?>
    </div>
       <?=base64_decode($IULA->site('thongbao'));?>
</div>
<div class="form-m1">
    <div id="thongbao"></div>
    <input type="hidden" id="token" value="<?=isset($_SESSION['login']) ? $getUser['token'] : '';?>">
    <div id="createRow">
        <div class="gachthe" data-row="1">
            <div class="row-item row row5 rowmb3">
                <div class="col-lg-3 col-sm-12 col-12" id="theCao">
                    <select id="telco" class="telco form-control" data-row="1">
                        <?php
                        $list_loaithe = $IULA->get_list("SELECT DISTINCT name, telco, id FROM `chiet_khau` WHERE `name` != '' ORDER BY id ASC");
                        foreach ($list_loaithe as $loaithe) {
                        ?>
                            <option data-send-value="1" value="<?=$loaithe['telco'];?>">
                                <?=$loaithe['name'];?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="position-relative form-icon form-icon_right">
                        <input type="text" id="pin" class="pin form-control" data-row="1" placeholder="Nhập mã thẻ cào">
                        <button type="button" class="copy-value form-button">
                            <i class="fas fa-paste"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="position-relative form-icon form-icon_right">
                        <input type="text" id="seri" class="serial form-control" data-row="1" placeholder="Nhập số serial thẻ">
                        <button type="button" class="copy-value form-button">
                            <i class="fas fa-paste"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-10 col-9" id="menhGia">
                    <select class="form-control charging-amount" id="menhgia" data-row="1">
                        <option value="">--- Mệnh giá ---</option>
                        <?php
                        $i = 1;
                        $userNhomCk = isset($getUser['nhom_ck']) ? $getUser['nhom_ck'] : 'nhom_ck_1';
                        foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETTEL' ORDER BY value ASC") as $chiet_khau) {
                            $nhomCkKey = $userNhomCk;
                            $thucnhan = isset($chiet_khau[$nhomCkKey]) 
                                ? $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau[$nhomCkKey] / 100))
                                : $chiet_khau['value'];
                        ?>
                            <option value="<?= $chiet_khau['value'] ?>" data-index="<?= $i++ ?>">
                                <?= number_format($chiet_khau['value'], 0, ',', ',') ?>đ - Thực nhận <?= number_format($thucnhan, 0, ',', ',') ?> đ
                            </option>
                        <?php } ?>
                        <optgroup label="Nếu sai sẽ mất giá trị thẻ"></optgroup>
                    </select>
                    <?php
                    foreach ($list_loaithe as $loaithe) {
                        $menhgia_list = $IULA->get_list("SELECT value FROM `chiet_khau` WHERE `telco` = '" . $IULA->real_escape_string($loaithe['telco']) . "' ORDER BY value ASC");
                        $menhgia_array = array_column($menhgia_list, 'value');
                        $menhgia_string = implode(',', $menhgia_array);
                    ?>
                        <input type="hidden" class="defaultAmount"
                               data-telco="<?=$loaithe['telco'];?>"
                               data-amount="<?=$menhgia_string;?>">
                    <?php } ?>
                </div>
                <div class="col-lg-1 col-sm-2 col-3 text-right">
                    <button type="button" id="btnAddChild" class="btn btn-small btn-success addRow">
                        <i class="fas fa-plus-circle"></i> Thêm
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-2">
        <button type="submit" id="NapTheAuto" class="btn btn-theme_secondary btn-lg">
            <i class="fas fa-upload"></i> Gửi thẻ cào
        </button>
    </div>
</div>

<div class="section-gap">
    <div class="description mb-3">
        <div class="text-center sub-title">
            BẢNG PHÍ ĐỔI THẺ CÀO
        </div>
    </div>
    <div class="tabs-m1">
        <ul class="nav nav-tabs">
            <?php 
            $first = true;
            foreach ($list_loaithe as $loaithe) { 
            ?>
                <li class="nav-item">
                    <a data-toggle="tab" class="nav-link <?= $first ? 'active' : '' ?>" href="#discount-<?=$loaithe['telco'];?>">
                        <?=$loaithe['name'];?>
                    </a>
                </li>
            <?php 
                $first = false;
            } ?>
        </ul>
        <div class="tab-content section-tab_content">
            <?php 
            $first = true;
            foreach ($list_loaithe as $loaithe) { 
            ?>
                <div class="table-responsive tab-pane fadess in <?= $first ? 'active' : '' ?>"
                     id="discount-<?=$loaithe['telco'];?>">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-module">
                            <thead>
                                <tr>
                                    <th class="text-center">Nhóm</th>
                                    <?php 
                                    foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '" . $IULA->real_escape_string($loaithe['telco']) . "' ORDER BY value ASC") as $menhgia) { 
                                    ?>
                                        <th class="text-center"><?=format_cash($menhgia['value']);?>đ</th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <tr <?= isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_1' ? 'class="text-success"' : '' ?>>
                                        <td class="text-xs-nowrap text-center font-weight-bold"><?= $IULA->site('ten_nhom_ck_1') ?></td>
                                        <?php 
                                        foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '" . $IULA->real_escape_string($loaithe['telco']) . "' ORDER BY value ASC") as $chiet_khau) { 
                                        ?>
                                            <td><?= $chiet_khau['nhom_ck_1'] ?>%</td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <tr <?= isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_2' ? 'class="text-success"' : '' ?>>
                                        <td class="text-xs-nowrap text-center font-weight-bold"><?= $IULA->site('ten_nhom_ck_2') ?></td>
                                        <?php 
                                        foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '" . $IULA->real_escape_string($loaithe['telco']) . "' ORDER BY value ASC") as $chiet_khau) { 
                                        ?>
                                            <td><?= $chiet_khau['nhom_ck_2'] ?>%</td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <tr <?= isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_3' ? 'class="text-success"' : '' ?>>
                                        <td class="text-xs-nowrap text-center font-weight-bold"><?= $IULA->site('ten_nhom_ck_3') ?></td>
                                        <?php 
                                        foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '" . $IULA->real_escape_string($loaithe['telco']) . "' ORDER BY value ASC") as $chiet_khau) { 
                                        ?>
                                            <td><?= $chiet_khau['nhom_ck_3'] ?>%</td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <tr <?= isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_4' ? 'class="text-success"' : '' ?>>
                                        <td class="text-xs-nowrap text-center font-weight-bold"><?= $IULA->site('ten_nhom_ck_4') ?></td>
                                        <?php 
                                        foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '" . $IULA->real_escape_string($loaithe['telco']) . "' ORDER BY value ASC") as $chiet_khau) { 
                                        ?>
                                            <td><?= $chiet_khau['nhom_ck_4'] !== null ? $chiet_khau['nhom_ck_4'] . '%' : '-' ?></td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php 
                $first = false;
            } ?>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $('#telco').change(function() {
        var telco = $(this).val();
        var menhgiaSelect = $('#menhgia');
        menhgiaSelect.empty();
        menhgiaSelect.append('<option value="">--- Mệnh giá ---</option>');
        var defaultAmount = $('.defaultAmount[data-telco="' + telco + '"]').data('amount');
        if (defaultAmount) {
            var amounts = defaultAmount.split(',');
            var i = 1;
            amounts.forEach(function(amount) {
                var thucnhan = amount; 
                menhgiaSelect.append(
                    '<option value="' + amount + '" data-index="' + i++ + '">' +
                    amount.replace(/\B(?=(\d{3})+(?!\d))/g, ',') + 'đ - Thực nhận ' + thucnhan.replace(/\B(?=(\d{3})+(?!\d))/g, ',') + ' đ' +
                    '</option>'
                );
            });
            menhgiaSelect.append('<optgroup label="Nếu sai sẽ mất giá trị thẻ"></optgroup>');
        }
    });
});
</script>
<script type="text/javascript">

 function addCommas(nStr) {
            nStr += '';
            x = nStr.split('.');
            x1 = x[0];
            x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + ',' + '$2');
            }
            return x1 + x2;
        }

        $(document).ready(function () {
            var send_value = $('option:selected', '.telco').attr('data-send-value');
            var data_row = $('.telco').attr('data-row');

            if (send_value === 0) {
                $(".charging-amount[data-row=" + data_row + "]").hide();
            } else {
                $(".charging-amount[data-row=" + data_row + "]").show();
            }

            $(document).on('change', 'select.telco', function () {
                var data_row = $(this).attr('data-row');
                var send_value = $('option:selected', '.telco[data-row=' + data_row + ']').attr('data-send-value');

                if (send_value === 0) {
                    $(".charging-amount[data-row=" + data_row + "]").hide();
                } else {
                    $(".charging-amount[data-row=" + data_row + "]").show();
                }
            });

            $(document).on('change', 'select.telco', function() {

                    var rowID = $(this).attr('data-row');
                    var defaultAmount = $('.defaultAmount[data-telco=' + $(this).val() + ']').attr('data-amount');
                    var lsAmount = defaultAmount.split(',');
                    var option = '<option value="">-- Mệnh giá --</option>';
                    var telco = $(this).val();
                    var data = {
                        "VIETTEL": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETTEL' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETTEL' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETTEL' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETTEL' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "ZING": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'ZING' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'ZING' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'ZING' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'ZING' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "MOBIFONE": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'MOBIFONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'MOBIFONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'MOBIFONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'MOBIFONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "VINAPHONE": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VINAPHONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VINAPHONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VINAPHONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VINAPHONE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "VNMOBI": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETNAMOBILE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETNAMOBILE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETNAMOBILE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETNAMOBILE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "GATE": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GATE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GATE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GATE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GATE' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "VCOIN": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "GARENA": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GARENA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GARENA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GARENA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GARENA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "APPOTA": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'APPOTA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'APPOTA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'APPOTA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'APPOTA' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        },
                        "SCOIN": {
                            "1": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'SCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_1'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "2": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'SCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_2'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "3": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'SCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_3'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                            "4": {
                                <?php if ($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                    <?php foreach ($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'SCOIN' ORDER  BY value ASC  ") as $chiet_khau) {
                                        $thucnhan = $chiet_khau['value'] - ($chiet_khau['value'] * ($chiet_khau['nhom_ck_4'] / 100));
                                    ?> "<?= $chiet_khau['value'] ?>": <?= $thucnhan ?>,
                                    <?php } ?>
                                <?php } ?>
                            },
                        }
                    };
                    var your_group = "<?php
                                        echo isset($getUser['nhom_ck'])
                                            ? ($getUser['nhom_ck'] == 'nhom_ck_1' ? 1 : ($getUser['nhom_ck'] == 'nhom_ck_2' ? 2 : ($getUser['nhom_ck'] == 'nhom_ck_3' ? 3 : ($getUser['nhom_ck'] == 'nhom_ck_4' ? 4 : 1))))
                                            : 1;
                                        ?>";
                    var note = "- Thực nhận ";
                    $.each(lsAmount, function(index, value) {

                        if (!isNaN(data[telco][your_group][value])) {
                            var receive_amount = data[telco][your_group][value];
                            option += '<option value="' + value + '">' + addCommas(value) + ' đ ' + note + addCommas(receive_amount) + 'đ</option>';
                        } else {
                            option += '<option value="' + value + '">' + addCommas(value) + ' đ</option>';
                        }


                    });
                    $(".charging-amount[data-row=" + rowID + "]").html(option);
                });




            let elmWrapper = $('#createRow');
            $('#createRow').on('click', '.addRow', function () {
                var totalRow = $('#createRow .gachthe').length;
                  if (totalRow > 15) 
                  {
                  return  Swal.fire("Thông báo", "Chỉ Cho Phép Gửi Tối Đa 15 Thẻ 1 Lần", "warning");
                   }
                let theCaoSelect = $(this).closest('.row-item').find('#theCao'),
                    theCaoIndexSelected = theCaoSelect.find('option:selected').attr('data-index'),
                    theCaoRender = $(this).closest('.row-item').find('#theCao').clone();

                theCaoRender.find('option').attr('selected', false);
                theCaoRender.find('option[data-index=' + theCaoIndexSelected + ']').attr('selected', true);

                let menhGiaSelect = $(this).closest('.row-item').find('#menhGia'),
                    menhGiaIndexSelected = menhGiaSelect.find('option:selected').attr('data-index'),
                    menhGiaRender = $(this).closest('.row-item').find('#menhGia').clone();
                var data_row = Date.now();

                menhGiaRender.find('select').attr('data-row', data_row);
                theCaoRender.find('select').attr('data-row', data_row);
                menhGiaRender.find('option').attr('selected', false);
                menhGiaRender.find('option[data-index=' + menhGiaIndexSelected + ']').attr('selected', true);
                var place_code = "Mã thẻ";
                var place_seri = "Seri";
                let rowRender = `<div class="gachthe" data-row="${data_row}">
                <div class="row-item row row5 rowmb3">
                            <div class="col-lg-3 col-sm-12 col-12">
							    ${theCaoRender[0].innerHTML}
							 </div>
							<div class="col-lg-3 col-sm-6 col-12">
							    <div class="position-relative form-icon form-icon_right">
								    <input type="text" class="pin form-control" data-row="${data_row}"  id="pin" placeholder="${place_code}">
                                    <button type="button" class="copy-value form-button">
                                        <i class="fas fa-paste"></i>
                                    </button>
								</div>
							</div>
							<div class="col-lg-3 col-sm-6 col-12">
							    <div class="position-relative form-icon form-icon_right">
								    <input type="text" class="serial form-control" data-row="${data_row}" id="seri" placeholder="${place_seri}">
                                    <button type="button" class="copy-value form-button">
                                        <i class="fas fa-paste"></i>
                                    </button>
								</div>
							</div>
							<div class="col-lg-2 col-sm-10 col-9">
							    ${menhGiaRender[0].innerHTML}
							</div>
							<div class="col-lg-1 col-sm-2 col-3 text-right">
								<button type="button" class="btn btn-small btn-danger deleteRow" id="deletecard_${data_row}"  >
									<i class="fas fa-trash-alt"></i>
								</button>
							</div>
						</div>`;
                elmWrapper.append(rowRender);
                
            })
            $(document).on("click", "button[id^='deletecard_']", function() {
            var itemId = $(this).attr("id").split("_")[1];
           $('.gachthe[data-row="' + itemId + '"]').remove();
          });
        });
$("#NapTheAuto").click(function() {
    proccessListOrderCardBuy();
});

function proccessListOrderCardBuy() {
    var lstDataSubmit = [];
    var i = 1;
    $('#createRow .gachthe').each(function() {
        var dataRow = $(this).data('row');
        var dataOne = {
            telco: $('select.telco[data-row="' + dataRow + '"] :selected').val(),
            amount: $('select.charging-amount[data-row="' + dataRow + '"] :selected').val() != undefined ?
                $('select.charging-amount[data-row="' + dataRow + '"] :selected').val() : '',
            type: $('select.telco[data-row="' + dataRow + '"] :selected').data('type'),
            code: $('input.pin[data-row="' + dataRow + '"]').val(),
            serial: $('input.serial[data-row="' + dataRow + '"]').val(),
        };
        lstDataSubmit.push(dataOne);
    });
    if (lstDataSubmit.length > 0) {
        $.ajax({
            url: "<?=BASE_URL('frontend/chargings/controllers/chargingws.php');?>",
            type: 'POST',
            data: {
                data: lstDataSubmit,
                type: 'NapTheAuto',
                token: $("#token").val(),
            },
            beforeSend: function() {
                $('#NapTheAuto').prop('disabled', true);
            },
            success: function(res) {
                $('#NapTheAuto').prop('disabled', false);
                $("#thongbao").html(res);
                var str2 = "alert-success";
                if (res.indexOf(str2) != -1) {
                setTimeout(function() {
                        window.location.href = '<?=BASE_URL('doithecao');?>';
                    }, 5000);
                }
            }
        });
    }
}
</script>
            
            </div>
        </div>
         <div class="section-gap">
        <div class="container">
            <div class="description mb-3 text-center">
                <h3 class="title"><?= htmlspecialchars($IULA->site('title_muathecao')); ?></h3>
                <p><?= base64_decode($IULA->site('notice_muathe')); ?></p>
            </div>
            <div class="row">
                <?php 
                $products = $IULA->get_list("SELECT * FROM `softcard_products` WHERE `status` = 'ON' ORDER BY id ASC");
                if (!empty($products)) {
                    foreach ($products as $product) { 
                        // Xử lý hình ảnh
                        $imageUrl = strpos($product['image'], 'http') !== false ? 
                                    $product['image'] : BASE_URL($product['image']);
                        ?>
                        <div class="col-xl-2 col-md-3 col-4 mb-3">
                            <?php
                            $slugName = trim((string)$product['name']);
                            if (function_exists('mb_strtolower')) {
                                $slugName = mb_strtolower($slugName, 'UTF-8');
                            } else {
                                $slugName = strtolower($slugName);
                            }
                            $vnMap = array(
                                'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a',
                                'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e',
                                'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i',
                                'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o',
                                'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u',
                                'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y',
                                'đ'=>'d'
                            );
                            $slugName = strtr($slugName, $vnMap);
                            $slugName = preg_replace('/[^a-z0-9]+/i', '-', $slugName);
                            $slugName = trim($slugName, '-');
                            $cardDetailUrl = BASE_URL('card/the-' . $slugName);
                            ?>
                            <a href="<?= $cardDetailUrl; ?>" class="card-product card text-center">
                                <div class="card-image">
                                    <img src="<?= $imageUrl; ?>" 
                                         alt="<?= $product['name']; ?>" 
                                         class="img-fluid" style="max-height: 80px;">
                                </div>
                                <div class="card-title mt-2">
                                    <?= $product['name']; ?>
                                </div>
                            </a>
                        </div>
                    <?php } 
                } else { ?>
          
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="section-gap">
            <div class="container">
                <div class="description mb-3">
                    <div class="text-center title">
                    <?=($IULA->site('title_recharge'));?>
                    </div>
                    <?=base64_decode($IULA->site('notice_recharge'));?>
                </div>
                <div class="row rowmb10 row15 row-cols-xl-7 row-cols-lg-6 row-cols-md-4 row-cols-3">
                     <?php foreach($IULA->get_list("SELECT * FROM `rechargews_cat` WHERE `status` = '1'  ORDER BY sort DESC limit 12") as $dichvuright) { ?>
                                            <div class="col">
                            <a href="<?=BASE_URL("");?>recharge/<?=$dichvuright['slug'];?>" class="card-topup card">
                                <div class="card-image">
                                    <img src="<?=BASE_URL("");?><?=$dichvuright['image'];?>" alt="">
                                </div>
                                <div class="card-title">
                                    <?=$dichvuright['name'];?>
                                </div>
                            </a>
                        </div>
                        <?php }?>
                        
                                    </div>
            </div>
        </div>

 <div class="section-gap overflow-hidden">
            <div class="container">
                <div class="description mb-3">
                    <div class="text-center title">
                        Tin tức và sự kiện
                    </div><br>
                </div>
                <div class="row row25 rowmb15">
                    
                        <?php foreach($IULA->get_list("SELECT * FROM `news` WHERE `status_home` = '1'  AND `status` = '1' ORDER BY id DESC limit 12") as $row) { ?>
                    
                                            <div class="col-xl-3 col-md-4 col-sm-4 col-6">
                            <div class="article-item article-item_noshadow">
                                <div class="article-item_header">
                                    <a href="<?=BASE_URL('news/'.$row['news_slug']);?>">
                                        <img src="<?=strpos($row['image'], 'http') ? $row['image'] : BASE_URL('') . $row['image'];?>"
                                             alt=" <?=$row['title'];?>">
                                    </a>
                                </div>
                                <div class="article-item_body">
                                    <a href="<?=BASE_URL('news/'.$row['news_slug']);?>">
                                         <?=$row['title'];?>
                                    </a>
                                </div>
                            </div>
                        </div>
         <?php }?>
    </div>
      </div>
            </div>
        </div>
   <?php if($IULA->site('globalpopup') == 'ON') { ?>

<div id="global-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Thông báo</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body">
                 <?=$IULA->site('notice_popup');?>
            </div>
            <div class="modal-footer">
                   <form method="POST" action="<?=BASE_URL('');?>" accept-charset="UTF-8"> 
                   <button type="submit" id="close-hourly"  class="btn btn-warning">Đóng <?=timeAgo2($IULA->site('time_off_modal'));?></button>
                           </form>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Đóng</button>
            </div>
        </div>

    </div>
</div>

 <script>
 window.onload = function() {
    var modalLastClosed = localStorage.getItem('modalLastClosed');
    var delayTime =  <?=$IULA->site('time_off_modal');?> * 1000; 
    if (!modalLastClosed || Date.now() - modalLastClosed > delayTime) {
        $('#global-modal').modal('show');
    }
};

$('#close-hourly').on('click', function() {
    localStorage.setItem('modalLastClosed', Date.now());
});

 </script>
    <?php }?>
<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>