
               <div class="col-md-12">
                    <div class="heading-m1">
                        <div class="title">
                            Đơn hàng mua thẻ
                        </div>
                    </div>

                    <article class="card" style="margin-bottom: 15px">
                        <div class="card-body row">
                            <div class="col"><strong>Hóa đơn #:</strong> <br> <?=$order_muathe['order_code'];?>
                            </div>
                            <div class="col"><strong>Số tiền:</strong>
                                <br><?=format_cash($tongtientru);?> đ</div>
                            <div class="col"><strong>TT hóa đơn:</strong><br>
                                <label class="badge badge-module badge-success">Đã thanh toán</label>
                            </div>
                            <div class="col"><strong>Ngày tạo:</strong>
                                <br><?=$order_muathe['created_at'];?></div>
                        </div>
                    </article>
  <table class="table table-bordered table-striped table-module">
        <thead>
        <tr>
            <th>Tên sản phẩm</th>
            <th>Mã nạp</th>
            <th>Se-ri</th>
            <th>Hết hạn</th>
            <th>Trạng thái</th>
            <th>Giao hàng</th>
        </tr>
        </thead>
       <tbody>
  <?php foreach($IULA->get_list("SELECT * FROM `softcard_purchased` WHERE `order_code` =  '".xss($_GET['id'])."' AND `user_id` =   '".$getUser['id']."'   ORDER BY id DESC") as $listcard) {?>        
    <tr>
      <td><strong style="font-size: 16px"><?=$listcard['name'];?></strong></td>
      <td id="code<?=$listcard['id'];?>"><?=$listcard['code'];?> <button onclick="copyToClipboard('code<?=$listcard['id'];?>')" class="copyaccnum btn btn-primary btn-xs"><i class="fas fa-copy"></i></button></td>
      <td id="serial<?=$listcard['id'];?>"><?=$listcard['serial'];?> <button onclick="copyToClipboard('serial<?=$listcard['id'];?>')" class="copyaccnum btn btn-primary btn-xs"><i class="fas fa-copy"></i></button></td>
      <td>...</td>
      <td><label class="badge badge-module badge-success">Đã Hoàn Thành</label></td>
      <td><?=$listcard['updated_at'];?></td>
    </tr>
  <?php }?>
</tbody>
    </table>
 <button type="button"  onclick="myFunction()" class="btn btn-info">In nhiệt</button>
    <button type="button"  onclick="copyAll()" class="copyrow btn btn-warning">Sao chép toàn bộ
        </button>                  
  <a href="<?=BASE_URL("card");?>">
            <button class="btn btn-danger pull-right">Mua hàng tiếp</button>
        </a>     
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div><script>
    function copyAll() {
        var allData = "";
        var table = document.getElementsByTagName("table")[0];
        var rows = table.rows;
        for (var i = 0; i < rows.length; i++) {
            var rowData = "";
            for (var j = 0; j < rows[i].cells.length; j++) {
                if (j == rows[i].cells.length - 1) {
                    rowData += rows[i].cells[j].textContent.trim();
                } else {
                    rowData += rows[i].cells[j].textContent.trim() + " - ";
                }
            }
            allData += rowData + "&#13;&#10;";
        }
        var tempInput = document.createElement("textarea");
        tempInput.style.position = "absolute";
        tempInput.style.left = "-1000px";
        tempInput.style.top = "-1000px";
        tempInput.value = allData;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);
         cuteToast({
        type: "success",
        message: "Đã sao chép vào bộ nhớ tạm",
        timer: 5000
    });
    }
</script>
<script>
    function myFunction() {
        window.print();
    }
</script>
<script>
function copyToClipboard(id) {
  const el = document.getElementById(id);
  const range = document.createRange();
  range.selectNodeContents(el);
  const selection = window.getSelection();
  selection.removeAllRanges();
  selection.addRange(range);
  document.execCommand('copy');
  cuteToast({
        type: "success",
        message: "Đã sao chép vào bộ nhớ tạm",
        timer: 5000
    });
}
</script>










          