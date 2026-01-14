<?php include("lib/conf.php"); ?>
<?php 
	$temp = $data['result_data']; 

	$date_ = strtotime(date("Y-m-d"));
	$date_ = strtotime("+30 day", $date_);
	$date_auto = date('Y-m-d', $date_);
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

                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
                            <!-- ###################################################################### -->
                        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
                            <div class="d-block mb-4 mb-md-0">
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                                    <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                                        <li class="breadcrumb-item"><a href="?page=br__dashboard_page"><span class="fas fa-home"></span></a></li>
                                        <li class="breadcrumb-item"><a href="?page=br__dashboard_page"><?php echo $portal_setup__company_name; ?></a></li>
                                        <li class="breadcrumb-item"><a href="?page=br__quote_page&action=report"><?php echo $nav3__caption; ?></a></li>
                                        <li class="breadcrumb-item active" aria-current="page">New <?php echo $nav3__caption; ?></li>
                                    </ol>
                                </nav>
                                <h2 class="h4">New <?php echo $nav3__caption; ?></h2>
                                <p class="mb-0">Send this link to your customer to generate a <a href="<?php echo $_SESSION["portal_setup__site_url_setup"]."/?page=br__quote_page&action=register&cid=".$_SESSION["br__customer_id"]; ?>"><?php echo $_SESSION["portal_setup__site_url_setup"]."/?page=br__quote_page&action=register&cid=".$_SESSION["br__customer_id"]; ?></a> or do it using the admin below.</p>
                            </div>

                        </div>

	                        <?php if($data['result_validate']) { ?>
                        <div class="row">
                            <div class="col-12 col-xl-12">

							<form id="quote_form">
	                        	<input type="hidden" id="br__payment_reference" name="br__payment_reference" value="" />
	                            <input type="hidden" id="br__lead_id" name="br__lead_id" value="<?php echo @$_REQUEST["lid"]; ?>" />

                                <div class="row">

                                    <div class="col-xl-12">
                                        <!-- Account details card-->
                                        <div class="card mb-4">
                                            <div class="card-header">Contact Details</div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <table class="table table-hover">
                                                            <tr>
                                                                <td>&nbsp;
                                                                    <label>
                                                                        <input type="radio" value="1" class="form-check-input" id="br__existing_customer" name="br__customer" <?php if(isset($_REQUEST["lid"])) echo "checked"; ?> data-bs-toggle="modal" data-bs-target="#br__quote_search_modal">&nbsp;&nbsp;Existing Lead
                                                                    </label>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        <div id="br__quote_search_container_selected">
                                                            <?php if(isset($_REQUEST["lname"])) {?><h5><span class="badge bg-info">Selected Lead</span> <?php echo $_REQUEST["lname"]; ?></h5><?php } ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">

                                                        <table class="table table-hover">
                                                            <tr>
                                                                <td>
                                                                    <label>
                                                                        <input type="radio" value="2" class="form-check-input" id="br__add_new_customer" name="br__customer" <?php if(!isset($_REQUEST["lid"])) echo "checked"; ?>>&nbsp;&nbsp;New Lead
                                                                    </label>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div id="lead_form_container" <?php if(isset($_REQUEST["lid"])) { echo 'style="display:none;'; } ?>">
                                                <form>

                                                    <!-- Form Row-->
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (first name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__first_name">First name</label>
                                                            <input class="form-control" id="br__first_name" name="br__first_name" type="text"   />
                                                        </div>
                                                        <!-- Form Group (last name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__last_name">Last name</label>
                                                            <input class="form-control" id="br__last_name" name="br__last_name" type="text"   />
                                                        </div>
                                                    </div>
                                                    <!-- Form Group (username)-->
                                                    <div class="mb-3">
                                                        <label class="small mb-1" for="br__company">Company Name</label>
                                                        <input class="form-control" id="br__company" name="br__company" type="text"   />
                                                    </div>

                                                    <!-- Form Row        -->
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (address)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__address">Address</label>
                                                            <input class="form-control" id="br__address" name="br__address" type="text"   />
                                                        </div>
                                                        <!-- Form Group (city)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__city">City</label>
                                                            <input class="form-control" id="br__city" name="br__city" type="text"   />
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (county)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__state">County</label>
                                                            <select id="br__state" name="br__state" data-bs-toggle="tooltip" data-bs-placement="top" title="State" class="form-control">
                                                                <!--<option value="< ? p h p echo $temp[$x]['state']; ? >" selected>< ? p h p echo $temp[$x]['state']; ? ></option>-->
                                                                <?php include("state_list.php"); ?>
                                                            </select>
                                                        </div>
                                                        <!-- Form Group (postcode)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__postcode">Postcode</label>
                                                            <input class="form-control" id="br__postcode" name="br__postcode" type="text"   />
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (email address)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__email">Email Address</label>
                                                            <input class="form-control" id="br__email" name="br__email" type="email" placeholder="Enter your Email Address"  />
                                                        </div>
                                                        <!-- Form Group (phone)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__phone">Phone Number</label>
                                                            <input class="form-control" id="br__phone" name="br__phone" type="text" placeholder="Enter your phone number"  />
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>



                                    <div class="col-xl-12">
                                        <!-- Account details card-->
                                        <div class="card mb-4">
                                            <div class="card-header"><?php echo $nav3__caption; ?> Details</div>
                                            <div class="card-body">


                                                    <!-- Form Row-->
                                                    <div class="row gx-3 mb-3">
                                                        <!-- Form Group (first name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__description_of_work">Description</label>
                                                            <input id="br__description_of_work" name="br__description_of_work" type="text" class="form-control" placeholder="Enter description of work" data-bs-toggle="tooltip" data-bs-placement="top" title="Description of Work" />
                                                        </div>
                                                        <!-- Form Group (last name)-->
                                                        <div class="col-md-6">
                                                            <label class="small mb-1" for="br__expiry_date"><?php echo $nav3__caption; ?> Expiry Date</label>
                                                            <input type="date" class="form-control" placeholder="Date" id="br__expiry_date" name="br__expiry_date" value="<?php echo $date_auto; ?>"  data-bs-toggle="tooltip" data-bs-placement="top" title="Quote Expiry Date" >
                                                        </div>


                                                    </div>
                                                    <!-- Save changes button-->
                                                    <button id="br__submit" type="submit" class="btn btn-primary"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;start <?php echo $nav3__caption; ?></button>
                                                    <div id="loader_div"></div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>








									
									
									
									
									
									
									








	                                <div class="row">
	                                    <div class="col-md-12">   
											
											
	                                    </div>
									</div>




					
							</form>
                        </div>

	                        <?php } else { ?>
	                        <div class="alert alert-warning" role="alert">
	                        	<?php echo $nav5_sub2__caption; ?> or admin menu options is empty! 
	                            <button type="button" class="btn btn-warning" onClick="location.href='?page=br__questionnaire_category&action=report&v=p-model';">Add <?php echo $nav5_sub2__caption; ?></button>
	                            <!--<button type="button" class="btn btn-warning" onClick="location.href='?page=br__admin_questionnaire&action=report';">Add menu options</button>-->
							</div>
	                        <?php } ?>
	                        
	                        <?php include("common.processes_container.php"); ?>
	                        <div class="row" id="next"></div>   

                            <!-- ###################################################################### -->
                            <!-- ####################### end ########################################## -->
                            <!-- ###################################################################### -->
                  
                        <?php include("footer.1.2.php"); ?>



                    </main>
                </div>
            </div>
        </div>


	<form id="br__quote_search_form">
    <div class="modal fade" id="br__quote_search_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Search Lead</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
				<input name="br__search_keyword" id="br__search_keyword" class="form-control" placeholder="Search Lead" data-bs-toggle="tooltip" data-bs-placement="top" title="Search Lead"  />                
                <br clear="all" />
          		<div id="br__quote_search_container_loader">
                </div>                
          </div>
          <div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
				<button type="button"  class="btn btn-danger btn_red" onClick="javascript: quote_new__search(); "><i class="zmdi zmdi-search"></i>&nbsp;&nbsp;Search</button>
          </div>
        </div>
      </div>
    </div>
    </form> 
        
    <script type="text/javascript" src="views/assets/js/quote.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    
    
	<script>
		function select_lead(id, leadname)
		{
			var div = document.getElementById('br__quote_search_container_selected');
			div.innerHTML = '<h5><span class="badge bg-info">Selected Lead</span> '+leadname+'</h5>';
			document.getElementById("br__lead_id").value = id;
			document.getElementById("lead_id"+id).checked = true;
		}
	</script> 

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
