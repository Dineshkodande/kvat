<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="IT and web services | Mobile Applications">
  <meta name="generator" content="Hugo 0.84.0">
  <title>Dsign Lab</title>
  <?php include 'constants.php'; ?>
  <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/navbar-fixed/">
  <!-- Bootstrap core CSS   <?php echo $_SERVER['DOCUMENT_ROOT']; ?>/assets/vendor/bootstrap/css/bootstrap.min.css'] rel="stylesheet"> -->



  <link href="<?php echo $base_url; ?>/assets/css/bootstrap.min.css" rel="stylesheet">


  <link href="<?php echo $base_url; ?>/assets/css/style.scss" rel="stylesheet">
</head>
<!-- <?php
$activepage = basename($_SERVER['PHP_SELF'], ".php");
echo "<br/>Active=" . $activepage;
?> -->
<header id="header" class="header navbar navbar-expand-md navbar-dark fixed-top bg-dark">
  <div class="container-fluid position-relative d-flex align-items-center justify-content-between"> <a
      href="index.html" class="logo d-flex align-items-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="<?php echo $base_url; ?>/assets/img/logo.png" alt="AgriCulture" /> -->
     <h4 class="logo-text"> DsignLab</h4> 
      <!-- <h1 class="sitename">AgriCulture</h1>  -->
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    <nav  class="collapse navbar-collapse" id="navbarCollapse">
    <ul class='main-menu'>
      <li class="nav-item"><a class="<?php if ($activepage == 'index') {
          echo 'active';
        } ?>" href="<?php echo $base_url; ?>/index.php">Home</a></li>
       <li class="nav-item"><a class="<?php if ($activepage == 'about') {
          echo 'active';
        } ?>" href="<?php echo $base_url; ?>/aboutt.php">About</a></li>
        <li class="nav-item"><a class=" <?php if ($activepage == 'contact') {
          echo 'active';
        } ?>" href="<?php echo $base_url; ?>/contactt.php">Contact</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
  </div>
  </div>
</header>