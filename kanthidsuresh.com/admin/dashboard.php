<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php
 include('include/header.php');
 $blogCount        = $commonFunctions->rowsNotDeletedStatus("blogs","1");
 $pagesCount        = $commonFunctions->rowsNotDeletedStatus("pages","1");

?>
<style type="text/css">
  .tile-stats .icon   
  {
    color: currentColor !important;
  }
</style>
<!-- page content -->   
<div class="right_col" role="main">
  <div class="">
    <div class="row top_tiles">
      <?php if(isset($blogCount)): ?>
        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
          <a href="view_blog.php">
            <div class="tile-stats">
              <div class="icon"><i class="fa fa-book"></i></div>
              <div class="count"><?=$blogCount ; ?></div>            
              <h3>Blogs</h3>                  
            </div>
          </a>
        </div>
      <?php endif ; ?>
      

      
      
    </div>
  </div>
</div>
<!-- /page content -->
<?php include('include/footer.php'); ?>
