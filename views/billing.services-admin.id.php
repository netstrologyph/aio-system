<?php $temp = $data['result_data']; ?>
                                      <input type="hidden" name="id_" value="<?php echo $temp[0]["id"]; ?>">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="code">Name<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="code" name="name_" value="<?php echo $temp[0]["name"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="code" />
                                                </div>
                                                <label class="form-label" for="sign">Description<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="sign_" name="sub_name_" value="<?php echo $temp[0]["sub_name"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="sign" />
                                                </div>
                                               
                                                <label class="form-label" for="sign">Type<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <select id="type_" name="type_" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="status">
                                                      <option value="<?php echo $temp[0]["type"]; ?>"><?php echo $temp[0]["type"]; ?></option>
                                                      <option value="SUBSCRIPTION">SUBSCRIPTION</option>
                                                      <option value="CREDIT">CREDIT</option>
                                                      <option value="OTHER">OTHER</option>
                                                   </select>                                                    
                                                </div>
                                                <label class="form-label" for="sign">Subscription period<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <select id="subscription_period_" name="subscription_period_" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="status">
                                                      <option value="<?php echo $temp[0]["subscription_period"]; ?><?php echo $_REQUEST["subscription_period"]; ?>"><?php echo $_REQUEST["subscription_period"]; ?></option>
                                                      <option value="1 DAY">1 DAY</option>
                                                      <option value="2 DAYS">2 DAYS</option>
                                                      <option value="3 DAYS">3 DAYS</option>
                                                      <option value="4 DAYS">4 DAYS</option>
                                                      <option value="5 DAYS">5 DAYS</option>
                                                      <option value="6 DAYS">6 DAYS</option>
                                                      <option value="1 WEEK">1 WEEK</option>
                                                      <option value="2 WEEKS">2 WEEKS</option>
                                                      <option value="3 WEEKS">3 WEEKS</option>                                                      
                                                      <option value="1 MONTH">1 MONTH</option>
                                                      <option value="2 MONTHS">2 MONTHS</option>
                                                      <option value="3 MONTHS">3 MONTHS</option>
                                                      <option value="4 MONTHS">4 MONTHS</option>
                                                      <option value="5 MONTHS">5 MONTHS</option>
                                                      <option value="6 MONTHS">6 MONTHS</option>
                                                      <option value="7 MONTHS">7 MONTHS</option>
                                                      <option value="8 MONTHS">8 MONTHS</option>
                                                      <option value="9 MONTHS">9 MONTHS</option>
                                                      <option value="10 MONTHS">10 MONTHS</option>
                                                      <option value="11 MONTHS">11 MONTHS</option>
                                                      <option value="1 YEAR">1 YEAR</option>
                                                      <option value="2 YEARS">2 YEARS</option>
                                                      <option value="3 YEARS">3 YEARS</option>
                                                      <option value="4 YEARS">4 YEARS</option>
                                                      <option value="5 YEARS">5 YEARS</option>                                                      
                                                   </select> 
                                                </div>                                                                                               
                                          </div>
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="sign">Photo<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input type="file" id="file" class="form-control" name="file" />
                                                </div>                                             
                                                <label class="form-label" for="sign">Quantity<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="sign" name="quantity_" value="<?php echo $temp[0]["quantity"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Quantity" />
                                                </div>                                              
                                                <label class="form-label" for="num">Status Active?<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <select id="active" name="active_" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="status">
                                                      <option value="<?php echo $temp[0]["active"]; ?>"><?php echo $temp[0]["active"]; ?></option>
                                                      <option value="Y">YES</option>
                                                      <option value="N">NO</option>
                                                   </select>
                                                </div>   
                                                <label class="form-label" for="sign">Credit<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="sign" name="credit_" value="<?php echo $temp[0]["credit"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Credit" />
                                                </div>                                                                                              
                                          </div>
                                          <div class="col-12 col-lg-12">
                                                <label class="form-label" for="num">Product Link<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <textarea id="num" name="product_link_" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top"><?php echo $temp[0]["product_link"]; ?></textarea>
                                                </div>                                               
                                          </div>       
                                          <div class="col-12 col-lg-12">
                                                <label class="form-label" for="num">Page Link<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <textarea id="num" name="product_page_link_" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top"><?php echo $temp[0]["product_page_link"]; ?></textarea>
                                                </div>                                               
                                          </div>                                                                              
                                          <div class="col-12 col-lg-12">
                                                <label class="form-label" for="num">Details<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <textarea id="num" name="details_" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top"><?php echo $temp[0]["details"]; ?></textarea>
                                                </div>                                               
                                          </div>                                          

