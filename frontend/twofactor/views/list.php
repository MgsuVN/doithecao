<?php

    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__.'/../../../models/is_user.php');
    require_once(__DIR__."/../../../frontend/page/views/header.php");
    require_once(__DIR__."/../../../frontend/page/views/nav.php");
?>



<div id="main" class="main">
                <div class="section-breadcrumb">
        <div class="container">
            <ol class="breadcrumb bg-transparent rounded-0 mb-0 p-0">
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url;?>">Trang chủ</a>
                </li>
                                <li class="breadcrumb-item">
                    <a href="<?=$base_url.$_SERVER['REQUEST_URI'];?>">Bảo mật tài khoản</a>
                </li>
                            </ol>
        </div>
    </div>
     <div class="section-gap">
        <div class="container">
                
    <div class="section-gap">
        <div class="description mb-3">
            <div class="title">
                Bảo mật tài khoản
            </div>
        </div>
        <div class="alert-custom alert alert-warning"><a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
           <?=base64_decode($IULA->site('notice_baomat'));?> 
        </div>
        <div class="mt-4">
            <table class="table table-condensed table-module">
                <tbody>
                                            <tr>
                            <td style="width: 10%;padding-right: 0px!important;">
                                <img src="<?=BASE_URL("assets/img/GoogleAuth.png");?>"></td>
                            <td style="padding-left: 10px!important;width: 75%"><span
                                    style="font-size: 16px"><strong>Bảo mật bằng GoogleAuth </strong></span><br>
                                <span class="small">Mã xác thực sẽ hiện trên App điện thoại của bạn (Mức an toàn cao)</span>
                            </td>
                            <td> <?php  if($getUser['twofactor'] != '2FA'){ ?>   
                              <span class="badge badge-secondary badge-module">
                                        Đang tắt
                                    </span>
                                     <?php   } else if($getUser['twofactor'] == '2FA'){ ?>
                                   <span class="badge badge-success badge-module">
                                        Đang bật
                                    </span>    
                                       <?php }?> </td>
                                       
                                          <td style="width: 15%" class="text-center">
                                            <?php  if($getUser['twofactor'] != '2FA'){ ?>   
                                           <a class="btn btn-outline-success btn-sm_table"
                                       href="<?=BASE_URL("security/active-googleauth");?>">Kích hoạt</a>
                                        <?php   } else if($getUser['twofactor'] == '2FA'){ ?>
                                      
                                          <a class="btn btn-outline-danger btn-sm_table"
                                       href="<?=BASE_URL("security/disable-googleauth");?>">Tắt</a>
                                       <?php   }?>
                                                            </td>
                        </tr>
                                            <tr>
                            <td style="width: 10%;padding-right: 0px!important;">
                                <img src="<?=BASE_URL("assets/img/Mkc2.png");?>"></td>
                            <td style="padding-left: 10px!important;width: 75%"><span
                                    style="font-size: 16px"><strong>Bảo mật bằng mật khẩu cấp 2 </strong></span><br>
                                <span class="small">Bạn sẽ nhập mật khẩu cấp 2 mỗi khi có giao dịch (Mức an toàn thấp)</span>
                            </td>
                            <td>
                                <?php  if($getUser['twofactor'] != 'MKC2'){ ?>   
                                <span class="badge badge-secondary badge-module">
                                        Đang tắt
                                    </span>
                                       <?php   } else if($getUser['twofactor'] == 'MKC2'){ ?>
                                    <span class="badge badge-success badge-module">
                                        Đang bật
                                    </span>    
                                       <?php }?> </td>
                                       
                                       
                                  
                            <td style="width: 15%" class="text-center">
                                  <?php  if($getUser['twofactor'] != 'MKC2'){ ?>      
                                  <a class="btn btn-outline-success btn-sm_table"
                                       href="<?=BASE_URL("security/active-two-level-password");?>">Kích hoạt</a>
                                   <?php   } else if($getUser['twofactor'] == 'MKC2'){ ?>     
                                     <a class="btn btn-outline-danger btn-sm_table"
                                       href="<?=BASE_URL("security/disable-two-level-password");?>">Tắt</a>
                                         <?php }?>
                                                            </td>
                        </tr>
                                                    </tbody>
            </table>
        </div>
    </div>

        </div>
    </div>
</div>




<?php 
    require_once(__DIR__."/../../../frontend/page/views/footer.php");
?>