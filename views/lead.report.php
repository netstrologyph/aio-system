<?php include("lib/conf.php"); ?>
<?php $temp = $data['result_data']; ?>
<!DOCTYPE html>
<html lang="en">
    <script type="text/javascript">
      const subject = [<?php echo $data['email_template_subject']; ?>]; //"", "Saab c", "Volvo c", "BMW c"       
    </script> 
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
                                        <li class="breadcrumb-item active" aria-current="page">Leads</li>
                                    </ol>
                                </nav>
                                <h2 class="h4">Leads</h2>
                                <p class="mb-0">View and edit a list of your current Leads.</p>

                            </div>
                            <div class="btn-toolbar mb-2 mb-md-0">
                                <a href="?page=br__lead_page" class="btn btn-sm btn-primary"><span class="fas fa-plus"></span> <span>Add New Lead</span></a>

                            </div>
                        </div>

                                        <?php if($nav2_sub4__function_export_import_csv) { ?>
                                        <br clear="all" />
                                        <h5>Import / Export CSV</h5> 
                                        <div class="row form-group-login form-settings-updatemenuoption">
                                            <div class="col-6 col-lg-6">

                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Export </label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <button type="button" class="form-control" onclick="javascript: window.open('?page=br__lead_page&action=export-to-csv', '_blank'); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Click to Export</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-6 col-lg-6">
                                                <form action="?page=br__lead_page&action=report&method=import" method="post" enctype="multipart/form-data">
                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Import</label>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="far fa-user-circle"></i></span>
                                                        </div>
                                                        <input type="file" class="form-control" id="importfile" aria-describedby="importfile" name="importfile">
                                                        <input type="submit" name="submit" value="Upload" class="btn btn-primary">
                                                    </div>
                                                </div>
                                                </form>
                                            </div>
                                        </div>                                                                                        
                                        <br clear="all" />
                                        <?php } ?>


                                        <form action="?page=br__lead_page&action=report&method=search" method="post" enctype="multipart/form-data">
                                        <h5>Search</h5> 
                                        <div class="row form-group-login form-settings-updatemenuoption">
                                            <div class="col-6 col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Keyword: </label>
                                                    <div class="input-group mb-4">
                                                    <div class="input-group-prepend"><span class="input-group-text"><span class="fas fa-search"></span></span></div>
                                                    <input class="form-control" name="br__keyword" id="br__keyword" placeholder="First Name, Last Name or Email" type="text" aria-label="First Name, Last Name, Email or Company" value="<?php echo $_POST['br__keyword']; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6 col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Date registered between: </label>
                                                    <div class="input-group mb-2">
                                                    <input class="form-control" name="search_date1" id="search_date1" placeholder="Date" type="date" aria-label="Date" value="<?php echo $_POST['search_date1']; ?>">
                                                    <input class="form-control" name="search_date2" id="search_date2" placeholder="Date" type="date" aria-label="Date" value="<?php echo $_POST['search_date2']; ?>">
                                                    </div>   
                                                </div>
                                                <button type="submit" class="btn btn-sm btn-primary"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Search</button>
                                                <input type="checkbox" id="search_mass_email_set" name="search_mass_email_set" value="1">
                                                <label for="vehicle1"> <?php if($_POST['search_mass_email_set'] == 1) { echo "<span class=\"badge bg-primary\">Mass email list has been updated sucessfully!</span>"; } else { echo "<span class=\"badge bg-danger\">Set search result as new mass email list.</span>"; } ?></label><br>
                                            </div>
                                        </div>
                                        </form>
                                        <br clear="all" />
                                        <br clear="all" />
                                        <br clear="all" />


                        <div class="card card-body border-light shadow-sm table-wrapper table-responsive pt-0">
                            <table class="table table-hover">
                                <thead>
                                <tr>

                                    <th class="border-0">Company</th>
                                    <th class="border-0">First Name</th>
                                    <th class="border-0">Surname</th>
                                    <th class="border-0">Phone</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Notes</th>
                                    <th class="border-0">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                <tr>
                                    <td class="col-md-2">
                                        <p><span id="company<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['company']; ?></span></p>
                                    </td>
                                    <td class="col-md-2">
                                        <p><span id="first_name<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['first_name']; ?></span></p>
                                    </td>
                                    <td class="col-md-2">
                                        <p><span id="last_name<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['last_name']; ?></span></p>
                                    </td>
                                    <td>
                                        <p><span id="phone<?php echo $temp[$x]['id']; ?>"><?php if($temp[$x]['phone'] <> "") { ?><a href="javascript: window.open('vendor/twilio/src/?pn=<?php echo $temp[$x]['phone']; ?>', 'popupWindow', 'width=600,height=400'); "><?php echo $temp[$x]['phone']; ?></a><?php } else { ?><?php echo $temp[$x]['phone']; ?><?php } ?></span></p>
                                    </td>
                                    <td>
                                        <p><span id="email<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['email']; ?></span></p>
                                    </td>
                                    <td>
                                        <p><span id="notes<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['notes']; ?></span></p>
                                    </td>                                    
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn text-dark dropdown-toggle dropdown-toggle-split m-0 p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="icon icon-sm">
                                                        <span class="fas fa-ellipsis-h icon-dark"></span>
                                                    </span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu">

                                                <?php if($nav2_sub4__function_edit) { ?>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__lead_update_modal" onClick="javascript: br__lead_update_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-user-shield mr-2"></span> Edit</a>
                                                <?php } ?>
                                                <?php if($nav2_sub4__function_task) { ?>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__lead_task_modal" onClick="javascript: br__lead_task_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-user-shield mr-2"></span> Task</a>
                                                <?php } ?>
                                                <?php if($nav2_sub4__function_add_new_quote) { ?>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__lead_update_modal" onClick="javascript: window.location='?page=br__quote_page&lid=<?php echo $temp[$x]['id']; ?>&lname=<?php echo $temp[$x]['first_name']." ".$temp[$x]['last_name']; ?>'; "><span class="fas fa-plus-circle mr-2"></span>Add New Quote</a>
                                                <?php } ?>
                                                <?php if($nav2_sub4__function_email) { ?>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__email_modal" onClick="javascript: br__lead_email_update_form(<?php echo $temp[$x]['id']; ?>, '<?php echo $temp[$x]['email']; ?>'); "><span class="fas fa-plus-circle mr-2"></span>Email</a>
                                                <?php } ?>
                                                <?php if($nav2_sub4__function_send_email) { ?>
                                                <a class="dropdown-item" href="#"><span class="fas fa-plus-circle mr-2"></span>Sent Emails</a>
                                                <?php } ?>                                                
                                                <?php if($nav2_sub4__function_chat) { ?>
                                                    <a class="dropdown-item" href="javascript: window.open('<?php echo $_SESSION["portal_setup__site_url_setup"]; ?>/chat/?h=y&cid=<?php echo $temp[$x]['customer_id']; ?>&lc=<?php echo $temp[$x]['code']; ?>&hn=<?php echo $_SESSION["br__first_name"]; ?>&ln=<?php echo $temp[$x]['first_name']; ?>&email=<?php echo $temp[$x]['email']; ?>', 'popupWindow', 'width=600,height=400'); "><span class="fas fa-user-shield mr-2"></span> Chat</a>
                                                <?php } ?>  

                                            </div>
                                        </div>
                                        <a href="#" class="text-danger ml-2" title="Delete" data-bs-toggle="modal" data-bs-target="#br__lead_delete_modal" onClick="javascript: br__lead_delete_form(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-times-circle"></span></a>
                                    </td>

                                </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                            <div class="card-footer px-3 d-flex align-items-center justify-content-between">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination mb-0">
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo $data['PREVIOUS']; ?>">Previous</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo $data['NEXT']; ?>">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                                <?php echo $data["NAVPAGE"]; ?>
                            </div>
                        </div>













                  
                        <?php include("footer.1.2.php"); ?>
                    </main>
                    </main>
                    <?php if(count($temp) == 0) { ?>
                        <div class="alert alert-warning" role="alert"><i class="zmdi zmdi-block"></i>&nbsp;&nbsp;No result found.</div>
                        <br /><br /><?php } ?>
                    <?php if(count($temp) > 0) { ?>
                </div>

                <?php include("common.processes_container.php"); ?>
                <?php } ?>



 <form id="br__email_form">
    <div class="modal fade" id="br__email_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <input type="hidden" id="quote_id" name="quote_id" value="<?php echo $_REQUEST["id"]; ?>" />
      <input type="hidden" id="lead_id" name="lead_id" value="" />
      <input type="hidden" id="id" name="id" value="<?php echo $_REQUEST["id"]; ?>" />
      <input type="hidden" id="c" name="c" value="<?php echo $_REQUEST["c"]; ?>" />
      <input type="hidden" id="type" name="type" value="PDF" />
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Send Email to Customer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
          
            <p>Configure your email to the quotee.</p>
            <div class="alert alert-dark" role="alert">
            Note: Please use the following variables in your email which are replaced with relevant data: 
                                <div class="form-group-login all-account-add">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect First Name" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CustomerFirstName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Surname" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CustomerLastName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Company" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CompanyName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Email Address" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%CustomerEmail%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Your First Name" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%UserFirstName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Your Surname" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%UserLastName%'); ">
                                    <INPUT TYPE="button" NAME="insert" VALUE="Quote Link" class="btn-xs" onclick="insertAtCursor(document.getElementById('br__email_message'), '%QuoteLink%'); ">
                                </div>

            </div>            
            <p>Send to multiple email addresses by separating with a comma and space. Example: "test@test.com, example@example.com"</p>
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
                        <option>Standard Quote</option>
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
    

<form id="br__lead_update_form">
    <div class="modal fade" id="br__lead_update_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Update</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__lead_update_container">
                </div>
                <div id="br__lead_update_container_loader"></div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                <button type="button" class="btn btn-primary btn_red" onClick="javascript: br__lead_update_form_confirmed(); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save</button>
          </div>
        </div>
      </div>
    </div>
    </form>


<form id="br__lead_task_form">
    <div class="modal fade" id="br__lead_task_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
      <div class="modal-dialog">
        <div class="modal-content" style="width: 800px;">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tasks</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__lead_task_container">
                </div>
                <div id="br__lead_task_container_loader"></div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
          </div>
        </div>
      </div>
    </div>
    </form>

    
    <form id="br__lead_delete_form">
    <div class="modal fade" id="br__lead_delete_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__lead_delete_container">
                </div>
                <div id="br__lead_delete_container_loader"></div>                
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
                <button type="button" class="btn btn-danger btn_red" data-bs-dismiss="modal" onClick="javascript: br__lead_delete_form_confirmed(); "><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete</button>
          </div>
        </div>
      </div>
    </div>
    </form>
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

<script type="text/javascript" src="views/assets/js/lead.js"></script>
<script type="text/javascript" src="views/assets/js/common.js"></script>  

</body>

</html>
