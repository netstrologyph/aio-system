<?php $temp = $data['result_data']; ?>


                           <div class="card-body">                                    
                                    <form action="?page=br__billing&action=services-admin" method="post">
                                       <input type="hidden" name="new_price__product_id" value="<?php echo $_REQUEST["id"]; ?>">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-12">
                                                <div class="input-group mb-4">
                                                   <input id="code" name="amount" value="<?php echo $_REQUEST["amount"]; ?>" type="text" class="form-control" data-bs-toggle="tooltip" placeholder="Enter New Price" data-bs-placement="top" title="Amount" />
                                                </div>
                                                <div class="input-group mb-4">
                                                  <button id="add_new_price" name="add_new_price" type="submit" class="btn btn-primary"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Add New Price</button>
                                                </div>
                                          </div>
                                       </div>
                                    </form>
                           </div>


                           <div class="table-responsive-sm" style="margin: 10px;">
                              <table class="table lead-invoice-list">
                                 <thead>
                                    <tr class="lead-invoice-list-header">
                                       <th>AMOUNT</th>
                                       <th>CURRENCY ID</th>
                                       <th>DATE ADDED</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr id="tr_id<?php echo $temp[$x]['id']; ?>" class="lead-invoice-list-content">
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['amount']; ?></p>
                                       </td>      
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['currency']; ?></p>
                                       </td>                                                                          
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['date']; ?></p>
                                       </td>
                                    </tr>
                                    <?php } ?>   
                                 </tbody>
                              </table>
                           </div>