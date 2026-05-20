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
                    </div>
            </div>
    </div>                </div>
            </div>
                <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                                <div class="card">
                    <div class="card-header" style="border-bottom: 0">
                        <h3 class="card-title">Link cron rút, nạp, lấy chiết khấu...</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="card-body row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Url: </label>
                                    <input name="name" type="text" class="form-control" 
                                           value="<?=BASE_URL("cron/dichvudark.php");?>"   placeholder="">
                                </div>
                                <div class="form-group">
                                    <label for="name">Thời gian cron gần nhất: </label>
                                    <input name="code" type="text" class="form-control" 
                                           value="<?=timeAgo($IULA->site('time_cron'));?>" readonly="readonly">
                                          <i>mặc định cron sẽ chạy 1p/lần nếu web bạn không chạy hãy tự tạo cron bằng các web bên dưới</i>
                                </div>
                                <div class="form-group">
                                    <label for="name">Lưu ý: </label>
                                     <textarea style="height: 200px;"  class="form-control">Thời gian cron gần nhất nếu quá 10 phút trước thì kiểm tra lại nhé hoặc tự cài cron URL bên nhé</textarea>
                                </div>
                                 <div class="form-group">
                                    <label for="name">Thời gian Limit cron: </label>
                                    <input name="code" type="text" class="form-control" 
                                           value="Mặc định 20s cho phép cron 1 lần" readonly="readonly">
                                </div>
                                 <div class="form-group">
                                    <label for="name">Website tạo cron 1: </label>
                                    <input name="code" type="text" class="form-control" 
                                           value="https://dichvudark.vip/cronjob" readonly="readonly">
                                </div>
                                  <div class="form-group">
                                    <label for="name">Website tạo cron  2: </label>
                                    <input name="code" type="text" class="form-control" 
                                           value="https://khocodevip.com/cronjob" readonly="readonly">
                                </div>
                                 
                              
                            </div>

                        </div>
                        <!-- /.card-body -->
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