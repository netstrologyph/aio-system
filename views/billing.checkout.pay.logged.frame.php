<?php include("lib/conf.php"); ?>
<?php
    $temp = $data['result_data']; 
    $rdata_product_set = $data['rdata_product_set']; 
    $rdata_user_set = $data['rdata_user_set']; 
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
                    <?php include("nav.1.2.php"); ?>
                    <main class="content">
                        <div class="col-md-12">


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


                                                                <script
                                                                src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                                                                data-key="pk_test_51KYdD7Kz307ekzaZpnQiWaiu2PfaLwfGyEk2aaqxNZu4Mbn0BzHBUDrKLtqTCJHEzQ4nNpgpEnpbO16Bl4cnRaHz00bcdIYmBT"
                                                                data-amount="<?php echo str_replace(",","", $rdata_product_set[0]['amount']) * 100?>"
                                                                data-name="<?php echo $rdata_product_set[0]['name']; ?> [#<?php echo $_REQUEST["order_number"]; ?>]"
                                                                data-description="<?php echo $rdata_product_set[0]['sub_name']; ?>"
                                                                data-image="<?php echo $rdata_product_set[0]['image']; ?>"
                                                                data-currency="GBP"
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

                        </div>
                        <?php include("common.processes_container.php"); ?>
                        <?php include("footer.1.2.php"); ?>
                    </main>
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

<script type="text/javascript" src="views/assets/js/common.js"></script>  

</body>

</html>
