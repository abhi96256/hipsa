<?php
session_start();
if ($_SESSION['variable1'] <> "0kSVLc2LSV") {
    header("Location: https://mudgiltech.com/lms/");
}
?>
<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Mudgil-Tech | Enquiries List</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="./bower_components/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="./bower_components/Ionicons/css/ionicons.min.css">
        <link rel="stylesheet" href="./bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
        <link rel="stylesheet" href="./dist/css/AdminLTE.min.css">
        <link rel="stylesheet" href="./dist/css/skins/_all-skins.min.css">
        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic"> </head>

    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <header class="main-header">
                <!-- Logo -->
                <a href="./index.html" class="logo">
                    <span class="logo-mini"><b>Mudgil-Tech</b>LMS</span>
                    <span class="logo-lg"><b>Mudgil-Tech</b>LMS</span> </a>
                <nav class="navbar navbar-static-top">
                    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </a>
                </nav>
            </header>
            
            <aside class="main-sidebar">
                <section class="sidebar">
                    <ul class="sidebar-menu" data-widget="tree">
                        <!--<li><a href="data_verified.php"><i class="fa fa-th"></i> <span>User Data</span></a></li>-->
                        <li><a href="data-enquiry.php"><i class="fa fa-th"></i> <span>Enquiry Data</span></a></li>
                        <li><a href="data-contact.php"><i class="fa fa-th"></i> <span>Contact Us Data</span></a></li>
						<li><a href="data-development.php"><i class="fa fa-th"></i> <span>Development Data</span></a></li>						
						<li><a href="data-design.php"><i class="fa fa-th"></i> <span>Designing Data</span></a></li>
						<li><a href="data-digital.php"><i class="fa fa-th"></i> <span>Digital Marketing Data</span></a></li>
						<li><a href="data-seo.php"><i class="fa fa-th"></i> <span>SEO Data</span></a></li>
						<li><a href="data-career.php"><i class="fa fa-th"></i> <span>Career Page Data</span></a></li>
						<li><a href="data-blogs.php"><i class="fa fa-th"></i> <span>Blog Post Data</span></a></li>
                        <li><a href="logout.php"><i class="fa fa-th"></i> <span>Logout</span></a></li>
                    </ul>
                </section>
            </aside>