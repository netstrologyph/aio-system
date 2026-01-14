<?php include("lib/conf.php"); ?>
<?php 
    $temp = $data['result_data']; 
    $temp2 = $data['result_options']; 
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
                        <br clear="all" />

                            <!-- ###################################################################### -->
                            <!-- ####################### content ###################################### -->
                            <!-- ###################################################################### -->
                    <h3>Update Menu Options</h3>
                    <p>Decide what options appear under which level of your pricing structure</p>
                    <form id="answers_add_form">
                    <div class="card-header border-dark">
                    <input id="ctype" name="ctype" type="hidden" value="<?php echo $_REQUEST["ctype"]; ?>" />
                    <input type="hidden" id="br__asc_order" name="br__asc_order" class="form-control" value="" />
                    <input type="hidden" id="br__type" name="br__type" class="form-control" value="Checkboxes" />
                    <input type="hidden" id="br__answer_content_add0" name="br__answer_content_add0" class="form-control" value="Bronze" />
                    <input type="hidden" id="br__answer_content_add1" name="br__answer_content_add1" class="form-control" value="Silver" />
                    <input type="hidden" id="br__answer_content_add2" name="br__answer_content_add2" class="form-control" value="Gold" />
                       <div class="row form-group-login form-settings-updatemenuoption">
                                    <div class="col-12 col-lg-12" style="display: none;">
                                        <div class="form-group">
                                            <label class="form-label" for="firstNameLabel">Pricing Model <span class="text-danger">*</span> <?php if($_SESSION["br__type"] == "ADMIN") { ?>(<a href="?page=br__questionnaire_category&action=report<?php if($_REQUEST["ctype"]=="ADMIN") { ?>&ctype=ADMIN<?php } ?>">Manage Pricing Model</a>)<?php } ?></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="far fa-sticky-note"></i></span>
                                                </div>
                                                <select id="br__category_id" name="br__category_id" class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category" onchange="javascript: window.location='?page=br__admin_questionnaire&action=report&ctype=<?php echo $_REQUEST["ctype"]; ?>&category='+this.value; ">
                                                    <option value="">Select Pricing Model</option>
                                                    <?php echo $temp[0]['category_options']; ?>
                                                    <option value="Any">Any</option>
                                                </select>                                                
                                            </div>
                                        </div>
                                    </div>                          
                            <div class="col-sm-12">
                                <span class="badge rounded-pill bg-info text-dark">Menu Level:</span><br>&nbsp;&nbsp;&nbsp;

                                  <input class="form-check-input" type="checkbox" value="1" id="br__answer_value_add0" name="br__answer_value_add0">
                                  <label class="form-check-label" for="inlineCheckbox1" style="margin-right: 30px;"><small><?php echo $temp2[0]['menu_option1']; ?></small></label>

                                  <input class="form-check-input" type="checkbox" value="1" id="br__answer_value_add1" name="br__answer_value_add1">
                                  <label class="form-check-label" for="inlineCheckbox2" style="margin-right: 30px;"><small><?php echo $temp2[0]['menu_option2']; ?></small></label>

                                  <input class="form-check-input" type="checkbox" value="1" id="br__answer_value_add2" name="br__answer_value_add2">
                                  <label class="form-check-label" for="inlineCheckbox2"><small><?php echo $temp2[0]['menu_option3']; ?></small></label>
                            </div>
                            <div class="col-sm-6">
                                            <label class="form-label" for="firstNameLabel">Description <span class="text-danger">*</span></label>
                                            <div class="input-group mb-4">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="far fa-sticky-note"></i></span>
                                                </div>
                                                <input type="text" id="br__question_content" name="br__question_content" class="form-control" placeholder="Enter description" value="" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter description">
                                            </div>                                
                            </div>
                            <div class="col-sm-2">
                                <button id="br__submit" type="button" class="btn btn-primary" style="margin-top: 4px !important;"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
                            </div>
                            <?php include("common.processes_container.php"); ?>
                       </div>
                    </div>   
                    </form>




                    <form id="answers_update_form">
                    <div class="card card-body bg-white border-light">
                       <div class="accordion" id="accordionExample">
                            <ul class="sortable" style="list-style-type: none;">
                               <?php for ($x = 0; $x< count($temp); $x++) { ?>
                               <li id="<?php echo $temp[$x]['id']; ?>">
                                <input type="hidden" id="br__type<?php echo $temp[$x]['id']; ?>" name="br__type<?php echo $temp[$x]['id']; ?>" value="Checkboxes">
                                  <div id="items_container<?php echo $temp[$x]['id']; ?>">
                                      <div class="row">
                                          <div class="col-1 col-lg-1" id="btn_on_desktop" style="display: inline-block; text-align: right;"><span style="cursor: move;"><i class="zmdi zmdi-unfold-more"></i></span></div>
                                         <div class="col-10 col-lg-10" style="display: inline-block;">
                                            <div class="accordion-item">
                                               <h2 class="accordion-header" id="heading<?php echo $temp[$x]['id']; ?>">
                                                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $temp[$x]['id']; ?>" aria-expanded="true" aria-controls="collapseOne">
                                                    <?php $num = $x+1; echo $temp[$x]['question_content']; ?>
                                                  </button>
                                               </h2>
                                               <div id="collapse<?php echo $temp[$x]['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $temp[$x]['id']; ?>" data-bs-parent="#accordionExample" style="">
                                                  <div class="accordion-body">
                                                     <div class="row justify-content-start">
                                                        <input type="hidden" id="br__asc_order<?php echo $temp[$x]['id']; ?>" name="br__asc_order<?php echo $temp[$x]['id']; ?>" class="form-control" value="<?php echo $temp[$x]['asc_order']; ?>" />
                                                        <div class="col-12">
                                                           <div class="form-floating mb-3">
                                                                <label for="floatingInput">Description</label>
                                                                <input type="text" id="br__question_content<?php echo $temp[$x]['id']; ?>" name="br__question_content<?php echo $temp[$x]['id']; ?>" class="form-control" value="<?php echo $temp[$x]['question_content']; ?>" placeholder="Enter description" data-bs-toggle="tooltip" data-bs-placement="top" title="Description" />
                                                           </div>
                                                        </div>
                                                        <div class="col-5" style="display: none;">
                                                                <div class="form-floating mb-5">
                                                                    <label for="floatingInput">Pricing Model*</label>
                                                                    <select id="br__category_id<?php echo $temp[$x]['id']; ?>" name="br__category_id<?php echo $temp[$x]['id']; ?>" class="form-control" placeholder="Select type*" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category*">
                                                                        <option value="">Select Category</option>
                                                                        <?php echo $temp[$x]['category_id']; ?>
                                                                    </select>
                                                                </div>   
                                                        </div>
                                                        <!--
                                                        <div class="col-1">
                                                            <button type="button" class="btn btn-outline-secondary btn_red" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onClick="javascript: dependants_container__listing(<?php echo $temp[$x]['id']; ?>,<?php echo $temp[$x]['id']; ?>,'<?php echo $_REQUEST['category']; ?>'); ">Hide</button>
                                                        </div>
                                                        -->
                                                     </div>
                                                     <div class="row justify-content-start">
                                                        <div class="col-12">
                                                           <div id="br__answers_container4">
                                                              <div class="row justify-content-start">
                                                                    <div id="br__answers_container<?php echo $temp[$x]['id']; ?>">
                                                                        <?php echo $temp[$x]['ans']; ?>
                                                                        
                                                                        <div id="btn_on_mobile"  style="text-align:right">
                                                                            <br clear="all" />
                                                                            <div class="btn-group">
                                                                                <div>
                                                                                    <button type="button" class="btn btn-primary btn_red" data-bs-toggle="modal" data-bs-target="#br__delete_form_modal" onClick="javascript: delete_selection__delete(<?php echo $temp[$x]['id']; ?>); "><i class="zmdi zmdi-delete"></i></button>
                                                                                </div>
                                                                                <!--
                                                                                <?php if($temp[$x-1]['asc_order_list'] <> "") { ?>
                                                                                <div id="answers_update__move_loader_top<?php echo $temp[$x]['asc_order_list']; ?>">
                                                                                    <button type="button" class="btn btn-primary" onClick="javascript: answers_update__move('top', <?php echo $temp[$x]['asc_order_list']; ?>, <?php echo $temp[$x-1]['asc_order_list']; ?>, '<?php echo $_REQUEST["ctype"]; ?>'); "><i class="zmdi zmdi-caret-up-circle"></i></button>
                                                                                </div>&nbsp;
                                                                                <?php } ?>
                                                                                <?php if($temp[$x+1]['asc_order_list'] <> "") { ?>
                                                                                <div id="answers_update__move_loader_bot<?php echo $temp[$x]['asc_order_list']; ?>">
                                                                                    <button type="button" class="btn btn-primary" onClick="javascript: answers_update__move('bot', <?php echo $temp[$x]['asc_order_list']; ?>, <?php echo $temp[$x+1]['asc_order_list']; ?>, '<?php echo $_REQUEST["ctype"]; ?>'); "><i class="zmdi zmdi-caret-down-circle"></i></button>
                                                                                </div>
                                                                                <?php } ?>                                                                        
                                                                                ?-->
                                                                            </div>  
                                                                        </div>
                                                                                                                                                                                                          
                                                                    </div>                                                            
                                                              </div>
                                                           </div>
                                                        </div>
                                                     </div>
                                                  </div>
                                               </div>
                                            </div>
                                         </div>
                                        <div class="col-1 col-lg-1" id="btn_on_desktop">
                                            <div class="btn-group">
                                                <div>
                                                    <button type="button" class="btn btn-primary btn_red" data-bs-toggle="modal" data-bs-target="#br__delete_form_modal" onClick="javascript: delete_selection__delete(<?php echo $temp[$x]['id']; ?>); "><i class="zmdi zmdi-delete"></i></button>
                                                </div>&nbsp;
                                                <!--
                                                <?php if($temp[$x-1]['asc_order_list'] <> "") { ?>
                                                <div id="answers_update__move_loader_top<?php echo $temp[$x]['asc_order_list']; ?>">
                                                    <button type="button" class="btn btn-primary" onClick="javascript: answers_update__move('top', <?php echo $temp[$x]['asc_order_list']; ?>, <?php echo $temp[$x-1]['asc_order_list']; ?>, '<?php echo $_REQUEST["ctype"]; ?>'); "><i class="zmdi zmdi-caret-up-circle"></i></button>
                                                </div>&nbsp;
                                                <?php } ?>
                                                <?php if($temp[$x+1]['asc_order_list'] <> "") { ?>
                                                <div id="answers_update__move_loader_bot<?php echo $temp[$x]['asc_order_list']; ?>">
                                                    <button type="button" class="btn btn-primary" onClick="javascript: answers_update__move('bot', <?php echo $temp[$x]['asc_order_list']; ?>, <?php echo $temp[$x+1]['asc_order_list']; ?>, '<?php echo $_REQUEST["ctype"]; ?>'); "><i class="zmdi zmdi-caret-down-circle"></i></button>
                                                </div>
                                                <?php } ?>
                                                ?-->
                                            </div>
                                        </div>
                                      </div>
                                  </div>
                                </li>  
                                <?php $counter++; } ?>
                            </ul>





                       </div>
                       <br clear="all">
                       <div class="row justify-content-start">
                              <div class="col-sm-4">
                                 <div id="save_all_changes_loader">
                                 </div>
                              </div>
                              <div class="col-sm-3">
                                <!--
                                 <div class="form-floating mb-3">
                                    <div class="accordion" id="accordionExample">
                                       <p align="right">
                                                    <?php if($_REQUEST["ctype"] <> "ADMIN") { ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#br__reset_to_default"><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Reset to default</button><?php } ?>
                                       </p>
                                    </div>
                                 </div>
                             -->
                              </div> 
                          <div class="col-sm-3">
                             <div class="form-floating mb-3" >
                                <div class="accordion" id="accordionExample">
                                   <p align="right">
                                      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="br__save_answers" onClick="javascript: answers_update__save_all_changes('<?php echo $_REQUEST["ctype"]; ?>'); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save all changes</button>
                                   </p>
                                </div>
                             </div>
                          </div>
                          <div class="col-2"></div>
                       </div>
                    </div>   
                    </form>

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
    <script type="text/javascript" src="views/assets/js/admin.questionnaire.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>
    
    <form id="br__reset_to_default_form">
    <div class="modal fade" id="br__reset_to_default" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Reset</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__delete_form_container">
                    <div class="alert alert-danger" role="alert">
                      You are about to delete all your questions and replace with the admin default questions. Click RESET to continue CLOSE to cancel! 
                    </div>                
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: reset_questionnaire__to_default(); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Reset</button>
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
                      Are you sure you want to delete this menu option? 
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
        
    <form id="br__dependants_form">
    <div class="modal fade" id="br__dependants_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Dependants</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__dependants_container">
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: dependants_container__delete(); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete all selected</button>
            <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: dependants_container__add_new(); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
          </div>
        </div>
      </div>
    </div>
    </form> 


<style>
#btn_on_mobile {
    display:none;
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
                    url:'?page=br__admin_questionnaire&action=sort',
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

    <!-- Core -->
<!--<script src="./vendor/jquery/dist/jquery.min.js"></script>-->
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