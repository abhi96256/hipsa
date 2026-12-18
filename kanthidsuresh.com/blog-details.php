<?php include("header.php"); ?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("db.php");
$a = $_GET['url'];
$result = "SELECT * FROM blogs WHERE b_url = '".trim($a)."' ";
if($query = mysqli_query($conn,$result)){
while ($row = mysqli_fetch_assoc($query)) {
$dynamicImageTargetFolder   =  "upload/dynamicImages/";
?>
<div class="blog-details-area mt-100 ">
<div class="container">
<div class="row">
<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
<div class="details-page-wrap">
<div class="single-details-content blog-details-content">
<div class="blog-details-top-img">
<img style="width:100%" src="<?php echo  $dynamicImageTargetFolder.$row['b_img'];?>" alt="">
</div>
<div class="blog-details-meta">
<div class="blog-details-meta-content">
<i class='bx bx-user-circle'></i>
<p>Author: <?php echo $row['bio'];?></p>
</div>
<div class="blog-details-meta-content">
<i class='bx bx-calendar'></i>
<p>Posted Date: <?php echo  date('F d, Y', strtotime($row['post_date']));?></p>
</div>
</div>
<h4><?php echo $row['title'];?></h4>
<p> <?php echo $row['short_desp'];?></p>
</div>
</div>

</div>

</div>



<br>

</div>
</div>


<?php } } ?>
<?php include("footer.php"); ?>