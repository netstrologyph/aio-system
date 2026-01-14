<?php 
   $temp = $data['result_data']; 
   for ($x = 0; $x< count($temp); $x++) 
   {
      $task_id = $temp[$x]['id'];
      $description = $temp[$x]['description'];
      $due_date = $temp[$x]['due_date'];
      $lead_id = $temp[$x]['lead_id'];
      $status = $temp[$x]['status'];
      $due_date = $temp[$x]['due_date'];
      $date_completed = $temp[$x]['date_completed'];
      $date_created = $temp[$x]['date_created'];
      $remarks = $temp[$x]['remarks'];
   }
?>

                           <div class="card-body">                                    
                                       <input type="hidden" name="lead_id" value="<?php echo $_REQUEST["id"]; ?>">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-12">

                                                    <div class="row gx-3 mb-3">
                                                        <div class="col-md-12">
                                                            <label class="small mb-1" for="br__Description">Description</label>
                                                            <input id="task__description" name="task__description" value="<?php echo $description; ?>" type="text" class="form-control" data-bs-toggle="tooltip" placeholder="Enter description" data-bs-placement="top" title="Description" />
                                                        </div>
                                                    </div>

                                                    <div class="row gx-3 mb-3">
                                                        <div class="col-md-12">
                                                            <label class="small mb-1" for="br__due_date">Due date</label>
                                                            <input id="task__due_date" name="task__due_date" value="<?php echo $due_date; ?>" type="date" class="form-control" data-bs-toggle="tooltip" placeholder="Enter due date" data-bs-placement="top" title="Due date" />
                                                        </div>
                                                    </div>

                                                    <div class="row gx-3 mb-3">
                                                        <div class="col-md-12">
                                                            <label class="small mb-1" for="br__date_completed">Date Completed</label>
                                                            <input id="task__date_completed" name="task__date_completed" value="<?php echo $date_completed; ?>" type="date" class="form-control" data-bs-toggle="tooltip" placeholder="Enter due date" data-bs-placement="top" title="Date Completed" />
                                                        </div>
                                                    </div>

                                                    <div class="row gx-3 mb-3">
                                                        <div class="col-md-12">
                                                            <label class="small mb-1" for="br__status">Status</label>
                                                            <select id="task__status" name="task__status" data-bs-toggle="tooltip" data-bs-placement="top" title="State" class="form-control">
                                                               <?php 
                                                               switch ($status) 
                                                               {
                                                                  case 'DRAFT':
                                                                     echo '<option value="DRAFT" selected>DRAFT</option>';
                                                                     echo '<option value="ISSUED">ISSUED</option>';
                                                                     echo '<option value="ACCEPTED">ACCEPTED</option>';
                                                                     echo '<option value="REJECTED">REJECTED</option>';
                                                                     echo '<option value="DELETED">DELETED</option>';
                                                                     echo '<option value="COMPLETED">COMPLETED</option>';
                                                                     break;
                                                                  case 'ISSUED':
                                                                     echo '<option value="DRAFT">DRAFT</option>';
                                                                     echo '<option value="ISSUED" selected>ISSUED</option>';
                                                                     echo '<option value="ACCEPTED">ACCEPTED</option>';
                                                                     echo '<option value="REJECTED">REJECTED</option>';
                                                                     echo '<option value="DELETED">DELETED</option>';
                                                                     echo '<option value="COMPLETED">COMPLETED</option>';
                                                                     break;
                                                                  case 'ACCEPTED':
                                                                     echo '<option value="DRAFT">DRAFT</option>';
                                                                     echo '<option value="ISSUED">ISSUED</option>';
                                                                     echo '<option value="ACCEPTED" selected>ACCEPTED</option>';
                                                                     echo '<option value="REJECTED">REJECTED</option>';
                                                                     echo '<option value="DELETED">DELETED</option>';
                                                                     echo '<option value="COMPLETED">COMPLETED</option>';
                                                                     break;                                              
                                                                  case 'REJECTED':
                                                                     echo '<option value="DRAFT">DRAFT</option>';
                                                                     echo '<option value="ISSUED">ISSUED</option>';
                                                                     echo '<option value="ACCEPTED">ACCEPTED</option>';
                                                                     echo '<option value="REJECTED" selected>REJECTED</option>';
                                                                     echo '<option value="DELETED">DELETED</option>';
                                                                     echo '<option value="COMPLETED">COMPLETED</option>';
                                                                     break;            
                                                                  case 'DELETED':
                                                                     echo '<option value="DRAFT">DRAFT</option>';
                                                                     echo '<option value="ISSUED">ISSUED</option>';
                                                                     echo '<option value="ACCEPTED">ACCEPTED</option>';
                                                                     echo '<option value="REJECTED">REJECTED</option>';
                                                                     echo '<option value="DELETED" selected>DELETED</option>';
                                                                     echo '<option value="COMPLETED">COMPLETED</option>';
                                                                     break;                                                                                                
                                                                  case 'COMPLETED':
                                                                     echo '<option value="DRAFT">DRAFT</option>';
                                                                     echo '<option value="ISSUED">ISSUED</option>';
                                                                     echo '<option value="ACCEPTED">ACCEPTED</option>';
                                                                     echo '<option value="REJECTED">REJECTED</option>';
                                                                     echo '<option value="DELETED">DELETED</option>';
                                                                     echo '<option value="COMPLETED" selected>COMPLETED</option>';
                                                                     break;   
                                                                  default:
                                                                     echo '<option value="DRAFT">DRAFT</option>';
                                                                     echo '<option value="ISSUED">ISSUED</option>';
                                                                     echo '<option value="ACCEPTED">ACCEPTED</option>';
                                                                     echo '<option value="REJECTED">REJECTED</option>';
                                                                     echo '<option value="DELETED">DELETED</option>';
                                                                     echo '<option value="COMPLETED">COMPLETED</option>';
                                                                     break; 
                                                               }
                                                               ?>
                                                            </select>                                                            
                                                        </div>
                                                    </div>


                                                    <div class="row gx-3 mb-3">
                                                        <div class="col-md-12">
                                                            <label class="small mb-1" for="br__remarks">Remarks</label>
                                                            <textarea id="task__remarks" name="task__remarks" class="form-control" data-bs-toggle="tooltip"><?php echo $remarks; ?></textarea>
                                                        </div>
                                                    </div>
                                              
                                              
                                                <div class="input-group mb-4">
                                                  <button id="add_new_task" name="add_new_task" type="button" class="btn btn-primary" onclick="javascript: br__lead_task_edit_save_form(<?php echo $_REQUEST["id"]; ?>, <?php echo $task_id; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save Changes</button>
                                                </div>
                                          </div>
                                       </div>
                           </div>