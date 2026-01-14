<?php 
	$temp = $data['result_data']; 
	$counter = 1;
?>

							<div class="b-client">
                            	<form id="br__edit_answerse_form">
								<div class="row justify-content-start">
                                	<p><strong>Add new question:</strong></p>
									<div class="col-12">
                                        <div class="form-floating mb-3">
                                        	<input type="text" class="form-control" name="add_question" id="add_question" value="">
                                        	<label for="floatingInput">Question</label>
                                        </div>
                                        
                                        <br clear="all">
                                            
										<div class="form-floating mb-3">
                                        	<input type="checkbox" id="add_answer_value_1" name="add_answer_value_1" value="1"> Bronze
										</div>
									
										<div class="form-floating mb-3">
                                        	<input type="checkbox" id="add_answer_value_2" name="add_answer_value_2" value="1"> Silver
										</div>
									
										<div class="form-floating mb-3">
                                        	<input type="checkbox" id="add_answer_value_3" name="add_answer_value_3" value="1"> Gold
										</div>
                                    </div>
								</div>
								
                                <br clear="all"><br clear="all">
                                
								<div class="row justify-content-start">
                                	<p><strong>Edit questions:</strong></p>
                                    <table class="table table-striped">
                                        <tbody>                                    
                                        <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                        <tr>
                                            <td><input type="checkbox" class="form-check-input" value="1" name="delete_question_<?php echo $temp[$x]['id']; ?>" id="delete_question_<?php echo $temp[$x]['id']; ?>" /></td>
                                            <td>
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" name="edit_question_<?php echo $temp[$x]['id']; ?>" id="edit_question_<?php echo $temp[$x]['id']; ?>" value="<?php echo $temp[$x]['question_content']; ?>" />
                                                    <label for="floatingInput">Question</label>
                                                </div>
                                                <br clear="all" />
                                                <?php echo $temp[$x]['ans']; ?>
                                            </td>
                                            <td></td>
                                        </tr>                                    
                                        </form>
                                    	<?php $counter++; } ?>
                                    	</tbody>
                                    </table>
								</div>                                    
							</div>
