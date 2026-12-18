<div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="dashboard.php" class="site_title" style="padding-top: 5px; height: 100%; background: white;">
              </a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->

            <?php if(isset($adminProfilePic) && isset($adminName) && null!=$adminName && $adminProfilePic!=NULL) : ?>
              <div class="profile clearfix">
                <div class="profile_pic">
                  <a href="my_profile.php"> <img src="<?php if(!empty($adminProfilePic)) {echo $dynamicImageTargetFolder?><?php echo $adminProfilePic; }else{ echo $staticImageTargetFolder."admin.png"; } ?>" alt="..." class="img-circle profile_img" style=" width:87%;height: 55px;">
                </div>
                    <div class="profile_info">
                      <span>Welcome,</span>
                        <h2><?php echo $adminName;?></h2>
                    </div>
                  </a>  
              </div>
            <?php endif;?>

            <!-- /menu profile quick info -->

            <br />

            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <h3>&nbsp;</h3>
                <ul class="nav side-menu">
                  <!-- start menu list -->
                  <li class=""><a href="dashboard.php"><i class="fa fa-desktop"></i> Dashboard </a></li>
                  
                  <li>
                    <a><i class="fa fa-book"></i>Blog<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="view_blog.php">View</a></li>
                    </ul>
                  </li>
                  
           <?php /*       <li>
                    <a><i class="fa fa-book"></i>Banners<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="view_banner.php">View</a></li>
                    </ul>
                  </li>
                  
                      <li>
                    <a><i class="fa fa-file-text-o"></i>Other Pages<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="view_pages.php">View</a></li>
                    </ul>
                  </li> */ ?>

                
                </ul>
              </div>             
            </div>
            <!-- /sidebar menu -->

           
          </div>
        </div>