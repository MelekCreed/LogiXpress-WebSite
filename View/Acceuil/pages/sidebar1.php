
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
                          <a class="nav-link <?php echo ($nombreReponses > 0 ? 'text-danger' : ''); ?>" href="claim.php">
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
                              <a class="dropdown-item" href="ajouterlivraison.php"><i class="fas fa-plus-circle"></i> Add Delivery</a>
                              <a class="dropdown-item" href="ListeLiv.php"><i class="fas fa-list"></i> List of Deliveries</a>
                              <a class="dropdown-item" href="map.php"><i class="fas fa-map-marked-alt"></i> Map of Deliveries</a>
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
      <script>
    window.addEventListener("pageshow", function(event) {
        if (event.persisted || (window.performance && window.performance.getEntriesByType("navigation")[0].type === "back_forward")) {
            // Forcer un rechargement complet
            window.location.reload();
        }
    });
</script>
  </header>