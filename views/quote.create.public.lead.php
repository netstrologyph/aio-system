<?php include("lib/conf.php"); ?>
<?php
    $temp = $data['result_data']; 

    $date_ = strtotime(date("Y-m-d"));
    $date_ = strtotime("+30 day", $date_);
    $date_auto = date('Y-m-d', $date_);
?>
<?php include("views/subscribers/".$portal_setup__subscriber."/quote.create.public.lead.php"); ?>
<?php
die();

//#############################################################################//
//################################ data source ################################//
//#############################################################################//
?>


                            <form id="quote_form" method="POST" action="?page=br__quote_page&action=register-lead&cid=<?php echo $_REQUEST['cid']; ?>&group_id=<?php echo $_REQUEST['group_id']; ?>">
                                <div class="row">

                                    <div class="col-xl-12">
                                        <!-- Account details card-->
                                        <div class="card mb-4">
                                            <div class="card-header">Contact Details</div>
                                            <div class="card-body">
                                                
                                                    <?php if($_REQUEST["is_email_already_exit"]) { ?>
                                                        <h1>Email already exist!</h1>
                                                    <?php } ?>
                                                    <!-- Form Row-->
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (first name)-->
                                                        <div class="col-md-4">
                                                            <label class="small mb-1" for="br__first_name">First name</label>
                                                            <input class="form-control" id="br__first_name" name="br__first_name" type="text" placeholder="Enter your last name"   />
                                                        </div>
                                                        <!-- Form Group (last name)-->
                                                        <div class="col-md-4">
                                                            <label class="small mb-1" for="br__last_name">Last name</label>
                                                            <input class="form-control" id="br__last_name" name="br__last_name" type="text" placeholder="Enter your first name"   />
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="small mb-1" for="br__email">Email Address</label>
                                                            <input class="form-control" id="br__email" name="br__email" type="email" placeholder="Enter your Email Address"  />
                                                        </div>                                                        
                                                    </div>
                                                    <button id="br__submit" type="submit" name="save_lead" class="btn btn-primary"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Save & start <?php echo $nav3__caption; ?></button>
                                                    <br /><br /><br />
                                                    <p>You have been choosing <strong><?php echo $_SESSION["br__customer_selected_group_public"]; ?>. Click <a href="?page=br__quote_page&action=register&cid=<?php echo $_REQUEST["cid"]; ?>">here</a> to change the <?php echo $nav3__caption; ?>.</strong></p>
                                                    <p>There is now a hold on your spot for 40 minutes. Complete and submit your assessment. Verify your email and your registration will be complete and your spot saved.</p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                            </form>

