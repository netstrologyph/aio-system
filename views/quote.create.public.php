<?php include("lib/conf.php"); ?>
<?php
    $temp = $data['result_data']; 
?>
<?php include("views/subscribers/".$portal_setup__subscriber."/quote.create.public.php"); ?>
<?php
die();

//#############################################################################//
//################################ data source ################################//
//#############################################################################//
?>



                    <?php for ($x = 0; $x< count($temp); $x++) { ?>
                    <div class="col-12 col-lg-4">
                        <!-- Card -->
                        <div class="card shadow-soft mb-5 mb-lg-6 px-2">
                            <div class="card-header border-light py-5 px-4">
                                <!-- Price -->
                                <div class="d-flex mb-3">
                                    <span class="h5 mb-0"><?php if($temp[$x]['available'] > 0) { ?>Available<?php } else { ?>Full<?php } ?></span>
                                    <span class="price display-2 mb-0" data-annual="0" data-monthly="0"><?php if($temp[$x]['available'] > 0) { ?><?php echo $temp[$x]['available']; ?><?php } else { ?>0<?php } ?></span>
                                    <span class="h6 font-weight-normal align-self-end"></span>
                                </div>
                                <h4 class="mb-3 text-black"><?php echo $temp[$x]['question_content']; ?></h4>
                                <p class="font-weight-normal mb-0"><?php echo $temp[$x]['event_date_time']; ?></p>
                            </div>
                            <div class="card-footer px-4 pb-4">
                                <?php if($temp[$x]['available'] > 0) { ?>
                                <!-- Button -->
                                <a href="?page=br__quote_page&action=register-lead&cid=<?php echo $_REQUEST["cid"]; ?>&group_id=<?php echo $temp[$x]['id']; ?>&new=yes" class="btn btn-block btn-outline-gray animate-up-2">
                                    Book Now <span class="icon icon-xs ml-3"><i class="fas fa-arrow-right"></i></span>
                                </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>





                
                            <?php if($_REQUEST["sub_action"] == "success") { ?>
                                <h1>Submitted Sucessfully!</h1>
                            <?php } else { ?>
                            <form id="quote_form" method="POST" action="?page=br__quote_page&action=register-lead2&cid=<?php echo $_REQUEST['cid']; ?>">
                                <div class="row">

                                    <div class="col-xl-12">
                                        <!-- Account details card-->
                                        <div class="card mb-4">
                                            <div class="card-header">None of those groups work for me. Here are day and times that do.</div>
                                            <div class="card-body">
                                                
                                                    <?php if($_REQUEST["sub_action"] == "exist") { ?>
                                                        <h1>Email already exist!</h1>
                                                    <?php } ?>
                                                    <!-- Form Row-->
                                                    <div class="row gx-3 mb-3">
                                                        <div class="col-md-12"><strong>Start with your basic info.</strong></div><br /><br />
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
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (first name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__first_choice">First Choice (day/time)</label>
                                                            <input class="form-control" id="br__first_choice" name="br__first_choice" type="datetime-local" placeholder="Enter your first choice"   />
                                                        </div>
                                                        <!-- Form Group (last name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__second_choice">Second Choice (day/time)</label>
                                                            <input class="form-control" id="br__second_choice" name="br__second_choice" type="datetime-local" placeholder="Enter your second choice"   />
                                                        </div>
                                                    </div>                                                    
                                                    <button id="br__submit" type="submit" name="save_lead" class="btn btn-primary"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Submit</button>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                            </form>
                            <?php } ?>
