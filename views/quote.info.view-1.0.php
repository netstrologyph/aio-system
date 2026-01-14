<?php include("lib/conf.php"); ?>
<?php $temp = $data['result_data']; ?>
<!DOCTYPE html>
<html lang="en">
<?php include("header.1.2.php"); ?>
    <script type="text/javascript">
      const subject = [<?php echo $data['email_template_subject']; ?>]; //"", "Saab c", "Volvo c", "BMW c"       
    </script> 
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
                        <div class="row">

                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
                            <!-- ###################################################################### -->
                        <h3>Quote Overview</h3>
                        
                       
                        <form class="form-group-login">
                           <div class="row justify-content-start">
                              <div class="col-sm-6">
                              </div>
                              <div class="col-sm-6" style="text-align:right">
                                    <button type="button" onClick="window.open('?page=br__quote_page&action=info&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&type=PDF&mode=view', '_blank'); return false;" class="btn btn-outline-light"><i class="zmdi zmdi-print"></i> Print</button>
                                    <br clear="all" />
                                    <br clear="all" />
                              </div>
                           </div>                           
                           
                            <div class="row align-items-md-stretch">
                              <div class="col-md-12">
                                <div class="h-100 p-5 bg-light border rounded-3" style="color:#333">
                              <table width="100%" cellpadding="4" cellspacing="4">
                                 <tr>
                                    <th scope="row">Customer Name:</td>
                                    <td align="right"><?php echo $temp[0]['name']; ?></td>
                                 </tr>
                                 <tr>
                                    <th scope="row">Quoted Company Name:</td>
                                    <td align="right"><?php echo $temp[0]['company']; ?></td>
                                 </tr>
                                 <tr>
                                    <th scope="row">Quoted Date:</td>
                                    <td align="right"><?php echo $temp[0]['date_created']; ?></td>
                                 </tr>
                                 <tr>
                                    <th scope="row">Expiry Date:</td>
                                    <td align="right"><?php echo $temp[0]['expiry_date']; ?></td>
                                 </tr>
                                 <!--<tr><td>Preferred Payment Frequency</td><td align="right"><?php echo $temp[0]['payment_reference']; ?></td></tr>-->
                              </table>
                                </div>
                              </div>
                            </div>                                  
                        </form>
                        
                        
                        
                        
                        <form class="form-group-login">
                           <h5>Quote Options</h5>
                           
                            <?php if($temp[0]['service_fee'] <= 0 || $temp[0]['admin_options_counter'] <= 0) { ?>
                            <div class="row align-items-md-stretch">
                              <div class="col-md-12">
                                <div class="h-100 p-5 bg-light border rounded-3">
                                    <div class="row justify-content-start">
                                        <div class="col-sm-2" style="text-align:center"><p align="center"><img src="views/assets/img/no-order.jpg"></p></div>
                                        <div class="col-sm-9">
                                              <div class="alert alert-warning" role="alert">No answers or menu options added.</div>
                                              <p style="color:#333">Please ensure that you have some questions answered on this quote.</p>
                                              <button class="btn btn-outline-secondary" type="button" onClick="javascript: quote_view__admin_edit_options_questionnaire(<?php echo $_REQUEST["id"]; ?>); " data-bs-toggle="modal" data-bs-target="#br__edit_options_questionnaire_modal">Add menu options</button>
                                              <button class="btn btn-outline-secondary" type="button" onClick="javascript: quote_view__edit_answers(<?php echo $_REQUEST["id"]; ?>,<?php echo $_SESSION["br__customer_id"]; ?>); " data-bs-toggle="modal" data-bs-target="#br__edit_answers_modal">Add answers</button>
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>                           
                            <?php } else { ?>
                            
                            <div class="h-100 p-5 bg-light border rounded-3">
                                <div class="table-responsive-sm">
                                   <table class="lead-invoice-list" width="100%" style="background-color: #ffffff; ">
                                      <thead>
                                         <tr class="lead-invoice-list-header">
                                            <th width="40%"></th>
                                            <th class="text-center"><?php echo $temp[0]['menu_option1']; ?></th>
                                            <th class="text-center"><?php echo $temp[0]['menu_option2']; ?></th>
                                            <th class="text-center"><?php echo $temp[0]['menu_option3']; ?></th>
                                         </tr>
                                      </thead>
                                      <tbody>
                                         <?php echo $temp[0]['admin_options']; ?>
                                         <tr>
                                            <td class="col-md-2"><strong>TOTAL MONTHLY PRICE</strong></td>
                                            <td class="text-center">£ <?php if($temp[0]['service_fee']<0) {
                                                            echo "0";}
                                                        else      
                                                            {echo $temp[0]['service_fee'];} ?></td>
                                            <td class="text-center">£ <?php if($temp[0]['price_uplifts_silver']<0) {
                                                            echo "0";}
                                                        else      
                                                            {echo $temp[0]['price_uplifts_silver'];} ?></td>
                                            <td class="text-center">£ <?php if($temp[0]['price_uplifts_gold']<0) {
                                                            echo "0";}
                                                        else      
                                                            {echo $temp[0]['price_uplifts_gold'];} ?></td>
                                         </tr>
                                         <tr class="lead-invoice-list-content">
                                            <td class="col-md-2"></td>
                                            <td class="text-center"><?php if($temp[0]['payment_option_type'] == 1) { ?><img src="views/assets/img/check.png" style="width:30px;" /><?php } ?></td>
                                            <td class="text-center"><?php if($temp[0]['payment_option_type'] == 2) { ?><img src="views/assets/img/check.png" style="width:30px;" /><?php } ?></td>
                                            <td class="text-center"><?php if($temp[0]['payment_option_type'] == 3) { ?><img src="views/assets/img/check.png" style="width:30px;" /><?php } ?></td>
                                         </tr>                                         
                                      </tbody>
                                   </table>
                                </div>
                           </div>
                           <?php } ?>
                        </form>

                            <!-- ###################################################################### -->
                            <!-- ####################### end ########################################## -->
                            <!-- ###################################################################### -->
                  
                        </div>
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

</body>

</html>
