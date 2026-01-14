<!DOCTYPE html>
<html lang="en">
  <?php include("header.1.2.php"); ?>
  <body>
	<div class="body-content">
		<?php include("nav.1.2.php"); ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card-group mb-0">
                        <div class="card p-4">
                            <div class="card-body">
                                <h2>Reset Password</h2>
                                <p class="text-muted">Enter your new password.</p>
                                <div class="input-group mb-3">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input type="password" id="br__password" class="form-control" placeholder="New Password">
                                </div>
                                <div class="input-group mb-3">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input type="password" id="br__password2" class="form-control" placeholder="Retype New Password">
                                    <input type="hidden" id="br__email" value="<?php echo $_REQUEST["u"]; ?>" />
                                    <input type="hidden" id="br__scode" value="<?php echo $_REQUEST["scode"]; ?>" />
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="button" id="br__resetpass_form" class="btn btn-primary px-4">Reset</button>
                                        <br /><br />
                                        <?php include("common.processes_container.php"); ?>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="card text-white bg-primary py-5 d-md-down-none" style="width:44%">
                            <div class="card-body text-center">
                                <div>
                                    <img src="views/assets/img/lock.png" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



	</div>
	<?php include("footer.1.2.php"); ?>
    <script type="text/javascript" src="views/assets/js/customer.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    
  </body>
</html>

