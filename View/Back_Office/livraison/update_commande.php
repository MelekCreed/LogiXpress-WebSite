<?php
require_once '../../../Controller/CommandeC.php';
require_once '../../../Model/Commande.php';

header('Content-Type: application/json');

try {
    // Vérifier que les données requises sont présentes
    if (!isset($_POST['id_commande_emballage']) || !isset($_POST['nouveau_statut'])) {
        throw new Exception("Données manquantes");
    }

    $id_commande = intval($_POST['id_commande_emballage']);
    $statut = $_POST['nouveau_statut'];

    // Valider le statut avec les accents exacts
    $statuts_valides = ['En attente', 'Expédiée', 'Livrée'];
    if (!in_array($statut, $statuts_valides, true)) {
        error_log("Statut reçu invalide: '" . $statut . "'");
        throw new Exception("Statut invalide: " . $statut);
    }

    // Mettre à jour le statut
    $commandeC = new CommandeC();
    $success = $commandeC->modifierCommande($id_commande, $statut);

    if ($success) {
        echo json_encode([
            'success' => true, 
            'message' => 'Statut mis à jour avec succès',
            'nouveau_statut' => $statut
        ]);
    } else {
        throw new Exception("Erreur lors de la mise à jour du statut");
    }
} catch (Exception $e) {
    error_log("Erreur dans update_commande.php: " . $e->getMessage());
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}