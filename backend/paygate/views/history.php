<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");

$sotin1trang = 20 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;


$where = ' `id` > 0 ';

    

$paygates_logs= " SELECT * FROM `paygates_logs` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Lịch sử ngân hàng admin</div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/chargings/views/heading_links.php");
                ?>
        </div>
    </div>                </div>
            </div>
                <div class="modal fade modal-module" id="ChargingModal">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div id="CharigngAjaxContent"></div>
            </div>
        </div>
    </div>
<p>Lịch sử này có thể không chính xác 100% anh em sử dụng api nạp/ rút thì nên check lịch sử bên web api</p>
 <div class="cpanel-wrap">
                <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL('admin/paygate/history');?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="" name="account_num" placeholder="Số tài khoản">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="" name="order_code" placeholder="Hóa đơn">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="" name="trans_id" placeholder="order.trans_id">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <select name="bank_code" class="form-control">
                    <option value=""
                     selected="selected" >-- admin.bank_code --</option>

                                                <option value="Localbank_VIETCOMBANK"
                            >VIETCOMBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_BIDV"
                            >BIDV TỰ ĐỘNG</option>
                                    <option value="Localbank_VIETINBANK"
                            >VIETINBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_AGRIBANK"
                            >AGRIBANK  - HAY LỖI CÓ THỂ RÚT SẼ CHẬM</option>
                                    <option value="Localbank_SACOMBANK"
                            >SACOMBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_DONGABANK"
                            >DONGABANK TỰ ĐỘNG</option>
                                    <option value="Localbank_VPBANK"
                            >VPBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_TPBANK"
                            >TPBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_MB"
                            >MB BANK - HAY LỖI CÓ THỂ RÚT SẼ CHẬM</option>
                                    <option value="Localbank_EXIMBANK"
                            >EXIMBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_SEABANK"
                            >SEABANK TỰ ĐỘNG</option>
                                    <option value="Localbank_KIENLONGBANK"
                            >KIENLONGBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_TECHCOMBANK"
                            >TECHCOMBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_ABBANK"
                            >ABBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_SAIGONBANK"
                            >SAIGONBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_VIETBANK"
                            >VIETBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_MSB"
                            >MSB TỰ ĐỘNG</option>
                                    <option value="Localbank_CIMB"
                            >CIMB TỰ ĐỘNG</option>
                                    <option value="Localbank_VAB"
                            >VAB TỰ ĐỘNG</option>
                                    <option value="Localbank_VIB"
                            >VIB TỰ ĐỘNG</option>
                                    <option value="Localbank_SCB"
                            >SCB TỰ ĐỘNG</option>
                                    <option value="Localbank_CAKE"
                            >CAKE TỰ ĐỘNG</option>
                                    <option value="Localbank_IBK"
                            >IBK TỰ ĐỘNG</option>
                                    <option value="Localbank_VRB"
                            >VRB TỰ ĐỘNG</option>
                                    <option value="Localbank_NASB"
                            >NASB TỰ ĐỘNG</option>
                                    <option value="Localbank_VIETCAPITAL"
                            >VIETCAPITAL  TỰ ĐỘNG</option>
                                    <option value="Localbank_BVB"
                            >BVB TỰ ĐỘNG</option>
                                    <option value="Localbank_LPB"
                            >LPB TỰ ĐỘNG</option>
                                    <option value="Localbank_PVCOMBANK"
                            >PVCOMBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_OCEANBANK"
                            >OCEANBANK TỰ ĐỘNG</option>
                                    <option value="Localbank_GPB"
                            >GPB TỰ ĐỘNG</option>
                                    <option value="Localbank_NAMABANK"
                            >NAMABANK TỰ ĐỘNG</option>
                                    <option value="Localbank_HDB"
                            >HDB TỰ ĐỘNG</option>
                                    <option value="Localbank_OCB"
                            >OCB TỰ ĐỘNG</option>
                                    <option value="Localbank_MHB"
                            >MHB TỰ ĐỘNG</option>
                                    <option value="Localbank_NCB"
                            >NCB TỰ ĐỘNG</option>
                                    <option value="Localbank_ACB"
                            >ACB TỰ ĐỘNG</option>
                                    <option value="Momo"
                            >MOMO(ĐANG HỖ TRỢ RÚT TỐI ĐA 500.000VND /LỆNH )</option>
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="" name="description" placeholder="Nội dung">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <div class="position-relative z-index-2">
        <input class="form-control" value="06-07-2023" name="from_date" type="date">
        <div class="icon-ios"></div>
    </div>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <div class="position-relative z-index-2">
        <input class="form-control" value="06-07-2023" name="to_date" type="date">
        <div class="icon-ios"></div>
    </div>
</div>
                                                    <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
                    <button class="btn btn-primary btn-small m-1 my-md-0" type="submit" name="submit" value="filter">
                        <span class="fal fa-search"></span>
                        Tìm kiếm
                    </button>
                                            <button class="btn btn-success btn-small m-1 my-md-0"
                                type="submit" name="submit" value="excel">
                            <i class="fas fa-file-excel"></i>
                        </button>
                                        <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/paygate/history');?>">
                        <i class="fa fa-trash"></i>
                        Bỏ lọc
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Loại</th>
                        <th>Số tiền</th>
                        <th>Mã ngân hàng</th>
                        <th>Tài khoản</th>
                        <th>Nội dung</th>
                        <th>Mã giao dịch</th>
                        <th>Ngày</th>
                    </tr>
                    </thead>
                    <tbody>
                          <?php foreach($IULA->get_list($paygates_logs) as $logs) { ?>  
                        
                                            <tr>
                            <td><?=$logs['order_code'];?></td>
                            <td><?=$logs['type'];?></td>
                            <td><?=format_cash($logs['pay_amount']);?>đ</td>
                            <td><?=$logs['bank_code'];?></td>
                            <td><?=$logs['account_num'];?></td>
                            <td><?=$logs['description'];?></td>
                            <td><?=$logs['payment_trans_id'];?></td>
                            <td><?=$logs['created_at'];?></td>
                        </tr>
                    
                               <?php }?>        
                    </tbody>
                </table>
            </div>
            <div class="row align-items-center justify-content-between mt-3">
                <div class="col-sm-6 mb-2 mb-sm-0">
                </div>
                <div class="col-sm-6">
                    <div class="section-pagination float-right">
                        <ul class="pagination" role="navigation">
          <?php
                                $total = $IULA->num_rows(" SELECT * FROM `paygates_logs` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/paygate/history&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
         
            </ul>

                    </div>
                </div>
            </div>
        </form>
    </div>

        </div>
   
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>