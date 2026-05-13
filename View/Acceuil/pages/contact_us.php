<?php
session_start();
require_once '../../../config/config.php'; // Adjust this path if needed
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

// Check if the user is logged in
$id = $_SESSION['id_utilisateur'] ?? null;
$user = null;

if ($id) {
    try {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("SELECT Nom, Prénom, Email, phone_number, profile_picture FROM utilisateurs WHERE id_utilisateur = :id AND Type = 'Client'");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
        exit();
    }
}
?><?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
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
    <meta charset="UTF-8">
    <title>Contact Us - LogiXpress</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../../../Public/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
    <link rel="stylesheet" href="../../../Public/assets/css/style.css">
    <link rel="stylesheet" href="../../../Public/assets/css/owl.css">

    <style>
        .page-heading {
            background-image: url("b1.jpg");
            background-size: cover;
            background-position: center;
            height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .contact-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background: #2ecc71;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .contact-container h1 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 30px;
        }

        .contact-info {
            text-align: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        .contact-form input,
        .contact-form textarea {
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 16px;
        }

        .contact-form button {
            padding: 12px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .contact-form button:hover {
            background-color: #27ae60;
        }

        footer {

            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px;
            background: #333;
        }

        .social-icons a {
            color: #2ecc71;
            font-size: 24px;
            margin: 0 10px;
            transition: 0.3s;
        }

        .social-icons a:hover {
            color: #27ae60;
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
    
</head>

<body>

    <!-- Header Info -->
  <?php require_once 'sidebar1.php'; ?>

    <!-- Navbar -->
 

    <!-- Page Banner -->
    <div class="page-heading header-text">
        <div class="container text-center">
            <h1>Contact Us</h1>
            <span>Have questions or need help? We're here to assist you anytime.</span>
        </div>
    </div>

    <!-- Navbar -->
  
    <!-- Contact Content -->
    <div class="contact-container">
        <h1>Contact Us</h1>
        <div class="contact-info">
            <p>We are here to help you with any questions or concerns. Reach out to us!</p>
            <p><i class="fa fa-envelope"></i> Email: logixpress@gmail.com</p>
            <p><i class="fa fa-phone"></i> Phone: +216 56 207 742</p>
            <div class="social-icons">
                <a href="https://www.facebook.com/share/1SMbSaQQAW/" target="_blank"><i class="fa fa-facebook"></i></a>
                <a href="https://www.instagram.com/_u/logixpress1/" target="_blank"><i class="fa fa-instagram"></i></a>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form card shadow-sm">
            <form action="submit_contact.php" method="POST" class="p-4">
                <div class="form-group floating-label">
                    <input type="text" name="name" class="form-control"
                        value="<?php echo isset($user) ? htmlspecialchars($user['Nom'] . ' ' . $user['Prénom']) : ''; ?>"
                        required>
                    <label>Your Full Name</label>
                </div>

                <div class="form-group floating-label">
                    <input type="email" name="email" class="form-control"
                        value="<?php echo isset($user) ? htmlspecialchars($user['Email']) : ''; ?>" required>
                    <label>Your Email Address</label>
                </div>

                <div class="form-group floating-label">
                    <input type="tel" name="phone" class="form-control"
                        value="<?php echo isset($user) ? htmlspecialchars($user['phone_number']) : ''; ?>">
                    <label>Your Phone Number</label>
                </div>

                <div class="form-group floating-label">
                    <textarea name="message" class="form-control" rows="6" required></textarea>
                    <label>Your Message</label>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-block">Send Message</button>
                </div>
            </form>
        </div>

    </div>
  <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-3 footer-item">
            <h4>LogiXpress</h4>
            <p>Forget waste. Embrace the future of delivery</p>
            <ul class="social-icons">
              <li><a rel="nofollow" href="#" target="_blank"><i class="fa fa-facebook"></i></a></li>
<!-- Font Awesome 6 - X (Twitter) icon -->
<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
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
  
    <!-- Scripts -->
    <script src="../../../Public/vendor/jquery/jquery.min.js"></script>
    <script src="../../../Public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>