<?php include '../../header.php '; ?>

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
              <button class="nav-link" id="bioId-tab" data-bs-toggle="tab" data-bs-target="#bioId" type="button"
                role="tab" aria-controls="bioId" aria-selected="false">Bio Fertilizers</button>
              <button class="nav-link" id="granularDerID-tab" data-bs-toggle="tab" data-bs-target="#granularDerID"
                type="button" role="tab" aria-controls="granularDerID" aria-selected="false">Granular
                Fertilizers</button>
            </div>
          </nav>
          <div class="tab-content p-3 border bg-light" id="nav-tabContent">
            <div class="tab-pane fade active show" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
              <?php include 'gluconate-fer-tab.php'; ?>
            </div>
            <div class="tab-pane fade" id="bioId" role="tabpanel" aria-labelledby="bioId-tab">
              <?php include '../bio-fer/bio-fer.php'; ?>

            </div>
            <div class="tab-pane fade" id="granularDerID" role="tabpanel" aria-labelledby="granularDerID-tab">
              <?php include '../granular-fer/granular-fer.php'; ?>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>
</body>
<?php include '../../footer.php'; ?>