<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");
    
    
 if(isset($_POST['partner_key']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['partner_key'])
           ), " `name` = 'partner_key_muathe' ");

  }
   if(isset($_POST['partner_id']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['partner_id'])
           ), " `name` = 'partner_id_muathe' ");

  }  
  if(isset($_POST['sovi_webme']))
  {
           $IULA->update("options", array(
                'value' => xss($_POST['sovi_webme'])
           ), " `name` = 'sovi_webme' ");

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
                require_once(__DIR__."/../../../backend/softcard/views/heading_links.php");
                ?>
        </div>
        </div>                </div>
            </div>
                <div class="cpanel-wrap">
        <div class="row row5">
            

<div class="card-body p-3">
    <div class="alert alert-success">
        Cài tên/IMG/TRẠNG THÁI các loại thẻ
        <br>
        Sau khi Tắt người dùng sẽ không thể mua loại thẻ đó
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Mã Loại thẻ</th>
                    <th>Tên Loại thẻ</th>
                    <th>Link ảnh</th>
                    <th>Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($IULA->get_list("SELECT * FROM `softcard_products` ORDER BY id ASC") as $row2) { ?>
                    <tr>
                        <td><b style="color:blue;"><?= $row2['service_code']; ?></b></td>
                        <td><input style="color: red;" type="text" name="name<?= $row2['id']; ?>" id="name<?= $row2['id']; ?>" value="<?= $row2['name']; ?>" class="form-control" onchange="updateSTT(<?= $row2['id']; ?>)"></td>
                        <td><input style="color: red;" type="text" name="image<?= $row2['id']; ?>" id="image<?= $row2['id']; ?>" value="<?= $row2['image']; ?>" class="form-control" onchange="updateSTT(<?= $row2['id']; ?>)"></td>
                        <td>
                            <select id="status<?= $row2['id']; ?>" class="form-control" onchange="updateSTT(<?= $row2['id']; ?>)">
                                <option <?= $row2['status'] == 'ON' ? 'selected' : ''; ?> value="ON">ON</option>
                                <option <?= $row2['status'] == 'OFF' ? 'selected' : ''; ?> value="OFF">OFF</option>
                            </select>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
    function updateSTT(id) {
        $.ajax({
            url: "<?= BASE_URL("backend/softcard/controllers/updateForm.php"); ?>",
            method: "POST",
            dataType: "JSON",
            data: {
                table: 'trang_thai_ban_the',
                id: id,
                name: $("#name" + id).val(),
                image: $("#image" + id).val(),
                status: $("#status" + id).val(),
            },
            success: function (response) {
                if (response.status === 'success') {
                    cuteToast({
                        type: "success",
                        message: response.msg,
                        timer: 1000
                    });
                } else {
                    cuteAlert({
                        type: "error",
                        title: "Error",
                        message: response.msg,
                        buttonText: "Okay"
                    });
                }
            },
            error: function (xhr, status, error) {
                console.log(xhr.responseText);
                location.reload();
            }
        });
    }
</script>
          
        

   
        
        
        
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>