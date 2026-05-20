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
                                    <label for="bank_name" class="col-form-label py-0 font-weight-bold">Tên ngân hàng : </label>
                                    <input name="configs[bank_name]" type="text" class="form-control"
                                           value="<?=$configs['bank_name'] ?? '';?>">
                                </div>
                                                            <div class="col-sm-12">
                                    <label for="account_name" class="col-form-label py-0 font-weight-bold">Tên chủ tài khoản [PHẢI THÊM]: </label>
                                    <input name="configs[account_name]" type="text" class="form-control"
                                           value="<?=$configs['account_name'] ?? '';?>">
                                </div>
                                                            <div class="col-sm-12">
                                    <label for="account_num" class="col-form-label py-0 font-weight-bold">Số tài khoản [PHẢI THÊM]: </label>
                                    <input name="configs[account_num]" type="text" class="form-control"
                                           value="<?=$configs['account_num'] ?? '';?>">
                                </div>
                                 <div class="col-sm-12">
                                    <label for="account_num" class="col-form-label py-0 font-weight-bold">Mật khẩu [Nếu Nạp Qua API Thì Thêm]: </label>
                                    <input name="configs[account_password]" type="text" class="form-control"
                                           value="<?=$configs['account_password'] ?? '';?>">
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
                            <label for="balance" class="col-form-label py-0 font-weight-bold">Số dư (VND) </label>
                            <input name="balance" type="text" class="form-control" id="balance"
                                   value="<?=$paygates['balance'];?>">
                        </div>
                     
                        <div class="col-sm-12">
                            <label for="mid_bank" class="col-form-label py-0 font-weight-bold">Mã liên ngân hàng(để tạo qr nạp/ rút): <a href="<?=BASE_URL('admin/paygate/list-mid-bank');?>" target="_blank">[Xem danh
                                    sách]</a></label>
                            <input name="mid_bank" type="text" class="form-control"
                                   value="<?=$paygates['mid_bank'];?>">
                        </div>
                        <div class="col-sm-12">
                            <label for="tags" class="col-form-label py-0 font-weight-bold">Nhóm khách hàng được dùng:</label>
                            <select name="groups[]" id="groups" class="form-control initSelect2" multiple="multiple"
                                    data-placeholder="Thêm nhóm">
                                                                                                            <option value="nhom_ck_1"
                                              <?php if (is_array(json_decode($paygates['allow_groups'] ?? '', true)) && in_array('nhom_ck_1', json_decode($paygates['allow_groups'] ?? '', true))) {  echo 'selected="selected"';}?> >
                                            <?=$IULA->site('ten_nhom_ck_1');?>
                                        </option>
                                                                            <option value="nhom_ck_2"
                                               <?php if (is_array(json_decode($paygates['allow_groups'] ?? '', true)) && in_array('nhom_ck_2', json_decode($paygates['allow_groups'] ?? '', true))) {  echo 'selected="selected"';}?>
                                             ><?=$IULA->site('ten_nhom_ck_2');?>
                                        </option>
                                                                            <option value="nhom_ck_3"
                                                 <?php if (is_array(json_decode($paygates['allow_groups'] ?? '', true)) && in_array('nhom_ck_3', json_decode($paygates['allow_groups'] ?? '', true))) {  echo 'selected="selected"';}?> >
                                            <?=$IULA->site('ten_nhom_ck_3');?>
                                        </option>
                                         <option value="nhom_ck_4"
                                                 <?php if (is_array(json_decode($paygates['allow_groups'] ?? '', true)) && in_array('nhom_ck_4', json_decode($paygates['allow_groups'] ?? '', true))) {  echo 'selected="selected"';}?> >
                                            <?=$IULA->site('ten_nhom_ck_4');?>
                                        </option>
                                                                                                </select>
                        </div>
                      
                       <div class="col-sm-12">
                            <label for="sort" class="col-form-label py-0 font-weight-bold">Sắp xếp: </label>
                            <input name="sort" type="number" class="form-control" id="sort"
                                   value="<?=$paygates['sort'];?>">
                        </div>
                        <div class="col-sm-12">
                            <label for="tags" class="col-form-label py-0 font-weight-bold">Nhà cung cấp xử lý rút tiền từ ví:</label>
                            <select name="withdraw_vendor" class="form-control">
                                <option value="">-- Chọn đơn vị xử lý --</option>
                                     <?php foreach($IULA->get_list(" SELECT * FROM `paygate_vendors`") as $listpaygate_vendors_w) { ?>  
                                  <option value="<?=$listpaygate_vendors_w['code'];?>"    <?php if ($paygates['withdraw_vendor']==  $listpaygate_vendors_w['code']) {  echo 'selected="selected"';}?>><?=$listpaygate_vendors_w['code'];?></option>
                                     <?php }?>      
                                                                                                </select>
                        </div>
                        <div class="col-sm-12">
                            <label for="tags" class="col-form-label py-0 font-weight-bold">Nhà cung cấp lấy lịch sử nạp tiền:</label>
                            <select name="deposit_vendor" class="form-control">
                                <option value="">-- Chọn đơn vị xử lý --</option>
                                 <?php foreach($IULA->get_list(" SELECT * FROM `paygate_vendors`") as $listpaygate_vendors_d) { ?>  
                                  <option value="<?=$listpaygate_vendors_d['code'];?>"    <?php if ($paygates['deposit_vendor']==  $listpaygate_vendors_d['code']) {  echo 'selected="selected"';}?>><?=$listpaygate_vendors_d['code'];?></option>
                                     <?php }?>      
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
                        <tr>
                            <td><strong>Phí cố định (<span
                                            class="valuemoney">VND</span>)</strong>
                            </td>
                                                            <td>
                                    <input name="d_fixed_fees[nhom_ck_1]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$d_fixed_fees['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="d_fixed_fees[nhom_ck_2]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$d_fixed_fees['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="d_fixed_fees[nhom_ck_3]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$d_fixed_fees['nhom_ck_3'] ?? '';?>">
                                </td>
                                 <td>
                                    <input name="d_fixed_fees[nhom_ck_4]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$d_fixed_fees['nhom_ck_4'] ?? '';?>">
                                </td>
                                                    </tr>

                        <tr>
                            <td><strong>Phí phần trăm (%)</strong></td>
                                                            <td>
                                    <input name="d_percent_fees[nhom_ck_1]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_percent_fees['nhom_ck_1']  ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="d_percent_fees[nhom_ck_2]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_percent_fees['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="d_percent_fees[nhom_ck_3]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_percent_fees['nhom_ck_3'] ?? '';?>">
                                </td>
                                <td>
                                    <input name="d_percent_fees[nhom_ck_4]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$d_percent_fees['nhom_ck_4'] ?? '';?>">
                                </td>
                                                       
                                                    </tr>
                        <tr>
                            <td><strong>Ngưỡng nạp không tính phí (<span
                                            class="valuemoney">VND</span>)</strong>
                            </td>
                                                            <td>
                                    <input name="d_nofees[nhom_ck_1]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_nofees['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="d_nofees[nhom_ck_2]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_nofees['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="d_nofees[nhom_ck_3]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_nofees['nhom_ck_3'] ?? '';?>">
                                </td>
                                  <td>
                                    <input name="d_nofees[nhom_ck_4]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$d_nofees['nhom_ck_4'] ?? '';?>">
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
                            <td><strong>Phí cố định (<span
                                            class="valuemoney">VND</span>)</strong>
                            </td>
                                                            <td>
                                    <input name="w_fixed_fees[nhom_ck_1]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$w_fixed_fees['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_fixed_fees[nhom_ck_2]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$w_fixed_fees['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_fixed_fees[nhom_ck_3]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$w_fixed_fees['nhom_ck_3'] ?? '';?>">
                                </td>
                                 <td>
                                    <input name="w_fixed_fees[nhom_ck_4]" type="number"
                                           step="0.00001"
                                           class="form-control"
                                           value="<?=$w_fixed_fees['nhom_ck_4'] ?? '';?>">
                                </td>
                                                    </tr>

                        <tr>
                            <td><strong>Phí phần trăm (%)</strong></td>
                                                            <td>
                                    <input name="w_percent_fees[nhom_ck_1]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_percent_fees['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_percent_fees[nhom_ck_2]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_percent_fees['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_percent_fees[nhom_ck_3]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_percent_fees['nhom_ck_3'] ?? '';?>">
                                </td>
                                  <td>
                                    <input name="w_percent_fees[nhom_ck_4]" type="number"
                                           step="0.0001" class="form-control"
                                           value="<?=$w_percent_fees['nhom_ck_4'] ?? '';?>">
                                </td>
                                               
                                                    </tr>
                        <tr>
                            <td><strong>Ngưỡng rút không tính phí (<span
                                            class="valuemoney">VND</span>)</strong>
                            </td>
                                                            <td>
                                    <input name="w_nofees[nhom_ck_1]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_nofees['nhom_ck_1'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_nofees[nhom_ck_2]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_nofees['nhom_ck_2'] ?? '';?>">
                                </td>
                                                            <td>
                                    <input name="w_nofees[nhom_ck_3]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_nofees['nhom_ck_3'] ?? '';?>">
                                </td>
                                  <td>
                                    <input name="w_nofees[nhom_ck_4]" type="number" step="0.00001"
                                           class="form-control"
                                           value="<?=$w_nofees['nhom_ck_4'] ?? '';?>">
                                </td>
                                                    </tr>
                                                    
                                                  
                      
                        </tbody>
                    </table>
                </fieldset>
                
              
            </div>
        </div>