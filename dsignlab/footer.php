<footer id="footer" class="footer dark-background">
  <div class="footer-top">
    <div class="container">

    </div>
  </div>
</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->

<!-- Main JS File -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?php echo $base_url; ?>/assets/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function () {

    $(function () {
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

  });
</script>

</html>