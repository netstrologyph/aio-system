			<?php 
			$temp = $data['result_data']; 
			$counter = 1;
			?>
            
              <div class="modal-body"> 
              
                <div class="accordion" id="accordionExample">
				<?php for ($x = 0; $x< count($temp); $x++) { ?>
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                         <?php echo "#".$counter." ".$temp[$x]["answer_content"]; ?>
                      </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
						<p>
                            	<div class="form-floating mb-3">
                                    <input type="text" name="br__answer_content<?php echo $temp[$x]["id"]; ?>" class="form-control" value="<?php echo $temp[$x]["answer_content"]; ?>" />
                                    <label for="floatingInput">Answer Content</label>
								</div>                        
                            	<div class="form-floating mb-3">
                                    <select name="br__answer_value<?php echo $temp[$x]["id"]; ?>" class="form-control">
                                        <option value=""></option>
                                        <option value="TRUE" <?php if($temp[$x]["answer_value"] == "TRUE") echo "selected"; ?>>TRUE</option>
                                        <option value="FALSE" <?php if($temp[$x]["answer_value"] == "FALSE") echo "selected"; ?>>FALSE</option>
                                    </select>
                                    <label for="floatingInput">Answer Value</label>
								</div>
                            	<div class="form-floating mb-3">
                                    <input type="text" name="br__asc_order<?php echo $temp[$x]["id"]; ?>" value="<?php echo $temp[$x]["asc_order"]; ?>" class="form-control">
                                    <label for="floatingInput">ASC Order</label>
								</div>                                
						</p>
                      </div>
                    </div>
                  </div>
				<?php $counter++; } ?>
                
                <div id="br__result_status"></div> 
                </div>
				
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="br__save_answers" onClick="javascript: answers_update(<?php echo $_REQUEST["br__question_id"]; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save changes</button>
              </div>
