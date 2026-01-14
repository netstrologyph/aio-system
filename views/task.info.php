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

        <div class="container-fluid bg-soft" <?php if($temp[0]['background'] <> "") { ?>style="background-image: <?php echo $temp[0]['background']; ?>"<?php } ?>>
            <div class="row">
                <div class="col-12">
                    <?php include("nav.1.2.php"); ?>
                    <main class="content">
                        <div class="row">


                                <!-- ###################################################################### -->
                                <!-- ####################### content ###################################### -->
                                <!-- ###################################################################### -->
                                <div class="container bootstrap snippets bootdeys">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="panel panel-default invoice" id="invoice">
                                                <div class="panel-body">


                                                    <div class="row">
                                                        <div class="col-lg-12 top-right">
                                                            <h3 class="marginright"><p>&nbsp;</p>Task</h3>
                                                        </div>

                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <h5><span class="badge bg-<?php $def = "secondary"; if($temp[0]['status'] == 'ISSUED') { $def = "warning"; } if($temp[0]['status'] == 'REJECTED') { $def = "danger"; } if($temp[0]['status'] == 'ACCEPTED' || $temp[0]['status'] == 'COMPLETED') { $def = "success"; } echo $def; ?>"><?php echo $temp[0]['status']; ?></span>&nbsp;&nbsp;
                                                                        <?php if($temp[0]['status'] <> 'ACCEPTED') { ?>
                                                                            <a href="?page=br__lead_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ACCEPTED">Accept</a> |
                                                                        <?php } ?>
                                                                        <?php if($temp[0]['status'] <> 'REJECTED') { ?>
                                                                            <a href="?page=br__lead_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=REJECTED">Reject</a> | 
                                                                        <?php } ?>    
                                                                        <?php if($temp[0]['status'] <> 'COMPLETED') { ?>    
                                                                            <a href="?page=br__lead_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=COMPLETED">Mark as Completed</a> | 
                                                                        <?php } ?>     
                                                                        <?php if($temp[0]['status'] <> 'ISSUED') { ?>    
                                                                            <a href="?page=br__lead_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ISSUED">Mark as Issued</a> | 
                                                                        <?php } ?>    
                                                                        <?php if($_REQUEST["status"] <> 'edit') { ?> 
                                                                        <a href="?page=br__lead_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=edit">Edit</a>
                                                                        <?php } ?>    
                                                                    </h5>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">

                                                        <div class="col-lg-8 from">
                                                            <div class="row table-row">
                                                                <table class="table table-striped" style="width: 100%;">
                                                                    <tbody>
                                                                    <tr class="last-row">
                                                                        <td class="col-md-2"><strong>Lead:</strong> </td>
                                                                        <td class="text-left">
                                                                            <?php echo $temp[0]['name']; ?>
                                                                        </td>
                                                                    </tr>
                                                                    <form action="?page=br__lead_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=edit" method="post">
                                                                    <tr class="last-row">
                                                                        <td class="col-md-2"><strong>Description:</strong> </td>
                                                                        <td class="text-left">
                                                                            <?php if($_REQUEST["status"] == 'edit') { ?>
                                                                                <input type="" name="description_" class="form-control" data-bs-toggle="tooltip" placeholder="Enter description" data-bs-placement="top" value="<?php echo $temp[0]['description']; ?>" />
                                                                            <?php } else { ?>
                                                                                <?php echo $temp[0]['description']; ?>
                                                                            <?php } ?>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="last-row">
                                                                        <td class="col-md-2"><strong>Remarks:</strong> </td>
                                                                        <td class="text-left">
                                                                            <?php if($_REQUEST["status"] == 'edit') { ?>
                                                                                <input type="" name="remarks_" class="form-control" data-bs-toggle="tooltip" placeholder="Enter remarks" data-bs-placement="top" value="<?php echo $temp[0]['remarks']; ?>" />
                                                                            <?php } else { ?>
                                                                                <?php echo $temp[0]['remarks']; ?>
                                                                            <?php } ?>
                                                                        </td>
                                                                    </tr>   
                                                                    <?php if($_REQUEST["status"] == 'edit') { ?>
                                                                    <tr class="last-row">
                                                                        <td class="col-md-2"></td>
                                                                        <td class="text-left">
                                                                            <button id="save_task_details" name="save_task_details" type="submit" class="btn btn-primary" onclick="javascript: br__lead_task_edit_save_form(<?php echo $_REQUEST["id"]; ?>, <?php echo $task_id; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save Changes</button>
                                                                            <?php if(isset($_REQUEST["save_task_details"])) { ?>
                                                                                <br /><br />
                                                                                <div class="alert alert-success" role="alert" style="width:100%">
                                                                                    Sucessfully Saved!
                                                                                </div>
                                                                            <?php } ?>
                                                                        </td>
                                                                    </tr>  
                                                                    <?php } ?>
                                                                    </form>
                                                                    </tbody>
                                                                </table>
                                                                
                                                            </div>                                                            
                                                        </div>

                                                        <div class="col-lg-4 text-right payment-details">
                                                            <p class="lead marginbottom payment-info"><b>Task Details</b></p>
                                                            <?php if($temp[0]['date_created'] != "") { ?>
                                                                <p><strong>Date:</strong> <?php echo $temp[0]['date_created']."<br>"; ?></p>
                                                            <?php } ?>
                                                            <?php if($temp[0]['expiry_date'] != "") { ?>
                                                                <p><strong>Expiry:</strong> <?php echo $temp[0]['expiry_date']."<br>"; ?></p>
                                                            <?php } ?>
                                                            <?php if($temp[0]['date_updated'] != "") { ?>
                                                                <p><strong>Updated:</strong> <?php echo $temp[0]['date_updated']."<br>"; ?></p>  
                                                            <?php } ?>
                                                            <?php if($temp[0]['status'] == 'COMPLETED' && $temp[0]['date_completed'] <> "") { ?>
                                                                <p><strong>Completed:</strong> <?php echo $temp[0]['date_completed']."<br>"; ?></p>
                                                            <?php } ?>            
                                                        </div>

                                                    </div>


                                                    <div class="row">

                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <form class="form-group-login">
                                        <h5>Manage Task</h5>
                                        <div class="accordion" id="accordionExample">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingThree">
                                                        <button onClick="javascript: lead_task_view__show_comments(<?php echo $_REQUEST["id"]; ?>); " class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                            Task Comments
                                                        </button>
                                                    </h2>
                                                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                                    <div class="accordion-body">
                                                        <div id="quote_view__show_comments_container"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br clear="all" />
                                        <div class="row justify-content-start">
                                            <div class="col-md-3 col-lg-3 col-sm-12">
                                                <button type="button" class="btn btn-small btn-blue" data-bs-toggle="modal" data-bs-target="#br__comment_modal"><i class="zmdi zmdi-comment-alt"></i>&nbsp;&nbsp; Comment</button>
                                            </div>
                                        </div>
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

    <script type="text/javascript" src="views/assets/js/lead.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    
    <form id="br__add_comment_form">
    <div class="modal fade" id="br__comment_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="task_id" name="task_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Add Comment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div class="form-floating mb-3">
                    <input type="text" name="br__add_comment" id="br__add_comment" class="form-control" value="" />
                    <label for="floatingInput">Enter your comment</label>
                </div>  
                <?php include("common.processes_container.php"); ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" id="br__add_comment_save" class="btn btn-primary btn-blue_"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save changes</button>
          </div>
        </div>
      </div>
    </div>
    </form>

    <div class="modal fade" id="br__accept_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Accept Task</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <p>Select Price Option:</p>
                <select class="form-control" id="br__option_type" name="br__discount_type" onChange="javascript: quote_view__discount_select(this.value); ">
                   <option value="1"><?php echo $temp[0]['menu_option1']; ?></option>
                   <option value="2"><?php echo $temp[0]['menu_option2']; ?></option>
                   <option value="3"><?php echo $temp[0]['menu_option3']; ?></option>
                </select>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" onclick="javascript: window.location='?page=br__quote_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ACCEPTED&payment_option_type='+document.getElementById('br__option_type').value; " id="br__update_quote_price" class="btn btn-primary btn-blue_"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save changes</button>
          </div>
        </div>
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