<?php include '../header.php'; ?>

<body>
  <main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade"
      style="background-image: url(<?php echo $base_url; ?>/assets/img/page-title-bg.webp)">
      <div class="container position-relative">
        <h1>Botanical Pesticides</h1>
        <p>&nbsp;</p>
      </div>
    </div>
    <!-- End Page Title -->

    <div class="container mt-3 mb-3">
      <div class="row">
        <div class="accordion accordionExample">
          <?php include 'botanical-pesticides-content/tab1.php'; ?>
          <?php include 'botanical-pesticides-content/tab2.php'; ?>
          <?php include 'botanical-pesticides-content/tab3.php'; ?>
          <?php include 'botanical-pesticides-content/tab4.php'; ?>
          <?php include 'botanical-pesticides-content/tab5.php'; ?>
          <?php include 'botanical-pesticides-content/tab6.php'; ?>
          <?php include 'botanical-pesticides-content/tab7.php'; ?>
          <?php include 'botanical-pesticides-content/tab8.php'; ?>
          <?php include 'botanical-pesticides-content/tab9.php'; ?>
          <?php include 'botanical-pesticides-content/tab10.php'; ?>
          <?php include 'botanical-pesticides-content/tab11.php'; ?>
        </div>
      </div>

    </div>
  </main>
</body>
<?php include '../footer.php'; ?>