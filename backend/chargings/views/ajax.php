
<?php
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    require_once(__DIR__."/../../../models/is_admin.php");
   if(empty($_GET['id']))
   {  
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
   }
    $id_chargings  = xss($_GET['id']);
    
    $card = $IULA->get_row(" SELECT * FROM `chargings` WHERE `id` = '$id_chargings'  ");
    
    if(!$card)
    {
    require_once(__DIR__."/../../../frontend/page/views/404.php");    
    die();
    }
    $chargings_log= $IULA->get_row(" SELECT * FROM `chargings_log` WHERE `charging_id` = '".$card['id']."'  ");

 ?>
<script type="205baf12936b1fc8183564ed-text/javascript">
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

<form method="POST" action="<?=BASE_URL("admin/chargings/doithecao");?>" accept-charset="UTF-8">
<input name="id_chargings" type="hidden" value="<?=$card['id'];?>">    
<div class="modal-header">
    <h5 class="modal-title" id="CharginModalTitle">ID: <?=$card['id'];?> NCC: <?=$card['provider_trans_id'];?> , Khách: <?=$IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$card['user_id']."' ")['name'];?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div id="modalContent" class="modal-body">
    <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="custom-content-below-home-tab" data-toggle="pill"
               href="#custom-content-below-home" role="tab" aria-controls="custom-content-below-home"
               aria-selected="true">Xử lý thẻ</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="custom-content-below-users-tab" data-toggle="pill"
               href="#custom-content-below-users" role="tab" aria-controls="custom-content-below-users"
               aria-selected="false">Lịch sử kết nối</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="custom-content-below-payment-tab" data-toggle="pill"
               href="#custom-content-below-payment" role="tab" aria-controls="custom-content-below-payment"
               aria-selected="false">Thanh toán</a>
        </li>
    </ul>
    <div class="tab-content" id="custom-content-below-tabContent" style="padding-top: 25px">
        <div class="tab-pane fade active show" id="custom-content-below-home" role="tabpanel"
             aria-labelledby="custom-content-below-home-tab">
             <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-module mb-0">
                <tbody>
                    <thead>
                <tr>
                    <th>Mạng</th>
                    <th>Mã nạp/Serial</th>
                    <th>Trạng thái</th>
                    <th>Khai/Thực</th>
                    <th>Phí</th>
                    <th>Số tiền</th>
                    <th>Hành động</th>
                </tr>
                 </thead>
                <tr>
                    <td><?=$card['telco'];?></td>
                    <td><strong><?=$card['code'];?></strong> <br><?=$card['serial'];?></td>
                    <td><?=status_chargings($card['status']);?></td>
                    <td><?=format_cash($card['post_value']);?> đ<br>
                     <span class="text-success"><?=format_cash($card['real_value']?? 0 );?> đ</span>
                    </td>
                    <td><?=$card['fees'];?> %</td>
                    <td><?=format_cash($card['amount']??  0);?> đ</td>
                    <td>
                        <button type="submit" name="submit" value="XOATHE" class="btn btn-danger btn-sm">Xoá thẻ</button>
                        <button type="submit" name="submit" class="btn btn-info btn-sm" data-toggle="tooltip" value="RESET"
                                title="Phục hồi lại thẻ sau khi đã xử lý, khách sẽ bị truy thu lại tiền">Phục hồi
                        </button>
                    </td>
                </tr>
                </tbody>
            </table>
            </div>
            <div class="position-relative mt-1">
                <label for="admin_note" class="col-form-label font-weight-bold">Cộng tiền phục hồi thẻ:</label>
                <input type="radio" name="restore" value="no" checked>Không
                <input type="radio" name="restore" value="yes">Có (Hệ thống sẽ cộng tiền bất chấp đã tồn tại giao dịch
                trước đó)
            </div>
            <div class="position-relative mt-1">
                <label for="admin_note" class="col-form-label font-weight-bold">Ghi chú:</label>
                <textarea name="admin_note" class="form-control"><?=$card['admin_note'];?></textarea>

            </div>
            <div class="position-relative mt-1" style="margin-bottom: 50px">
                <div class="float-left">
                    <select name="real" style="padding: 6px;">
                        <option value="">Chọn giá thực tế</option>
                                                    <option value="10000">10,000 đ</option>
                                                    <option value="20000">20,000 đ</option>
                                                    <option value="30000">30,000 đ</option>
                                                    <option value="50000">50,000 đ</option>
                                                    <option value="100000">100,000 đ</option>
                                                    <option value="200000">200,000 đ</option>
                                                    <option value="300000">300,000 đ</option>
                                                    <option value="500000">500,000 đ</option>
                                                    <option value="1000000">1,000,000 đ</option>
                                            </select>
                    <button type="submit" name="submit" value="SAIMENHGIA" class="btn btn-primary" data-toggle="tooltip"
                            title="Thẻ sai mệnh giá sẻ bị phạt, tiền sẽ tự động cộng vào tài khoản người đăng thẻ">Thẻ
                        Sai mệnh giá
                    </button>
                    <button type="submit" name="submit" value="THELOI" class="btn btn-danger">Thẻ lỗi</button>
                    <button type="submit" name="submit" value="BOQUA" class="btn btn-dark" data-toggle="tooltip"
                            title="Ẩn thẻ này nếu bạn muốn không xử lý">Bỏ qua
                    </button>

                </div>
                <div class="float-right">
                    <button type="submit" name="submit" value="THEDUNG" class="btn btn-success" data-toggle="tooltip"
                            title="Tiền sẽ tự động cộng vào tài khoản đăng thẻ">Thẻ Đúng
                    </button>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="custom-content-below-users" role="tabpanel"
             aria-labelledby="custom-content-below-users-tab">
            <div class="form-group">
                <div class="row">
                    <div class="col-md-6">
                        <label class="col-form-label font-weight-bold">Lịch sử nhận từ NCC</label>
                        <textarea rows="8" class="form-control"> <?=$chargings_log['provider_logs'];?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="col-form-label font-weight-bold">Lịch sử gửi xuống Merchant</label>
                        <textarea rows="8" class="form-control"> <?=$chargings_log['merchant_logs'];?></textarea>
                    </div>

                </div>
            </div>
            <div class="form-group">
                <div class="float-left">Mã phản hồi: </div>
                <div class="float-right">
                                    </div>
            </div>
        </div>

        <div class="tab-pane fade" id="custom-content-below-payment" role="tabpanel"
             aria-labelledby="custom-content-below-payment-tab">
            <div class="form-group">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-striped table-hover table-module mb-0">
                            <tbody>
                            <tr>
                                <th>Mã TT</th>
                                <th>Người nhận</th>
                                <th>Số tiền</th>
                                <th>Trạng thái</th>
                                <th>Nội dung</th>
                                <th>Ngày tạo</th>
                            </tr>
                            <?php 
    if($thanhtoan = $IULA->get_row(" SELECT * FROM `wallet_history` WHERE `order_code` = 'CARD".$card['id']."'  "))
    {
?>
   
                                                                                                <tr>
                                        <td><?=$thanhtoan['order_code']  ??  null;?></td>
                                        <td>
                                            <?=$IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$thanhtoan['user_id']."' ")['name']  ??  null;?>
                                        </td>

                                        <td><?=format_cash($thanhtoan['sotienthaydoi']  ??  null);?>đ 
                                        </td>

                                        <td>
                                           <label class="badge badge-success">Đã thanh toán</label>
                                        </td>
                                        <td><?=$thanhtoan['message']  ??  null;?></td>
                                        <td><?=$thanhtoan['created_at']  ??  null;?></td>
                                    </tr>
                                     <?php }?>
                                                                                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


</form>