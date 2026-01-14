
                      <form id="answers_add_rule_form">
                            <div class="card-header border-dark">
                                <div class="row form-group-login form-settings-updatemenuoption">
                                    <div class="col-12 col-lg-12" style="display: none;">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel">Pricing Model </label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="far fa-sticky-note"></i></span>
                                                </div>
                                                <select id="br__category_id_add_rule" name="br__category_id_add_rule" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" onchange="javascript: dependants_container__listing_rule_add(); ">
                                                    <option value="">Pricing Model</option>
                                                    <?php echo $data['category_options']; ?>
                                                </select>                                                
                                            </div>
                                        </div>
                                    </div>  
                                    <div class="col-12 col-lg-12">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel">Question </label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <select id="br__question_id_add_rule" name="br__question_id_add_rule" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Question" onchange="javascript: dependants_container__listing_rule_add(); ">
                                                    <option value="">Select Question</option>
                                                    <?php echo $data['question_options']; ?>
                                                </select>  
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-12">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel">If answer to question... </label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <select id="br__answer_id_add_rule" name="br__answer_id_add_rule" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" onchange="javascript: dependants_container__listing_rule_add(); ">
                                                    <option value=""></option>
                                                    <?php echo $data['answers_options']; ?>
                                                </select>  
                                            </div>
                                        </div>
                                    </div>  
                                    <div class="col-12 col-lg-12">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel">Hide... </label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <select id="br__type_hide_add_rule" name="br__type_hide_add_rule" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" onchange="javascript: dependants_container__listing_rule_type_option(this.value); ">
                                                    <option value="">Select Type</option>
                                                    <option value="Questions">Questions</option>
                                                    <option value="Menu Item">Menu Item</option>
                                                </select>  
                                            
                                            </div>
                                        </div>
                                    </div>   
                                    <div class="col-12 col-lg-12">
                                        <div class="form-group">
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <select id="br__question_id_hide_add_rule" name="br__question_id_hide_add_rule" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" style="display: none;">
                                                    <option value="">Select Question</option>
                                                    <?php echo $data['question_hide_options']; ?>
                                                </select>                                                  
                                                <select id="br__question_id_hide_add_rule_menu_item" name="br__question_id_hide_add_rule_menu_item" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" style="display: none;">
                                                    <option value="">Select Menu Option</option>
                                                    <?php echo $data['question_hide_options_menu_item']; ?>
                                                </select>                                                  
                                            </div>
                                        </div>
                                    </div>                                                                                                         
                                </div>
                            </div>    
                        </form>

                        <div id="loader_"></div>

                            

