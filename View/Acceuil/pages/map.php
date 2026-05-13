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

if (!isset($_SESSION['id_client'])) {
  // Redirect to login or show an error
  exit('You must be logged in to view this page.');
}

$id_client_session = $_SESSION['id_client'];
require_once '../../../config/config.php';
require_once '../../../Model/Livraison.php';
require_once '../../../Controller/LivraisonC.php';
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
$livraisonC = new LivraisonC();
$livraisons = $livraisonC->afficherLivraisons1($id_client_session);

?>
<!DOCTYPE html>
<html lang="en">
<?php require_once '../includes/header.php'; ?>

<head>

  <title>Real-Time Delivery Tracking</title>

  <!-- Leaflet.js CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
  <style>
    #map {
      height: 600px;
      width: 100%;
    }

    .livreur-popup {
      font-size: 14px;
    }

    #routeButton {
      margin: 10px;
      padding: 8px 16px;
      background-color: blue;
      color: white;
      border: none;
      cursor: pointer;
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

    <style>.content {
      height: 600px;
      /* Or any appropriate height */
      overflow-y: auto;
      border: 1px solid #ccc;
      /* Optional: just to visualize the container */
      position: relative;
    }

    #map {
      height: 100%;
      /* Makes sure the map fills the parent div */
      min-height: 500px;
      /* Optional: ensures visibility */
    }
  </style>

  </style>
  <link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
</head>


<body class="">

  <?php require_once 'sidebar1.php'; ?>


  <div id="map"></div>

  <!-- Leaflet.js Library -->
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
  <div class="content">


    <script>
      // Initialize the map centered on Tunisia with max bounds
      var map = L.map('map', {
        center: [36.8065, 10.1815], // Tunis as the center
        zoom: 7, // Initial zoom level
        minZoom: 6, // Prevent excessive zooming out
        maxZoom: 18, // Allow zooming in
        maxBounds: [
          [30, 7], // Southwest corner (near Algeria/Libya)
          [38, 12] // Northeast corner (Mediterranean)
        ],
        maxBoundsViscosity: 1.0 // Makes sure the user can't drag outside
      });

      // Load OpenStreetMap tiles
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(map);

      // Add a search control to the map
      L.Control.geocoder({
        defaultMarkGeocode: true
      }).on('markgeocode', function(e) {
        var latlng = e.geocode.center;
        map.setView(latlng, 14); // Zoom in on the searched location
      }).addTo(map);

      let livreurMarkers = {}; // Store markers for each livreur
      let livraisonMarkers = {}; // Store livraison markers
      let routeControls = {}; // Store routing controls

      // Function to create custom markers for livreurs
      function createLivreurMarker(lat, lon, statut) {
        let livreurIcon = L.icon({
          iconUrl: statut === 'Disponible' ? '../../../Public/assets/img/tracking.png' : '../../../Public/assets/img/tracking.png',
          iconSize: [40, 40],
          iconAnchor: [20, 40],
          popupAnchor: [0, -40]
        });

        return L.marker([lat, lon], {
          icon: livreurIcon
        });
      }

      // Function to create icon markers for livraison locations
      function createLivraisonMarker(lat, lon) {
        let livraisonIcon = L.icon({
          iconUrl: '../../../Public/assets/img/location.png',
          iconSize: [35, 35],
          iconAnchor: [17, 35],
          popupAnchor: [0, -35]
        });

        return L.marker([lat, lon], {
          icon: livraisonIcon
        });
      }

      // Function to fetch Firebase data and update MySQL periodically
      async function updateFirebaseLocation() {
        try {
          // Fetch the data from Firebase and update MySQL
          await fetch('http://localhost/Project/View/Back_Office/api/updateLocation.php');
        } catch (error) {
          console.error('Error updating location from Firebase:', error);
        }
      }

      // Function to update the map with live data
      async function updateMap() {
        try {
          // Fetch updated location data from MySQL
          let livreurResponse = await fetch('http://localhost/Project/View/Back_Office/api/getLivreursLocation.php');
          let livreurData = await livreurResponse.json();

          let livraisonResponse = await fetch('http://localhost/Project/View/Back_Office/api/getLivraisonLocation.php');
          let livraisonData = await livraisonResponse.json();

          // Remove all old markers from the map
          Object.values(livreurMarkers).forEach(marker => map.removeLayer(marker));
          Object.values(livraisonMarkers).forEach(marker => map.removeLayer(marker));

          livreurMarkers = {};
          livraisonMarkers = {};

          // Add new markers based on updated data
          livreurData.forEach(livreurItem => {
            if (livreurItem.latitude && livreurItem.longitude) {
              let livreurLat = parseFloat(livreurItem.latitude);
              let livreurLon = parseFloat(livreurItem.longitude);
              let statut = livreurItem.Statut?.trim() || "Unknown";

              if (!isNaN(livreurLat) && !isNaN(livreurLon)) {
                // Create the livreur marker
                let marker = createLivreurMarker(livreurLat, livreurLon, statut).addTo(map);
                livreurMarkers[livreurItem.id_livreur] = marker;

                // Handle livraison marker logic
                let livraisonItem = livraisonData.find(l => l.id_livreur === livreurItem.id_livreur);
                let livraisonLat, livraisonLon, adresseLivraison;

                if (livraisonItem && livraisonItem.latitude && livraisonItem.longitude) {
                  livraisonLat = parseFloat(livraisonItem.latitude);
                  livraisonLon = parseFloat(livraisonItem.longitude);
                  adresseLivraison = livraisonItem.Adresse_livraison || "Adresse inconnue";

                  let livraisonMarker = createLivraisonMarker(livraisonLat, livraisonLon).addTo(map);
                  livraisonMarker.bindPopup(`
              <b>Delivery ID:</b> ${livraisonItem.id_livraison}<br>
              <b>Adress:</b> ${adresseLivraison}
            `);
                  livraisonMarkers[livraisonItem.id_livraison] = livraisonMarker;
                }

                // Add route if needed
                if (!routeControls[livreurItem.id_livreur] && livraisonLat !== undefined && livraisonLon !== undefined) {
                  let route = L.Routing.control({
                    waypoints: [
                      L.latLng(livreurLat, livreurLon),
                      L.latLng(livraisonLat, livraisonLon)
                    ],
                    routeWhileDragging: true,
                    createMarker: function() {
                      return null;
                    },
                    serviceUrl: 'https://router.project-osrm.org/route/v1'
                  });

                  routeControls[livreurItem.id_livreur] = {
                    control: route,
                    shownManually: false
                  };
                }

                // Add popup with a button to toggle route visibility
                marker.bindPopup(`
            <b>Courier ID:</b> ${livreurItem.id_livreur}<br>
            <b>Status:</b> ${statut}<br>
            <button id="routeButton_${livreurItem.id_livreur}">Show Route</button>
          `);

                // Attach event for showing/hiding route
                marker.on('popupopen', function() {
                  let routeButton = document.getElementById(`routeButton_${livreurItem.id_livreur}`);
                  let routeData = routeControls[livreurItem.id_livreur];

                  routeButton.addEventListener('click', function() {
                    if (routeData.shownManually) {
                      routeData.control.remove();
                      routeData.shownManually = false;
                      routeButton.textContent = "Show Route";
                    } else {
                      routeData.control.addTo(map);
                      routeData.shownManually = true;
                      routeButton.textContent = "Hide Route";
                    }
                  });
                });
              }
            }
          });
        } catch (error) {
          console.error('Error fetching data:', error);
        }
      }

      // Call updateFirebaseLocation periodically to update Firebase to MySQL
      setInterval(updateFirebaseLocation, 3000); // Update every 5 seconds

      // Update the map every 5 seconds with the latest MySQL data
      setInterval(updateMap, 3000);

      // Initial load of map data
      updateMap();
    </script>
  </div>
  <?php require_once '../includes/footer.php'; ?>
  <script src="../../../Public/vendor/jquery/jquery.min.js"></script>
  <script src="../../../Public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Additional Scripts -->
  <script src="../../../Public/assets/js/custom.js"></script>
  <script src="../../../Public/assets/js/owl.js"></script>
  <script src="../../../Public/assets/js/slick.js"></script>
  <script src="../../../Public/assets/js/accordions.js"></script>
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
            Welcome to LogiXPress
          </p>
        </div>
      </div>
    </div>
  </div>

</body>

</html>
