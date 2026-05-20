<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
    
$sotin1trang = 20 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;

$where = '`user_id` = '.$getUser['id'].' ';
$telco = '';
$post_value = '';
$status = '';
$code = '';
$serial = '';
$request_id = '';
$todate = '';
$fromdate = '';
if(!empty($_GET['request_id']))
{
    $request_id = xss($_GET['request_id']);
   $where .= " AND `request_id` = '$request_id'";
}


if(!empty($_GET['telco']))
{
    $telco = xss($_GET['telco']);
  
        $where .= " AND `telco` = '$telco'";
    }
    


if(!empty($_GET['post_value']))
{
    $post_value = xss($_GET['post_value']);
  
        $where .= " AND `post_value` = '$post_value'";
    }
    

if(!empty($_GET['status']))
{
    $status = xss($_GET['status']);
    $where .= " AND `status` = '$status'";
    }

if(!empty($_GET['code']))
{
    $code = xss($_GET['code']);
  
        $where .= " AND `code` = '$code'";
    }
    

if(!empty($_GET['serial']))
{
    $serial = xss($_GET['serial']);
  
        $where .= " AND `serial` = '$serial'";
    }
if(!empty($_GET['from_date']))
{
    $fromdate = xss($_GET['from_date']);
  
        $where .= " AND `created_at` >= '$fromdate'";
}  
if(!empty($_GET['to_date']))
{
    $todate = xss($_GET['to_date']);
  
        $where .= " AND `created_at` <= '$todate'";
}    

  $danhsachthe= " SELECT * FROM `chargings` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
<style>
.icon-ios::before {
  position: absolute;
  content: "";
  background-image: url("<?=BASE_URL('assets/img/ios.webp');?>");
  background-repeat: no-repeat;
  background-size: contain;
  width: 14px; 
  height: 14px;
  color: var(--gray-700); 
  top: 50%;
  right: 0.75rem;
  transform: translateY(-50%);
  z-index: -1;
}
.callback-btn-small {
    font-size: 0.7rem;
    padding: 0.1rem 0.2rem;
}
</style>
<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Đổi thẻ cào tự động</a>
                </li>
                            </ol>
        </div>
    </div>
    
    
<div id="main" class="main">
        
            <div class="section-gap">
            <div class="container">
                <div class="description mb-3">
    <div class="text-center title">
        <?=$IULA->site('title_doithecao');?>
    </div>
       <?=base64_decode($IULA->site('thongbao'));?>
</div>
<div class="form-m1">
    <div id="thongbao"></div>
       			<input type="hidden" id="token" value="<?=isset($_SESSION['login']) ? $getUser['token'] : '';?>">
       		 <div id="createRow">
              	     
				<div class="gachthe" data-row="1">
					     <div class="row-item row row5 rowmb3">
                <div class="col-lg-3 col-sm-12 col-12" id="theCao">
														<select id="telco" class="telco form-control" data-row="1">
                                                        <option  data-send-value="1" value="VIETTEL"> Viettel </option>
                                                        <option  data-send-value="1" value="VINAPHONE" > Vinaphone  </option>
                                                        <option  data-send-value="1" value="MOBIFONE"> Mobifone  </option>
                                                        <option  data-send-value="1" value="VIETNAMOBILE"> Vietnamobile  </option>
                                                        <option  data-send-value="1" value="ZING"> Zing </option>
                                                        <option  data-send-value="1" value="GATE"> Gate </option>
                                                        <option  data-send-value="1" value="GARENA"> Garena  </option>
                                                        <option  data-send-value="1" value="VCOIN"> Vcoin </option>	    
																	</select>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="position-relative form-icon form-icon_right">
                        	<input type="text" id="pin" class="pin form-control" data-row="1" placeholder="Nhập mã thẻ cào" >
                        <button type="button" class="copy-value form-button">
                            <i class="fas fa-paste"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="position-relative form-icon form-icon_right">
                        <input type="text" id="seri" class="serial form-control" data-row="1" placeholder="Nhập số serial thẻ">
                        <button type="button" class="copy-value form-button">
                            <i class="fas fa-paste"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-10 col-9" id="menhGia">
                    <select class="form-control charging-amount" id="menhgia"  data-row="1">
                        <option value="">--- Mệnh giá ---</option>
                         <option value="10000" data-index="0">10,000đ</option>
                                                            <option value="20000" data-index="1">20,000đ</option>
                                                            <option value="30000" data-index="2">30,000đ</option>
                                                            <option value="50000" data-index="3">50,000đ</option>
                                                            <option value="100000" data-index="4">100,000đ</option>
                                                            <option value="200000" data-index="5">200,000đ</option>
                                                            <option value="300000" data-index="6">300,000đ</option>
                                                            <option value="500000" data-index="7">500,000đ</option>
                                                            <option value="1000000" data-index="8">1,000,000đ</option>
                                                             <optgroup label="Nếu sai sẽ mất giá trị thẻ"></optgroup>
                                                                        </select>
                                            <input type="hidden" class="defaultAmount"
                               data-telco="VIETTEL" data-amount="10000,20000,30000,50000,100000,200000,300000,500000,1000000">
                                            <input type="hidden" class="defaultAmount"
                               data-telco="VINAPHONE" data-amount="10000,20000,30000,50000,100000,200000,300000,500000">
                                            <input type="hidden" class="defaultAmount"
                               data-telco="MOBIFONE" data-amount="10000,20000,30000,50000,100000,200000,300000,500000">
                                            <input type="hidden" class="defaultAmount"
                               data-telco="VNMOBI" data-amount="10000,20000,30000,50000,100000,200000,300000,500000">
                                            <input type="hidden" class="defaultAmount"
                               data-telco="ZING" data-amount="10000,20000,30000,50000,100000,200000,300000,500000,1000000">
                                            <input type="hidden" class="defaultAmount"
                               data-telco="GATE" data-amount="10000,20000,50000,100000,200000,500000,1000000">
                                            <input type="hidden" class="defaultAmount"
                               data-telco="GARENA" data-amount="20000,50000,100000,200000,500000">
                                            <input type="hidden" class="defaultAmount"
                               data-telco="VCOIN" data-amount="10000,20000,50000,100000,200000,300000,500000,1000000,2000000,5000000">
                                    </div>
                <div class="col-lg-1 col-sm-2 col-3 text-right">
                  <button type="button"  id="btnAddChild" class="btn btn-small btn-success addRow"  >
                        <i class="fas fa-plus-circle"></i>
                        Thêm
                    </button>
                </div>
            </div>
            </div>
            </div>
            
        <div class="text-center mt-2">
            <button type="submit"  id="NapTheAuto" class="btn btn-theme_secondary btn-lg">
                <i class="fas fa-upload"></i>
                Gửi thẻ cào
            </button>
        </div>
    </form>
</div>
	  <div class="section-gap">
        <div class="description mb-3">
            <div class="text-center sub-title">
                BẢNG PHÍ ĐỔI THẺ CÀO
            </div>
        </div>
        <div class="tabs-m1">
            <ul class="nav nav-tabs">
                          <?php foreach($list_loaithe as $loaithe) { ?>
								<li class="nav-item">
                                    <a  data-toggle="tab" <?php if($loaithe == 'Viettel' ){?> class="nav-link active"  <?php }else{?> class="nav-link"     <?php }?> href="#discount-<?=$loaithe;?>">
                                            <?=$IULA->get_row(" SELECT * FROM `chiet_khau` WHERE `telco` = '$loaithe' AND `name` != '' ")['name'];?>
                                    </a>
                                </li>
                                    
                                <?php }?>
                            </ul>
                                 
                           <div class="tab-content section-tab_content">
									 <?php foreach($list_loaithe as $loaithe) { ?>
									   <div class="table-responsive tab-pane fadess in <?=$loaithe == 'Viettel' ? 'active' : '';?>"
                                    id="discount-<?=$loaithe;?>">
                               <div class="table-responsive">
									<table class="table table-bordered table-striped table-module">
                                     <thead>
                                          	<tr>

                                                <th class="text-center">Nhóm 
                                                </th>
                                                <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '$loaithe' ORDER  BY value ASC ") as $menhgia) { ?>
                                                <th class="text-center"><?=format_cash($menhgia['value']);?>đ
                                                </th>
                                                  <?php }?>
                                            </tr>
                                        </thead>
                                               <tbody class="text-center">
                                                    <?php if($IULA->site('hien_thi_nhom_ck_1') == 'ON') { ?>
                                                    <tr <?php echo (isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_1') ? 'class="text-success"' : ''; ?> >
                                                  
                                                        <td class="text-xs-nowrap text-center font-weight-bold "><?=$IULA->site('ten_nhom_ck_1');?>
                                                        </td>
                                                        <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '$loaithe' ORDER  BY value ASC   ") as $chiet_khau) { ?>
                                                        <td><?=$chiet_khau['nhom_ck_1'];?>%
                                                        </td>
                                                         <?php }?>
                                                    </tr>
                                                    <?php }?>
                                                       <?php if($IULA->site('hien_thi_nhom_ck_2') == 'ON') { ?>
                                                    <tr <?php echo (isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_2') ? 'class="text-success"' : ''; ?> >
                                                        <td class="text-xs-nowrap text-center font-weight-bold "><?=$IULA->site('ten_nhom_ck_2');?>
                                                        </td>
                                                        <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '$loaithe'ORDER  BY value ASC ") as $chiet_khau) { ?>
                                                        <td><?=$chiet_khau['nhom_ck_2'];?>%
                                                        </td>
                                                         <?php }?>
                                                    </tr>
                                                      <?php }?>
                                                         <?php if($IULA->site('hien_thi_nhom_ck_3') == 'ON') { ?>
                                                    <tr <?php echo (isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_3') ? 'class="text-success"' : ''; ?>>
                                                        <td class="text-xs-nowrap text-center font-weight-bold "><?=$IULA->site('ten_nhom_ck_3');?>
                                                        </td>
                                                        <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '$loaithe' ORDER  BY value ASC ") as $chiet_khau) { ?>
                                                        <td><?=$chiet_khau['nhom_ck_3'];?>%
                                                        </td>
                                                         <?php }?>
                                                    </tr>
                                                      <?php }?>
                                                      
                                                      
                                                      <?php if($IULA->site('hien_thi_nhom_ck_4') == 'ON') { ?>
                                                    <tr <?php echo (isset($getUser['nhom_ck']) && $getUser['nhom_ck'] == 'nhom_ck_4') ? 'class="text-success"' : ''; ?>>
                                                        <td class="text-xs-nowrap text-center font-weight-bold "><?=$IULA->site('ten_nhom_ck_4');?>
                                                        </td>
                                                        <?php foreach($IULA->get_list("SELECT * FROM `chiet_khau` WHERE `telco` = '$loaithe' ORDER  BY value ASC ") as $chiet_khau) { ?>
                                                        <td><?=$chiet_khau['nhom_ck_4'];?>%
                                                        </td>
                                                         <?php }?>
                                                    </tr>
                                                      <?php }?>
                                        </tbody>
                                        
                                          
                                    </table>
                                </div></div>
                                <?php }?>
                        </div>
                    </div>
  

<script type="text/javascript">


 function addCommas(nStr) {
            nStr += '';
            x = nStr.split('.');
            x1 = x[0];
            x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + ',' + '$2');
            }
            return x1 + x2;
        }

        $(document).ready(function () {
            var send_value = $('option:selected', '.telco').attr('data-send-value');
            var data_row = $('.telco').attr('data-row');

            if (send_value === 0) {
                $(".charging-amount[data-row=" + data_row + "]").hide();
            } else {
                $(".charging-amount[data-row=" + data_row + "]").show();
            }

            $(document).on('change', 'select.telco', function () {
                var data_row = $(this).attr('data-row');
                var send_value = $('option:selected', '.telco[data-row=' + data_row + ']').attr('data-send-value');

                if (send_value === 0) {
                    $(".charging-amount[data-row=" + data_row + "]").hide();
                } else {
                    $(".charging-amount[data-row=" + data_row + "]").show();
                }
            });

            $(document).on('change', 'select.telco', function () {
                var rowID = $(this).attr('data-row');
                var defaultAmount = $('.defaultAmount[data-telco=' + $(this).val() + ']').attr('data-amount');
                var lsAmount = defaultAmount.split(',');
                var option = '<option value="">-- Mệnh giá --</option>';

                $.each(lsAmount, function (index, value) {

                    option += '<option value="' + value + '">' + addCommas(value) + ' đ</option>';
                });
                $(".charging-amount[data-row=" + rowID + "]").html(option + '<optgroup label="Nếu sai sẽ mất giá trị thẻ"></optgroup>');
            });


            let elmWrapper = $('#createRow');
            $('#createRow').on('click', '.addRow', function () {
                var totalRow = $('#createRow .gachthe').length;
                  if (totalRow > 15) 
                  {
                  return  Swal.fire("Thông báo", "Chỉ Cho Phép Gửi Tối Đa 15 Thẻ 1 Lần", "warning");
                   }
                let theCaoSelect = $(this).closest('.row-item').find('#theCao'),
                    theCaoIndexSelected = theCaoSelect.find('option:selected').attr('data-index'),
                    theCaoRender = $(this).closest('.row-item').find('#theCao').clone();

                theCaoRender.find('option').attr('selected', false);
                theCaoRender.find('option[data-index=' + theCaoIndexSelected + ']').attr('selected', true);

                let menhGiaSelect = $(this).closest('.row-item').find('#menhGia'),
                    menhGiaIndexSelected = menhGiaSelect.find('option:selected').attr('data-index'),
                    menhGiaRender = $(this).closest('.row-item').find('#menhGia').clone();
                var data_row = Date.now();

                menhGiaRender.find('select').attr('data-row', data_row);
                theCaoRender.find('select').attr('data-row', data_row);
                menhGiaRender.find('option').attr('selected', false);
                menhGiaRender.find('option[data-index=' + menhGiaIndexSelected + ']').attr('selected', true);
                var place_code = "Mã thẻ";
                var place_seri = "Seri";
                let rowRender = `<div class="gachthe" data-row="${data_row}">
                <div class="row-item row row5 rowmb3">
                            <div class="col-lg-3 col-sm-12 col-12">
							    ${theCaoRender[0].innerHTML}
							 </div>
							<div class="col-lg-3 col-sm-6 col-12">
							    <div class="position-relative form-icon form-icon_right">
								    <input type="text" class="pin form-control" data-row="${data_row}"  id="pin" placeholder="${place_code}">
                                    <button type="button" class="copy-value form-button">
                                        <i class="fas fa-paste"></i>
                                    </button>
								</div>
							</div>
							<div class="col-lg-3 col-sm-6 col-12">
							    <div class="position-relative form-icon form-icon_right">
								    <input type="text" class="serial form-control" data-row="${data_row}" id="seri" placeholder="${place_seri}">
                                    <button type="button" class="copy-value form-button">
                                        <i class="fas fa-paste"></i>
                                    </button>
								</div>
							</div>
							<div class="col-lg-2 col-sm-10 col-9">
							    ${menhGiaRender[0].innerHTML}
							</div>
							<div class="col-lg-1 col-sm-2 col-3 text-right">
								<button type="button" class="btn btn-small btn-danger deleteRow" id="deletecard_${data_row}"  >
									<i class="fas fa-trash-alt"></i>
								</button>
							</div>
						</div>`;
                elmWrapper.append(rowRender);
                
            })
            $(document).on("click", "button[id^='deletecard_']", function() {
            var itemId = $(this).attr("id").split("_")[1];
           $('.gachthe[data-row="' + itemId + '"]').remove();
          });
        });
$("#NapTheAuto").click(function() {
    proccessListOrderCardBuy();
});

function proccessListOrderCardBuy() {
    var lstDataSubmit = [];
    var i = 1;
    $('#createRow .gachthe').each(function() {
        var dataRow = $(this).data('row');
        var dataOne = {
            telco: $('select.telco[data-row="' + dataRow + '"] :selected').val(),
            amount: $('select.charging-amount[data-row="' + dataRow + '"] :selected').val() != undefined ?
                $('select.charging-amount[data-row="' + dataRow + '"] :selected').val() : '',
            type: $('select.telco[data-row="' + dataRow + '"] :selected').data('type'),
            code: $('input.pin[data-row="' + dataRow + '"]').val(),
            serial: $('input.serial[data-row="' + dataRow + '"]').val(),
        };
        lstDataSubmit.push(dataOne);
    });
    if (lstDataSubmit.length > 0) {
        $.ajax({
            url: "<?=BASE_URL('frontend/chargings/controllers/chargingws.php');?>",
            type: 'POST',
            data: {
                data: lstDataSubmit,
                type: 'NapTheAuto',
                token: $("#token").val(),
            },
            beforeSend: function() {
                $('#NapTheAuto').prop('disabled', true);
            },
            success: function(res) {
                $('#NapTheAuto').prop('disabled', false);
                $("#thongbao").html(res);
                var str2 = "alert-success";
                if (res.indexOf(str2) != -1) {
                setTimeout(function() {
                        window.location.href = '<?=BASE_URL('doithecao');?>';
                    }, 5000);
                }
            }
        });
    }
}

</script>




            <div class="row">
            <div class="col-md-12">
                <div class="description mb-3">
                    <div class="text-center sub-title">
                        Lịch sử đổi thẻ
                    </div>
                </div>
                <div class="table-filter form-inner mb-2">
                    <div class="form-m1">
<form action="<?=BASE_URL('doithecao');?>" name="formSearch" method="GET">
    <div class="row row5 rowmb3">
                                    <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<input class="form-control" value="<?=$code;?>" name="code" placeholder="Mã nạp">
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<input class="form-control" value="<?=$serial;?>" name="serial" placeholder="Serial">
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<input class="form-control" value="<?=$request_id;?>" name="request_id" placeholder="Request ID">
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<select name="telco" class="form-control">
            <option value=""
                            >Loại Thẻ</option>

                                    <option <?=$status == 'VIETTEL' ? 'selected' : '';?> value="VIETTEL"
                        >Viettel</option>
                            <option <?=$status == 'VINAPHONE' ? 'selected' : '';?> value="VINAPHONE"
                        >Vinaphone</option>
                            <option <?=$status == 'MOBIFONE' ? 'selected' : '';?> value="MOBIFONE"
                        >Mobifone</option>
                            <option <?=$status == 'ZING' ? 'selected' : '';?> value="ZING"
                        >Zing</option>
                            <option <?=$status == 'VIETNAMOBILE' ? 'selected' : '';?> value="VIETNAMOBILE"
                        >Vietnamobile</option>
                            <option <?=$status == 'GARENA' ? 'selected' : '';?> value="GARENA"
                        >Garena</option>
                            <option <?=$status == 'GATE' ? 'selected' : '';?> value="GATE"
                        >Gate</option>
                            <option <?=$status == 'VCOIN' ? 'selected' : '';?> value="VCOIN"
                        >Vcoin</option>
                        
</select>
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="form-theme_item--input">
<select name="status" class="form-control">
             <option value="">Trạng Thái</option>
                                    <option <?=$status == 1 ? 'selected' : '';?> value="1"
                        >Thành công</option>
                            <option <?=$status == 2 ? 'selected' : '';?> value="2"
                        >Sai mệnh giá</option>
                            <option <?=$status == 3 ? 'selected' : '';?> value="3"
                        >Thất bại</option>
                            <option <?=$status == 4 ? 'selected' : '';?> value="4"
                        >Bỏ qua</option>
                            <option <?=$status == 99 ? 'selected' : '';?> value="99"
                        >Chờ xử lý</option>
                        
</select>
</div>

                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="position-relative">
    <input class="form-control" class="fa-regular fa-calendar" value="<?=$fromdate;?>"  name="from_date" type="date"> <div class="icon-ios"></div>
</div>


                    </div>
                </div>
                            <div class="col-lg col-md-3 col-6">
                    <div class="form-theme_item">
                        <div class="position-relative">
    <input class="form-control" value="<?=$todate;?>"  name="to_date" type="date"><div class="icon-ios"></div>
</div>


                    </div>
                </div>
                            <div class="col-12 col-md flex-lg-grow-0 d-flex align-items-center px-0">
            <button class="btn button-theme btn-primary btn-small text-nowrap m-1 my-md-0" type="submit" name="submit" value="filter">
                <span class="fas fa-search me-1"></span>
                Lọc
            </button>
            <a href="<?=BASE_URL('doithecao');?>" class="btn button-theme btn-danger btn-small text-nowrap m-1 my-md-0">
                <i class="fas fa-trash-alt me-1"></i>
                Bỏ lọc
            </a>
        </div>
    </div>
</form>
</div>

                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-module">
                        <tbody>
                            
                        <tr>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Mã thẻ</th>
                            <th class="text-center">Seri</th>
                            <th class="text-center">Nhà mạng</th>
                            <th class="text-center">Khai</th>
                            <th class="text-center">Thực</th>
                            <th class="text-center">Phí</th>
                            <th class="text-center">Nhận</th>
                            <th class="text-center">Ngày</th>
                            <th class="text-center">Request ID</th>
                        </tr>
                        <?php foreach($IULA->get_list($danhsachthe) as $card )  { ?>
                               <tr>
                                <td><?=status_chargings($card['status']);?> </td>
                                <td class="text-center"> <?=$card['code'];?></td>
                                <td class="text-center"> <?=$card['serial'];?></td>
                                <td class="text-center"> <?=$card['telco'];?></td>
                                <td class="text-center"><?=format_cash($card['post_value']);?></td>
                                <td class="text-center"><?=format_cash($card['real_value']);?></td>
                                <td class="text-center"><?=$card['fees'];?>%</td>
                                <td class="text-center"><?=format_cash($card['amount']);?></td>
                                <td class="text-center"><?=$card['created_at'];?></td>
                                <td><?=$card['request_id'] ??'';?>
                                <button id="callback_<?=$card['id'];?>" class="btn btn-primary  btn-block callback-btn callback-btn-small">Callback</button></td>
                            </tr>
                                <?php }?>
                            <tfoot>
                            <tr>
                                <td colspan="17">
                                    <div class="float-right">
                                                                                      Tổng gửi:
                                            <strong><?php

    $sumPostValue = $IULA->get_row("SELECT SUM(`post_value`) FROM `chargings` WHERE  $where")['SUM(`post_value`)'];
    echo format_cash($sumPostValue) . 'đ';

?></strong>
                                                                                                                                  |  Tổng thực:
                                            <strong><?php

    $sumPostValue = $IULA->get_row("SELECT SUM(`real_value`) FROM `chargings` WHERE  $where")['SUM(`real_value`)'];
    echo format_cash($sumPostValue) . 'đ';

?></strong>
                                                                                                                                  |  Số tiền:
                                            <strong><?php

    $sumPostValue = $IULA->get_row("SELECT SUM(`amount`) FROM `chargings` WHERE  $where")['SUM(`amount`)'];
    echo format_cash($sumPostValue) . 'đ';

?></strong>
                                                                                                                        </div>
                                </td>
                            </tr>
                            </tfoot>
                                            </table>
                </div>
                <ul class="pagination" role="navigation">
                                        <?php
                                $total = $IULA->num_rows(" SELECT * FROM `chargings` WHERE $where ORDER BY id DESC ");
                                if ($total > $sotin1trang){echo '<center>' . pagination(BASE_URL("doithecao?code=$code&serial=$serial&request_id=$request_id&telco=$telco&status=$status&from_date=$fromdate&to_date=$todate&"), $from, $total, $sotin1trang) . '</center>';}?>
        </ul>     </div>

            </div>
        </div>
    
        </div>
    </div>
</div>



            
            </div>
        </div>

<br>
 

<script type="text/javascript">
$(document).ready(function() {
  $("button[id^='callback_']").on("click", function() {
    var cardId = $(this).attr("id").split("_")[1];
    var token = $("#token").val();
    $(this).html("Callback").prop("disabled", true);
    
    $.ajax({
      url: "<?=BASE_URL('frontend/chargings/controllers/recallback.php');?>",
      method: "POST",
      data: {
        id: cardId ,
        token: token
      },
      success: function(response) {
        $("#thongbao").html(response);
        $("button[id='callback_" + cardId + "']").html("Callback").prop("disabled", false);
      }
    });
  });
});
</script>


<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>