<?php include("lib/conf.php"); ?>
<?php
   $temp = $data['result_data']; 
   $description_of_work_ = $data['description_of_work']; 
   $counter = 1;
?>
<?php include("views/subscribers/".$portal_setup__subscriber."/quote.create.public.thankyou-page.php"); ?>
<?php
die();

//#############################################################################//
//################################ data source ################################//
//#############################################################################//
?>





                                <div class="row">

                                    <div class="col-xl-12">
                                        <!-- Account details card-->
                                        <div class="card mb-4">
                                            <div class="card-header"><?php echo $nav3__caption; ?></div>
                                            <div class="card-body">
                                                
                                                    <h1>Thank you completing the <?php echo $nav3__caption; ?>!</h1>
                                                    <p>An email has been sent to your email account for confirmation. Please check your email and click confirm.</p>

                                            </div>
                                        </div>
                                    </div>
                                </div>

