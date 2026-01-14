              <div class="modal-body">
              
                <div class="accordion" id="accordionExample">
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                         Add New
                      </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
						<p>
                            	<div class="form-floating mb-3">
                                    <input type="text" name="br__answer_content_add" class="form-control" value="" />
                                    <label for="floatingInput">Answer Content</label>
								</div>                        
                            	<div class="form-floating mb-3">
                                    <select name="br__answer_value_add" class="form-control">
                                        <option value=""></option>
                                        <option value="TRUE">TRUE</option> 
                                        <option value="FALSE">FALSE</option>
                                    </select>
                                    <label for="floatingInput">Answer Value</label>
								</div>
                            	<div class="form-floating mb-3">
                                    <input type="text" name="br__asc_order_add" value="" class="form-control">
                                    <label for="floatingInput">ASC Order</label>
								</div>                                
						</p>
                      </div>
                    </div>
                  </div>                
                <div id="br__result_status"></div> 
                </div>
				
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="br__add_answers" onClick="javascript: answers_add(<?php echo $_REQUEST["br__question_id"]; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
              </div>
