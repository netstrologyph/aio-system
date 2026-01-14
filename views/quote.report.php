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
                                        <li class="breadcrumb-item"><a href="?page=br__dashboard_page"><?php echo $portal_setup__company_name; ?></a></li>
                                        <li class="breadcrumb-item active" aria-current="page"><?php echo $nav5_sub2__caption; ?></li>
                                    </ol>
                                </nav>
                                <h2 class="h4"><?php echo $nav5_sub2__caption; ?></h2>
                                <p class="mb-0"><?php echo $nav5_sub2__caption; ?> that you have previously prepared.</p>
                            </div>
                            <div class="btn-toolbar mb-2 mb-md-0">
                                <a href="?page=br__quote_page" class="btn btn-sm btn-primary"><span class="fas fa-plus"></span> <span>Add New <?php echo $nav5_sub2__caption; ?></span></a>

                            </div>
                        </div>
                        <div class="row justify-content-start">
                            <div class="col-sm-12">
                                <ul class="nav justify-content-end">
                                    <li class="nav-item">
                                        <a class="nav-link <?php if($_REQUEST["status"] == "DRAFT") { ?>active"<?php } else { ?>" style="color:#2D2D2E" <?php } ?> href="?page=br__quote_page&action=report&status=DRAFT">Draft</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link <?php if($_REQUEST["status"] == "ISSUED") { ?>active"<?php } else { ?>" style="color:#2D2D2E" <?php } ?> href="?page=br__quote_page&action=report&status=ISSUED">Issued</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link <?php if($_REQUEST["status"] == "ACCEPTED") { ?>active"<?php } else { ?>" style="color:#2D2D2E" <?php } ?> href="?page=br__quote_page&action=report&status=ACCEPTED">Accepted</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link <?php if($_REQUEST["status"] == "REJECTED") { ?>active"<?php } else { ?>" style="color:#2D2D2E" <?php } ?> href="?page=br__quote_page&action=report&status=REJECTED">Rejected</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link <?php if($_REQUEST["status"] == "DELETED") { ?>active"<?php } else { ?>" style="color:#2D2D2E" <?php } ?> href="?page=br__quote_page&action=report&status=DELETED">Deleted</a>
                                    </li>                                    
                                    <li class="nav-item">
                                        <a class="nav-link <?php if($_REQUEST["status"] == "") { ?>active"<?php } else { ?>" style="color:#2D2D2E" <?php } ?> href="?page=br__quote_page&action=report">All</a>
                                    </li>
                                </ul>
                            </div>
                        </div>                        
                        




                        <?php echo $temp[0]['alert_status_expiring_today']; ?>
                        <?php echo $temp[0]['alert_status_expired']; ?>
                        <?php echo $temp[0]['alert_status_review']; ?>
                        <div class="card card-body border-light shadow-sm table-wrapper table-responsive pt-0">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th class="border-0">Date</th>
                                    <th class="border-0"><?php echo $nav5_sub6__caption; ?></th>
                                    <!--<th class="border-0">Last Updates</th>-->
                                    <th class="border-0"><?php echo $nav2__caption; ?> Name</th>
                                    <th class="border-0"><?php echo $nav3__caption; ?></th>
                                    <?php if($nav__report__expires) { ?><th class="border-0">Expiry Date</th><?php } ?>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr id="tr_id<?php echo $temp[$x]['id']; ?>" <?php if($temp[$x]['alert_warning'] <> "") { echo $temp[$x]['alert_warning']; } else { echo 'class="lead-invoice-list-content"'; } ?>>
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['date']; ?></p>
                                        </td>
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['question_content']; ?> <br /><i>(<?php echo $temp[$x]['event_date_time']; ?>)</i></p>
                                        </td>                                        
                                        <!--
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['date_updated']; ?></p>
                                        </td>
                                        -->
                                        <td class="col-md-2">
                                            <p><?php echo $temp[$x]['name']; ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['description_of_work']; ?></p>
                                        </td>
                                        <?php if($nav__report__expires) { ?>
                                        <td>
                                            <p><?php echo $temp[$x]['expiry_date']; ?></p>
                                        </td>
                                        <?php } ?>
                                        <td>
                                            <p><?php echo $temp[$x]['status']; ?></p>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn text-dark dropdown-toggle dropdown-toggle-split m-0 p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <span class="icon icon-sm">
                                                                <span class="fas fa-ellipsis-h icon-dark"></span>
                                                            </span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__quote_edit_modal" onClick="javascript: window.open('<?php echo $temp[$x]['link']; ?>', '_blank'); "><span class="fas fa-user-shield mr-2"></span> View/Edit</a>
                                                </div>
                                            </div>
                                            <?php if($_REQUEST["status"] <> "DELETED") { ?>
                                            <a href="#" class="text-danger ml-2" title="Delete" data-bs-toggle="modal" data-bs-target="#br__lead_delete_modal" onClick="javascript: br__quote_delete_form(<?php echo $temp[$x]['id']; ?>,'<?php echo $temp[$x]['description_of_work']; ?>'); "><span class="fas fa-times-circle"></span></a>
                                            <?php } ?>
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
                    <?php if(count($temp) == 0) { ?>
                        <div class="alert alert-warning" role="alert"><i class="zmdi zmdi-block"></i>&nbsp;&nbsp;No result found.</div>
                        <br /><br /><?php } ?>
                    <?php if(count($temp) > 0) { ?>
                </div>

                <?php include("common.processes_container.php"); ?>
                <?php } ?>



    <form id="br__lead_delete_form">
    <div class="modal fade" id="br__lead_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div id="br__lead_delete_container">
                            </div>
                            <div id="br__lead_delete_container_loader"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                            <button type="button" class="btn btn-danger btn_red" data-bs-dismiss="modal" onClick="javascript: br__quote_delete_form_confirmed(); "><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete</button>
                        </div>
        </div>
      </div>
    </div

        
 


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

<script type="text/javascript" src="views/assets/js/quote.js"></script>
<script type="text/javascript" src="views/assets/js/common.js"></script>  

</body>

</html>
