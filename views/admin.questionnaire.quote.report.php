<?php include("lib/conf.php"); ?>
<?php 
	$temp = $data['result_data']; 
	$description_of_work_ = $data['description_of_work']; 
	$counter = 1;
?>
<!DOCTYPE html>
<html lang="en">
  <?php include("header.1.2.php"); ?>
  <body>
	<div class="body-content settings settings-updatemenuoption">
		<?php include("nav.1.1.php"); ?>
        <section id="sec2-header">
           <div class="container">
              <div class="row">
                 <div class="col-md-12">
                    <h3>ADMIN</h3>
                    <p>Menu Optioons</p>
                    <form id="questionnaire_lead_answer_form" class="form-group-login">
                       <div class="accordion" id="accordionExample">
                          <input type="hidden" id="br__type4" name="br__type4" value="Checkboxes">
                          <div class="row justify-content-start">
                             <div class="col-12">
                             	<?php for ($x = 0; $x< count($temp); $x++) { ?>
                                <div class="accordion-item" id="questonnaire_container<?php echo $temp[$x]['id']; ?>">
                                   <h2 class="accordion-header" id="heading<?php echo $counter; ?>">
                                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $counter; ?>" aria-expanded="true" aria-controls="collapseOne">
                                      	<?php echo $temp[$x]['question_content']; ?>
									  </button>
                                   </h2>
                                   <div id="collapse<?php echo $counter; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $counter; ?>" data-bs-parent="#accordionExample" style="">
                                      <div class="accordion-body">
										<p><?php echo $temp[$x]['ans']; ?></p>
                                      </div>
                                   </div>
                                </div>
                                <?php $counter++; } ?>
								<?php include("common.processes_container.php"); ?>
                                <div class="row" id="next"></div>                                
                             </div>
                          </div>
                       </div>
                       <br clear="all">
                       <div class="row justify-content-start">
                          <div class="col-6">
							<div id="br__result_status"></div>
                          </div>
                          <div class="col-6">
                             <div class="form-floating mb-3">
                                <div class="accordion" id="accordionExample">
                                   <p align="right">
                                        <!--<button type="button" class="btn btn-primary" onClick="javascript: window.location=''; ">Reset</button>-->
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="br__save_answers" onClick="javascript: questionnaire_lead_answer(<?php echo $_REQUEST["quote_id"]; ?>, <?php echo $_REQUEST["customer_id"]; ?>); ">Next</button>
                                   </p>
                                </div>
                             </div>
                          </div>
                       </div>
                    </form>
                 </div>
              </div>
           </div>
        </section>		
	</div>
	<?php include("footer.1.1.php"); ?>
    <script type="text/javascript" src="views/assets/js/admin.questionnaire.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    
  </body>
</html>
