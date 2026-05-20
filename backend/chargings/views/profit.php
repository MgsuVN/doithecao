<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    
    if (isset($_POST['name']) && $_POST['name'] == 'system') 
{
    $status_cron_ck_nhom_1 = $_POST['auto_fee_1'] == 0 ? 'OFF' : 'ON';
    $status_cron_ck_nhom_2 = $_POST['auto_fee_2'] == 0 ? 'OFF' : 'ON';
    $status_cron_ck_nhom_3 = $_POST['auto_fee_3'] == 0 ? 'OFF' : 'ON';
    $status_cron_ck_nhom_4 = $_POST['auto_fee_4'] == 0 ? 'OFF' : 'ON'; // Sửa auto_fee_3 thành auto_fee_4
    $IULA->update("options", array('value' => $status_cron_ck_nhom_4), "`name` = 'status_cron_ck_nhom_4'");
    $IULA->update("options", array('value' => $status_cron_ck_nhom_3), "`name` = 'status_cron_ck_nhom_3'");
    $IULA->update("options", array('value' => $status_cron_ck_nhom_2), "`name` = 'status_cron_ck_nhom_2'");
    $IULA->update("options", array('value' => $status_cron_ck_nhom_1), "`name` = 'status_cron_ck_nhom_1'");
    use_msg_success_link("Cập nhật thành công!", BASE_URL("admin/chargings/profit"), 1000);    
}
?>

<div class="cpanel-body">
    <div class="row">
        <div class="col-12">
            <div class="cpanel-heading">
                <div class="cpanel-heading_wrap">
                    <div class="heading-title">Các loại thẻ</div>
                    <div class="heading-button">
                        <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới</a>
                    </div>
                </div>
                <div class="cpanel-heading_links">
                    <?php require_once(__DIR__."/../../../backend/chargings/views/heading_links.php"); ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="cpanel-wrap">
        <div class="row row5 mt-0">
            <div class="col-xl-4 col-lg-4">
                <div class="cpanel-card card">
                    <div class="card-body">
                        <div class="form-m1">
                            <div class="row row5">
                                <div class="col-12">
                                    <h6>Cấu hình lãi</h6>
                                </div>
                                <div class="col-12">
                                    <form method="POST" action="<?=BASE_URL("admin/chargings/profit");?>" accept-charset="UTF-8">
                                        <input name="name" type="hidden" class="form-control" value="system">
                                        <div class="position-relative mt-1">
                                            <div class="form-group">
                                                <label for="key" class="col-form-label font-weight-bold">Lấy phí tự động nhóm <?=$IULA->site('ten_nhom_ck_1');?>: </label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_1" value="1" <?=$IULA->site('status_cron_ck_nhom_1') == 'ON' ? 'checked' : '';?> >Có</label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_1" value="0" <?=$IULA->site('status_cron_ck_nhom_1') == 'OFF' ? 'checked' : '';?> >Không</label>
                                            </div>
                                        </div>
                                        <div class="position-relative mt-1">
                                            <div class="form-group">
                                                <label for="key" class="col-form-label font-weight-bold">Lấy phí tự động nhóm <?=$IULA->site('ten_nhom_ck_2');?>: </label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_2" value="1" <?=$IULA->site('status_cron_ck_nhom_2') == 'ON' ? 'checked' : '';?> >Có</label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_2" value="0" <?=$IULA->site('status_cron_ck_nhom_2') == 'OFF' ? 'checked' : '';?> >Không</label>
                                            </div>
                                        </div>
                                        <div class="position-relative mt-1">
                                            <div class="form-group">
                                                <label for="key" class="col-form-label font-weight-bold">Lấy phí tự động nhóm <?=$IULA->site('ten_nhom_ck_3');?>: </label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_3" value="1" <?=$IULA->site('status_cron_ck_nhom_3') == 'ON' ? 'checked' : '';?> >Có</label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_3" value="0" <?=$IULA->site('status_cron_ck_nhom_3') == 'OFF' ? 'checked' : '';?> >Không</label>
                                            </div>
                                        </div>
                                        <div class="position-relative mt-1">
                                            <div class="form-group">
                                                <label for="key" class="col-form-label font-weight-bold">Lấy phí tự động nhóm <?=$IULA->site('ten_nhom_ck_4');?>: </label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_4" value="1" <?=$IULA->site('status_cron_ck_nhom_4') == 'ON' ? 'checked' : '';?> >Có</label>
                                                <label class="radio-inline"><input type="radio" name="auto_fee_4" value="0" <?=$IULA->site('status_cron_ck_nhom_4') == 'OFF' ? 'checked' : '';?> >Không</label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <button type="submit" class="btn btn-warning btn-lg">Lưu cấu hình</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-12">
                <h4>Cấu hình lãi đổi thẻ</h4>
                <p>Bạn cấu hình lãi trên mỗi loại thẻ của từng nhóm <br>
                Ví dụ bạn để lãi là 0.5 chiết khấu ở web mẹ là 10 web bạn tự động set lên 10.5 => bạn lãi 0.5<br>
                Để chức này chạy bạn vào cấu hình tẩy thẻ và bật lấy giá tự động cho nhóm mà bạn muốn tự động lấy chiết khấu <br>
                Hệ thống chỉ cập nhật khi website đã được cron liên kết này: <?=$base_url;?>/cron/dichvudark.php</p>
                
                <div class="tabs-m1">
                    <ul class="nav nav-tabs" style="justify-content: left !important;">
                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#VIETTEL"><strong>Viettel</strong></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#VINAPHONE"><strong>Vinaphone</strong></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#MOBIFONE"><strong>Mobifone</strong></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#VIETNAMOBILE"><strong>Vietnamobile</strong></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#ZING"><strong>Zing</strong></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#GATE"><strong>Gate</strong></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#GARENA"><strong>Garena</strong></a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#VCOIN"><strong>Vcoin</strong></a></li>
                    </ul>
                    <div class="tab-content">
                        <!-- VIETTEL -->
                        <div class="tab tab-pane fade active show" id="VIETTEL">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETTEL' ORDER BY value ASC") as $row_vt) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_vt['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>" 
                                                                       value="<?=$row_vt['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>"
                                                                       value="<?=$row_vt['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>" 
                                                                       value="<?=$row_vt['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>"
                                                                       value="<?=$row_vt['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>" 
                                                                       value="<?=$row_vt['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>"
                                                                       value="<?=$row_vt['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>" 
                                                                       value="<?=$row_vt['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vt['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vt['value'];?>"
                                                                       value="<?=$row_vt['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- VINAPHONE -->
                        <div class="tab tab-pane fade show" id="VINAPHONE">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VINAPHONE' ORDER BY value ASC") as $row_vina) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_vina['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>" 
                                                                       value="<?=$row_vina['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>"
                                                                       value="<?=$row_vina['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>" 
                                                                       value="<?=$row_vina['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>"
                                                                       value="<?=$row_vina['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>" 
                                                                       value="<?=$row_vina['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>"
                                                                       value="<?=$row_vina['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>" 
                                                                       value="<?=$row_vina['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vina['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vina['value'];?>"
                                                                       value="<?=$row_vina['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- MOBIFONE -->
                        <div class="tab tab-pane fade show" id="MOBIFONE">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'MOBIFONE' ORDER BY value ASC") as $row_mobi) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_mobi['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>" 
                                                                       value="<?=$row_mobi['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>"
                                                                       value="<?=$row_mobi['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>" 
                                                                       value="<?=$row_mobi['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>"
                                                                       value="<?=$row_mobi['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>" 
                                                                       value="<?=$row_mobi['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>"
                                                                       value="<?=$row_mobi['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>" 
                                                                       value="<?=$row_mobi['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_mobi['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_mobi['value'];?>"
                                                                       value="<?=$row_mobi['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- VIETNAMOBILE -->
                        <div class="tab tab-pane fade show" id="VIETNAMOBILE">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VIETNAMOBILE' ORDER BY value ASC") as $row_vnmb) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_vnmb['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>" 
                                                                       value="<?=$row_vnmb['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>"
                                                                       value="<?=$row_vnmb['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>" 
                                                                       value="<?=$row_vnmb['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>"
                                                                       value="<?=$row_vnmb['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>" 
                                                                       value="<?=$row_vnmb['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>"
                                                                       value="<?=$row_vnmb['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>" 
                                                                       value="<?=$row_vnmb['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vnmb['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vnmb['value'];?>"
                                                                       value="<?=$row_vnmb['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- ZING -->
                        <div class="tab tab-pane fade show" id="ZING">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'ZING' ORDER BY value ASC") as $row_zing) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_zing['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>" 
                                                                       value="<?=$row_zing['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>"
                                                                       value="<?=$row_zing['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>" 
                                                                       value="<?=$row_zing['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>"
                                                                       value="<?=$row_zing['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>" 
                                                                       value="<?=$row_zing['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>"
                                                                       value="<?=$row_zing['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>" 
                                                                       value="<?=$row_zing['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_zing['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_zing['value'];?>"
                                                                       value="<?=$row_zing['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- GATE -->
                        <div class="tab tab-pane fade show" id="GATE">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GATE' ORDER BY value ASC") as $row_gate) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_gate['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>" 
                                                                       value="<?=$row_gate['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>"
                                                                       value="<?=$row_gate['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>" 
                                                                       value="<?=$row_gate['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>"
                                                                       value="<?=$row_gate['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>" 
                                                                       value="<?=$row_gate['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>"
                                                                       value="<?=$row_gate['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>" 
                                                                       value="<?=$row_gate['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_gate['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_gate['value'];?>"
                                                                       value="<?=$row_gate['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- GARENA -->
                        <div class="tab tab-pane fade show" id="GARENA">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'GARENA' ORDER BY value ASC") as $row_grn) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_grn['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>" 
                                                                       value="<?=$row_grn['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>"
                                                                       value="<?=$row_grn['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>" 
                                                                       value="<?=$row_grn['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>"
                                                                       value="<?=$row_grn['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>" 
                                                                       value="<?=$row_grn['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>"
                                                                       value="<?=$row_grn['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>" 
                                                                       value="<?=$row_grn['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_grn['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_grn['value'];?>"
                                                                       value="<?=$row_grn['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- VCOIN -->
                        <div class="tab tab-pane fade show" id="VCOIN">
                            <div class="form-m1">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mệnh giá</th>
                                                <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_1');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_2');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_3');?></th>
                                                <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                <th>Phạt CK <?=$IULA->site('ten_nhom_ck_4');?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = 'VCOIN' ORDER BY value ASC") as $row_vcoin) { ?>
                                                <tr>
                                                    <td><strong><?=format_cash($row_vcoin['value']);?></strong></td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="lai_nhom_ck_1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>" 
                                                                       value="<?=$row_vcoin['lai_nhom_ck_1'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="phat_ck_nhom1" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>"
                                                                       value="<?=$row_vcoin['phat_ck_nhom1'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="lai_nhom_ck_2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>" 
                                                                       value="<?=$row_vcoin['lai_nhom_ck_2'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="phat_ck_nhom2" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>"
                                                                       value="<?=$row_vcoin['phat_ck_nhom2'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="lai_nhom_ck_3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>" 
                                                                       value="<?=$row_vcoin['lai_nhom_ck_3'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="phat_ck_nhom3" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>"
                                                                       value="<?=$row_vcoin['phat_ck_nhom3'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="lai_nhom_ck_4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>" 
                                                                       value="<?=$row_vcoin['lai_nhom_ck_4'];?>" 
                                                                       placeholder="Phí %"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-row">
                                                            <div class="col-md-12">
                                                                <input type="number" class="form-control FeesAjax" 
                                                                       data-telco="<?=$row_vcoin['telco'];?>" 
                                                                       data-group="phat_ck_nhom4" 
                                                                       data-key="fees" 
                                                                       data-value-price="<?=$row_vcoin['value'];?>"
                                                                       value="<?=$row_vcoin['phat_ck_nhom4'];?>" 
                                                                       placeholder="Phạt CK"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
    $(document).ready(function () {
        $(".FeesAjax").on('input propertychange change', function () {
            $.ajax({
                url: "<?=BASE_URL('backend/chargings/controllers/fees.php');?>",
                type: "post",
                dataType: "json",
                data: {
                    val: $(this).val(),
                    telco: $(this).attr('data-telco'),
                    group: $(this).attr('data-group'),
                    value: $(this).attr('data-value-price'),
                    key: $(this).attr('data-key')
                },
                success: function(response) {
                    if (response.status == 'success') {
                        cuteToast({
                            type: "success",
                            message: response.msg,
                            timer: 5000
                        });
                    } else {
                        cuteToast({
                            type: "error",
                            message: response.msg,
                            timer: 5000
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                }
            });
        });
    });
    </script>
</div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>