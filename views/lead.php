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
                                        <li class="breadcrumb-item"><a href="?page=br__dashboard_page">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="?page=br__lead_page&action=report">Leads</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Add Lead</li>
                                    </ol>
                                </nav>
                                <h2 class="h4">Add Lead</h2>
                                <p class="mb-0">Add a new lead to your account to enable you to send them a quote.</p>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-12 col-xl-12">
                                <div class="card card-body bg-white border-light shadow-sm mb-4">
                                    <h2 class="h5 mb-4">General information</h2>
                                    <form>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label for="first_name">First Name</label>
                                                    <input class="form-control" id="br__first_name" type="text" placeholder="Enter your leads first name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label for="last_name">Last Name</label>
                                                    <input class="form-control" id="br__last_name" type="text" placeholder="Also last name" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label for="email">Email</label>
                                                    <input class="form-control" id="br__email" type="email" placeholder="name@company.com" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label for="phone">Phone</label>
                                                    <input class="form-control" id="br__phone" type="number" placeholder="01234 567890" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row align-items-center">
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label for="birthday">Company Name</label>
                                                    <input type="text" class="form-control" id="br__company" data-toggle="date" placeholder="And the company name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label for="birthday">Group</label>
                                                    <select class="form-control select2-hidden-accessible" id="br__group" data-toggle="group" title="Group" data-live-search="true" data-live-search-placeholder="Country" data-select2-id="1" tabindex="-1" aria-hidden="true">
                                                            <option selected disabled>Select group</option>
                                                            <?php echo $data['group_options']; ?>
                                                    </select>                                                    
                                                </div>
                                            </div>
                                        </div>                                        
                                        <h2 class="h5 my-4">Adress</h2>
                                        <div class="row">
                                            <div class="col-sm-12 mb-6">
                                                <div class="form-group">
                                                    <label for="address">Address</label>
                                                    <input class="form-control" id="br__address" type="text" placeholder="Enter your leads address" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4 mb-3">
                                                <div class="form-group">
                                                    <label for="city">Town/City</label>
                                                    <input class="form-control" id="br__city" type="text" placeholder="City" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 mb-3">
                                                <div class="form-group">
                                                    <label for="county">County</label>
                                                        <select class="form-control select2-hidden-accessible" id="br__state" data-toggle="select" title="Country" data-live-search="true" data-live-search-placeholder="Country" data-select2-id="1" tabindex="-1" aria-hidden="true">
                                                            <option selected disabled>Select county</option>
                                                            <?php include("state_list.php"); ?>
                                                        </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label for="postcode">Post Code</label>
                                                    <input class="form-control" id="br__postcode" type="tel" placeholder="Post Code" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <button type="submit" id="br__submit" class="btn btn-primary">Save All</button>
                                            <br>
                                            <?php include("common.processes_container.php"); ?>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                        <?php include("footer.1.2.php"); ?>
                    </main>

                </div>
            </div>
        </div>

    <script type="text/javascript" src="views/assets/js/lead.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>  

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
