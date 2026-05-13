<?php
include '../../../Controller/ReclamationC.php';
include '../../../Controller/ReponsesAdminC.php';
include '../../../Model/ReponsesAdmin.php';

$rc = new ReponsesAdminC();
$reclamations = (new ReclamationC())->listeReclamations();
$reponses = $rc->listeReponses();
$editMode = false;
$reponseToEdit = null;

if (isset($_GET['id_reponse'])) {
  $editMode = true;
  $reponseToEdit = $rc->getReponseById($_GET['id_reponse']);
}


$sortColumn = $_GET['sort'] ?? '';
$sortOrder = $_GET['order'] ?? 'asc';
$filterStatus = $_GET['status_filter'] ?? '';

// Filtrage uniquement sur "In Progress" ou "Resolved"
$filteredReclamations = array_filter($reclamations, function ($rec) use ($filterStatus) {
  return empty($filterStatus) || $rec['Statut'] === $filterStatus;
});

// Tri
if ($sortColumn) {
  usort($filteredReclamations, function ($a, $b) use ($sortColumn, $sortOrder) {
    if (!isset($a[$sortColumn], $b[$sortColumn]))
      return 0;
    return ($sortOrder === 'asc')
      ? strcasecmp($a[$sortColumn], $b[$sortColumn])
      : strcasecmp($b[$sortColumn], $a[$sortColumn]);
  });
}

function renderSortIcons($column, $currentColumn, $currentOrder)
{
  $order = ($currentColumn === $column && $currentOrder === 'asc') ? 'desc' : 'asc';
  $arrow = ($currentColumn === $column) ? ($currentOrder === 'asc' ? '▲' : '▼') : '↕';
  return "<a href=\"?sort=$column&order=$order\" class='sort-arrow' data-sort='$column' data-order='$order'>$arrow</a>";
}
$categoryStats = [];
foreach ($reclamations as $rec) {
  $cat = $rec['Categorie'];
  if (!isset($categoryStats[$cat])) {
    $categoryStats[$cat] = 0;
  }
  $categoryStats[$cat]++;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?php require_once '../includes/header.php'; ?>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <head>
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

    <!-- Include jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
  </head>

  <style>
    .icon-link {
      font-size: 1.2em;
      text-decoration: none;
      margin-right: 5px;
    }

    .icon-link.edit {
      color: #007bff;
    }

    .icon-link.delete {
      color: #dc3545;
    }

    .card-header {
      display: flex;
      align-items: center;
      background-color: #2ecc71;
      color: white;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .icon {
      background: #2ecc71;
      color: white;
      border-radius: 5px;
      padding: 10px;
      margin-right: 10px;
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

    .btn-unigreen {
      background-color: #2ecc71;
      border-color: #2ecc71;
    }

    .btn-unigreen:hover {
      background-color: #27ae60;
      border-color: #27ae60;
    }

    .content-wrapper {
      display: flex;
      justify-content: space-between;
      gap: 20px;
    }

    .form-container {
      flex: 1;
      max-width: 45%;
    }

    .table-container {
      flex: 1;
      height: auto;
      max-width: 100%;
      overflow: hidden;
      /* Cache toute débordement */
    }

    .table-container h1 {
      text-align: center;
      font-weight: bold;
      font-size: 32px;
      margin-bottom: 20px;
    }

    .scrollable-table {
      overflow-x: auto;
      /* Active le défilement horizontal */
      border-radius: 10px;
      box-shadow: 0 40px 60px rgba(0, 0, 0, 0.1);
      padding: 15px;
    }

    .scrollable-table::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    .scrollable-table::-webkit-scrollbar-thumb {
      background-color: #3498db;
      border-radius: 10px;
    }

    .scrollable-table::-webkit-scrollbar-track {
      background-color: #f1f1f1;
    }

    .scrollable-table::-webkit-scrollbar-thumb:hover {
      background-color: #2980b9;
    }

    .scrollable-table::-webkit-scrollbar-track:hover {
      background-color: #e0e0e0;
    }

    .scrollable-table::-webkit-scrollbar-corner {
      background-color: #f1f1f1;
    }

    .scrollable-table::-webkit-scrollbar-button {
      background-color: #3498db;
      border-radius: 10px;
    }

    .scrollable-table::-webkit-scrollbar-button:hover {
      background-color: #2980b9;
    }

    .scrollable-table::-webkit-scrollbar-button:vertical:decrement {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M7 10l5 5 5-5H7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:vertical:increment {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M7 14l5-5 5 5H7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:horizontal:decrement {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M10 7l5 5-5 5V7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:horizontal:increment {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M14 7l-5 5 5 5V7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:vertical:decrement:hover {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M7 10l5 5 5-5H7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:vertical:increment:hover {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M7 14l5-5 5 5H7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:horizontal:decrement:hover {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M10 7l5 5-5 5V7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:horizontal:increment:hover {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M14 7l-5 5 5 5V7z"/></svg>');
      background-repeat: no-repeat;
      background-position: center;
      background-size: 12px;
    }

    .scrollable-table::-webkit-scrollbar-button:vertical:decrement:hover {
      background-color: #2980b9;
    }

    .scrollable-table::-webkit-scrollbar-button:vertical:increment:hover {
      background-color: #2980b9;
    }

    .scrollable-table::-webkit-scrollbar-button:horizontal:decrement:hover {
      background-color: #2980b9;
    }

    .scrollable-table::-webkit-scrollbar-button:horizontal:increment:hover {
      background-color: #2980b9;
    }

    .scrollable-table::-webkit-scrollbar-thumb:hover {
      background-color: #2980b9;
    }

    .scrollable-table::-webkit-scrollbar-track:hover {
      background-color: #e0e0e0;
    }

    .scrollable-table::-webkit-scrollbar-corner:hover {
      background-color: #f1f1f1;
    }

    .scrollable-table::-webkit-scrollbar-button:hover {
      background-color: #2980b9;
    }

    .scrollable-table {
      max-height: 500px;
      /* Ajustez la hauteur selon vos besoins */
      max-width: 1500px;

      /* Active le défilement vertical */
      margin-top: 10px;
      /* Optionnel : espace au-dessus du tableau */
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 10px;
      font-size: 14px;
    }

    table th {
      background-color: #2ecc71;
      color: white;
      text-align: center;
      /* Corrigé pour "left" uniquement */
      vertical-align: middle;
      padding: 10px;
      border: none;
      font-size: 14px;
    }

    table tbody tr {
      background: #ffffff;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
      text-align: left;
    }

    table tbody tr:hover {
      transform: scale(1.02);
    }

    table td {
      padding: 15px;
      vertical-align: middle;
      text-align: center;
      border: none;
      font-size: 14px;
    }

    .sort-arrow {
      font-size: 16px;
      cursor: pointer;
    }

    .modal.modal-top .modal-dialog {
      margin-top: 50px;
    }

    .text-center {
      text-align: center;
    }

    .modal-content {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
    }

    .modal-body {
      padding: 35px;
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
  </style>
  <style>
    #reclamationsTable th {
      background-color: #2ecc71 !important;
      color: white !important;
      text-align: center;
      vertical-align: middle;
    }

    #reclamationsTable td {
      text-align: center;
      vertical-align: middle;
    }
  </style>

</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>
  <div class="wrapper">
    <?php require_once '../includes/configurator.php'; ?>
    <?php require_once '../includes/sidenav.php'; ?>
    <div class="main-panel">
      <?php require_once '../includes/navbar.php'; ?>

      <div class="content">
        <div class="container-fluid">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <div class="icon" style="width: 80px; height: 80px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
              <i class="material-icons" style="font-size: 48px;">report_problem</i>
            </div>


            <div class="card-body">
              <h1 class="mb-0 text-center">List Of Claims</h1>

            </div>
            <form method="GET" action="claims.php" style="display: flex; align-items: center; gap: 10px;">
              <select name="status_filter" class="form-control" style="padding: 6px 12px; border-radius: 6px;">
                <option value="">-- Filter by Status --</option>
                <option value="In Progress" <?= ($filterStatus === 'In Progress') ? 'selected' : ''; ?>>In Progress
                </option>
                <option value="Resolved" <?= ($filterStatus === 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
              </select>
              <button type="submit" class="btn btn-sm btn-unigreen" style="padding: 6px 12px;">
                <i class="material-icons">search</i>
              </button>
            </form>
          </div>
          <!-- Dans le div avec style="display: flex; ..." -->
      <button
            type="button"
            class="btn btn-unigreen d-flex align-items-center justify-content-center"
            data-bs-toggle="modal"
            data-bs-target="#statsModal"
            style="width: 60px; height: 60px;">
            <i class="material-icons" style="font-size: 20px;">analytics</i>
          </button>
          <div class="container text-center">
            <div class="material-datatables">
              <table id="reclamationsTable" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                <thead>
                  <tr class="text-center">
                    <th>Claim ID </th>
                    <th>Client ID</th>
                    <th>Category </th>
                    <th>Description </th>
                    <th>Status</th>
                    <th>Response</th>
                    <th>New Response</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $reclamationsAvecReponses = [];

                  foreach ($filteredReclamations as $rec):
                    $idRec = htmlspecialchars($rec['id_reclamation']);
                    $hasResponse = false;
                  ?>
                    <tr class="text-center align-middle">
                      <td><?= $idRec ?></td>
                      <td><?= htmlspecialchars($rec['id_client']); ?></td>
                      <td><?= htmlspecialchars($rec['Categorie']); ?></td>
                      <td><?= htmlspecialchars($rec['Description']); ?></td>
                      <td><?= htmlspecialchars($rec['Statut']); ?></td>

                      <td>
                        <?php foreach ($reponses as $rep): ?>
                          <?php if ($rep['id_reclamation'] == $rec['id_reclamation']): ?>
                            <?php $hasResponse = true; ?>
                            <div class="mb-2">
                              <strong><?= htmlspecialchars($rep['Reponse']) ?></strong><br>
                              <small><?= htmlspecialchars($rep['Date_reponse']) ?></small>
                            </div>
                            <div class="d-flex justify-content-center gap-2 mb-2">
                              <a href="claims.php?id_reponse=<?= $rep['id_reponse'] ?>" class="btn btn-sm btn-warning"
                                title="Edit"><i class="material-icons">edit</i></a>
                              <a href="delete2.php?id_reponse=<?= $rep['id_reponse'] ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Do you want to delete your response?');" title="Delete">
                                <i class="material-icons">delete</i>
                              </a>
                              <button class="btn btn-sm btn-info open-thread" data-id="<?= $rec['id_reclamation'] ?>"
                                data-bs-toggle="modal" data-bs-target="#threadModal<?= $rec['id_reclamation'] ?>"
                                title="View Thread">
                                <i class="fas fa-comment-dots"></i>
                              </button>
                            </div>
                          <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if (!$hasResponse): ?>
                          <p style="color: red;">No Responses Yet</p>
                        <?php endif; ?>
                      </td>

                      <td>
                        <?php
                        $isEditingThis = $editMode && $reponseToEdit && $reponseToEdit['id_reclamation'] == $rec['id_reclamation'];
                        ?>
                        <form action="<?= $isEditingThis ? 'edit2.php' : 'Add2.php' ?>" method="POST">
                          <input type="hidden" name="id_reclamation" value="<?= $idRec ?>">
                          <?php if ($isEditingThis): ?>
                            <input type="hidden" name="id_reponse" value="<?= htmlspecialchars($reponseToEdit['id_reponse']); ?>">
                          <?php endif; ?>
                          <div class="mb-2">
                            <textarea name="Reponse" class="form-control" rows="2"
                              required><?= $isEditingThis ? htmlspecialchars($reponseToEdit['Reponse']) : '' ?></textarea>
                          </div>
                          <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-unigreen btn-sm px-3">
                              <i class="material-icons">send</i> <?= $isEditingThis ? 'Edit' : 'Answer' ?>
                            </button>
                          </div>
                        </form>
                      </td>
                    </tr>

                    <?php if ($hasResponse): $reclamationsAvecReponses[] = $idRec;
                    endif; ?>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Optional: Center table content with a global CSS style -->
          <style>
            #reclamationsTable th,
            #reclamationsTable td {
              text-align: center;
              vertical-align: middle;
            }

            .btn .material-icons {
              font-size: 18px;
            }
          </style>

          <?php foreach ($reclamationsAvecReponses as $idRec): ?>
            <div id="threadModal<?= $idRec ?>" class="modal fade modal-top" tabindex="-1">

              <div class="modal-dialog modal-dialog-scrollable modal-lg" style="margin-top: 50px;">

                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Conversation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body" id="threadContent<?= $idRec ?>">Chargement...</div>
                  <div class="modal-footer">
                    <form id="messageForm<?= $idRec ?>" class="messageForm" data-thread="<?= $idRec ?>">
                      <input type="hidden" name="id_reclamation" value="<?= $idRec ?>">
                      <textarea name="contenu" class="form-control" required></textarea>
                      <button type="submit" class="btn btn-unigreen mt-2">
                        <i class="material-icons" style="vertical-align: middle; font-size: 18px;">send</i>
                        <span style="margin-left: 5px;"></span>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php require_once '../includes/footer.php'; ?>
      </div>
    </div>
    <!-- Modal Statistiques (compact et stylisé) -->
    <div class="modal fade" id="statsModal" tabindex="-1" aria-labelledby="statsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content shadow" style="border-radius: 15px;">
          <div class="modal-header bg-unigreen text-white"
            style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
            <h5 class="modal-title" id="statsModalLabel">
              <i class="material-icons">insights</i> Claim Category Trends
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <canvas id="categoryChart" style="max-height: 300px;"></canvas>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('categoryChart').getContext('2d');

        new Chart(ctx, {
          type: 'line',
          data: {
            labels: <?= json_encode(array_keys($categoryStats)) ?>,
            datasets: [{
              label: 'Number of Claims',
              data: <?= json_encode(array_values($categoryStats)) ?>,
              borderColor: '#28a745', // vert principal (équivalent bootstrap "success")
              backgroundColor: 'rgba(40, 167, 69, 0.1)', // vert très clair pour le fond
              fill: true,
              tension: 0.4,
              pointBackgroundColor: '#28a745', // points verts
              pointBorderColor: '#fff',
              pointHoverBackgroundColor: '#fff',
              pointHoverBorderColor: '#28a745'

            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                display: false
              },
              tooltip: {
                callbacks: {
                  label: function(context) {
                    return ` ${context.label}: ${context.raw} claims`;
                  }
                }
              }
            },
            scales: {
              y: {
                beginAtZero: true,
                ticks: {
                  stepSize: 1
                }
              }
            }
          }
        });
      });
    </script>
    <script>
      // Gestion du tri
      document.querySelectorAll('.sort-arrow').forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const url = new URL(window.location.href);
          url.searchParams.set('sort', this.dataset.sort);
          url.searchParams.set('order', this.dataset.order);
          window.location.href = url;
        });
      });
    </script>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        // Gestion de l'ouverture de la modale
        document.querySelectorAll('.open-thread').forEach(button => {
          button.addEventListener('click', function() {
            const id = this.dataset.id;
            const modal = document.getElementById("threadModal" + id);
            const contentContainer = document.getElementById("threadContent" + id);

            // Ne pas vider le contenu tant que la nouvelle réponse n'est pas prête
            fetch("../../../View/Acceuil/pages/load_thread.php?id_reclamation=" + encodeURIComponent(id))
              .then(res => res.text())
              .then(data => {
                // Attendre un tout petit délai pour éviter les effets visuels
                setTimeout(() => {
                  contentContainer.innerHTML = data;
                }, 200); // 200 ms = après l'effet de fade-in Bootstrap
              })
              .catch(error => {
                contentContainer.innerHTML = "<p class='text-danger'>Erreur de chargement...</p>";
                console.error("Erreur lors du chargement du thread :", error);
              });
          });
        });

        // Gestion de l'envoi du message
        document.querySelectorAll('.messageForm').forEach(form => {
          form.addEventListener('submit', function(e) {
            e.preventDefault();
            const id = this.dataset.thread;
            const contentContainer = document.getElementById("threadContent" + id);
            const formData = new FormData(this);

            fetch("../../../View/Acceuil/pages/send_message.php", {
                method: "POST",
                body: formData
              })
              .then(() => {
                return fetch("../../../View/Acceuil/pages/load_thread.php?id_reclamation=" + encodeURIComponent(id));
              })
              .then(res => res.text())
              .then(data => {
                contentContainer.innerHTML = data;
                this.reset();
              })
              .catch(error => {
                contentContainer.innerHTML = "<p class='text-danger'>Erreur lors de l'envoi du message...</p>";
                console.error("Erreur :", error);
              });
          });
        });
      });
    </script>
    <script>
      $(document).ready(function() {
        $('#reclamationsTable').DataTable({
          searching: false // 🔧 Disable the search bar
        });
      });
    </script>


</body>

</html>