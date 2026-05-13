<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<footer>
    <div class="container">
      <div class="row">
        <div class="col-md-3 footer-item">
          <h4>LogiXpress</h4>
          <p>Forget waste. Embrace the future of delivery</p>
          <ul class="social-icons">
            <li><a rel="nofollow" href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
            <li><a href="https://www.facebook.com/share/1SMbSaQQAW/" target="_blank"><i class="fab fa-facebook"></i></a></li>
            <li><a href="https://www.instagram.com/_u/logixpress1/" target="_blank"><i class="fab fa-instagram"></i>
</a></li>
          </ul>
        </div>
        <div class="col-md-3 footer-item">
          <h4>Useful Links</h4>
          <ul class="menu-list">
            <li><a href="clientpage.php">HomePage</a></li>
            <li><a href="pages/ajouterlivraison.php">Deliveries</a></li>
            <li><a href="pages/claim.php">Claims</a></li>
            <li><a href="FrontEmballage.php">Packages</a></li>
            <li><a href="meet.php">Meet</a></li>
          </ul>
        </div>
        <div class="col-md-3 footer-item">
          <h4>Additional Pages</h4>
          <ul class="menu-list">

            <li><a href="pages/about.php">About Us</a></li>
            <li><a href="pages/blog.php">Blog</a></li>
            <li><a href="pages/testimonials.php">Testimonials</a></li>
            <li><a href="pages/terms.php">Terms</a></li>
          </ul>
        </div>
        <div class="col-md-3 footer-item last-item">
          <h4>Contact Us</h4>
          <div class="contact-form">
            <form id="contact footer-contact" action="" method="post">
              <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                  <fieldset>
                    <input name="name" type="text" class="form-control" id="name" placeholder="Full Name" required="">
                  </fieldset>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                  <fieldset>
                    <input name="email" type="text" class="form-control" id="email" pattern="[^ @]*@[^ @]*"
                      placeholder="E-Mail Address" required="">
                  </fieldset>
                </div>
                <div class="col-lg-12">
                  <fieldset>
                    <textarea name="message" rows="6" class="form-control" id="message" placeholder="Your Message"
                      required=""></textarea>
                  </fieldset>
                </div>
                <div class="col-lg-12">
                  <fieldset>
                    <button type="submit" id="form-submit" class="filled-button">Send Message</button>
                  </fieldset>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </footer>

<div class="sub-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <p>
                   Welcome to LogiXPress
                </p>
            </div>
        </div>
    </div>
</div>