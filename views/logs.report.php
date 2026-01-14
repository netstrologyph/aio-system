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
                            <h2>Logs</h2>
                              <p>Users Activity</p>   
                              <form action="?page=br__logs&action=report" method="post">
                                 <div class="form-group-login all-account-search">
                                    <input id="br__keyword" name="br__keyword" value="<?php echo $_REQUEST["br__keyword"]; ?>" type="text" class="form-control" placeholder="Keyword (UserID, Email)" /> 
                                            <select id="br__type" name="br__type" class="form-control">
                                                <option value="">ANY</option>
                                                <option value="USER">USER</option>
                                                <option value="LEAD">LEAD</option>
                                                <option value="PRICING">PRICING</option>
                                                <option value="MENU OPTION">MENU OPTION</option>
                                                <option value="QUOTE">QUOTE</option>
                                                <option value="ADMIN">ADMIN</option>
                                                <?php if($_REQUEST["br__type"] <> "") { ?><option value="<?php echo $_REQUEST["br__type"]; ?>" selected><?php echo $_REQUEST["br__type"]; ?></option><?php } ?>
                                            </select>
                                            <input id="br__date1" name="br__date1" value="<?php echo $_REQUEST["br__date1"]; ?>" type="date" class="form-control" placeholder="Date 1" /><br clear="all" />
                                            <input id="br__date2" name="br__date2" value="<?php echo $_REQUEST["br__date2"]; ?>" type="date" class="form-control" placeholder="Date 2" /><br clear="all" />
                                    <button type="submit" class="btn btn-lg btn-primary"><i class="zmdi zmdi-search"></i>&nbsp;&nbsp;Search</button>
                                 </div>
                              </form>
                                    
                              <br clear="all" /><br clear="all" />      
                              <?php if(count($temp) == 0) { ?><div class="alert alert-warning" role="alert"><i class="zmdi zmdi-block"></i>&nbsp;&nbsp;No result found.</div><br /><br /><?php } ?>

                              <?php if(count($temp) > 0) { ?>                                                    
                  
                              
                              <div class="row">
                                <div class="col-md-6">
                                            <div class="btn-group prevnext-btn" role="group">
                                                <button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['PREVIOUS']; ?>'; "><i class="zmdi zmdi-caret-left-circle"></i>&nbsp;&nbsp;Previous</button>
                                                <button type="button" class="btn btn-primary" onclick="window.location='<?php echo $data['NEXT']; ?>'; "><i class="zmdi zmdi-caret-right-circle"></i>&nbsp;&nbsp;Next</button> &nbsp;&nbsp;
                                                <?php echo $data["NAVPAGE"]; ?>
                                            </div>
                                </div>
                                <div class="col-md-6" style="text-align: right;">
                                  <h5>LOGS <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>    
                                </div>
                              </div>      
                  

                                  <!--table-->
                                        <div class="table-responsive-sm">
                                  <table class="lead-invoice-list">
                                        <thead>
                                            <tr class="lead-invoice-list-header">
                                                <th>NOTES</th>
                                                <th>USER</th>
                                                <th>TYPE</th>
                                                <th>DATE</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                                  <tr id="tr_id<?php echo $temp[$x]['id']; ?>" class="lead-invoice-list-content">
                                                <td class="col-md-2">
                                                    <p><?php echo $temp[$x]['notes']; ?></p>
                                                </td>                                                            
                                                <td class="col-md-2">
                                                    <p><?php echo $temp[$x]['customer_name']; ?></p>
                                                </td>
                                                <td class="col-md-2">
                                                    <p><?php echo $temp[$x]['type']; ?></p>
                                                </td>
                                                <td>
                                                    <p><?php echo $temp[$x]['date']; ?></p>
                                                </td>
                                                      </tr>
                                                  <?php } ?>                                                     
                                        </tbody>
                                    </table>
                                    </div>
                                    <!--end of table-->
                                    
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
                                          <h5>LOGS <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>    
                                        </div>
                                      </div> 

                                    <?php include("common.processes_container.php"); ?>
                                    <?php } ?>
                        

                                    <!-- ###################################################################### -->
                                    <!-- ####################### end ########################################## -->
                                    <!-- ###################################################################### -->
                          
                                <?php include("footer.1.2.php"); ?>



                    </main>
                </div>
            </div>
        </div>


    <form id="br__quote_search_form">
    <div class="modal fade" id="br__quote_search_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Search Lead</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <input name="br__search_keyword" id="br__search_keyword" class="form-control" placeholder="Search Lead" data-bs-toggle="tooltip" data-bs-placement="top" title="Search Lead"  />                
                <br clear="all" />
                <div id="br__quote_search_container_loader">
                </div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                <button type="button"  class="btn btn-danger btn_red" onClick="javascript: quote_new__search(); "><i class="zmdi zmdi-search"></i>&nbsp;&nbsp;Search</button>
          </div>
        </div>
      </div>
    </div>
    </form> 
        
    <script type="text/javascript" src="views/assets/js/quote.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    
    
    <script>
        function select_lead(id, leadname)
        {
            var div = document.getElementById('br__quote_search_container_selected');
            div.innerHTML = '<h5><span class="badge bg-info">Selected Lead</span> '+leadname+'</h5>';
            document.getElementById("br__lead_id").value = id;
            document.getElementById("lead_id"+id).checked = true;
        }
    </script> 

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

</body>

</html>
