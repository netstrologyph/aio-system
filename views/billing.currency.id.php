<?php $temp = $data['result_data']; ?>
                                      <input type="hidden" name="id_" value="<?php echo $temp[0]["id"]; ?>">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="code">Code<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="code" name="code_" value="<?php echo $temp[0]["code"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="code" />
                                                </div>
                                                <label class="form-label" for="sign">Sign<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="sign" name="sign_" value="<?php echo $temp[0]["sign"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="sign" />
                                                </div>
                                                <label class="form-label" for="num">Num<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="num" name="num_" value="<?php echo $temp[0]["num"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="num" />
                                                </div>
                                          </div>
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="e">E<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="e" name="e_" value="<?php echo $temp[0]["e"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="e" />
                                                </div>
                                                <label class="form-label" for="Currency">Currency<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="currency" name="currency_" value="<?php echo $temp[0]["currency"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="currency" />
                                                </div>
                                                <label class="form-label" for="Location">Location<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="location" name="location_" value="<?php echo $temp[0]["location"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="location" />
                                                </div>                                                                                                
                                          </div>
