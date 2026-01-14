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
                        <div class="row">

                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
                            <!-- ###################################################################### -->

                            <h2 class="featurette-heading">First featurette heading. <span class="text-muted">It'll blow your mind.</span></h2>
                            <p class="lead">Donec ullamcorper nulla non metus auctor fringilla. Vestibulum id ligula porta felis euismod semper.</p>
                            <br clear="all" />
                            <div id="client-card">

                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>Date&nbsp;of&nbsp;Quote</th>
                                        <th>Date&nbsp;Updated</th>
                                        <th>Customer&nbsp;Name</th>
                                        <th>Quote&nbsp;Name</th>
                                        <th>Quote&nbsp;Price</th>
                                        <th>Expiry&nbsp;Date</th>
                                        <th>Status</th>
                                        <!--<th>Questionnaire</th>-->
                                    </tr>
                                </thead>
                                <tbody>
                               
                                <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr onClick="javascript: window.open('<?php echo $temp[$x]['link']; ?>', '_blank'); " class="<?php echo $temp[$x]['status_type']; ?>">
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['date']; ?></p>
                                        </td>        
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['date_updated']; ?></p>
                                        </td>                                                            
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['name']; ?></p>
                                        </td>
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['description_of_work']; ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['service_fee']; ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['expiry_date']; ?></p>
                                        </td> 
                                        <td>
                                            <p><?php echo $temp[$x]['status']; ?></p>
                                        </td> 
                                        <!-- 
                                        <td>
                                                <button type="button" class="btn btn-primary" id="br__open_answers" onClick="javascript: window.open('?page=br__questionnaire&action=quote-questionnaire&quote_id=<?php echo $temp[$x]['id']; ?>&customer_id=<?php echo $_SESSION["br__customer_id"]; ?>', '_blank'); " data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                  Questionnaire <span class="badge bg-secondary"><?php echo $temp[$x]['questionnaire']; ?></span>
                                                </button>                                         
                                        </td>                                    
                                        -->
                                    </tr>
                                <?php } ?>                                
                                </tbody>
                            </table>                         </div>                                
                            <?php include("common.processes_container.php"); ?>
                            <div class="row" id="next"></div>   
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
