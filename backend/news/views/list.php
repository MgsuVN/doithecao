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

$list_new = " SELECT * FROM `news` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";

?>
 <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
            Tin tức       </div>
            </div>
            <div class="cpanel-heading_links">
                <?php
                require_once(__DIR__."/../../../backend/news/views/heading_links.php");
                ?>
           </div>
    </div>                </div>
            </div>
                <div class="cpanel-wrap">
                 <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover table-module mb-0">
                <thead>
                <tr>
                   
                    <th>Tiêu đề</th>
                    <th  style="width: 10%">Ảnh</th>
                    <th class="text-center">Lượt xem</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Hiển thị trang chủ</th>
                    <th class="text-center">Ngày tạo</th>
                    <th class="text-center">Hành động</th>
                </tr>
                </thead>
                <tbody>
                      <?php $i=0; foreach ($IULA->get_list($list_new) as $row) {?>
                                                    <tr>
                    <td>
                        <a href="<?= BASE_URL('news');?><?=$row['news_slug'];?>" target="_blank"><?=$row['title'];?></a>
                    </td>
                    <td>  <img src="<?=strpos($row['image'], 'http') ? $row['image'] : $base_url . $row['image'];?>" style="max-width: 50%; max-height: 10%;"></td>
                    <td class="text-center">
                        <?=$row['view_count'];?>
                    </td>
                  
                    
                    
                      <td> <div class="custom-control custom-switch switch-module ">
                                    <input type="checkbox" class="custom-control-input Switch" data-table="news"
                                           data-id="<?=$row['id'];?>" data-col="status"
                                           id="status<?=$row['id'];?>"  <?=$row['status'] == '1' ? 'checked' : '';?> >
                                           >
                                    <label class="custom-control-label" for="status<?=$row['id'];?>"></label>
                                </div>
                                                    </td>
                        <td>
                            <div class="custom-control custom-switch switch-module ">
                                <input type="checkbox" class="custom-control-input Switch" data-table="news"
                                       data-id="<?=$row['id'];?>" data-col="status_home"
                                       id="status_home<?=$row['id'];?>"  <?=$row['status_home'] == '1' ? 'checked' : '';?> > 
                                <label class="custom-control-label" for="status_home<?=$row['id'];?>"></label>
                            </div>
                        </td>
                    <td class="text-center">
                          <?=$row['created_at'];?>
                    </td>
                    <td class="text-center">
                        <a href="<?=BASE_URL("admin/news/edit");?>/<?=$row['id'];?>" class="my-1 my-lg-0 btn btn-sm_table btn-info">
                            <i class="fas fa-edit"></i> Sửa
                        </a>
                         <button style="color:white;" onclick="RemoveRow('<?=$row['id'];?>')"
                                                class="my-1 my-lg-0 btn btn-sm_table btn-danger deleteClick"  type="button">
                                                  <i class="fas fa-trash-alt"></i><span class="">Xóa</span>
                               </button>

                    </td>

                </tr>
      <?php }?>
                </tbody>
            </table>
        </div>
         <div class="row align-items-center justify-content-between mt-3">
               
                <div class="col-sm-12">
                    <div class="section-pagination">
                        <ul class="pagination" role="navigation">
        
                      <?php
                                $total = $IULA->num_rows(" SELECT * FROM `news` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("admin/news/list?"), $from, $total, $sotin1trang) . '</center>';}?>                                        
            </ul>

                    </div>
                </div>
            </div>
   

    </div>
    <script type="text/javascript">
    $(document).ready(function () {
    $(".Switch").on('click', function () {
        var isChecked = $(this).prop('checked'); 
        $.ajax({
            url: "<?=BASE_URL('backend/news/controllers/updateToggle.php');?>",
            type: "post",
            dataType: "json", 
            data: {
                action: 'updateToggle',
                table: $(this).attr('data-table'),
                col: $(this).attr('data-col'),
                id: $(this).attr('data-id'), 
                status: isChecked ? 1 : 0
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