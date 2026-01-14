<?php $temp = $data['result_data']; ?>


                           <div class="card-body">                                    
                                    <form action="?page=br__billing&action=services-admin" method="post">
                                       <input type="hidden" name="new_price__product_id" value="<?php echo $_REQUEST["id"]; ?>">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-12">
                                                <div class="input-group mb-4">
                                                   <input id="app__username" name="app__username" value="<?php echo $_REQUEST["username"]; ?>" type="text" class="form-control" data-bs-toggle="tooltip" placeholder="Enter New Username" data-bs-placement="top" title="Username" />
                                                </div>
                                                <div class="input-group mb-4">
                                                   <input id="app__password" name="app__password" value="<?php echo $_REQUEST["password"]; ?>" type="text" class="form-control" data-bs-toggle="tooltip" placeholder="Enter New Password" data-bs-placement="top" title="Password" />
                                                </div>
                                                <div class="input-group mb-4">
                                                  <button id="add_new_login" name="add_new_login" type="button" class="btn btn-primary" onclick="javascript: br__services_admin_add_product_login_manager_form(<?php echo $_REQUEST["id"]; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Add New Login</button>
                                                </div>
                                          </div>
                                       </div>
                                    </form>
                           </div>


                           <div class="table-responsive-sm" style="margin: 10px;">
                              <table class="table lead-invoice-list">
                                 <thead>
                                    <tr class="lead-invoice-list-header">
                                       <th>USERNAME</th>
                                       <th>PASSWORD</th>
                                       <th>STATUS</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr id="tr_id<?php echo $temp[$x]['id']; ?>" class="lead-invoice-list-content">
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['username']; ?></p>
                                       </td>      
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['password']; ?></p>
                                       </td>                                                                          
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['status']; ?></p>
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
                                                    <a class="dropdown-item" href="#" onClick="javascript: br__services_admin_edit_product_login_manager_form(<?php echo $_REQUEST["id"]; ?>, <?php echo $temp[$x]['id']; ?>); "><span class="fas fa-user-shield mr-2"></span> Edit</a>
                                                </div>
                                            </div>
                                            <a href="#" class="text-danger ml-2" title="Delete" onClick="javascript: br__services_admin_delete_product_login_manager_form(<?php echo $_REQUEST["id"]; ?>, <?php echo $temp[$x]['id']; ?>); "><span class="fas fa-times-circle"></span></a>                                       
                                       </td>                                            
                                    </tr>
                                    <?php } ?>   
                                 </tbody>
                              </table>
                           </div>