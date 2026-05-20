<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
  ?> 
   <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Nhà cung cấp rút tiền auto</div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/paygate/views/heading_links.php");
                ?>
                
        
        </div>
    </div>                </div>
            </div>
<p>Admin cần cấu hình thông tin api trong mục cấu hình, nạp qua api ngân hàng chỉ hỗ trợ vietcombank</p>
                <div class="cpanel-wrap">
        <div class="row row5 mt-0">
            <div class="col-12 col-md-12 col-lg-12">
                                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                        <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Mã NCC</th>
                            <th>Hỗ trợ rút</th>
                            <th>Hỗ trợ nạp</th>
                            <th>Hành động</th>
                        </tr>
                        </thead>
                        <tbody>
                     <?php foreach($IULA->get_list(" SELECT * FROM `paygate_vendors`  ") as $listpaygate_vendors) { ?>                             
                     <tr>
                                    <td><?=$listpaygate_vendors['name'];?></td>
                                    <td><?=$listpaygate_vendors['code'];?></td>
                                    <td><?=$listpaygate_vendors['support_withdraw'];?></td>
                                    <td><?=$listpaygate_vendors['support_deposit'];?></td>
                                    <td>
                                    <a href="<?=BASE_URL("admin/paygate/vendors-edit");?>/<?=$listpaygate_vendors['code'];?>">
                                            <button class="my-1 my-lg-0 btn btn-sm_table btn-warning"><i
                                                        class="fas fa-edit"></i> Cấu hình
                                            </button>
                                    </a>
                                    </td>
                                </tr>
                                 <?php }?>  
                              
                                   
                             
                                                                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
            </div>
        
        <?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>