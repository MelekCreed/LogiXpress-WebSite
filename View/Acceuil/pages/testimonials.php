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
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
  <title>What Our Customers Say | LogiXpress Testimonials</title>

  <!-- Bootstrap core CSS -->
  <link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
  <style>
.page-heading {
  background-image: url("test.jpg");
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
  <style>
    .chat-testimonials {
      max-width: 800px;
      margin: 60px auto;
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .chat-bubble {
      display: flex;
      align-items: flex-start;
      gap: 15px;
    }

    .chat-bubble.right {
      flex-direction: row-reverse;
      text-align: right;
    }

    .chat-bubble img {
      border-radius: 50%;
      width: 60px;
      height: 60px;
    }

    .bubble-content {
      background-color: #f1f1f1;
      padding: 20px;
      border-radius: 20px;
      position: relative;
      max-width: 600px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .chat-bubble.left .bubble-content::before {
      content: '';
      position: absolute;
      top: 20px;
      left: -15px;
      border: 10px solid transparent;
      border-right-color: #f1f1f1;
    }

    .chat-bubble.right .bubble-content::before {
      content: '';
      position: absolute;
      top: 20px;
      right: -15px;
      border: 10px solid transparent;
      border-left-color: #f1f1f1;
    }

    .bubble-content h4 {
      margin: 0;
      font-weight: 600;
      font-size: 18px;
    }

    .bubble-content span {
      font-size: 14px;
      color: #999;
      display: block;
      margin-bottom: 10px;
    }

    .bubble-content p {
      margin: 0;
      font-size: 16px;
      color: #333;
    }
  </style>
</head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="preloader">
    <div class="jumper">
      <div></div>
      <div></div>
      <div></div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- Header -->
<?php
  require_once 'sidebar1.php'; ?>

  <!-- Page Content -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1>Testimonials</h1>
          <span>See how our customers feel about LogiXpress!</span>
        </div>
      </div>
    </div>
  </div>

  <div class="chat-testimonials">
    <div class="chat-bubble left">
      <img src="../../../Public/assets/img/team-3.jpg" alt="Sarah">
      <div class="bubble-content">
        <h4>Lina Saidi</h4>
        <span>Small Business Owner</span>
        <p>I just received my package this morning — it arrived <strong>so fast</strong>! Everything was perfectly packed and in great condition.</p>
      </div>
    </div>

    <div class="chat-bubble right">
      <img src=".../../../../../Public/assets/img/team-4.jpg" alt="Omar">
      <div class="bubble-content">
        <h4>Omar Haddad</h4>
        <span>Freelancer</span>
        <p>Same here, Lina! My order arrived <strong>ahead of time</strong> and in perfect shape. I’m seriously impressed!</p>
      </div>
    </div>

    <div class="chat-bubble left">
      <img src="../../../Public/assets/img/team-1.jpg" alt="Layla">
      <div class="bubble-content">
        <h4>Layla Mansour</h4>
        <span>Graphic Designer</span>
        <p>And have you tried their support team? They responded in <strong>under 5 minutes</strong> and were super helpful!</p>
      </div>
    </div>

    <div class="chat-bubble right">
      <img src="../../../Public/assets/img/team-2.jpg" alt="Youssef">
      <div class="bubble-content">
        <h4>Raslen Karim</h4>
        <span>Tech Enthusiast</span>
        <p>I even got real-time updates. My delivery arrived right when they said it would. <strong>Top-tier service!</strong></p>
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

</body>
</html>