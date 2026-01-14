<?php include("footer.1.2.php"); ?>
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
   <h2>Transactions</h2>
   <p>View and activate users. </p>
   <div class="card-group mb-0">
      <div class="card p-4">
         <div class="card-body">
            <h4>Search</h4>
            <form action="?page=br__billing&action=transactions" method="post">
               <div class="input-group mb-3">
                  <span class="input-group-addon"><i class="fa fa-user"></i></span>
                  <input type="text" id="br__keyword" name="br__keyword" value="<?php echo $_REQUEST["br__keyword"]; ?>" class="form-control" placeholder="Keyword (Company, Firstname, Lastname, Email, OrderID)">
               </div>
               <div class="row">
                  <div class="col-6">
                     <button type="submit" class="btn btn-primary px-4">Search</button>
                  </div>
            </form>
            </div>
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
      <h5>TRANSACTIONS <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>
   </div>
</div>
<div class="row justify-content-start">
   <!--table-->

   <div class="table-responsive-sm" style="margin: 10px;">
      <table class="table lead-invoice-list">
         <thead>
            <tr class="lead-invoice-list-header">
               <th>ORDER ID</th>
               <th>CUSTOMER</th>
               <th>PRODUCT</th>
               <th>TYPE</th>
               <th>S_PERIOD</th>
               <th>S_EXPIRE</th>
               <th>S_STATUS</th>
               <th>TOTAL</th>
               <th>PAYMENT&nbsp;STATUS</th>
               <th>DATE</th>
               <th>NOTES</th>
               <th></th>
            </tr>
         </thead>
         <tbody>
            <?php for ($x = 0; $x< count($temp); $x++) { ?>
            <tr id="tr_id<?php echo $temp[$x]['id']; ?>" class="lead-invoice-list-content">
               <td class="col-md-2">
                  <p><?php echo $temp[$x]['order_id']; ?></p>
               </td>
               <td class="col-md-2">
                  <p><?php echo $temp[$x]['first_name']; ?> <?php echo $temp[$x]['last_name']; ?></p>
               </td>
               <td class="col-md-2">
                  <p><?php echo $temp[$x]['name']; ?></p>
               </td>

               <td class="col-md-2">
                  <p><?php echo $temp[$x]['type']; ?></p>
               </td>
               <td class="col-md-2">
                  <p><?php echo $temp[$x]['subscription_period']; ?></p>
               </td>
               <td class="col-md-2">
                  <p><?php echo $temp[$x]['date_of_expiration']; ?></p>
               </td>
               <td class="col-md-2">
                  <p><?php echo $temp[$x]['s_status']; ?></p>
               </td>
               <td class="col-md-2">
                  <p><?php echo $temp[$x]['total']; ?></p>
               </td>
               <td>
                  <p><?php echo $temp[$x]['status']; ?></p>
               </td>
               <td>
                  <p><?php echo $temp[$x]['date']; ?></p>
               </td>
               <td>
                  <p><?php echo $temp[$x]['notes']; ?></p>
               </td>               
               <td>
                  <button type="button" class="btn btn-small btn-blue" onclick="window.location='?page=br__billing&action=transactions&s_action=activate&order_id=<?php echo $temp[$x]['order_id']; ?>'; " data-bs-toggle="modal" data-bs-target="#br__lead_update_modal">Set Paid/Active</button>
                  <button type="button" class="btn btn-small btn-blue" data-bs-toggle="modal" data-bs-target="#br__lead_update_modal">App&nbsp;Login</button>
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
      <h5>TRANSACTIONS <span class="badge bg-success"><?php echo $data["MAX"]; ?></span></h5>
   </div>
</div>
<?php include("common.processes_container.php"); ?>
<?php } ?>











                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>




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

<script type="text/javascript" src="views/assets/js/lead.js"></script>
<script type="text/javascript" src="views/assets/js/common.js"></script>  

</body>

</html>
