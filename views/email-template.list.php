<?php include("lib/conf.php"); ?>
<?php 
    $temp = $data['result_data']; 
    $counter = 1;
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


                        <div class="col-md-12">
                            <br clear="all" />
                            <h2>Email Templates</h2>
                            <p>Manage all quote email templates</p>
                            <form id="br__add_email_template_submit_form">
                                <div class="form-group-login all-account-add">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel">Subject <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-pen"></i></span>
                                                </div>
                                                <input id="subject" name="subject" type="text" class="form-control" placeholder="Enter subject" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter Subject" />
                                            </div>
                                        </div>                                    
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect First Name" class="btn-xs" onclick="insertAtCursor(document.getElementById('content'), '%CustomerFirstName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Surname" class="btn-xs" onclick="insertAtCursor(document.getElementById('content'), '%CustomerLastName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Company" class="btn-xs" onclick="insertAtCursor(document.getElementById('content'), '%CompanyName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Email Address" class="btn-xs" onclick="insertAtCursor(document.getElementById('content'), '%CustomerEmail%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Your First Name" class="btn-xs" onclick="insertAtCursor(document.getElementById('content'), '%UserFirstName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Your Surname" class="btn-xs" onclick="insertAtCursor(document.getElementById('content'), '%UserLastName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Quote Link" class="btn-xs" onclick="insertAtCursor(document.getElementById('content'), '%QuoteLink%'); ">

                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel">Content <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-pen"></i></span>
                                                </div>
                                                <textarea id="content" name="content" type="text" class="form-control" placeholder="Enter content"></textarea>
                                            </div>
                                        </div>                                    

                                    <button id="br__add_email_template_submit" type="button" class="btn btn-primary"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
                                </div>
                                <div class="row" id="next"></div>
                            </form>
                            <div id="br__email_template_add_container_loader"></div>
                            <?php if(count($temp) == 0) { ?>
                            <div class="alert alert-warning" role="alert">No result found!</div>
                            <br /><br /><?php } ?>


                        <div class="col-md-11" style="text-align: right;">
                            <h5>TOTAL COUNTS <span class="badge bg-success"><?php echo count($temp); ?></span></h5>
                        </div>

                        <div class="col-md-12">


                            <form id="answers_update_form">
                               <div class="accordion" id="accordionExample">
                               <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                <input type="hidden" id="br__type<?php echo $temp[$x]['id']; ?>" name="br__type<?php echo $temp[$x]['id']; ?>" value="Checkboxes">
                                  <div id="items_container<?php echo $temp[$x]['id']; ?>">
                                      <div class="row justify-content-start">
                                         <div class="col-sm-11">
                                            <div class="accordion-item">
                                               <h2 class="accordion-header" id="heading<?php echo $temp[$x]['id']; ?>">
                                                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $temp[$x]['id']; ?>" aria-expanded="true" aria-controls="collapseOne">
                                                    <?php $num = $x+1; echo $temp[$x]['subject']; ?>
                                                  </button>
                                               </h2>
                                               <div id="collapse<?php echo $temp[$x]['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $temp[$x]['id']; ?>" data-bs-parent="#accordionExample" style="">
                                                  <div class="accordion-body">
                                                        <font color="#000000"><?php echo nl2br($temp[$x]['content']); ?></font>
                                                  </div>
                                               </div>
                                            </div>
                                         </div>
                                        <div class="col-sm-1" id="btn_on_desktop">
                                            <div class="btn-group">
                                                <div>
                                                    <button type="button" class="btn btn-primary btn_red" data-bs-toggle="modal" data-bs-target="#br__email_template_delete_modal" onClick="javascript: br__email_template_delete_form_confirmed(<?php echo $temp[$x]['id']; ?>); "><i class="zmdi zmdi-delete"></i></button>
                                                </div>&nbsp;
                                                <div id="answers_update__move_loader_top<?php echo $temp[$x]['asc_order_list']; ?>">
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#br__email_template_edit_modal" onClick="javascript: br__email_template_edit_form(<?php echo $temp[$x]['id']; ?>); "><i class="zmdi zmdi-edit"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                      </div>
                                  </div>
                                <?php $counter++; } ?>
                               </div>
                               <br clear="all">
                            </form>
                            <div id="save_all_changes_loader"></div>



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
    </body>
    <form id="br__email_template_edit_modal_form">
        <div class="modal fade" id="br__email_template_edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="br__email_template_update_container">
                        </div>
                        <div id="br__email_template_update_container_loader"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                        <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: br__get_selected_email_template_edit_save(); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <form id="br__email_template_delete_form">
        <div class="modal fade" id="br__email_template_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="br__email_template_delete_container">
                        </div>
                        <div id="br__email_template_delete_container_loader"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                        <button type="button" class="btn btn-danger btn_red" data-bs-dismiss="modal" onClick="javascript: br__email_template_delete(); "><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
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