<?php $temp = $data['result_data']; ?>
<?php 
for ($x = 0; $x< count($temp); $x++) 
{
   $username = $temp[$x]['username'];
   $password = $temp[$x]['password'];
   $status = $temp[$x]['status'];
   $id = $temp[$x]['id'];
}
?>

                           <div class="card-body">                                    
                                    <form action="?page=br__billing&action=services-admin" method="post">
                                       <input type="hidden" name="new_price__product_id" value="<?php echo $_REQUEST["id"]; ?>">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-12">
                                                <div class="input-group mb-4">
                                                   <input id="app__username" name="app__username" value="<?php echo $username; ?>" type="text" class="form-control" data-bs-toggle="tooltip" placeholder="Enter New Username" data-bs-placement="top" title="Username" />
                                                </div>
                                                <div class="input-group mb-4">
                                                   <input id="app__password" name="app__password" value="<?php echo $password; ?>" type="text" class="form-control" data-bs-toggle="tooltip" placeholder="Enter New Password" data-bs-placement="top" title="Password" />
                                                </div>
                                                <div class="input-group mb-4">
                                                   <select id="app__status" name="app__status" data-bs-toggle="tooltip" data-bs-placement="top" title="State" class="form-control">
                                                               <?php 
                                                               switch ($status) 
                                                               {
                                                                  case 'AVAILABLE':
                                                                     echo '<option value="AVAILABLE" selected>AVAILABLE</option>';
                                                                     echo '<option value="USED">USED</option>';
                                                                     break;
                                                                  case 'USED':
                                                                     echo '<option value="USED" selected>USED</option>';
                                                                     echo '<option value="AVAILABLE">AVAILABLE</option>';
                                                                     break;
                                                                  default:
                                                                     echo '<option value="" selected></option>';
                                                                     echo '<option value="AVAILABLE">AVAILABLE</option>';
                                                                     echo '<option value="USED">USED</option>';
                                                                     break;  
                                                               }
                                                               ?>                                                   
                                                   </select>                                                               
                                                </div>

                                                <div class="input-group mb-4">
                                                  <button id="add_new_login" name="add_new_login" type="button" onclick="javascript: br__services_admin_edit_save_product_login_manager_form(<?php echo $_REQUEST["id"]; ?>, <?php echo $id; ?>); " class="btn btn-primary"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save Changes</button>
                                                </div>
                                          </div>
                                       </div>
                                    </form>
                           </div>
