<?php $temp = $data['result_data']; ?>


                           <div class="card-body">                                    
                                       <input type="hidden" name="lead_id" value="<?php echo $_REQUEST["id"]; ?>">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-12">
                                                <div class="input-group mb-4">
                                                   <input id="description" name="description" value="" type="text" class="form-control" data-bs-toggle="tooltip" placeholder="Enter description" data-bs-placement="top" title="Description" />
                                                </div>
                                                <div class="input-group mb-4">
                                                   <input id="due_date" name="due_date" value="" type="date" class="form-control" data-bs-toggle="tooltip" placeholder="Enter due date" data-bs-placement="top" title="Due date" />
                                                </div>
                                                <div class="input-group mb-4">
                                                  <button id="add_new_task" name="add_new_task" type="button" class="btn btn-primary" onclick="javascript: br__lead_task_add_form(<?php echo $_REQUEST["id"]; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Add New Task</button>
                                                </div>
                                          </div>
                                       </div>
                           </div>


                           <div class="table-responsive-sm" style="margin: 10px;">
                              <table class="table lead-invoice-list">
                                 <thead>
                                    <tr class="lead-invoice-list-header">
                                       <th>TASK</th>
                                       <th>STATUS</th>
                                       <th>DATES</th>
                                       <th>REMARKS</th>
                                       <th></th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr id="tr_id<?php echo $temp[$x]['id']; ?>" class="lead-invoice-list-content">
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['description']; ?></p>
                                       </td>      
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['status']; ?></p>
                                       </td>                                                                          
                                       <td class="col-md-2">
                                          <p>
                                          <?php if($temp[$x]['due_date'] <> "") { ?><strong>Due</strong>(<?php echo date('F j, Y', strtotime($temp[$x]['due_date'])); ?>)<br /><?php } ?>
                                          <?php if($temp[$x]['date_completed'] <> "") { ?><strong>Completed</strong>(<?php echo date('F j, Y', strtotime($temp[$x]['date_completed'])); ?>)<br /><?php } ?>
                                          <?php if($temp[$x]['date_created'] <> "") { ?><strong>Created</strong>(<?php echo date('F j, Y', strtotime($temp[$x]['date_created'])); ?>)<?php } ?>
                                          </p>
                                       </td>
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['remarks']; ?></p>
                                       </td>
                                       <td class="col-md-2">
                                           <div class="btn-group">
                                                <button class="btn text-dark dropdown-toggle dropdown-toggle-split m-0 p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <span class="icon icon-sm">
                                                            <span class="fas fa-ellipsis-h icon-dark"></span>
                                                        </span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="#" onClick="javascript: br__lead_task_edit_form(<?php echo $_REQUEST["id"]; ?>, <?php echo $temp[$x]['id']; ?>); "><span class="fas fa-user-shield mr-2"></span> Edit</a>
                                                </div>
                                            </div>
                                            <a href="#" class="text-danger ml-2" title="Delete" onClick="javascript: br__lead_task_delete_form(<?php echo $_REQUEST["id"]; ?>, <?php echo $temp[$x]['id']; ?>); "><span class="fas fa-times-circle"></span></a>
                                       </td>
                                    </tr>
                                    <?php } ?>   
                                 </tbody>
                              </table>
                           </div>