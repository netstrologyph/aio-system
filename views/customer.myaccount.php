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
                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
                            <!-- ###################################################################### -->

                        <br clear="all" />

                        <h2>My Account</h2>
                        <p>Update your account details and add a logo.</p> 
                        <?php for ($x = 0; $x< count($temp); $x++) { ?>
                        <?php if($nav4_sub3__function_hide_show_credit_points) { ?>
                        <h5>Credit <span class="badge <?php echo $temp[$x]['credit_stats']; ?>"><?php echo $temp[$x]['credit']; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;<a href="?page=br__billing&mode=logged&type=bp&currency=USD">Buy more credit</a></h5>   
                        <?php } ?>
                        <div id="client-card">
                        <form role="form" method="post" action="" enctype="multipart/form-data" id="myform">
                            <div class="form-group-login">
                        


                                <br clear="all" />
                                
                                <?php if($_SESSION["br__email_status"] == 'PENDING') { ?>
                                <div id="loader">
                                    <div class="alert alert-warning" role="alert">
                                    You haven't confirmed your email address yet &nbsp;<button type="button" class="btn btn-warning" onClick="javascript: confirm_email_resend();"><i class="zmdi zmdi-email"></i>&nbsp;&nbsp;Resend email confirmation</button>
                                    </div>
                                </div>
                                <?php } ?>

                                <div class="row">
                                    <div class="col-xl-4">
                                        <!-- Profile picture card-->
                                        <div class="card mb-4 mb-xl-0">
                                            <div class="card-header">Logo</div>
                                            <div class="card-body text-center">
                                                <!-- Profile picture image-->
                                                    <a href="#"><img src="<?php echo $temp[$x]['logo']; ?>" id="img" height="62" data-bs-toggle="modal" data-bs-target="#br__upload_logo_modal" border="0" /></a>
                                                <!-- Profile picture help block-->
                                                <div class="small font-italic text-muted mb-4">Required Size (190 x 62)</div>
                                                <!-- Profile picture upload button-->
                                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#br__upload_logo_modal" type="button">Upload new image</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-8">
                                        <!-- Account details card-->
                                        <div class="card mb-4">
                                            <div class="card-header">Account Details</div>
                                            <div class="card-body">
                                                <form>
                                                    <!-- Form Group (username)-->
                                                    <div class="mb-3">
                                                        <label class="small mb-1" for="br__company">Practice Name</label>
                                                        <input class="form-control" id="br__company" type="text" placeholder="Enter your practice name" value="<?php echo $temp[$x]['company']; ?>" />
                                                    </div>
                                                    <!-- Form Row-->
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (first name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__first_name">First name</label>
                                                            <input class="form-control" id="br__first_name" type="text" placeholder="Enter your first name" value="<?php echo $temp[$x]['first_name']; ?>" />
                                                        </div>
                                                        <!-- Form Group (last name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__last_name">Last name</label>
                                                            <input class="form-control" id="br__last_name" type="text" placeholder="Enter your last name" value="<?php echo $temp[$x]['last_name']; ?>" />
                                                        </div>
                                                    </div>
                                                    <!-- Form Row        -->
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (address)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__address">Address</label>
                                                            <input class="form-control" id="br__address" type="text" placeholder="Enter your address" value="<?php echo $temp[$x]['address']; ?>" />
                                                        </div>
                                                        <!-- Form Group (city)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__city">City</label>
                                                            <input class="form-control" id="br__city" type="text" placeholder="City" value="<?php echo $temp[$x]['address']; ?>" />
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (county)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__state">Address</label>
                                                            <select id="br__state" data-bs-toggle="tooltip" data-bs-placement="top" title="State" class="form-control">
                                                                <option value="<?php echo $temp[$x]['state']; ?>" selected><?php echo $temp[$x]['state']; ?></option>
                                                                <?php include("state_list.php"); ?>
                                                            </select>
                                                        </div>
                                                        <!-- Form Group (postcode)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__postcode">Postcode</label>
                                                            <input class="form-control" id="br__postcode" type="text" placeholder="Postcode" value="<?php echo $temp[$x]['postcode']; ?>" />
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (email address)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__email">Email Address</label>
                                                            <input class="form-control" id="br__email" type="email" placeholder="Enter your Email Address" value="<?php echo $temp[$x]['email']; ?>" />
                                                        </div>
                                                        <!-- Form Group (phone)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__phone">Phone Number</label>
                                                            <input class="form-control" id="br__phone" type="text" placeholder="Enter your phone number" value="<?php echo $temp[$x]['phone']; ?>" />
                                                        </div>
                                                    </div>
                                                    <!-- Save changes button-->
                                                    <button id="br__save_account" type="button" class="btn btn-primary"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save Changes</button>
                                                    <a href="?page=br__customer_page&action=br__customer_security" class="forgot-pass reset-pass">Change Password</a>
                                                    <div id="loader_div"></div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>





                                
                                
                                
                                
                              
                
                                
                                

                                
                                

                        <div class="row" id="next"></div>
                        <?php } ?>                               
                                     
                            <!-- ###################################################################### -->
                            <!-- ####################### end ########################################## -->
                            <!-- ###################################################################### -->
                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>


    
    <form id="br__upload_form">
    <div class="modal fade" id="br__upload_logo_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Upload Logo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__upload_log_container">
                    <input type="file" id="file" name="file" />
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" id="but_upload" class="btn btn-primary" onClick="javascript: br__customer_upload_logo(); "><i class="zmdi zmdi-cloud-upload"></i>&nbsp;&nbsp;Upload</button>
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