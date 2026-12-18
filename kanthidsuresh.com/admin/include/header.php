<?php 
  if(session_id() == ""){session_start();}
  date_default_timezone_set('Asia/Kolkata');

  if(!isset($_SESSION['userName']))
  {
    echo '<script>window.location="index.php";</script>';
  }
  include       'class/DatabaseConnections.php' ;
  include       'class/Common.php' ;
  include       'class/Display.php' ;
  $staticImageTargetFolder         =   "staticImages/";
  $dynamicImageTargetFolder        =   "../upload/dynamicImages/";
  $dynamicFileTargetFolder         =   "../upload/otherFiles/";
  // $dbc                             =   DatabaseConnections::connection();
  $dbc                             =   new DatabaseConnections();
  $dbc                             =   $dbc->connection();
  $commonFunctions                 =   new Common();
  $display                         =   new Display();

  $adminColumnNames                = "profilePic,userName,name,emailId";
  $adminTableName                  = "admin";
  $adminId                         = $_SESSION['id'];
  $adminFetchedData                = $commonFunctions->tableByIdColumnStatus($adminId,$adminColumnNames,$adminTableName,"");
  $settingRecords                  = $commonFunctions->tableByColumnStatus("favicon,id","setting","");

  $adminProfilePic                 = "";
  $adminUserName                   = "";
  $adminName                       = "";
  $adminEmailId                    = ""; 

  if(isset($adminFetchedData))
  { 
    $adminProfilePic               = $adminFetchedData['profilePic'];
    $adminUserName                 = $adminFetchedData['userName'];
    $adminEmailId                  = $adminFetchedData['emailId']; 
    $adminName                     = $adminFetchedData['name'];
  }

  if($adminUserName!=$_SESSION['userName'])
  {
    unset($_SESSION['userName']);
    unset($_SESSION['id']);
    $_SESSION['userNameMsg']  = "<span style='color:red;font-size: 21px;'class='fa fa-check'>&nbsp Username changed successfully ! Login with new details.</span>";
    header("Location:index.php");
  }

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include("page_title.php");?>

    <!-- Bootstrap -->
    <link rel="icon" type="image/*" href="
    <?php 
      if(isset($settingRecords) && $settingRecords['favicon']!=NULL){echo $dynamicImageTargetFolder.$settingRecords['favicon'];}
    ?>">
    <link href="vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendors/mycss.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="vendors/icheck/skins/flat/green.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="build/css/custom.min.css" rel="stylesheet">
    <!-- Switchery -->
    <link href="vendors/switchery/dist/switchery.min.css" rel="stylesheet">
    <!-- bootstrap-daterangepicker -->
    <link href="vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- Include Bootstrap Datepicker -->
    <link rel="../stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.min.css" />
    <link rel="../stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.min.css" />
    <link rel="../stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/awesomplete/1.1.2/awesomplete.min.css" />
    <link rel="stylesheet" href="css/bootstrap-datepicker3.css"/>
    <link rel="../stylesheet" href="css/sweetalert.css" />
    <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.min.js"></script>
        <!-- Custom Theme Style -->
    <script type="text/javascript" src="ckeditor/ckeditor.js"></script>
    <!-- SWEETALERT  -->
    <!-- <link href="https://cdn.jsdelivr.net/sweetalert2/6.0.0/sweetalert2.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/sweetalert2/6.0.0/sweetalert2.js"></script> -->
    <link rel="stylesheet" href="sweetAlert/sweetalert2.min.css">
    <script src="sweetAlert/sweetalert2.js"></script>
    <!-- <script src="js/jquery.smartmenus.js" ></script> -->
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
        <?php include("menu.php"); ?>
        <div class="top_nav">
          <div class="nav_menu">
            <nav>
              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>
              <ul class="nav navbar-nav navbar-right">
                <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    <?php if(isset($adminProfilePic) && $adminProfilePic!=""): ?>
                      <img style="height: 40px;width: 46px;" src="<?php if(!empty($adminProfilePic)) {echo $dynamicImageTargetFolder?><?=$adminProfilePic; }else{ echo $staticImageTargetFolder."admin.png"; } ?>" alt="">
                    <?php endif ; ?>
                    <span class=" fa fa-angle-down"></span>
                  </a>
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                   
                    <li><a href="query.php?operation=logout"><i class="fa fa-power-off pull-right" style="color:red;"></i> Log Out</a></li>
                    <!-- <li><a href="view_personal_mail.php"><i class="fa fa-question-circle pull-right"></i>Help</a></li> -->
                  </ul>
                </li>
              </ul>
            </nav>
          </div>
        </div>
         