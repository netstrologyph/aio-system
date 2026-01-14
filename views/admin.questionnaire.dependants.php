							<div class="b-client">
								<div class="row justify-content-start">
                                	<p>Select a question to diable or enable when this answer is selected.</p>
                                    <input type="hidden" value="DISABLED" class="form-control" id="dependants_add_new_action" name="dependants_add_new_action">
									<div class="col-12">
                                        <div class="form-floating mb-3">
                                        	<input type="hidden" id="aid" name="aid" value="<?php echo $_REQUEST["aid"]; ?>" />
                                            <select class="form-control" id="qid" name="qid">
                                            <?php 
                                                $temp = $data['result_data']; 
                                                for ($x = 0; $x< count($temp); $x++) 
                                                { 
                                                    echo $temp[$x]['optgroup'];
                                                } 
                                            ?>
                                            </select>
                                            <label for="floatingInput">Select Question</label>
                                        </div>
                                    </div>
								</div>
                                
                                <ul class="list-group">
									<?php 
										$temp2 = $data['result_data2']; 
                                        for ($x = 0; $x< count($temp); $x++) 
                                        { 
											echo $temp2[$x]['optgroup'];
                                        } 
                                    ?>                                
								</ul>                                    
							</div>
                            <div id="loader_"></div>

                            

