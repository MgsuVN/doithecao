<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    require_once(__DIR__."/../../../config/userhelpers.php");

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
$account_num = '';
$account_name = '';
$paygate_code = '';
$user_id = '';
if(!empty($_GET['user_id']))
{
    $user_id = xss($_GET['user_id']);
   $where .= " AND `user_id` = '$user_id'";
}
if(!empty($_GET['paygate_code']))
{
    $paygate_code = xss($_GET['paygate_code']);
   $where .= " AND `paygate_code` = '$paygate_code'";
}


if(!empty($_GET['account_name']))
{
    $account_name= xss($_GET['account_name']);
  
        $where .= " AND `account_name` = '$account_name'";
    }
if(!empty($_GET['account_num']))
{
    $account_num= xss($_GET['account_num']);
  
        $where .= " AND `account_num` = '$account_num'";
    }    
    

$danhsachnganhang= " SELECT * FROM `localbanks_user` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Ngân hàng của thành viên </div>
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

<div class="cpanel-wrap">
                <div class="mb-2">
    <div class="form-m1 form-m1_filter">
        <form action="<?=BASE_URL('admin/localbank/list');?>" name="formSearch" method="GET">
            <div class="row row5 rowmb3">
                                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$account_num;?>" name="account_num" placeholder="Số tài khoản">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$account_name;?>" name="account_name" placeholder="Tên tài khoản">
</div>

                                            <div class="col-lg col-md-3 col-6">
    <select name="paygate_code" class="form-control">
                    <option value=""
                     selected="selected" >-- Cổng thanh toán --</option>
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
    <select name="approved" class="form-control">
                    <option value=""
                     selected="selected" >-- Trạng thái --</option>

                                                <option value="0"
                            >Chưa xác thực</option>
                                    <option value="1"
                            >Đã xác thực</option>
                                        </select>
</div>
                                            <div class="col-lg col-md-3 col-6">
    <input class="form-control" value="<?=$user_id;?>" name="user_id" placeholder="Mã khách hàng">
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
                                        <a class="btn btn-danger btn-small m-1 my-md-0" href="<?=BASE_URL('admin/localbank/list');?>">
                        <i class="fa fa-trash"></i>
                        Bỏ lọc
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

        <form action="<?=BASE_URL('admin/localbank/list');?>"
              onsubmit="return confirm('Bạn có chắc chắn thực hiện hành động này?');" method="POST">
            <input type="hidden" name="_token" value="1QwzSMJh1YeafrNAs5uAO8xSFSj836jtaZzKcTp5">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                    <thead>
                    <tr>
                        <th class="text-center">
                            <input type="checkbox" class="mt-1 check-all" value="">
                        </th>
                        <th>Khách hàng</th>
                        <th>Ngân hàng</th>
                        <th>Số TK</th>
                        <th>Chủ TK</th>
                        <th>Chi nhánh</th>
                        <th>Phê duyệt</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                    </thead>
                    <tbody>
                         <?php foreach($IULA->get_list($danhsachnganhang) as $localbanks_user) { ?>  
                                            <tr>
                            <td class="text-center">
                                <input type="checkbox" class="mt-1 check-only" name="check[]"
                                       value="<?=$localbanks_user['id'];?>">
                            </td>
                            <td><?=getUserInfoShort($localbanks_user['user_id'],$IULA);?></td>
                            <td><?=$localbanks_user['paygate_code'];?></td>
                            <td><?=$localbanks_user['account_num'];?></td>
                            <td><?=$localbanks_user['account_name'];?></td>
                            <td></td>
                            <td>
                                <div class="custom-control custom-switch switch-module">
                                    <input type="checkbox" class="custom-control-input Switch" data-table="localbanks_user"
                                           data-id="<?=$localbanks_user['id'];?>" data-col="approved"
                                           id="customSwitch<?=$localbanks_user['id'];?>"
                                            checked >
                                    <label class="custom-control-label" for="customSwitch<?=$localbanks_user['id'];?>"></label>
                                </div>
                            </td>
                            <td><?=$localbanks_user['created_at'];?></td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button style="color:white;" onclick="RemoveRow('<?=$localbanks_user['id'];?>', '<?=$localbanks_user['account_num'];?>')"
                                                        class="my-1 my-lg-0 btn btn-sm_table btn-danger"
                                                        type="button">
                                                        <i
                                                class="fas fa-trash-alt"></i><span class=""></span>
                                            </button>
                                </div>
                            </td>
                        </tr>
                                  <?php }?>
                    
                    </tbody>
                </table>
            </div>
            <div class="row align-items-center justify-content-between mt-3">
                <div class="col-sm-6 mb-2 mb-sm-0">
                    <div class="form-m1">
                        <div class="form">
                            <div class="row row5 rowmb3 justify-content-center justify-content-sm-start">
                                <div class="col-5 col-sm-6 col-md-5 col-lg-4 col-xl-3">
                                    <select name="action" class="form-control">
                                        <option value="" selected="selected">Hành động</option>
                                        <option value="approved">Bật phê duyệt</option>
                                        <option value="unapproved">Bỏ phê duyệt</option>
                                        <option value="delete">Xóa đã chọn</option>
                                    </select>
                                </div>
                                <div class="col-4 col">
                                    <button class="btn btn-primary btn-small" type="submit">
                                        <i class="fas fa-check-circle mr-1"></i>Thực hiện
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="section-pagination">
                        <ul class="pagination" role="navigation">
         <?php
                                $total = $IULA->num_rows(" SELECT * FROM `localbanks_user` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/localbank/list?account_num=$account_num&account_name=$account_name&paygate_code=$paygate_code&approved=&user_id=$user_id&submit=filter&"), $from, $total, $sotin1trang) . '</center>';}?>                                        
    
            </ul>

                    </div>
                </div>
            </div>
        </form>
    </div>



    <!-- /.card-body -->
    </div>
    <!-- /.card -->
    </div>
    <!-- /.col -->
    </div>
    <!-- /.row -->
    </section>
    <!-- /.content -->

        </div>
     <script type="text/javascript">
function RemoveRow(id, name) {
    cuteAlert({
        type: "question",
        title: "CẢNH BÁO",
        message: "Bạn có chắc chắn muốn xóa ngân hàng " + name + " không ?",
        confirmText: "Đồng Ý",
        cancelText: "Hủy"
    }).then((e) => {
        if (e) {
            postRemove(id);
            location.reload();
        }
    })
}


function postRemove(id) {
    $.ajax({
        url: "<?=BASE_URL('backend/localbank/controllers/delete-localbank.php');?>",
        type: 'POST',
        dataType: "JSON",
        data: {
            id: id
        },
        success: function(response) {
            if (response.status == 'success') {
                cuteToast({
                    type: "success",
                    message: "Đã xóa thành công item " + id,
                    timer: 3000
                });
            } else {
                cuteToast({
                    type: "error",
                    message: "Đã xảy ra lỗi khi xoá item " + id,
                    timer: 5000
                });
            }
        }
    });
}

</script>       
   
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>