        <div class="col-md-4 mt-4 mt-md-0">
                <div class="card card-service">
                <div class="card-body">
                    <div class="media">
                        <div class="media-body">
                            <p>
                                Số dư
                            </p>
                            <h5><?=format_cash($getUser['money']);?>đ</h5>
                        </div>
                        <a href="<?=$base_url;?>/wallet/history/vnd"
                           class="btn btn-theme_primary btn-small ml-3" type="button">
                            Lịch sử giao dịch
                        </a>
                    </div>
                </div>
            </div>
            <div class="card card-service">
                <div class="card-body">
                    <div class="media">
                        <div class="media-body">
                            <p>
                                  <?php  if($getUser['twofactor'] == '2FA'){ ?>
                                        Bảo mật bằng GoogleAuth
                                         <?php  } else if($getUser['twofactor'] == 'MKC2'){?>  
                                       Bảo mật bằng mật khẩu cấp 2
                                       <?php  }?>  
                                                                   
                                </p>
                                                        <h5>   <?php  if($getUser['twofactor'] != null){ ?>
                                                                   Đang bật
                                                                   <?php  } else{?>  
                                                                   Đang tắt 
                                                                   <?php  }?>  
                                                            </h5>
                        </div>
                        <a href="<?=$base_url;?>/security/list" class="btn btn-theme_primary btn-small ml-3"
                           type="button">
                            Bảo mật
                        </a>
                    </div>
                </div>
            </div>
                    </div>