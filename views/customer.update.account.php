<?php $temp = $data['result_data']; ?>

																<?php for ($x = 0; $x< count($temp); $x++) { ?>
                                                                <input type="hidden" id="br__id" name="br__id" value="<?php echo $temp[$x]['id']; ?>" />
                                                                <div class="row justify-content-start">
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <input id="br__first_name" name="br__first_name" value="<?php echo $temp[$x]['first_name']; ?>" type="text" class="form-control" />
                                                                            <label for="floatingInput">First Name</label>
                                                                        </div>                                            
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <input id="br__last_name" name="br__last_name" value="<?php echo $temp[$x]['last_name']; ?>" type="text" class="form-control" />
                                                                            <label for="floatingInput">Last Name</label>
                                                                        </div>                                            
                                                                    </div>                                    
                                                                </div> 
                                                                <div class="row justify-content-start">
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <input id="br__address" name="br__address" value="<?php echo $temp[$x]['address']; ?>" type="text" class="form-control" />
                                                                            <label for="floatingInput">Address</label>
                                                                        </div>                                            
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <input id="br__city" name="br__city" value="<?php echo $temp[$x]['city']; ?>" class="form-control" type="text" />
                                                                            <label for="floatingInput">City</label>
                                                                        </div>                                            
                                                                    </div>
                                                                </div> 
                                                                <div class="row justify-content-start">
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                                <select id="br__state" data-bs-toggle="tooltip" data-bs-placement="top" title="State" class="form-control">
                                                                                    <option value="<?php echo $temp[$x]['state']; ?>" selected><?php echo $temp[$x]['state']; ?></option>
                                                                                        <?php include("state_list.php"); ?>
                                                                                </select>                                
                                                                                <label for="floatingInput">Country</label>
                                                                        </div>                                            
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <input id="br__postcode" name="br__postcode" value="<?php echo $temp[$x]['postcode']; ?>" class="form-control" type="text" />
                                                                            <label for="floatingInput">Postcode</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row justify-content-start">
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <input id="br__phone" name="br__phone" value="<?php echo $temp[$x]['phone']; ?>" class="form-control" type="text" />
                                                                            <label for="floatingInput">Phone</label>
                                                                        </div>                                            
                                                                    </div>                                    
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <input id="br__email" name="br__email" value="<?php echo $temp[$x]['email']; ?>" class="form-control" type="text" />
                                                                            <label for="floatingInput">Email</label>
                                                                        </div>                                            
                                                                    </div>
                                                                </div>                                 
                                                                <div class="row justify-content-start">
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                        	<?php if($temp[$x]['type'] == "CUSTOMER") { ?>
                                                                            <input type="hidden" id="br__type" name="br__type" value="CUSTOMER">
                                                                            <?php } else { ?>
                                                                            <select id="br__type" name="br__type" class="form-control">
                                                                                <option value=""></option>
                                                                                <option value="ADMIN" <?php if($temp[$x]['type'] == "ADMIN") echo "selected"; ?>>ADMIN</option>
                                                                                <option value="CUSTOMER" <?php if($temp[$x]['type'] == "CUSTOMER") echo "selected"; ?>>CUSTOMER</option>
                                                                            </select>                                
                                                                            <label for="floatingInput">Type</label>
                                                                            <?php } ?>
                                                                        </div>                                            
                                                                    </div>                                    
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <select id="br__status" name="br__status" class="form-control">
                                                                                <option value=""></option>
                                                                                <option value="ACTIVE" <?php if($temp[$x]['status'] == "ACTIVE") echo "selected"; ?>>ACTIVE</option>
                                                                                <option value="INACTIVE" <?php if($temp[$x]['status'] == "INACTIVE") echo "selected"; ?>>INACTIVE</option>
                                                                                <option value="SUSPENDED" <?php if($temp[$x]['status'] == "SUSPENDED") echo "selected"; ?>>SUSPENDED</option>
                                                                            </select>
                                                                            <label for="floatingInput">Status</label>
                                                                        </div>                                            
                                                                    </div>
                                                                </div> 
                                                                <div class="row justify-content-start">
                                                                    <div class="col-6">
                                                                        <div class="form-floating mb-3">
                                                                            <select id="br__account_source_type" name="br__account_source_type" class="form-control">
                                                                                <option value=""></option>
                                                                                <option value="SITE" <?php if($temp[$x]['account_source_type'] == "SITE") echo "selected"; ?>>SITE</option>
                                                                                <option value="MEMBER" <?php if($temp[$x]['account_source_type'] == "MEMBER") echo "selected"; ?>>MEMBER</option>
                                                                            </select>                                
                                                                            <label for="floatingInput">Source Type</label>
                                                                        </div>                                            
                                                                    </div>                                    
                                                                    <div class="col-6">
                                                                    </div>
                                                                </div>                                                                 
																<?php } ?>
