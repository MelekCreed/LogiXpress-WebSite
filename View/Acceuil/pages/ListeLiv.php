  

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
<?php

?>
<?php require_once '../includes/header.php'; ?>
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
<link href="../../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../../../Public/assets/css/fontawesome.css">
  <link rel="stylesheet" href="../../../Public/assets/css/style.css">
  <link rel="stylesheet" href="../../../Public/assets/css/owl.css">
<body class="">
  <?php require_once 'sidebar1.php';?>




 <div class="content">
        <div class="content">
          <div class="container-fluid">
            <div class="content">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-12">
                    <div class="card">
                        <div class="card-icon">
                        </div>
                      </div>
                      <div class="card-body">
                           <div class="card-body">
                            <br>
                                <h1 class="mb-0 text-center">List Of Deliveries</h1>

                            </div>
                        <div class="material-datatables">
                          <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <thead>
                              <tr>
                                <th>
                                  <h6 style="text-align: center;padding-right: 20px;">Delivery<br>ID</h6>
                                </th>
                                <th>
                                  <h6 style="text-align: center;">Delivery<br>Adress</h6>
                                </th>
                                <th>
                                  <h6 style="text-align: center;padding-right: 20px;">Status</h6>
                                </th>
                                <th>
                                  <h6 style="padding-right: 20px;">Price</h6>
                                </th>
                                <th>
                                  <h6 style="text-align: center;">Paiement<br>Status</h6>
                                </th>
                                <th>
                                  <h6 style="text-align: center;">Paiement<br>Type</h6>
                                </th>
                                <th>
                                  <h6 style="padding-right: 20px;">Description</h6>
                                </th>
                                <th class="disabled-sorting text-center">
                                  <h4 style="text-align: center; font-weight: bold;">Actions</h4>
                                </th>
                              </tr>
                            </thead>
                            <tfoot>
                              <tr>
                                <th>Delivery ID</th>
                                <th>Delivery Adress</th>
                                <th>Status</th>
                                <th>Price</th>
                                <th>Paiement Status</th>
                                <th>Paiement Type</th>
                                <th>Description</th>
                                <th class="text-center">Actions</th>
                              </tr>
                            </tfoot>
                            <tbody>
                              <?php foreach ($livraisons as $livraison): ?>
                                <tr>
                                  <td class="clickable-row" data-toggle="modal" data-target="#viewLivraisonModal"
                                    data-id="<?= htmlspecialchars($livraison['id_livraison']) ?>"
                                    data-adresse="<?= htmlspecialchars($livraison['Adresse_livraison']) ?>"
                                    data-etat="<?= htmlspecialchars($livraison['Etat']) ?>"
                                    data-montant="<?= htmlspecialchars($livraison['Montant']) ?>"
                                    data-statut="<?= htmlspecialchars($livraison['Statut_paiement']) ?>"
                                    data-mode="<?= htmlspecialchars($livraison['Mode_paiement']) ?>"
                                    data-description="<?= htmlspecialchars($livraison['Description']) ?>">
                                    <?= htmlspecialchars($livraison['id_livraison']) ?>
                                  </td>
                                  
                                  <td><?= htmlspecialchars(string: $livraison['Adresse_livraison']) ?></td>
                                  <td><?= htmlspecialchars($livraison['Etat']) ?></td>
                                  <td><?= htmlspecialchars($livraison['Montant']) ?></td>
                                  <td><?= htmlspecialchars($livraison['Statut_paiement']) ?></td>
                                  <td><?= htmlspecialchars($livraison['Mode_paiement']) ?></td>
                                  <td><?= substr(htmlspecialchars($livraison['Description']), 0, 30) ?>...</td> <!-- Shortened for display -->
                                  <td class="text-right">
                                    <div class="d-flex justify-content-start">
                                      <a href="SupprimerLivraison.php?id_livraison=<?= $livraison['id_livraison'] ?>"
                                        class="btn btn-danger mr-2" ">
                                        <i class=" material-icons">delete</i> 
                                      </a>
                                      <button type="button" class="btn btn-warning open-modal"
                                        data-toggle="modal" data-target="#exampleModal"
                                        data-id="<?= $livraison['id_livraison'] ?>">
                                        <i class="material-icons">edit</i> 
                                      </button>
                                    </div>
                                  </td>

                                </tr>
                              <?php endforeach; ?>

                            </tbody>
                          </table>
                          <a href="ajouterlivraison.php" class="btn btn-unigreen btn-md open-modal">
                            <i class="material-icons">add</i>
                          </a>


                        </div>
                      </div>
                      <!-- end content-->
                    </div>
                    <!--  end card  -->
                  </div>
                  <!-- end col-md-12 -->
                </div>
                <!-- end row -->
              </div>
            </div>
          </div>
        </div>
      </div>


  <!--  end card  -->
  
  <?php require_once '../includes/footer.php'; ?>
  </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const modifyButtons = document.querySelectorAll('.open-modal');

      modifyButtons.forEach(button => {
        button.addEventListener('click', function() {
          const tr = this.closest('tr');

          const id = this.getAttribute('data-id');
          const adresse = tr.querySelector('td:nth-child(2)').textContent.trim();
          const etat = tr.querySelector('td:nth-child(3)').textContent.trim();
          const montant = tr.querySelector('td:nth-child(4)').textContent.trim();
          const statut = tr.querySelector('td:nth-child(5)').textContent.trim();
          const mode = tr.querySelector('td:nth-child(6)').textContent.trim();
          const description = tr.querySelector('td:nth-child(7)').textContent.trim().replace('...', '');

          document.querySelector('#exampleModal input[name="id_livraison"]').value = id;
          document.querySelector('#exampleModal textarea[name="adresse_livraison"]').value = adresse;
          document.querySelector('#exampleModal input[name="etat"]').value = etat;
          document.querySelector('#exampleModal input[name="montant"]').value = montant;
          document.querySelector('#exampleModal input[name="statut_paiement"]').value = statut;
          document.querySelector('#exampleModal select[name="mode_paiement"]').value = mode;
          document.querySelector('#exampleModal textarea[name="description"]').value = description;
        });
      });
    });
  </script>
<!-- jQuery (necessary for Bootstrap's JS plugins) -->

<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title fw-bold fs-4" id="exampleModalLabel">Modify Deliveries</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="UpdateLivraison_client.php">
          <input type="hidden" name="id_livraison">

          <div class="form-group mb-4">
            <label for="adresse_livraison" class="fw-semibold">Delivery Adress:</label>
            <textarea id="adresse_livraison" name="adresse_livraison" class="form-control py-2 px-3" required></textarea>
          </div>

          <div class="form-group mb-4">
            <label for="etat" class="fw-semibold">Status:</label>
            <input type="text" id="etat" name="etat" class="form-control py-2 px-3" disabled>
          </div>

          <div class="form-group mb-4">
            <label for="montant" class="fw-semibold">Price:</label>
            <input type="text" id="montant" name="montant" class="form-control py-2 px-3" disabled>
          </div>

          <div class="form-group mb-4">
            <label for="statut_paiement" class="fw-semibold">Paiement Status:</label>
            <input type="text" id="statut_paiement" name="statut_paiement" class="form-control py-2 px-3" disabled>
          </div>
          <label for="mode_paiement" class="fw-semibold">Paiement Type:</label>

          <div class="form-group mb-4">
            <select name="mode_paiement" id="mode_paiement" class="form-control py-2 px-3" required>
              <option value="Cash">Cash</option>
              <option value="Credit Card">Credit Card</option>
              <option value="Debit Card">Debit Card</option>
              <option value="Bank Transfer">Bank Transfer</option>
              <option value="Apple Pay">Apple Pay</option>
              <option value="Google Pay">Google Pay</option>
              <option value="PayPal">PayPal</option>
              <option value="Skrill">Skrill</option>
              <option value="Cash on Delivery">Cash on Delivery</option>
              <option value="Bitcoin">Bitcoin</option>
              <option value="Ethereum">Ethereum</option>
              <option value="Cheque">Cheque</option>
            </select>
          </div>
          <label for="description" class="fw-semibold">Description:</label>

          <div class="form-group mb-4">
            <textarea id="description" name="description" class="form-control py-2 px-3" required></textarea>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary px-4 py-2">Modify</button>
            <button type="button" class="btn btn-secondary px-4 py-2" data-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Principal -->
<div class="modal fade" id="addLivraisonModal" tabindex="-1" role="dialog" aria-labelledby="addLivraisonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title fw-bold fs-4" id="addLivraisonLabel">Ajouter une Livraison</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="AjouterLivraison_client.php">
          <div class="form-group mb-4">
            <label for="adresse" class="fw-semibold">Adresse:</label>
            <input type="text" id="adresse" name="adresse" class="form-control py-2 px-3" required readonly>
          </div>

          <div class="form-group mb-4">
            <label for="latitude" class="fw-semibold">Latitude:</label>
            <input type="text" id="latitude" name="latitude" class="form-control py-2 px-3" required readonly>
          </div>

          <div class="form-group mb-4">
            <label for="longitude" class="fw-semibold">Longitude:</label>
            <input type="text" id="longitude" name="longitude" class="form-control py-2 px-3" required readonly>
          </div>

          <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#mapModal">Sélectionner sur la carte</button>

          <div class="form-group mb-4">
            <label for="description" class="fw-semibold">Description:</label>
            <input type="text" id="description" name="description" class="form-control py-2 px-3" required>
          </div>

          <label for="mode_paiement" class="fw-semibold">Mode Paiement:</label>
          <div class="form-group mb-4">
            <select name="mode_paiement" id="mode_paiement" class="form-control py-2 px-3" required>
              <option value="Cash">Cash</option>
              <option value="Credit Card">Credit Card</option>
              <option value="Debit Card">Debit Card</option>
              <option value="Bank Transfer">Bank Transfer</option>
              <option value="Apple Pay">Apple Pay</option>
              <option value="Google Pay">Google Pay</option>
              <option value="PayPal">PayPal</option>
              <option value="Skrill">Skrill</option>
              <option value="Cash on Delivery">Cash on Delivery</option>
              <option value="Bitcoin">Bitcoin</option>
              <option value="Ethereum">Ethereum</option>
              <option value="Cheque">Cheque</option>
            </select>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success px-4 py-2">Ajouter</button>
            <button type="button" class="btn btn-secondary px-4 py-2" data-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal pour la carte -->
<div class="modal fade" id="mapModal" tabindex="-1" role="dialog" aria-labelledby="mapModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="mapModalLabel">Sélectionner un emplacement</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Carte -->
        <div id="map" style="height: 400px; width: 100%;"></div>

        <!-- Champs pour afficher l'adresse et les coordonnées -->
        <div class="form-group mt-3">
          <label for="map-adresse" class="fw-semibold">Adresse:</label>
          <input type="text" id="map-adresse" class="form-control" readonly>
        </div>

        <div class="form-group mt-3">
          <label for="map-latitude" class="fw-semibold">Latitude:</label>
          <input type="text" id="map-latitude" class="form-control" readonly>
        </div>

        <div class="form-group mt-3">
          <label for="map-longitude" class="fw-semibold">Longitude:</label>
          <input type="text" id="map-longitude" class="form-control" readonly>
        </div>
      </div>
      <div class="modal-footer">
        <!-- Bouton pour confirmer la sélection -->
        <button type="button" class="btn btn-success" id="confirmLocation">Confirmer la sélection</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>


<!-- Leaflet.js -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  let map;
  let marker;

  function initMap() {
    map = L.map('map').setView([33.8869, 9.5375], 7); // Tunisie par défaut

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(position => {
        const {
          latitude,
          longitude
        } = position.coords;
        map.setView([latitude, longitude], 13);
        marker = L.marker([latitude, longitude], {
          draggable: true
        }).addTo(map);
        updateAddress(latitude, longitude);

        marker.on('dragend', function(event) {
          const newPos = event.target.getLatLng();
          updateAddress(newPos.lat, newPos.lng);
        });
      }, () => {
        alert("Impossible d'obtenir votre position.");
      });
    } else {
      alert("La géolocalisation n'est pas supportée par votre navigateur.");
    }

    // Ajouter un marqueur au clic
    map.on("click", function(e) {
      const lat = e.latlng.lat;
      const lng = e.latlng.lng;

      if (marker) {
        map.removeLayer(marker);
      }

      marker = L.marker([lat, lng], {
        draggable: true
      }).addTo(map);
      updateAddress(lat, lng);

      marker.on('dragend', function(event) {
        const newPos = event.target.getLatLng();
        updateAddress(newPos.lat, newPos.lng);
      });
    });
  }

  function updateAddress(lat, lng) {
    document.getElementById('map-latitude').value = lat;
    document.getElementById('map-longitude').value = lng;
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
      .then(response => response.json())
      .then(data => {
        document.getElementById('map-adresse').value = data.display_name || "Adresse inconnue";
      })
      .catch(() => {
        document.getElementById('map-adresse').value = "Adresse inconnue";
      });
  }

  document.getElementById("confirmLocation").addEventListener("click", function() {
    document.getElementById("adresse").value = document.getElementById("map-adresse").value;
    document.getElementById("latitude").value = document.getElementById("map-latitude").value;
    document.getElementById("longitude").value = document.getElementById("map-longitude").value;
    $("#mapModal").modal("hide");
  });

  document.addEventListener("DOMContentLoaded", initMap);
</script>
<script>
  $(document).ready(function() {
    $(".clickable-row").on("click", function() {
      // Get data attributes from the clicked row
      var id = $(this).data("id");
      var adresse = $(this).data("adresse");
      var etat = $(this).data("etat");
      var montant = $(this).data("montant");
      var statut = $(this).data("statut");
      var mode = $(this).data("mode");
      var description = $(this).data("description");

      // Set the modal fields
      $("#livraison-id").text(id);
      $("#livraison-adresse").text(adresse);
      $("#livraison-etat").text(etat);
      $("#livraison-montant").text(montant);
      $("#livraison-statut").text(statut);
      $("#livraison-mode").text(mode);
      $("#livraison-description").val(description);
    });
  });
</script>


<div class="modal fade" id="viewLivraisonModal" tabindex="-1" role="dialog" aria-labelledby="viewLivraisonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title fw-bold fs-4" id="viewLivraisonLabel">Delivery Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p><strong>Delivery ID:</strong> <span id="livraison-id"></span></p>
        <p><strong>Delivery Adress:</strong> <span id="livraison-adresse"></span></p>
        <p><strong>Status:</strong> <span id="livraison-etat"></span></p>
        <p><strong>Price:</strong> <span id="livraison-montant"></span></p>
        <p><strong>Paiement Status:</strong> <span id="livraison-statut"></span></p>
        <p><strong>Paiement Type:</strong> <span id="livraison-mode"></span></p>
        <p><strong>Description:</strong></p>
        <textarea id="livraison-description" class="form-control" rows="5" readonly></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary px-4 py-2" data-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>
