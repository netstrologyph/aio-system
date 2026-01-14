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
                                <p class="mb-0">Mass email manager.</p>

                            </div>
                        </div>
                                        <form action="?page=br__lead_page&action=report-mass-email&method=search" method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="mass_email_status_setting_save" value="1">
                                        <h5>Settings</h5> 
                                        <div class="row form-group-login form-settings-updatemenuoption">
                                            <div class="col-6 col-lg-6">
                                                <div class="form-group">
                                                    <input type="checkbox" id="mass_email_status_setting" name="mass_email_status_setting" value="1" <?php if($data["mass_email"] == "ON") { echo "checked"; } ?>> <?php if($data["mass_email"] == "ON") { ?> <span class="badge bg-primary">Mass email is currently enabled.</span> <br /><br /><?php } else { ?>
                                                    <span class="badge bg-danger">Mass email is currently disabled.</span> <br /><br />
                                                    <?php } ?>
                                                      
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
                                                            <label for="floatingInput">Template</label>
                                                           <select id="br__template" class="form-control" name="mass_email_template_id" onchange="javascript: populate_template(this.value); ">
                                                              <?php echo $data['email_template_subject_options_list']; ?>
                                                           </select>               
                                                        </div> 
                                                        <div class="form-floating mb-3">
                                                                <label for="floatingInput">Recipient Email Address</label>
                                                                <input type="text" class="form-control" id="br__email" name="mass_email_to" value="<?php echo $data['mass_email_to']; ?>" />
                                                            </div> 
                                                            <div class="form-floating mb-3">
                                                                <label for="floatingInput">CC (optional)</label>
                                                                <input type="text" class="form-control" id="br__email_cc" name="mass_email_cc" value="<?php echo $data['mass_email_cc']; ?>" />
                                                            </div> 
                                                            <div class="form-floating mb-3">
                                                                <label for="floatingInput">Subject</label>
                                                                <input type="text" id="br__email_subject" name="mass_email_subject" class="form-control" value="<?php echo $data['mass_email_subject']; ?>" />
                                                            </div>                
                                                            <div class="form-floating mb-3">            
                                                                <label for="floatingInput">Enter your message</label>
                                                                <textarea rows="10" style="height:200px;" class="form-control" id="br__email_message" name="mass_email_content"><?php echo $data['mass_email_content']; ?></textarea>
                                                            </div>  
                                                            <div id="br__form_loader"></div>



                                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i>&nbsp;&nbsp;Save Setting</button>
                                                </div>
                                            </div>
                                        </div>
                                        </button>

                                        <form action="?page=br__lead_page&action=report-mass-email&method=search" method="post" enctype="multipart/form-data">
                                        <h5>Current List</h5> 
                                        <div class="row form-group-login form-settings-updatemenuoption">
                                            <div class="col-6 col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="firstNameLabel">Keyword / Status: </label>
                                                    <div class="input-group mb-2">
                                                    <div class="input-group-prepend"><span class="input-group-text"><span class="fas fa-search"></span></span></div>
                                                    <input class="form-control" name="br__keyword" id="br__keyword" placeholder="First Name, Last Name or Email" type="text" aria-label="First Name, Last Name, Email or Company" value="<?php echo $_POST['br__keyword']; ?>">
                                                    <select class="form-control" name="search_status" id="search_status">
                                                        <option value="">Select Status</option>
                                                        <option value="PENDING">PENDING</option>
                                                        <option value="SENT">SENT</option>
                                                    </select>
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
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Response/Result</th>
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
                                        <p><span id="email<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['email']; ?></span></p>
                                    </td>
                                    <td>
                                        <p><span id="status<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['mass_email']; ?></span></p>
                                    </td>    
                                    <td>
                                        <p><span id="status<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['mass_email_response']; ?></span></p>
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
