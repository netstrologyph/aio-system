<?php include("lib/conf.php"); ?>
<?php
    $temp = $data['result_data']; 
    $rdata_product_set = $data['rdata_product_set']; 
    $rdata_user_set = $data['rdata_user_set']; 
?>
<!--

=========================================================
* Rocket - Startup Bootstrap Template
=========================================================

* Product Page: https://themesberg.com/product/bootstrap-themes/rocket-saas-bootstrap-template
* Copyright 2020 Themesberg (https://www.themesberg.com)
* License (https://themesberg.com/licensing)

* Coded by https://themesberg.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

-->
<!DOCTYPE html>
<html lang="en">

<head> 
    <!-- Primary Meta Tags -->
<title>Checkout</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="title" content="Rocket - Bootstrap SaaS Dashboard Template">
<meta name="author" content="Themesberg">
<meta name="description" content="Rocket is a premium SaaS Bootstrap 4 Dashboard template featuring over 27 presentational and technical pages including pricing, support, team, careers and many more.">
<meta name="keywords" content="bootstrap, bootstrap template, saas website template, saas bootstrap template, saas bootstrap 4 template, saas bootstrap theme, saas bootstrap 4 theme, dashboard, saas dashboard, themesberg" />
<link rel="canonical" href="https://themesberg.com/product/bootstrap-themes/rocket-saas-bootstrap-template">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="https://demo.themesberg.com/rocket">
<meta property="og:title" content="Rocket - Bootstrap SaaS Dashboard Template">
<meta property="og:description" content="Rocket is a premium SaaS Bootstrap 4 Dashboard template featuring over 27 presentational and technical pages including pricing, support, team, careers and many more.">
<meta property="og:image" content="https://themesberg.s3.us-east-2.amazonaws.com/public/products/rocket/rocket-preview.jpg">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="https://demo.themesberg.com/rocket">
<meta property="twitter:title" content="Rocket - Bootstrap SaaS Dashboard Template">
<meta property="twitter:description" content="Rocket is a premium SaaS Bootstrap 4 Dashboard template featuring over 27 presentational and technical pages including pricing, support, team, careers and many more.">
<meta property="twitter:image" content="https://themesberg.s3.us-east-2.amazonaws.com/public/products/rocket/rocket-preview.jpg">

<!-- Favicon -->
<link rel="apple-touch-icon" sizes="120x120" href="./assets/img/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="img/favicon.png">
<link rel="icon" type="image/png" sizes="16x16" href="img/favicon.png">
<link rel="manifest" href="./assets/img/favicon/site.webmanifest">
<link rel="mask-icon" href="./assets/img/favicon/safari-pinned-tab.svg" color="#ffffff">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="theme-color" content="#ffffff">

<!-- Fontawesome -->
<link type="text/css" href="./vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">

<!-- Prism -->
<link type="text/css" href="./vendor/prismjs/themes/prism.css" rel="stylesheet">

<!-- VectorMap -->
<link rel="stylesheet" href="./vendor/jqvmap/dist/jqvmap.min.css">

<!-- Rocket CSS -->
<link type="text/css" href="./css/rocket.css" rel="stylesheet">

<!-- NOTICE: You can use the _analytics.html partial to include production code specific code & trackers -->

</head>

<body>
     <header class="header-global">
    <nav id="navbar-main" class="navbar navbar-main navbar-expand-lg navbar-dark navbar-theme-primary headroom py-lg-2 px-lg-6">
        <div class="container">
            <a class="navbar-brand @@logo_classes" href="./index.html">
                <div class="d-flex align-items-center">
                    <img class="navbar-brand-dark rotate-logo" src="views/assets/img/logo.png" alt="Logo light">
                    <img class="navbar-brand-light rotate-logo" src="views/assets/img/logo.png" alt="Logo dark">
                </div>
            </a>
            <!--
            <div class="navbar-collapse collapse" id="navbar_global">
                <div class="navbar-collapse-header">
                    <div class="row">
                        <div class="col-6 collapse-brand">
                            <a class="d-flex align-items-center" href="./index.html">
                                <img src="views/assets/img/logo.png" alt="Logo dark">
                            </a>
                        </div>
                        <div class="col-6 collapse-close">
                            <a href="#navbar_global" class="fas fa-times" data-toggle="collapse"
                                data-target="#navbar_global" aria-controls="navbar_global" aria-expanded="false"
                                aria-label="Toggle navigation"></a>
                        </div>
                    </div>
                </div>
            </div>
            -->
            <div class="d-lg-block"><!--<div class="d-none d-lg-block">-->
                <a href="https://southriderz.com" target="_blank" class="btn btn-secondary btn-pricing-plan animate-up-2 mr-3">Home</a>
                <a href="?page=br__login" target="_blank" class="btn btn-outline-white btn-docs animate-up-2"><i class="far fa-user"></i> Login</a>
            </div>
            <!--
            <div class="d-flex d-lg-none align-items-center ml-auto">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar_global"
                    aria-controls="navbar_global" aria-expanded="false" aria-label="Toggle navigation"><span
                        class="navbar-toggler-icon"></span></button>
            </div>
            -->
        </div>
    </nav>
</header>
    <main>

        <div class="preloader bg-soft flex-column justify-content-center align-items-center">
    <img class="loader-element" src="./assets/img/brand/dark.svg" height="50" alt="Rocket logo">
</div>

        <!-- Hero -->
        <section class="section-header bg-primary text-white pb-7 pb-lg-11">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 text-center">
                        <h1 class="display-2 mb-4">Checkout</h1>
                    </div>
                </div>
            </div>
            <div class="pattern bottom"></div>
        </section>



        <form autocomplete="off" action="checkout-charge.php?id=<?php echo $_REQUEST["id"]; ?>&currency=<?php echo $_REQUEST["currency"]; ?>&order_number=<?php echo $_REQUEST["order_number"]; ?>" method="POST">
        <input type="hidden" name="c_name" value="<?php echo $rdata_user_set[0]['first_name']." ".$rdata_user_set[0]['last_name']; ?>" />
        <input type="hidden" name="address" value="<?php echo $rdata_user_set[0]['address']; ?>" />
        <input type="hidden" id="ph" name="phone" value="<?php echo $rdata_user_set[0]['phone']; ?>" />
        <input type="hidden"  name="product_name" value="<?php echo $rdata_product_set[0]['name']; ?>" />
        <input type="hidden"  name="price" value="<?php echo $rdata_product_set[0]['amount']; ?>" />
        <input type="hidden" name="amount" value="<?php echo $rdata_product_set[0]['amount']; ?>" >

  
        <section class="section bg-soft section-lg pt-8">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-md-8 text-center">
          <span class="icon icon-shape icon-shape-success rounded-circle mb-4">
            <span class="fas fa-check"></span>
          </span>
          <h1 class="mb-4">Your order is completed!</h1>
          <p class="lead mb-5 px-sm-5">Thank you for your order! Your order is being processed. You will receive an email confirmation when your order is completed. Your generated login account has been sent to your email and check both inbox or spam box. Thank you!</p>
        </div>
      </div>
    </div>

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div class="card shadow-soft border-light p-4 p-md-5 position-relative">
                            <div class="mb-6 d-flex align-items-center justify-content-center">
                                <h2 class="h1 mb-0">Customer Details</h2>
                            </div>               
                            <div class="row justify-content-between mb-4 mb-md-5">
                                <div class="col-sm col-lg-6">
                                    <dl class="row text-sm-right">
                                        <dt class="col-6"><strong>Name:</strong></dt><dd class="col-6"><?php echo $rdata_user_set[0]['first_name']." ".$rdata_user_set[0]['last_name']; ?></dd>
                                        <dt class="col-6"><strong>Address:</strong></dt><dd class="col-6"><?php echo $rdata_user_set[0]['address']; ?></dd>
                                        <dt class="col-6"><strong>Email:</strong></dt><dd class="col-6"><?php echo $rdata_user_set[0]['email']; ?></dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="mb-6 d-flex align-items-center justify-content-center">
                                <h2 class="h1 mb-0">Order Details</h2>
                            </div>
                            <div class="row justify-content-between mb-4 mb-md-5">
                                <div class="col-sm col-lg-6">
                                    <dl class="row text-sm-right">
                                        <dt class="col-6"><strong>Order No.</strong>
                                        </dt>
                                        <dd class="col-6"><?php echo $_REQUEST['order_number']; ?></dd>
                                        <dt class="col-6"><strong>Date:</strong>
                                        </dt>
                                        <dd class="col-6"><?php echo(date("Y-m-d",time())); ?></dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead class="bg-light border-top">
                                                <tr>
                                                    <th scope="row" class="border-0 text-left">
                                                        Item
                                                    </th>
                                                    <th scope="row" class="border-0">
                                                        Description
                                                    </th>
                                                    <th scope="row" class="border-0">
                                                        Price
                                                    </th> 
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th scope="row" class="text-left font-weight-bold h6">
                                                        <?php echo $rdata_product_set[0]['name']; ?>
                                                    </th>
                                                    <td>
                                                        <?php echo $rdata_product_set[0]['sub_name']; ?>
                                                    </td>
                                                    <td>
                                                       <?php echo $temp[0]['currency_sign']; ?> <?php echo $rdata_product_set[0]['amount']; ?>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-flex justify-content-end text-right mb-4 py-4 border-bottom">
                                        <div class="mt-4">
                                            <table class="table table-clear">
                                                <tbody>
                                                    <tr>
                                                        <td class="left">
                                                            <strong>Subtotal</strong>
                                                        </td>
                                                        <td class="right"><?php echo $temp[0]['currency_sign']; ?> <?php echo $rdata_product_set[0]['amount']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="left">
                                                            <strong>Total</strong>
                                                        </td>
                                                        <td class="right">
                                                            <strong><?php echo $temp[0]['currency_sign']; ?> <?php echo $rdata_product_set[0]['amount']; ?></strong>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>


                                            <?php if($portal_setup__payment_method) { ?>
                                            <script
                                            src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                                            data-key="pk_live_51P7MCkANJCCzRXrrlHNJk3bNDpPx8SMCe2oCJVnlxkndEdYimpcLyGWYDdej74otDvIv1dT2EM19lZwdymzSHsUm00AABHrGyh"
                                            data-amount="<?php echo str_replace(",","", $rdata_product_set[0]['amount']) * 100?>"
                                            data-name="<?php echo $rdata_product_set[0]['name']; ?> [#<?php echo $_REQUEST["order_number"]; ?>]"
                                            data-description="<?php echo $rdata_product_set[0]['sub_name']; ?>"
                                            data-image="<?php echo $rdata_product_set[0]['image']; ?>"
                                            data-currency="USD"
                                            data-locale="auto">

                                            function goback(){
                                                window.history.go(-1);
                                            }

                                            $('#ph').on('keypress',function(){
                                                 var text = $(this).val().length;
                                                 if(text > 9){
                                                      return false;
                                                 }else{
                                                    $('#ph').text($(this).val());
                                                 }
                                                 
                                            });                
                                            </script>   
                                            <?php } ?>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </section>
        </form>


        <?php include("views/footer.public.php"); ?>

    </main>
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