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

    <title>Article Title | LogiXpress Blog</title>

    <!-- Bootstrap core CSS -->
    <link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
    <link rel="stylesheet" href="../../../Public/assets/css/style.css">
    <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
</head>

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
    <div class="sub-header">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-xs-12">
                    <ul class="left-info">
                        <li><a href="#"><i class="fa fa-envelope"></i>logixpress@gmail.com</a></li>
                        <li><a href="#"><i class="fa fa-phone"></i>+216 56 207 742</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <ul class="right-icons">
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php
  require_once 'sidebar1.php'; ?>

    <div class="more-info about-info">
        <div class="container">
            <div class="more-info-content">
                <div class="right-content">
                    <div>
                        <img src="../../../Public/assets/images/blog-image-fullscren-1-1920x700.jpg" class="img-fluid"
                            alt="">
                    </div>
                    <br>
                    <h3>🟢 Article </h3>
                    <h5>Eco-friendly packages now arrive faster than ever</h5>
                    <p>Plastic pollution is a global challenge—but at LogixPress, we’ve taken concrete steps to fight
                        it.</p>
                    <p>Starting August 2024, all our packaging materials are now made from 100% recyclable and
                        biodegradable materials. This includes kraft paper, compostable bags, and corn-starch-based
                        insulation for fragile items.</p>
                    <p>Our team worked closely with local suppliers to reduce plastic use by over 80%, without
                        compromising the protection of your products during transport. This eco-packaging is not only
                        safer for the planet, but it’s also lighter, reducing fuel consumption during deliveries.</p>
                    <p>By choosing LogixPress, you're actively supporting a cleaner environment—one delivery at a time.
                    </p>
                    <h3>💬 Customer Comments</h3>

                    <br>

                    <p>🗨️ "It felt so good to open a package that didn’t include a bunch of plastic. Well done!"
                        — Posted on 27.08.2024, 20:15</p>
                    <p>🗨️ "The new materials are eco-friendly and still very protective. Love this shift!"
                        — Posted on 27.08.2024, 21:08</p>
                    <p>🗨️ "As someone who tries to live zero waste, I appreciate this initiative a lot."
                        — Posted on 28.08.2024, 09:44</p>
                    <p>🗨️ "I reused the wrapping to pack a gift—beautiful and sustainable!"
                        — Posted on 28.08.2024, 11:03</p>
                    <p>🗨️ "I think this should be the norm for all delivery companies. You’re setting the standard."
                        — Posted on 28.08.2024, 13:20</p>
                    <p>🗨️ "Can you share where the packaging is sourced from? I'd love to know more!"
                        — Posted on 28.08.2024, 14:17

                    </p>

                </div>
            </div>
        </div>
    </div>

    <div class="callback-form contact-us">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-heading">
                        <h2>Leave a <em>comment</em></h2>
                        <span>Your Feedback means a lot to us</span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="contact-form">
                        <form id="contact" action="" method="get">
                            <div class="row">
                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <fieldset>
                                        <input name="name" type="text" class="form-control" id="name"
                                            placeholder="Full Name" required="">
                                    </fieldset>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <fieldset>
                                        <input name="email" type="text" class="form-control" id="email"
                                            pattern="[^ @]*@[^ @]*" placeholder="E-Mail Address" required="">
                                    </fieldset>
                                </div>
                                <div class="col-lg-12">
                                    <fieldset>
                                        <textarea name="message" rows="6" class="form-control" id="message"
                                            placeholder="Your Message" required=""></textarea>
                                    </fieldset>
                                </div>
                                <div class="col-lg-12">
                                    <fieldset>
                                        <button type="submit" id="form-submit" class="filled-button">Submit</button>
                                    </fieldset>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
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