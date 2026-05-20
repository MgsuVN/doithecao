<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    
  if(isset($_POST['LAYCHIETKHAU']))
  {   
     require_once(__DIR__."/../../../frontend/chargings/providers/providers.php");
      $charging = new charging($IULA);
      $result = $charging->getfee();
      if(!$result)
     {
    use_msg_error_link("Lấy chiết khấu thất bại vui lòng thử lại!",    BASE_URL('admin/chargings/telcos'), 1000);
     }
      foreach ($result as $getcard)
      { 
         foreach ($IULA->get_list("SELECT * FROM `chiet_khau`") as $listcard) 
         {
             //con vớt thẻ vnmb
             $getcardtelco = $getcard['telco'];
            if($getcard['telco']  =='VNMOBI')
            {
            $getcardtelco = 'VIETNAMOBILE';
           }
            if($listcard['telco'] ==   $getcardtelco && $listcard['value'] == $getcard['value'])
              {
             $IULA->update("chiet_khau", [
            'nhom_ck_1'      => xss($getcard['fees']) ,
            'nhom_ck_2'      => xss($getcard['fees']) ,
            'nhom_ck_3'    => xss($getcard['fees']) ,
            'nhom_ck_4'    => xss($getcard['fees']) ,
        ], " `telco` = '".xss($getcardtelco)."'  AND `value` = '".xss($getcard['value'])."' ");     
            }
         }
      }
        use_msg_success_link("Thành công vui lòng kiểm tra lại 1 lần!",    BASE_URL('admin/chargings/telcos'), 1000);
  }
?>
<div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Các loại thẻ        </div>
                <div class="heading-button">
            <a href="#" class="btn btn-light btn-link font-weight-bold"><i class="fas fa-plus"></i> Thêm mới
            </a>
        </div>
            </div>
            <div class="cpanel-heading_links">
            <?php
                require_once(__DIR__."/../../../backend/chargings/views/heading_links.php");
                ?>
        </div>
    </div>
    </div>
    </div>
     <p>Để bảo trì thẻ, admin set chiết khấu 100 hoặc 0</p>
    <div class="cpanel-wrap">
        <div class="row row5 mt-0">
            <div class="col-12 col-md-12 col-lg-12">
                  <form method="POST" action="<?=BASE_URL('admin/chargings/telcos');?>" accept-charset="UTF-8">
                                  <button type="submit" name="LAYCHIETKHAU"  class="btn btn-success " data-toggle="tooltip" title="Web sẽ set chiết khấu các nhóm bằng với web mẹ lập tức"> 
                                  <i class="ace-icon fa fa-download"></i> Set chiết khấu bằng web mẹ
                                 </button>    </form>
                <h4>Cấu hình phí đổi thẻ</h4>
                <div class="tabs-m1">
                    <ul class="nav nav-tabs" style="justify-content: left !important;">
                                                                                    <li class="nav-item">
                                    <a class="nav-link  active " data-toggle="tab"
                                       href="#VIETTEL">
                                        <strong>Viettel</strong>
                                    </a>
                                </li>
                                                            <li class="nav-item">
                                    <a class="nav-link " data-toggle="tab"
                                       href="#VINAPHONE">
                                        <strong>Vinaphone</strong>
                                    </a>
                                </li>
                                                            <li class="nav-item">
                                    <a class="nav-link " data-toggle="tab"
                                       href="#MOBIFONE">
                                        <strong>Mobifone</strong>
                                    </a>
                                </li>
                                                            <li class="nav-item">
                                    <a class="nav-link " data-toggle="tab"
                                       href="#VIETNAMOBILE">
                                        <strong>Vietnamobile</strong>
                                    </a>
                                </li>
                                                            <li class="nav-item">
                                    <a class="nav-link " data-toggle="tab"
                                       href="#ZING">
                                        <strong>Zing</strong>
                                    </a>
                                </li>
                                                            <li class="nav-item">
                                    <a class="nav-link " data-toggle="tab"
                                       href="#GATE">
                                        <strong>Gate</strong>
                                    </a>
                                </li>
                                                            <li class="nav-item">
                                    <a class="nav-link " data-toggle="tab"
                                       href="#GARENA">
                                        <strong>Garena</strong>
                                    </a>
                                </li>
                                                            <li class="nav-item">
                                    <a class="nav-link " data-toggle="tab"
                                       href="#VCOIN">
                                        <strong>Vcoin</strong>
                                    </a>
                                </li>
                                                                        </ul>
                    <div class="tab-content">
                        
                        
                           <div class="tab tab-pane fade  active  show" id="VIETTEL">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                    <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'VIETTEL' Order  by value asc") as $row_vt) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_vt['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vt['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vt['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vt['telco']."' AND  `value` = '".$row_vt['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vt['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vt['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vt['telco']."' AND  `value` = '".$row_vt['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vt['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vt['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vt['telco']."' AND  `value` = '".$row_vt['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vt['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vt['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vt['telco']."' AND  `value` = '".$row_vt['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
                                             </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                       <div class="tab tab-pane fade  show" id="VINAPHONE">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                     <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'VINAPHONE' Order  by value asc") as $row_vina) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_vina['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vina['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vina['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vina['telco']."' AND  `value` = '".$row_vina['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vina['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vina['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vina['telco']."' AND  `value` = '".$row_vina['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vina['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vina['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vina['telco']."' AND  `value` = '".$row_vina['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                         <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vina['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vina['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vina['telco']."' AND  `value` = '".$row_vina['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
                                             </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                          <div class="tab tab-pane fade  show" id="MOBIFONE">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                     <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'MOBIFONE' Order  by value asc") as $row_mobi) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_mobi['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_mobi['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_mobi['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_mobi['telco']."' AND  `value` = '".$row_mobi['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_mobi['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_mobi['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_mobi['telco']."' AND  `value` = '".$row_mobi['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_mobi['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_mobi['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_mobi['telco']."' AND  `value` = '".$row_mobi['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                         <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_mobi['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_mobi['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_mobi['telco']."' AND  `value` = '".$row_mobi['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
                                             </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                <div class="tab tab-pane fade  show" id="VIETNAMOBILE">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                    <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'VIETNAMOBILE' Order  by value asc") as $row_vnmb) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_vnmb['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vnmb['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vnmb['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vnmb['telco']."' AND  `value` = '".$row_vnmb['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vnmb['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vnmb['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vnmb['telco']."' AND  `value` = '".$row_vnmb['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vnmb['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vnmb['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vnmb['telco']."' AND  `value` = '".$row_vnmb['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vnmb['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vnmb['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vnmb['telco']."' AND  `value` = '".$row_vnmb['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
                                             </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <div class="tab tab-pane fade  show" id="ZING">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                     <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'ZING' Order  by value asc") as $row_zing) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_zing['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_zing['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_zing['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_zing['telco']."' AND  `value` = '".$row_zing['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_zing['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_zing['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_zing['telco']."' AND  `value` = '".$row_zing['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_zing['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_zing['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_zing['telco']."' AND  `value` = '".$row_zing['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_zing['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_zing['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_zing['telco']."' AND  `value` = '".$row_zing['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
                                             </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                 <div class="tab tab-pane fade  show" id="GATE">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                    <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'GATE' Order  by value asc") as $row_gate) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_gate['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_gate['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_gate['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_gate['telco']."' AND  `value` = '".$row_gate['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_gate['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_gate['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_gate['telco']."' AND  `value` = '".$row_gate['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_gate['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_gate['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_gate['telco']."' AND  `value` = '".$row_gate['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                         <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_gate['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_gate['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_gate['telco']."' AND  `value` = '".$row_gate['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
                                             </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <div class="tab tab-pane fade  show" id="GARENA">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                    <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'GARENA' Order  by value asc") as $row_grn) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_grn['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_grn['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_grn['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_grn['telco']."' AND  `value` = '".$row_grn['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_grn['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_grn['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_grn['telco']."' AND  `value` = '".$row_grn['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_grn['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_grn['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_grn['telco']."' AND  `value` = '".$row_grn['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_grn['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_grn['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_grn['telco']."' AND  `value` = '".$row_grn['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
                                             </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                <div class="tab tab-pane fade  show" id="VCOIN">
                                    <div class="form-m1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover table-module mb-0">
                                                <thead>
                                                <tr>
                                                    <th>Mệnh giá</th>
                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                     <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                      <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                </thead>
                                                <tbody>
                                              <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE `telco`  = 'VCOIN' Order  by value asc") as $row_vcoin) 
                                              { ?>
                                                         <tr>
                                                                <td><strong><?=format_cash($row_vcoin['value']);?></strong></td>
                                                                <td>
                                                                    <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vcoin['telco'];?>"
                                                                                           data-group="nhom_ck_1"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vcoin['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vcoin['telco']."' AND  `value` = '".$row_vcoin['value']."'")['nhom_ck_1'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                </td>
                                                                 <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vcoin['telco'];?>"
                                                                                           data-group="nhom_ck_2"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vcoin['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vcoin['telco']."' AND  `value` = '".$row_vcoin['value']."'")['nhom_ck_2'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vcoin['telco'];?>"
                                                                                           data-group="nhom_ck_3"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vcoin['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vcoin['telco']."' AND  `value` = '".$row_vcoin['value']."'")['nhom_ck_3'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                          <td>
                                                                            <div class="form-row">
                                                                                <div class="col-md-12">
                                                                                    <input type="number"
                                                                                           class="form-control FeesAjax"
                                                                                           data-telco="<?=$row_vcoin['telco'];?>"
                                                                                           data-group="nhom_ck_4"
                                                                                           data-key="fees"
                                                                                           data-value-price="<?=$row_vcoin['value'];?>"
                                                                                           value="<?=$IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '".$row_vcoin['telco']."' AND  `value` = '".$row_vcoin['value']."'")['nhom_ck_4'];?>"
                                                                                           placeholder="Phí %"/>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                     </tr>
                                                                      <?php }?>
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
                    // Xử lý lỗi trong trường hợp yêu cầu không thành công
                    console.log(xhr.responseText);
                }
            }).done(function () {

            });
        });
    });
</script>
        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>