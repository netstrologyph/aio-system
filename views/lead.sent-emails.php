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
                        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
                            <div class="d-block mb-4 mb-md-0">
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                                    <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                                        <li class="breadcrumb-item"><a href="?page=br__dashboard_page"><span class="fas fa-home"></span></a></li>
                                        <li class="breadcrumb-item"><a href="?page=br__dashboard_page">Dashboard</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Sent Emails</li>
                                    </ol>
                                </nav>
                                <h2 class="h4">Leads</h2>
                                <p class="mb-0">View and monitor sent emails</p>
                            </div>
                        </div>

                                                                

                        <div class="card card-body border-light shadow-sm table-wrapper table-responsive pt-0">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th class="border-0">Subject</th>
                                    <th class="border-0">Lead</th>
                                    <th class="border-0"><a href="?page=br__lead_page&action=sent-emails&stat=<?php if($_REQUEST['stat'] == "SENT") { echo "OPENED"; } else { echo "SENT"; }; ?>">Status</a></th>
                                    <th class="border-0"><a href="?page=br__lead_page&action=sent-emails&sort=<?php if($_REQUEST['sort'] == "ASC") { echo "DESC"; } else { echo "ASC"; }; ?>">Date</a></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                <tr>
                                    <td>
                                        <p><span id="subject<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['subject']; ?></span></p>
                                    </td>
                                    <td>
                                        <p><span id="lead<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['first_name']; ?>&nbsp;<?php echo $temp[$x]['last_name']; ?></span></p>
                                    </td>
                                    <td>
                                        <?php if($temp[$x]['status'] == "OPENED") { ?>
                                            <span class="badge bg-success"><?php echo $temp[$x]['status']; ?></span>
                                        <?php } else { ?>
                                            <span class="badge bg-danger"><?php echo $temp[$x]['status']; ?></span>
                                        <?php } ?>                                        
                                    </td>
                                    <td>
                                        <p><span id="lead<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['date']; ?></span></p>
                                    </td>
                                </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                            <div class="card-footer px-3 d-flex align-items-center justify-content-between">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination mb-0">
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo $data['PREVIOUS']; ?>">Previous</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo $data['NEXT']; ?>">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                                <?php echo $data["NAVPAGE"]; ?>
                            </div>
                        </div>



                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                    </main>
                    <?php if(count($temp) == 0) { ?>
                        <div class="alert alert-warning" role="alert"><i class="zmdi zmdi-block"></i>&nbsp;&nbsp;No result found.</div>
                        <br /><br /><?php } ?>
                    <?php if(count($temp) > 0) { ?>
                </div>

                <?php include("common.processes_container.php"); ?>
                <?php } ?>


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

<script type="text/javascript" src="views/assets/js/common.js"></script>  

</body>

</html>
