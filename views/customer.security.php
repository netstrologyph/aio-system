<?php include("lib/conf.php"); ?>
<!DOCTYPE html>
<html lang="en">
  <?php include("header.1.2.php"); ?>
  <body>
	<div class="body-content">
		<?php include("nav.1.2.php"); ?>
		<section id="sec2-header">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<h2>Change Password</h2>

              <div id="client-card">
              <form role="form" method="post" action="?page=br__customer_page&action=br__customer_security" enctype="multipart/form-data" id="myform">
                <div class="form-group-login">

                  <label for="br__current_password" class="col-md-3 control-label form-label-ekela">Current password</label>
                  <input id="br__current_password" name="br__current_password" value="" type="password" class="form-control" placeholder="Current password" data-bs-toggle="tooltip" data-bs-placement="top" title="Current password" required />

                  <label for="br__new_password" class="col-md-3 control-label form-label-ekela">New password</label>
                  <input id="br__new_password" name="br__new_password" value="" type="password" class="form-control" placeholder="New password" data-bs-toggle="tooltip" data-bs-placement="top" title="New password" required />

                  <label for="br__confirm_pasword" class="col-md-3 control-label form-label-ekela">Confirm new password</label>
                  <input id="br__confirm_password" name="br__confirm_password" value="" type="password" class="form-control" placeholder="Confirm password" data-bs-toggle="tooltip" data-bs-placement="top" title="Confirm password" required />

								<button id="br__save" name="br__save" type="submit" class="btn btn-primary"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save Changes</button>

                <br clear="all" />
                <?php if($data["msg"] <> "") { ?>
                <div class="alert alert-<?php if($data["result"]) { echo "success"; } else { echo "danger"; } ?>" role="alert">
                  <?php echo $data["msg"]; ?>
                </div> 
                <?php } ?>
							</div>
						</form>
          </div>
                                                
					</div>
				</div>
			</div>
		</section>        
	</div>
	<?php include("footer.1.2.php"); ?>
    <script type="text/javascript" src="views/assets/js/customer.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>
    <script src="views/assets/js/strongpass.js"></script>
  </body>
</html>