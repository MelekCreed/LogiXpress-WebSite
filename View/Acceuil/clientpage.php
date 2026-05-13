<?php
session_start();
require_once '../../config/config.php';  // Your PDO connection file
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Check if user is logged in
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

$id = $_SESSION['id_utilisateur'];
// Fetch user data
try {
  $pdo = config::getConnexion();

  // Prepare the SQL statement
  $stmt = $pdo->prepare("SELECT Nom, Prénom, Email, phone_number, profile_picture FROM utilisateurs WHERE id_utilisateur = :id AND Type = 'Client'");

  // Bind the parameter to the query
  $stmt->bindParam(':id', $id, PDO::PARAM_INT);

  // Execute the query
  $stmt->execute();

  // Fetch the results
  if ($stmt->rowCount() == 1) {
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Store user data in session for later use
    $_SESSION['Nom'] = $user['Nom'];
    $_SESSION['Prénom'] = $user['Prénom'];
    $_SESSION['Email'] = $user['Email'];
    $_SESSION['phone_number'] = $user['phone_number'];
    $_SESSION['profile_picture'] = $user['profile_picture'];
  } else {
    echo "User not found or not a client.";
    exit();
  }
  // 2. Récupérer le nombre de réponses de l'admin pour ce client
  $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM reponses_admin RA
 INNER JOIN reclamations R ON RA.id_reclamation = R.id_reclamation
 WHERE R.id_client = :id_client");

  $stmt2->execute([':id_client' => $id]);
  $nombreReponses = (int) $stmt2->fetchColumn();
} catch (PDOException $e) {
  echo "Error: " . $e->getMessage();
  exit();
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
  <!-- Add this in your <head> section if not already included -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <title>Welcome to LogiXpress | Fast & Secure Delivery</title>

  <!-- Bootstrap core CSS -->
  <link href="../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../Public/assets/css/owl.css">
</head>
<style>
  .profile-icon {
    width: 40px;
    /* Adjust the size as needed */
    height: 40px;
    /* Adjust the size as needed */
    border-radius: 50%;
    object-fit: cover;
    margin-right: 10px;
  }
  .social-icons a {
            color:rgb(255, 255, 255);
            font-size: 24px;
            margin: 0 10px;
            transition: 0.3s;
        }

        .social-icons a:hover {
            color:rgb(255, 255, 255);
        }
</style>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="preloader">
    <div class="jumper">
      <div></div>
      <div></div>
      <div></div>
    </div>
  </div>



  <?php require_once 'sidebar.php'; ?>

  <!-- Page Content -->
  <!-- Banner Starts Here -->
  <div class="main-banner header-text" id="top">
    <div class="Modern-Slider">
      <!-- Item 1 -->
      <div class="item item-1">
        <div class="img-fill">
          <div class="text-content">
            <h6>Fast & Reliable Delivery Service</h6>
            <h4>We bring your orders<br>right to your doorstep</h4>
            <p>Enjoy seamless, secure, and lightning-fast deliveries across your city. From food to parcels, we’ve got
              it all covered.</p>
            <a href="FrontEmballage.php" class="filled-button">Explore Services</a>
          </div>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="item item-2">
        <div class="img-fill">
          <div class="text-content">
            <h6>Track your delivery in real-time</h6>
            <h4>Stay updated with<br>live package tracking</h4>
            <p>Know exactly where your delivery is at every moment. Our advanced tracking system gives you full control
              and peace of mind.</p>
            <a href="pages/ajouterlivraison.php" class="filled-button">How It Works</a>
          </div>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="item item-3">
        <div class="img-fill">
          <div class="text-content">
            <h6>Join hundreds of satisfied users</h6>
            <h4>Safe, affordable &<br>eco-friendly delivery</h4>
            <p>We offer competitive rates, trusted service, and a green approach to logistics. Try us today and simplify
              your delivery needs.</p>
            <a href="signup/signup.php" class="filled-button">Get Started</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="fun-facts">
    <div class="container">
      <div class="more-info-content">
        <div class="row">
          <div class="col-md-6">
            <div class="left-image">
              <img src="https://eliteextra.com/wp-content/uploads/2022/07/AdobeStock_399492997-1200x633.jpeg"
                class="img-fluid" alt="">
            </div>
          </div>
          <div class="col-md-6 align-self-center">
            <div class="right-content">
              <span>Who we are</span>
              <h2>Get to know about <em>our company</em></h2>
              <p>LogiXpress was created by a small team of motivated engineers who share a common goal: to make delivery
                smarter, faster, and more sustainable...</p>
              <a href="pages/about.php" class="filled-button">Read More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="more-info">
    <div class="container">
      <div class="section-heading">
        <h2>Read our <em>Blog</em></h2>
        <span>Embrace the essence of our company</span>
      </div>

      <div class="row" id="tabs">
        <div class="col-md-4">
          <ul>
            <li><a href='#tabs-1'>Eco-friendly packages now arrive faster than ever <br> <small>Ahmed Zouari
                  &nbsp;|&nbsp; 17.07.2024 – 🕒 11:23</small></a></li>
            <li><a href='#tabs-2'>Cutting down plastic: Our new sustainable packaging method <br> <small>Ikram Soula
                  &nbsp;|&nbsp; 27.08.2024 – 🕒 19:12</small></a></li>
            <li><a href='#tabs-3'>Track your delivery live with our new interactive map <br> <small>Souhir Meddeb
                  &nbsp;|&nbsp; 14.11.2024 – 🕒 15:32</small></a></li>
          </ul>

          <br>

          <div class="text-center">
            <a href="pages/blog.php" class="filled-button">Read More</a>
          </div>

          <br>
        </div>

        <div class="col-md-8">
          <section class='tabs-content'>
            <article id='tabs-1'>
              <img src="../../Public/assets/images/blog-image-1-940x460.jpg" alt="">
              <h4><a href="pages/blog-details2.php">Eco-friendly packages now arrive faster than ever</a></h4>
                <p>Starting August 2024, all our packaging materials are now made from 100% recyclable and
                        biodegradable materials. This includes kraft paper, compostable bags, and corn-starch-based
                        insulation for fragile items.</p>
            </article>
            <article id='tabs-2'>
              <img src="../../Public/assets/images/blog-image-2-940x460.jpg" alt="">
              <h4><a href="pages/blog-details3.php">Cutting down plastic: Our new sustainable packaging method</a></h4>
              <p>Our new biodegradable and recyclable packaging helps reduce plastic waste, while smart logistics
                        cut down delivery emissions. This marks another step in our mission to provide green and
                        reliable delivery across cities.</p>
            </article>
            <article id='tabs-3'>
              <img src="../../Public/assets/images/blog-image-3-940x460.jpg" alt="">
              <h4><a href="pages/blog-details4.php">Track your delivery live with our new interactive map </a></h4>
              <p>With our brand-new interactive map feature, you can now track your delivery in real time—from the
                        moment it leaves our hub to the moment it reaches your doorstep. This innovation not only boosts
                        your peace of mind but also reduces uncertainty and missed deliveries.
              </p>
            </article>
          </section>
        </div>
      </div>

    </div>
  </div>

  <div class="testimonials">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="section-heading">
            <h2>What they say <em>about us</em></h2>
            <span>Testimonials from our greatest clients</span>
          </div>
        </div>
        <div class="col-md-12">
          <div class="owl-testimonials owl-carousel">

            <div class="testimonial-item">
              <div class="inner-content">
                <h4>Lina Saidi</h4>
                <span>Small Business Owner</span>
               <p>I just received my package this morning — it arrived <strong>so fast</strong>! Everything was perfectly packed and in great condition.</p>
              </div>
              <img src="../../Public/assets/img/placeholder.jpg" alt="">
            </div>

            <div class="testimonial-item">
              <div class="inner-content">
                <h4>Omar Haddad</h4>
                <span>Freelancer</span>
                <p>Same here, Lina! My order arrived <strong>ahead of time</strong> and in perfect shape. I’m seriously impressed!</p>
              </div>
              <img src="../../Public/assets/img/placeholder.jpg" alt="">
            </div>

            <div class="testimonial-item">
              <div class="inner-content">
                <h4>Layla Mansour</h4>
                <span>Graphic Designer</span>
               <p>And have you tried their support team? They responded in <strong>under 5 minutes</strong> and were super helpful!</p>
              </div>
              <img src="../../Public/assets/img/placeholder.jpg" alt="">
            </div>

            <div class="testimonial-item">
              <div class="inner-content">
                <h4>Raslen Karim</h4>
                <span>Tech Enthusiast</span>
                 <p>I even got real-time updates. My delivery arrived right when they said it would. <strong>Top-tier service!</strong></p>
              </div>
              <img src="../../Public/assets/img/placeholder.jpg" alt="">
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="callback-form">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="section-heading">
            <h2>Request a <em>call back</em></h2>
            <span>Please fill in your details.</span>
          </div>
        </div>
        <div class="col-md-12">
          <div class="contact-form">
            <form id="contact" action="" method="post">
              <div class="row">
                <div class="col-lg-4 col-md-12 col-sm-12">
                  <fieldset>
                    <input name="name" type="text" class="form-control" id="name" placeholder="Full Name" required="">
                  </fieldset>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12">
                  <fieldset>
                    <input name="email" type="text" class="form-control" id="email" pattern="[^ @]*@[^ @]*"
                      placeholder="E-Mail Address" required="">
                  </fieldset>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12">
                  <fieldset>
                    <input name="subject" type="text" class="form-control" id="subject" placeholder="Subject"
                      required="">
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
                    <button type="submit" id="form-submit" class="border-button">Send Message</button>
                  </fieldset>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <br>
      <br>
      <br>
      <br>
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
            <li><a rel="nofollow" href="#" target="_blank"><i class="fab fa-facebook"></i></a></li>
<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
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
            Weclome to LogiXPress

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
            color:rgb(255, 255, 255);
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