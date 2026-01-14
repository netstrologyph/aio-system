<?php include("lib/conf.php"); ?>
<?php
   $temp = $data['result_data']; 
   $description_of_work_ = $data['description_of_work']; 
   $counter = 1;
?>
<?php include("views/subscribers/".$portal_setup__subscriber."/quote.create.public.question-answer.php"); ?>
<?php
die();

//#############################################################################//
//################################ data source ################################//
//#############################################################################//
?>





<form id="questionnaire_lead_answer_form" class="form-group-login">
                       <div class="accordion" id="accordionExample">
                          <input type="hidden" id="br__type4" name="br__type4" value="Checkboxes">
                          <div class="row justify-content-start">
                             <div class="col-12">

                                                <select id="br__category_id" name="br__category_id" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" onchange="javascript: window.location='?page=br__quote_page&action=register-qa&quote_id=<?php echo $_SESSION["br__quote_id_public"]; ?>&cid=<?php echo $_REQUEST["cid"]; ?>&group_id=<?php echo $_REQUEST["group_id"]; ?>&customer_id=<?php echo $_REQUEST["customer_id"]; ?>&category='+this.value; ">
                                                    <option value="">Select Pricing Model</option>
                                                    <?php echo $temp[0]['category_options']; ?>
                                                </select> 

                                
                              <?php for ($x = 0; $x< count($temp); $x++) { 
                                if($temp[$x]['id'] == "") {
                              ?>
                                <div class="alert alert-danger" role="alert">No results found!</div>
                                <?php } else { ?>

                                <div class="accordion-item" id="questonnaire_container<?php echo $temp[$x]['id']; ?>">
                                   <h2 class="accordion-header" id="heading<?php echo $counter; ?>">
                                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $counter; ?>" aria-expanded="true" aria-controls="collapseOne">
                                       <?php echo $temp[$x]['question_content']; ?><?php if($temp[$x]['required']) { echo '&nbsp;&nbsp;&nbsp;<span class="badge bg-danger">*</span>'; } ?>
                             </button>
                                   </h2>
                                   <div id="collapse<?php echo $counter; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $counter; ?>" data-bs-parent="#accordionExample" style="">
                                      <div class="accordion-body">
                                        <p>Agree</p>
                              <p><?php echo $temp[$x]['ans']; ?></p>
                              <p>Disagree</p>
                                      </div>
                                   </div>
                                </div>
                                <?php $counter++; } } ?>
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
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="br__save_answers" onClick="javascript: questionnaire_lead_answer_public(<?php echo $_REQUEST["quote_id"]; ?>, <?php echo $_REQUEST["cid"]; ?>, '<?php echo $_REQUEST["category"]; ?>'); ">Next</button>
                                   </p>
                                </div>
                             </div>
                          </div>
                       </div>
                    </form>


