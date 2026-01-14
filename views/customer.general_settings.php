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
                        <?php //include("notification.php"); ?>
                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
                            <!-- ###################################################################### -->

                        <br clear="all" />
                        <h2>General Settings</h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p> 
                        <h4>Quote</h4>
                        <?php for ($x = 0; $x< count($temp); $x++) { ?>
                        <div id="client-card">
                        <form role="form" method="post" action="" enctype="multipart/form-data" id="myform">
                            <div class="form-group-login">
                        
                              <br clear="all" />
                                <div class="row justify-content-start">
                                      <div class="col-6">
                                         <div class="form-floating mb-3">
                                            <h3 class="mb-0" style="font-size: 18px;">Quote Background Options</h3>
                                         </div>
                                      </div>
                                      <div class="col-6">
                                         <div class="form-floating mb-3">
                                            <select id="default_currency" name="default_currency" onchange="javascript: general_settings_save_quote_options(this.value); ">
                                               <option value="DEFAULT"<?php if($temp[$x]['quote_bg_options'] == "DEFAULT") echo " selected"; ?>>DEFAULT</option> 
                                               <option value="BACKGROUND IMAGE"<?php if($temp[$x]['quote_bg_options'] == "BACKGROUND IMAGE") echo " selected"; ?>>BACKGROUND IMAGE</option>
                                               <option value="BACKGROUND COLOR"<?php if($temp[$x]['quote_bg_options'] == "BACKGROUND COLOR") echo " selected"; ?>>BACKGROUND COLOR</option>
                                            </select>
                                         </div>
                                      </div>
                                </div>

                                <div class="col-md-6">
                                  <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                                    <div class="col p-4 d-flex flex-column position-static">
                                         <div class="form-floating mb-3">
                                            Quote Background Image
                                         </div>                                        
                                    <button  type="button" class="stretched-link btn btn-primary" data-bs-toggle="modal" data-bs-target="#br__upload_logo_modal" style="margin: 0; padding: 10px; font-size: 15px;"><i class="zmdi zmdi-image-o"></i> Browse Logo</button>
                                    </div>
                                    <div class="col-auto d-none d-lg-block">
                                      <a href="#"><img src="<?php echo $temp[$x]['logo']; ?>" id="img" height="62" data-bs-toggle="modal" data-bs-target="#br__upload_logo_modal" border="0" /></a>
                                    </div>
                                  </div>
                                </div> 

                          
                                
                                <div class="col-md-6">
                                  <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                                    <div class="col p-4 d-flex flex-column position-static">
                                         <div class="form-floating mb-3">
                                            Quote Background Color
                                         </div>                                          
                                      <iframe src="bg-picker/index.php" height="400"></iframe>
                                  </div>
                                </div> 

                                <div id="loader_div"></div>
                            </div>
                        </form>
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
            <h5 class="modal-title" id="exampleModalLabel">Upload an Image Background</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__upload_log_container">
                    <input type="file" id="file" name="file" />
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" id="but_upload" class="btn btn-primary" onClick="javascript: br__customer_upload_bg(); "><i class="zmdi zmdi-cloud-upload"></i>&nbsp;&nbsp;Upload</button>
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