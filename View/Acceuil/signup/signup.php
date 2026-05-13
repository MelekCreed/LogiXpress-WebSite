<?php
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

<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../../../Public/assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../../../Public/assets/img/favicon.png">
  <title>
    Material Dashboard 2 PRO by Creative Tim
  </title>

  <link rel="canonical" href="https://www.creative-tim.com/product/material-dashboard-pro" />
  <!--  Social tags      -->
  <meta name="keywords"
    content="creative tim, html dashboard, html css dashboard, web dashboard, bootstrap 5 dashboard, bootstrap 5, css3 dashboard, bootstrap 5 admin, material dashboard bootstrap 5 dashboard, frontend, responsive bootstrap 5 dashboard, material design, material dashboard bootstrap 5 dashboard">
  <meta name="description"
    content="Material Dashboard PRO is a beautiful Bootstrap 5 admin dashboard with a large number of components, designed to look beautiful, clean and organized. If you are looking for a tool to manage dates about your business, this dashboard is the thing for you.">
  <!-- Twitter Card data -->
  <meta name="twitter:card" content="product">
  <meta name="twitter:site" content="@creativetim">
  <meta name="twitter:title" content="Material Dashboard PRO by Creative Tim">
  <meta name="twitter:description"
    content="Material Dashboard PRO is a beautiful Bootstrap 5 admin dashboard with a large number of components, designed to look beautiful, clean and organized. If you are looking for a tool to manage dates about your business, this dashboard is the thing for you.">
  <meta name="twitter:creator" content="@creativetim">
  <meta name="twitter:image"
    content="/../../s3.amazonaws.com/creativetim_bucket/products/51/original/opt_mdp_bs5_thumbnail.jpg">
  <!-- Open Graph data -->
  <meta property="fb:app_id" content="655968634437471">
  <meta property="og:title" content="Material Dashboard PRO by Creative Tim" />
  <meta property="og:type" content="article" />
  <meta property="og:url" content="../../dashboards/default.php" />
  <meta property="og:image"
    content="../../../Public/../../s3.amazonaws.com/creativetim_bucket/products/51/original/opt_mdp_bs5_thumbnail.jpg" />
  <meta property="og:description"
    content="Material Dashboard PRO is a beautiful Bootstrap 5 admin dashboard with a large number of components, designed to look beautiful, clean and organized. If you are looking for a tool to manage dates about your business, this dashboard is the thing for you." />
  <meta property="og:site_name" content="Creative Tim" />
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <!-- Nucleo Icons -->
  <link href="../../../Public/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../../../Public/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
    integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer">
  <!-- Material Icons -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <!-- CSS Files -->
  <link id="pagestyle" href="../../../Public/assets/css/material-dashboard.mine63c.css?v=3.1.0" rel="stylesheet" />
  <!-- Anti-flicker snippet (recommended)  -->
  <style>
    .async-hide {
      opacity: 0 !important
    }
  </style>
  <script>
    (function(a, s, y, n, c, h, i, d, e) {
      s.className += ' ' + y;
      h.start = 1 * new Date;
      h.end = i = function() {
        s.className = s.className.replace(RegExp(' ?' + y), '')
      };
      (a[n] = a[n] || []).hide = h;
      setTimeout(function() {
        i();
        h.end = null
      }, c);
      h.timeout = c;
    })(window, document.documentElement, 'async-hide', 'dataLayer', 4000, {
      'GTM-K9BGS8K': true
    });
  </script>
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
    rel="stylesheet">
  <link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
</head>
<style>
  .page-heading {
    background-color: url("b.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100%;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
  }
</style>
<style>
  body {
     background-color: gray;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;
    min-height: 100vh;
  }
</style>
<style>
  .card-header {
    display: flex;
    align-items: center;
    background-color: #2ecc71;
    /* Unigreen color */
    color: white;
    padding: 15px;
    border-radius: 10px;
    /* Rounded edges for the header */
    position: absolute;
    top: -35px;
    left: 2px;
    width: calc(100% - 10px);
    /* To fit with the card width */
  }

  .icon {
    background: #2ecc71;
    /* Unigreen color */
    color: white;
    border-radius: 5px;
    /* Now it's rectangular */
    padding: 20px;
    margin-right: 10px;
    margin-bottom: 15px;
  }

  .card {
    border: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    margin-bottom: 30px;
  }

  .form-label {
    font-weight: 600;
  }

  .btn-primary {
    background-color: #2ecc71;
    border-color: #2ecc71;
  }

  .btn-primary:hover {
    background-color: #27ae60;
    border-color: #27ae60;
  }

  body {
    font-family: 'Poppins', sans-serif;
  }

  table.dataTable {
    font-size: 15px;
    font-weight: 400;
  }

  table.dataTable thead {
    background-color: #2ecc71;
    color: white;
    font-weight: 600;
    font-size: 16px;
  }

  table.dataTable tbody td {
    vertical-align: middle;
    padding: 12px 10px;
  }

  table.dataTable tbody tr:hover {
    background-color: #f9f9f9;
    cursor: pointer;
  }

  .btn-sm i {
    margin-right: 5px;
  }

  table.dataTable tbody tr {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    text-align: left;
  }

  table.dataTable tbody tr:hover {
    transform: scale(1.02);
    background-color: #f9f9f9;
    /* Optional: For a light hover effect */
    cursor: pointer;
    /* Adds a pointer cursor on hover */
  }
</style>
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- CSS Files -->
  <link href="../../../Public/assets/css/material-dashboard.min6c54.css?v=2.2.2" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet.locatecontrol/dist/L.Control.Locate.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
<body>

  <?php require_once '../pages/sidebar1.php'; ?>
  <div class="container">
    <div class="services">
      <div class="container">
        <div class="row">
          <main class="main-content mt-0">
            <section>
              <div class="container">
                <div class="row">
                  <!-- Left Side: Alternating Images -->
                  <div class="col-lg-5 d-none d-lg-flex h-100 my-auto pe-0 position-relative">
                    <div id="imageSlider"
                      class="position-relative bg-gradient-dark h-100 w-100 border-radius-lg d-flex flex-column justify-content-center">
                      <img id="sliderImage" src="../../../Public/assets/img/image1.jpg" alt="Slider Image"
                        class="img-fluid w-100 h-100" style="object-fit: cover; border-radius: 10px;">
                    </div>
                  </div>

                  <script>
                    // JavaScript to alternate images
                    const images = [
                      "../../../Public/assets/img/image1.jpg",
                      "../../../Public/assets/img/image2.jpg",
                      "../../../Public/assets/img/image3.jpg"
                    ];

                    let currentIndex = 0;

                    const sliderImage = document.getElementById("sliderImage");

                    function changeImage() {
                      console.log(`Changing to: ${images[currentIndex]}`); // Debugging
                      sliderImage.src = images[currentIndex];
                      currentIndex = (currentIndex + 1) % images.length; // Loop through images
                    }

                    // Set initial image and start alternation
                    setInterval(changeImage, 3000); // Change image every 3 seconds
                  </script>
                  <div class="col-lg-6 col-md-8 col-sm-10 mx-auto d-flex flex-column justify-content-center">
                    <div class="card z-index-0">
                      <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
<div class="bg-gradient-success shadow-success border-radius-lg py-3 pe-1" style="width: 470px;">
                          <h4 class="text-white font-weight-bolder text-center mt-2 mb-0"><br>Register with</h4>
                          <div class="row mt-3">
                            <div class="col-2 text-center ms-auto">
                              <a class="btn btn-link px-3" href="javascript:;">
                                <i class="fa fa-facebook text-white text-lg"></i>
                              </a>
                            </div>
                            <div class="col-2 text-center px-1">
                              <a class="btn btn-link px-3" href="javascript:;">
                                <i class="fa fa-github text-white text-lg"></i>
                              </a>
                            </div>
                            <div class="col-2 text-center me-auto">
                              <a class="btn btn-link px-3" href="javascript:;">
                                <i class="fa fa-google text-white text-lg"></i>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-body">
                        <form id="registrationForm" action="signform.php" method="POST" enctype="multipart/form-data" novalidate>
                          <div class="mb-3">
                            <label for="nom" class="form-label">Name:</label>
                            <input type="text" class="form-control" name="nom" id="nom" required>
                            <div class="text-danger" id="error-nom"></div>
                          </div>

                          <div class="mb-3">
                            <label for="prenom" class="form-label">Last Name:</label>
                            <input type="text" class="form-control" name="prenom" id="prenom" required>
                            <div class="text-danger" id="error-prenom"></div>
                          </div>

                          <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                            <div class="text-danger" id="error-email"></div>
                          </div>

                          <div class="mb-3">
                            <label for="mot_de_passe" class="form-label">Password:</label>
                            <input type="password" class="form-control" name="mot_de_passe" id="mot_de_passe" required>
                            <div class="text-danger" id="error-motdepasse"></div>
                          </div>

                          <div class="mb-3">
                            <label for="type" class="form-label">Type:</label>
                            <select class="form-select" name="type" id="type" required>
                              <option value="Client">Client</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number:</label>
                            <input type="text" class="form-control" name="phone_number" id="phone" required>
                            <div class="text-danger" id="error-phone"></div>
                          </div>

                          <div class="mb-3">
                            <label for="profile_picture" class="form-label">Profile Picture:</label>
                            <input type="file" class="form-control" name="profile_picture" id="profile_picture" required>
                            <div class="text-danger" id="error-picture"></div>
                          </div>

                          <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg">Sign Up</button>
                          </div>
                        </form>
                      </div>

                      <div class="card-footer text-center">
                        <p>Already have an account? <a href="../signin/basic.php" class="text-success">Sign In</a></p>
                      </div>

                      <!-- JS de Validation -->
                      <script>
                        document.getElementById('registrationForm').addEventListener('submit', function(event) {
                          let isValid = true;

                          // Nom
                          const nom = document.getElementById('nom').value.trim();
                          if (nom === '' || !/^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]+$/.test(nom)) {
                            document.getElementById('error-nom').textContent = 'Veuillez entrer un nom valide.';
                            isValid = false;
                          } else {
                            document.getElementById('error-nom').textContent = '';
                          }

                          // Prénom
                          const prenom = document.getElementById('prenom').value.trim();
                          if (prenom === '' || !/^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]+$/.test(prenom)) {
                            document.getElementById('error-prenom').textContent = 'Veuillez entrer un prénom valide.';
                            isValid = false;
                          } else {
                            document.getElementById('error-prenom').textContent = '';
                          }

                          // Email
                          const email = document.getElementById('email').value.trim();
                          if (email === '' || !/^\S+@\S+\.\S+$/.test(email)) {
                            document.getElementById('error-email').textContent = 'Veuillez entrer un email valide.';
                            isValid = false;
                          } else {
                            document.getElementById('error-email').textContent = '';
                          }

                          // Mot de passe
                          const motdepasse = document.getElementById('mot_de_passe').value;
                          if (motdepasse.length < 6) {
                            document.getElementById('error-motdepasse').textContent = 'Le mot de passe doit contenir au moins 6 caractères.';
                            isValid = false;
                          } else {
                            document.getElementById('error-motdepasse').textContent = '';
                          }

                          // Numéro de téléphone
                          const phone = document.getElementById('phone').value.trim();
                          if (!/^\d{8}$/.test(phone)) {
                            document.getElementById('error-phone').textContent = 'Le numéro de téléphone doit contenir 8 chiffres.';
                            isValid = false;
                          } else {
                            document.getElementById('error-phone').textContent = '';
                          }

                          // Photo de profil
                          const profilePicture = document.getElementById('profile_picture').files.length;
                          if (profilePicture === 0) {
                            document.getElementById('error-picture').textContent = 'Veuillez télécharger une photo de profil.';
                            isValid = false;
                          } else {
                            document.getElementById('error-picture').textContent = '';
                          }

                          // Si une erreur -> Empêcher l'envoi
                          if (!isValid) {
                            event.preventDefault();
                          }
                        });
                      </script>


            </section>
          </main>
        </div>
      </div>
    </div>
  </div>


  <!--   Core JS Files   -->
  <script src="../../../Public/assets/js/core/popper.min.js"></script>
  <script src="../../../Public/assets/js/core/bootstrap.min.js"></script>
  <script src="../../../Public/assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../../../Public/assets/js/plugins/smooth-scrollbar.min.js"></script>
  <!-- Kanban scripts -->
  <script src="../../../Public/assets/js/plugins/dragula/dragula.min.js"></script>
  <script src="../../../Public/assets/js/plugins/jkanban/jkanban.min.js"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="../../../Public/assets/buttons.github.io/buttons.js"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../../../Public/assets/js/material-dashboard.mine63c.js?v=3.1.0"></script>
  <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
    integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
    data-cf-beacon='{"rayId":"9284daec8a15ee69","version":"2025.1.0","serverTiming":{"name":{"cfExtPri":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"1b7cbb72744b40c580f8633c6b62637e","b":1}'
    crossorigin="anonymous"></script>
  <script>
    function showSuccessPopup() {
      alert("Register successful!");
      setTimeout(function() {
        window.location.href = '../index.php';
      }, 3000);
    }

    window.onload = function() {
      if (window.location.href.indexOf("success=true") !== -1) {
        showSuccessPopup();
      }
    };
  </script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>