<?php include '../header.php'; ?>

<body>
  <main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade"
      style="background-image: url(<?php echo $base_url; ?>/assets/img/page-title-bg.webp)">
      <div class="container position-relative">
        <h1>Organic Fertilizers - Gluconate Fertilizers</h1>
        <p>&nbsp;</p>
      </div>
    </div>
    <!-- End Page Title -->

    <div class="container mt-3 mb-3">
      <div class="row">
        <div class="block">
          <nav>
            <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
              <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
                type="button" role="tab" aria-controls="nav-home" aria-selected="true">Gluconate Fertilizers</button>
              <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Bio Fertilizers</button>
              <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact"
                type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Granular Fertilizers</button>
            </div>
          </nav>
          <div class="tab-content p-3 border bg-light" id="nav-tabContent">
            <div class="tab-pane fade active show" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
              <div class="accordion accordionExample">
                <?php include 'gluconate-fer-content/tab1.php'; ?>
                <?php include 'gluconate-fer-content/tab2.php'; ?>
                <?php include 'gluconate-fer-content/tab3.php'; ?>
                <?php include 'gluconate-fer-content/tab4.php'; ?>
              </div>
            </div>
            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                <?php include 'granular-fer-content/tab1.php'; ?>
                <?php include 'granular-fer-content/tab2.php'; ?>
                <?php include 'granular-fer-content/tab3.php'; ?>
                <?php include 'granular-fer-content/tab4.php'; ?>
            </div>
            <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                <?php include 'bio-fer-content/tab1.php'; ?>
                <?php include 'bio-fer-content/tab2.php'; ?>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>
</body>
<?php include '../footer.php'; ?>