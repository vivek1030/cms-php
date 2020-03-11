<div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">  
          <a class="navbar-brand brand-logo" href="#">ADMIN</a>
          <a class="navbar-brand brand-logo-mini" href="#">ADMIN</a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-sort-variant"></span>
          </button>
        </div>  
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <span class="nav-profile-name">Profile</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="mdi mdi-settings text-primary"></i>
                Settings
              </a>
              <a class="dropdown-item" href='<?php echo ROOT; ?>/logout'>
                <i class="mdi mdi-logout text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="mdi mdi-home menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/image">
              <i class="mdi mdi-message-image menu-icon"></i>
              <span class="menu-title">Image</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="mdi mdi-circle-outline menu-icon"></i>
              <span class="menu-title">Page</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/addpage">Add Page</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/viewpage">View Page</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-apper" aria-expanded="false" aria-controls="ui-apper">
              <i class="mdi mdi-chart-bubble menu-icon"></i>
              <span class="menu-title">Appearence</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-apper">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/menu">Menu</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/footer">Footer</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-option" aria-expanded="false" aria-controls="ui-apper">
              <i class="mdi mdi-settings menu-icon"></i>
              <span class="menu-title">Setting</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-option">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/sethome">Set Hompage</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/setlogo">Set Logo</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo ROOT;?>/cms-admin/setcss">Custom Css</a></li>
              </ul>
            </div>
          </li>
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
      <?php
            $url = $_SERVER['REQUEST_URI'];
            $sub_url = explode("/",$url);
            if(count($sub_url) > 2 ):
                switch($sub_url[2]){
                   case 'addpage':
                    include "admin/addpage.php";
                   break;
                   case 'viewpage':
                    include "admin/viewpage.php";
                   break;
                   case 'editpage':
                    include "admin/editpage.php";
                   break;
                   case 'menu':
                    include "admin/inc/menu.php";
                   break;
                   case 'image':
                    include "admin/inc/imageview.php";
                   break;
                   case 'footer':
                    include "admin/inc/footermenu.php";
                   break;
                   case 'sethome':
                    include "admin/inc/sethome.php";
                   break;
                   case 'setlogo':
                    include "admin/inc/setlogo.php";
                   break;
                   case 'setcss':
                    include "admin/inc/setcss.php";
                   break;
                   default:
                    echo "no data found";
                    break; 
                }
            endif;
        ?>

      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->