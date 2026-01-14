<!-- <nav id="sidebarMenu" class="sidebar col-md-4 col-lg-3 col-xl-2 d-md-block bg-primary text-white collapse"> -->
<nav id="sidebarMenu" class="sidebar d-md-block bg-primary text-white collapse px-4">
  <div class="sidebar-sticky pt-4 mx-auto">
    <div class="user-card d-flex align-items-center justify-content-between justify-content-md-center pb-4">
      <div class="d-flex align-items-center">
        <div class="user-avatar lg-avatar mr-4">
          <img src="<?php if($_SESSION["br__logo"] == "") { echo "views/assets/img/no-image-icon-md.png"; } else { echo $_SESSION["br__logo"]; } ?>" class="card-img-top rounded-circle border-white" alt="Bonnie Green">
        </div>
        <div class="d-block">
          <h2 class="h6">Hi, <?php echo $_SESSION["br__first_name"]; ?> </h2>
          <a href="?page=br__customer_page&action=logout" class="btn btn-secondary btn-xs">
            <span class="mr-2">
              <span class="fas fa-sign-out-alt"></span>
            </span>Sign Out </a>
        </div>
      </div>
      <div class="collapse-close d-md-none">
        <a href="#sidebarMenu" class="fas fa-times" data-toggle="collapse" data-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="true" aria-label="Toggle navigation"></a>
      </div>
    </div>
    <ul class="nav flex-column mt-4"> 
    <?php if($_SESSION["br__customer_id"] <> "") { ?>

        <?php if($nav1__visibility) { ?>
        <li class="nav-item  active ">
          <a href="?page=br__dashboard_page" class="nav-link">
            <span class="sidebar-icon">
              <span class="fas fa-chart-pie"></span>
            </span>
            <span><?php echo $nav1__caption; ?></span>
          </a>
        </li>
        <?php } ?>

        <?php if($nav2__visibility) { ?>
        <li class="nav-item">
          <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#submenu-app1" data-toggle="collapse" data-target="#submenu-app1">
            <span>
              <span class="sidebar-icon">
                <span class="fas fa-hand-holding-usd"></span>
              </span> <?php echo $nav2__caption; ?> </span>
            <span class="link-arrow">
              <span class="fas fa-chevron-right"></span>
            </span>
          </a>
          <div class="multi-level collapse" role="list" id="submenu-app1" aria-expanded="false">
            <ul class="flex-column nav">
              <?php if($nav2_sub1__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__lead_page&action=report">
                  <span><?php echo $nav2_sub1__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav2_sub2__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__lead_page">
                  <span><?php echo $nav2_sub2__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__lead_page&action=report-mass-email&method=search">
                  <span>Mass Email</span>
                </a>
              </li>                
              <?php if($nav2_sub3__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__lead_page&action=sent-emails">
                  <span><?php echo $nav2_sub3__caption; ?></span>
                </a>
              </li>    
              <?php } ?>
              <?php if($nav2_sub4__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__lead_page&action=br__lead_tasks_list">
                  <span><?php echo $nav2_sub4__caption; ?></span>
                </a>
              </li>    
              <?php } ?>
            </ul>
          </div>
        </li>
        <?php } ?>

        <?php if($nav3__visibility) { ?>
        <li class="nav-item">
          <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#submenu-app2" data-toggle="collapse" data-target="#submenu-app2">
            <span>
              <span class="sidebar-icon">
                <span class="fas fa-clipboard-list"></span>
              </span> <?php echo $nav3__caption; ?> </span>
            <span class="link-arrow">
              <span class="fas fa-chevron-right"></span>
            </span>
          </a>
          <div class="multi-level collapse" role="list" id="submenu-app2" aria-expanded="false">
            <ul class="flex-column nav">
              <?php if($nav3_sub1__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__quote_page">
                  <span><?php echo $nav3_sub1__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav3_sub2__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__quote_page&action=report">
                  <span><?php echo $nav3_sub2__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav3_sub3__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__quote_page&action=report&qstatus=quotes-review">
                  <span><?php echo $nav3_sub3__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav5_sub6__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__group&action=report&v=p-model">
                  <span><?php echo $nav5_sub6__caption; ?></span>
                </a>
              </li>
              <?php } ?>   
              <?php if($nav5_sub2__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__questionnaire_category&action=report&v=p-model">
                  <span><?php echo $nav5_sub2__caption; ?></span>
                </a>
              </li>
              <?php } ?>                          
            </ul>
          </div>
        </li>      
        <?php } ?>

        <?php if($nav4__visibility) { ?>
        <li class="nav-item">
          <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#submenu-app4" data-toggle="collapse" data-target="#submenu-app4">
            <span>
              <span class="sidebar-icon">
                <span class="fas fa-user-check"></span>
              </span> <?php echo $nav4_sub1__caption; ?> </span>
            <span class="link-arrow">
              <span class="fas fa-chevron-right"></span>
            </span>
          </a>
          <div class="multi-level collapse" role="list" id="submenu-app4" aria-expanded="false">
            <ul class="flex-column nav">
              <?php if($nav4_sub1__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__customer_page&action=br__customer_myaccount">
                  <span><?php echo $nav4_sub1__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav4_sub2__visibility) { ?>
              <?php if(!$_SESSION["permission"]["addon"]) { ?> 
              <li class="nav-item">
                <a class="nav-link" href="?page=br__customer_page&action=br__customer_myusers">
                  <span><?php echo $nav4_sub2__caption; ?></span>
                </a>
              </li> 
              <?php } ?>             
              <?php } ?>
              <?php if($nav4_sub3__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__billing&action=my-products-services">
                  <span><?php echo $nav4_sub3__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav4_sub4__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="#">
                  <span><?php echo $nav4_sub4__caption; ?></span>
                </a>
              </li>     
              <?php } ?>       
            </ul>
          </div>
        </li> 
        <?php } ?>



        <?php if($nav7__visibility) { ?>
        <li class="nav-item">
          <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#submenu-app7" data-toggle="collapse" data-target="#submenu-app7">
            <span>
              <span class="sidebar-icon">
                <span class="fas fa-user-check"></span>
              </span> <?php echo $nav7__caption; ?> </span>
            <span class="link-arrow">
              <span class="fas fa-chevron-right"></span>
            </span>
          </a>
          <div class="multi-level collapse" role="list" id="submenu-app7" aria-expanded="false">
            <ul class="flex-column nav">
              <?php if($nav7_sub1__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=n7&action=a1">
                  <span><?php echo $nav7_sub1__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav7_sub2__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=n7&action=a1-pages">
                  <span><?php echo $nav7_sub2__caption; ?></span>
                </a>
              </li> 
              <?php } ?>
              <?php if($nav7_sub3__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="https://portal.ndm.one/views/subscribers/ndm/custom/guide.html" target="_blank">
                  <span><?php echo $nav7_sub3__caption; ?></span>
                </a>
              </li> 
              <?php } ?>
            </ul>
          </div>
        </li> 
        <?php } ?>



        <?php if($nav5__visibility) { ?>
        <li class="nav-item">
          <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#submenu-app3" data-toggle="collapse" data-target="#submenu-app3">
            <span>
              <span class="sidebar-icon">
                <span class="fas fa-cog"></span>
              </span> <?php echo $nav5__caption; ?> </span>
            <span class="link-arrow">
              <span class="fas fa-chevron-right"></span>
            </span>
          </a>
          <div class="multi-level collapse" role="list" id="submenu-app3" aria-expanded="false">
            <ul class="flex-column nav">
              <?php if($nav5_sub1__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__admin&action=update_menu_option">
                  <span><?php echo $nav5_sub1__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav5_sub3__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__questionnaire_category&action=report&ctype=ADMIN&v=d-pricing-model">
                  <span><?php echo $nav5_sub3__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav5_sub4__visibility) { ?>
              <li role="separator" class="dropdown-divider mt-4 mb-3 border-blue"></li>
              <?php if($_SESSION["br__type"] == "ADMIN") { ?> 
              <li class="nav-item">
                <a class="nav-link" href="?page=br__admin_questionnaire&action=report&ctype=ADMIN">
                  <span><?php echo $nav5_sub4__caption; ?></span>
                </a>
              </li>
              <?php } ?>
              <?php } ?>
              <?php if($_SESSION["br__type"] == "ADMIN") { ?> 
              <li role="separator" class="dropdown-divider mt-4 mb-3 border-blue"></li>
              <?php } ?>
              <?php if($nav5_sub5__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__quote_page&action=email-template">
                  <span><?php echo $nav5_sub5__caption; ?></span>
                </a>
              </li>
              <?php } ?>
            </ul>
          </div>
        </li>
        <?php } ?>


        <?php if($_SESSION["br__type"] == "ADMIN") { ?> 
        <?php if($nav6__visibility) { ?>
        <li class="nav-item">
          <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#submenu-app6" data-toggle="collapse" data-target="#submenu-app6">
            <span>
              <span class="sidebar-icon">
                <span class="fas fa-user-secret"></span>
              </span> <?php echo $nav6__caption; ?> </span>
            <span class="link-arrow">
              <span class="fas fa-chevron-right"></span>
            </span>
          </a>
          <div class="multi-level collapse" role="list" id="submenu-app6" aria-expanded="false">
            <ul class="flex-column nav">
              <?php if($nav6_sub1__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__customer_page&action=report">
                  </span> <?php echo $nav6_sub1__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav6_sub2__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__logs&action=report">
                  </span> <?php echo $nav6_sub2__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav6_sub3__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__billing&action=transactions">
                  </span> <?php echo $nav6_sub3__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav6_sub4__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__billing&action=currency">
                  </span> <?php echo $nav6_sub4__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav6_sub5__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__billing&action=services-admin">
                  </span> <?php echo $nav6_sub5__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav6_sub6__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__questionnaire&action=report&ctype=ADMIN">
                  </span> <?php echo $nav6_sub6__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav6_sub7__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__questionnaire_category&action=report&ctype=DELETED">
                  </span> <?php echo $nav6_sub7__caption; ?> </span>
                </a>
              </li>
              <?php } ?>
              <?php if($nav6_sub8__visibility) { ?>
              <li class="nav-item">
                <a class="nav-link" href="?page=br__questionnaire&action=report&ctype=DELETED">
                  </span> <?php echo $nav6_sub8__caption; ?> </span>
                </a>
              </li>     
              <?php } ?>         
            </ul>
          </div>
        </li>
        <?php } ?>
        <?php } else { ?> 
          <!--
        <li class="nav-item">
          <a href="?page=br__login" class="nav-link d-flex align-items-center">
            <span class="sidebar-icon">
              <img src="./assets/img/themesberg.svg" height="20" width="20" class="mr-1" alt="Themesberg Logo">
            </span>
            <span>Login</span>
          </a>
        </li> 
      -->
        <?php } } ?>
    </ul>
  </div>
</nav>
<main class="content"> 
<?php if($_SESSION["br__profile_incomplete"]) { ?> 
  <br clear="all" />
  <div id="loader">
    <div class="alert alert-warning" role="alert"> Please complete all the required fields on your profile! &nbsp; <button type="button" class="btn btn-warning" onClick="javascript: window.location='?page=br__customer_page&action=br__customer_myaccount'; ">
        <i class="zmdi zmdi-email"></i>&nbsp;&nbsp;Update Profile </button>
    </div>
  </div> 
<?php } ?>
</main>