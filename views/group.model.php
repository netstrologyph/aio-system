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
                        <br clear="all" />
                        <h3><?php echo $nav5_sub6__caption; ?> </h3>
                        <?php if($_REQUEST["ctype"] <> "DELETED" && ($_REQUEST["v"] == "p-model" || $_SESSION["br__type"] == "ADMIN")) { ?>
                        <form id="answers_add_form">
                            <div class="card-header border-dark">
                                <input id="ctype" name="ctype" type="hidden" value="<?php echo @$_REQUEST["ctype"]; ?>" />
                                <div class="row form-group-login form-settings-updatemenuoption">
                                    <div class="col-6 col-lg-12">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel"><?php echo $nav5_sub6__caption; ?> <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <input id="br__question_content" name="br__question_content" type="text" class="form-control" placeholder="Enter <?php echo $nav5_sub6__caption; ?> Name" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter <?php echo $nav5_sub6__caption; ?>" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel"><?php echo $nav5_sub6__caption_event_date_time; ?> <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <input id="br__event_date_time" name="br__event_date_time" type="datetime-local" class="form-control" placeholder="Enter <?php echo $nav5_sub6__caption; ?> Name" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter <?php echo $nav5_sub6__caption; ?>" />
                                            </div>
                                        </div>
                                    </div>         
                                    <div class="col-6 col-lg-6">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel"><?php echo $nav5_sub6__caption_event_limit; ?> <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <input id="br__event_max_limit" name="br__event_max_limit" type="text" class="form-control" placeholder="Enter <?php echo $nav5_sub6__caption; ?> Name" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter <?php echo $nav5_sub6__caption; ?>" />
                                            </div>
                                        </div>
                                    </div>                                       
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <br clear="all" /><br clear="all" />
                                            <div id="br__answers_container"></div>
                                            <button id="br__submit" type="button" class="btn btn-primary"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
                                            <?php include("common.processes_container.php"); ?>
                                            <div class="row" id="next"></div>  
                                        </div>
                                    </div>                                                                    
                                </div>
                            </div>    
                        </form>
                        <?php } ?>
                        <div class="card card-body border-light shadow-sm table-wrapper table-responsive pt-0">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th class="border-0"><?php echo $nav5_sub6__caption; ?></th>
                                    <th class="border-0"><?php echo $nav5_sub6__caption_event_date_time; ?></th>
                                    <th class="border-0"><?php echo $nav5_sub6__caption_event_limit; ?></th>
                                    <th class="border-0"><?php echo $nav3__caption; ?></th>
                                    <th class="border-0">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr>
                                        <td width="40%">
                                            <p><span id="question_content<?php echo $temp[$x]['id']; ?>"><?php echo $temp[$x]['question_content']; if($temp[$x]['type'] == "1") { ?> <span class="badge bg-success">Primary</span><?php } ?></span></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['event_date_time']; ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['max_limit']; ?></p>
                                        </td>     
                                        <td>
                                            <p><?php echo $temp[$x]['quotes']; ?></p>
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
                                                    <?php if($_REQUEST["v"] == "p-model" || $_SESSION["br__type"] == "ADMIN") { ?>
                                                        <?php if($_SESSION["br__type"] == "ADMIN") { if($temp[$x]['type'] == "0") { ?>
                                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__primar_form_modal" onClick="javascript: copy_category_id = '<?php echo $temp[$x]['id']; ?>'; "><span class="fas fa-user-shield mr-2"></span> Set Primary</a>
                                                        <?php } else { ?>
                                                            <?php if($nav5_sub2__function_set_primary) { ?><a class="dropdown-item" ><span class="fas fa-user-shield mr-2"></span> Primary </a><?php } ?>
                                                        <?php } } ?>
                                                        <?php if($nav5_sub2__function_edit_name) { ?><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__edit_form_modal" onClick="javascript: edit_model('<?php echo $temp[$x]['id']; ?>'); "><span class="fas fa-plus-circle mr-2"></span>Edit Name</a><?php } ?>
                                                    <?php } ?>
                                                    <a class="dropdown-item" href="?page=br__quote_page&action=report&gid=<?php echo $temp[$x]['id']; ?>"><span class="fas fa-plus-circle mr-2"></span><?php echo $nav3__caption; ?>(<?php echo $temp[$x]['quotes']; ?>)</a>
                                                </div>
                                            </div>

                                            <?php if($_REQUEST["v"] == "p-model" || $_SESSION["br__type"] == "ADMIN") { ?>
                                                <?php if($_REQUEST["ctype"] <> "DELETED" && count($temp) > 1) { ?>
                                                <a href="#" class="text-danger ml-2" title="Delete" data-bs-toggle="modal" data-bs-target="#br__delete_form_modal" onClick="javascript: delete_selection__delete(<?php echo $temp[$x]['id']; ?>); "><span class="fas fa-times-circle"></span></a>
                                            <?php } } ?>
                                        </td>

                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                            <!-- ###################################################################### -->
                            <!-- ####################### end ########################################## -->
                            <!-- ###################################################################### -->
                  
                      

                        <?php include("footer.1.2.php"); ?>
                    </main>
                </div>
            </div>
        </div>


    <script>
        var ctype = '<?php echo $_REQUEST["ctype"]; ?>';
    </script>
    <script type="text/javascript" src="views/assets/js/group_category.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    

    <script src="views/assets/js/scripts.js"></script>
    <script src="views/assets/js/slick.js"></script>
    

    <form id="br__edit_form">
    <div class="modal fade" id="br__edit_form_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <input type="text" class="form-control" name="br__edit_form_text" id="br__edit_form_text" value="" />
                <input type="text" class="form-control" name="br__edit_event_date_time" id="br__edit_event_date_time" value="" />
                <input type="text" class="form-control" name="br__edit_max_limit" id="br__edit_max_limit" value="" />
                <div id="br__edit_form_container"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-primary btn_primary" onClick="javascript: edit_model_save(); " ><i class="fas fa-plus"></i>&nbsp;&nbsp;Save</button>
          </div>
        </div>
      </div>
    </div>
    </form>     

    <form id="br__primar_form">
    <div class="modal fade" id="br__primar_form_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Set to Primary</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__primary_form_container">
                    <div class="alert alert-warning" role="alert">
                      Are you sure you want to set this <?php echo $nav5_sub2__caption; ?> as the new primary. Click YES to continue CLOSE to cancel! 
                    </div>                
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-primary btn_primary" onClick="javascript: set_primary(); " ><i class="fas fa-plus"></i>&nbsp;&nbsp;Yes</button>
          </div>
        </div>
      </div>
    </div>
    </form> 
    
    <form id="br__copy_form">
    <div class="modal fade" id="br__copy_form_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Copy</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__copy_form_container">
                    <div class="alert alert-warning" role="alert">
                      You are about to copy all the pricing under this <?php echo $nav5_sub2__caption; ?>. Click COPY to continue CLOSE to cancel! 
                    </div>                
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-primary btn_primary" onClick="javascript: copy_default(); " ><i class="fas fa-plus"></i>&nbsp;&nbsp;Copy</button>
          </div>
        </div>
      </div>
    </div>
    </form> 

    <form id="br__delete_form">
    <div class="modal fade" id="br__delete_form_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__delete_form_container">
                    <div class="alert alert-danger" role="alert">
                      Are you sure you want to delete this <?php echo $nav5_sub2__caption; ?>?
                    </div>                
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: delete_questionnaire__delete(); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete</button>
          </div>
        </div>
      </div>
    </div>
    </form> 
  
  </body>
</html>




    <!-- Core -->

<!--script src="./vendor/jquery/dist/jquery.min.js"></script>-->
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

<style>
#btn_on_mobile {
    display:none;
}
.f_w {
    width:100%;
}
@media screen and (max-width: 600px) {
    #btn_on_mobile {
        display:block;
    }
    #btn_on_desktop {
        display:none;
    }
}
</style>

<script type="text/javascript">
    $(function(){
        $('.sortable').sortable({
            stop:function()
            {
                var ids = '';
                $('.sortable li').each(function(){
                    id = $(this).attr('id');
                    if(ids=='')
                    {
                        ids = id;
                    }
                    else
                    {
                        ids = ids+','+id;
                    }
                })
                $.ajax({
                    url:'?page=br__questionnaire_category&action=sort',
                    data:'ids='+ids,
                    type:'post',
                    success:function()
                    {
                        //do nothing
                    }
                })
            }
        });
    });
</script>
<script type="text/javascript">
/*!
 * jQuery UI Touch Punch 0.2.3
 *
 * Copyright 2011–2014, Dave Furfero
 * Dual licensed under the MIT or GPL Version 2 licenses.
 *
 * Depends:
 *  jquery.ui.widget.js
 *  jquery.ui.mouse.js
 */
!function(a){function f(a,b){if(!(a.originalEvent.touches.length>1)){a.preventDefault();var c=a.originalEvent.changedTouches[0],d=document.createEvent("MouseEvents");d.initMouseEvent(b,!0,!0,window,1,c.screenX,c.screenY,c.clientX,c.clientY,!1,!1,!1,!1,0,null),a.target.dispatchEvent(d)}}if(a.support.touch="ontouchend"in document,a.support.touch){var e,b=a.ui.mouse.prototype,c=b._mouseInit,d=b._mouseDestroy;b._touchStart=function(a){var b=this;!e&&b._mouseCapture(a.originalEvent.changedTouches[0])&&(e=!0,b._touchMoved=!1,f(a,"mouseover"),f(a,"mousemove"),f(a,"mousedown"))},b._touchMove=function(a){e&&(this._touchMoved=!0,f(a,"mousemove"))},b._touchEnd=function(a){e&&(f(a,"mouseup"),f(a,"mouseout"),this._touchMoved||f(a,"click"),e=!1)},b._mouseInit=function(){var b=this;b.element.bind({touchstart:a.proxy(b,"_touchStart"),touchmove:a.proxy(b,"_touchMove"),touchend:a.proxy(b,"_touchEnd")}),c.call(b)},b._mouseDestroy=function(){var b=this;b.element.unbind({touchstart:a.proxy(b,"_touchStart"),touchmove:a.proxy(b,"_touchMove"),touchend:a.proxy(b,"_touchEnd")}),d.call(b)}}}(jQuery);    
</script>
</body>

</html>