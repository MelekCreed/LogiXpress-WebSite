<?php
require_once '../../../config/config.php';
require_once '../../../Controller/CommandeC.php';

header('Content-Type: application/json');

try {
    // Valider et récupérer l'ID de l'emballage
    $id_emballage = filter_var($_GET['id_emballage'] ?? null, FILTER_VALIDATE_INT);
    if ($id_emballage === false || $id_emballage === null) {
        throw new Exception('ID emballage invalide ou manquant');
    }

    // Instancier le contrôleur et récupérer les commandes
    $commandeC = new CommandeC();
    $commandes = $commandeC->getCommandesByEmballage($id_emballage);

    // Formater les données pour l'affichage
    $formatted_commandes = array_map(function($commande) {
        return [
            'id_commande_emballage' => intval($commande['id_commande_emballage']),
            'Date_creation' => $commande['Date_creation'],
            'quantite' => intval($commande['quantite'] ?? 1),
            'Total' => floatval($commande['Total']),
            'Statut_commande' => $commande['Statut_commande']
        ];
    }, $commandes);

    // Retourner les résultats
    echo json_encode($formatted_commandes);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
} 