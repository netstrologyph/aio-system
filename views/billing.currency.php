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
                           <h2>Currency</h2>
                           <p>Manage Currency.</p>
                           <div class="card-group mb-0">
                              <div class="card p-4">
                                 <div class="card-body">
                                    <h4>Add Currency</h4>
                                    <form action="?page=br__billing&action=currency" method="post">
                                      <div class="row form-group-login form-settings-updatemenuoption">
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="code">Code<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="code" name="code" value="<?php echo $_REQUEST["code"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="code" />
                                                </div>
                                                <label class="form-label" for="sign">Sign<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="sign" name="sign" value="<?php echo $_REQUEST["sign"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="sign" />
                                                </div>
                                                <label class="form-label" for="num">Num<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="num" name="num" value="<?php echo $_REQUEST["num"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="num" />
                                                </div>
                                          </div>
                                          <div class="col-6 col-lg-6">
                                                <label class="form-label" for="e">E<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="e" name="e" value="<?php echo $_REQUEST["e"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="e" />
                                                </div>
                                                <label class="form-label" for="Currency">Currency<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="currency" name="currency" value="<?php echo $_REQUEST["currency"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="currency" />
                                                </div>
                                                <label class="form-label" for="Location">Location<span class="text-danger"></span></label>
                                                <div class="input-group mb-4">
                                                   <input id="location" name="location" value="<?php echo $_REQUEST["location"]; ?>" type="text" class="form-control" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="location" />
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
                              <h5>CURRENCY <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>
                           </div>
                        </div>
                        <div class="row justify-content-start">
                           <!--table-->

                           <div class="table-responsive-sm" style="margin: 10px;">
                              <table class="table lead-invoice-list">
                                 <thead>
                                    <tr class="lead-invoice-list-header">
                                       <th>ID</th>
                                       <th>CODE</th>
                                       <th>SIGN</th>
                                       <th>NUM</th>
                                       <th>E</th>
                                       <th>CURRENCY</th>
                                       <th>LOCATION</th>
                                       <th></th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr id="tr_id<?php echo $temp[$x]['id']; ?>" class="lead-invoice-list-content">
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['id']; ?></p>
                                       </td>                                       
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['code']; ?></p>
                                       </td>
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['sign']; ?></p>
                                       </td>
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['num']; ?></p>
                                       </td>
                                       <td class="col-md-2">
                                          <p><?php echo $temp[$x]['e']; ?></p>
                                       </td>
                                       <td>
                                          <p><?php echo $temp[$x]['currency']; ?></p>
                                       </td>
                                       <td>
                                          <p><?php echo $temp[$x]['location']; ?></p>
                                       </td>
                                       <td>
                                          <button type="button" class="btn btn-small btn-blue" data-bs-toggle="modal" data-bs-target="#br__quote_delete_modal" onClick="javascript: br__currency_update_form(<?php echo $temp[$x]['id']; ?>); ">Edit</button></td>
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
                              <h5>CURRENCY <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>
                           </div>
                        </div>
                        <?php include("common.processes_container.php"); ?>
                        <?php } ?>

                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>



    <form action="index.php?page=br__billing&action=currency" method="post">
    <div class="modal fade" id="br__quote_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
