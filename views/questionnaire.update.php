<?php 
    $temp = $data['result_data']; 
    $counter = 1;
?>



                               <?php for ($x = 0; $x< count($temp); $x++) { ?>

                                                        <div class="row justify-content-start">
                                                            <input type="hidden" id="br__question_id" name="br__question_id" value="<?php echo $temp[$x]['id']; ?>" />
                                                            <input type="hidden" id="br__asc_order" name="br__asc_order" class="form-control" value="<?php echo $temp[$x]['asc_order']; ?>" />
                                                            <div class="col-sm-5">
                                                                <div class="form-floating mb-5">
                                                                    <label for="floatingInput">Question*</label>
                                                                    <input type="text" id="br__question_content" name="br__question_content" class="form-control" value="<?php echo $temp[$x]['question_content']; ?>" placeholder="Question*" data-bs-toggle="tooltip" data-bs-placement="top" title="Question*" />
                                                                </div>                                         
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <div class="form-floating mb-3">
                                                                    <label for="floatingInput">Select Type*</label>
                                                                    <select id="br__type" name="br__type" onChange="javascript: br__type_update(this.value, <?php echo $temp[$x]['id']; ?>); " class="form-control" placeholder="Select type*" data-bs-toggle="tooltip" data-bs-placement="top" title="Select type*">
                                                                        <?php if($temp[$x]['type'] == "Comment Box") { ?>
                                                                            <!--<option value="Comment Box"<?php echo $selected_type; ?>>Comment Box</option>-->
                                                                        <?php } elseif($temp[$x]['type'] == "Multiple Choice") { ?>
                                                                            <option value="Multiple Choice"<?php echo $selected_type; ?>>Multiple Choice</option>
                                                                        <?php } elseif($temp[$x]['type'] == "Checkboxes") { ?>
                                                                            <option value="Checkboxes"<?php echo $selected_type; ?>>Checkboxes</option>
                                                                        <?php } elseif($temp[$x]['type'] == "Inputboxes") { ?>
                                                                            <option value="Inputboxes"<?php echo $selected_type; ?>>Inputboxes</option>
                                                                        <?php } ?>
                                                                    </select>                                     
                                                                </div>
                                                            </div> 
                                                            <div style="display:<?php if($temp[$x]['type'] == "Inputboxes") { echo "block"; } else { echo "none"; } ?>" id="br__minimum_container<?php echo $temp[$x]['id']; ?>" class="col-sm-2">
                                                                <div class="form-floating mb-2">
                                                                    <label for="floatingInput">Minimum*</label>
                                                                    <input type="text" id="br__minimum" name="br__minimum" class="form-control" value="<?php echo $temp[$x]['minimum']; ?>" placeholder="Minimum*" data-bs-toggle="tooltip" data-bs-placement="top" title="Minimum*" />
                                                                </div>                                                             
                                                            </div>                                                            
                                                            <div class="col-sm-2">
                                                                <div class="form-check form-check-inline">
                                                                  <label class="form-check-label" for="inlineCheckbox2"><small>Required</small></label>
                                                                  <input class="form-check-input" type="checkbox" value="1" id="br__required" name="br__required<?php echo $temp[$x]['id']; ?>" <?php if($temp[$x]['required']) { echo "checked"; } ?>>
                                                                </div>                                         
                                                            </div>
                                                            <div class="col-sm-12" style="display: none;">
                                                                <div class="form-floating mb-5">
                                                                    <label for="floatingInput">Pricing Model*</label>
                                                                    <select id="br__category_id" name="br__category_id" class="form-control" placeholder="Select type*" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category*">
                                                                        <option value="">Select Category</option>
                                                                        <?php echo $temp[$x]['category_id']; ?>
                                                                    </select>
                                                                </div>   
                                                            </div>                                                            
                                                        </div>
                                                        <p>
                                                        <div id="br__answers_container<?php echo $temp[$x]['id']; ?>">
                                                            <?php echo $temp[$x]['ans']; ?>
                                                        </div>

                                <?php $counter++; } ?>
