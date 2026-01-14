<?php include("lib/conf.php"); ?>
<?php
    $temp = $data['result_data']; 
    $rdata_product_set = $data['rdata_product_set']; 
?>
<?php include("views/subscribers/".$portal_setup__subscriber."/billing.services.logged.php"); ?>
<?php
die();

//#############################################################################//
//################################ data source ################################//
//#############################################################################//
?>

                           
                            <section class="section-header pb-7 pb-lg-11">
                                <div class="container">
                                    <div class="row justify-content-center mb-3">
                                        <div class="col-12 col-md-10 text-center">
                                            <?php if($_REQUEST['type']=="bp") { ?>
                                                <h1 class="display-2 mb-3">Our pricing plan made simple</h1>
                                                <p class="lead px-md-5">Buy your credits and stay in control of your spending with just 5 credit per use.</p>
                                            <?php } else { ?>
                                                <h1 class="display-2 mb-3">AI and Non-AI Powered Software and Solutions made AFFORDABLE</h1>
                                                <p class="lead px-md-5">Choose the software you want to purchase and click the CHECKOUT button (single product purchase only) and setup your credentials.</p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="row text-light">
                                        <?php for ($x = 0; $x< count($rdata_product_set); $x++) { ?>
                                        <div class="col-12 col-lg-4">
                                            <!-- Card -->
                                            <div class="card shadow-soft mb-5 mb-lg-6 px-2 bg-primary">
                                                <div class="card-header border-primary py-5 px-4">
                                                    <!-- Price -->
                                                    <div class="d-flex mb-3">
                                                        <span class="h5 mb-0"><?php echo $temp[0]['currency_sign']; ?></span>
                                                        <span class="price display-2 mb-0" data-annual="0" data-monthly="0"><?php echo $rdata_product_set[$x]['amount']; ?></span>
                                                        <span class="h6 font-weight-normal align-self-end"></span>
                                                    </div>
                                                    <h4 class="mb-3 text-light"><?php echo $rdata_product_set[$x]['name']; ?></h4>
                                                    <p class="font-weight-normal mb-0"><img src="uploads/products/<?php echo $rdata_product_set[$x]['image']; ?>" /></p>
                                                </div>
                                                <div class="card-body pt-5">
                                                    <?php echo $rdata_product_set[$x]['details']; ?>
                                                    <?php if($rdata_product_set[$x]['product_page_link'] <> "") { ?><br /><p><a href="<?php echo $rdata_product_set[$x]['product_page_link']; ?>" target="_blank">Read More</a></p><?php } ?>                                                    
                                                </div>
                                                <div class="card-footer px-4 pb-4">
                                                    <!-- Button -->
                                                    <a href="?page=br__billing&action=checkout&id=<?php echo $rdata_product_set[$x]['id']; ?>&currency=<?php echo $_REQUEST['currency']; ?>&mode=logged" target="_blank" class="btn btn-block btn-outline-gray animate-up-2 text-light">
                                                        Checkout <span class="icon icon-xs ml-3"><i class="fas fa-arrow-right"></i></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>

                            </section>