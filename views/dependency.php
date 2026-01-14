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
                        <input type="hidden" value="<?php echo $_REQUEST['category']; ?>" id="br__category_id_add_rule_selected" name="br__category_id_add_rule_selected">
                        <br clear="all" />
                        <h3>Rules</h3>
                        <p>Manage questions/answers dependencies.</p>    

                        <div class="card-header border-dark">
                            <button id="br__submit" type="button" data-bs-toggle="modal" data-bs-target="#br__dependants_add_rule_modal" class="btn btn-primary" onclick="javascript: dependants_container__listing_rule_add('add-button'); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
                        </div>    

                        <div class="card card-body border-light shadow-sm table-wrapper table-responsive pt-0">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th class="border-0">If answer to question...</th>
                                    <th class="border-0">is...</th>
                                    <th class="border-0">Hide...</th>
                                    <th class="border-0">Question/Menu Item</th>
                                    <!--<th class="border-0">Pricing Model</th>-->
                                    <th class="border-0">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php for ($x = 0; $x< count($temp); $x++) { ?>
                                    <tr id="tr_id<?php echo $temp[$x]['id']; ?>">
                                        <td>
                                            <p><?php echo $temp[$x]['question_content']; ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['answer_content']; ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['hide_content']; ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $temp[$x]['type']; ?></p>
                                        </td>                                        
                                        <!--
                                        <td>
                                            <p><?php echo $temp[$x]['question_content_cat']; ?></p>
                                        </td>                                        
                                        -->
                                        <td>
                                            <!--
                                            <div class="btn-group">
                                                <button class="btn text-dark dropdown-toggle dropdown-toggle-split m-0 p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <span class="icon icon-sm">
                                                                <span class="fas fa-ellipsis-h icon-dark"></span>
                                                            </span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onclick="javascript: dependants_container__listing(<?php echo $temp[$x]['hide_content_id']; ?>,<?php echo $temp[$x]['answer_id']; ?>,'','<?php echo $temp[$x]['category_id']; ?>'); "><span class="fas fa-user-shield mr-2"></span>Edit</a>
                                                </div>
                                            </div>
                                            -->
                                            <a href="#" class="text-danger ml-2" title="Delete" data-bs-toggle="modal" data-bs-target="#br__delete_form_modal" onClick="javascript: br__dependency_delete_form('<?php echo $temp[$x]['selected_dependency_id']; ?>'); "><span class="fas fa-times-circle"></span></a>

                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                            <!--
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
                            -->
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
    <script type="text/javascript" src="views/assets/js/questionnaire.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    

    <script src="views/assets/js/scripts.js"></script>
    <script src="views/assets/js/slick.js"></script>
    
    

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
                      Are you sure you want to delete this rule? 
                    </div>                
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: delete_dependency__delete(); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete</button>
          </div>
        </div>
      </div>
    </div>
    </form> 
        

    <form id="br__dependants_add_rule_form">
    <input type="hidden" name="category_id" value="<?php echo $_REQUEST["category"]; ?>" />
    <div class="modal fade" id="br__dependants_add_rule_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Rules</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__dependants_add_rule_container">
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: dependants_container__add_rules_new('<?php echo $_REQUEST["ctype"]; ?>'); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add</button>
          </div>
        </div>
      </div>
    </div>
    </form>   

    <form id="br__dependants_form">
    <input type="hidden" name="category_id" value="<?php echo $_REQUEST["category"]; ?>" />
    <div class="modal fade" id="br__dependants_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Rules</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
                <div id="br__dependants_container">
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="zmdi zmdi-close-circle"></i>&nbsp;&nbsp;Close</button>
            <button type="button" class="btn btn-danger btn_red" onClick="javascript: dependants_container__delete('<?php echo $_REQUEST["ctype"]; ?>'); " ><i class="zmdi zmdi-delete"></i>&nbsp;&nbsp;Delete Selected</button>
            <button type="button" class="btn btn-primary btn-blue_" onClick="javascript: dependants_container__add_new('<?php echo $_REQUEST["ctype"]; ?>'); "><i class="zmdi zmdi-plus-circle"></i>&nbsp;&nbsp;Add Another</button>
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



    <script>
        var ctype = '<?php echo $_REQUEST["ctype"]; ?>';
    </script>
    <script type="text/javascript" src="views/assets/js/questionnaire.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>    

    <script src="views/assets/js/scripts.js"></script>
    <script src="views/assets/js/slick.js"></script>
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
                    url:'?page=br__questionnaire&action=sort',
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