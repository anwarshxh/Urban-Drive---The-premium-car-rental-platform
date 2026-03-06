<!-- Footer Start -->
<footer class="container-fluid bg-light pt-5 border-top" aria-label="Site Footer">
  <div class="container py-5">
    <div class="row gy-4">
      <div class="col-lg-4">
        <a class="d-inline-flex align-items-center mb-3" href="../Customer/cindex.php" aria-label="Urban Drive home">
          <img src="../uploads/ud_logo.png" alt="Urban Drive" style="height:100px; width:auto; object-fit:contain;">
          <span style="margin-left:10px;font-weight:700;color:#dc3545;">Urban Drive</span>
        </a>
        <p class="text-muted">Premium car rentals with transparent pricing, trusted service and modern vehicles for business or leisure.</p>

        <div class="mt-3">
          <h6 class="mb-2">Subscribe for offers</h6>
          <form class="d-flex" action="#" method="post" onsubmit="return false;">
            <input class="form-control me-2 rounded-pill" type="email" placeholder="Your email" aria-label="Email">
            <button class="btn btn-danger rounded-pill px-4" type="submit">Subscribe</button>
          </form>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h6 class="mb-3">Quick Links</h6>
        <ul class="list-unstyled">
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Customer/cindex.php">Home</a></li>
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Customer/myvehicle.php">My Vehicles</a></li>
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Customer/bookingview.php">My Bookings</a></li>
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Customer/companyview.php">Companies</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <h6 class="mb-3">Support</h6>
        <ul class="list-unstyled">
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Guest/contact.php">Contact Us</a></li>
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Guest/terms.php">Terms & Conditions</a></li>
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Guest/privacy.php">Privacy Policy</a></li>
          <li><a class="text-decoration-none text-muted d-block py-1" href="../Guest/faq.php">FAQ</a></li>
        </ul>
      </div>

      <div class="col-lg-3">
        <h6 class="mb-3">Contact</h6>
        <p class="mb-1 text-muted"><i class="fa fa-map-marker-alt me-2 text-danger"></i>123 Urban Street, City</p>
        <p class="mb-1 text-muted"><i class="fa fa-phone me-2 text-danger"></i>+91 8590746779</p>
        <p class="mb-0 text-muted"><i class="fa fa-envelope me-2 text-danger"></i>urbandriveofficial@gmail.com</p>
        <p class="mb-0 text-muted"><i class="fa fa-envelope me-2 text-danger"></i>sample</p>

       
      </div>
    </div>
  </div>

  <div class="container-fluid bg-white border-top py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
      <div class="small text-muted">© <?php echo date('Y'); ?> Urban Drive. All rights reserved.</div>
      <div class="small text-muted">Designed for Urban Drive • <a href="../Guest/privacy.php" class="text-muted text-decoration-underline">Privacy</a></div>
    </div>
  </div>
</footer>
<!-- Footer End -->

<!-- Back to Top -->
<a href="#" class="btn btn-danger btn-lg-square rounded-circle back-to-top" aria-label="Back to top" style="position:fixed;right:20px;bottom:20px;display:none;">
  <i class="fa fa-arrow-up text-white"></i>
</a>

<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/counterup/counterup.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>

<!-- Template Javascript -->
<script src="../js/main.js"></script>

<script>
// show back-to-top on scroll
$(function(){
  var back = $('.back-to-top');
  $(window).on('scroll', function(){
    if ($(this).scrollTop() > 300) back.fadeIn(200); else back.fadeOut(200);
  });
  back.on('click', function(e){ e.preventDefault(); $('html,body').animate({scrollTop:0},400); });
});
</script>