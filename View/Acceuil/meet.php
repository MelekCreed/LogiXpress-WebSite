<?php
session_start();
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
} ?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

  <title>Service Details | LogiXpress</title>

  <!-- Bootstrap core CSS -->
  <link href="../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../Public/assets/css/owl.css">
  <style>
        body.dark-mode {
            background-color: #121212;
            color: white;
        }

        .dark-mode .card {
            background-color: #1e1e1e;
            border-color: #333;
            color: white;
        }

        .dark-mode a, .dark-mode .btn-link {
            color: #bbb;
        }
        .page-heading {
  background-image: url("meet.jpg");
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 900px;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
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


  <?php require_once 'sidebar.php'; ?>

  <!-- Page Content -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <h2 class="mt-5 mb-3">👋 Join the Organizer Live</h2>
          <p class="mb-4">You’re now connecting to the secure live meeting room. Please make sure your camera and microphone are enabled.</p>
          <div style="max-width: 1000px; margin: 0 auto; background-color: white; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);">
            <iframe
              src="https://logixpress.whereby.com/c7609e46-0e5d-4370-bc96-18e766895a22"
              allow="camera; microphone; fullscreen"
              title="Whereby Meeting"
              style="width: 100%; height: 600px; border: none;">
            </iframe>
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
                 <li><a rel="nofollow" href="#" target="_blank"><i class="fa fa-linkedin"></i></a></li>
            <li><a href="https://www.facebook.com/share/1SMbSaQQAW/" target="_blank"><i class="fa fa-facebook"></i></a></li>
            <li><a href="https://www.instagram.com/_u/logixpress1/" target="_blank"><i class="fa fa-instagram"></i></a></li>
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

                        <li><a href="pages/about.php">About Us</a></li>
                        <li><a href="pages/blog.php">Blog</a></li>
                        <li><a href="pages/testimonials.php">Testimonials</a></li>
                        <li><a href="pages/terms.php">Terms</a></li>
                    </ul>
        </div>
        <div class="col-md-3 footer-item last-item">
          <h4><a href="pages/contact_us.php" target="_blank">Contact Us</a></h4>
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
            Copyright © 2020 Company Name
            - Template by: <a href="https://www.phpjabbers.com/">PHPJabbers.com</a>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript -->
  <script src="../../Public/vendor/jquery/jquery.min.js"></script>
  <script src="../../Public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Additional Scripts -->
  <script src="../../Public/assets/js/custom.js"></script>
  <script src="../../Public/assets/js/owl.js"></script>
  <script src="../../Public/assets/js/slick.js"></script>
  <script src="../../Public/assets/js/accordions.js"></script>

  <script language="text/Javascript">
    cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
    function clearField(t) { //declaring the array outside of the
      if (!cleared[t.id]) { // function makes it static and global
        cleared[t.id] = 1; // you could use true and false, but that's more typing
        t.value = ''; // with more chance of typos
        t.style.color = '#fff';
      }
    }
  </script>
<style>  .social-icons a {
            color:rgb(255, 255, 255);
            font-size: 24px;
            margin: 0 10px;
            transition: 0.3s;
        }

        .social-icons a:hover {
            color:rgb(55, 255, 41);
        }
        .contact-form {
    background: #ffffff;
    border-radius: 12px;
    padding: 30px;
    max-width: 700px;
    margin: 0 auto;
}

.floating-label {
    position: relative;
    margin-bottom: 25px;
}

.floating-label input,
.floating-label textarea {
    width: 100%;
    border: 1px solid #ccc;
    padding: 14px 12px;
    border-radius: 8px;
    font-size: 16px;
    background-color: transparent;
    outline: none;
}

.floating-label label {
    position: absolute;
    top: 14px;
    left: 12px;
    color: #777;
    background: white;
    padding: 0 5px;
    transition: 0.3s;
    pointer-events: none;
}

.floating-label input:focus + label,
.floating-label textarea:focus + label,
.floating-label input:not(:placeholder-shown) + label,
.floating-label textarea:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: #2ecc71;
}

.btn-success {
    background-color: #2ecc71;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 6px;
    transition: background-color 0.3s;
}

.btn-success:hover {
    background-color: #27ae60;
}

    </style>
</body>

</html>