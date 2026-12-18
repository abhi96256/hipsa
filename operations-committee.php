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
        <h1>Operations Committee</h1>
    </div>
</section>
</div>
  <div class="container executive">
    <div class="row">
      <div class="col-md-4">
        <div class="item">
          <img src="assets/images/operations/KARTHIK_DAMMU.jpg" alt="Image 1">
          <div class="caption">KARTHIK DAMMU</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="item">
          <img src="assets/images/operations/Padma-Swarupa.jpeg" alt="Image 1">
          <div class="caption">Padma Swarupa</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="item">
          <img src="assets/images/operations/RAJENDRA_PRASAD.jpg" alt="Image 2">
          <div class="caption">RAJENDRA PRASAD</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="item">
          <img src="assets/images/operations/D_KESHAV.png" alt="Image 3">
          <div class="caption">D KESHAV</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="item">
          <img src="assets/images/operations/joel-wilson.jpg" alt="Image 4">
          <div class="caption">Joel Wilson</div>
        </div>
      </div>
      <!--<div class="col-md-4">-->
      <!--  <div class="item">-->
      <!--    <img src="assets/images/operations/SRINIVASAN_E.jpg" alt="Image 5">-->
      <!--    <div class="caption">SRINIVASAN E</div>-->
      <!--  </div>-->
      <!--</div>-->
      <!--<div class="col-md-4">-->
      <!--  <div class="item">-->
      <!--    <img src="assets/images/operations/ISHWAR_KANT.jpg" alt="Image 6">-->
      <!--    <div class="caption">ISHWAR KANT</div>-->
      <!--  </div>-->
      <!--</div>-->
    </div>
  </div>  
 <?php include("foot.php"); ?>
<?php include("footer.php"); ?>  
</body>
</html>
