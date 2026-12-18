<?php 
  if(session_id() == ""){session_start();}
  if(isset($_SESSION['userName']))
  {
    header('location:dashboard.php');
  }

  include('class/DatabaseConnections.php');
  include('class/Common.php');

  $power                     =  DatabaseConnections::connection();
  $commonFunctions           =  new Common();

  $settingRecords            =  $commonFunctions->tableByColumnStatus("favicon,adminIndexBgImage,id","setting","");

  $staticImageTargetFolder   = "staticImages/";
  $dynamicImageTargetFolder  = "../upload/dynamicImages/";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="shortcut icon" type="image/*" href="
    <?php 
      if(isset($settingRecords) && $settingRecords['favicon']!=NULL){echo $dynamicImageTargetFolder.$settingRecords['favicon'];}
    ?>" sizes="16*16" />
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ADMIN lOGIN FORM</title>

    <!-- Bootstrap -->
    <link href="vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- Animate.css -->
    <link href="vendors/animate.css/animate.min.css" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="build/css/custom.min.css" rel="stylesheet">
  </head>
  <body class="login" style="background: url(
    <?php 
      if(isset($settingRecords) && $settingRecords['adminIndexBgImage']!=NULL)
        {
          echo $dynamicImageTargetFolder.$settingRecords['adminIndexBgImage'];
        }
    ?>
    );
  ">
    <div>
      <a class="hiddenanchor" id="signup"></a>
      <a class="hiddenanchor" id="signin"></a>
      <div class="login_wrapper">
        <div class="animate form login_form">
          <section class="login_content">
            <form action="query.php?operation=login" method="post" id="loginfrm">
              <h1>Login Form</h1>
                <div>

                <input type="text" class="form-control" id="userName" name="userName" placeholder="Enter Your User Name..." required title="Enter Your User Name."  />
              </div>
              <div>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Your Password..." title="Enter Your Password."  required />
              </div>
             <div>
               <input type="submit" style="margin-left: 0px;" class="btn btn-primary submit form-control col-md-8" value="Log in" />
               <span>
                 <!-- <a style="margin-right: 32px;font-size: 16px;color:black;" class='fa fa-lock' href="forgotpass.php">&nbsp Forgot password?</a>
                 <a style="margin-right: 32px;font-size: 14px;color:black;" class='fa fa-lock' href="forgot_username.php">&nbsp Forgot Username?</a> -->
               </span>
             </div>
             <p  style="color:red;" id="error" class="col-md-12"><?php $commonFunctions->sessionMessage("login_check");?></p>
             <p class="col-md-12"><?php $commonFunctions->sessionMessage("message");?></p>
             <p><?php $commonFunctions->sessionMessage("changeMsg");?></p>
             <p><?php $commonFunctions->sessionMessage("userNameMsg");?></p>
              <div class="clearfix"></div>
            </form>
          </section>
        </div>
      </div>
    </div>
  </body>
</html>
<script language="javascript">
document.addEventListener('contextmenu', event => event.preventDefault());
</script>
