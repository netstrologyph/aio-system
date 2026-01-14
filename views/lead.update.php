<?php $temp = $data['result_data']; ?>
<?php for ($x = 0; $x< count($temp); $x++) { ?>

							<div id="client-card">
								<input type="hidden" id="lid" name="lid" value="<?php echo $temp[$x]['id']; ?>" />
                                

                                <div class="row form-group-login form-settings-updatemenuoption">
                                    <div class="col-6 col-lg-6">
                                        <div class="form-group">

                                                <label class="form-label" for="firstNameLabel">First Name <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-user-circle"></i></span>
                                                    </div>
                                                    <input name="br__first_name" value="<?php echo $temp[$x]['first_name']; ?>" placeholder="Enter first name" class="form-control" type="text" />
                                                </div>

                                                <label class="form-label" for="firstNameLabel">Last Name <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-user-circle"></i></span>
                                                    </div>
                                                    <input name="br__last_name" value="<?php echo $temp[$x]['last_name']; ?>" placeholder="Enter last name" class="form-control" type="text" />
                                                </div>

                                                <label class="form-label" for="firstNameLabel">Email <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-envelope-square"></i></span>
                                                    </div>
                                                    <input name="br__email" value="<?php echo $temp[$x]['email']; ?>" placeholder="Enter email" class="form-control" type="text" />
                                                </div>

                                                <label class="form-label" for="firstNameLabel">Company <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-industry"></i></span>
                                                    </div>
                                                    <input name="br__company" value="<?php echo $temp[$x]['company']; ?>" placeholder="Enter company" class="form-control" type="text" />
                                                </div>

                                                <label class="form-label" for="firstNameLabel">Address <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-address-card"></i></span>
                                                    </div>
                                                    <input name="br__address" value="<?php echo $temp[$x]['address']; ?>" placeholder="Enter address" class="form-control" type="text" />
                                                </div>


                                                <label class="form-label" for="firstNameLabel">City <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-city"></i></span>
                                                    </div>
                                                    <input name="br__city" value="<?php echo $temp[$x]['city']; ?>" placeholder="Enter city" class="form-control" type="text" />
                                                </div>


                                                <label class="form-label" for="firstNameLabel">Country <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-globe-asia"></i></span>
                                                    </div>
                                                    <select name="br__state" class="form-control">
                                                        <option value="<?php echo $temp[$x]['state']; ?>"><?php echo $temp[$x]['state']; ?></option>
                                                        <?php include("state_list.php"); ?>
                                                    </select> 
                                                </div>

                                                <label class="form-label" for="firstNameLabel">Postcode <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-landmark"></i></span>
                                                    </div>
                                                    <input name="br__postcode" value="<?php echo $temp[$x]['postcode']; ?>" placeholder="Enter postcode" class="form-control" type="text" />
                                                </div>

                                                <label class="form-label" for="firstNameLabel">Phone <span class="text-danger">*</span></label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                    </div>
                                                    <input name="br__phone" value="<?php echo $temp[$x]['phone']; ?>" placeholder="Enter phone" class="form-control" type="text" />
                                                </div>

                                                <label class="form-label" for="firstNameLabel">Group </label>
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                    </div>
                                                    <select name="br__group" id="br__group" class="form-control">
                                                            <option selected disabled>Select group</option>
                                                            <?php echo $data['group_options']; ?>
                                                    </select> 
                                                </div>                                                
                                                                                                                                                                                               
                                        </div>
                                    </div>
                                </div>                                                                        
                                
							</div>
                        </div>
<?php } ?>