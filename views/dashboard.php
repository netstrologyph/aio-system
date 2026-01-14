<?php 
    include("lib/conf.php");
    $temp = $data['result_data']; 
    $temp3 = $temp[0]['new_quotes'];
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

            <!-- <nav id="sidebarMenu" class="sidebar col-md-4 col-lg-3 col-xl-2 d-md-block bg-primary text-white collapse"> -->
            <?php include("nav.1.2.php"); ?>



            <main class="content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
                    <div class="col-12">
                    <div class="form-group">
                        <?php echo $temp[0]['alert_status_expiring_today']; ?>
                        <?php echo $temp[0]['alert_status_expired']; ?>
                        <?php echo $temp[0]['alert_status_review']; ?>
                    </div>
                </div>
                </div>

                <?php if($nav1_sub1__function_status_report) { ?>
                <div class="row justify-content-md-center">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Draft Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4" data-title="Draft Quotes" date-intro="This shows the number of quotes you have created but not yet issued">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Draft
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['DRAFT']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-warning" role="progressbar"
                                                                 style="width: <?php echo round(($temp[0]['DRAFT']/ $temp[0]['OVERALL_QUOTE'])*100); ?>%" aria-valuenow="<?php echo round(($temp[0]['DRAFT']/ $temp[0]['OVERALL_QUOTE'])*100); ?>" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Issued Qoutes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Issued
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['ISSUED']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-primary" role="progressbar"
                                                                 style="width: <?php echo round(($temp[0]['ISSUED']/ $temp[0]['OVERALL_QUOTE'])*100); ?>%" aria-valuenow="<?php echo round(($temp[0]['ISSUED']/ $temp[0]['OVERALL_QUOTE'])*100); ?>" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accepted Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Accepted 
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['ACCEPTED']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                 style="width: <?php echo round(($temp[0]['ACCEPTED']/ $temp[0]['OVERALL_QUOTE'])*100); ?>%" aria-valuenow="<?php echo round(($temp[0]['ACCEPTED']/ $temp[0]['OVERALL_QUOTE'])*100); ?>" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Rejected Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['REJECTED']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-danger" role="progressbar"
                                                                 style="width: <?php echo round(($temp[0]['REJECTED']/ $temp[0]['OVERALL_QUOTE'])*100); ?>%" aria-valuenow="<?php echo round(($temp[0]['REJECTED']/ $temp[0]['OVERALL_QUOTE'])*100); ?>" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /# column -->
                        </div>
                </div>
                <?php } ?>


                <?php if($nav1_sub1__function_table_report) { ?>
                    <div class="card card-body border-light shadow-sm table-wrapper table-responsive pt-0">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Updated</th>
                                <!--<th>Expires</th>-->
                                <th>Created</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php 
                            if (is_array($temp3) || $temp3 instanceof Countable) {
                            for ($x = 0; $x< count($temp3); $x++) { 
                            ?>
                                <tr<?php echo $temp3[$x]['alert_warning']; ?>>
                                    <td style="text-align: left; font-size: 14px; color: #3F3E3E; font-weight: normal;"><?php echo $temp3[$x]['name']; ?></td>
                                    <td style="text-align: left; font-size: 14px; color: #3F3E3E; font-weight: normal;"><?php echo $temp3[$x]['description_of_work']; ?></td>
                                    <td style="text-align: left; font-size: 14px; color: #3F3E3E; font-weight: normal;"><?php echo $temp3[$x]['date_updated']; ?></td>
                                    <!--<td style="text-align: left; font-size: 14px; color: #3F3E3E; font-weight: normal;"><?php echo $temp3[$x]['expiry_date']; ?></td>-->
                                    <td style="text-align: left; font-size: 14px; color: #3F3E3E; font-weight: normal;"><?php echo $temp3[$x]['date']; ?></td>
                                    <td style="text-align: left; font-size: 14px; color: #3F3E3E; font-weight: normal;"><?php echo $temp3[$x]['status_type']; ?></td>
                                    <td><button type="button" class="btn btn-small btn-blue" data-bs-toggle="modal" data-bs-target="#br__quote_edit_modal" onClick="javascript: window.open('<?php echo $temp3[$x]['link']; ?>', '_blank'); ">View&nbsp;/&nbsp;Edit</button></td>
                                </tr>
                            <?php } } ?>

                            </tbody>
                        </table>
                    </div>
                <?php } ?>






                <?php if($nav1_sub1__function_30days_stats_report) { ?>
                <?php if($_SESSION["br__type"] == "ADMIN") { ?>

                <div class="row justify-content-md-center">
                    <div class="container-fluid">
                        <div class="row" style="margin-top: 20px;">
                            <!-- Draft Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4" data-title="Draft Quotes" date-intro="This shows the number of quotes you have created but not yet issued">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1"><?php echo $nav5_sub2__caption; ?> Created in 30 Days
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['QUOTES30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-warning" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['QUOTES30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Issued Qoutes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?php echo $nav5_sub2__caption; ?> Issued in 30 Days
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['QUOTESISSUED30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-primary" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['QUOTESISSUED30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accepted Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Leads Created in 30 Days 
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['LEADS30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['LEADS30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Rejected Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Users Logged in 30 Days
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['USERLOGIN30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-danger" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['USERLOGIN30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /# column -->
                        </div>


                        <div class="row">
                            <!-- Draft Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4" data-title="Draft Quotes" date-intro="This shows the number of quotes you have created but not yet issued">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Transactions made in 30 Days
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['TOTALAPPSIN30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-warning" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['TOTALAPPSIN30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Issued Qoutes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Products/Services Added in 30 Days
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['QUOTESISSUED30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-primary" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['QUOTESISSUED30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accepted Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Accounts Created in 30 Days 
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['LEADS30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['LEADS30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Rejected Quotes -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-light h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Users Logged in 30 Days
                                                </div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $temp[0]['USERLOGIN30DAYS']; ?></div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="progress progress-sm mr-2">
                                                            <div class="progress-bar bg-danger" role="progressbar"
                                                                 style="width: <?php echo round($temp[0]['USERLOGIN30DAYS'] * 100); ?>%" aria-valuemin="0"
                                                                 aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /# column -->

                        </div>



                    </div>
                </div> 
                <?php } } ?>




            <?php include("footer.1.2.php"); ?>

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


<!--
#########################################################################
#########################  1.1 ##########################################
#########################################################################
-->
<!--
 <script type="text/javascript" src="views/assets/js/customer.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>

    //has conflict with the new theme
    <script src="vendor/global/global.min.js"></script>
    <script src="dashboard/js/quixnav-init.js"></script>
    <script src="dashboard/js/custom.min.js"></script>


    //Vectormap
    <script src="vendor/raphael/raphael.min.js"></script>
    <script src="vendor/morris/morris.min.js"></script>

    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/chart.js/Chart.bundle.min.js"></script>

    <script src="vendor/gaugeJS/dist/gauge.min.js"></script>

    //flot-chart js
    <script src="vendor/flot/jquery.flot.js"></script>
    <script src="vendor/flot/jquery.flot.resize.js"></script>

    //Owl Carousel
    <script src="vendor/owl-carousel/js/owl.carousel.min.js"></script>

    //Counter Up
    <script src="vendor/jqvmap/js/jquery.vmap.min.js"></script>
    <script src="vendor/jqvmap/js/jquery.vmap.usa.js"></script>
    <script src="vendor/jquery.counterup/jquery.counterup.min.js"></script>
-->

<script>
    (function($) {
        "use strict";



        // Morris bar chart
        Morris.Bar({
            element: 'morris-bar-chart',
            data: [{
                y: '2015',
                a: 0,
                b: 0
            }, {
                y: '2016',
                a: 0,
                b: 0
            }, {
                y: '2017',
                a: 0,
                b: 0
            }, {
                y: '2018',
                a: 0,
                b: 0
            }, {
                y: '2019',
                a: 0,
                b: 0
            }, {
                y: '2020',
                a: 0,
                b: 0
            }, {
                y: '2021',
                a: <?php echo $temp[0]['ACCEPTED_2021']; ?>,
                b: <?php echo $temp[0]['ISSUED_2021']; ?>
            }],
            xkey: 'y',
            ykeys: ['a', 'b'],
            labels: ['A', 'B'],
            barColors: ['#343957', '#5873FE'],
            hideHover: 'auto',
            gridLineColor: '#eef0f2',
            resize: true
        });


        $('#info-circle-card').circleProgress({
            value: <?php echo $temp[0]['ACCEPTED_CHART']; ?>,
            size: 100,
            fill: {
                gradient: ["#a389d5"]
            }
        });

        $('.testimonial-widget-one .owl-carousel').owlCarousel({
            singleItem: true,
            loop: true,
            autoplay: false,
            //        rtl: true,
            autoplayTimeout: 2500,
            autoplayHoverPause: true,
            margin: 10,
            nav: false,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 1
                }
            }
        });

        $('#vmap13').vectorMap({
            map: 'usa_en',
            backgroundColor: 'transparent',
            borderColor: 'rgb(88, 115, 254)',
            borderOpacity: 0.25,
            borderWidth: 1,
            color: 'rgb(88, 115, 254)',
            enableZoom: true,
            hoverColor: 'rgba(88, 115, 254)',
            hoverOpacity: null,
            normalizeFunction: 'linear',
            scaleColors: ['#b6d6ff', '#005ace'],
            selectedColor: 'rgba(88, 115, 254, 0.9)',
            selectedRegions: null,
            showTooltip: true,
            // onRegionClick: function(element, code, region) {
            //     var message = 'You clicked "' +
            //         region +
            //         '" which has the code: ' +
            //         code.toUpperCase();

            //     alert(message);
            // }
        });

        var nk = document.getElementById("sold-product");
        // nk.height = 50
        new Chart(nk, {
            type: 'pie',
            data: {
                defaultFontFamily: 'Poppins',
                datasets: [{
                    data: [45, 25, 20, 10],
                    borderWidth: 0,
                    backgroundColor: [
                        "rgba(89, 59, 219, .9)",
                        "rgba(89, 59, 219, .7)",
                        "rgba(89, 59, 219, .5)",
                        "rgba(89, 59, 219, .07)"
                    ],
                    hoverBackgroundColor: [
                        "rgba(89, 59, 219, .9)",
                        "rgba(89, 59, 219, .7)",
                        "rgba(89, 59, 219, .5)",
                        "rgba(89, 59, 219, .07)"
                    ]

                }],
                labels: [
                    "one",
                    "two",
                    "three",
                    "four"
                ]
            },
            options: {
                responsive: true,
                legend: false,
                maintainAspectRatio: false
            }
        });



    })(jQuery);

    (function($) {
        "use strict";

        var data = [],
            totalPoints = 300;

        function getRandomData() {

            if (data.length > 0)
                data = data.slice(1);

            // Do a random walk

            while (data.length < totalPoints) {

                var prev = data.length > 0 ? data[data.length - 1] : 50,
                    y = prev + Math.random() * 10 - 5;

                if (y < 0) {
                    y = 0;
                } else if (y > 100) {
                    y = 100;
                }

                data.push(y);
            }

            // Zip the generated y values with the x values

            var res = [];
            for (var i = 0; i < data.length; ++i) {
                res.push([i, data[i]])
            }

            return res;
        }

        // Set up the control widget

        var updateInterval = 30;
        $("#updateInterval").val(updateInterval).change(function() {
            var v = $(this).val();
            if (v && !isNaN(+v)) {
                updateInterval = +v;
                if (updateInterval < 1) {
                    updateInterval = 1;
                } else if (updateInterval > 3000) {
                    updateInterval = 3000;
                }
                $(this).val("" + updateInterval);
            }
        });

        var plot = $.plot("#cpu-load", [getRandomData()], {
            series: {
                shadowSize: 0 // Drawing is faster without shadows
            },
            yaxis: {
                min: 0,
                max: 100
            },
            xaxis: {
                show: false
            },
            colors: ["#007BFF"],
            grid: {
                color: "transparent",
                hoverable: true,
                borderWidth: 0,
                backgroundColor: 'transparent'
            },
            tooltip: true,
            tooltipOpts: {
                content: "Y: %y",
                defaultTheme: false
            }


        });

        function update() {

            plot.setData([getRandomData()]);

            // Since the axes don't change, we don't need to call plot.setupGrid()

            plot.draw();
            setTimeout(update, updateInterval);
        }

        update();


    })(jQuery);


    const wt = new PerfectScrollbar('.widget-todo');
    const wtl = new PerfectScrollbar('.widget-timeline');
</script>

</body>

</html>
