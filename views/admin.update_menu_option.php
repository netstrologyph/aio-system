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
    <form id="update_menu_option_form">
    <div class="row">
        <div class="col-12">
            <?php include("nav.1.2.php"); ?>
            <main class="content">
                <br clear="all" />
                <!-- ###################################################################### -->
                <!-- ####################### content ###################################### -->
                <!-- ###################################################################### -->

                <h3>General Settings</h3>
                <p>You can tweak how your <?php echo $nav3__caption; ?> prices are displayed here.</p>
                <div id="client-card">
                    
                        <?php
                        for ($x = 0; $x< count($temp); $x++)
                        {
                            $lead_accept_quote = $temp[$x]['lead_accept_quote'];
                            $attach_pdf = $temp[$x]['attach_pdf'];

                            $price_rounding = $temp[$x]['price_rounding'];
                            $price_uplifts_silver = $temp[$x]['price_uplifts_silver'];
                            $price_uplifts_gold = $temp[$x]['price_uplifts_gold'];

                            $menu_option1 = $temp[$x]['menu_option1'];
                            $menu_option2 = $temp[$x]['menu_option2'];
                            $menu_option3 = $temp[$x]['menu_option3'];

                            $vat_inclusive_exclusive = $temp[$x]['vat_inclusive_exclusive'];
                            $vat_registered = $temp[$x]['vat_registered'];

                            $default_currency = $temp[$x]['default_currency'];

                            $twilio_accountSid = $temp[$x]['twilio_accountSid'];
                            $twilio_apiKeySid = $temp[$x]['twilio_apiKeySid'];
                            $twilio_apiKeySecret = $temp[$x]['twilio_apiKeySecret'];
                            $twilio_identity = $temp[$x]['twilio_identity'];
                            $twilio_twimlAppSid = $temp[$x]['twilio_twimlAppSid'];
                            $twilio_callerId = $temp[$x]['twilio_callerId'];
                        }
                        ?>
                        <div class="row justify-content-start">
                            <div class="col-lg-8">
                                <!-- Change menu option card-->
                                <div class="card mb-4">
                                    <div class="card-header">Menu Names</div>
                                    <div class="card-body">

                                            <!-- Form Group (package1)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="menu_option1">Option 1 e.g. Bronze</label>
                                                <input class="form-control" id="menu_option1" name="menu_option1" type="text" value="<?php echo $menu_option1; ?>"  />
                                            </div>
                                            <!-- Form Group (package2)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="menu_option2">Option 2 e.g. Silver</label>
                                                <input class="form-control" id="menu_option2" name="menu_option2" type="text" value="<?php echo $menu_option2; ?>"  />
                                            </div>
                                            <!-- Form Group (package3)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="menu_option3">Option 3 e.g. Gold</label>
                                                <input class="form-control" id="menu_option3" name="menu_option3" type="text" value="<?php echo $menu_option3; ?>"  />
                                            </div>

                                    </div> 
                                </div>
                                <!-- Change price uplift card-->
                                <div class="card mb-4">
                                    <div class="card-header">Price Uplift</div>
                                    <div class="card-body">
                                        <p>We calculate prices of your <?php echo $menu_option1; ?> package and then add a percentage to that to arrive at your <?php echo $menu_option2; ?> and <?php echo $menu_option3; ?> prices.  You can set that percentage here. </p>

                                            <!-- Form Group (current password)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="price_uplifts_silver">% more than <?php echo $menu_option1; ?> that <?php echo $menu_option2; ?> should be?</label>
                                                <input class="form-control" id="price_uplifts_silver" name="price_uplifts_silver" type="text" value="<?php echo $price_uplifts_silver; ?>" placeholder="70" />
                                            </div>
                                            <!-- Form Group (new password)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="price_uplifts_gold">% more than <?php echo $menu_option1; ?> that <?php echo $menu_option3; ?> should be?</label>
                                                <input class="form-control" id="price_uplifts_gold" name="price_uplifts_gold" type="text" value="<?php echo $price_uplifts_gold; ?>" placeholder="120" />
                                            </div>


                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <!-- Price Rounding-->
                                <div class="card mb-4">
                                    <div class="card-header">Price Rounding</div>
                                    <div class="card-body">
                                        <p>We can end all of your prices with a 9. This makes them appear cheaper. Do you want us to do that? </p>



                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="price_rounding" name="price_rounding" value="1" <?php if($price_rounding) { echo "checked"; } ?>>
                                            <label class="custom-control-label" for="price_rounding"></label>
                                        </div>

                                    </div>
                                </div>
                                <!-- Accept Price-->
                                <div class="card mb-4">
                                    <div class="card-header">Accept Quotes</div>
                                    <div class="card-body">
                                        <p>Do you want to allow prospect to accept a price through the system without contacting you directly? </p>



                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="lead_accept_quote" name="lead_accept_quote" value="1" <?php if($lead_accept_quote) { echo "checked"; } ?>>
                                            <label class="custom-control-label" for="lead_accept_quote"></label>
                                        </div>


                                    </div>
                                </div>
                                <!-- Currency-->
                                <div class="card mb-4">
                                    <div class="card-header">Currency</div>
                                    <div class="card-body">
                                        <p>Which currency do you want to use? </p>


                                        <select id="default_currency" name="default_currency">
                                            <option value="USD" <?php if($default_currency == "USD") { echo "selected"; } ?>>USD</option>
                                            <option value="GBP" <?php if($default_currency == "GBP") { echo "selected"; } ?>>GBP</option>
                                        </select>


                                    </div>
                                </div>
                                <!-- VAT-->
                                <div class="card mb-4">
                                    <div class="card-header">VAT</div>
                                    <div class="card-body">
                                        <p>Are you VAT registered? </p>

                                        <div class="custom-control custom-switch">
                                            <input type="hidden" id="vat_registered_hid" name="vat_registered_hid" value="<?php echo $vat_registered; ?>">
                                            <input type="checkbox" class="custom-control-input" id="vat_registered" name="vat_registered" value="1" <?php if($vat_registered == "YES") { echo "checked"; } ?>>
                                            <label class="custom-control-label" for="vat_registered"></label>
                                        </div>


                                        <?php if($vat_registered == "YES") { ?>
                                        <div  id="vat_inclusive_exclusive_container" style="visibility: false;">
                                            <?php } else { ?>
                                            <div  id="vat_inclusive_exclusive_container">
                                                <?php } ?>
                                                <div>
                                                    <br><hr>
                                                    <p>Are your prices inclusive of VAT?</p>
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="vat_inclusive_exclusive" name="vat_inclusive_exclusive" value="1" <?php if($vat_inclusive_exclusive == "inclusive") { echo "checked"; } ?>>
                                                        <label class="custom-control-label" for="vat_inclusive_exclusive"></label>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                                
                    
                </div>


                <p>INTEGRATIONS</p>
                <div id="client-card">
               
                        <div class="row justify-content-start">
                            <div class="col-lg-12">
                                <!-- Change menu option card-->
                                <div class="card mb-4">
                                    <div class="card-header">Twilio</div>
                                    <br /><p>Call your leads directly from the CRM by adding your TWILIO API details so you can simply click on their phone number to call.</p>
                                    <div class="card-body">

                                            <!-- Form Group (package1)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="twilio_accountSid">Account SID</label>
                                                <input class="form-control" id="twilio_accountSid" name="twilio_accountSid" type="text" value="<?php echo $twilio_accountSid; ?>"  />
                                            </div>
                                            <!-- Form Group (package2)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="twilio_apiKeySid">API Key SID</label>
                                                <input class="form-control" id="twilio_apiKeySid" name="twilio_apiKeySid" type="text" value="<?php echo $twilio_apiKeySid; ?>"  />
                                            </div>
                                            <!-- Form Group (package3)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="twilio_apiKeySecret">API Key Secret</label>
                                                <input class="form-control" id="twilio_apiKeySecret" name="twilio_apiKeySecret" type="text" value="<?php echo $twilio_apiKeySecret; ?>"  />
                                            </div>
                                            <!-- Form Group (package3)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="twilio_identity">Identity</label>
                                                <input class="form-control" id="twilio_identity" name="twilio_identity" type="text" value="<?php echo $twilio_identity; ?>"  />
                                            </div>
                                            <!-- Form Group (package3)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="twilio_twimlAppSid">Twiml App SID</label>
                                                <input class="form-control" id="twilio_twimlAppSid" name="twilio_twimlAppSid" type="text" value="<?php echo $twilio_twimlAppSid; ?>"  />
                                            </div>
                                            <!-- Form Group (package3)-->
                                            <div class="mb-3">
                                                <label class="small mb-1" for="twilio_callerId">Caller ID or Number</label>
                                                <input class="form-control" id="twilio_callerId" name="twilio_callerId" type="text" value="<?php echo $twilio_callerId; ?>"  />
                                            </div>                                                                                        
                                    </div> 
                                </div>
                                
                            </div>
                </div>

                <div class="row">
                                    <div class="col-12">
                                        <div>
                                            <button id="br__submit" type="button" class="btn btn-primary"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save Changes</button>
                                            <br /><br /><?php include("common.processes_container.php"); ?>
                                        </div>
                                    </div>
                                </div>                
                <div class="row" id="next"></div>
                <!-- ###################################################################### -->
                <!-- ####################### end ########################################## -->
                <!-- ###################################################################### -->


                <?php include("footer.1.2.php"); ?>
            </main>
        </div>
    </div>
    </form>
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

<script type="text/javascript" src="views/assets/js/admin.js"></script>
<script type="text/javascript" src="views/assets/js/common.js"></script>
</body>

</html>