<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes</title>
    
    <!-- Material Dashboard CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@material-design-icons/font@1.0.0/material-icons.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <style>
        .status-badge {
            padding: 0.5em 1em;
            border-radius: 20px;
            font-weight: 500;
            text-transform: capitalize;
        }
        .status-en-attente { background-color:rgb(34, 190, 79); color:rgb(9, 175, 89); }
        .status-confirmee { background-color:rgb(33, 171, 65); color:rgb(41, 177, 73); }
        .status-annulee { background-color:rgb(35, 180, 50); color:rgb(35, 200, 52); }
        .status-livree { background-color:rgb(40, 188, 65); color:rgb(17, 199, 74); }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Gestion des Commandes</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="table-responsive p-0">
                        <table id="commandesTable" class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Emballage</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                require_once '../../../Controller/CommandeC.php';
                                
                                $commandeC = new CommandeC();
                                $commandes = $commandeC->getAllCommandes();
                                
                         foreach ($commandes as $entry) {
    $commande = $entry['commande'];
    $emballage = $entry['emballage'];

    // On suppose que tu as des getters comme getIdCommandeEmballage(), etc.
    $id = $commande->getIdCommandeEmballage();
    $nom = $emballage->getNomProduit();
    $quantite = 1; // ou récupère depuis une autre source si disponible
    $total = $commande->getTotal();
    $date = date('Y-m-d', strtotime($commande->getDateCreation()));
    $status = $commande->getStatutCommande();

    $statusClass = 'status-' . strtolower(str_replace(' ', '-', $status));

    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>" . htmlspecialchars($nom) . "</td>";
    echo "<td>$quantite</td>";
    echo "<td>$total DT</td>";
    echo "<td>$date</td>";
    echo "<td><span class='status-badge $statusClass'>$status</span></td>";
    echo "<td>
            <div class='btn-group'>
                <button class='btn btn-sm btn-info update-status' data-id='$id' data-bs-toggle='modal' data-bs-target='#updateStatusModal'>Modifier Status</button>
                <button class='btn btn-sm btn-danger delete-order' data-id='$id'>Supprimer</button>
            </div>
          </td>";
    echo "</tr>";
}

                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="updateStatusForm">
                    <input type="hidden" id="orderId" name="id">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="en-attente">En Attente</option>
                            <option value="confirmee">Confirmée</option>
                            <option value="annulee">Annulée</option>
                            <option value="livree">Livrée</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="saveStatus">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#commandesTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
        }
    });

    // Update Status
    $('.update-status').click(function() {
        const orderId = $(this).data('id');
        $('#orderId').val(orderId);
    });

    $('#saveStatus').click(function() {
        const formData = new FormData($('#updateStatusForm')[0]);
        
        $.ajax({
            url: 'update_commande.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: 'Status mis à jour avec succès',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                const response = JSON.parse(xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: response.message || 'Une erreur est survenue'
                });
            }
        });
    });

    // Delete Order
    $('.delete-order').click(function() {
        const orderId = $(this).data('id');
        
        Swal.fire({
            title: 'Êtes-vous sûr?',
            text: "Cette action ne peut pas être annulée!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'delete_commande.php',
                    method: 'POST',
                    data: { id: orderId },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Supprimé!',
                                text: 'La commande a été supprimée.',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        const response = JSON.parse(xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: response.message || 'Une erreur est survenue'
                        });
                    }
                });
            }
        });
    });
});
</script>

</body>
</html>