<?php include("lib/conf.php"); ?>
<?php $temp = $data['result_data']; ?>
<!DOCTYPE html>
<html lang="en">
<?php include("header.1.2.php"); ?>
<body>

        <div class="preloader bg-soft flex-column justify-content-center align-items-center">
    <img class="loader-element" src="./assets/img/brand/dark.svg" height="50" alt="Rocket logo">
</div>

        <nav class="navbar navbar-dark navbar-theme-primary col-12 d-md-none">
    <a class="navbar-brand mr-lg-5" href="./index.html">
        <img class="navbar-brand-dark" src="./assets/img/brand/light.svg" alt="Pixel logo" /> <img class="navbar-brand-light" src="./assets/img/brand/dark.svg" alt="Pixel Logo Dark" />
    </a>
    <div class="d-flex align-items-center">
        <button class="navbar-toggler d-md-none collapsed" type="button" data-toggle="collapse" data-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

        <div class="container-fluid bg-soft">
            <div class="row">
                <div class="col-12">
                    <?php include("nav.1.2.php"); ?>
                    <main class="content">



                        <div class="col-md-12">
                           <br clear="all" />
                           <h2>Product/Services</h2>
                           <p>Manage Products/Services. </p>
                           <div class="card-group mb-0">
                              <div class="card p-4">
                                 <div class="card-body">
                                    <h4>Add</h4>
                                    <form action="?page=br__billing&action=services-admin" method="post" enctype="multipart/form-data">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="code">Name<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="code" name="name" value="<?php echo $_REQUEST["name"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="code" />
                                                </div>
                                                <label class="form-label" for="sign">Description<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="sign" name="sub_name" value="<?php echo $_REQUEST["sub_name"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="sub_name" />
                                                </div>

                                                <label class="form-label" for="sign">Type<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <select id="type" name="type" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="status">
                                                      <option value="<?php echo $_REQUEST["type"]; ?>"><?php echo $_REQUEST["type"]; ?></option>
                                                      <option value="SUBSCRIPTION">SUBSCRIPTION</option>
                                                      <option value="CREDIT">CREDIT</option>
                                                      <option value="OTHER">OTHER</option>
                                                   </select>
                                                </div>
                                                <label class="form-label" for="sign">Subscription period<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <select id="subscription_period" name="subscription_period" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="status">
                                                      <option value="<?php echo $_REQUEST["subscription_period"]; ?>"><?php echo $_REQUEST["subscription_period"]; ?></option>
                                                      <option value="1 DAY">1 DAY</option>
                                                      <option value="2 DAYS">2 DAYS</option>
                                                      <option value="3 DAYS">3 DAYS</option>
                                                      <option value="4 DAYS">4 DAYS</option>
                                                      <option value="5 DAYS">5 DAYS</option>
                                                      <option value="6 DAYS">6 DAYS</option>
                                                      <option value="1 WEEK">1 WEEK</option>
                                                      <option value="2 WEEKS">2 WEEKS</option>
                                                      <option value="3 WEEKS">3 WEEKS</option>
                                                      <option value="1 MONTH">1 MONTH</option>
                                                      <option value="2 MONTHS">2 MONTHS</option>
                                                      <option value="3 MONTHS">3 MONTHS</option>
                                                      <option value="4 MONTHS">4 MONTHS</option>
                                                      <option value="5 MONTHS">5 MONTHS</option>
                                                      <option value="6 MONTHS">6 MONTHS</option>
                                                      <option value="7 MONTHS">7 MONTHS</option>
                                                      <option value="8 MONTHS">8 MONTHS</option>
                                                      <option value="9 MONTHS">9 MONTHS</option>
                                                      <option value="10 MONTHS">10 MONTHS</option>
                                                      <option value="11 MONTHS">11 MONTHS</option>
                                                      <option value="1 YEAR">1 YEAR</option>
                                                      <option value="2 YEARS">2 YEARS</option>
                                                      <option value="3 YEARS">3 YEARS</option>
                                                      <option value="4 YEARS">4 YEARS</option>
                                                      <option value="5 YEARS">5 YEARS</option>
                                                   </select>                                                   
                                                </div>
                                                <label class="form-label" for="sign">Page Link<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="product_page_link" name="product_page_link" value="<?php echo $_REQUEST["product_page_link"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="credit" />
                                                </div>
                                          </div>
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="sign">Photo<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input type="file" id="file" class="form-control" name="file" />
                                                </div>                                             
                                                <label class="form-label" for="sign">Quantity<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="sign" name="quantity" value="<?php echo $_REQUEST["quantity"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="quantity" />
                                                </div>
                                                <label class="form-label" for="sign">Status Active?<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <select id="active" name="active" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="status">
                                                      <option value="<?php echo $_REQUEST["active"]; ?>"><?php echo $_REQUEST["active"]; ?></option>
                                                      <option value="Y">YES</option>
                                                      <option value="N">NO</option>
                                                   </select>
                                                </div>          
                                                <label class="form-label" for="sign">Credit<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="credit" name="credit" value="<?php echo $_REQUEST["credit"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="credit" />
                                                </div>      
                                                <label class="form-label" for="sign">App Link<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="product_link" name="product_link" value="<?php echo $_REQUEST["product_link"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="credit" />
                                                </div>                                                                                                                               
                                          </div>
                                          <div class="col-12 col-lg-12">
                                                <label class="form-label" for="e">Details<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <textarea id="details" name="details" value="<?php echo $_REQUEST["details"]; ?>" type="text" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top"></textarea>
                                                </div>                                             
                                          </div>
                                          <button id="add" name="add" type="submit" class="btn btn-primary"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
                                       </div>
                                    </form>
                                 </div>
                              </div>
                           </div>                           
                           <?php if(count($temp) == 0) { ?>
                           <div class="alert alert-warning" role="alert"><i class="zmdi zmdi-block"></i>&nbsp;&nbsp;No result found.</div>
                           <br /><br /><?php } ?>
                           <?php if(count($temp) > 0) { ?>
                        </div>

                        <br /><br />
                        <div class="row top-buffer">
                           <div class="col-md-6">
                              <div class="btn-group prevnext-btn" role="group">
                                 <button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['PREVIOUS']; ?>'; "><i class="zmdi zmdi-caret-left-circle"></i>&nbsp;&nbsp;Previous</button>
                                 <button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['NEXT']; ?>'; "><i class="zmdi zmdi-caret-right-circle"></i>&nbsp;&nbsp;Next</button> &nbsp;&nbsp;
                                 <?php echo $data["NAVPAGE"]; ?>
                              </div>
                           </div>
                           <div class="col-md-6" style="text-align: right;">
                              <h5>PRODUCTS/SERVICES <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>
                           </div>
                        </div>

                        

                        <div class="row justify-content-start">
                           <!--table-->

                           <div class="table-responsive-sm" style="margin: 10px;">
                              <table class="table lead-invoice-list">
                                 <thead>
                                    <tr class="lead-invoice-list-header">
                                       <th></th>
                                       <th>ID</th>
                                       <th>NAME</th>
                                       <!--
                                       <th>DESCRIPTION</th>
                                       <th>CONTENT</th>
                                       -->
                                       <th>QTY</th>
                                       <th>CURRENCY</th>
                                       <th>PRICE</th>
                                       <th>CREDIT</th>
                                       <th>APP/PAGE_LINK</th>
                                       <th>TYPE</th>
                                       <th>S_PERIOD</th>
                                       <th>DATE</th>
                                       <th>ACTIONS</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr id="tr_id<?php echo $temp[$x]['id']; ?>" class="lead-invoice-list-content">
                                       <td class="col-md-2">
                                          <p><img src="uploads/products/<?php echo $temp[$x]['image']; ?>" /></p>
                                       </td>                                       
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['id']; ?></p>
                                       </td>                                       
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['name']; ?></p>
                                       </td>
                                       <!--
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['sub_name']; ?></p>
                                       </td>
                                       <td class="col-md-2">
                                          <p><?php if (strlen($temp[$x]['details']) > 50) { echo '...'; } else { echo $temp[$x]['details']; } ?></p>
                                       </td>
                                       -->
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['quantity']; ?></p>
                                       </td>
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['code']; ?></p>
                                       </td>
                                       <td class="col-md-2">
                                          <p><a data-bs-toggle="modal" data-bs-target="#br__quote_price_modal" href="#" onclick="javascript: br__services_admin_update_price_form(<?php echo $temp[$x]['id']; ?>); "><?php if($temp[$x]['amount'] == "") echo "0"; else echo $temp[$x]['amount']; ?></p>
                                       </td>
                                       <td>
                                          <p><?php echo $temp[$x]['credit']; ?></p>
                                       </td>
                                       <td>
                                          <p>
                                             <input type="text" value="<?php echo $temp[$x]['product_link']; ?>">
                                             <input type="text" value="<?php echo $temp[$x]['product_page_link']; ?>">
                                          </p>
                                       </td>                                       
                                       <td>
                                          <p><?php echo $temp[$x]['type']; ?></p>
                                       </td>
                                       <td>
                                          <p><?php echo $temp[$x]['subscription_period']; ?></p>
                                       </td>
                                       <td>
                                          <p><?php echo $temp[$x]['date_created']; ?></p>
                                       </td>
                                       <td>
                                          <div class="btn-group">
                                              <button class="btn text-dark dropdown-toggle dropdown-toggle-split m-0 p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                          <span class="icon icon-sm">
                                                              <span class="fas fa-ellipsis-h icon-dark"></span>
                                                          </span>
                                                  <span class="sr-only">Toggle Dropdown</span>
                                              </button>
                                              <div class="dropdown-menu">
                                                  <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__quote_update_modal" onClick="javascript: br__services_admin_update_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-laptop-code mr-2"></span>Edit</a>
                                                  <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__product_login_manager_modal" onClick="javascript: br__services_admin_update_product_login_manager_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-laptop-code mr-2"></span>App Login Manager</a>                                                  
                                              </div>
                                          </div>
                                          <a href="#" class="text-danger ml-2" title="Delete" data-bs-toggle="modal" data-bs-target="#br__quote_delete_modal" onClick="javascript: br__quote_delete_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-times-circle"></span></a>

                                       </td>
                                    </tr>
                                    <?php } ?>                                                          
                                 </tbody>
                              </table>
                           </div>
                           <!--end of table-->
                        </div>
                        <div id="save_all_changes_loader"></div>
                        <br clear="all" />
                        <div class="row">
                           <div class="col-md-6">
                              <div class="btn-group prevnext-btn" role="group">
                                 <button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['PREVIOUS']; ?>'; "><i class="zmdi zmdi-caret-left-circle"></i>&nbsp;&nbsp;Previous</button>
                                 <button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['NEXT']; ?>'; "><i class="zmdi zmdi-caret-right-circle"></i>&nbsp;&nbsp;Next</button> &nbsp;&nbsp;
                                 <?php echo $data["NAVPAGE"]; ?>
                              </div>
                           </div>
                           <div class="col-md-6" style="text-align: right;">
                              <h5>PRODUCTS/SERVICES <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>
                           </div>
                        </div>
                        <?php include("common.processes_container.php"); ?>
                        <?php } ?>

                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>



    <form action="index.php?page=br__billing&action=services-admin" method="post" enctype="multipart/form-data">
    <div class="modal fade" id="br__quote_update_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Update</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__currency_container">
                </div>
                <div id="br__currency_container_loader"></div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-danger btn_red" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                <button type="submit" name="update" class="btn btn-secondary"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
          </div>
        </div>
      </div>
    </div>
    </form> 

    <form action="index.php?page=br__billing&action=services-admin" method="post" enctype="multipart/form-data">
    <div class="modal fade" id="br__quote_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
               <div class="alert alert-danger" role="alert">
                 Are you sure you want to delete this product?
               </div>
               <div id="br__delete_loader"></div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                <button type="button" name="update" class="btn btn-danger btn_red" onclick="javascript: br__quote_delete_confirmed(); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Delete</button>
          </div>
        </div>
      </div>
    </div>
    </form> 


    <form action="index.php?page=br__billing&action=services-admin" method="post" enctype="multipart/form-data">
    <div class="modal fade" id="br__quote_price_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Manage Product/Services Price</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__currency_container2">
                </div>
                <div id="br__currency_container_loader2"></div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-danger btn_red" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
          </div>
        </div>
      </div>
    </div>
    </form>    

    <form action="index.php?page=br__billing&action=services-admin" method="post" enctype="multipart/form-data">
    <div class="modal fade" id="br__product_login_manager_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content" style="width: 800px;">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">App Login Manager</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__currency_container3">
                </div>
                <div id="br__currency_container_loader3"></div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-danger btn_red" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
          </div>
        </div>
      </div>
    </div>
    </form>       


    <!-- Core -->
<script src="./vendor/jquery/dist/jquery.min.js"></script>
<script src="./vendor/popper.js/dist/umd/popper.min.js"></script>
<script src="./vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="./vendor/headroom.js/dist/headroom.min.js"></script>

<!-- Vendor JS -->
<script src="./vendor/countup.js/dist/countUp.min.js"></script>
<script src="./vendor/jquery-countdown/dist/jquery.countdown.min.js"></script>
<script src="./vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js"></script>
<script src="./vendor/prismjs/prism.js"></script>

<!-- Chartist -->
<script src="./vendor/chartist/dist/chartist.min.js"></script>
<script src="./vendor/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>

<!-- Vector Maps -->
<script src="./vendor/jqvmap/dist/jquery.vmap.min.js"></script>
<script src="./vendor/jqvmap/dist/maps/jquery.vmap.world.js"></script>

<!-- Rocket JS -->
<script src="./assets/js/rocket.js"></script>

<script type="text/javascript" src="views/assets/js/billing.js"></script>
<script type="text/javascript" src="views/assets/js/common.js"></script>  

</body>

</html>
