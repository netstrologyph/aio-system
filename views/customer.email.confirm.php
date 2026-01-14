<!DOCTYPE html>
<html lang="en">
  <?php include("header.1.1.php"); ?>
  <body>
	<div class="body-content">
		<?php include("nav.1.1.php"); ?>
		<section id="sec2-header">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<h2>Account email confirmation</h2>

						<?php if($data['result']) { ?>
                        <div class="alert alert-success" role="alert">
                          <?php echo $data['msg']; ?>
                        </div>
                        <?php } else { ?>
                        <div class="alert alert-danger" role="alert">
                          <?php echo $data['msg']; ?>
                        </div>
                        <?php } ?>
                                                
					</div>
				</div>
			</div>
		</section>        
	</div>
	<?php include("footer.1.2.php"); ?>
  </body>
</html>