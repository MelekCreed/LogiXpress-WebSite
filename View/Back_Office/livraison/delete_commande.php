<?php
header('Content-Type: application/json');

require_once '../../../Controller/CommandeC.php';

try {
    // Validate input
    if (!isset($_POST['id'])) {
        throw new Exception('ID commande manquant');
    }

    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    if ($id === false) {
        throw new Exception('ID commande invalide');
    }

    // Delete the order
    $commandeC = new CommandeC();
    $result = $commandeC->supprimerCommande($id);

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Commande supprimée avec succès'
        ]);
    } else {
        throw new Exception('Erreur lors de la suppression de la commande');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> 