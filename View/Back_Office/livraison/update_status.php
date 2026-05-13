<?php
require_once '../../../config/config.php';
require_once '../../../Model/Commande.php';
require_once '../../../Controller/CommandeC.php';

header('Content-Type: application/json');

try {
    if (!isset($_POST['id_commande']) || !isset($_POST['nouveau_statut'])) {
        throw new Exception('Paramètres manquants');
    }

    $id_commande = intval($_POST['id_commande']);
    $nouveau_statut = $_POST['nouveau_statut'];

    // Valider le statut
    $statuts_valides = ['En attente', 'En cours', 'Terminée', 'Annulée'];
    if (!in_array($nouveau_statut, $statuts_valides)) {
        throw new Exception('Statut invalide');
    }

    $pdo = config::getConnexion();
    $query = "UPDATE commandes_emballages SET Statut = ? WHERE id_commande = ?";
    $stmt = $pdo->prepare($query);
    $success = $stmt->execute([$nouveau_statut, $id_commande]);

    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Statut mis à jour avec succès']);
    } else {
        throw new Exception('Erreur lors de la mise à jour du statut');
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} 