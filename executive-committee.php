<?php include("head.php"); ?>
<?php include("header.php"); ?>
<style>
 .gallery {
    display: flex;
    flex-wrap: wrap;
    max-width: 1000px;
    margin: 0 auto;
    justify-content: center;
  }

  .item {
    flex: 0 0 calc(50% - 10px);
    margin: 5px;
    position: relative;
  }

  .item img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 0 auto;
  }

  .caption {
    text-align: center;
    margin-top: 10px;
    color:red;
  }
  .item img {
    height: 400px;
}
</style>
</head>
<body>
<div class="about-company-profile mt-100 mb-76">
<section class="page-title">
    <div class="auto-container">
        <h1>Executive Committee (Hon.)</h1>
    </div>
</section>
</div>
  <div class="container executive">
    <div class="row">
      <div class="col-md-6">
        <div class="item">
            <a href="https://en.wikipedia.org/wiki/Prachi_Tehlan">
              <img src="assets/images/executive/prachi-tehlan.jpg" alt="Image 2">
              <div class="caption">Prachi Tehlan</div>
          </a>
        </div>
      </div>
      <!--<div class="col-md-6">-->
      <!--  <div class="item">-->
      <!--      <a href="https://hi.wikipedia.org/wiki/%E0%A4%B0%E0%A4%BE%E0%A4%AE%E0%A4%A6%E0%A5%87%E0%A4%B5">-->
      <!--        <img src="assets/images/executive/Baba_Ramdev.png" alt="Image 1">-->
      <!--        <div class="caption">Baba Ramdev</div>-->
      <!--    </a>-->
      <!--  </div>-->
      <!--</div>-->
      <div class="col-md-6">
        <div class="item">
              <img src="assets/images/executive/Rajender_Dichpally.jpeg" alt="Image 2">
              <div class="caption">Rajender Dichpally</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="item">
          <img src="assets/images/executive/Sanjay_Nayak.jpg" alt="Image 3">
          <div class="caption">Sanjay Nayak</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="item">
          <img src="assets/images/executive/Sunil_Sharma.jpg" alt="Image 4">
          <div class="caption">Sunil Sharma</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="item">
          <img src="assets/images/executive/Tushar_Deshwal.jpg" alt="Image 5">
          <div class="caption">Tushar Deshwal</div>
        </div>
      </div>
    </div>
  </div>  
  <?php include("foot.php"); ?>
<?php include("footer.php"); ?>  
</body>
</html>
