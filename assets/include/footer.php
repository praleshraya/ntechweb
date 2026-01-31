    <section class="subscription_form">
        <div class="container">
            <div class="ntech_logo">
                <img class="pic-1" src="/assets/image/N-tech_transparent.png" alt="N-tech Logo">
            </div>
            <p>Sign up to receive fantastic N tech deals, news, and promotions</p>
            <div class="form-input">
                <input type="email" placeholder="Your Email">
                <button class="subscribe-btn">Get to Know</button>
            </div>
            <ul class="social_icon">
                <li><a target="_blank" href="https://www.facebook.com/ntechnepal.info/"><img class="pic-1" src="/assets/image/facebook.png" alt="N Tech Facebook Profile"></a></li>
                <li><a target="_blank" href=""><img class="pic-1" src="/assets/image/twitter.png" alt="N Tech Twitter Profile"></a></li>
                <li><a target="_blank" href="https://www.instagram.com/ntechitinternational/"><img class="pic-1" src="/assets/image/instagram.png" alt="N Tech Instagram Profile"></a></li>
                <li><a target="_blank" href="https://www.linkedin.com/in/ntech-it-international-6598291b5/"><img class="pic-1" src="/assets/image/youtube.png" alt="N Tech Youtube Profile"></a></li>
            </ul>
        </div>
    </section>
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="footer_list">
                        <h2>ABOUT</h2>
                        <ul>
                            <li><a href="">About N-Tech</a></li>
                            <li><a href="">Where to Buy</a></li>
                            <li><a href="">Privacy Policy</a></li>
                            <li><a href="">Tearms of use</a></li>
                            <li><a href="">Return Policy</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="footer_list">
                        <h2>Explore</h2>
                        <ul>
                            <li><a href="">Track Series</a></li>
                            <li><a href="">Boom Box</a></li>
                            <li><a href="">Yeti SSD</a></li>
                            <li><a href="">Nexgen</a></li>
                            <li><a href="">Carbon</a></li>
                            <li><a href="">Next</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="footer_list">
                        <h2>N-Tech</h2>
                        <ul>
                            <li><a href="">Product Registration</a></li>
                            <li><a href="">Sitemap</a></li>
                            <li><a href="">Press</a></li>
                            <li><a href="">Careers</a></li>
                            <li><a href="">Concepts</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="footer_list">
                        <h2>Support</h2>
                        <ul>
                            <li><a href="">Get Help</a></li>
                            <li><a href="">Downloads</a></li>
                            <li><a href="">Customer Support</a></li>
                            <li><a href="">Warranty</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="/assets/js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="/assets/js/slick.js"></script>
    <script src="/assets/js/jquery.matchHeight.js"></script>
    <script src="/assets/js/aos.js"></script>
    <script src="/assets/js/main.js"></script>
      <script>
            $(function() {
        $('.ntech_product_all_wrap').matchHeight();
    });
    </script>
    <script>
            $(function() {
        $('.wrapper_single_download_box').matchHeight();
    });
    </script>
       <!--  <script>
        const $dropdown = $(".product_item_drop");
const $dropdownToggle = $(".dropdown-toggle");
const $dropdownMenu = $(".drop_sub_menu");
const showClass = "show";
 
$(window).on("load resize", function() {
  if (this.matchMedia("(min-width: 768px)").matches) {
    $dropdown.hover(
      function() {
        const $this = $(this);
        $this.addClass(showClass);
        $this.find($dropdownToggle).attr("aria-expanded", "true");
        $this.find($dropdownMenu).addClass(showClass);
      },
      function() {
        const $this = $(this);
        $this.removeClass(showClass);
        $this.find($dropdownToggle).attr("aria-expanded", "false");
        $this.find($dropdownMenu).removeClass(showClass);
      }
    );
  } else {
    $dropdown.off("mouseenter mouseleave");
  }
});
    </script> -->
    <script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
  'use strict';
  window.addEventListener('load', function() {
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.getElementsByClassName('needs-validation');
    // Loop over them and prevent submission
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();
</script>
   
</body>

</html>