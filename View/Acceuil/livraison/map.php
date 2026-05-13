<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Real-Time Delivery Tracking</title>

  <!-- Leaflet CSS -->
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

    .card-header {
      display: flex;
      align-items: center;
      background-color: #2ecc71;
      color: white;
      padding: 15px;
      border-radius: 10px;
      position: absolute;
      top: -35px;
      left: 2px;
      width: calc(100% - 10px);
    }

    .icon {
      background: #2ecc71;
      color: white;
      border-radius: 5px;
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
  </style>
</head>

<body>
  <div class="wrapper">
    <div class="main-panel">
      <div id="map"></div>
    </div>
  </div>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

  <script>
    const CLIENT_ID = <?php echo isset($_SESSION['id_client']) ? json_encode($_SESSION['id_client']) : 'null'; ?>;
  </script>

  <script>
    var map = L.map('map', {
      center: [36.8065, 10.1815],
      zoom: 7,
      minZoom: 6,
      maxZoom: 18,
      maxBounds: [
        [30, 7],
        [38, 12]
      ],
      maxBoundsViscosity: 1.0
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.Control.geocoder({
      defaultMarkGeocode: true
    }).on('markgeocode', function(e) {
      map.setView(e.geocode.center, 14);
    }).addTo(map);

    let livreurMarkers = {};
    let livraisonMarkers = {};
    let routeControls = {};

    function createLivreurMarker(lat, lon, statut) {
      let livreurIcon = L.icon({
        iconUrl: '../../../Public/assets/img/tracking.png',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
        popupAnchor: [0, -40]
      });
      return L.marker([lat, lon], {
        icon: livreurIcon
      });
    }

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

    async function updateFirebaseLocation() {
      try {
        await fetch('http://localhost/Project/View/Back_Office/api/updateLocation.php');
      } catch (error) {
        console.error('Error updating location from Firebase:', error);
      }
    }

    async function updateMap() {
      try {
        // First fetch: livreurs
        const livreurResponse = await fetch('http://localhost/Project/View/Acceuil/livraison/getLivreursLocation.php');
        const livreurText = await livreurResponse.text();
        let livreurData;

        try {
          livreurData = JSON.parse(livreurText);
        } catch (jsonError) {
          console.error("Failed to parse livreur JSON:", livreurText);
          return;
        }

    if (!CLIENT_ID) {
  console.warn("CLIENT_ID is not defined.");
  return;
}

console.log("Passing CLIENT_ID to PHP:", CLIENT_ID);

const livraisonResponse = await fetch(`http://localhost/Project/View/Acceuil/livraison/getLivraisonLocation.php?id_client=${CLIENT_ID}`);
const livraisonText = await livraisonResponse.text();

console.log("Raw response from PHP:", livraisonText); // DEBUG: shows full PHP output

let livraisonData;
try {
  livraisonData = JSON.parse(livraisonText);
  console.log("Parsed livraisonData:", livraisonData); // Check if it's correct
} catch (jsonError) {
  console.error("Error parsing JSON:", jsonError);
}



        // Clear existing markers
        Object.values(livreurMarkers).forEach(marker => map.removeLayer(marker));
        Object.values(livraisonMarkers).forEach(marker => map.removeLayer(marker));

        livreurMarkers = {};
        livraisonMarkers = {};

        // Loop through each livreur
        livreurData.forEach(livreurItem => {
          if (livreurItem.latitude && livreurItem.longitude) {
            let livreurLat = parseFloat(livreurItem.latitude);
            let livreurLon = parseFloat(livreurItem.longitude);
            let statut = livreurItem.Statut?.trim() || "Unknown";

            if (!isNaN(livreurLat) && !isNaN(livreurLon)) {
              let marker = createLivreurMarker(livreurLat, livreurLon, statut).addTo(map);
              livreurMarkers[livreurItem.id_livreur] = marker;

              let livraisonItem = livraisonData.find(l => l.id_livreur === livreurItem.id_livreur);
              let livraisonLat, livraisonLon, adresseLivraison;

              if (livraisonItem && livraisonItem.latitude && livraisonItem.longitude) {
                livraisonLat = parseFloat(livraisonItem.latitude);
                livraisonLon = parseFloat(livraisonItem.longitude);
                adresseLivraison = livraisonItem.Adresse_livraison || "Adresse inconnue";

                let livraisonMarker = createLivraisonMarker(livraisonLat, livraisonLon).addTo(map);
                livraisonMarker.bindPopup(`
              <b>Livraison ID:</b> ${livraisonItem.id_livraison}<br>
              <b>Adresse:</b> ${adresseLivraison}
            `);
                livraisonMarkers[livraisonItem.id_livraison] = livraisonMarker;
              }

              // Add route control if needed
              if (!routeControls[livreurItem.id_livreur] && livraisonLat !== undefined && livraisonLon !== undefined) {
                let route = L.Routing.control({
                  waypoints: [
                    L.latLng(livreurLat, livreurLon),
                    L.latLng(livraisonLat, livraisonLon)
                  ],
                  routeWhileDragging: true,
                  createMarker: () => null,
                  serviceUrl: 'https://router.project-osrm.org/route/v1'
                });

                routeControls[livreurItem.id_livreur] = {
                  control: route,
                  shownManually: false
                };
              }

              // Add popup with toggle for route
              marker.bindPopup(`
            <b>Livreur ID:</b> ${livreurItem.id_livreur}<br>
            <b>Status:</b> ${statut}<br>
            <button id="routeButton_${livreurItem.id_livreur}">Show Route</button>
          `);

              marker.on('popupopen', () => {
                let routeButton = document.getElementById(`routeButton_${livreurItem.id_livreur}`);
                let routeData = routeControls[livreurItem.id_livreur];

                if (routeButton) {
                  routeButton.addEventListener('click', () => {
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
                }
              });
            }
          }
        });

      } catch (error) {
        console.error('Error fetching data:', error);
      }
    }


    // Update every 3 seconds
    setInterval(updateFirebaseLocation, 3000);
    setInterval(updateMap, 3000);

    // Initial load
    updateMap();
  </script>
</body>

</html>