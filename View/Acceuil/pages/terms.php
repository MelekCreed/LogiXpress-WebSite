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
  <meta name="description" content="LogiXpress Terms and Conditions">
  <meta name="author" content="LogiXpress Team">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

  <title>Terms & Conditions | LogiXpress</title>

  <!-- Bootstrap core CSS -->
  <link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
  <style>
.page-heading {
  background-image: url("terms.jpg");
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
    .section-title {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 30px;
      color: #2a2a2a;
    }

    .policy-block {
      margin-bottom: 40px;
      padding: 25px;
      background: #f9f9f9;
      border-left: 4px solid #51d392;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      border-radius: 8px;
    }

    .policy-block h5 {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #333;
    }

    .policy-block p, .policy-block ul {
      font-size: 16px;
      color: #555;
      line-height: 1.6;
    }

    .policy-block ul {
      padding-left: 20px;
      list-style-type: disc;
    }
  </style>
</head>

<body>

  <!-- Preloader -->
  <div id="preloader">
    <div class="jumper"><div></div><div></div><div></div></div>
  </div>  

  <!-- Header -->
<?php
  require_once 'sidebar1.php'; ?>

  <!-- Page Heading -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1>Terms & Conditions</h1>
          <span>Please read carefully before using our services</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Terms Content -->
  <div class="more-info about-info">
    <div class="container">
      <div class="more-info-content">
        <div class="right-content">
          <span class="section-title">LogiXpress Terms of Service</span>

          <div class="policy-block">
            <h5>1. Delivery Policy</h5>
            <p>We currently offer delivery services only within Tunisia. Delivery times may vary depending on your region, but we aim to deliver all orders within 3–5 business days.</p>
          </div>

          <div class="policy-block">
            <h5>2. Return & Refund Policy</h5>
            <p>We accept returns within 7 days of delivery. Items must be in their original packaging and condition. Refunds will be processed within 5–10 business days after inspection.</p>
          </div>

          <div class="policy-block">
            <h5>3. User Accounts</h5>
            <p>Account creation is not mandatory to browse our website, but it's recommended for easier checkout and order tracking. You are responsible for maintaining the confidentiality of your account information.</p>
          </div>

          <div class="policy-block">
            <h5>4. Privacy & Data Collection</h5>
            <p>We collect personal data (such as your name, address, and payment details) solely to process your orders and enhance your experience. All data is securely stored and kept strictly private.</p>
          </div>

          <div class="policy-block">
            <h5>5. Use of Services</h5>
            <ul>
              <li>Do not misuse our services by engaging in illegal or unauthorized activities.</li>
              <li>Do not attempt to gain unauthorized access to our systems.</li>
              <li>Do not upload harmful content or disrupt our services.</li>
            </ul>
          </div>

          <div class="policy-block">
            <h5>6. Changes to Terms</h5>
            <p>LogiXpress reserves the right to modify these Terms & Conditions at any time. Updates will be posted on this page with the revised effective date.</p>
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

  <!-- Bootstrap and Scripts -->
  <script src="../../../Public/vendor/jquery/jquery.min.js"></script>
  <script src="../../../Public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../../Public/assets/js/custom.js"></script>
  <script src="../../../Public/assets/js/owl.js"></script>
  <script src="../../../Public/assets/js/slick.js"></script>
  <script src="../../../Public/assets/js/accordions.js"></script>

</body>
</html>