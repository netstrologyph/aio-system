<?php include("lib/conf.php"); ?>
<?php 
   $temp = $data['result_data']; 
   $description_of_work_ = $data['description_of_work']; 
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
                    <div class="divider mb-3"></div>
                    <br clear="all" />
                    <h3><?php echo $nav3__caption; ?></h3>
                    <p><?php echo $description_of_work_; ?></p>
                    <form id="questionnaire_lead_answer_form" class="form-group-login">
                       <div class="accordion" id="accordionExample">
                          <input type="hidden" id="br__type4" name="br__type4" value="Checkboxes">
                          <div class="row justify-content-start">
                             <div class="col-12">

                                                <select id="br__category_id" name="br__category_id" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" onchange="javascript: window.location='?page=br__questionnaire&action=quote-questionnaire&quote_id=<?php echo $_REQUEST["quote_id"]; ?>&customer_id=<?php echo $_REQUEST["customer_id"]; ?>&category='+this.value; ">
                                                    <option value="">Select Pricing Model</option>
                                                    <?php echo $temp[0]['category_options']; ?>
                                                </select> 

                                
                              <?php for ($x = 0; $x< count($temp); $x++) { 
                                if($temp[$x]['id'] == "") {
                              ?>
                                <div class="alert alert-danger" role="alert">No results found!</div>
                                <?php } else { ?>

                                <div class="accordion-item" id="questonnaire_container<?php echo $temp[$x]['id']; ?>">
                                   <h2 class="accordion-header" id="heading<?php echo $counter; ?>">
                                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $counter; ?>" aria-expanded="true" aria-controls="collapseOne">
                                       <?php echo $temp[$x]['question_content']; ?><?php if($temp[$x]['required']) { echo '&nbsp;&nbsp;&nbsp;<span class="badge bg-danger">*</span>'; } ?>
                             </button>
                                   </h2>
                                   <div id="collapse<?php echo $counter; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $counter; ?>" data-bs-parent="#accordionExample" style="">
                                      <div class="accordion-body">
                              <p><?php echo $temp[$x]['ans']; ?></p>
                                      </div>
                                   </div>
                                </div>
                                <?php $counter++; } } ?>
                        <?php include("common.processes_container.php"); ?>
                                <div class="row" id="next"></div>                                
                             </div>
                          </div>
                       </div>
                       <br clear="all">
                       <div class="row justify-content-start">
                          <div class="col-6">
                     <div id="br__result_status"></div>
                          </div>
                          <div class="col-6">
                             <div class="form-floating mb-3">
                                <div class="accordion" id="accordionExample">
                                   <p align="right">
                                        <!--<button type="button" class="btn btn-primary" onClick="javascript: window.location=''; ">Reset</button>-->
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="br__save_answers" onClick="javascript: questionnaire_lead_answer(<?php echo $_REQUEST["quote_id"]; ?>, <?php echo $_REQUEST["customer_id"]; ?>, '<?php echo $_REQUEST["category"]; ?>'); ">Next</button>
                                   </p>
                                </div>
                             </div>
                          </div>
                       </div>
                    </form>

                            <!-- ###################################################################### -->
                            <!-- ####################### end ########################################## -->
                            <!-- ###################################################################### -->
                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>

    <script type="text/javascript" src="views/assets/js/questionnaire.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>   
    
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