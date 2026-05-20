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
    <div class="cpanel-wrap">
        <div class="row row5 mt-0">
 <div class="card-body p-3">
                            <div class="alert alert-success">
                                Cài tên các loại thẻ
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Loại thẻ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
  <?php $i=1;foreach($IULA->get_list(" SELECT * FROM `chiet_khau` WHERE  `name` != '' Order  by id asc") as $row) { ?>
    <tr  onchange="updateName(`<?=$row['id'];?>`)">
      <td><b><input style="color: red;" type="text" name="<?=$row['id'];?>" id="name<?=$row['id'];?>" value="<?=$row['name'];?>" class="form-control" ></b></td>
    </tr>
  <?php }?>
</tbody>

                                </table>
                            </div>
                        </form>
                    </div>

  
<script type="text/javascript">
function updateName(id) {
    $.ajax({
     url: "<?=BASE_URL("backend/chargings/controllers/name.php");?>",
        method: "POST",
        dataType: "JSON",
        data: {
            table: 'name_chiet_khau',
            id: id,
            name: $("#name" + id).val(),
        },
        success: function(respone) {
            if (respone.status == 'success') {
                cuteToast({
                    type: "success",
                    message: respone.msg,
                    timer: 1000
                });
            } else {
                cuteAlert({
                    type: "error",
                    title: "Error",
                    message: respone.msg,
                    buttonText: "Okay"
                });
            }
        },
        error: function() {
            alert(html(response));
            location.reload();
        }
    });
}
</script>
        </div>
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>