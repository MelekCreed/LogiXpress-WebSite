<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION['id_utilisateur'])) {
    // Empêche l'accès sans connexion
    http_response_code(403);
    echo '
    <style>
        body {
            background-color: #1e1e2f;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            flex-direction: column;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        p {
            font-size: 1.1rem;
            color: #ccc;
        }
        .error-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
        }
    </style>
    <div>
        <div class="error-icon">🚫</div>
        <h1>Access Denied</h1>
        <p>You have been logged out. Please log in again to continue.</p>
    </div>';
    exit();
}

// Make sure $nombreReponses and $user are available or provide defaults
if (!isset($nombreReponses)) $nombreReponses = 0;
if (!isset($user) && isset($_SESSION['Nom'])) {
  $user = [
    'Nom' => $_SESSION['Nom'],
    'Prénom' => $_SESSION['Prénom'],
    'profile_picture' => $_SESSION['profile_picture'] ?? null
  ];
}
function isActive($page)
{
  return strpos($_SERVER['REQUEST_URI'], $page) !== false ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
    rel="stylesheet">

  <title>LogiXpress Blog | News & Delivery Insights</title>

  <!-- Bootstrap core CSS -->
  <link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
</head>
  <style>
.page-heading {
  background-image: url("blog.jpg");
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 600px;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
}</style>
<body>

  <!-- *** Preloader Start *** -->
  <div id="preloader">
    <div class="jumper">
      <div></div>
      <div></div>
      <div></div>
    </div>
  </div>
  <!-- *** Preloader End *** -->

  <!-- Header -->
  
<?php
  require_once 'sidebar1.php'; ?>

  <!-- Page Content -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1>Read our Blog</h1>
          <span>Stay updated with our latest news !</span>
        </div>
      </div>
    </div>
  </div>

  <div class="single-services">
    <div class="container">
      <div class="row">
        <div class="col-md-8">
          <section class='tabs-content'>
            <article id='tabs-1'>
              <img src="../../../Public/assets/images/blog-image-1-940x460.jpg" alt="">
              <h4><a href="blog-details.php">Making delivery greener and more human</a></h4>
              <div style="margin-bottom:10px;">
                <span>Melek Moalla &nbsp;|&nbsp; 14.02.2025 12:45 &nbsp;|&nbsp; 247 comments</span>
              </div>
              <p>We’ve redesigned our service to make every delivery more sustainable. From eco-friendly transport
                options to smart route planning, we’re committed to reducing our carbon footprint.
                Our customers now enjoy faster delivery times with a lower environmental impact. Join us as we build a
                smarter, cleaner future—one package at a time.</p>
              <br>
              <div>
                <a href="blog-details.php" class="filled-button">Continue Reading</a>
              </div>
            </article>

            <br>
            <br>
            <br>

            <article id='tabs-2'>
              <img src="../../../Public/assets/images/blog-image-2-940x460.jpg" alt="">
              <h4><a href="blog-details5.php">Smarter Routes for Faster, Greener Deliveries</a></h4>
              <div style="margin-bottom:10px;">
                <span>Youssef Abbes &nbsp;|&nbsp; 27.03.2025 10:47 &nbsp;|&nbsp; 312 comments</span>
              </div>
              <p>We’re constantly improving our delivery routes to cut down on wait times and reduce CO₂ emissions. With
                smart route planning technology, our drivers now take the shortest and most efficient paths while
                avoiding traffic-heavy areas.
                These updates make our service faster, greener, and more reliable for everyone.</p>
              <br>
              <div>
                <a href="blog-details5.php" class="filled-button">Continue Reading</a>
              </div>
            </article>
          </section>
        </div>

        <div class="col-md-4">
          <h4 class="h4">Search</h4>

          <form id="search_form" name="gs" method="GET" action="#">
            <input type="text" name="q" class="form-control form-control-lg" placeholder="type to search..."
              autocomplete="on">
          </form>

          <br>
          <br>

          <h4 class="h4">Recent posts</h4>

          <ul>
            <li>
              <h5 style="margin-bottom:10px;"><a href="blog-details2.php">Eco-friendly packages now arrive faster than
                  ever</a></h5>
              <small><i class="fa fa-user"></i> Ahmed Zouari &nbsp;|&nbsp; <i class="fa fa-calendar"></i> 17.07.2024
                11:23</small>
            </li>

            <li><br></li>

            <li>
              <h5 style="margin-bottom:10px;"><a href="blog-details3.php">Cutting down plastic: Our new sustainable
                  packaging method</a></h5>
              <small><i class="fa fa-user"></i> Ikram Soula &nbsp;|&nbsp; <i class="fa fa-calendar"></i> 27.08.2024
                19:12</small>
            </li>

            <li><br></li>

            <li>
              <h5 style="margin-bottom:10px;"><a href="blog-details4.php">Track your delivery live with our new
                  interactive map</a></h5>

              <small><i class="fa fa-user"></i> Souhir Meddeb &nbsp;|&nbsp; <i class="fa fa-calendar"></i> 14.11.2024
                15:32</small>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <br>
  <br>
  <br>
  <br>

   <!-- Footer Starts Here -->
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-3 footer-item">
            <h4>LogiXpress</h4>
            <p>Forget waste. Embrace the future of delivery</p>
            <ul class="social-icons">
              <li><a rel="nofollow" href="#" target="_blank"><i class="fa fa-facebook"></i></a></li>
              <li><a href="#"><i class="fa fa-twitter"></i></a></li>
              <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
            </ul>
          </div>
          <div class="col-md-3 footer-item">
            <h4>Useful Links</h4>
            <ul class="menu-list">
              <li><a href="../clientpage.php">HomePage</a></li>
              <li><a href="ajouterlivraison.php">Deliveries</a></li>
              <li><a href="claim.php">Claims</a></li>
              <li><a href="../FrontEmballage.php">Packages</a></li>
              <li><a href="../meet.php">Meet</a></li>
            </ul>
          </div>
          <div class="col-md-3 footer-item">
            <h4>Additional Pages</h4>
            <ul class="menu-list">
            
              <li><a href="about.php">About Us</a></li>
              <li><a href="blog.php">Blog</a></li>
              <li><a href="testimonials.php">Testimonials</a></li>
              <li><a href="terms.php">Terms</a></li>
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
                      <input name="email" type="text" class="form-control" id="email" pattern="[^ @]*@[^ @]*" placeholder="E-Mail Address" required="">
                    </fieldset>
                  </div>
                  <div class="col-lg-12">
                    <fieldset>
                      <textarea name="message" rows="6" class="form-control" id="message" placeholder="Your Message" required=""></textarea>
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
                      Weclome to LogiXPress
                       
                    </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap core JavaScript -->
    <script src="../../../Public/vendor/jquery/jquery.min.js"></script>
    <script src="../../../Public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Additional Scripts -->
    <script src="../../../Public/assets/js/custom.js"></script>
    <script src="../../../Public/assets/js/owl.js"></script>
    <script src="../../../Public/assets/js/slick.js"></script>
    <script src="../../../Public/assets/js/accordions.js"></script>

    <script language = "text/Javascript"> 
      cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
      function clearField(t){                   //declaring the array outside of the
      if(! cleared[t.id]){                      // function makes it static and global
          cleared[t.id] = 1;  // you could use true and false, but that's more typing
          t.value='';         // with more chance of typos
          t.style.color='#fff';
          }
      }
    </script>

  </body>
</html>