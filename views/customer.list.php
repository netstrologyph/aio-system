<?php include("lib/conf.php"); ?>
<?php 
    $temp = $data['result_data']; 
    $counter = 1;
?>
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

                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
                            <!-- ###################################################################### -->

                        <br clear="all" />
                                <div class="row">
                                    <div class="col-md-12">
                                        <h2>Manage Users</h2> 
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                                        <br clear="all" />
                                        <h5>Import / Export CSV</h5> 
                                        <div class="row form-group-login form-settings-updatemenuoption">
                                            <div class="col-6 col-lg-6">

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Export </label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <button type="button" class="form-control" onclick="javascript: window.open('?page=br__customer_page&action=export-to-csv', '_blank'); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Click to Export</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-6 col-lg-6">
                                                <form action="?page=br__customer_page&action=report&method=import" method="post" enctype="multipart/form-data">
                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Import</label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="far fa-user-circle"></i></span>
                                                        </div>
                                                        <input type="file" class="form-control" id="importfile" aria-describedby="importfile" name="importfile">
                                                        <input type="submit" name="submit" value="Upload" class="btn btn-primary">
                                                    </div>
                                                </div>
                                                </form>
                                            </div>

                                        </div>                                                                                        
                                        <br clear="all" />
                                        <form id="customer_manager_save_form">
                                        <h5>Add New User</h5> 
                                        <div class="row form-group-login form-settings-updatemenuoption">
                                            <div class="col-6 col-lg-6">

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">First Name <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="far fa-user-circle"></i></span>
                                                        </div>
                                                        <input id="br__first_name" name="br__first_name" type="text" class="form-control" placeholder="Enter firstname" />
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Last Name <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="far fa-user-circle"></i></span>
                                                        </div>
                                                        <input id="br__last_name" name="br__last_name" type="text" class="form-control" placeholder="Enter last name" />
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Email <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-envelope-square"></i></span>
                                                        </div>
                                                        <input id="br__email" name="br__email" type="email" class="form-control" placeholder="Enter email" />
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Type <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                                                        </div>
                                                        <select id="br__type" name="br__type" class="form-control">
                                                            <option selected disabled>Select Type</option>
                                                            <option value=""></option>
                                                            <option value="ADMIN">ADMIN</option>
                                                            <option value="CUSTOMER">CUSTOMER</option>
                                                        </select>                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Source Type <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                                                        </div>
                                                        <select id="br__account_source_type" name="br__account_source_type" class="form-control">
                                                            <option selected disabled>Select Type</option>
                                                            <option value=""></option>
                                                            <option value="SITE">SITE</option>
                                                            <option value="MEMBER">MEMBER</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Phone <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                        </div>
                                                        <input id="br__phone" name="br__phone" type="number" class="form-control" placeholder="Enter phone" />
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-6 col-lg-6">

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Company <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-industry"></i></span>
                                                        </div>
                                                        <input id="br__company" name="br__company" type="text" class="form-control" placeholder="Enter company" />
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Address <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="far fa-address-card"></i></span>
                                                        </div>
                                                        <input id="br__address" name="br__address" type="text" class="form-control" placeholder="Enter address" />
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">City <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-city"></i></span>
                                                        </div>
                                                        <input id="br__city" name="br__city" type="text" class="form-control" placeholder="Enter city" />
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Country <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-globe-asia"></i></span>
                                                        </div>
                                                        <select id="br__state" name="br__state" class="form-control">
                                                            <option selected disabled>Select County</option>
                                                            <?php include("state_list.php"); ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Post Code <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-landmark"></i></span>
                                                        </div>
                                                        <input id="br__postcode" name="br__postcode" type="text" class="form-control" placeholder="Enter Post code" />
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-12 col-lg-12">
                                                <button id="br__admin_submit" type="button" class="btn btn-primary"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
                                                <div class="row" id="next"></div>
                                            </div>
                                        </div>        
                                        </form>


                                        <br clear="all" /><br clear="all" />
                                        <h5>Search</h5>
                                        <form action="?page=br__customer_page&action=report" method="post">
                                        <div class="row form-group-login form-settings-updatemenuoption">
                                            <div class="col-4 col-lg-6">
                                                <input id="br__keyword" name="br__keyword" value="<?php echo $_REQUEST["br__keyword"]; ?>" class="form-control" placeholder="Keyword (Company, Firstname, Lastname, Email)" />
                                            </div>
                                            <div class="col-4 col-lg-4">
                                                <select id="br__status" class="form-select" name="br__status">
                                                    <option value="">ANY</option>
                                                    <option value="ACTIVE" <?php if($_REQUEST["br__status"] == "ACTIVE") { echo "selected"; } ?>>ACTIVE</option>
                                                    <option value="INACTIVE" <?php if($_REQUEST["br__status"] == "INACTIVE") { echo "selected"; } ?>>INACTIVE</option>
                                                    <option value="SUSPENDED" <?php if($_REQUEST["br__status"] == "SUSPENDED") { echo "selected"; } ?>>SUSPENDED</option>                                        
                                                </select>                                                
                                            </div>
                                            <div class="col-4 col-lg-2">
                                                <button type="submit" class="btn btn-primary"><i class="zmdi zmdi-search"></i>&nbsp;&nbsp;Search</button>
                                            </div>

                                            <div class="col-4 col-lg-12">
                                                    <?php if(count($temp) == 0) { ?>
                                                    <div class="alert alert-warning" role="alert">No result found!</div>
                                                    <br /><br /><?php } ?>
                                                    <?php if(count($temp) > 0) { ?>                                            
                                            </div>            
                                        </div>
                                        </form>
                                        <br clear="all" /><br clear="all" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="btn-group prevnext-btn" role="group">
                                            <?php if($data['PREVIOUS'] <> "") { ?><button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['PREVIOUS']; ?>'; "><i class="zmdi zmdi-caret-left-circle"></i>&nbsp;&nbsp;Previous</button><?php } ?>
                                            <?php if($data['NEXT'] <> "") { ?><button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['NEXT']; ?>'; "><i class="zmdi zmdi-caret-right-circle"></i>&nbsp;&nbsp;Next</button><?php } ?>&nbsp;&nbsp;
                                            <?php echo $data["NAVPAGE"]; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="text-align: right;">
                                        <h5>ACTIVE <span class="badge bg-success"><?php echo $data['ACTIVE']; ?></span></h5>
                                        <h5>INACTIVE <span class="badge bg-secondary"><?php echo $data['INACTIVE']; ?></span></h5>
                                        <h5>SUSPENDED <span class="badge bg-danger"><?php echo $data['SUSPENDED']; ?></span></h5>
                                    </div>
                                </div>
                                <div class="row justify-content-start">
                                    <div class="col-md-12">
                                        <div class="table-responsive-sm">
                                            <table class="table lead-invoice-list">
                                                <thead>
                                                    <tr class="lead-invoice-list-header">
                                                        <th scope="col">NAME</th>
                                                        <th scope="col">EMAIL</th>
                                                        <th scope="col">SOURCE TYPE</th>
                                                        <th scope="col">SUBSCRIPTION</th>
                                                        <th scope="col">CREDIT</th>
                                                        <th scope="col">STATUS</th>
                                                        <th scope="col"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                                    <tr class="lead-invoice-list-content" id="tr_id<?php echo $temp[$x]['id']; ?>">
                                                        <td>
                                                            <p><span id="first_name<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['first_name']; ?> <?php echo $temp[$x]['last_name']; ?></span></p>
                                                        </td>

                                                        <td>
                                                            <p><span id="email<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['email']; ?></span></p>
                                                        </td>
                                                        <td>
                                                            <p><span id="account_source_type<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['account_source_type']; ?></span></p>
                                                        </td>                                                        
                                                        <td>
                                                            <p><span id="subscription<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['subscription']; ?></span></p>
                                                        </td>                                            
                                                        <td>
                                                            <p><span id="credit<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['credit']; ?></span></p>
                                                        </td>                                            
                                                        <td>
                                                            <span id="status<?php echo $temp[$x]['id']; ?>">
                                                            <?php if($temp[$x]['status'] == "ACTIVE") { ?>
                                                            <p><?php echo '<span class="badge bg-success">'.$temp[$x]['status'].'</span>'; ?></p>
                                                            <?php } ?>
                                                            <?php if($temp[$x]['status'] == "INACTIVE") { ?>
                                                            <p><?php echo '<span class="badge bg-secondary">'.$temp[$x]['status'].'</span>'; ?></p>
                                                            <?php } ?>
                                                            <?php if($temp[$x]['status'] == "SUSPENDED") { ?>
                                                            <p><?php echo '<span class="badge bg-danger">'.$temp[$x]['status'].'</span>'; ?></p>
                                                            <?php } ?>
                                                            </span>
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
                                                                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#br__customer_edit_modal" onClick="javascript: br__customer_edit_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-user-shield mr-2"></span> Edit</a>
                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" onClick="javascript: window.open('?page=br__logs&action=report&br__keyword=<?php echo $temp[$x]['id']; ?>','_blank'); "><span class="fas fa-eye mr-2"></span>View Logs</a>
                                                                </div>
                                                            </div>
                                                            <a href="#" class="text-danger ml-2" title="Delete" data-bs-toggle="modal" data-bs-target="#br__customer_delete_modal" onClick="javascript: br__customer_delete_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-times-circle"></span></a>
                                                        </td>

                                                    </tr>
                                                    <?php $counter++; } ?>                                  
                                                </tbody>
                                            </table>
                                        </div>
                                        <br clear="all" />
                                        <!--end of table-->
                                        <div id="save_all_changes_loader"></div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="btn-group prevnext-btn" role="group">
                                            <?php if($data['PREVIOUS'] <> "") { ?><button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['PREVIOUS']; ?>'; "><i class="zmdi zmdi-caret-left-circle"></i>&nbsp;&nbsp;Previous</button><?php } ?>
                                            <?php if($data['NEXT'] <> "") { ?><button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['NEXT']; ?>'; "><i class="zmdi zmdi-caret-right-circle"></i>&nbsp;&nbsp;Next</button><?php } ?>&nbsp;&nbsp;
                                            <?php echo $data["NAVPAGE"]; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="text-align: right;">
                                        <h5>TOTAL SHOWING <span class="badge bg-success"><?php echo count($temp); ?></span></h5>
                                    </div>
                                </div>                    

                             
                                     
                            <!-- ###################################################################### -->
                            <!-- ####################### end ########################################## -->
                            <!-- ###################################################################### -->
                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>

  
    
    
    <form id="br__customer_add_credit_modal_form" method="post" action="?page=br__customer_page&action=report">
        <input type="hidden" name="credit_cid" id="credit_cid">
        <div class="modal fade" id="br__customer_add_credit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Credit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="br__customers_update_credit_container">
                            <input name="br__new_credit" id="br__new_credit" class="form-control" placeholder="Enter Credit" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter Credit"  /> 
                        </div>
                        <div id="br__customers_update_credit_container_loader"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                        <button type="submit" class="btn btn-primary btn-blue_"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>    

    <form id="br__customer_edit_form">
        <div class="modal fade" id="br__customer_edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="br__customers_update_container">
                        </div>
                        <div id="br__customers_update_container_loader"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                        <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: br__customer_edit_form_save(); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <form id="br__customer_delete_form">
        <div class="modal fade" id="br__customer_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="br__customers_delete_container">
                        </div>
                        <div id="br__customers_delete_container_loader"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                        <button type="button" class="btn btn-danger btn_red" data-bs-dismiss="modal" onClick="javascript: br__customer_delete_form_confirmed(); "><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete</button>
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

<script type="text/javascript" src="views/assets/js/customer.js"></script>
<script type="text/javascript" src="views/assets/js/common.js"></script>  

</body>

</html>