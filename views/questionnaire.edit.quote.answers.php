<?php 
	$temp = $data['result_data']; 
	$counter = 1;
?>

							<div class="b-client">
                            	<form id="br__edit_answerse_form">
								<div class="row justify-content-start">
                                	<p>Add new question:</p>
									<div class="col-12">
                                        <div class="form-floating mb-3">
                                        	<input type="text" class="form-control" name="add_question" id="add_question" />
                                            <label for="floatingInput">Question</label>
                                        </div>
                                    </div>
								</div>

								<div class="row justify-content-start">
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	<input type="text" class="form-control" name="add_answer" id="add_answer" />
                                            <label for="floatingInput">Answer</label>
                                        </div>
                                    </div>
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	<input type="text" class="form-control" name="add_answer_value" id="add_answer_value" />
                                            <label for="floatingInput">Answer Value</label>
                                        </div>
                                    </div>
								</div>

								<p>Update questions:</p>
								<table class="table table-striped">
                                    <tbody>                                    
								<?php for ($x = 0; $x< count($temp); $x++) { ?>
                                	<tr>
                                    	<td><input type="checkbox" class="form-check-input" value="1" name="delete_question_<?php echo $temp[$x]['id']; ?>" id="delete_question_<?php echo $temp[$x]['id']; ?>" /></td>
                                        <td>
                                            <div class="form-floating mb-3">
                                                <?php echo $temp[$x]['question_content_from']; ?>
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
