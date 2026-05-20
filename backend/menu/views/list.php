<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");




if(isset($_POST['themmenu']) ){
    $ten = xss($_POST['ten']);
    $url = xss($_POST['url']);
    $loai = xss($_POST['loai']);
    $menu_type = xss($_POST['menu_type']);
    $stt = xss($_POST['stt']);

      if($ten == ""){
   use_msg_success_link("Dữ liệu bị thiếu!", BASE_URL("admin/menu/list"), 1000);    
    }else{
        $level =  $loai;
        if($loai == 'cha')
    {
       $level = '#';
    }
        $IULA->insert("menu", [
          'ten' => $ten,
           'url' => $url,
           'level' => $level,
           'menu_type' => $menu_type,
           'stt' => $stt,
        ]);
   use_msg_success_link("Thêm menu mới thành công!", BASE_URL("admin/menu/list"), 1000);    
    }
}
  
  ?> 
   <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Menu hệ thống</div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/paygate/views/heading_links.php");
                ?>
                

        </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
       <div class="content-wrapper">
<section class="content">
<div class="row">
<div class="col-md-12">
<div class="card card-outline card-danger">
<div class="card-body">
<form action="" method="POST">
<div class="form-group row">
<badge class="col-sm-3 col-form-badge">Loại menu</badge>
<div class="col-sm-9">
<div class="form-line">
<select class="form-control" name="loai">
<option value="con">con - đứng 1 mình</option>
<option value="cha">cha - kẹp được menu con</option>
  <?php foreach($IULA->get_list("SELECT * FROM `menu` WHERE `trangthai` = 'ON' AND `level` = 'cha' ORDER BY id ") as $row2) { ?>

<option value="<?=$row2['id'];?>">Con của:<?=$row2['ten'];?> ID: [<?=$row2['id'];?>]</option>
<?php } ?>
</select>
</div>
</div>
</div>
<div class="form-group row">
<badge class="col-sm-3 col-form-badge">Vị trí</badge>
<div class="col-sm-9">
<div class="form-line">
<select class="form-control" name="menu_type">
<option value="header">header</option>
<option value="footer">footer</option>
</select>
</div>
</div>
</div>
<div class="form-group row">
<badge class="col-sm-3 col-form-badge">Tên hiển thị</badge>
<div class="col-sm-9">
<div class="form-line">
<input class="form-control" name="ten" type="text" placeholder="Nhập ten menu">
</div>
</div>
</div>
<div class="form-group row">
<badge class="col-sm-3 col-form-badge">Url truy cập</badge>
<div class="col-sm-9">
<div class="form-line">
<input class="form-control" name="url" type="text" placeholder="Nhập url, VD: doi-the bỏ qua với menu cha">
</div>
</div>
</div>
<div class="form-group row">
<badge class="col-sm-3 col-form-badge">Sắp xếp</badge>
<div class="col-sm-9">
<div class="form-line">
<input class="form-control" name="stt" type="number" placeholder="Vị trí đứng cuả menu">
</div>
</div>
</div>
<button type="submit" name="themmenu" class="btn btn-primary btn-block">
<span>Thêm ngay</span></button>
</form>
</div>
</div>
</div>
<br><br><br><br>
<div class="col-md-12">
<div class="card card-outline card-primary">
<div class="card-header">
</div>
<div class="card-body">
<ul>
    
 THẺ CÀO<br>
<?=BASE_URL('');?>doithecao<br>
<?=BASE_URL('');?>card<br>
<?=BASE_URL('');?>merchant/list<br>
 NẠP RÚT <br>
<?=BASE_URL('');?>wallet/deposit/vnd<br>
<?=BASE_URL('');?>wallet/deposit/vnd<br>
<?=BASE_URL('');?>wallet/transfer<br>
<?=BASE_URL('');?>localbank/list<br>
<?=BASE_URL('');?>wallet/history/vnd<br>
<?=BASE_URL('');?>wallet/list<br>
TÀI KHOẢN<br>
<?=BASE_URL('');?>account/profile<br>
<?=BASE_URL('');?>affiliate/list<br>
</ul>
</div>
</div>
</div>
<div class="col-md-12">
<div class="card card-outline card-primary">
<div class="card-header">
</div>
<div class="card-body">
<form action="" id="form" method="post">
<div class="row mb-2">
</div>
<div class="table-responsive">
<table id="" class="table table-bordered table-striped table-hover">
<thead>
<tr>
<th>ID</th>
<th>Tên hiển thị</th>
<th>Url</th>
<th>Sắp xếp</th>
<th>Vị trí</th>
<th>Loại menu</th>
<th>Trạng thái</th>
<th>Hành động</th>
</tr>
</thead>
<tbody>
 <?php 
 
foreach($IULA->get_list("SELECT * FROM `menu` ORDER BY id ASC ") as $menu) { 
?>
  <tr onchange="menuvip('<?=$menu['id'];?>')">
    <td><?=$menu['id'];?></td>
    <td>
      <input type="text" class="form-control" id="ten<?=$menu['id'];?>" name="ten" value="<?=$menu['ten'];?>">
    </td>
    <td>
      <input type="text" class="form-control" id="url<?=$menu['id'];?>" name="url" value="<?=$menu['url'];?>">
    </td>
     <td>
      <input type="number" class="form-control" id="stt<?=$menu['id'];?>" name="stt" value="<?=$menu['stt'];?>">
    </td>
    <td>
  <select id="menu_type<?=$menu['id'];?>" name="menu_type" >
    <option value="<?=$menu['menu_type'];?>"><?=$menu['menu_type'];?></option>
    <option value="header">header</option>
    <option value="footer">footer</option>
  </select>
</td>
    <td> <select id="level<?=$menu['id'];?>" name="level" >
    <option value="<?=$menu['level'];?>"><?=is_numeric($menu['level']) ? 'Con Của ID:'.$menu['level'] : $menu['level'];?></option>
    <option value="cha">CHA</option>
    <option value="con">CON</option>
    <?php foreach($IULA->get_list("SELECT * FROM `menu` WHERE `trangthai` = 'ON' AND `level` = 'cha' ORDER BY id ") as $row) { ?>
    <option value="<?=$row['id'];?>">Con của: <?=$row['ten'];?>[<?=$row['id'];?>]</option>
    <?php } ?>
  </select>
  </td>
    <td>
      <div class="custom-control custom-switch custom-switch-off-light custom-switch-on-success">
        <input type="checkbox" class="custom-control-input" id="trangthai<?=$menu['id'];?>" name="<?=$menu['id'];?>" <?php if ($menu['trangthai'] == 'ON') { echo 'checked'; } ?>>
        <label class="custom-control-label" for="trangthai<?=$menu['id'];?>"></label>
      </div>
    </td>
    <td>
      <button style="color:white;" onclick="RemoveRow('<?=$menu['id'];?>', '<?=$menu['ten'];?>')"
                                                class="btn btn-danger btn-sm btn-icon-left m-b-10" type="button">
                                                <i class="fas fa-trash mr-1"></i><span class="">Delete</span>
                                            </button>
    </td>
  </tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</form>
</div>
</div>
</div>
<!-- /.row -->
</section>
<!-- /.content -->
</div>
</div>
<script type="text/javascript">
function menuvip(id) {
  $.ajax({
    url: "<?=BASE_URL("backend/menu/controllers/updateForm.php");?>",
    method: "POST",
    dataType: "JSON",
    data: {
      table: 'menu',
      id: id,
      ten: $("#ten" + id).val(),
      url: $("#url" + id).val(),
       stt: $("#stt" + id).val(),
         menu_type: $("#menu_type" + id).val(),
            level: $("#level" + id).val(),
      trangthai: $("#trangthai" + id).prop("checked") ? 1 : 0,
    },
    success: function(response) {
      if (response.status == 'success') {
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
    error: function(response) {
      alert(html(response));
      location.reload();
    }
  });
}
</script>


<script type="text/javascript">
function RemoveRow(id, name) {
    cuteAlert({
        type: "question",
        title: "Xác Nhận Xóa ",
        message: "Bạn có chắc chắn muốn xóa menu " + name + " không ?",
        confirmText: "Đồng Ý",
        cancelText: "Hủy"
    }).then((e) => {
        if (e) {
            $.ajax({
                url: "<?=BASE_URL("backend/menu/controllers/removeMenu.php");?>",
                method: "POST",
                dataType: "JSON",
                data: {
                    id: id
                },
                success: function(respone) {
                    if (respone.status == 'success') {
                        cuteToast({
                            type: "success",
                            message: respone.msg,
                            timer: 5000
                        });
                        location.reload();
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
    })
}
</script>
        
        <?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>