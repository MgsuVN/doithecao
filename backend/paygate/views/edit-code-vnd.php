

 <p>Cấu hình này áp dụng cho toàn bộ ngân hàng hệ thống( min nạp, min rút, giới hạn )</p>
          <div class="row row5">
            <div class="col-lg-4">
                <div class="form-m1">
                    <div class="row row5">
                        <div class="col-sm-12">
                            <label for="name" class="col-form-label py-0 font-weight-bold">Tên: </label>
                            <input name="name" type="text" class="form-control" id="name"
                                   value="<?=$paygates['name'];?>">
                        </div>
                        <div class="col-sm-12">
                            <label for="code" class="col-form-label py-0 font-weight-bold">Mã cổng: </label>
                            <input name="code" type="text" class="form-control" id="code"
                                   value="<?=$paygates['code'];?>" readonly="readonly">
                        </div>
                      
                        <div class="col-sm-12">
                            <label for="status" class="col-form-label py-0 font-weight-bold">Trạng thái</label>
                            <div class="custom-control custom-switch switch-module ">
                                <input type="checkbox" class="custom-control-input" data-table="paygates"
                                       data-id="<?=$paygates['id'];?>" data-col="status" name="status"
                                       id="status<?=$paygates['id'];?>"  <?=$paygates['status'] == '1' ? 'checked' : '';?> >
                                <label class="custom-control-label" for="status<?=$paygates['id'];?>"></label>
                            </div>
                        </div>
                        
                      <div class="col-sm-12">
                                <label for="tags" class="col-form-label py-0 font-weight-bold">Cổng hỗ trợ nạp:</label>
                                <select name="deposit_paygate[]" class="form-control initSelect2" multiple="multiple"
                                        data-placeholder="Chọn cổng nạp">
                                           <?php foreach($IULA->get_list(" SELECT * FROM `paygates` ") as $listnap) { ?>  
                                                       <option value="<?=$listnap['code'];?>"
                                                    <?php if (is_array(json_decode($paygates['deposit_paygate'], true)) && in_array($listnap['code'], json_decode($paygates['deposit_paygate'], true))) {  echo 'selected="selected"';}?> >
                                                <?=$listnap['code'];?>
                                            </option>
                                                    <?php }?>      
                                                                                                            </select>
                            </div>
                            <div class="col-sm-12">
                                <label for="tags" class="col-form-label py-0 font-weight-bold">Cổng hỗ trợ rút:</label>
                                <select name="withdraw_paygate[]" class="form-control initSelect2" multiple="multiple"
                                        data-placeholder="Chọn cổng rút">
                                       <?php foreach($IULA->get_list(" SELECT * FROM `paygates`") as $listrut) { ?>  
                                                       <option value="<?=$listrut['code'];?>"
                                                    <?php if (is_array(json_decode($paygates['withdraw_paygate'], true)) && in_array($listrut['code'], json_decode($paygates['withdraw_paygate'], true))) {  echo 'selected="selected"';}?> >
                                                <?=$listrut['code'];?>
                                            </option>
                                                    <?php }?>      
                                                         </select>
                            </div>
                         <div class="col-sm-12">
                            <label for="tags" class="col-form-label py-0 font-weight-bold">Nhóm khách hàng được dùng:</label>
                            <select name="groups[]" id="groups" class="form-control initSelect2" multiple="multiple"
                                    data-placeholder="Thêm nhóm">
                                                                                                            <option value="nhom_ck_1"
                                              <?php if (is_array(json_decode($paygates['allow_groups'], true)) && in_array('nhom_ck_1', json_decode($paygates['allow_groups'], true))) {  echo 'selected="selected"';}?> >
                                            <?=$IULA->site('ten_nhom_ck_1');?>
                                        </option>
                                                                            <option value="nhom_ck_2"
                                               <?php if (is_array(json_decode($paygates['allow_groups'], true)) && in_array('nhom_ck_2', json_decode($paygates['allow_groups'], true))) {  echo 'selected="selected"';}?>
                                             ><?=$IULA->site('ten_nhom_ck_2');?>
                                        </option>
                                                                            <option value="nhom_ck_3"
                                                 <?php if (is_array(json_decode($paygates['allow_groups'], true)) && in_array('nhom_ck_3', json_decode($paygates['allow_groups'], true))) {  echo 'selected="selected"';}?> >
                                            <?=$IULA->site('ten_nhom_ck_3');?>
                                        </option>
                                         <option value="nhom_ck_4"
                                                 <?php if (is_array(json_decode($paygates['allow_groups'], true)) && in_array('nhom_ck_4', json_decode($paygates['allow_groups'], true))) {  echo 'selected="selected"';}?> >
                                            <?=$IULA->site('ten_nhom_ck_4');?>
                                        </option>
                                                                                                </select>
                        </div>
                       
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <fieldset class="border p-3">
                    <legend class="w-auto text-danger">Nạp tiền</legend>

                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                        <thead>
                        <tr>
                            <th></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_4');?></th>

                        </tr>
                        </thead>
                        <tbody>
                            <td><strong>Số tiền nạp tối thiểu (<span
                                            class="valuemoney">VND</span>)</strong>
                                <br>
                                <small class="text-muted">Xóa trắng là không giới hạn</small>
                            </td>
                                                            <td>
                                    <input name="d_min[nhom_ck_1]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_min['nhom_ck_1'];?>">
                                </td>
                                                            <td>
                                    <input name="d_min[nhom_ck_2]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_min['nhom_ck_2'];?>">
                                </td>
                                                            <td>
                                    <input name="d_min[nhom_ck_3]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_min['nhom_ck_3'];?>">
                                </td>
                                  <td>
                                    <input name="d_min[nhom_ck_4]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_min['nhom_ck_4'];?>">
                                </td>
                                                       
                                                    </tr>

                        <tr>
                            <td><strong>Số tiền nạp đối đa (<span
                                            class="valuemoney">VND</span>)</strong>
                                <br>
                                <small class="text-muted">Xóa trắng là không giới hạn</small>
                            </td>
                                                            <td>
                                    <input name="d_max[nhom_ck_1]" type="number" step="0.0001"
                                           class="form-control"
                                           value="<?=$d_max['nhom_ck_1'];?>">
                                </td>
                                                            <td>
                                    <input name="d_max[nhom_ck_2]" type="number" step="0.0001"
                                           class="form-control"
                                           value="<?=$d_max['nhom_ck_2'];?>">
                                </td>
                                                            <td>
                                    <input name="d_max[nhom_ck_3]" type="number" step="0.0001"
                                           class="form-control"
                                           value="<?=$d_max['nhom_ck_3'];?>">
                                </td>
                                 <td>
                                    <input name="d_max[nhom_ck_4]" type="number" step="0.0001"
                                           class="form-control"
                                           value="<?=$d_max['nhom_ck_4'];?>">
                                </td>
                                                          
                                                    </tr>

                        <tr>
                            <td><strong>Giới hạn nạp ngày (<span
                                            class="valuemoney">VND</span>)</strong>
                                <br>
                                <small class="text-muted">Xóa trắng là không giới hạn</small>
                            </td>
                                                            <td>
                                    <input name="d_daily_limit[nhom_ck_1]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_daily_limit['nhom_ck_1'];?>">
                                </td>
                                                            <td>
                                    <input name="d_daily_limit[nhom_ck_2]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_daily_limit['nhom_ck_2'];?>">
                                </td>
                                                            <td>
                                    <input name="d_daily_limit[nhom_ck_3]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_daily_limit['nhom_ck_3'];?>">
                                </td>
                                 <td>
                                    <input name="d_daily_limit[nhom_ck_4]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_daily_limit['nhom_ck_4'];?>">
                                </td>
                                                           
                                                    </tr>
                        </tbody>
                    </table>
                </fieldset>
                <fieldset class="border p-3">
                    <legend class="w-auto text-danger">Rút tiền</legend>
                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                        <thead>
                        <tr>
                            <th></th>
                                                                  <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_4');?></th>

                        </tr>
                        </thead>
                        <tbody>
                      <tr>
                            <td><strong>Số tiền rút tối thiểu (<span
                                            class="valuemoney">VND</span>)</strong>
                                <br>
                                <small class="text-muted">Xóa trắng là không giới hạn</small>
                            </td>
                                                            <td>
                                    <input name="w_min[nhom_ck_1]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_min['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_min[nhom_ck_2]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_min['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_min[nhom_ck_3]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_min['nhom_ck_3'] ?? '';?>">
                                </td>
                                   <td>
                                    <input name="w_min[nhom_ck_4]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_min['nhom_ck_4'] ?? '';?>">
                                </td>
                                                    </tr>

                        <tr>
                            <td><strong>Số tiền rút đối đa (<span
                                            class="valuemoney">VND</span>)</strong>
                                <br>
                                <small class="text-muted">Xóa trắng là không giới hạn</small>
                            </td>
                                                            <td>
                                    <input name="w_max[nhom_ck_1]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_max['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_max[nhom_ck_2]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_max['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_max[nhom_ck_3]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_max['nhom_ck_3'] ?? '';?>">
                                </td>
                                     <td>
                                    <input name="w_max[nhom_ck_4]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_max['nhom_ck_4'] ?? '';?>">
                                </td>
                                                    </tr>

                        <tr>
                            <td><strong>Giới hạn rút ngày (<span
                                            class="valuemoney">VND</span>)</strong>
                                <br>
                                <small class="text-muted">Xóa trắng là không giới hạn</small>
                            </td>
                                                            <td>
                                    <input name="w_daily_limit[nhom_ck_1]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_daily_limit['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_daily_limit[nhom_ck_2]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_daily_limit['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_daily_limit[nhom_ck_3]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_daily_limit['nhom_ck_3'] ?? '';?>">
                                </td>
                                <td>
                                    <input name="w_daily_limit[nhom_ck_4]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_daily_limit['nhom_ck_4'] ?? '';?>">
                                </td>
                                           
                                                    </tr>
                        </tbody>
                    </table>
                </fieldset>
                
                <fieldset class="border p-3">
                        <legend class="w-auto text-danger">Chuyển tiền</legend>
                    <table class="table table-bordered table-striped table-hover table-module mb-0">
                            <thead>
                            <tr>
                                <th></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_1');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_2');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_3');?></th>
                                                                    <th><?=$IULA->site('ten_nhom_ck_4');?></th>
                                                                    
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><strong>Phí cố định (<span
                                                class="valuemoney">VND</span>)</strong>
                                </td>
                                                                    <td>
                                        <input name="t_fixed_fees[nhom_ck_1]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_fixed_fees['nhom_ck_1'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_fixed_fees[nhom_ck_2]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_fixed_fees['nhom_ck_2'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_fixed_fees[nhom_ck_3]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_fixed_fees['nhom_ck_3'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_fixed_fees[nhom_ck_4]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_fixed_fees['nhom_ck_4'] ?? '';?>">
                                    </td>
                                                            </tr>

                            <tr>
                                <td><strong>Phí phần trăm (%)</strong></td>
                                                                    <td>
                                        <input name="t_percent_fees[nhom_ck_1]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_percent_fees['nhom_ck_1'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_percent_fees[nhom_ck_2]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_percent_fees['nhom_ck_2'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_percent_fees[nhom_ck_3]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_percent_fees['nhom_ck_3'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_percent_fees[nhom_ck_4]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_percent_fees['nhom_ck_4'] ?? '';?>">
                                    </td>
                                                            </tr>
                            <tr>
                                <td><strong>Ngưỡng chuyển không tính phí (<span
                                                class="valuemoney">VND</span>)</strong>
                                </td>
                                                                    <td>
                                        <input name="t_nofees[nhom_ck_1]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_nofees['nhom_ck_1'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_nofees[nhom_ck_2]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_nofees['nhom_ck_2'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_nofees[nhom_ck_3]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_nofees['nhom_ck_3'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_nofees[nhom_ck_4]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_nofees['nhom_ck_4'] ?? '';?>">
                                    </td>
                                                            </tr>

                            <tr>
                                <td><strong>Số tiền chuyển tối thiểu (<span
                                                class="valuemoney">VND</span>)</strong>
                                    <br>  <span class="text-muted"> xóa trắng là không giới hạn</span></td>
                                                                    <td>
                                        <input name="t_min[nhom_ck_1]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_min['nhom_ck_1'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_min[nhom_ck_2]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_min['nhom_ck_2'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_min[nhom_ck_3]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_min['nhom_ck_3'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_min[nhom_ck_4]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_min['nhom_ck_4'] ?? '';?>">
                                    </td>
                                                            </tr>

                            <tr>
                                <td><strong>Số tiền chuyển đối đa (<span
                                                class="valuemoney">VND</span>)</strong>
                                    <br> <span class="text-muted"> xóa trắng là không giới hạn</span></td>
                                                                    <td>
                                        <input name="t_max[nhom_ck_1]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_max['nhom_ck_1'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_max[nhom_ck_2]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_max['nhom_ck_2'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_max[nhom_ck_3]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_max['nhom_ck_3'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_max[nhom_ck_4]" type="number" step="0.0001"
                                               class="form-control"
                                               value="<?=$t_max['nhom_ck_4'] ?? '';?>">
                                    </td>
                                                            </tr>

                            <tr>
                                <td><strong>Giới hạn chuyển ngày (<span
                                                class="valuemoney">VND</span>)</strong>
                                    <br>  <span class="text-muted"> xóa trắng là không giới hạn</span></td>
                                                                    <td>
                                        <input name="t_daily_limit[nhom_ck_1]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_daily_limit['nhom_ck_1'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_daily_limit[nhom_ck_2]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_daily_limit['nhom_ck_2'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_daily_limit[nhom_ck_3]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_daily_limit['nhom_ck_3'] ?? '';?>">
                                    </td>
                                                                    <td>
                                        <input name="t_daily_limit[nhom_ck_4]" type="number"
                                               step="0.0001" class="form-control"
                                               value="<?=$t_daily_limit['nhom_ck_4'] ?? '';?>">
                                    </td>
                                                            </tr>
                            </tbody>
                        </table>
                        

                    </fieldset>
            </div>
        </div>