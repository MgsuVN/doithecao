

<div class="col-md-12">
                    <div class="heading-m1">
                        <div class="title">
                            Đơn hàng
                        </div>
                    </div>

                    <article class="card" style="margin-bottom: 15px">
                        <div class="card-body row">
                            <div class="col"><strong>Hóa đơn #:</strong> <br> <?=$order_ruttien['order_code'];?>
                            </div>
                            <div class="col"><strong>Số tiền:</strong>
                                <br> <?=format_cash($order_ruttien['net_amount']);?>đ</div>
                            <div class="col"><strong>TT hóa đơn:</strong><br>
                              <?=status_all($order_ruttien['status']);?>
                            </div>
                            <div class="col"><strong>Ngày tạo:</strong>
                                <br> <?=$order_ruttien['created_at'];?> </div>
                        </div>
                    </article>

                     <div class="alert-custom alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                   Ghi chú: <?=$order_ruttien['client_note'];?>
                     </div>
                     
                                            <table class="table table-bordered table-striped dataTable table-module">
    <tbody>
    <tr>
        <td>Quỹ</td>
        <td>VND</td>
    </tr>
            <tr>
            <td>Số dư quỹ hiện tại</td>
            <td><?=format_cash($getUser['money']);?>đ</td>
        </tr>
        <tr>
        <td>Số tiền                 rút </td>
        <td>
                            <strong class="text-success"> <?=format_cash($order_ruttien['net_amount']);?></strong>
            
        </td>
    </tr>
                <tr>
            <td>Nội dung giao dịch</td>
            <td> <?=$order_ruttien['description'];?></td>
        </tr>
        
        <tr>
            <td>Ngân hàng</td>
            <td> <?=$order_ruttien['paygate_code'];?> </td>
        </tr>
        <tr>
            <td>Chủ tài khoản</td>
            <td><?=$order_ruttien['account_name'];?>  </td>
        </tr>
        <tr>
            <td>Số tài khoản</td>
            <td><?=$order_ruttien['account_num'];?>  </td>
        </tr>
                <tr>
        <td>Trạng thái đơn hàng</td>
        <td>
            <?=status_all($order_ruttien['status']);?>
        </td>
    </tr>
    </tbody>
</table>
                    
                    
                    
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div> 