<?php include("lib/conf.php"); ?>
<?php $temp = $data['result_data']; ?>
<!DOCTYPE html>
<html lang="en">
<?php include("header.1.2.php"); ?>
    <script type="text/javascript">
      const subject = [<?php echo $data['email_template_subject']; ?>]; //"", "Saab c", "Volvo c", "BMW c"       
    </script> 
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

        <div class="container-fluid bg-soft" <?php if($temp[0]['background'] <> "") { ?>style="background-image: <?php echo $temp[0]['background']; ?>"<?php } ?>>
            <div class="row">
                <div class="col-12">
                    <?php include("nav.1.2.php"); ?>
                    <main class="content">
                        <div class="row">

                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
<div class="container bootstrap snippets bootdeys">
                            <!-- ###################################################################### -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default invoice" id="invoice">
                        <div class="panel-body">


                            <div class="row">

                                <div class="col-lg-6 top-left">
                                    <img src="<?php echo $temp[0]['logo']; ?>" style="margin-bottom: 50px; height: 80px;">
                                </div>

                                <div class="col-lg-6 top-right">
                                    <h3 class="marginright"><p>&nbsp;</p><?php echo $nav3__caption; ?></h3>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-lg-8">
                                    <h5><span class="badge bg-<?php $def = "secondary"; if($temp[0]['status'] == 'ISSUED') { $def = "warning"; } if($temp[0]['status'] == 'REJECTED') { $def = "danger"; } if($temp[0]['status'] == 'ACCEPTED') { $def = "success"; } echo $def; ?>"><?php echo $temp[0]['status']; ?></span>&nbsp;&nbsp;
                                        <?php if($temp[0]['status'] == 'ISSUED') { ?>
                                            <!--href="?page=br__quote_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ACCEPTED"-->
                                            <a data-bs-toggle="modal" data-bs-target="#br__accept_modal" href="#">Accept</a> |
                                            <a href="?page=br__quote_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=REJECTED">Reject</a>
                                        <?php } elseif($temp[0]['status'] == 'ACCEPTED') { ?>
                                            <a href="?page=br__quote_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ISSUED">Undo Accept</a>
                                        <?php } elseif($temp[0]['status'] == 'REJECTED') { ?>
                                            <a href="?page=br__quote_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ISSUED">Undo Reject</a>
                                        <?php } else { ?>
                                            <a href="?page=br__quote_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ISSUED">Mark as Issued</a>
                                        <?php } ?>
                                    </h5>
                                </div>
                                <div class="col-lg-4">

                                        <?php if($nav3__function_link_button) { ?>
                                        <button type="button" onClick="window.open('?page=br__quote_page&action=info&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&mode=view', '_blank');" class="btn btn-outline-dark"><i class="zmdi zmdi-print"></i> <?php echo $nav3__caption; ?> Link</button>
                                        <?php } ?>

                                        <?php if($nav3__function_print_button) { ?>
                                        <button type="button" class="btn btn-outline-dark" onClick="window.open('?page=br__quote_page&action=info&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&type=PDF&v=1.1', '_self'); return false;"><i class="zmdi zmdi-print"></i> Print</button>
                                        <?php } ?>

                                        <?php if($nav3__function_email_button) { ?>
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#br__email_modal" class="btn btn-outline-dark"><i class="zmdi zmdi-email"></i> Email</button>
                                        <?php } ?>
                                </div>
                            </div>
                            <hr>

                            
                            <div class="row">

                                <div class="col-lg-4 from">
                                    <p class="lead marginbottom"><b>From:</b></p>
                                    <p><?php if($temp[0]['name2'] != ""){ echo $temp[0]['name2']."<br>";}?>
                                        <?php if($temp[0]['company2'] != ""){ echo $temp[0]['company2']."<br>";}?>
                                        <?php if($temp[0]['address2'] != ""){ echo $temp[0]['address2']."<br>";}?>
                                        <?php if($temp[0]['state2'] != ""){ echo $temp[0]['state2']."<br>";}?>
                                        <?php if($temp[0]['postcode2'] != ""){ echo $temp[0]['postcode2']."<br>";}?>
                                </div>

                                <div class="col-lg-4 to">
                                    <p class="lead marginbottom"<b>To:</b></p>
                                    <p><?php if($temp[0]['name'] != ""){ echo $temp[0]['name']."<br>";}?>
                                        <?php if($temp[0]['company'] != ""){ echo $temp[0]['company']."<br>";}?>
                                        <?php if($temp[0]['address'] != ""){ echo $temp[0]['address']."<br>";}?>
                                        <?php if($temp[0]['state'] != ""){ echo $temp[0]['state']."<br>";}?>
                                        <?php if($temp[0]['postcode'] != ""){ echo $temp[0]['postcode']."<br>";}?>

                                </div>

                                <div class="col-lg-4 text-right payment-details">
                                    <p class="lead marginbottom payment-info"><b><?php echo $nav3__caption; ?> Details</b></p>
                                    <p>Date: <?php if($temp[0]['date_created'] != ""){ echo $temp[0]['date_created']."<br>";}?></p>
                                    <p>Expiry: <?php if($temp[0]['expiry_date'] != ""){ echo $temp[0]['expiry_date']."<br>";}?></p>
                                    <p><?php echo $nav5_sub6__caption; ?>: <?php if($temp[0]['expiry_date'] != ""){ echo $temp[0]['group_name']." <i>(".$temp[0]['group_event_date_time'].")</i><br>";}?></p>
                                    <p>Email Confirmation: <?php if($temp[0]['email_confirm'] == 0){ echo "<span class=\"badge bg-danger\">Pending</span> <br>"; } else { echo "<span class=\"badge bg-success\">Confirmed</span><br>"; } ?></p>

                                   
                                </div>

                            </div>

                            <?php if($nav3__function_menu_option_table) { ?>
                            <div class="row table-row">
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th style="width:40%"></th>
                                        <th class="text-center"><?php echo $temp[0]['menu_option1']; ?></th>
                                        <th class="text-center"><?php echo $temp[0]['menu_option2']; ?></th>
                                        <th class="text-center"><?php echo $temp[0]['menu_option3']; ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php echo $temp[0]['admin_options']; ?>
                                    <tr>
                                        <td>Total Monthly Price</td>
                                        <td class="text-center">$ <?php if($temp[0]['service_fee']<0) {
                                                echo "0";}
                                            else
                                            {echo $temp[0]['service_fee'];} ?></td>
                                        <td class="text-center">$ <?php if($temp[0]['price_uplifts_silver']<0) {
                                                echo "0";}
                                            else
                                            {echo $temp[0]['price_uplifts_silver'];} ?></td>
                                        <td class="text-center">$ <?php if($temp[0]['price_uplifts_gold']<0) {
                                                echo "0";}
                                            else
                                            {echo $temp[0]['price_uplifts_gold'];} ?></td>
                                    </tr>
                                    <tr class="last-row">
                                        <td class="col-md-2"></td>
                                        <td class="text-center"><?php if($temp[0]['payment_option_type'] == 1) { ?><span class="badge bg-success">Accepted: <?php echo $temp[0]['menu_option1']; ?></span><?php } ?></td>
                                        <td class="text-center"><?php if($temp[0]['payment_option_type'] == 2) { ?><span class="badge bg-success">Accepted: <?php echo $temp[0]['menu_option2']; ?></span><?php } ?></td>
                                        <td class="text-center"><?php if($temp[0]['payment_option_type'] == 3) { ?><span class="badge bg-success">Accepted: <?php echo $temp[0]['menu_option3']; ?></span><?php } ?></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <?php } ?>

                            <div class="row"></div>

                        </div>
                    </div>
                </div>
            </div>

        <form class="form-group-login">
            <h5>Manage <?php echo $nav3__caption; ?></h5>
            <div class="accordion" id="accordionExample">

                <?php if($nav3__function_answers) { ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button onClick="javascript: quote_view__show_answers(<?php echo $_REQUEST["id"]; ?>,<?php echo $_SESSION["br__customer_id"]; ?>); " class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <?php echo $nav3__caption; ?> Answers
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div id="quote_view__show_answers_container"></div>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if($nav3__function_activity) { ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button onClick="javascript: quote_view__show_activity(<?php echo $_REQUEST["id"]; ?>); " class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <?php echo $nav3__caption; ?> Activity
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div id="quote_view__show_activity_container"></div>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if($nav3__function_comments) { ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button onClick="javascript: quote_view__show_comments(<?php echo $_REQUEST["id"]; ?>); " class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <?php echo $nav3__caption; ?> Comments
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div id="quote_view__show_comments_container"></div>
                        </div>
                    </div>
                </div>
                <?php } ?>

            </div>
            <br clear="all" />
            <div class="row justify-content-start">

                <?php if($nav3__function_settings) { ?>
                <div class="col-md-3 col-lg-3 col-sm-6">
                    <button type="button" class="btn btn-small btn-blue" onClick="javascript: quote_view__admin_edit_options(<?php echo $_REQUEST["id"]; ?>); " data-bs-toggle="modal" data-bs-target="#br__edit_options_modal"><i class="zmdi zmdi-settings"></i>&nbsp;&nbsp; Settings</button>
                </div>
                <?php } ?>

                <?php if($nav3__function_edit_menu_option) { ?>
                <div class="col-md-3 col-lg-3 col-sm-6">
                    <button type="button" class="btn btn-small btn-blue" onClick="javascript: quote_view__admin_edit_options_questionnaire(<?php echo $_REQUEST["id"]; ?>); " data-bs-toggle="modal" data-bs-target="#br__edit_options_questionnaire_modal"><i class="zmdi zmdi-check"></i>&nbsp;&nbsp; Edit menu options</button>
                </div>
                <?php } ?>

                <?php if($nav3__function_edit_answers) { ?>
                <div class="col-md-3 col-lg-3 col-sm-6">
                    <button type="button" class="btn btn-small btn-blue" onClick="javascript: quote_view__edit_answers(<?php echo $_REQUEST["id"]; ?>,<?php echo $_SESSION["br__customer_id"]; ?>); " data-bs-toggle="modal" data-bs-target="#br__edit_answers_modal"><i class="zmdi zmdi-format-list-bulleted"></i>&nbsp;&nbsp; Edit answers</button>
                </div>
                <?php } ?>

                <?php if($nav3__function_comment) { ?>
                <div class="col-md-3 col-lg-3 col-sm-6">
                    <button type="button" class="btn btn-small btn-blue" data-bs-toggle="modal" data-bs-target="#br__comment_modal"><i class="zmdi zmdi-comment-alt"></i>&nbsp;&nbsp; Comment</button>
                </div>
                <?php } ?>

            </div>
        </form>


                            <!-- ###################################################################### -->
                            <!-- ####################### end ########################################## -->
                            <!-- ###################################################################### -->
                  
                        </div>
                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>



    <script type="text/javascript" src="views/assets/js/quote.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    
    <form id="br__edit_answers_modal_form">
    <div class="modal fade" id="br__edit_answers_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Answers</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div class="form-floating mb-3">
                    <div id="br__edit_quote_answer_modal_form_container"></div>
                </div>  
                <?php include("common.processes_container.php"); ?>
          </div>
          <div class="modal-footer">
            <div id="br__edit_quote_answer_modal_form_loader"></div>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: quote_questionnaire__delete(<?php echo $_REQUEST["id"]; ?>); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete all selected</button>
            <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: quote_questionnaire__save(<?php echo $_REQUEST["id"]; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
            <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: quote_questionnaire__add_new(<?php echo $_REQUEST["id"]; ?>); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
          </div>
        </div>
      </div>
    </div>
    </form> 
    
    <form id="br__edit_options_admin_questionnaire_form">
    <div class="modal fade" id="br__edit_options_questionnaire_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Answers</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div class="form-floating mb-3">
                    <div id="br__edit_options_questionnaire_modal_form_container"></div>
                </div>  
                <?php include("common.processes_container.php"); ?>
          </div>
          <div class="modal-footer">
            <div id="br__edit_admin_quote_answer_modal_form_loader"></div>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: admin_quote_questionnaire__delete(<?php echo $_REQUEST["id"]; ?>); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete all selected</button>
            <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: admin_quote_questionnaire__save(<?php echo $_REQUEST["id"]; ?>); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
            <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: admin_quote_questionnaire__add_new(<?php echo $_REQUEST["id"]; ?>); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
          </div>
        </div>
      </div>
    </div>
    </form>     
    
    <form id="br__edit_options_modal_form">
    <div class="modal fade" id="br__edit_options_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <input type="hidden" id="redirect_path" name="redirect_path" value="?page=br__quote_page&action=info&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Options</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div class="form-floating mb-3">
                    <div id="br__edit_options_modal_form_container"></div>
                </div>  
                <?php include("common.processes_container.php"); ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" id="br__submit_admin_edit_options" class="btn btn-primary btn-blue_"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save changes</button>
          </div>
        </div>
      </div>
    </div>
    </form>     
    
    <form id="br__add_comment_form">
    <div class="modal fade" id="br__comment_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Add Comment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div class="form-floating mb-3">
                    <input type="text" name="br__add_comment" id="br__add_comment" class="form-control" value="" />
                    <label for="floatingInput">Enter your comment</label>
                </div>  
                <?php include("common.processes_container.php"); ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" id="br__add_comment_save" class="btn btn-primary btn-blue_"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save changes</button>
          </div>
        </div>
      </div>
    </div>
    </form>
    
    <form id="br__print_form">
    <div class="modal fade" id="br__print_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Print <?php echo $nav3__caption; ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div class="form-floating mb-3">
                    <p>Please select the print format for the <?php echo $nav3__caption; ?>:</p>
                    <button onClick="window.open('?page=br__quote_page&action=info&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&type=PDF&v=1.1', '_self'); return false;" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Standard <?php echo $nav3__caption; ?></button><br /><br />
                    <!--<button onClick="window.open('?page=br__quote_page&action=info&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&type=PDF&v=1.1', '_self'); return false;" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Standard <?php echo $nav3__caption; ?> 1.1</button><br /><br />-->
                </div>  
                <?php include("common.processes_container.php"); ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
          </div>
        </div>
      </div>
    </div>
    </form>   
    
    <form id="br__email_form">
    <div class="modal fade" id="br__email_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <input type="hidden" id="id" name="id" value="<?php echo $_REQUEST["id"]; ?>" />
      <input type="hidden" id="lead_id" name="lead_id" value="<?php echo $temp[0]['lead_id']; ?>" />
      <input type="hidden" id="c" name="c" value="<?php echo $_REQUEST["c"]; ?>" />
      <input type="hidden" id="type" name="type" value="PDF" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Send Email to Customer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
          
            <p>Configure your email to the <?php echo $nav3__caption; ?>.</p>
<div class="alert alert-dark" role="alert">
Note: Please use the following variables in your email which are replaced with relevant data: 
                                <div class="form-group-login all-account-add">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect First Name" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CustomerFirstName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Surname" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CustomerLastName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Company" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CompanyName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Email Address" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CustomerEmail%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Your First Name" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%UserFirstName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Your Surname" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%UserLastName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="<?php echo $nav3__caption; ?> Link" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%QuoteLink%'); ">
                                </div>

</div>            
<p>Send to multiple email addresses by separating with a comma and space. Example: "test@test.com, example@example.com"
            <div class="form-floating mb-3">
               <select id="br__template" class="form-control" name="br__template" onchange="javascript: populate_template(this.value); ">
                  <?php echo $data['email_template_subject_options_list']; ?>
               </select>               
               <label for="floatingInput">Template</label>
            </div> 
            <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="br__email" name="br__email" value="<?php echo $temp[0]['email']; ?>" />
                    <label for="floatingInput">Recipient Email Address</label>
                </div> 
            <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="br__email_cc" name="br__email_cc" value="" />
                    <label for="floatingInput">CC (optional)</label>
                </div> 
                <div class="form-floating mb-3">
                    <input type="text" id="br__email_subject" name="br__email_subject" class="form-control" value="<?php echo $temp[0]['description_of_work']; ?>" />
                    <label for="floatingInput">Subject</label>
                </div>                
                <div class="form-floating mb-3">            
                    <textarea rows="10" style="height:200px;" class="form-control" id="br__email_message" name="br__email_message"></textarea>
                    <label for="floatingInput">Enter your message</label>
                </div>  


                <input type="hidden" id="br__email_options" name="br__email_options" value="">
                <!--
                <div class="form-floating mb-3">            
                    <select class="form-control" id="br__email_options" name="br__email_options">
                        <option>Standard <?php echo $nav3__caption; ?></option>
                    </select>                        
                    <label for="floatingInput">Select PDF Template</label>
                </div>  
                -->

                <div id="br__form_loader"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-primary btn-blue_" id="br__quote__send_email" quote__send_email><i class="zmdi zmdi-email"></i>&nbsp;&nbsp;Send</button>
          </div>
        </div>
      </div>
    </div>
    </form>     
    
    <form id="br__send_email_form">
    <div class="modal fade" id="br__price_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modify <?php echo $nav3__caption; ?> Value</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <p>Using this form you can add a discount to the overall <?php echo $nav3__caption; ?> or set a specific price.</p>
                <p>You are set for monthly therefore please enter your monthly discount.</p>
                <p>Select Price Change Type:</p>
                <select class="form-control" id="br__discount_type" name="br__discount_type" onChange="javascript: quote_view__discount_select(this.value); ">
                   <option value="PERCENTAGE" <?php $PERCENTAGE_ = 0; if($temp[0]['discount_type'] == "PERCENTAGE") { $PERCENTAGE_ = $temp[0]['discount_value']; echo "selected";  } ?>>Percentage discount</option>
                   <option value="FIXED" <?php $FIXED_ = 0; if($temp[0]['discount_type'] == "FIXED") { $FIXED_ = $temp[0]['discount_value']; echo "selected"; } ?>>Fixed amount discount</option>
                </select>
                <br />
                <div class="form-floating mb-3" id="br__discount_value_fixed_container" <?php if($temp[0]['discount_type'] != "FIXED") { ?>style="display:none;"<?php } ?>>
                    <input type="text" name="br__discount_value_fixed" id="br__discount_value_fixed" class="form-control" value="<?php echo $FIXED_; ?>" />
                    <label for="floatingInput">Fixed Net Discount</label>
                </div>
                <div class="form-floating mb-3" id="br__discount_value_percentage_container" <?php if($temp[0]['discount_type'] != "PERCENTAGE") { ?>style="display:none;"<?php } ?>>
                    <input type="text" name="br__discount_value_percentage" id="br__discount_value_percentage" class="form-control" value="<?php echo $PERCENTAGE_; ?>" />
                    <label for="floatingInput">NET Discount Percentage</label>                    
                </div>  
                <?php include("common.processes_container2.php"); ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" id="br__update_quote_price" class="btn btn-primary btn-blue_"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save changes</button>
          </div>
        </div>
      </div>
    </div>
    </form>     

    <div class="modal fade" id="br__accept_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Accept <?php echo $nav3__caption; ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <p>Select Option:</p>
                <select class="form-control" id="br__option_type" name="br__discount_type" onChange="javascript: quote_view__discount_select(this.value); ">
                   <option value="1"><?php echo $temp[0]['menu_option1']; ?></option>
                   <option value="2"><?php echo $temp[0]['menu_option2']; ?></option>
                   <option value="3"><?php echo $temp[0]['menu_option3']; ?></option>
                </select>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" onclick="javascript: window.location='?page=br__quote_page&action=update_status&id=<?php echo $_REQUEST["id"]; ?>&c=<?php echo $_REQUEST["c"]; ?>&status=ACCEPTED&payment_option_type='+document.getElementById('br__option_type').value; " id="br__update_quote_price" class="btn btn-primary btn-blue_"><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save changes</button>
          </div>
        </div>
      </div>
    </div>
    </div>
    <?php echo $data['email_template_content']; ?>

    <script type="text/javascript">
        function insertAtCursor(myField, myValue) 
        {
            //IE support
            if (document.selection) {
                myField.focus();
                sel = document.selection.createRange();
                sel.text = myValue;
            }
            //MOZILLA and others
            else if (myField.selectionStart || myField.selectionStart == '0') {
                var startPos = myField.selectionStart;
                var endPos = myField.selectionEnd;
                myField.value = myField.value.substring(0, startPos)
                    + myValue
                    + myField.value.substring(endPos, myField.value.length);
            } else {
                myField.value += myValue;
            }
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