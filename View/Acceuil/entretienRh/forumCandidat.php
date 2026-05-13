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
<?php require_once "../../../config/config.php"; 
?>
  <head>
  <style>
  
  #datetime {
    background-color: white;
    color: black;
  }

  
  .flatpickr-input {
    background-color: white !important; 
    color: black !important;
  }

  
  .flatpickr-calendar {
    background-color: #fff;
    border: 1px solid #ccc;
  }
</style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>Our Delivery Services | LogiXpress Products</title>

    <!-- Bootstrap core CSS -->
    <link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
    <link rel="stylesheet" href="../../../Public/assets/css/style.css">
    <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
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

    
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      .profile-icon {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          object-fit: cover;
          margin-right: 10px;
      }

      .dropdown-menu {
          animation: fadeInDown 0.3s ease-in-out;
      }

      @keyframes fadeInDown {
          from {
              opacity: 0;
              transform: translateY(-10px);
          }

          to {
              opacity: 1;
              transform: translateY(0);
          }
      }

      .nav-link:hover,
      .dropdown-item:hover {
          color: #2ecc71 !important;
          transition: background-color 0.3s, color 0.3s;
      }

      .navbar {
          height: 80px;
          display: flex;
          align-items: center;
      }

      .nav-item.active .nav-link {
          font-weight: bold;
          color: #2ecc71 !important;
      }
  </style>  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
   <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <style>
      .profile-icon {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          object-fit: cover;
          margin-right: 10px;
      }

      .dropdown-menu {
          animation: fadeInDown 0.3s ease-in-out;
      }

      @keyframes fadeInDown {
          from {
              opacity: 0;
              transform: translateY(-10px);
          }

          to {
              opacity: 1;
              transform: translateY(0);
          }
      }

      .nav-link:hover,
      .dropdown-item:hover {
          color: #2ecc71 !important;
          transition: background-color 0.3s, color 0.3s;
      }

      .navbar {
          height: 80px;
          display: flex;
          align-items: center;
      }

      .nav-item.active .nav-link {
          font-weight: bold;
          color: #2ecc71 !important;
      }
  </style>
  <style>
      .social-icons a {
          color:rgb(249, 249, 249);
          font-size: 24px;
          margin: 0 10px;
          transition: 0.3s;
      }

      .social-icons a:hover {
          color: #27ae60;
      }
  </style>
  <style>
    .page-heading {
        background-image: url("cv.jpg");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 300px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

   
</style>
  <div class="sub-header">
      <div class="container">
          <div class="row">
              <div class="col-md-8 col-xs-12">
                  <ul class="left-info">
                      <li><a href="#"><i class="fa fa-envelope"></i> logixpress@gmail.com</a></li>
                      <li><a href="#"><i class="fa fa-phone"></i> +216 56 207 742</a></li>
                  </ul>
              </div>
              <div class="col-md-4 text-right">
                 <div class="social-icons">
                <a href="https://www.facebook.com/share/1SMbSaQQAW/" target="_blank"><i class="fa fa-facebook"></i></a>
                <a href="https://www.instagram.com/_u/logixpress1/" target="_blank"><i class="fa fa-instagram"></i></a>
            </div>
              </div>
          </div>
      </div>
  </div>

  <header>
      <nav class="navbar navbar-expand-lg">
          <div class="container">
              <a class="navbar-brand" href="../clientpage.php">
                  <div class="text-start">
                      <img src="http://localhost/Project/Public/assets/images/logo.png" alt="LogiXpress Logo" height="50">
                  </div>
              </a>
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
                  <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarResponsive">
                  <ul class="navbar-nav ml-auto">

                      <li class="nav-item <?php echo isActive('clientpage.php'); ?>">
                          <a class="nav-link" href="../clientpage.php">
                              <i class="fas fa-home me-2"></i> Home
                          </a>
                      </li>

                      <li class="nav-item <?php echo isActive('meet.php'); ?>">
                          <a class="nav-link" href="../meet.php">
                              <i class="fas fa-users"></i> Meet
                          </a>
                      </li>

                      <li class="nav-item <?php echo isActive('FrontEmballage.php'); ?>">
                          <a class="nav-link" href="../FrontEmballage.php">
                              <i class="fas fa-box-open"></i> Packages
                          </a>
                      </li>

                      <li class="nav-item <?php echo isActive('claim.php'); ?>">
                          <a class="nav-link <?php echo ($nombreReponses > 0 ? 'text-danger' : ''); ?>" href="../pages/claim.php">
                              <i class="material-icons">report</i> Claims
                              <?php if ($nombreReponses > 0): ?>
                                  <span class="badge bg-danger text-white"><?php echo $nombreReponses; ?></span>
                              <?php endif; ?>
                          </a>
                      </li>

                      <li class="nav-item dropdown <?php echo isActive('about'); ?>">
                          <a class="dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button">
                              <i class="fas fa-info-circle"></i> About
                          </a>
                          <div class="dropdown-menu">
                              <a class="dropdown-item" href="../pages/about.php"><i class="fas fa-building"></i> About Us</a>
                              <a class="dropdown-item" href="../pages/blog.php"><i class="fas fa-blog"></i> Blog</a>
                              <a class="dropdown-item" href="../pages/testimonials.php"><i class="fas fa-comment-dots"></i> Testimonials</a>
                              <a class="dropdown-item" href="../pages/terms.php"><i class="fas fa-file-contract"></i> Terms</a>
                          </div>
                      </li>

                      <li class="nav-item dropdown <?php echo isActive('delivery'); ?>">
                          <a class="dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button">
                              <i class="fas fa-truck"></i> Deliveries
                          </a>
                          <div class="dropdown-menu">
                              <a class="dropdown-item" href="../pages/ajouterlivraison.php"><i class="fas fa-plus-circle"></i> Add Delivery</a>
                              <a class="dropdown-item" href="../pages/ListeLiv.php"><i class="fas fa-list"></i> List of Deliveries</a>
                              <a class="dropdown-item" href="../pages/map.php"><i class="fas fa-map-marked-alt"></i> Map of Deliveries</a>
                          </div>
                      </li>
                        <li class="nav-item <?php echo isActive('forumCandidat.php'); ?>">
                          <a class="nav-link" href="../entretienRh/forumCandidat.php">
                              <i class="fa fa-user-plus me-2"></i> Join Us
                          </a>
                      </li>


                      <?php if (isset($_SESSION['user_id'])) { ?>
                          <li class="nav-item <?php echo isActive('clientpage.php'); ?>">
                              <a class="nav-link" href="clientpage.php">My Profile</a>
                          </li>
                      <?php } else { ?>
                          <li class="nav-item dropdown <?php echo isActive('signin/basic.php') || isActive('signup/signup.php') ? 'active' : ''; ?>">
                              <a class="dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button">
                                  <i class="fas fa-user"></i> Account
                              </a>
                              <div class="dropdown-menu">
                                  <a class="dropdown-item <?php echo isActive('signin/basic.php'); ?>" href="../signin/basic.php">
                                      <i class="fas fa-sign-in-alt me-2"></i> Sign in
                                  </a>
                                  <a class="dropdown-item <?php echo isActive('signup/signup.php'); ?>" href="../signup/signup.php">
                                      <i class="fas fa-user-plus me-2"></i> Register / Sign Up
                                  </a>
                                    </a>
                                    <a class="dropdown-item" href="../../../View/Back_Office/Réclamations/logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Log Out
                                </a>
                              </div>
                          </li>

                      <?php } ?>

                      <?php if (isset($_SESSION['id_utilisateur'])) { ?>
                          <li class="nav-item dropdown">
                              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" data-toggle="dropdown">
                                  <?php
                                    if (!empty($user['profile_picture'])) {
                                        echo '<img src="data:image/jpeg;base64,' . base64_encode($user['profile_picture']) . '" alt="Profile Icon" class="profile-icon" />';
                                    } else {
                                        echo '<i class="fa fa-user-circle" style="font-size: 40px; margin-right: 10px;"></i>';
                                    }
                                    ?>
                                  <span><?php echo htmlspecialchars($user['Nom'] . ' ' . $user['Prénom']); ?></span>
                              </a>
                              <div class="dropdown-menu dropdown-menu-right">
                                  <a class="dropdown-item" href="../view_profile.php"><i class="fas fa-user-circle me-2"></i> My Profile</a>
                                  <a class="dropdown-item" href="../edit_profile.php"><i class="fas fa-user-edit me-2"></i> Edit Profile</a>
                                 
                              </div>
                          </li>
                      <?php } ?>
                  </ul>
              </div>
          </div>
      </nav>
  </header>

    <!-- Page Content -->
    <div class="page-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <h1>Join Us</h1>
            <span>Please Fill This Form</span>
          </div>
        </div>
      </div>
    </div>

    <div class="services">
      
        <div class="callback-form">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Request to <em>Join us</em></h2>
              <span>Fill This Form</span>
            </div>
          </div>
          <div class="col-md-12">
            <div class="contact-form">
              <form id="contact" action="conAjouterCandidat.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-lg-6">
                    <fieldset>
                      <input  type="text" name="nom" id="nom"  class="form-control" placeholder="Last Name" />
                    </fieldset>
                  </div>
                  <div class="col-lg-6">
                    <fieldset>
                      <input class="form-control" type="text" name="prenom" id="prenom" placeholder="Name"/>
                    </fieldset>
                  </div>
                  <div class="col-lg-6 col-md-12 col-sm-12">
                    <fieldset>
                      <input type="text" name="email" id="email" class="form-control" placeholder="Email"/>
                    </fieldset>
                  </div>

                  
                  <div class="col-lg-6">
                    <fieldset>
                      <input  type="text" name="telephone" id="telephone" class="form-control" placeholder="Phone Number" />
                    </fieldset>
                  </div>



                  <div class="col-lg-6">
                    <fieldset>
                    <input type="text" name="date" id="datetime" class="form-control" placeholder="YYYY/MM/DD HH:MM" />

                    </fieldset>
                  </div>


                  <div class="col-lg-6">
  <fieldset>
    <!-- Hidden file input -->
    <input type="file" name="CV" id="CV" accept=".pdf" style="display: none;" />

    <!-- Upload button -->
    <button type="button" id="form-submit" class="border-button">Upload Your CV</button>

    <!-- File info section -->
    <div id="file-info" style="margin-top: 10px; display: none;">
      <p id="file-name" style="margin-bottom: 5px;"></p>
      <button type="button" id="view-btn" class="border-button">View</button>
      <button type="button" id="delete-btn" class="border-button">Delete</button>
    </div>
  </fieldset>
</div>


                  
                  <div class="col-lg-12">
                    <fieldset>
                      <button type="submit" id="form-submit" href="#" class="border-button">Submit</button>
                    </fieldset>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
         

          

         

          

          
        </div>

        <br>
        <br>

       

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
              <li><a rel="nofollow" href="#" target="_blank"><i class="fa fa-facebook"></i></a></li>
              <li><a href="#"><i class="fa fa-twitter"></i></a></li>
              <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
            </ul>
          </div>
          <div class="col-md-3 footer-item">
            <h4>Useful Links</h4>
            <ul class="menu-list">
              <li><a href="../clientpage.php">HomePage</a></li>
              <li><a href="../pages/ajouterlivraison.php">Deliveries</a></li>
              <li><a href="../pages/claim.php">Claims</a></li>
              <li><a href="../FrontEmballage.php">Packages</a></li>
              <li><a href="../meet.php">Meet</a></li>
            </ul>
          </div>
          <div class="col-md-3 footer-item">
            <h4>Additional Pages</h4>
            <ul class="menu-list">
            
              <li><a href="../pages/about.php">About Us</a></li>
              <li><a href="../pages/blog.php">Blog</a></li>
              <li><a href="../pages/testimonials.php">Testimonials</a></li>
              <li><a href="../pages/terms.php">Terms</a></li>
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

<script>
  const fileInput = document.getElementById('CV');
  const uploadBtn = document.getElementById('form-submit');
  const fileInfo = document.getElementById('file-info');
  const fileNameDisplay = document.getElementById('file-name');
  const viewBtn = document.getElementById('view-btn');
  const deleteBtn = document.getElementById('delete-btn');

  uploadBtn.addEventListener('click', () => {
    fileInput.click();
  });

  fileInput.addEventListener('change', () => {
    if (fileInput.files.length > 0) {
      const file = fileInput.files[0];

      // Hide upload button
      uploadBtn.style.display = 'none';

      // Show file info
      fileNameDisplay.textContent = "Selected file: " + file.name;
      fileInfo.style.display = 'block';

      // View button
      viewBtn.onclick = () => {
        const fileURL = URL.createObjectURL(file);
        window.open(fileURL, '_blank');
      };

      // Delete button
      deleteBtn.onclick = () => {
        fileInput.value = '';
        fileInfo.style.display = 'none';
        uploadBtn.style.display = 'inline-block'; // Show upload button again
      };
    }
  });
</script>
<!-- Initialize Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  flatpickr("#datetime", {
    enableTime: true,
    dateFormat: "YYYY/mmm/dd H:i",  // yyyy/mm/dd HH:MM
    time_24hr: true           // Use 24-hour time
  });
</script>
  </body>
</html>