<?php include("header.php"); ?>
<input type="hidden" name="site_url_js" id="site_url_js" value="https://www.kanthidsuresh.com/">
    <div id="wrapper">
        <link href="wp-content/themes/pmindia2015/bootstrap/css/bootstrap.css" rel="stylesheet" media="all">
<style type="text/css">
	.top-logo{
		display: none;
	}
	/* changed */
	.sound-cloud-mann-ki-baat-read {
		float: right;
		margin-right: 24%;
		height: 34px;
    		padding: 5px 20px;
    		margin-top: 6px;
    margin-bottom: 10px;
     cursor: pointer;
	}
	

	.sound-cloud-mann-ki-baat-play{
			margin-left: 23%;
    		height: 34px;
    		padding: 5px 20px;
    		margin-top: 6px;
    margin-bottom: 10px;
    cursor: pointer;
	}
	.img-frame img {
		width: 100%;
	}
.footer-wrapper {display:none}
.mkb-news-wrapper{min-height:285px;}
</style>

<section class="wrapper inner-banner-wrapper">
    	         <div class="mkb-banner  wow fadeIn animated" >
          <img src="assets/images/kanthi-blog.jpeg" class="mkb-img">
         </div>
       <!-- <h3 class="sub-page-title">Mann Ki Baat</h3>-->
	</section>
<section class="wrapper mkb-container">
  <div class="mkb_latest_mannkibaat">
     <?PHP /* <p class="mann-ki-baat-latest-title">Latest Blogs</p>
      <div class="video_section_content" id="video_section_id_content">
       <div class="video_section video-container" id="video_section_id">
           <!--<iframe src="https://www.youtube.com/embed/-Sb6uW_ReH0" width="901" height="507" frameborder="0" allowfullscreen="allowfullscreen"><span data-mce-type="bookmark" style="display: inline-block; width: 0px; overflow: hidden; line-height: 0;" class="mce_SELRES_start">﻿</span></iframe>       </div>-->
            <iframe width="901" height="507" src="https://www.youtube.com/embed/kM7hR7yerhk" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div>
  </div>
  <div style="clear:both;"></div>*/?>
  
<div class="blog-area mt-100 mb-76">
<div class="container">
<div class="row">
<div class="col-xl-12 col-lg-12 col-sm-12 col-12">
<div class="section-title text-center">
<div class="title-dot-style-wrap">
<div class="section-title-dot section-title-left-dot ">
<span></span>
<span></span>
<span></span>
</div>
<div class="section-title-dot section-title-right-dot">
<span></span>
<span></span>
<span></span>
</div>
</div>
<h2>--- Check Our Recent Blogs ---</h2>
</div>
</div>
</div>
<div class="row mt-50">
    
<?php 
include("db.php");

$sql = "SELECT * FROM blogs WHERE isDeleted='0' and status ='1' ORDER BY  post_date desc";

// $result = mysqli_query($conn, $sql);


if($result = mysqli_query($conn, $sql)){
    
    
while ($row = mysqli_fetch_assoc($result)) {
    
// print_r($row);	
	$dynamicImageTargetFolder   =  "upload/dynamicImages/";
?>
<div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
<div class="blog-box-wrap">
<div class="blog-image img-height">
<a href="blog-details?url=<?php echo $row['b_url']; ?>"><img src="<?php echo  $dynamicImageTargetFolder.$row['b_img'];?>" alt=""></a>
</div>
<div class="blog-content">
<div class="blog-date text-center">
<!--<i class="far fa-calendar-alt"></i>-->
<span><?php echo  date('F d, Y', strtotime($row['post_date']));?></span>
</div>
<div class="blog-title text-center">
<a href="blog-details?url=<?php echo $row['b_url']; ?>"><h4><?php echo $row['title'];?></h4></a>
</div>
<div class="blog-social">
<!--<ul>-->
<!--<li><a href="#"><i class='bx bx-share-alt'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-facebook'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-instagram'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-linkedin'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-twitter'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-pinterest-alt'></i></a></li>-->
<!--</ul>-->
<a href="blog-details.php?url=<?php echo $row['b_url']; ?>"><span><i class="flaticon-right-arrow float-right"></i></span></a>
</div>
</div>
</div>
</div>
<!--<div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 wow animate fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">-->
<!--<div class="blog-box-wrap">-->
<!--<div class="blog-image">-->
<!--<a href="blog-details.php"><img src="assets/images/blog/blog-img-2.png" alt=""></a>-->
<!--</div>-->
<!--<div class="blog-content">-->
<!--<div class="blog-date text-center">-->
<!--<i class="far fa-calendar-alt"></i>-->
<!--<span>Novembar 16, 2021</span>-->
<!--</div>-->
<!--<div class="blog-title text-center">-->
<!--<a href="blog-details.php"><h4>A great design can change your thinking within a few minutes.</h4></a>-->
<!--</div>-->
<!--<div class="blog-social">-->
<!--<ul>-->
<!--<li><a href="#"><i class='bx bx-share-alt'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-facebook'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-instagram'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-linkedin'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-twitter'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-pinterest-alt'></i></a></li>-->
<!--</ul>-->
<!--<a href="blog-details.php"><span><i class="flaticon-right-arrow"></i></span></a>-->
<!--</div>-->
<!--</div>-->
<!--</div>-->
<!--</div>-->
<!--<div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 wow animate fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">-->
<!--<div class="blog-box-wrap">-->
<!--<div class="blog-image">-->
<!--<a href="blog-details.php"><img src="assets/images/blog/blog-img-3.png" alt=""></a>-->
<!--</div>-->
<!--<div class="blog-content">-->
<!--<div class="blog-date text-center">-->
<!--<i class="far fa-calendar-alt"></i>-->
<!--<span>Novembar 16, 2021</span>-->
<!--</div>-->
<!--<div class="blog-title text-center">-->
<!--<a href="blog-details.php"><h4>Vero eos et accusamus et iusto odio dignissimos ducimus qui.</h4></a>-->
<!--</div>-->
<!--<div class="blog-social">-->
<!--<ul>-->
<!--<li><a href="#"><i class='bx bx-share-alt'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-facebook'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-instagram'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-linkedin'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-twitter'></i></a></li>-->
<!--<li><a href="#"><i class='bx bxl-pinterest-alt'></i></a></li>-->
<!--</ul>-->
<!--<a href="blog-details.php"><span><i class="flaticon-right-arrow"></i></span></a>-->
<!--</div>-->
<!--</div>-->
<!--</div>-->
<!--</div>-->

<?php } } ?>
</div>
</div>
</div>	
</section>	
<!-- Modal -->
<script type="text/javascript" src="wp-content/themes/pmindia2015/bootstrap/js/bootstrap.js"></script>
<script type="text/javascript" src="wp-content/themes/pmindia2015/js/mannKiBaat.js"></script>

</div><!--#wrapper from header-->
<?php include("footer.php"); ?>