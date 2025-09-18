<?php include '../header.php'; ?>

<body>
  <main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade"
      style="background-image: url(<?php echo $base_url; ?>/assets/img/page-title-bg-animal.webp)">
      <div class="container position-relative">
        <h1>Laboratory Animal Feed</h1>
        <p>&nbsp;</p>
      </div>
    </div>
    <!-- End Page Title -->

    <div class="container mt-3 mb-3">
      <div class="row">
        <div class="accordion accordionExample">
          <?php include 'lab-animal-content/tab1.php'; ?>
          <?php include 'lab-animal-content/tab2.php'; ?>
          <?php include 'lab-animal-content/tab3.php'; ?>
          <?php include 'lab-animal-content/tab4.php'; ?>
        </div>
      </div>

    </div>
  </main>
</body>
<?php include '../footer.php'; ?>