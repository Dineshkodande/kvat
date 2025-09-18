<footer id="footer" class="footer dark-background">
  <div class="footer-top">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about"> <a href="../index.html" class="logo d-flex align-items-center">
            <span class="sitename"><img src="assets/img/logo.png" height="70px" width="66px" alt="AgriCulture"></span> </a>
          <div class="footer-contact pt-3">
            <p>Acacia Garden - 1, Bungalow No. 5,</p>
            <p>Magarpatta City, Hadapsar</p>
            <p>Pune: 411028, Maharashtra (India)</p>
            <p class="mt-3"> <strong>Tel:</strong> <span>+91-(020)-6109 6718</span> </p>
            <p><strong>Email: </strong> <span>info@kvat.co.in</span></p>
          </div>
        </div>
        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="<?php echo $base_url; ?>/index.php">Home</a></li>
            <li><a href="<?php echo $base_url; ?>/about.php">About us</a></li>
            <li><a href="#">Products</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Crop Science</h4>
          <ul>
            <li><a href="<?php echo $base_url; ?>/botanical-pesticides/botanical-pesticides.php">Botanical Pesticides</a></li>
            <li><a href="<?php echo $base_url; ?>/nutrient/nutrient.php">Nutrient Absorbents</a></li>
            <li><a href="#">Organic Fertilizers</a></li>
            <li><a href="<?php echo $base_url; ?>/micro-nutrient/micro-nutrient.php">Micro-Nutrients</a></li>
            <li><a href="<?php echo $base_url; ?>/pgr/pgr.php">P.G.R.'s</a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Organic Fertilizers</h4>
          <ul>
            <li><a href="<?php echo $base_url; ?>/gluconate-fer/gluconate-fer.php">Gluconate Fertilizers</a></li>
            <li><a href="<?php echo $base_url; ?>/bio-fer/bio-fer.php">Bio Fertilizers</a></li>
            <li><a href="<?php echo $base_url; ?>/granular-fer/granular-fer.php">Granular Fertilizers</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <div class="copyright text-center">
    <div
      class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">
      <div class="d-flex flex-column align-items-center align-items-lg-start">
        <div> © Copyright <strong><span>AAA Studio</span></strong>. All Rights Reserved </div>
      </div>
      <div class="social-links order-first order-lg-last mb-3 mb-lg-0"> <a href="https://www.youtube.com/@krishnavalleyagrotechllp3855" target="_blank"><i class="bi bi-youtube"></i></a> <a
          href="https://www.facebook.com/krishnavalleyagrotechllp/" target="_blank"><i class="bi bi-facebook"></i></a> <a href="https://www.instagram.com/kvatllp/" target="_blank"><i class="bi bi-instagram"></i></a> <a href="https://www.linkedin.com/company/kvatllp/" target="_blank"><i
            class="bi bi-linkedin"></i></a> </div>
    </div>
  </div>
</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="<?php echo $base_url; ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $base_url; ?>/assets/vendor/php-email-form/validate.js"></script>
<script src="<?php echo $base_url; ?>/assets/vendor/aos/aos.js"></script>
<script src="<?php echo $base_url; ?>/assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="<?php echo $base_url; ?>/assets/vendor/glightbox/js/glightbox.min.js"></script>

<!-- Main JS File -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?php echo $base_url; ?>/assets/js/main.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css"></script> -->

<script src="<?php echo $base_url; ?>/assets/js/responsivetabs.js"></script>

<script>

  $(document).ready(function () {

    $(document).on("responsive-tabs.initialised", function (event, el) {
      console.log(el);
    });

    $(document).on(
      "responsive-tabs.change",
      function (event, el, newPanel) {
        console.log(el);
        console.log(newPanel);
      }
    );

    $("[data-responsive-tabs]").responsivetabs({
      initialised: function () {
        console.log(this);
      },

      change: function (newPanel) {
        console.log(newPanel);
      },
    });
  });

  $(function () {



    //the shrinkHeader variable is where you tell the scroll effect to start.
    var shrinkHeader = 50;
    $(window).scroll(function () {
      var scroll = getCurrentScroll();
      if (scroll >= shrinkHeader) {
        $(".header").addClass("smaller");
      } else {
        $(".header").removeClass("smaller");
      }
    });
    function getCurrentScroll() {
      return window.pageYOffset || document.documentElement.scrollTop;
    }
  });


//   (function($)){
//     $(window).on('load', function() {
//   alert(7777);
//     console.log('All assets are loaded')
//     var url = window.location;

//     var elem = $('#navMenu ul li a').click(function(){
//       alert(55555);
//       return this.href == url && url.href.indexOf(this.href)== 0;
//       }).addClass('active').parent().parent().show().parent();
//       if(elem.is('li')){
//         elem.addClass('active')''
//       }
// })

//   }(jQuery)

</script>

</html>