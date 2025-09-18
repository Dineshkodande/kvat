<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.84.0">
  <title>Index</title>
  <?php include 'constants.php'; ?>
  <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/navbar-fixed/">
  <!-- Bootstrap core CSS   <?php echo $_SERVER['DOCUMENT_ROOT']; ?>/assets/vendor/bootstrap/css/bootstrap.min.css'] rel="stylesheet"> -->



  <link href="<?php echo $base_url; ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


  <!-- <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet"> -->
  <!-- Custom styles for this template -->
  <!-- <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet"> -->
  <link href="<?php echo $base_url; ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <!-- <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet" /> -->
  <link href="<?php echo $base_url; ?>/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?php echo $base_url; ?>/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="<?php echo $base_url; ?>/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <!-- <link href="assets/css/main.css" rel="stylesheet" type="text/css" />
  <link href="assets/css/slider.css" rel="stylesheet" type="text/css" /> -->
  <link href="<?php echo $base_url; ?>/assets/css/main.css" rel="stylesheet">
  <link href="<?php echo $base_url; ?>/assets/css/slider.css" rel="stylesheet">
  <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
  <!-- <link href="assets/css/responsivetabs.css" rel="stylesheet" type="text/css" /> -->
  <link href="<?php echo $base_url; ?>/assets/css/responsivetabs.css" rel="stylesheet">
</head>
<!-- <?php
$activepage=basename($_SERVER['PHP_SELF'], ".php");
echo "<br/>Active=".$activepage;
?> -->
<header id="header" class="header d-flex align-items-center position-relative">
  <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between"> <a
      href="index.html" class="logo d-flex align-items-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <img src="<?php echo $base_url; ?>/assets/img/logo.png" alt="AgriCulture" />
      <!-- <h1 class="sitename">AgriCulture</h1>  -->
    </a>
    <nav id="navMenu" class="navmenu">
      <ul>
        <li><a class="<?php if($activepage=='index'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/index.php">Home</a></li>
        <li><a class="<?php if($activepage=='about'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/about.php">About</a></li>
        <li class="dropdown"> <a href="#"><span>Divisions</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li> <a href="#">Animal Feed Products</a></li>
            <li> <a href="#">Poultry Supplements</a> </li>
            <li><a href="#">Crop Science</a></li>
            <li> <a href="#">Pranav Bitek Feed Science</a> </li>  
            </ul>
        <li class="dropdown"> <a class="<?php if($activepage=='products'){ echo 'active'; } ?>" ><span>Products</span> <i
              class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li class="dropdown"> <a href="#"><span>Animal Feed Products</span> <i
                  class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a class="<?php if($activepage=='botanical-pesticides'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/lab-animal/lab-animal.php">Laboratory Animal Feed</a></li>
                <li><a href="#">Equine Feed And Supplements</a></li>
              </ul>
            </li>
            <li class="dropdown"> <a href="#"><span>Poultry Supplements</span> <i
                  class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="#">Antioxidants</a></li>
                <li><a href="#">Mould Inhibitors</a></li>
                <li><a href="#">Salmonella Inhibitors</a></li>
                <li><a href="#">Mycotoxin Binders</a></li>
                <li><a href="#">Acidifier</a></li>
              </ul>
            </li>
            <li class="dropdown"> <a href="#"><span>Crop Science</span> <i
                  class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul> 
                <li><a class="<?php if($activepage=='botanical-pesticides'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/botanical-pesticides/botanical-pesticides.php">Botanical Pesticides</a></li>
                <li><a class="<?php if($activepage=='nutrient'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/nutrient/nutrient.php">Nutrient Absorbents</a></li>
                <li><a class="<?php if($activepage=='organic'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/organic/gluconate-fer/gluconate-fer.php">Organic Fertilizers</a></li>
                <li><a class="<?php if($activepage=='micro'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/micro-nutrient/micro-nutrient.php">Micro-Nutrients</a></li>
                <li><a class="<?php if($activepage=='pgr'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/pgr/pgr.php">P.G.R.'s</a></li>
              </ul>
            </li>
            <li class="dropdown"> <a href="#"><span>Pranav Bitek Feed Science</span> <i
                  class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="#">Antioxidants</a></li>
                <li><a href="#">Mould Inhibitors</a></li>
                <li><a href="#">Salmonella Inhibitors</a></li>
                <li><a href="#">Mycotoxin Binders</a></li>
                <li><a href="#">Acidifier</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="#">Events</a></li>
        <li><a  href="#">Career</a></li>
        <li><a class=" <?php if($activepage=='contact'){ echo 'active'; } ?>" href="<?php echo $base_url; ?>/contact.php">Contact</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
    <div class="social-links order-first order-lg-last mb-3 mb-lg-0"> <a href="https://www.youtube.com/@krishnavalleyagrotechllp3855" target="_blank"><i class="bi bi-youtube"></i></a> <a
          href="https://www.facebook.com/krishnavalleyagrotechllp/" target="_blank"><i class="bi bi-facebook"></i></a> <a href="https://www.instagram.com/kvatllp/" target="_blank"><i class="bi bi-instagram"></i></a> <a href="https://www.linkedin.com/company/kvatllp/" target="_blank"><i
            class="bi bi-linkedin"></i></a> </div>
    </div>
  </div>
</header>


