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
                    <h3>Website</h3>
                    <p>Manage Pages</p>
                    <form id="answers_add_form">
                    <div class="card-header border-dark">
                    <input id="ctype" name="ctype" type="hidden" value="<?php echo $_REQUEST["ctype"]; ?>" />
                       <div class="row form-group-login form-settings-updatemenuoption">
                            <div class="col-sm-5">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-sticky-note"></i></span>
                                    </div>
                                    <select class="form-control" name="nav_id" id="nav_id">
                                        <option>Select Navigation Menu</option>
                                        <?php echo $temp2; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-sticky-note"></i></span>
                                    </div>
                                    <input type="text" id="br__question_content" name="br__question_content" class="form-control" placeholder="Enter description" value="" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter description">
                                </div>                                
                            </div>
                            <div class="col-sm-2">
                                <button id="br__submit_pages" type="button" class="btn btn-primary" style="margin-top: 4px !important;"><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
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
                                         <div class="col-9 col-lg-9" style="display: inline-block;">
                                            <div class="accordion-item">
                                               <h2 class="accordion-header" id="heading<?php echo $temp[$x]['id']; ?>">
                                                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $temp[$x]['id']; ?>" aria-expanded="true" aria-controls="collapseOne">
                                                    <?php $num = $x+1; echo $temp[$x]['name']; ?>
                                                  </button>
                                               </h2>
                                               <div id="collapse<?php echo $temp[$x]['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $temp[$x]['id']; ?>" data-bs-parent="#accordionExample" style="">
                                                  <div class="accordion-body">
                                                     <div class="row justify-content-start">
                                                        <input type="hidden" id="br__asc_order<?php echo $temp[$x]['id']; ?>" name="br__asc_order<?php echo $temp[$x]['id']; ?>" class="form-control" value="<?php echo $temp[$x]['asc_order']; ?>" />
                                                        <div class="col-12">
                                                           <div class="form-floating mb-3">
                                                                <label for="floatingInput">Description</label>
                                                                <input type="text" id="br__question_content<?php echo $temp[$x]['id']; ?>" name="br__question_content<?php echo $temp[$x]['id']; ?>" class="form-control" value="<?php echo $temp[$x]['name']; ?>" placeholder="Enter description" data-bs-toggle="tooltip" data-bs-placement="top" title="Description" />
                                                                <label for="floatingInput">Navigation Menu</label>
                                                                <select class="form-control" id="br__nav_id<?php echo $temp[$x]['id']; ?>" name="br__nav_id<?php echo $temp[$x]['id']; ?>">
                                                                    <?php echo $temp[$x]['nav_selected_option']; ?>
                                                                    <?php echo $temp2; ?>
                                                                </select>
                                                           </div>
                                                        </div>
                                                     </div>
                                                  </div>
                                               </div>
                                            </div>
                                         </div>
                                                                                 

                                        <div class="col-2 col-lg-2" id="btn_on_desktop">
                                            <div class="btn-group">
                                                <div>
                                                    <button type="button" class="btn btn-primary btn_red" onClick="javascript: window.location='?page=custom&pid=<?php echo $temp[$x]['id']; ?>&cid=<?php echo $_SESSION["br__customer_id"]; ?>&nid=<?php echo $temp[$x]['nav_id']; ?>'; "><i class="zmdi zmdi-format-list-bulleted"></i></button>
                                                    <button type="button" class="btn btn-primary btn_red" onClick="javascript: window.location='?page=n7&action=a1-content&pid=<?php echo $temp[$x]['id']; ?>'; "><i class="fas fa-clipboard-list"></i></button>
                                                    <button type="button" class="btn btn-danger btn_red" data-bs-toggle="modal" data-bs-target="#br__delete_form_modal" onClick="javascript: delete_selection__delete(<?php echo $temp[$x]['id']; ?>); "><i class="zmdi zmdi-delete"></i></button>
                                                </div>&nbsp;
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
                          <div class="col-sm-10">
                             <div class="form-floating mb-3" >
                                <div class="accordion" id="accordionExample">
                                   <p align="right">
                                      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="br__save_answers" onClick="javascript: answers_update_pages__save_all_changes(); "><i class="zmdi zmdi-check-circle"></i>&nbsp;&nbsp;Save all changes</button>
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


    <script type="text/javascript" src="views/assets/js/n7.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>
        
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
                      Are you sure you want to delete this menu? 
                    </div>                
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: delete_questionnaire__pages__delete(); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete</button>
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
                    url:'?page=n7&action=sort-pages',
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