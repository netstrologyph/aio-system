<?php include("lib/conf.php"); ?>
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
<link rel="icon" type="image/png" sizes="32x32" href="./assets/img/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="./assets/img/favicon/favicon-16x16.png">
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
            <div class="pattern bottom bg-soft"></div>
        </section>





        <form action="?page=br__billing&action=checkout" method="POST">
        <section class="section section-sm mt-n9">
            <div class="container">
                <div class="row align-items-start justify-content-around">
                    <!--<form action="./checkout-completed.html" class="col-12">-->
                        <input type="hidden" name="id" value="<?php echo $_REQUEST["id"]; ?>">
                        <input type="hidden" name="currency" value="<?php echo $_REQUEST["currency"]; ?>">
                        <!-- About Form -->
                        <div class="card bg-soft border-light p-3 mb-4">
                            <div class="card-body p-4">
                                <h4 class="mb-4 mb-lg-5">About you</h4>
                                <?php if(isset($_REQUEST["submit"])) { if($_REQUEST["email"] <> $_REQUEST["email2"]) { ?>
                                <div class="alert alert-danger" role="alert">Confirmation email not matched!</div>  
                                <?php } } ?>
                                <div class="row">
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label h6" for="firstNameLabel">First Name <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user-alt"></i></span>
                                                </div>
                                                <input class="form-control" name="fname" id="firstNameLabel" placeholder="First Name" type="text" value="<?php echo $_REQUEST["fname"]; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label h6" for="firstNameLabel">Last Name <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user-alt"></i></span>
                                                </div>
                                                <input class="form-control" name="lname" id="firstNameLabel" placeholder="Last Name" value="<?php echo $_REQUEST["lname"]; ?>" type="text" required>
                                            </div>
                                        </div>
                                    </div>                                    
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label h6" for="EmailLabel">Email <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope-square"></i></span>
                                                </div>
                                                <input class="form-control" id="email" name="email" value="<?php echo $_REQUEST["email"]; ?>"  placeholder="Your Email" type="email" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label h6" for="ConfirmEmailLabel"> Confirm Email <span class="text-danger">*</span> <span class="small">(Just to ensure delivery)</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope-square"></i></span>
                                                </div>
                                                <input class="form-control" id="email2" name="email2" placeholder="Confirm email?" value="<?php echo $_REQUEST["email2"]; ?>" type="email" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label h6" for="EmailLabel">Phone <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input class="form-control" id="phone" name="phone" value="<?php echo $_REQUEST["phone"]; ?>"  placeholder="Your Phone" type="text">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label h6" for="ConfirmEmailLabel"> Address <span class="text-danger">*</span> </label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-address-card"></i></span>
                                                </div>
                                                <input class="form-control" id="address" name="address" placeholder="Confirm address?" value="<?php echo $_REQUEST["address"]; ?>" type="text">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-6">
                                        <button type="button" onclick="javascript: window.location='?page=br__billing&currency=<?php echo $_REQUEST["currency"]; ?>'; " class="btn btn-block btn-primary font-weight-bold">Go Back</button>
                                    </div>
                                    <div class="col-6 col-lg-6">
                                        <button type="submit" name="submit" class="btn btn-block btn-primary font-weight-bold">Next</button>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                    <!--</form>-->
                </div>
            </div>
        </section>
        </form>



<?php include("footer.1.2.php"); ?>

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